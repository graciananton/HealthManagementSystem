<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('MemberClasses', function (Blueprint $table) {
            $table->dropPrimary(['ProfileId', 'ClassId']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('MemberClasses', function (Blueprint $table) {
            $table->primary(['ProfileId', 'ClassId']);
        });
    }
};
