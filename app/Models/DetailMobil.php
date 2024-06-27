<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailMobil extends Model
{
    use HasFactory;
    protected $table = 'detailmobil'; // Pastikan nama tabel sudah benar

    public function formulas()
    {
        return $this->hasMany(Formula::class, 'idmodel', 'id');
    }
}
