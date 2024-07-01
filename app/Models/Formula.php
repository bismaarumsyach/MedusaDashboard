<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formula extends Model
{
    use HasFactory;
    protected $table = 'formula';

    protected $fillable = [
        'idusers', 'kode_warna', 'idmobil', 'varian',
    ];

    // Event untuk mengatur nilai varian
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($formula) {
            $latestVarian = Formula::where('kode_warna', $formula->kode_warna)->max('varian');
            $formula->varian = $latestVarian ? $latestVarian + 1 : 1;
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'idusers', 'id');
    }

    public function warna()
    {
        return $this->belongsTo(Warna::class, 'kode_warna', 'kode_warna');
    }

    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'idmobil', 'id');
    }

    public function formulas()
    {
        return $this->hasMany(DetailFormula::class, 'idformula', 'id');
    }

}
