<?php

namespace App\Http\Controllers;

use App\Models\Formula;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query');

        $formulas = Formula::where('kode_warna', 'like', "%$query%")
                           ->orWhere('varian', 'like', "%$query%")
                           ->orWhereHas('user', function($q) use ($query) {
                               $q->where('name', 'like', "%$query%");
                           })
                           ->orWhereHas('mobil', function($q) use ($query) {
                               $q->where('merk', 'like', "%$query%");
                           })
                           ->orWhereHas('model', function($q) use ($query) { // menggunakan 'detailmobil' untuk relasi model
                               $q->where('model', 'like', "%$query%"); // sesuaikan dengan kolom yang diinginkan di model DetailMobil
                           })
                           ->get();

        return view('search', compact('formulas'));
    }

    

}
