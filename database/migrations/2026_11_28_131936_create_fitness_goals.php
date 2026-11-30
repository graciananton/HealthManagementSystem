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
        Schema::create('FitnessGoals', function (Blueprint $table) {
            $table->id('FitnessGoalId');
            $table->foreignId('ProfileId');
            $table->date('Date');
            $table->decimal('FatPercentage', 5, 2);
            $table->decimal('Weight', 6, 2);
            $table->string('Role', 50);

            $table->foreign('ProfileId')
                ->references('ProfileId')
                ->on('Profile');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fitness_goals');
    }
};
