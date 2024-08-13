<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;
    protected $table = 'produk'; // Pastikan nama tabel sudah benar
    protected $fillable = [
        'jenis_produk', 'kode_produk', 'massa_jenis'
    ];
    protected $primaryKey = 'kode_produk';
     // Jika primary key bertipe string
     protected $keyType = 'string';

    public function formulas()
    {
        return $this->hasMany(DetailFormula::class, 'kode_produk', 'kode_Produk');
    }

    public function jenisProduk()
    {
        return $this->belongsTo(JProduk::class, 'jenis_produk', 'id');
    }

    // Di model Produk
    public function rasios()
    {
    return $this->hasMany(RasioAux::class, 'kode_produk_pendukung', 'kode_produk');
    }

}
