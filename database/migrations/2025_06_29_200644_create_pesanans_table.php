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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->unsignedBigInteger('id_konsumen');
            $table->date('tanggal');
            $table->string('referensi_desain', 255)->nullable();
            $table->integer('total_biaya');
            $table->timestamps();

            // Definisi Foreign Key
            $table->foreign('id_konsumen')->references('id_konsumen')->on('konsumen')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
