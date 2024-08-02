<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merek extends Model
{
    use HasFactory;
    protected $table = 'merekmobil'; // Pastikan nama tabel sudah benar
    protected $primaryKey = 'merek';
    public $incrementing = false;
    protected $fillable = ['merek'];
    protected $keyType = 'string';


    public function mobil()
    {
        return $this->hasMany(Mobil::class, 'merek', 'merek');
    }
}
