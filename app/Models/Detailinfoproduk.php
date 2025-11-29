<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detailinfoproduk extends Model
{
    use HasFactory;
    protected $table = 'detailinfoproduk';

    public function infoproduk()
    {
        return $this->belongsTo(Infoproduk::class, 'idjudul', 'id');
    }
}
