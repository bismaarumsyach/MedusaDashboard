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
        Schema::create('detailformula', function (Blueprint $table) {
            $table->unsignedBigInteger('idformula'); // Definisikan kolom terlebih dahulu
            $table->foreign('idformula')->references('id')->on('formula');
            $table->unsignedBigInteger('idproduk'); // Definisikan kolom jenis_produk terlebih dahulu
            $table->foreign('idproduk')->references('id')->on('produk');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detailformula');
    }
};
