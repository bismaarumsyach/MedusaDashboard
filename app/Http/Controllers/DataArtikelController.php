<?php

namespace App\Http\Controllers;

use App\Models\Detailinfoproduk;
use App\Models\Infoproduk;
use Illuminate\Http\Request;

class DataArtikelController extends Controller
{
    public function index(Request $request) {
        $search = ''; // Deklarasikan variabel $search
        $query = Infoproduk::query();
    
        // Jika ada parameter pencarian, tambahkan kondisi pencarian
        if ($request->has('search')) {
            $search = $request->input('search');
    
            $query->where(function($q) use ($search) {
                $q->where('judul', 'LIKE', "%{$search}%");
            });
        }
    
        // Ambil data produk dengan paginasi
        $infoproduk = $query->paginate(100); // Mengambil 10 entri per halaman
    
        return view('superadmin.dataartikel', compact('infoproduk', 'search'));
    }

    public function destroy($id)
    {
        // Temukan produk berdasarkan ID
        $infoproduk = Infoproduk::findOrFail($id);

        // Hapus detail produk yang terkait
        Detailinfoproduk::where('idjudul', $id)->delete();

        // Hapus file gambar dari server jika jalurnya valid
        if (!empty($infoproduk->image) && file_exists(public_path($infoproduk->image))) {
            unlink(public_path($infoproduk->image)); // Hapus file gambar
        }

        // Hapus file PDF dari server jika jalurnya valid
        if (!empty($infoproduk->tds) && file_exists(public_path($infoproduk->tds))) {
            unlink(public_path($infoproduk->tds)); // Hapus file PDF
        }

        // Hapus infoproduk
        $infoproduk->delete();

        return redirect()->route('artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }

    public function detail($id)
    {
        $infoproduk = Infoproduk::findOrFail($id);
        $detailinfoproduk = Detailinfoproduk::where('idjudul', $id)->get(); // Mengambil detail berdasarkan idjudul
        return view('superadmin.detailartikel', compact('infoproduk','detailinfoproduk'));
    }

    public function update(Request $request, $id)
    {
        // Validasi data
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'keterangan' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validasi untuk gambar
            'tds' => 'nullable|mimes:pdf|max:5120', // Validasi untuk PDF
            'subjudul.*' => 'required|string|max:255',
            'isi.*' => 'required|string',
        ]);

        // Update infoproduk
        $infoproduk = Infoproduk::findOrFail($id);
        $infoproduk->judul = $request->judul;
        $infoproduk->deskripsi = $request->deskripsi; 
        $infoproduk->keterangan = $request->keterangan; 

        // Proses untuk gambar
        if ($request->hasFile('image')) {
            // Menghapus gambar lama
            if ($infoproduk->image) {
                $oldImagePath = public_path($infoproduk->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath); // Menghapus file lama
                }
            }

            // Upload Gambar Baru
            $image = $request->file('image');
            $imagePath = 'import/assets/img/produk/' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('import/assets/img/produk'), $imagePath);
            $infoproduk->image = $imagePath; // Path gambar yang baru
        }

        // Proses untuk TDS
        if ($request->hasFile('tds')) {
            // Menghapus TDS lama
            if ($infoproduk->tds) {
                $oldPdfPath = public_path($infoproduk->tds);
                if (file_exists($oldPdfPath)) {
                    unlink($oldPdfPath); // Menghapus file lama
                }
            }

            // Upload PDF Baru
            $pdf = $request->file('tds');
            $pdfPath = 'pdfs/' . time() . '.' . $pdf->getClientOriginalExtension();
            $pdf->move(public_path('pdfs'), $pdfPath);
            $infoproduk->tds = $pdfPath; // Path PDF yang baru
        }

        $infoproduk->save(); // Simpan perubahan untuk infoproduk

        // Update detail produk
        foreach ($request->subjudul as $key => $subjudul) {
            $detail = Detailinfoproduk::where('idjudul', $id)->where('id', $key)->first();
            if ($detail) {
                $detail->subjudul = $subjudul; 
                $detail->isi = $request->isi[$key]; 
                $detail->save(); // Simpan perubahan untuk detail
            } else {
                $newDetail = new Detailinfoproduk();
                $newDetail->idjudul = $id;
                $newDetail->subjudul = $subjudul;
                $newDetail->isi = $request->isi[$key];
                $newDetail->save(); // Simpan detail baru
            }
        }

        return redirect()->route('artikel.detail', $id)->with('success', 'Artikel berhasil diupdate.');
    }


    public function create()
    {
        return view('superadmin.tambahartikel');
    }
    
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validasi untuk gambar
            'tds' => 'nullable|mimes:pdf|max:5120', // Validasi untuk PDF
            'judul' => 'required|string|max:255',
            'keterangan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'subjudul.*' => 'required|string|max:255', // Validasi untuk detail
            'isi.*' => 'required|string', // Validasi untuk isi detail
        ]);

        try {
            // Upload Gambar
            $image = $request->file('image');
            $imagePath = 'import/assets/img/produk/' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('import/assets/img/produk'), $imagePath); // Simpan ke public

            // Upload PDF (pastikan file ada sebelum memproses)
            $pdfPath = null; // Inisialisasi dengan null

            if ($request->hasFile('tds')) {
                $pdf = $request->file('tds');
                $pdfPath = 'pdfs/' . time() . '.' . $pdf->getClientOriginalExtension();
                $pdf->move(public_path('pdfs'), $pdfPath); // Simpan ke public
            }

            // Simpan ke database untuk infoproduk
            $infoproduk = new Infoproduk();
            $infoproduk->image = $imagePath; // Path gambar yang disimpan (ke database)
            $infoproduk->judul = $request->judul;
            $infoproduk->keterangan = $request->keterangan;
            $infoproduk->deskripsi = $request->deskripsi;
            $infoproduk->tds = $pdfPath; // Path TDS yang disimpan (ke database, akan null jika tidak ada PDF)
            $infoproduk->save(); // Simpan produk

            // Mendapatkan ID infoproduk yang baru disimpan
            $idInfoproduk = $infoproduk->id;

            // Simpan detail untuk detailinfoproduk
            foreach ($request->subjudul as $index => $subjudul) {
                $detail = new Detailinfoproduk();
                $detail->idjudul = $idInfoproduk; // Mengaitkan detail dengan infoproduk
                $detail->subjudul = $subjudul;
                $detail->isi = $request->isi[$index];
                $detail->save(); // Simpan detail produk
            }

            return redirect()->route('artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->route('artikel.create')->with('error', 'Gagal menambahkan artikel. Silakan coba lagi.');
        }
    }
}
