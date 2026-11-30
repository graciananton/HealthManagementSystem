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
        Schema::create('MemberClasses', function (Blueprint $table) {
            $table->foreignId('ProfileId');
            $table->foreignId('ClassId');

            $table->primary(['ProfileId', 'ClassId']);

            $table->foreign('ProfileId')
                ->references('ProfileId')
                ->on('Profile');

            $table->foreign('ClassId')
                ->references('ClassId')
                ->on('Classes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_classes');
    }
};
