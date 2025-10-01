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
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('key_type');
            $table->enum('programming_type', ['OBDII', 'OBP1', 'OBP2', 'NPN'])->after('vehicle_year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->enum('key_type', ['fob', 'transponder', 'remote', 'manual'])->after('vehicle_year');
            $table->dropColumn('programming_type');
        });
    }
};
