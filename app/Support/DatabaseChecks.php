<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Adds a CHECK constraint on MySQL/MariaDB/TiDB (the same CHECKs as the reference SQL schema).
 * Laravel's schema builder has no CHECK support, hence the raw statement.
 *
 * Other drivers (SQLite in tests) are skipped. If the server refuses the statement the migration
 * continues with a warning: the application validates the same rules, so a missing CHECK
 * must not take the whole deployment down.
 */
class DatabaseChecks
{
    public static function add(string $table, string $name, string $expression): void
    {
        if (!in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        try {
            DB::statement("ALTER TABLE `{$table}` ADD CONSTRAINT `{$name}` CHECK ({$expression})");
        } catch (\Throwable $e) {
            error_log("[migration] CHECK {$name} dilewati: " . $e->getMessage());
        }
    }
}
