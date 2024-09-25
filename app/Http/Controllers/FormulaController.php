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
        $formulas = Formula::paginate(50);
        
        // Kirim data formula ke view
        return view('superadmin.dataformulaSA', compact('formulas'));
    }

    public function lihatData($id)
    {
        // Temukan formula berdasarkan ID
        $formula = Formula::findOrFail($id);

        // Ambil semua produk dan coat
        $produk = Produk::where('jenis_produk', 8)->get();
        $coats = Coat::all();

        // Ambil semua detail formula yang terkait dengan ID formula
        // Kemudian kelompokkan berdasarkan idcoat
        $detailFormula = DetailFormula::where('idformula', $id)
            ->with('coat') // Pastikan relasi coat sudah didefinisikan dalam model DetailFormula
            ->get()
            ->groupBy('idcoat');

        return view('superadmin.lihatdata', [
            'formula' => $formula,
            'detailFormula' => $detailFormula,
            'produk' => $produk,
            'coats' => $coats,
        ]);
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
        $idcoat = $request->input('idcoat');

        // Hapus data dari tabel detailformula berdasarkan idformula dan kode_produk
        $query = DB::table('detailformula')
            ->where('idformula', $idformula)
            ->where('kode_produk', $kode_produk);

        if ($idcoat !== null) {
            $query->where('idcoat', $idcoat);
        } else {
            $query->whereNull('idcoat');
        }

        $query->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }

    public function updateRgba(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'new_rgba' => 'required|string'
        ]);

        // Cari record formula berdasarkan ID
        $formula = Formula::findOrFail($id);

        // Update RGBA baru
        $formula->RGBA = $request->input('new_rgba');
        $formula->save();

        // Redirect ke halaman yang diinginkan
        return redirect()->route('lihatdata', ['id' => $id])->with('success', 'RGBA berhasil diperbarui!');
    }



    public function edit($id)
    {
        $formula = Formula::findOrFail($id);
        return view('superadmin.ubahpratinjau', compact('formula'));
    }


    
}

