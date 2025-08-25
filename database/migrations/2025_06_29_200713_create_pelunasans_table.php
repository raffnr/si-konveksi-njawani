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
        Schema::create('pelunasan', function (Blueprint $table) {
            $table->id('id_pelunasan');
            $table->unsignedBigInteger('id_pesanan');
            $table->unsignedBigInteger('id_konsumen');
            $table->integer('nominal');
            $table->date('tanggal');
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->timestamps();

            // Foreign Keys
            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->onDelete('cascade');
            $table->foreign('id_konsumen')->references('id_konsumen')->on('konsumen')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelunasan');
    }
};
