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
        Schema::create('Profile', function (Blueprint $table) {
            $table->id('ProfileId');
            $table->string('EmailAddress', 100);
            $table->char('Gender', 1);
            $table->date('DateOfBirth');
            $table->string('FirstName', 100);
            $table->string('LastName', 100);
            $table->char('AreaCode', 3);
            $table->char('LocalNumber', 7);
            $table->string('Role', 50);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};
