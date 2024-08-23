<?php

namespace App\Http\Controllers;

use App\Models\RasioAux;
use Illuminate\Http\Request;

class DataRasioAuxiliaryController extends Controller
{
    public function index(Request $request)
    {
    $query = RasioAux::query();

    // Jika ada parameter pencarian, tambahkan kondisi pencarian
    if ($request->has('search')) {
        $search = $request->input('search');

        $query->where(function($q) use ($search) {
            $q->where('kode_produk_utama', 'LIKE', "%{$search}%")
              ->orWhere('keterangan', 'LIKE', "%{$search}%")
              ->orWhere('kode_produk_pendukung', 'LIKE', "%{$search}%")
              ->orWhere('keterangan1', 'LIKE', "%{$search}%");
        });
    }

    // Hitung total hasil pencarian
    $totalResults = $query->count();

    // Ambil data untuk paginasi
    $rasios = $query->paginate(50);

    // Kirim data ke view
    return view('superadmin.datarasioauxiliary', [
        'rasios' => $rasios,
        'search' => $request->input('search'),
        'totalResults' => $totalResults
    ]);
    }


    public function destroy($id)
{
    $rasio = RasioAux::findOrFail($id);
    $rasio->delete();

    // Mengembalikan respons JSON untuk AJAX
    return response()->json(['success' => true, 'message' => 'rasio berhasil dihapus']);
}
}
