<?php

use App\Http\Controllers\AktorController;
use App\Http\Controllers\FormulaController;
use App\Http\Controllers\Search2Controller;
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

Route::middleware(['auth'])->group(function () {
    // Routes for Super Admin
    Route::middleware('userAkses:super_admin')->group(function () {
        Route::get('/superadmin', function () {
            return view('superadmin.homeSA');
        });
        Route::get('/search', function () {
            return view('superadmin.search');
        });
        Route::get('/data', [FormulaController::class, 'index']); // Route for FormulaController
    });
    
    // Routes for Admin
    Route::middleware('userAkses:admin')->group(function () {
        Route::get('/admin', function () {
            return view('admin.homeA');
        });
        Route::get('/searchA', function () {
            return view('admin.searchA');
        });
    });
    
    // Logout Route
    Route::get('logout', [SesiController::class, 'logout']);
    
    // Formula Routes for SearchController
    Route::get('/formula', [SearchController::class, 'showSearchForm'])->name('formula.search');
    Route::get('/formula/search', [SearchController::class, 'search'])->name('formula.search.results');
    Route::get('/formula/{id}', [SearchController::class, 'handleFormula'])->name('formula.open');

    // Formula Routes for Search2Controller (use different routes to avoid conflicts)
    Route::get('/formula2', [Search2Controller::class, 'showSearchForm'])->name('formula2.search');
    Route::get('/formula2/search', [Search2Controller::class, 'search'])->name('formula2.search.results');
    Route::get('/formula2/{id}', [Search2Controller::class, 'handleFormula'])->name('formula2.open');
});


