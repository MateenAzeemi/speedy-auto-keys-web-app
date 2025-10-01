<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipper')->nullable()->after('status'); 
            $table->date('shipping_date')->nullable()->after('shipper');
            $table->date('receiving_date')->nullable()->after('shipping_date');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipper', 'shipping_date', 'receiving_date']);
        });
    }
};
