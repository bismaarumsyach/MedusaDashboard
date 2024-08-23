<?php

namespace App\Http\Controllers;

use App\Models\Formula;
use App\Models\Mobil;
use App\Models\User;
use App\Models\Warna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TambahFormulaController extends Controller
{
    public function create()
    {
        $warnas = Warna::all();
        $mobils = Mobil::all();
        return view('superadmin.tambahformula', compact('warnas', 'mobils'));
    }

    public function store(Request $request)
{
    $request->validate([
        'idwarna' => 'required|exists:warna,id',
        'idmobil' => 'required|exists:mobil,id',
        'tahunformula' => 'nullable|digits:4|integer|between:1901,2155',
        'rgba' => 'required|string',
    ]);

    $idusers = Auth::id();
    $userRole = Auth::user()->role;

    $formula = new Formula();
    $formula->idusers = $idusers;
    $formula->idwarna = $request->idwarna;
    $formula->idmobil = $request->idmobil;
    $formula->tahunformula = $request->tahunformula;
    $formula->RGBA = $request->rgba; // Simpan nilai RGBA

    // Status set
    $formula->status = ($userRole === 'super_admin') ? 'Disetujui' : 'Menunggu validasi';

    $formula->save();

    return redirect()->route('lihatdata', ['id' => $formula->id])->with('success', 'Formula berhasil ditambahkan');
    }


}
