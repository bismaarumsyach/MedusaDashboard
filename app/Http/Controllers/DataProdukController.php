<?php

namespace App\Http\Controllers;

use App\Models\JProduk;
use App\Models\Produk;
use Illuminate\Http\Request;

class DataProdukController extends Controller
{
    public function create()
    {
        $jenisProduks = JProduk::all(); // Ambil semua data jenis produk
        return view('superadmin.tambahproduk', compact('jenisProduks'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'jenis_produk' => 'required|exists:jenis_produk,id',
        'kode_produk' => 'required|string|max:10|unique:produk,kode_produk',
        'massa_jenis' => 'required|numeric|min:0',
    ]);
    
    Produk::create([
        'jenis_produk' => $request->jenis_produk,
        'kode_produk' => $request->kode_produk,
        'massa_jenis' => $request->massa_jenis,
    ]);

    return redirect()->route('produks.index')->with('success', 'Produk berhasil ditambahkan');
}

    public function index(Request $request) {
        $query = Produk::query();

    // Jika ada parameter pencarian, tambahkan kondisi pencarian
    if ($request->has('search')) {
        $search = $request->input('search');

        $query->where(function($q) use ($search) {
            $q->where('jenis_produk', 'LIKE', "%{$search}%")
              ->orWhere('kode_produk', 'LIKE', "%{$search}%");
        });
    }
    // Ambil data untuk paginasi
    $produks= $query->paginate(50);

    // Kirim data ke view
    return view('superadmin.dataproduk', [
        'produks' => $produks,
        'search' => $request->input('search')
    ]);
    }


    public function destroy($kode_produk)
{


    // Cari produk berdasarkan kode_produk
    $produks = Produk::find($kode_produk); // Menggunakan find, Laravel akan mencari berdasarkan primary key yang telah disesuaikan
    $produks->delete();
    
    // Mengembalikan respons JSON untuk AJAX
    return response()->json(['success' => true, 'message' => 'Data Produk berhasil dihapus']);
}

}