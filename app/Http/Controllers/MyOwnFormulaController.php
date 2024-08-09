<?php

namespace App\Http\Controllers;

use App\Models\Formula;
use Illuminate\Http\Request;

class MyOwnFormulaController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');
    $userId = auth()->id(); // Ambil ID pengguna yang sedang login

    // Filter formula berdasarkan user dan pencarian jika ada
    $formulas = Formula::where('idusers', $userId)
    ->when($search, function ($query, $search) {
        return $query->whereHas('warna', function ($query) use ($search) {
            $query->where('kode_warna', 'like', "%{$search}%")
                  ->orWhere('nama_warna', 'like', "%{$search}%");
        })
        ->orWhereHas('mobil', function ($query) use ($search) {
            $query->where('merek', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
        })
        ->orWhereHas('user', function($query) use ($search) {
            $query->where('name', 'like', "%{$search}%");
        });
    })
    ->with(['user', 'warna', 'mobil'])
    ->paginate(50);


    return view('superadmin.myownformula', compact('formulas', 'search'));
}
}
