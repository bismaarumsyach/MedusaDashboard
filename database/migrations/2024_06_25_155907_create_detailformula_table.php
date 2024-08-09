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
            $table->string('kode_produk',20); // Definisikan kolom jenis_produk terlebih dahulu
            $table->foreign('kode_produk')->references('kode_produk')->on('produk');
            $table->unsignedBigInteger('idcoat')->nullable(); // Definisikan kolom terlebih dahulu
            $table->foreign('idcoat')->references('id')->on('coat');
            $table->decimal('jumlahdlmgr', 8, 2);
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
