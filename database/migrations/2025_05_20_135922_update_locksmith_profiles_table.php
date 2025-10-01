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
        Schema::table('locksmith_profiles', function (Blueprint $table) {
            // Remove outdated travel fields
            // Add website field
            $table->string('website_url')->nullable()->after('pricing_config'); // Adjust placement as needed
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('locksmith_profiles', function (Blueprint $table) {
            // Add travel fields bac
            // Drop website field
            $table->dropColumn('website_url');
        });
    }
};
