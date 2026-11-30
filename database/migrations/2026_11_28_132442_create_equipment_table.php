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
        Schema::create('Equipment', function (Blueprint $table) {
            $table->id('EquipmentId');
            $table->foreignId('RoomId');
            $table->string('Name', 100);
            $table->string('Category', 100);

            $table->foreign('RoomId')
                ->references('RoomId')
                ->on('Rooms');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};
