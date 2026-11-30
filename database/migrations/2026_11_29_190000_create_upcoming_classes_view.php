<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(
            'CREATE VIEW "UpcomingClasses" AS
             SELECT *
             FROM "Classes"
             WHERE CAST("StartTime" AS DATE) > CURRENT_DATE'
        );
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS "UpcomingClasses"');
    }
};
