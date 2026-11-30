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
        Schema::create('Billings', function (Blueprint $table) {
            $table->id('BillingId');
            $table->foreignId('ProfileId');
            $table->decimal('AmountDue', 10, 2);
            $table->string('PaymentMethod', 50);
            $table->string('Status', 50);
            $table->date('Date');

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
        Schema::dropIfExists('billings');
    }
};
