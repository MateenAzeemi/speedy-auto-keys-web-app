<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Step 1: Change column type from string to unsignedBigInteger using raw SQL to preserve values
            DB::statement('ALTER TABLE products MODIFY programming_type BIGINT UNSIGNED');

            // Step 2: Add foreign key constraint
            $table->foreign('programming_type')
                ->references('id')
                ->on('programming_types')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop the foreign key first
            $table->dropForeign(['programming_type']);

            // Revert column back to string
            DB::statement('ALTER TABLE products MODIFY programming_type VARCHAR(255)');
        });
    }
};
