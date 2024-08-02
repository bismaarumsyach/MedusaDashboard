<?php

use App\Http\Controllers\AktorController;
use App\Http\Controllers\DataAkunController;
use App\Http\Controllers\DataFormulaController;
use App\Http\Controllers\DataMobilController;
use App\Http\Controllers\DataProdukController;
use App\Http\Controllers\DataWarnaController;
use App\Http\Controllers\FormulaController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\Search2Controller;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\TambahFormulaController;
use App\Http\Controllers\TambahKomponenController;
use App\Http\Controllers\TambahMobilController;
use App\Http\Controllers\TambahWarnaController;
use App\Http\Controllers\WarnaController;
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

    Route::get('/produk', [ProdukController::class, 'create'])->name('produk.create');
    Route::get('/produk/{param}', [ProdukController::class, 'createdetail'])->name('produk.detail');

    Route::get('/datawarna', [DataWarnaController::class, 'index'])->name('warna.index');
    Route::delete('/datawarna/{id}', [DataWarnaController::class, 'destroy'])->name('warna.destroy');

    Route::get('/datamobil', [DataMobilController::class, 'index'])->name('mobil.index');
    Route::delete('/datamobil/{id}', [DataMobilController::class, 'destroy'])->name('mobil.destroy');
    Route::delete('/hapus-merek/{merek}', [DataMobilController::class, 'hapusMerek'])->name('merek.hapus');
    Route::delete('/hapus-model/{model}', [DataMobilController::class, 'hapusModel'])->name('model.hapus');
    


    Route::get('/dataproduk', [DataProdukController::class, 'index'])->name('produks.index');
    Route::delete('/dataproduk/{kode_produk}', [DataProdukController::class, 'destroy'])->name('produks.destroy');
    Route::get('/tambahproduk', [DataProdukController::class, 'create'])->name('produks.create');
    Route::post('/produks', [DataProdukController::class, 'store'])->name('produks.store');

    Route::get('/dataakun', [DataAkunController::class, 'index'])->name('akun.index');
    Route::delete('/dataakun/{id}', [DataakunController::class, 'destroy'])->name('akun.destroy');
    Route::post('/akuns', [DataAkunController::class, 'store'])->name('akun.store');

    Route::get('/dataformula', [DataFormulaController::class, 'index'])->name('dataformula.index');


    // Formula Routes for Search2Controller (use different routes to avoid conflicts)
    Route::get('/formula2', [Search2Controller::class, 'showSearchForm'])->name('formula2.search');
    Route::get('/formula2/search', [Search2Controller::class, 'search'])->name('formula2.search.results');
    Route::get('/formula2/{id}', [Search2Controller::class, 'handleFormula'])->name('formula2.open');


});


