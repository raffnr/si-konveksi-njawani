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
        Schema::create('update_pesanan', function (Blueprint $table) {
            $table->id(); // Menambahkan ID unik untuk setiap log update (best practice)
            $table->unsignedBigInteger('id_pesanan');
            $table->unsignedBigInteger('id_admin');
            $table->enum('status_pesanan', ['pending', 'diproses', 'selesai', 'dikirim', 'dibatalkan']);
            $table->timestamp('tanggal_update');

            // Foreign Keys
            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->onDelete('cascade');
            $table->foreign('id_admin')->references('id_admin')->on('admin')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('update_pesanan');
    }
};
