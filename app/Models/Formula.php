<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Formula extends Model
{
    
    use HasFactory;
    protected $table = 'formula';

    protected $fillable = [
        'idusers', 'idwarna', 'idmobil', 'varian', 'tahunformula', 'HEX', 'RGBA'
    ];

    // Event untuk mengatur nilai varian
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($formula) {
            // Mengisi 'idwarna' berdasarkan 'kode_warna' jika tersedia
            if (isset($formula->kode_warna) && !empty($formula->kode_warna)) {
                $warna = Warna::where('kode_warna', $formula->kode_warna)->first();
                if ($warna) {
                    $formula->idwarna = $warna->id;
                }
            }

            // Mengisi 'varian' hanya jika status "Disetujui"
            if ($formula->status === 'Disetujui') {
                $latestVarian = Formula::whereHas('warna', function ($query) use ($formula) {
                    $query->where('kode_warna', $formula->warna->kode_warna);
                })->where('status', 'Disetujui')
                  ->max('varian');

                $formula->varian = $latestVarian !== null ? $latestVarian + 1 : 0;
            }
        });

        static::updating(function ($formula) {
            // Mengisi 'varian' hanya jika status berubah menjadi "Disetujui"
            if ($formula->isDirty('status') && $formula->status === 'Disetujui') {
                $latestVarian = Formula::whereHas('warna', function ($query) use ($formula) {
                    $query->where('kode_warna', $formula->warna->kode_warna);
                })->where('status', 'Disetujui')
                  ->max('varian');

                $formula->varian = $latestVarian !== null ? $latestVarian + 1 : 0;
            }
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
