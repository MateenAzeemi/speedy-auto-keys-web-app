<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('key_type'); // remove old field

            $table->string('name')->nullable();
            $table->string('title')->nullable();
            $table->string('vehicle_make')->nullable()->change(); // already exists, just allowing null
            $table->string('vehicle_model')->nullable()->change();
            $table->string('vehicle_year')->nullable()->change();
            $table->string('programming_type')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->text('programming_notes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('key_type')->nullable(); // add back
            $table->dropColumn([
                'name',
                'title',
                'programming_type',
                'price',
                'description',
                'image',
                'programming_notes',
            ]);
        });
    }
};
