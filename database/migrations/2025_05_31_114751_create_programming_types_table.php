<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programming_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g., OBDII, OBP1, OBP2, NPN
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programming_types');
    }
};