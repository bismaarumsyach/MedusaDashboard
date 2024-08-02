<?php

namespace App\Http\Controllers;

use App\Models\Warna;
use Illuminate\Http\Request;

class DataWarnaController extends Controller
{
    public function index(Request $request)
    {
    $query = Warna::query();

    // Jika ada parameter pencarian, tambahkan kondisi pencarian
    if ($request->has('search')) {
        $search = $request->input('search');

        $query->where(function($q) use ($search) {
            $q->where('kode_warna', 'LIKE', "%{$search}%")
              ->orWhere('nama_warna', 'LIKE', "%{$search}%")
              ->orWhere('kelompokwarna', 'LIKE', "%{$search}%");
        });
    }

    // Hitung total hasil pencarian
    $totalResults = $query->count();

    // Ambil data untuk paginasi
    $warnas = $query->paginate(50);

    // Kirim data ke view
    return view('superadmin.datawarna', [
        'warnas' => $warnas,
        'search' => $request->input('search'),
        'totalResults' => $totalResults
    ]);
    }


    public function destroy($id)
{
    $warna = Warna::findOrFail($id);
    $warna->delete();

    // Mengembalikan respons JSON untuk AJAX
    return response()->json(['success' => true, 'message' => 'Warna berhasil dihapus']);
}



}
