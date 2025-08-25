<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom 'foto_profil' ke tabel 'konsumen'.
     */
    public function up(): void
    {
        Schema::table('konsumen', function (Blueprint $table) {
            $table->string('foto_profil')->nullable()->after('no_telepon');
        });
    }

    /**
     * Reverse the migrations.
     * Menghapus kolom 'foto_profil' jika migrasi di-rollback.
     */
    public function down(): void
    {
        Schema::table('konsumen', function (Blueprint $table) {
            $table->dropColumn('foto_profil');
        });
    }
};
