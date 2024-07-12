<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merek extends Model
{
    use HasFactory;
    protected $table = 'merekmobil'; // Pastikan nama tabel sudah benar
    protected $fillable = [
        'merek',
    ];

    public function mobil()
    {
        return $this->hasMany(Mobil::class, 'merek', 'merek');
    }
}
