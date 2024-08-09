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
        Schema::create('rasio', function (Blueprint $table) {
            $table->id();
            $table->string('kode_produk_utama', 20);
            $table->foreign('kode_produk_utama')->references('kode_produk')->on('produk');
            $table->enum('keterangan', ['Sanding', 'Non Sanding'])->nullable();
            $table->string('kode_produk_pendukung', 20);
            $table->foreign('kode_produk_pendukung')->references('kode_produk')->on('produk');
            $table->string('keterangan1')->nullable();
            $table->decimal('rasio', 5, 2); // Rasio perbandingan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rasio');
    }
};
