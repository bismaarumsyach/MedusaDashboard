<?php

namespace App\Http\Controllers;

use App\Models\Merek;
use App\Models\Mobil;
use App\Models\ModelMobil;
use Illuminate\Http\Request;

class DataMobilController extends Controller
{
    public function index(Request $request) {
        $query = Mobil::query();

    // Jika ada parameter pencarian, tambahkan kondisi pencarian
    if ($request->has('search')) {
        $search = $request->input('search');

        $query->where(function($q) use ($search) {
            $q->where('merek', 'LIKE', "%{$search}%")
              ->orWhere('model', 'LIKE', "%{$search}%");
        });
    }
    // Ambil data untuk paginasi
    $mobils= $query->paginate(50);

    // Ambil data merek dan model
    $mereks = Merek::all();
    $models = ModelMobil::all();

    // Kirim data ke view
    return view('superadmin.datamobil', [
        'mobils' => $mobils,
        'search' => $request->input('search'),
        'mereks' => $mereks,
        'models' => $models
    ]);
    }


    public function destroy($id)
    {
        $mobil = Mobil::findOrFail($id);
        $mobil->delete();
    
        // Mengembalikan respons JSON untuk AJAX
        return response()->json(['success' => true, 'message' => 'Data mobil berhasil dihapus']);
    }

    public function hapusMerek($merek)
    {
    // Validasi jika merek ada
    $merek = Merek::find($merek);
    if (!$merek) {
        return response()->json(['message' => 'Merek tidak ditemukan.'], 404);
    }

    // Hapus merek
    $merek->delete();

    return response()->json(['message' => 'Merek berhasil dihapus.']);
    }

    public function hapusModel($model)
    {
    // Validasi jika model ada
    $model = ModelMobil::find($model);
    if (!$model) {
        return response()->json(['message' => 'Model tidak ditemukan.'], 404);
    }

    // Hapus model
    $model->delete();

    return response()->json(['message' => 'Model berhasil dihapus.']);
    }

   
}
