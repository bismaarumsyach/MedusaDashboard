<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdukAController extends Controller
{
    public function create()
    {
        return view('admin.produkA');
    }

    public function createdetail($param)
    {
        // Validasi parameter jika perlu
        if (!in_array($param, [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11])) {
            abort(404); // Parameter tidak valid, tampilkan halaman 404
        }

        // Kirim parameter ke view
        return view('admin.detailprodukA', compact('param'));
    }
}
