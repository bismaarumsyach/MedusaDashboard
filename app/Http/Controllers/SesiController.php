<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesiController extends Controller
{
    function index()
    {
        return view('login');
    }
    function login(Request $request){
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ], [
            'username.required' => 'username wajib di isi',
            'password.required' => 'password wajib diisi'
        ]);

        // Mengubah $infologin untuk mencocokkan nama kolom di database
        $infologin = [
            'username' => $request->username, // Di sini gunakan 'name' dari form login
            'password' => $request->password
        ];

        if (Auth::attempt($infologin)) {
            if (Auth::check()) {
                if (Auth::user()->role == 'super_admin') {
                    return redirect('superadmin'); // Ubah ke path yang sesuai
                } elseif (Auth::user()->role == 'admin') {
                    return redirect('admin'); // Ubah ke path yang sesuai
                }
            }
        } else {
            return redirect()->route('login')->withErrors('Username atau password anda salah')->withInput();
        }
    }

    function logout()
    {
        Auth::logout();
        return redirect('');
    }
}

