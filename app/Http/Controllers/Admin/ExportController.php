<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function subjectsCsv(): StreamedResponse
    {
        $filename = 'materi-ruangrumus-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['No', 'Nama Materi', 'Slug', 'Kelas', 'Deskripsi', 'Urutan', 'Jumlah Submateri']);

            $subjects = Subject::with('schoolClass')
                ->withCount('subtopics')
                ->orderBy('sort_order')
                ->get();

            foreach ($subjects as $i => $s) {
                fputcsv($out, [
                    $i + 1,
                    $s->name,
                    $s->slug,
                    $s->schoolClass->name ?? '-',
                    $s->description,
                    $s->sort_order,
                    $s->subtopics_count,
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
