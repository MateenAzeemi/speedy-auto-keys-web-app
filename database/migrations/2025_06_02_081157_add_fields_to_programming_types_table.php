<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programming_types', function (Blueprint $table) {
            $table->text('procedure')->nullable()->after('name');
            $table->text('message_if_locksmith')->nullable()->after('procedure');
            $table->text('message_if_no_locksmith')->nullable()->after('message_if_locksmith');
        });
    }

    public function down(): void
    {
        Schema::table('programming_types', function (Blueprint $table) {
            $table->dropColumn(['procedure', 'message_if_locksmith', 'message_if_no_locksmith']);
        });
    }
};
