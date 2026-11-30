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
        Schema::create('Issues', function (Blueprint $table) {
            $table->id('IssueId');
            $table->foreignId('ProfileId');
            $table->foreignId('EquipmentId');
            $table->text('Issue');
            $table->string('Status', 50);

            $table->foreign('ProfileId')
                ->references('ProfileId')
                ->on('Profile');

            $table->foreign('EquipmentId')
                ->references('EquipmentId')
                ->on('Equipment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
