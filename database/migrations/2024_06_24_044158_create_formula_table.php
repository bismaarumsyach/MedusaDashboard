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
            $table->unsignedBigInteger('idusers'); // Definisikan kolom terlebih dahulu
            $table->foreign('idusers')->references('id')->on('users');
            $table->unsignedBigInteger('idwarna'); // Definisikan kolom terlebih dahulu
            $table->foreign('idwarna')->references('id')->on('warna');
            $table->unsignedBigInteger('idmobil')->nullable(); // Definisikan kolom terlebih dahulu
            $table->foreign('idmobil')->references('id')->on('mobil');
            $table->integer('varian');
            $table->year('tahunformula')->nullable();
            $table->string('hex')->nullable();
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
