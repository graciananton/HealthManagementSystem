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
        Schema::create('Classes', function (Blueprint $table) {
            $table->id('ClassId');
            $table->foreignId('TrainerId');
            $table->foreignId('RoomId');
            $table->string('TypeOfSession', 100);
            $table->dateTime('StartTime');
            $table->dateTime('EndTime');

            $table->foreign('TrainerId')
                ->references('ProfileId')
                ->on('Profile');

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
        Schema::dropIfExists('classes');
    }
};
