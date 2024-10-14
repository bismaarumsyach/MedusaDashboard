<?php

namespace App\Http\Controllers;

use App\Models\DetailFormula;
use App\Models\Formula;
use App\Models\Merek;
use App\Models\Mobil;
use App\Models\ModelMobil;
use App\Models\Produk;
use App\Models\RecentFormula;
use App\Models\Warna;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function showSearchForm(Request $request)
    {
    $query = $request->session()->get('search_query', '');

    $mereks = Merek::all();
    $kelompokwarnas = Warna::select('kelompokwarna')->whereNotNull('kelompokwarna')->distinct()->get();
    $tahunformulas = Formula::select('tahunformula')->whereNotNull('tahunformula')->distinct()->get();

    return view('superadmin.search', compact('query', 'mereks', 'kelompokwarnas', 'tahunformulas'));
    }

    public function search(Request $request)
    {
    $query = $request->input('query');
    $merek = $request->input('merek');
    $model = $request->input('model');
    $kelompokwarna = $request->input('kelompokwarna');
    $tahun = $request->input('tahun');

    $request->session()->put('search_query', $query);

    $formulas = Formula::with(['warna', 'mobil'])
                    ->where('status', 'Disetujui')
                    ->when($query, function($queryBuilder) use ($query) {
                        $keywords = explode(' ', $query);
                        $queryBuilder->where(function($query) use ($keywords) {
                            foreach ($keywords as $keyword) {
                                $query->where(function($q) use ($keyword) {
                                    $q->whereHas('warna', function($subQuery) use ($keyword) {
                                            $subQuery->where('kode_warna', 'like', "%$keyword%");
                                        })
                                        ->orWhere('varian', 'like', "%$keyword%")
                                        ->orWhereHas('warna', function($subQuery) use ($keyword) {
                                            $subQuery->where('nama_warna', 'like', "%$keyword%");
                                        })
                                        ->orWhereHas('mobil', function($subQuery) use ($keyword) {
                                            $subQuery->where('merek', 'like', "%$keyword%");
                                        })
                                        ->orWhereHas('mobil', function($subQuery) use ($keyword) {
                                            $subQuery->where('model', 'like', "%$keyword%");
                                        });
                                });
                            }
                        });
                    })
                    ->when($merek, function($queryBuilder) use ($merek) {
                        $queryBuilder->whereHas('mobil', function($query) use ($merek) {
                            $query->where('merek', $merek);
                        });
                    })
                    ->when($model, function($queryBuilder) use ($model) {
                        $queryBuilder->whereHas('mobil', function($query) use ($model) {
                            $query->where('model', $model);
                        });
                    })
                    ->when($kelompokwarna, function($queryBuilder) use ($kelompokwarna) {
                        $queryBuilder->whereHas('warna', function($query) use ($kelompokwarna) {
                            $query->where('kelompokwarna', $kelompokwarna);
                        });
                    })
                    ->when($tahun, function($queryBuilder) use ($tahun) {
                        $queryBuilder->where('tahunformula', $tahun);
                    })
                    ->get();

    $mereks = Merek::all();
    $kelompokwarnas = Warna::select('kelompokwarna')->whereNotNull('kelompokwarna')->distinct()->get();
    $tahunformulas = Formula::select('tahunformula')->whereNotNull('tahunformula')->distinct()->get();

    return view('superadmin.search', compact('formulas', 'query', 'mereks', 'kelompokwarnas', 'tahunformulas', 'merek', 'model', 'kelompokwarna', 'tahun'));
    }

public function getModels(Request $request)
{
    $merek = $request->input('merek');
    $models = Mobil::where('merek', $merek)->whereNotNull('model')->pluck('model');

    return response()->json($models);
}

public function searchByColor(Request $request)
{
    $data = $request->validate([
        'rgba' => 'required|string',
    ]);

    list($r1, $g1, $b1, $a1) = sscanf($data['rgba'], 'rgba(%d, %d, %d, %f)');

    $formulas = Formula::with(['warna', 'mobil'])->get();
    $closestFormulas = [];

    foreach ($formulas as $formula) {
        list($r2, $g2, $b2, $a2) = sscanf($formula->RGBA, 'rgba(%d, %d, %d, %f)');
        $distance = sqrt(
            pow($r1 - $r2, 2) +
            pow($g1 - $g2, 2) +
            pow($b1 - $b2, 2) +
            pow(($a1 * 255) - ($a2 * 255), 2)
        );

        // Tambahkan formula beserta jaraknya ke dalam array
        $closestFormulas[] = [
            'formula' => $formula,
            'distance' => $distance,
        ];
    }

    // Urutkan berdasarkan jarak dan ambil yang terdekat (5 teratas)
    usort($closestFormulas, function ($a, $b) {
        return $a['distance'] <=> $b['distance'];
    });

    // Ambil hanya 5 formula terdekat
    $closestFormulas = array_slice($closestFormulas, 0, 5);

    // Format hasil untuk feedback pola yang diinginkan
    $result = array_map(function($item) {
        return $item['formula'];
    }, $closestFormulas);

    return response()->json($result);
}


public function handleFormula(Request $request, $id = null)
{
    if (!$id) {
        return redirect()->route('formula.open')->with('error', 'ID formula tidak valid');
    }

    $detailFormula = DetailFormula::where('idformula', $id)->get();

    if ($detailFormula->isEmpty()) {
        abort(404, 'Detail formula not found');
    }

    $amount = $request->input('amount');
    $unit = $request->input('unit');

    $groupedDetails = $detailFormula->groupBy('idcoat');

    $totals = []; // Array untuk menyimpan total per idcoat

    foreach ($groupedDetails as $idcoat => $details) {
        $totalJumlah = 0; // Inisialisasi total untuk idcoat saat ini
        
        if ($amount && $unit) {
            if ($unit == 'gram') {
                $totalJumlah = $details->sum('jumlahdlmgr');
                $x = $amount / $totalJumlah;

                foreach ($details as $detail) {
                    $detail->jumlahdlmgr = $detail->jumlahdlmgr * $x;
                }
            } elseif ($unit == 'liter') {
                $totalVolume = 0;
                foreach ($details as $detail) {
                    $produk = Produk::where('kode_produk', $detail->kode_produk)->first();
                    if ($produk) {
                        $volume = ($detail->jumlahdlmgr / 1000) / $produk->massa_jenis;
                        $totalVolume += $volume;
                    }
                }

                $x = $amount / $totalVolume;

                foreach ($details as $detail) {
                    $produk = Produk::where('kode_produk', $detail->kode_produk)->first();
                    if ($produk) {
                        $detail->jumlahdlmgr = ($detail->jumlahdlmgr * $x);
                    }
                }
            }
        }

        // Hitung total setelah modifikasi (jika ada)
        $totals[$idcoat] = $details->sum('jumlahdlmgr');
    }

    // Ambil data formula berdasarkan idFormula
    $formula = Formula::where('id', $id)->first();

    // Simpan ID formula ke tabel recent_formulas
    $userId = auth()->id();

    $recentFormulas = RecentFormula::where('user_id', $userId)
                                   ->orderBy('created_at', 'desc')
                                   ->take(3)
                                   ->pluck('formula_id')->toArray();

    if (in_array($id, $recentFormulas)) {
        RecentFormula::where('user_id', $userId)
                     ->where('formula_id', $id)
                     ->delete();
    }

    RecentFormula::create([
        'user_id' => $userId,
        'formula_id' => $id,
    ]);

    if (count($recentFormulas) >= 3) {
        RecentFormula::where('user_id', $userId)
                     ->where('formula_id', $recentFormulas[2])
                     ->delete();
    }

    return view('superadmin.formulaSA', compact('groupedDetails', 'id', 'formula', 'totals'));
}


    
}