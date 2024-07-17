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

    // Lakukan pencarian seperti sebelumnya
    $formulas = Formula::whereHas('warna', function($q) use ($query) {
                        $q->where('kode_warna', 'like', "%$query%");
                    })
                    ->orWhere('varian', 'like', "%$query%")
                    ->orWhereHas('user', function($q) use ($query) {
                        $q->where('name', 'like', "%$query%");
                    })
                    ->orWhereHas('warna', function($q) use ($query) {
                        $q->where('nama_warna', 'like', "%$query%");
                    })
                    ->orWhereHas('mobil', function($q) use ($query) {
                        $q->where('merek', 'like', "%$query%");
                    })
                    ->orWhereHas('mobil', function($q) use ($query) {
                        $q->where('model', 'like', "%$query%");
                    })
                    ->get();

    return view('superadmin.search', compact('formulas', 'query'));
}

    public function handleFormula(Request $request, $id = null)
    {
        // Jika $id tidak disediakan, kita set default menjadi null
        if (!$id) {
            return redirect()->route('formula.open')->with('error', 'ID formula tidak valid');
        }

        // Ambil data detail formula berdasarkan idFormula
        $detailFormula = DetailFormula::where('idformula', $id)->get();

        if ($detailFormula->isEmpty()) {
            abort(404, 'Detail formula not found');
        }

        // Periksa apakah ada input tambahan untuk perhitungan
        $amount = $request->input('amount');
        $unit = $request->input('unit');

        if ($amount && $unit) {
            if ($unit == 'gram') {
                $totalJumlah = $detailFormula->sum('jumlahdlmgr');
                $x = $amount / $totalJumlah;

                foreach ($detailFormula as $detail) {
                    $detail->jumlahdlmgr = $detail->jumlahdlmgr * $x;
                }
            } elseif ($unit == 'liter') {
                $totalVolume = 0;
                foreach ($detailFormula as $detail) {
                    $produk = Produk::where('kode_produk', $detail->kode_produk)->first();
                    if ($produk) {
                        $volume = ($detail->jumlahdlmgr / 1000) / $produk->massa_jenis;
                        $totalVolume += $volume;
                    }
                }

                $x = $amount / $totalVolume;

                foreach ($detailFormula as $detail) {
                    $produk = Produk::where('kode_produk', $detail->kode_produk)->first();
                    if ($produk) {
                        $detail->jumlahdlmgr = ($detail->jumlahdlmgr * $x);
                    }
                }
            }
        }
        // Ambil query pencarian dari session
         $query = session('search_query');

        // Ambil data formula berdasarkan idFormula
    $formula = Formula::where('id', $id)->first();


        // Tampilkan halaman formulaSA.blade.php dengan data yang diperlukan
        return view('superadmin.formulaSA', compact('detailFormula', 'id', 'formula'));
    }


    public function showSearchForm(Request $request)
    {
    // Ambil query pencarian dari session
    $query = $request->session()->get('search_query', '');

    // Tampilkan halaman pencarian dengan query dari session
    return view('superadmin.search', compact('query'));
    }


    
}