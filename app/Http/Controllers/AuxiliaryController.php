<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\RasioAux;
use Illuminate\Http\Request;

class AuxiliaryController extends Controller
{
    public function index()
    {
        // Ambil produk yang hanya ada di kode_produk_utama dan jenis_produk-nya bukan 8
        $produkUtama = RasioAux::distinct()->pluck('kode_produk_utama');
        $produks = Produk::whereIn('kode_produk', $produkUtama)->where('jenis_produk', '!=', 8)->get();

        return view('superadmin.auxiliary', compact('produks'));
    }

    // AuxiliaryController.php
    public function calculate(Request $request)
    {
    $kodeProdukUtama = $request->input('kode_produk');
    $volume = $request->input('volume');
    $keterangan = $request->input('keterangan'); // Optional

    // Ambil produk yang hanya ada di kode_produk_utama dan jenis_produk-nya bukan 8
    $produkUtama = RasioAux::distinct()->pluck('kode_produk_utama');
    $produks = Produk::whereIn('kode_produk', $produkUtama)->where('jenis_produk', '!=', 8)->get();

    // Ambil data rasio dari database berdasarkan produk utama
    $rasioProduk = RasioAux::where('kode_produk_utama', $kodeProdukUtama)
                ->when($keterangan, function ($query, $keterangan) {
                    return $query->where('keterangan', $keterangan);
                })
                ->get();

    $hasil = [];
    $totalCc = 0;
    $totalGram = 0;

    // Kalkulasi cc dan gram untuk setiap produk pendukung
    foreach ($rasioProduk as $rasio) {
        $produk = Produk::where('kode_produk', $rasio->kode_produk_pendukung)->first();
        $cc = $volume * ($rasio->rasio / array_sum($rasioProduk->pluck('rasio')->toArray()));
        $gram = $cc * $produk->massa_jenis;

        // Batasi cc dan gram menjadi 2 angka di belakang koma
        $cc = number_format($cc, 2);
        $gram = number_format($gram, 2);

        $hasil[] = [
            'produk' => $rasio->kode_produk_pendukung,
            'keterangan1' => $rasio->keterangan1,
            'cc' => $cc,
            'gram' => $gram,
        ];

        $totalCc += $cc;
        $totalGram += $gram;
    }

    // Ambil semua keterangan yang tersedia untuk produk utama yang dipilih
    $availableKeterangan = RasioAux::where('kode_produk_utama', $kodeProdukUtama)
                            ->whereNotNull('keterangan')
                            ->distinct()
                            ->pluck('keterangan');

    // Kirim total ke view
    return view('superadmin.auxiliary', compact('hasil', 'kodeProdukUtama', 'volume', 'keterangan', 'produks', 'availableKeterangan', 'totalCc', 'totalGram'));
    }


    // AuxiliaryController.php
    public function getKeterangan($kode_produk_utama)
    {
    // Ambil keterangan yang unik (distinct) yang sesuai dengan kode_produk_utama dari database
    $keterangan = RasioAux::where('kode_produk_utama', $kode_produk_utama)
                           ->whereNotNull('keterangan')
                           ->distinct()
                           ->pluck('keterangan')
                           ->toArray();

    return response()->json(['keterangan' => $keterangan]);
}


}
