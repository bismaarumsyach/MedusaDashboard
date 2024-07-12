<?php

namespace App\Http\Controllers;

use App\Models\Merek;
use App\Models\Mobil;
use App\Models\ModelMobil;
use Illuminate\Http\Request;

class TambahMobilController extends Controller
{
    public function create()
    {
        // dapat menambahkan logika lain yang dibutuhkan di sini, misalnya mengambil data merek dan model dari database
        return view('superadmin.tambahmobil');
    }


    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_merek_baru' => 'required|string|max:20',
            'nama_model_baru' => 'required|string|max:20',
            'tahun' => 'nullable|integer|min:1900|max:' . date('Y'), // Contoh validasi tahun
        ]);

        // Menyimpan merek baru jika belum ada
        $merekBaru = Merek::firstOrCreate(['merek' => $request->nama_merek_baru]);

        // Menyimpan model baru jika belum ada
        $modelBaru = Modelmobil::firstOrCreate(['model' => $request->nama_model_baru]);

        // Simpan data mobil ke dalam tabel mobil
        $mobil = new Mobil();
        $mobil->merek = $merekBaru->merek;
        $mobil->model = $modelBaru->model;
        $mobil->tahun = $request->tahun;
        $mobil->save();

        // Redirect ke halaman atau route yang sesuai dengan pesan sukses
        return redirect()->route('formula.create')->with('success', 'Data mobil berhasil ditambahkan');
    }
}
