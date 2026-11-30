<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('Profile', function (Blueprint $table) {
            $table->string('Password', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('Profile', function (Blueprint $table) {
            $table->dropColumn('Password');
        });
    }
};