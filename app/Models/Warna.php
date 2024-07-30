<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warna extends Model
{
    use HasFactory;

    protected $table = 'warna'; // Pastikan nama tabel sudah benar
    protected $fillable = [
        'kode_warna', 'nama_warna', 'kelompokwarna'
    ];

    public function formulas()
    {
        return $this->hasMany(Formula::class, 'idwarna', 'id');
    }
    public $timestamps = true;

    public function kelompokwarna()
    {
        return $this->belongsTo(KelompokWarna::class, 'kelompokwarna', 'kelompokwarna');
    }
}
