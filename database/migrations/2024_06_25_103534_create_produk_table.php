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
        // Testing
        Schema::create('produk', function (Blueprint $table) {
            $table->string('kode_produk',20)->primary();
            $table->unsignedBigInteger('jenis_produk'); // Definisikan kolom jenis_produk terlebih dahulu
            $table->foreign('jenis_produk')->references('id')->on('jenis_produk');
            $table->string('warna_cat')->nullable();
            $table->decimal('massa_jenis', 4, 3);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk_cat');
    }
};
