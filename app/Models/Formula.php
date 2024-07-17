<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formula extends Model
{
    use HasFactory;
    protected $table = 'formula';

    protected $fillable = [
        'idusers', 'idwarna', 'idmobil', 'varian','tahunformula'
    ];

    // Event untuk mengatur nilai varian
    protected static function boot()
{
    parent::boot();

    static::creating(function ($formula) {
        // Asumsikan tabel 'formula' memiliki foreign key 'warna_id' yang mereferensi ke 'warna.id'
        if (isset($formula->kode_warna) && !empty($formula->kode_warna)) {
            $warna = Warna::where('kode_warna', $formula->kode_warna)->first();
            if ($warna) {
                $formula->idwarna = $warna->id;
            } 
        } 

        $latestVarian = Formula::whereHas('warna', function ($query) use ($formula) {
            $query->where('kode_warna', $formula->warna->kode_warna);
        })->max('varian');
        $formula->varian = $latestVarian ? $latestVarian + 1 : 1;
    });
}

    public function user()
    {
        return $this->belongsTo(User::class, 'idusers', 'id');
    }

    public function warna()
    {
        return $this->belongsTo(Warna::class, 'idwarna', 'id');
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
