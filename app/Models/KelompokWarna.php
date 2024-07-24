<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelompokWarna extends Model
{
    use HasFactory;
    protected $table = 'kelompokwarna';

    public function warna()
    {
        return $this->hasMany(Warna::class, 'kelompokwarna', 'kelompokwarna');
    }
}
