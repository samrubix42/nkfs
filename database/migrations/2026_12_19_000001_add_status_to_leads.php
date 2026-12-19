<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['enquiries', 'partner_requests'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('status', 20)->default('new')->index();
                $table->text('notes')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['enquiries', 'partner_requests'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropIndex(['status']);
                $table->dropColumn(['status', 'notes']);
            });
        }
    }
};
