<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        if (! in_array($driver, ['mysql', 'mariadb', 'sqlite'], true)) {
            throw new RuntimeException("Parent updated_at triggers are not supported for the [{$driver}] database driver.");
        }

        $relations = [
            'slides' => ['parent' => 'subtopics', 'foreign_key' => 'subtopic_id', 'trigger_prefix' => 'slides_touch_parents'],
            'quizzes' => ['parent' => 'subjects', 'foreign_key' => 'subject_id', 'trigger_prefix' => 'quizzes_touch_subject'],
        ];
        $events = [
            'insert' => ['sql' => 'INSERT', 'row' => 'NEW'],
            'update' => ['sql' => 'UPDATE', 'row' => null],
            'delete' => ['sql' => 'DELETE', 'row' => 'OLD'],
        ];
        $rowClause = $driver === 'sqlite' ? '' : ' FOR EACH ROW';

        foreach ($relations as $table => $relation) {
            foreach ($events as $name => $event) {
                $triggerName = "{$relation['trigger_prefix']}_after_{$name}";
                DB::unprepared("DROP TRIGGER IF EXISTS {$triggerName}");

                $where = $name === 'update'
                    ? "id IN (OLD.{$relation['foreign_key']}, NEW.{$relation['foreign_key']})"
                    : "id = {$event['row']}.{$relation['foreign_key']}";
                $update = "UPDATE {$relation['parent']} SET updated_at = CURRENT_TIMESTAMP WHERE {$where}";
                $body = $driver === 'sqlite' ? "BEGIN {$update}; END" : $update;

                DB::unprepared("CREATE TRIGGER {$triggerName} AFTER {$event['sql']} ON {$table}{$rowClause} {$body}");
            }
        }
    }

    public function down(): void
    {
        $triggerPrefixes = [
            'slides_touch_parents',
            'quizzes_touch_subject',
        ];

        foreach ($triggerPrefixes as $prefix) {
            foreach (['insert', 'update', 'delete'] as $event) {
                DB::unprepared("DROP TRIGGER IF EXISTS {$prefix}_after_{$event}");
            }
        }
    }
};
