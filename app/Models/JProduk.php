<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JProduk extends Model
{
    use HasFactory;
    protected $table = 'jenis_produk'; // Pastikan nama tabel sudah benar

    public function produk()
    {
        return $this->hasMany(produk::class, 'jenis_produk', 'id');
    }
}
