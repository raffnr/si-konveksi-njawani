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
        Schema::create('produk', function (Blueprint $table) {
            // Sesuai ERD, primary key bukan auto-increment
            $table->char('id_produk', 4)->primary();
            $table->unsignedBigInteger('id_admin');
            $table->string('nama_produk', 50);
            $table->integer('harga');
            $table->timestamps();

            // Definisi Foreign Key
            $table->foreign('id_admin')->references('id_admin')->on('admin')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
