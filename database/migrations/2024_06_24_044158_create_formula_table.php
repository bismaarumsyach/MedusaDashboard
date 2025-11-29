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
        Schema::create('formula', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idusers')->nullable();
            $table->foreign('idusers')->references('id')->on('users');
            $table->unsignedBigInteger('idwarna');
            $table->foreign('idwarna')->references('id')->on('warna');
            $table->unsignedBigInteger('idmobil')->nullable();
            $table->foreign('idmobil')->references('id')->on('mobil');
            $table->integer('varian')->nullable();
            $table->year('tahunformula')->nullable();
            $table->string('RGBA')->nullable();
            $table->string('HEX')->nullable();
            $table->enum('status', ['Menunggu validasi', 'Disetujui', 'Ditolak'])->default('Menunggu validasi');
            $table->string('keterangan')->nullable(); // Hapus 'after'
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formula');
    }
};
