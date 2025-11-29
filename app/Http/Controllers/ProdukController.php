<?php

namespace App\Http\Controllers;

use App\Models\Detailinfoproduk;
use App\Models\Infoproduk;
use Illuminate\Http\Request;
use Symfony\Polyfill\Intl\Idn\Info;

class ProdukController extends Controller
{
    public function create()
    {
        return view('superadmin.produkSA');
    }

    public function createdetail($param)
    {
        // Validasi parameter jika perlu
        if (!in_array($param, [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11])) {
            abort(404); // Parameter tidak valid, tampilkan halaman 404
        }

        // Kirim parameter ke view
        return view('superadmin.detailprodukSA', compact('param'));
    }

    public function create2()
    {
        // Mengambil semua data produk dari database
        $products = Infoproduk::all();
        
        // Mengembalikan view dengan data produk
        return view('superadmin.produk', compact('products')); 
    }

    public function show($id)
    {
        $artikel = Infoproduk::findOrFail($id); // Mengambil artikel berdasarkan ID
        $dproducts = Detailinfoproduk::where('idjudul', $id)->get(); // Ganti dengan hubungan yang sesuai jika ada
        return view('superadmin.detailproduk', compact('artikel','dproducts')); // Pastikan untuk membuat view artikel/show.blade.php
    }

}
