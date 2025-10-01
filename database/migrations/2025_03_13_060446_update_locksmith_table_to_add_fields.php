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
        Schema::table('locksmith_profiles', function (Blueprint $table) {
            $table->decimal('standard_travel_charge', 8, 2)->default(90.00)->after('pricing_config');
            $table->decimal('extended_travel_charge', 8, 2)->default(120.00)->after('standard_travel_charge');
            $table->integer('max_standard_distance')->default(30)->after('extended_travel_charge');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('locksmith_profiles', function (Blueprint $table) {
            $table->dropColumn('standard_travel_charge');
            $table->dropColumn('extended_travel_charge');
            $table->dropColumn('max_standard_distance');
        });
    }
};
