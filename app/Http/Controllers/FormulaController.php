<?php

namespace App\Http\Controllers;

use App\Models\Formula;
use Illuminate\Http\Request;

class FormulaController extends Controller
{
    public function index()
    {
        // Ambil semua data dari tabel formula
        $formulas = Formula::all();
        
        // Kirim data formula ke view
        return view('superadmin.dataformulaSA', compact('formulas'));
    }
}
