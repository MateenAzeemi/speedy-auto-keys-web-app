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
        Schema::create('payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('locksmith_id')->constrained('users')->onDelete('cascade'); // Locksmith receiving payout
            $table->decimal('amount', 10, 2);
            $table->string('payment_method')->nullable(); // Bank Transfer, PayPal, etc.
            $table->string('transaction_id')->nullable(); // Reference from Stripe/PayPal
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payouts');
    }
};
