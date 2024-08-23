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
    
        $infologin = [
            'username' => $request->username,
            'password' => $request->password
        ];
    
        if (Auth::attempt($infologin)) {
            if (Auth::check()) {
                // Tambahkan pengecekan null untuk Auth::user()
                $user = Auth::user();
                if ($user && $user->status == "nonaktif") {
                    Auth::logout();
                    return redirect()->route('login.page')->withErrors('Akun anda nonaktif, silakan hubungi admin')->withInput();
                }
    
                if ($user->role == 'super_admin') {
                    return redirect('superadmin');
                } elseif ($user->role == 'admin') {
                    return redirect('admin');
                }
            }
        } else {
            return redirect()->route('login.page')->withErrors('Username atau password anda salah')->withInput();
        }
    }

    function logout()
    {
        Auth::logout();
        return redirect('');
    }
}


