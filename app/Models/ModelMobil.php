<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModelMobil extends Model
{
    use HasFactory;
    protected $table = 'modelmobil'; // Pastikan nama tabel sudah benar
    protected $fillable = [
        'model',
    ];

    public function mobil()
    {
        return $this->hasMany(Mobil::class, 'model', 'model');
    }
}
