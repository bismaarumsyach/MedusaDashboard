<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Infoproduk extends Model
{
    use HasFactory;
    protected $table = 'infoproduk';

    public function detailinfoproduk()
    {
        return $this->hasMany(Detailinfoproduk::class, 'idjudul', 'id');
    }
}
