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
        Schema::table('users', function (Blueprint $table) {
            // Kita tambah kolom 'role' setelah kolom 'email'
            // Default-nya 'user' (jadi kalau ada orang daftar, otomatis jadi user biasa)
            $table->string('role')->default('user')->after('email'); 
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Ini buat jaga-jaga kalau mau membatalkan migrasi
            $table->dropColumn('role');
        });
    }
};
