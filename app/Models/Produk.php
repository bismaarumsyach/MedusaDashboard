<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;
    protected $table = 'produk'; // Pastikan nama tabel sudah benar

    public function formulas()
    {
        return $this->hasMany(DetailFormula::class, 'kode_produk', 'kode_Produk');
    }
}
