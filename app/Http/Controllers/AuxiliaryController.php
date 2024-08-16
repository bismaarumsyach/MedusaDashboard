<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\RasioAux;
use Illuminate\Http\Request;

class AuxiliaryController extends Controller
{
    public function index()
{
    // Ambil produk utama yang unik dari tabel RasioAux
    $produkUtama = RasioAux::distinct()->pluck('kode_produk_utama');
    
    // Ambil keterangan1 yang unik untuk setiap kode_produk_utama
    $uniqueProduk = Produk::whereIn('kode_produk', $produkUtama)
                           ->get()
                           ->mapWithKeys(function ($produk) {
                               // Ambil keterangan1 dari rasio yang pertama ditemukan untuk kode_produk_utama
                               $keterangan1 = $produk->rasios->first()->keterangan1 ?? $produk->kode_produk;
                               return [$produk->kode_produk => $keterangan1];
                           });

    return view('superadmin.auxiliary', [
        'uniqueProduk' => $uniqueProduk
    ]);
}

public function calculate(Request $request)
{
    $kodeProdukUtama = $request->input('kode_produk');
    $volume = $request->input('volume');
    $keterangan = $request->input('keterangan'); // Optional

    // Ambil produk utama yang unik dari tabel RasioAux
    $produkUtama = RasioAux::distinct()->pluck('kode_produk_utama');

    // Ambil keterangan1 yang unik untuk setiap kode_produk_utama
    $uniqueProduk = Produk::whereIn('kode_produk', $produkUtama)
                           ->get()
                           ->mapWithKeys(function ($produk) {
                               $keterangan1 = $produk->rasios->first()->keterangan1 ?? $produk->kode_produk;
                               return [$produk->kode_produk => $keterangan1];
                           });

    // Lanjutkan dengan logika perhitungan
    $rasioProduk = RasioAux::where('kode_produk_utama', $kodeProdukUtama)
                ->when($keterangan, function ($query, $keterangan) {
                    return $query->where('keterangan', $keterangan);
                })
                ->get();

    $hasil = [];
    $totalCc = 0;
    $totalGram = 0;

    foreach ($rasioProduk as $rasio) {
        $produk = Produk::where('kode_produk', $rasio->kode_produk_pendukung)->first();
        $cc = $volume * ($rasio->rasio / array_sum($rasioProduk->pluck('rasio')->toArray()));
        $gram = $cc * $produk->massa_jenis;

        $totalCc += $cc;
        $totalGram += $gram;

        $hasil[] = [
            'produk' => $rasio->kode_produk_pendukung,
            'keterangan1' => $rasio->keterangan1,
            'cc' => $cc,
            'gram' => $gram,
        ];
    }

    $totalCcFormatted = number_format($totalCc, 2, ',', '.');
    $totalGramFormatted = number_format($totalGram, 2, ',', '.');

    $availableKeterangan = RasioAux::where('kode_produk_utama', $kodeProdukUtama)
                            ->whereNotNull('keterangan')
                            ->distinct()
                            ->pluck('keterangan');

    return view('superadmin.auxiliary', compact('hasil', 'kodeProdukUtama', 'volume', 'keterangan', 'availableKeterangan', 'totalCcFormatted', 'totalGramFormatted', 'uniqueProduk'));
}
    public function create()
    {
        // Hanya ambil kode_produk di mana jenis_produk bukan "8"
        $produk = Produk::where('jenis_produk', '<>', 8)->pluck('kode_produk', 'kode_produk');
        return view('superadmin.tambahauxiliary', compact('produk'));
    }

    public function store(Request $request)
    {
    // Validasi data jika diperlukan
    $validated = $request->validate([
        'kode_produk_utama' => 'required|string|max:20',
        'keterangan' => 'nullable|string',
        'kode_produk_pendukung' => 'required|string|max:20',
        'keterangan1' => 'nullable|string',
        'rasio' => 'required|numeric|between:0,999.999'
    ]);

    // Simpan data ke tabel rasio
    $rasio = new RasioAux;
    $rasio->kode_produk_utama = $validated['kode_produk_utama'];
    $rasio->keterangan = $validated['keterangan'];
    $rasio->kode_produk_pendukung = $validated['kode_produk_pendukung'];
    $rasio->keterangan1 = $validated['keterangan1'];
    $rasio->rasio = $validated['rasio'];
    $rasio->save();

    // Return response untuk AJAX
    return response()->json(['success' => true]);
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

    public function indexa()
{
    // Ambil produk utama yang unik dari tabel RasioAux
    $produkUtama = RasioAux::distinct()->pluck('kode_produk_utama');
    
    // Ambil keterangan1 yang unik untuk setiap kode_produk_utama
    $uniqueProduk = Produk::whereIn('kode_produk', $produkUtama)
                           ->get()
                           ->mapWithKeys(function ($produk) {
                               // Ambil keterangan1 dari rasio yang pertama ditemukan untuk kode_produk_utama
                               $keterangan1 = $produk->rasios->first()->keterangan1 ?? $produk->kode_produk;
                               return [$produk->kode_produk => $keterangan1];
                           });

    return view('admin.auxiliaryA', [
        'uniqueProduk' => $uniqueProduk
    ]);
}





    public function calculatea(Request $request)
    {
    $kodeProdukUtama = $request->input('kode_produk');
    $volume = $request->input('volume');
    $keterangan = $request->input('keterangan'); // Optional

    $produkUtama = RasioAux::distinct()->pluck('kode_produk_utama');
     // Ambil keterangan1 yang unik untuk setiap kode_produk_utama
    $uniqueProduk = Produk::whereIn('kode_produk', $produkUtama)
     ->get()
     ->mapWithKeys(function ($produk) {
         // Ambil keterangan1 dari rasio yang pertama ditemukan untuk kode_produk_utama
         $keterangan1 = $produk->rasios->first()->keterangan1 ?? $produk->kode_produk;
         return [$produk->kode_produk => $keterangan1];
     });

    $rasioProduk = RasioAux::where('kode_produk_utama', $kodeProdukUtama)
                ->when($keterangan, function ($query, $keterangan) {
                    return $query->where('keterangan', $keterangan);
                })
                ->get();

    $hasil = [];
    $totalCc = 0;
    $totalGram = 0;

    foreach ($rasioProduk as $rasio) {
        $produk = Produk::where('kode_produk', $rasio->kode_produk_pendukung)->first();
        $cc = $volume * ($rasio->rasio / array_sum($rasioProduk->pluck('rasio')->toArray()));
        $gram = $cc * $produk->massa_jenis;

        $totalCc += $cc;
        $totalGram += $gram;

        $hasil[] = [
            'produk' => $rasio->kode_produk_pendukung,
            'keterangan1' => $rasio->keterangan1,
            'cc' => $cc, // Biarkan tetap float
            'gram' => $gram, // Biarkan tetap float
        ];
    }

    // Format totalCc dan totalGram di controller sebelum dikirim ke Blade
    $totalCcFormatted = number_format($totalCc, 2, ',', '.');
    $totalGramFormatted = number_format($totalGram, 2, ',', '.');

    $availableKeterangan = RasioAux::where('kode_produk_utama', $kodeProdukUtama)
                            ->whereNotNull('keterangan')
                            ->distinct()
                            ->pluck('keterangan');

    return view('admin.auxiliaryA', compact('hasil', 'kodeProdukUtama', 'volume', 'keterangan', 'uniqueProduk', 'availableKeterangan', 'totalCcFormatted', 'totalGramFormatted'));
    }

}
