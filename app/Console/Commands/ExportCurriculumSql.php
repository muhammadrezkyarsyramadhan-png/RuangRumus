<?php

namespace App\Console\Commands;

use Database\Seeders\CurriculumSeeder;
use Illuminate\Console\Command;

class ExportCurriculumSql extends Command
{
    protected $signature = 'curriculum:export-sql {--output=database/seeders/curriculum_merdeka.sql}';

    protected $description = 'Export full curriculum data into a standalone SQL insert file';

    public function handle()
    {
        $outputPath = base_path($this->option('output'));

        // Load seeder class dynamically without touching the database connection
        require_once database_path('seeders/CurriculumSeeder.php');

        $reflector = new \ReflectionClass(CurriculumSeeder::class);
        $source = file_get_contents($reflector->getFileName());

        // Extract $subjectsDataX and $subjectsDataXi using eval on isolated variable scope
        $posStartX = strpos($source, '$subjectsDataX =');
        $posEndXi = strpos($source, '$this->seedSubjectsAndSlides($kelasX->id');

        if ($posStartX === false || $posEndXi === false) {
            $this->error('Failed to locate subjects data in CurriculumSeeder.php');

            return 1;
        }

        $codeSlice = substr($source, $posStartX, $posEndXi - $posStartX);
        $subjectsDataX = [];
        $subjectsDataXi = [];
        eval($codeSlice);

        $now = date('Y-m-d H:i:s');
        $sql = [];
        $sql[] = '-- RuangRumus Default Curriculum Merdeka SQL Dump';
        $sql[] = '-- Generated on '.$now;
        $sql[] = '';
        $sql[] = 'SET FOREIGN_KEY_CHECKS=0;';
        $sql[] = 'DELETE FROM `slides`;';
        $sql[] = 'DELETE FROM `subtopics`;';
        $sql[] = 'DELETE FROM `subjects`;';
        $sql[] = 'DELETE FROM `classes`;';
        $sql[] = '';

        // Classes
        $sql[] = '-- Classes';
        $sql[] = sprintf(
            'INSERT INTO `classes` (`id`, `name`, `slug`, `description`, `curriculum`, `sort_order`, `created_at`, `updated_at`) VALUES '.
            "(1, 'Kelas X', 'kelas-x', 'Fondasi materi SMA: bilangan, statistika penyajian & pemusatan, SPLTV, trigonometri, fungsi kuadrat, eksponen, dan barisan deret.', 'Kurikulum Merdeka', 1, '%s', '%s'), ".
            "(2, 'Kelas XI', 'kelas-xi', 'Pendalaman materi: matriks, transformasi fungsi, bivariat, peluang, bunga & anuitas, fungsi invers, komposisi, bidang geometri, lingkaran, dan fungsi trigonometri.', 'Kurikulum Merdeka', 2, '%s', '%s');",
            $now, $now, $now, $now
        );
        $sql[] = '';

        $subjectId = 1;
        $subtopicId = 1;
        $slideId = 1;

        $exportGroup = function (int $classId, array $subjects) use (&$sql, &$subjectId, &$subtopicId, &$slideId, $now) {
            foreach ($subjects as $sIdx => $s) {
                $curSubId = $subjectId++;
                $nameEsc = addslashes($s['name']);
                $slugEsc = addslashes($s['slug']);
                $descEsc = addslashes($s['description']);
                $order = $sIdx + 1;

                $sql[] = "-- Subject: {$s['name']}";
                $sql[] = 'INSERT INTO `subjects` (`id`, `class_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `quiz_url`, `created_at`, `updated_at`) VALUES '.
                    "({$curSubId}, {$classId}, '{$nameEsc}', '{$slugEsc}', '{$descEsc}', NULL, {$order}, NULL, '{$now}', '{$now}');";

                foreach ($s['subtopics'] as $subIdx => $sub) {
                    $curSubtopicId = $subtopicId++;
                    $subNameEsc = addslashes($sub['name']);
                    $subSlugEsc = addslashes($sub['slug']);
                    $subDescEsc = addslashes($sub['description']);
                    $subOrder = $subIdx + 1;

                    $sql[] = 'INSERT INTO `subtopics` (`id`, `subject_id`, `name`, `slug`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES '.
                        "({$curSubtopicId}, {$curSubId}, '{$subNameEsc}', '{$subSlugEsc}', '{$subDescEsc}', NULL, {$subOrder}, '{$now}', '{$now}');";

                    foreach ($sub['slides'] as $slIdx => $sl) {
                        $curSlideId = $slideId++;
                        $titleEsc = addslashes($sl['title']);
                        $typeEsc = addslashes($sl['type'] ?? 'teks-ilustrasi');
                        $contentEsc = addslashes($sl['content']);
                        $stepsEsc = isset($sl['steps']) ? "'".addslashes(json_encode($sl['steps'], JSON_UNESCAPED_UNICODE))."'" : 'NULL';
                        $noteEsc = isset($sl['note']) ? "'".addslashes($sl['note'])."'" : 'NULL';
                        $slOrder = $slIdx + 1;

                        $sql[] = 'INSERT INTO `slides` (`id`, `subtopic_id`, `title`, `type`, `content`, `steps`, `note`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES '.
                            "({$curSlideId}, {$curSubtopicId}, '{$titleEsc}', '{$typeEsc}', '{$contentEsc}', {$stepsEsc}, {$noteEsc}, 'published', {$slOrder}, '{$now}', '{$now}');";
                    }
                }
                $sql[] = '';
            }
        };

        $sql[] = '-- Subjects & Slides Kelas X';
        $exportGroup(1, $subjectsDataX);

        $sql[] = '-- Subjects & Slides Kelas XI';
        $exportGroup(2, $subjectsDataXi);

        $sql[] = 'SET FOREIGN_KEY_CHECKS=1;';
        $sql[] = '';

        file_put_contents($outputPath, implode("\n", $sql));
        $this->info('Exported '.($subjectId - 1).' subjects, '.($subtopicId - 1).' subtopics, and '.($slideId - 1).' slides to '.$outputPath);

        return 0;
    }
}
