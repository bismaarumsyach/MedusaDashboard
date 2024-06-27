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
        Schema::create('mobil', function (Blueprint $table) {
            $table->id();
            $table->string('Merk');
            $table->timestamps();
        });
        Schema::create('detailmobil', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idmobil'); // Definisikan kolom terlebih dahulu
            $table->foreign('idmobil')->references('id')->on('mobil');
            $table->string('Model')->nullable();
            $table->string('Tahun')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobil');
    }
};
