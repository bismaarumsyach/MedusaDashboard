<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coat extends Model
{
    use HasFactory;
    protected $table = 'coat'; // Pastikan nama tabel sudah benar

    public function formulas()
    {
        return $this->hasMany(DetailFormula::class, 'idcoat', 'id');
    }
}
