<?php

use App\Http\Controllers\AktorController;
use App\Http\Controllers\FormulaController;
use App\Http\Controllers\Search2Controller;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\TambahFormulaController;
use App\Http\Controllers\TambahKomponenController;
use App\Http\Controllers\TambahMobilController;
use App\Http\Controllers\TambahWarnaController;
use App\Models\Mobil;
use App\Models\ModelMobil;
use Illuminate\Http\Request;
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
        Route::get('/data', [FormulaController::class, 'index'])->name('data');; // Route for FormulaController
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
    // Formula Routes for SearchController
Route::get('/formula', [SearchController::class, 'showSearchForm'])->name('formula.search');
Route::get('/formula/search', [SearchController::class, 'search'])->name('formula.search.results');
Route::get('/formula/{id}', [SearchController::class, 'handleFormula'])->name('formula.open');
Route::get('/get-models', [SearchController::class, 'getModels'])->name('get.models');
    

    // Route untuk menampilkan data berdasarkan ID formula
    Route::get('/lihatdata/{id}', [FormulaController::class, 'lihatData'])->name('lihatdata');

    // Route untuk menghapus data berdasarkan ID formula
    Route::get('/hapusdata/{id}', [FormulaController::class, 'hapusData'])->name('hapusdata');

    Route::post('/hapusdetailformula', [FormulaController::class, 'hapusDetailFormula'])->name('hapusdetailformula');

    Route::get('/tambahformula', [TambahFormulaController::class, 'create'])->name('formula.create');
    Route::post('/formula/store', [TambahFormulaController::class, 'store'])->name('formula.store');

    Route::get('/tambahwarna', [TambahWarnaController::class, 'create'])->name('warna.create');
    Route::post('/warna', [TambahWarnaController::class, 'store'])->name('warna.store');

    Route::get('/tambahmobil', [TambahMobilController::class, 'create'])->name('mobil.create');
    Route::post('/mobil', [TambahMobilController::class, 'store'])->name('mobil.store');

    Route::post('/tambahkomponen', [TambahKomponenController::class, 'store'])->name('tambahkomponen');

    Route::get('/produk', function () {return view('produk');}
    );

    Route::get('/detailproduk', function (Request $request) {
        $param = $request->query('param');
        return view('detailproduk', ['param' => $param]);
    });



    // Formula Routes for Search2Controller (use different routes to avoid conflicts)
    Route::get('/formula2', [Search2Controller::class, 'showSearchForm'])->name('formula2.search');
    Route::get('/formula2/search', [Search2Controller::class, 'search'])->name('formula2.search.results');
    Route::get('/formula2/{id}', [Search2Controller::class, 'handleFormula'])->name('formula2.open');


});


