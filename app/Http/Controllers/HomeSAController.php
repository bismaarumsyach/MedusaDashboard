<?php

namespace App\Http\Controllers;

use App\Models\Formula;
use Illuminate\Http\Request;

class HomeSAController extends Controller
{
    public function showHomeSA()
{
    $recentFormulas = session('recent_formulas', []);

    $formulas = Formula::with(['warna', 'mobil'])
                ->whereIn('id', $recentFormulas)
                ->get();

    return view('superadmin.homeSA', compact('formulas'));
}
}
