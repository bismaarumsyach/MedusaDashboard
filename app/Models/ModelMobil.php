<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModelMobil extends Model
{
    use HasFactory;
    protected $table = 'modelmobil'; // Pastikan nama tabel sudah benar
    protected $primaryKey = 'model';
    public $incrementing = false;
    protected $fillable = ['model'];
    protected $keyType = 'string';

    public function mobil()
    {
        return $this->hasMany(Mobil::class, 'model', 'model');
    }
}
