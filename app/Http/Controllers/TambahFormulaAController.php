<?php

namespace App\Http\Controllers;

use App\Models\Formula;
use App\Models\Mobil;
use App\Models\Warna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TambahFormulaAController extends Controller
{
    public function create()
    {
        $warnas = Warna::all();
        $mobils = Mobil::all();
        return view('admin.tambahformulaA', compact('warnas', 'mobils'));
    }

    public function store(Request $request)
    {
    $request->validate([
        'idwarna' => 'required|exists:warna,id',
        'idmobil' => 'required|exists:mobil,id',
        'tahunformula' => 'nullable|digits:4|integer|between:1901,2155',
    ]);

    $idusers = Auth::id();

    $formula = new Formula();
    $formula->idusers = $idusers;
    $formula->idwarna = $request->idwarna;
    $formula->idmobil = $request->idmobil;
    $formula->tahunformula = $request->tahunformula;
    $formula->save();

    // Arahkan pengguna ke halaman detail formula berdasarkan id
    return redirect()->route('lihatdataA', ['id' => $formula->id])->with('success', 'Formula berhasil ditambahkan');
    }
}
