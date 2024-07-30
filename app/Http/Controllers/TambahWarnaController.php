<?php

namespace App\Http\Controllers;

use App\Models\KelompokWarna;
use App\Models\Warna;
use Illuminate\Http\Request;

class TambahWarnaController extends Controller
{
    // Menampilkan form input
    public function create()
    {
        $kelompokwarna = KelompokWarna::all();
        return view('superadmin.tambahwarna', compact('kelompokwarna'));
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

        // Redirect dan tampilkan pesan sukses
        return redirect()->route('formula.create')->with('success', 'Warna berhasil ditambahkan');
    }
}
