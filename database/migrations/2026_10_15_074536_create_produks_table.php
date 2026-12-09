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
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->string('kode_produk'); // Kolom 1
            $table->string('nama_produk'); // Kolom 2
            $table->string('kategori');    // Kolom 3
            $table->integer('harga');      // Kolom 4
            $table->integer('stok');       // Kolom 5
            $table->text('deskripsi');     // Kolom 6
            $table->string('gambar');      // Kolom untuk path/URL gambar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};