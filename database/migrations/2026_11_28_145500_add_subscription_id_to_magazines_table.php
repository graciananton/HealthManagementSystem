<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('Magazines', function (Blueprint $table) {
            $table->foreignId('SubscriptionId');

            $table->foreign('SubscriptionId')
                  ->references('SubscriptionId')
                  ->on('Subscription');
        });
    }

    public function down(): void
    {
        Schema::table('Magazines', function (Blueprint $table) {
            $table->dropForeign(['SubscriptionId']);
            $table->dropColumn('SubscriptionId');
        });
    }
};