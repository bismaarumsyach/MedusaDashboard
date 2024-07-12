<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    use HasFactory;
    protected $table = 'mobil'; // Pastikan nama tabel sudah benar
    protected $fillable = [
        'merek','model','tahun',
    ];

    public function formulas()
    {
        return $this->hasMany(Formula::class, 'idmobil', 'id');
    }
    
    public function merek()
    {
        return $this->belongsTo(Merek::class, 'merek', 'merek');
    }

    public function model()
    {
        return $this->belongsTo(ModelMobil::class, 'model', 'model');
    }
}

