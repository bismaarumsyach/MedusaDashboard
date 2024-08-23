<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DataAkunController extends Controller
{


    public function store(Request $request)
{
    // Validasi data
    $request->validate([
        'name' => 'required|string|max:255',
        'username' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'tempat_kerja' => 'nullable|string|max:255',
        'role' => 'required|in:super_admin,admin',
        'password' => 'required|string',
    ]);

    // Buat akun baru
    User::create([
        'name' => $request->name,
        'username' => $request->username,
        'email' => $request->email,
        'tempat_kerja' => $request->tempat_kerja,
        'role' => $request->role,
        'password' => bcrypt($request->password), // Enkripsi password
        'status' => 'aktif', // Default statusnya aktif
    ]);

    // Redirect kembali ke halaman index dengan pesan sukses
    return redirect()->route('akun.index')->with('success', 'Akun berhasil ditambahkan');
}

    public function index(Request $request) {
        $query = User::query();

    // Jika ada parameter pencarian, tambahkan kondisi pencarian
    if ($request->has('search')) {
        $search = $request->input('search');

        $query->where(function($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('username', 'LIKE', "%{$search}%")
              ->orWhere('tempat_kerja', 'LIKE', "%{$search}%")
              ->orWhere('role', 'LIKE', "%{$search}%");
        });
    }
    // Ambil data untuk paginasi
    $akun= $query->paginate(50);

    // Kirim data ke view
    return view('superadmin.dataakun', [
        'akun' => $akun,
        'search' => $request->input('search')
    ]);
    }


    public function destroy($id)
{


    // Cari akun berdasarkan id
    $akun = User::find($id); // Menggunakan find, Laravel akan mencari berdasarkan primary key yang telah disesuaikan
    // Cek apakah akun yang akan dihapus adalah super_admin
    if ($akun->role === 'super_admin') {
        return response()->json(['success' => false, 'message' => 'Akun super_admin tidak dapat dihapus'], 403);
    }
    $akun->delete();
    
    // Mengembalikan respons JSON untuk AJAX
    return response()->json(['success' => true, 'message' => 'Akun berhasil dihapus']);
}

public function toggleStatus($id)
{
    $akun = User::find($id);
    
    if ($akun->role === 'super_admin') {
        return response()->json(['success' => false, 'message' => 'Status super_admin tidak dapat diubah'], 403);
    }
    
    $akun->status = $akun->status === 'aktif' ? 'nonaktif' : 'aktif';
    $akun->save();
    
    return response()->json(['success' => true, 'message' => 'Status akun berhasil diubah']);
}
}
