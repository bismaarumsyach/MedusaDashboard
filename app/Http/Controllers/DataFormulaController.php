<?php

namespace App\Http\Controllers;

use App\Models\Formula;
use Illuminate\Http\Request;

class DataFormulaController extends Controller
{
    public function index(Request $request)
{
    // Ambil input pencarian dari query parameter
    $searchTerm = $request->input('search');
    
    // Buat query untuk Formula
    $query = Formula::query();
    
    // Tambahkan kondisi pencarian jika ada
    if ($searchTerm) {
        $query->whereHas('warna', function ($q) use ($searchTerm) {
            $q->where('kode_warna', 'LIKE', "%{$searchTerm}%")
              ->orWhere('nama_warna', 'LIKE', "%{$searchTerm}%");
        })
        ->orWhereHas('mobil', function ($q) use ($searchTerm) {
            $q->where('merek', 'LIKE', "%{$searchTerm}%")
              ->orWhere('model', 'LIKE', "%{$searchTerm}%");
        });
    }
    
    // Hitung total hasil pencarian
    $totalResults = $query->count();
    
    // Ambil data untuk paginasi
    $formulas = $query->paginate(50);
    
    // Kirim data ke view
    return view('superadmin.dataformulaSA', [
        'formulas' => $formulas,
        'search' => $searchTerm,
        'totalResults' => $totalResults
    ]);
}
}
