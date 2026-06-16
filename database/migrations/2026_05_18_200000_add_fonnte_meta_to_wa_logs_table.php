<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wa_logs', function (Blueprint $table) {
            $table->string('request_id')->nullable()->after('error_message');
            $table->string('process_status')->nullable()->after('request_id');
        });
    }

    public function down(): void
    {
        Schema::table('wa_logs', function (Blueprint $table) {
            $table->dropColumn(['request_id', 'process_status']);
        });
    }
};
