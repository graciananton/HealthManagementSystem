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
        Schema::table('FitnessGoals', function (Blueprint $table) {
            $table->dropColumn('Date');
        });
    }

    public function down(): void
    {
        Schema::table('FitnessGoals', function (Blueprint $table) {
            $table->date('Date')->nullable();
        });
    }
};
