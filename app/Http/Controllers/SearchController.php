<?php

namespace App\Http\Controllers;

use App\Models\DetailFormula;
use App\Models\Formula;
use App\Models\Produk;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
    $query = $request->input('query');

    // Simpan query dalam session
    $request->session()->put('search_query', $query);

    // Pisahkan query menjadi array kata
    $keywords = explode(' ', $query);

    // Lakukan pencarian dengan kata kunci terpisah
    $formulas = Formula::where(function($query) use ($keywords) {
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
                    })
                    ->get();

    return view('superadmin.search', compact('formulas', 'query'));
    }


    public function showSearchForm(Request $request)
    {
    // Ambil query pencarian dari session
    $query = $request->session()->get('search_query', '');

    // Tampilkan halaman pencarian dengan query dari session
    return view('superadmin.search', compact('query'));
    }


    public function handleFormula(Request $request, $id = null)
    {
    if (!$id) {
        return redirect()->route('formula.open')->with('error', 'ID formula tidak valid');
    }

    // Ambil data detail formula berdasarkan idFormula
    $detailFormula = DetailFormula::where('idformula', $id)->get();

    if ($detailFormula->isEmpty()) {
        abort(404, 'Detail formula not found');
    }

    $amount = $request->input('amount');
    $unit = $request->input('unit');

    $groupedDetails = $detailFormula->groupBy('idcoat');

    foreach ($groupedDetails as $idcoat => $details) {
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
    }

    // Ambil query pencarian dari session
    $query = session('search_query');
    
    // Ambil data formula berdasarkan idFormula
    $formula = Formula::where('id', $id)->first();

    return view('superadmin.formulaSA', compact('groupedDetails', 'id', 'formula'));
    }

    
}