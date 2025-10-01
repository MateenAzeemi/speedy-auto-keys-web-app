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
            $table->integer('service_radius')->default(30)->after('service_area');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('locksmith_profiles', function (Blueprint $table) {
            $table->dropColumn('service_radius');
        });
    }
};
