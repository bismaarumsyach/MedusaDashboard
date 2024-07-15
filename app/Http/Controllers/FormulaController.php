<?php

namespace App\Http\Controllers;

use App\Models\Coat;
use App\Models\DetailFormula;
use App\Models\Formula;
use App\Models\Mobil;
use App\Models\Produk;
use App\Models\User;
use App\Models\Warna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FormulaController extends Controller
{
    public function index()
    {
        // Ambil semua data dari tabel formula
        $formulas = Formula::all();
        
        // Kirim data formula ke view
        return view('superadmin.dataformulaSA', compact('formulas'));
    }

    public function lihatData($id)
{
    $formula = Formula::find($id);
    
    // Ambil semua produk
    $produk = Produk::all();
    $coats = Coat::all();
    
    $detailFormula = DetailFormula::where('idformula', $id)->get();
    
    return view('superadmin.lihatdata', compact('formula', 'detailFormula', 'produk', 'coats'));
}

public function hapusData($id)
    {
    // Hapus data formula berdasarkan ID
    $formula = Formula::find($id);
    
    if ($formula) {
        // Hapus data detail formula yang terkait
        DetailFormula::where('idformula', $id)->delete();
        $formula->delete();
    }
    
    // Redirect ke halaman sebelumnya dengan pesan sukses
    return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }

public function hapusDetailFormula(Request $request)
    {
    $idformula = $request->input('idformula');
    $kode_produk = $request->input('kode_produk');

    // Hapus data dari tabel detailformula berdasarkan idformula dan kode_produk
    DB::table('detailformula')
        ->where('idformula', $idformula)
        ->where('kode_produk', $kode_produk)
        ->delete();

    return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }

    
}

