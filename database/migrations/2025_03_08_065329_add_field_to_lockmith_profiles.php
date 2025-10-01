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
            $table->string('contact_name')->after('user_id');
            $table->string('business_name')->after('contact_name');
            $table->text('business_address')->after('business_name');
            $table->string('business_phone')->after('business_address');
            $table->integer('years_in_business')->after('business_phone');
            $table->string('owner_drivers_license')->nullable()->after('years_in_business');
            $table->string('retail_sales_certificate')->nullable()->after('owner_drivers_license');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('locksmith_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'contact_name',
                'business_name',
                'business_address',
                'business_phone',
                'years_in_business',
                'owner_drivers_license',
                'retail_sales_certificate',

            ]);
        });
    }
};
