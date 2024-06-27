<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warna extends Model
{
    use HasFactory;

    protected $table = 'warna'; // Pastikan nama tabel sudah benar

    public function formulas()
    {
        return $this->hasMany(Formula::class, 'kode_warna', 'kode_warna');
    }
    public $timestamps = true;
}
