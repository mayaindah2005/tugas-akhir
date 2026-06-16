<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            DB::statement('ALTER TABLE loans MODIFY tanggal_pinjam DATETIME');
            DB::statement('ALTER TABLE loans MODIFY rencana_tanggal_kembali DATETIME');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            DB::statement('ALTER TABLE loans MODIFY tanggal_pinjam DATE');
            DB::statement('ALTER TABLE loans MODIFY rencana_tanggal_kembali DATE');
        });
    }
};
