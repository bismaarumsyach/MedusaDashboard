<?php

namespace App\Http\Controllers;

use App\Models\DetailFormula;
use App\Models\Produk;
use Illuminate\Http\Request;

class CalculateController extends Controller
{
    public function calculate(Request $request)
    {
        $amount = $request->input('amount');
        $unit = $request->input('unit');
        $idFormula = $request->input('idFormula'); // Ensure this input is passed from the form

        // Ambil data detail formula berdasarkan idFormula
        $detailFormula = DetailFormula::where('idformula', $idFormula)->get();

        if ($unit == 'gram') {
            $totalJumlah = $detailFormula->sum('jumlahdlmgr');
            $x = $amount / $totalJumlah;

            foreach ($detailFormula as $detail) {
                $detail->jumlahdlmgr = $detail->jumlahdlmgr * $x;
            }
        } elseif ($unit == 'liter') {
            $totalVolume = 0;
            foreach ($detailFormula as $detail) {
                $produk = Produk::where('kode_produk', $detail->kode_produk)->first();
                if ($produk) {
                    $volume = ($detail->jumlahdlmgr / 1000) / $produk->massa_jenis;
                    $totalVolume += $volume;
                }
            }

            $x = $amount / $totalVolume;

            foreach ($detailFormula as $detail) {
                $produk = Produk::where('kode_produk', $detail->kode_produk)->first();
                if ($produk) {
                    $detail->jumlahdlmgr = ($detail->jumlahdlmgr * $x);
                }
            }
        }

        // Tampilkan halaman formulaSA.blade.php dengan data yang diperbarui
        return view('superadmin.formulaSA', compact('detailFormula'));
    }
}
