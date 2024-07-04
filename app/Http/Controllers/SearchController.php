<?php

namespace App\Http\Controllers;

use App\Models\DetailFormula;
use App\Models\Formula;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query');

        $formulas = Formula::whereHas('warna', function($q) use ($query){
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
                           ->get();

        return view('superadmin.search', compact('formulas'));
    }

    public function Detailformula($id)
{
    // Mencari detail formula berdasarkan idformula yang cocok dengan $id
    $detailFormula = DetailFormula::where('idformula', $id)->get();

    // Memeriksa apakah detail formula ditemukan
    if (!$detailFormula) {
        abort(404, 'Detail formula not found');
    }

    

    // Tampilkan halaman formulaSA.blade.php dengan data yang diperlukan
    return view('superadmin.formulaSA', compact('detailFormula'));
}
}