<?php

use App\Http\Controllers\AktorController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SesiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route untuk guest (belum login)

    Route::get('/', [SesiController::class, 'index'])->name('login'); // Memberikan nama 'login' pada rute GET /
    Route::post('/', [SesiController::class, 'login']); // Rute POST untuk proses login


//middleware redirect
//Route::middleware(['auth', 'RedirectIfAuthenticated'])->group(function(){
    // Middleware akan mengalihkan pengguna yang sudah login dari rute ini
    //Route::get('../', function(){
        //return redirect('/aktor');
    //});
//});

Route::middleware(['auth'])->group(function(){
    Route::get('/superadmin', function () {
        return view('superadmin.homeSA');
    })->middleware('userAkses:super_admin');
    Route::get('/admin', function () {
        return view('superadmin.homeA');
    })->middleware('userAkses:admin');
    Route::get('/search', function () {
        return view('superadmin.search');
    })->middleware('userAkses:super_admin');;
    
    Route::get('logout', [SesiController::class, 'logout']); // Rute untuk logout
});


Route::get('/formula', [SearchController::class, 'showSearchForm'])->name('formula.search');
Route::get('/formula/search', [SearchController::class, 'search'])->name('formula.search.results');
Route::get('/formula/{id}', [SearchController::class, 'handleFormula'])->name('formula.open');



