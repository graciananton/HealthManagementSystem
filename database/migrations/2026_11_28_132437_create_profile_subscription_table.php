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
        Schema::create('ProfileSubscription', function (Blueprint $table) {
            $table->foreignId('ProfileId');
            $table->foreignId('SubscriptionId');

            $table->primary(['ProfileId', 'SubscriptionId']);

            $table->foreign('ProfileId')
                ->references('ProfileId')
                ->on('Profile');

            $table->foreign('SubscriptionId')
                ->references('SubscriptionId')
                ->on('Subscription');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profile_subscription');
    }
};
