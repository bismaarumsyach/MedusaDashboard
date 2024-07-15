<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailFormula extends Model
{
    use HasFactory;
    protected $table = 'detailformula'; // Pastikan nama tabel sudah benar
    protected $fillable = [
        'idformula', 'kode_produk', 'idcoat', 'jumlahdlmgr',
    ];

    public $incrementing = false;
    protected $primaryKey = null;

    public function formula()
    {
        return $this->belongsTo(Formula::class, 'idformula', 'id');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'kode_produk', 'kode_produk');
    }

    public function coat()
    {
        return $this->belongsTo(Coat::class, 'idcoat', 'id');
    }
}
