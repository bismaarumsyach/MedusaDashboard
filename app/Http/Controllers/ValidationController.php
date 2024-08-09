<?php

namespace App\Http\Controllers;

use App\Models\Formula;
use Illuminate\Http\Request;

class ValidationController extends Controller
{
    // Menampilkan semua formula yang belum divalidasi
    public function index()
    {
        $formulas = Formula::where('status', 'Menunggu validasi')->get();
        return view('superadmin.validasi', compact('formulas'));
    }

    // Metode untuk memvalidasi formula
    public function validateFormula(Request $request, $id)
    {
    $request->validate([
        'status' => 'required|in:Disetujui,Ditolak',
        'keterangan' => 'nullable|string|max:255',  // Validasi keterangan
    ]);

    $formula = Formula::findOrFail($id);
    $formula->status = $request->status;
    $formula->keterangan = $request->keterangan;  // Simpan keterangan

    $formula->save();

    return redirect()->route('validasi.index')->with('success', 'Formula berhasil divalidasi.');
    }

}
