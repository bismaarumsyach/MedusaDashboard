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
        Schema::create('detailinfoproduk', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idjudul'); // Definisikan kolom terlebih dahulu
            $table->foreign('idjudul')->references('id')->on('infoproduk');
            $table->string('subjudul');
            $table->text('isi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detailinfoproduk');
    }
};
