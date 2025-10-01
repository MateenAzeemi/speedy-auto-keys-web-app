<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop the unique index from the email column
            $table->dropUnique(['email']);

            // Optional: if you want to explicitly redefine the column
            $table->string('email')->change();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Re-apply the unique index on email
            $table->unique('email');
        });
    }
};
