<?php

namespace App\Http\Controllers;

use App\Models\Coat;
use App\Models\DetailFormula;
use App\Models\Produk;
use Illuminate\Http\Request;

class TambahKomponenController extends Controller
{
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'kode_produk' => 'required|string|max:10',
            'jumlahdlmgr' => 'required|regex:/^\d+(\.\d{1,2})?$/', // Validasi angka desimal
        ]);

        // Konversi input jumlahdlmgr untuk memastikan format desimal yang benar
        $jumlahdlmgr = str_replace(',', '.', $request->jumlahdlmgr);

        // Simpan data ke dalam tabel detailformula
        DetailFormula::create([
            'idformula' => $request->idformula,
            'kode_produk' => $request->kode_produk,
            'idcoat' => $request->idcoat,
            'jumlahdlmgr' => $jumlahdlmgr,
        ]);

        // Redirect atau kembalikan respon sesuai kebutuhan aplikasi Anda
        return redirect()->back()->with('success', 'Komponen berhasil ditambahkan');
    }
}
