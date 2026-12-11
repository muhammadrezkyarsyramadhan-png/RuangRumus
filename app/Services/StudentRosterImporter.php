<?php

namespace App\Services;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use SimpleXMLElement;
use ZipArchive;

class StudentRosterImporter
{
    /**
     * @return int Number of assigned students
     */
    public function import(UploadedFile $file): int
    {
        $rows = strtolower($file->getClientOriginalExtension()) === 'xlsx'
            ? $this->readXlsx($file)
            : $this->readCsv($file);
        $students = $this->normalizeRows($rows);

        return DB::transaction(function () use ($students): int {
            $classIdsByName = SchoolClass::query()
                ->get(['id', 'name'])
                ->mapWithKeys(static fn (SchoolClass $schoolClass): array => [
                    Str::lower($schoolClass->name) => $schoolClass->id,
                ])
                ->all();
            $userIdsByEmail = User::query()
                ->where('role', 'student')
                ->pluck('id', 'email')
                ->mapWithKeys(static fn (int $id, string $email): array => [Str::lower($email) => $id])
                ->all();
            $seenEmails = [];
            $seenNis = [];
            $existingNis = User::query()
                ->whereNotNull('nis')
                ->pluck('id', 'nis')
                ->all();
            $assignments = [];

            foreach ($students as $rowNumber => [$name, $email, $className, $nis]) {
                $normalizedEmail = Str::lower($email);

                if (isset($seenEmails[$normalizedEmail])) {
                    throw ValidationException::withMessages([
                        'file' => "Email siswa duplikat pada baris {$rowNumber}.",
                    ]);
                }
                $seenEmails[$normalizedEmail] = true;

                if (! isset($userIdsByEmail[$normalizedEmail])) {
                    throw ValidationException::withMessages([
                        'file' => "Akun siswa dengan email {$email} tidak ditemukan pada baris {$rowNumber}.",
                    ]);
                }

                $normalizedClassName = Str::lower($className);
                if (! isset($classIdsByName[$normalizedClassName])) {
                    throw ValidationException::withMessages([
                        'file' => "Kelas {$className} tidak ditemukan pada baris {$rowNumber}.",
                    ]);
                }

                if ($nis !== '' && (! preg_match('/^\d{8,20}$/', $nis))) {
                    throw ValidationException::withMessages([
                        'file' => "NIS pada baris {$rowNumber} minimal 8 karakter dan hanya boleh berupa angka.",
                    ]);
                }
                if ($nis !== '') {
                    $studentId = $userIdsByEmail[$normalizedEmail];
                    if (
                        isset($seenNis[$nis])
                        || (isset($existingNis[$nis]) && (int) $existingNis[$nis] !== $studentId)
                    ) {
                        throw ValidationException::withMessages([
                            'file' => "NIS {$nis} duplikat atau sudah digunakan siswa lain pada baris {$rowNumber}.",
                        ]);
                    }
                    $seenNis[$nis] = true;
                }

                $assignments[$userIdsByEmail[$normalizedEmail]] = [
                    'class_id' => $classIdsByName[$normalizedClassName],
                    'nis' => $nis !== '' ? $nis : null,
                ];
            }

            $studentIdsByClass = [];
            foreach ($assignments as $userId => $assignment) {
                $studentIdsByClass[$assignment['class_id']][] = $userId;
            }

            foreach ($studentIdsByClass as $classId => $studentIds) {
                foreach (array_chunk($studentIds, 500) as $studentIdChunk) {
                    foreach ($studentIdChunk as $studentId) {
                        $assignment = $assignments[$studentId];
                        User::query()->whereKey($studentId)->update([
                            'class_id' => $assignment['class_id'],
                            'nis' => $assignment['nis'],
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            return count($assignments);
        });
    }

    /**
     * @return list<list<string>>
     */
    private function readCsv(UploadedFile $file): array
    {
        $handle = fopen($file->getRealPath(), 'rb');

        if ($handle === false) {
            throw ValidationException::withMessages(['file' => 'File tidak dapat dibaca.']);
        }

        $rows = [];
        while (($row = fgetcsv($handle, escape: '')) !== false) {
            $rows[] = array_map(
                static fn ($value): string => trim((string) $value),
                $row,
            );
        }

        fclose($handle);

        if (isset($rows[0][0])) {
            $rows[0][0] = preg_replace('/^\xEF\xBB\xBF/', '', $rows[0][0]);
        }

        return $rows;
    }

    /**
     * @return list<list<string>>
     */
    private function readXlsx(UploadedFile $file): array
    {
        $archive = new ZipArchive;
        if ($archive->open($file->getRealPath()) !== true) {
            throw ValidationException::withMessages(['file' => 'File Excel tidak dapat dibuka.']);
        }

        try {
            $workbook = $this->readXml($archive, 'xl/workbook.xml');
            $relationships = $this->readXml($archive, 'xl/_rels/workbook.xml.rels');
            $firstSheet = $workbook->xpath('//*[local-name()="sheet"]')[0] ?? null;

            if ($firstSheet === null) {
                throw ValidationException::withMessages(['file' => 'File Excel tidak memiliki sheet.']);
            }

            $relationshipId = (string) $firstSheet->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')->id;
            $relationship = null;
            foreach ($relationships->xpath('//*[local-name()="Relationship"]') ?: [] as $item) {
                if ((string) $item['Id'] === $relationshipId) {
                    $relationship = (string) $item['Target'];
                    break;
                }
            }

            if ($relationship === null || str_starts_with($relationship, '/')) {
                throw ValidationException::withMessages(['file' => 'Sheet pertama pada file Excel tidak valid.']);
            }

            $sheetPath = 'xl/'.ltrim($relationship, '/');
            $sheet = $this->readXml($archive, $sheetPath);
            $sharedStrings = [];
            if ($archive->locateName('xl/sharedStrings.xml') !== false) {
                $strings = $this->readXml($archive, 'xl/sharedStrings.xml');
                foreach ($strings->xpath('//*[local-name()="si"]') ?: [] as $string) {
                    $sharedStrings[] = implode('', array_map(
                        static fn (SimpleXMLElement $text): string => (string) $text,
                        $string->xpath('.//*[local-name()="t"]') ?: [],
                    ));
                }
            }

            $rows = [];
            foreach ($sheet->xpath('//*[local-name()="sheetData"]/*[local-name()="row"]') ?: [] as $row) {
                $values = [];
                foreach ($row->xpath('./*[local-name()="c"]') ?: [] as $cell) {
                    $reference = (string) $cell['r'];
                    preg_match('/^[A-Z]+/', $reference, $columnMatch);
                    $column = $this->columnIndex($columnMatch[0] ?? '');
                    $valueNode = $cell->xpath('./*[local-name()="v"]')[0] ?? null;
                    $value = $valueNode === null ? '' : (string) $valueNode;

                    if ((string) $cell['t'] === 's') {
                        $value = $sharedStrings[(int) $value] ?? '';
                    } elseif ((string) $cell['t'] === 'inlineStr') {
                        $value = implode('', array_map(
                            static fn (SimpleXMLElement $text): string => (string) $text,
                            $cell->xpath('.//*[local-name()="t"]') ?: [],
                        ));
                    }

                    $values[$column] = trim($value);
                }

                if ($values !== []) {
                    ksort($values);
                    $rows[] = array_replace(array_fill(0, max(array_keys($values)) + 1, ''), $values);
                }
            }

            return $rows;
        } finally {
            $archive->close();
        }
    }

    private function readXml(ZipArchive $archive, string $path): SimpleXMLElement
    {
        $entry = $archive->statName($path);
        if ($entry === false || $entry['size'] > 5 * 1024 * 1024) {
            throw ValidationException::withMessages(['file' => 'Bagian file Excel tidak valid atau terlalu besar.']);
        }

        $contents = $archive->getFromName($path);
        $xml = $contents === false
            ? false
            : simplexml_load_string($contents, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOBLANKS);

        if (! $xml instanceof SimpleXMLElement) {
            throw ValidationException::withMessages(['file' => 'Struktur file Excel tidak valid.']);
        }

        return $xml;
    }

    private function columnIndex(string $column): int
    {
        $index = 0;
        foreach (str_split($column) as $letter) {
            $index = ($index * 26) + ord($letter) - ord('A') + 1;
        }

        return max(0, $index - 1);
    }

    /**
     * @param  list<list<string>>  $rows
     * @return list<array{0: string, 1: string, 2: string, 3: string}>
     */
    private function normalizeRows(array $rows): array
    {
        if ($rows === []) {
            throw ValidationException::withMessages(['file' => 'File tidak berisi data.']);
        }

        $headers = array_map(
            static fn (string $header): string => Str::lower(trim($header)),
            $rows[0],
        );
        $nameColumn = array_search('nama', $headers, true);
        $emailColumn = array_search('email', $headers, true);
        $classColumn = array_search('kelas', $headers, true);
        $nisColumn = array_search('nis', $headers, true);

        if ($nameColumn === false || $emailColumn === false || $classColumn === false) {
            throw ValidationException::withMessages([
                'file' => 'File harus memiliki kolom Nama, Email, dan Kelas. Kolom index boleh disertakan.',
            ]);
        }

        $classes = [];
        foreach (array_slice($rows, 1, null, true) as $index => $row) {
            $requiredColumns = [$nameColumn, $emailColumn, $classColumn];
            $maxColumn = $nisColumn === false
                ? max($requiredColumns)
                : max(array_merge($requiredColumns, [$nisColumn]));
            $row = array_pad($row, $maxColumn + 1, '');
            $name = trim((string) $row[$nameColumn]);
            $email = Str::lower(trim((string) $row[$emailColumn]));
            $className = trim((string) $row[$classColumn]);
            $nis = $nisColumn === false ? '' : trim((string) $row[$nisColumn]);

            if ($name === '' && $email === '' && $className === '') {
                continue;
            }

            if ($name === '' || $email === '' || $className === '') {
                throw ValidationException::withMessages([
                    'file' => 'Nama, email, dan kelas wajib diisi pada baris '.($index + 1).'.',
                ]);
            }

            if (mb_strlen($name) > 255 || mb_strlen($email) > 255 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                throw ValidationException::withMessages([
                    'file' => 'Nama atau format email tidak valid pada baris '.($index + 1).'.',
                ]);
            }

            $classes[$index + 1] = [
                $name,
                $email,
                $className,
                $nis,
            ];
        }

        if ($classes === []) {
            throw ValidationException::withMessages(['file' => 'Tambahkan minimal satu baris data siswa.']);
        }

        return $classes;
    }
}
