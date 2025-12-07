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
        Schema::table('pesans', function (Blueprint $table) {
            // Kolom 'balasan' boleh kosong (nullable) karena pas tamu kirim, kan belum dibalas
            $table->text('balasan')->nullable()->after('ucapan');
        });
    }

    public function down(): void
    {
        Schema::table('pesans', function (Blueprint $table) {
            $table->dropColumn('balasan');
        });
    }
};
