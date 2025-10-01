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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade'); // Customer
            $table->foreignId('locksmith_id')->constrained('users')->onDelete('cascade'); // Locksmith
            $table->string('service_type'); // Type of service (e.g., residential, automobile)
            $table->date('appointment_date'); // Separate date
            $table->time('appointment_time'); // Separate time
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled', 'rescheduled'])->default('pending'); // More status options
            $table->string('location')->default('Not provided'); // Default location
            $table->text('notes')->nullable(); // Additional details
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
