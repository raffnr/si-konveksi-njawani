<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom baru ke tabel 'detail_pesanan'.
     */
    public function up(): void
    {
        Schema::table('detail_pesanan', function (Blueprint $table) {
            // Kita akan menambahkan kolom-kolom baru setelah kolom 'kuantitas'
            // agar terlihat lebih rapi di struktur database.
            $table->string('bahan', 100)->after('kuantitas');
            $table->string('warna_bahan', 50)->after('bahan');
            $table->string('ukuran', 50)->after('warna_bahan'); // varchar(50) cukup fleksibel untuk size (misal: S, M, L, XL atau 28, 29, 30)
        });
    }

    /**
     * Reverse the migrations.
     * Menghapus kolom yang ditambahkan di method up().
     */
    public function down(): void
    {
        Schema::table('detail_pesanan', function (Blueprint $table) {
            // Pastikan Anda mendaftarkan kolom dalam array untuk dihapus
            $table->dropColumn(['bahan', 'warna_bahan', 'ukuran']);
        });
    }
};
