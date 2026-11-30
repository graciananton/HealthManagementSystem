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
        Schema::create('HealthMetrics', function (Blueprint $table) {
            $table->id('HealthMetricId');
            $table->foreignId('ProfileId');
            $table->date('Date');
            $table->decimal('Weight', 6, 2);
            $table->decimal('Height', 5, 2);
            $table->integer('HeartRate');
            $table->decimal('FatPercentage', 5, 2);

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
        Schema::dropIfExists('health_metrics');
    }
};
