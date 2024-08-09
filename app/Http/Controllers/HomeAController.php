<?php

namespace App\Http\Controllers;

use App\Models\Formula;
use Illuminate\Http\Request;

class HomeAController extends Controller
{
    public function showHomeA()
    {
    $recentFormulas = session('recent_formulas', []);

    $formulas = Formula::with(['warna', 'mobil'])
                ->whereIn('id', $recentFormulas)
                ->get();

    return view('admin.homeA', compact('formulas'));
    }
}
