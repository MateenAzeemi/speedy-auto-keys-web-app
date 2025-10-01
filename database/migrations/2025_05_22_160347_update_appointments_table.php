<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('appointments');

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade'); // Associated order
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade'); // Customer
            $table->foreignId('locksmith_id')->constrained('locksmith_profiles')->onDelete('cascade'); // Locksmith
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->decimal('payment', 10, 2)->nullable(); // Payment amount
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled', 'rescheduled'])->default('pending');
            $table->string('location')->default('Not provided');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
