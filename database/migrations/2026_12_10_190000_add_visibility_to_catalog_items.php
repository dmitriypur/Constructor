<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = ['colors', 'decors', 'thresholds', 'closeds', 'decor_options'];

    public function up(): void
    {
        // The PostgreSQL demo owns these columns in its initial catalog migration.
        if (Schema::getConnection()->getDriverName() === 'pgsql') {
            return;
        }

        foreach (self::TABLES as $table) {
            if (! Schema::hasColumn($table, 'visible')) {
                Schema::table($table, fn (Blueprint $schema) => $schema->boolean('visible')->default(true));
            }
        }
    }

    public function down(): void
    {
        // The PostgreSQL demo owns these columns in its initial catalog migration.
        if (Schema::getConnection()->getDriverName() === 'pgsql') {
            return;
        }

        foreach (self::TABLES as $table) {
            if (Schema::hasColumn($table, 'visible')) {
                Schema::table($table, fn (Blueprint $schema) => $schema->dropColumn('visible'));
            }
        }
    }
};
