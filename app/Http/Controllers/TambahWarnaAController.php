<?php

namespace App\Http\Controllers;

use App\Models\KelompokWarna;
use App\Models\Warna;
use Illuminate\Http\Request;

class TambahWarnaAController extends Controller
{
    // Menampilkan form input
    public function create(Request $request)
    {
        $kelompokwarna = KelompokWarna::all();
        // Ambil parameter redirect jika ada
        $redirectTo = $request->query('redirect', 'datawarna'); // Default ke 'datawarna' jika parameter tidak ada

    // Pass parameter redirect ke view
    return view('admin.tambahwarnaA', compact('redirectTo', 'kelompokwarna'));
    }

    // Menyimpan data warna
    public function store(Request $request)
{
    // Validasi data
    $request->validate([
        'kode_warna' => 'required|string|max:255',
        'nama_warna' => 'required|string|max:255',
        'kelompokwarna' => 'required|string|max:20',
    ]);

    // Simpan data ke database
    Warna::create([
        'kode_warna' => $request->kode_warna,
        'nama_warna' => $request->nama_warna,
        'kelompokwarna' => $request->kelompokwarna,
    ]);

    // Tentukan tujuan redirect berdasarkan parameter tersembunyi
    $redirectTo = $request->input('redirect', 'datawarna'); // Default ke 'datawarna' jika parameter tidak ada

    if ($redirectTo === 'tambahformula') {
        return redirect()->route('formulaA.create')->with('success', 'Warna berhasil ditambahkan');
    }

    return redirect()->route('formulaA.create')->with('success', 'Warna berhasil ditambahkan');
}

}
