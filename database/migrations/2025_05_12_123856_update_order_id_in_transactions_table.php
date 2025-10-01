<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Safely drop foreign key and column
        Schema::table('transactions', function (Blueprint $table) {
            // Check before dropping
            if (Schema::hasColumn('transactions', 'order_id')) {
                try {
                    $table->dropForeign(['order_id']); // Drop FK first
                } catch (\Exception $e) {
                    // Foreign key may not exist — silently ignore
                }

                $table->dropColumn('order_id');
            }

            $table->string('order_id')->unique()->after('id'); // Add as unique string
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('order_id');

            // Restore original foreign key column
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
        });
    }
};
