<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = [
        'sides', 'types', 'coatings', 'color_categories', 'colors', 'decor_categories',
        'decors', 'decor_options', 'thresholds', 'fitting_categories', 'closeds', 'closed_option',
    ];

    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            throw new RuntimeException('The demo catalog requires PostgreSQL.');
        }

        $catalog = json_decode(file_get_contents(database_path('demo/catalog.json')), true, 512, JSON_THROW_ON_ERROR);
        DB::unprepared(file_get_contents(database_path('demo/schema.sql')));

        foreach (self::TABLES as $table) {
            foreach (array_chunk($catalog[$table], 250) as $rows) {
                DB::table($table)->insert($rows);
            }

            // Explicit IDs preserve relations but do not advance PostgreSQL identity sequences.
            $next = (int) DB::table($table)->max('id') + 1;
            DB::statement("ALTER TABLE \"$table\" ALTER COLUMN id RESTART WITH $next");
        }
    }

    public function down(): void
    {
        foreach (array_reverse(self::TABLES) as $table) {
            Schema::dropIfExists($table);
        }
    }
};
