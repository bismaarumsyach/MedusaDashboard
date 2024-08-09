<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RasioAux extends Model
{
    use HasFactory;
    protected $table = 'rasio'; // Pastikan nama tabel sudah benar
    protected $fillable = [
        'kode_produk_utama','kode_produk_pendukung','rasio',
    ];

    public function utama()
    {
        return $this->belongsTo(Produk::class, 'kode_produk', 'kode_produk_utama');
    }
    
    public function pendukung()
    {
        return $this->belongsTo(Produk::class, 'kode_produk', 'kode_produk_pendukung');
    }
}
