<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AktorController extends Controller
{
    //public function index()
    //{
    //    return "Halo, selamat datang " . Auth::user()->name . "<br>"
    //         . "<a href='/logout'>Logout >></a>";
    //}

    public function superadmin()
    {
        return "Halo, selamat datang superadmin " . Auth::user()->username . "<br>"
             . "<a href='/logout'>Logout >></a>";
    }

    public function admin()
    {
        return "Halo, selamat datang admin " . Auth::user()->username . "<br>"
             . "<a href='/logout'>Logout >></a>";
    }
}
