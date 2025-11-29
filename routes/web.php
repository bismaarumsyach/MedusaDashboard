<?php

use App\Http\Controllers\AktorController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\AuxiliaryController;
use App\Http\Controllers\DataAkunController;
use App\Http\Controllers\DataArtikelController;
use App\Http\Controllers\DataFormulaController;
use App\Http\Controllers\DataMobilController;
use App\Http\Controllers\DataProdukController;
use App\Http\Controllers\DataRasioAuxiliaryController;
use App\Http\Controllers\DataWarnaController;
use App\Http\Controllers\FormulaAController;
use App\Http\Controllers\FormulaController;
use App\Http\Controllers\HomeAController;
use App\Http\Controllers\HomeSAController;
use App\Http\Controllers\MyOwnFormulaAController;
use App\Http\Controllers\MyOwnFormulaController;
use App\Http\Controllers\ProdukAController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\Search2Controller;
use App\Http\Controllers\SearchAController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\TambahFormulaAController;
use App\Http\Controllers\TambahFormulaController;
use App\Http\Controllers\TambahKomponenAController;
use App\Http\Controllers\TambahKomponenController;
use App\Http\Controllers\TambahMobilAController;
use App\Http\Controllers\TambahMobilController;
use App\Http\Controllers\TambahWarnaAController;
use App\Http\Controllers\TambahWarnaController;
use App\Http\Controllers\ValidationController;
use App\Http\Controllers\WarnaController;
use App\Models\Infoproduk;
use App\Models\Mobil;
use App\Models\ModelMobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

// Rute untuk halaman login
Route::get('/', [SesiController::class, 'index'])->name('login.page'); // Memberikan nama 'login' pada rute GET /
Route::post('/', [SesiController::class, 'login']); // Rute POST untuk proses login

// Rute untuk permintaan reset password
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// Rute untuk menampilkan halaman reset password
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');

// Rute untuk memproses reset password
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');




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
        Route::get('/superadmin', [HomeSAController::class, 'showHomeSA'])->name('superadmin.home');
        // Formula Routes for SearchController
        Route::get('/formula', [SearchController::class, 'showSearchForm'])->name('formula.search');
        Route::get('/formula/search', [SearchController::class, 'search'])->name('formula.search.results');
        Route::get('/formula/{id}', [SearchController::class, 'handleFormula'])->name('formula.open');
        Route::get('/get-models', [SearchController::class, 'getModels'])->name('get.models');
        Route::post('/formula/bycolor', [SearchController::class, 'searchByColor'])->name('formula.search.byColor');

        
        Route::get('/data', [FormulaController::class, 'index'])->name('data'); 
        Route::get('/dataformula', [DataFormulaController::class, 'index'])->name('dataformula.index');
        // Route untuk menampilkan data berdasarkan ID formula
        Route::get('/lihatdata/{id}', [FormulaController::class, 'lihatData'])->name('lihatdata');
        Route::get('/formula/ubahpratinjau/{id}', [FormulaController::class, 'edit'])->name('formula.ubahpratinjau');
        Route::post('/formula/update-rgba/{id}', [FormulaController::class, 'updateRgba'])->name('formula.update-rgba');
        // Route untuk menghapus data berdasarkan ID formula
        Route::get('/hapusdata/{id}', [FormulaController::class, 'hapusData'])->name('hapusdata');

        Route::post('/tambahkomponen', [TambahKomponenController::class, 'store'])->name('tambahkomponen');
        Route::post('/hapusdetailformula', [FormulaController::class, 'hapusDetailFormula'])->name('hapusdetailformula');

        Route::get('/tambahformula', [TambahFormulaController::class, 'create'])->name('formula.create');
        Route::post('/formula/store', [TambahFormulaController::class, 'store'])->name('formula.store');
        Route::get('/dataformula', [DataFormulaController::class, 'index'])->name('dataformula.index');

        Route::get('/datawarna', [DataWarnaController::class, 'index'])->name('warna.index');
        Route::delete('/datawarna/{id}', [DataWarnaController::class, 'destroy'])->name('warna.destroy');
        Route::get('/tambahwarna', [TambahWarnaController::class, 'create'])->name('warna.create');
        Route::post('/warna', [TambahWarnaController::class, 'store'])->name('warna.store');

        Route::get('/tambahmobil', [TambahMobilController::class, 'create'])->name('mobil.create');
        Route::post('/mobil', [TambahMobilController::class, 'store'])->name('mobil.store');
        Route::get('/datamobil', [DataMobilController::class, 'index'])->name('mobil.index');
        Route::delete('/datamobil/{id}', [DataMobilController::class, 'destroy'])->name('mobil.destroy');
        Route::delete('/hapus-merek/{merek}', [DataMobilController::class, 'hapusMerek'])->name('merek.hapus');
        Route::delete('/hapus-model/{model}', [DataMobilController::class, 'hapusModel'])->name('model.hapus');

        Route::get('/dataproduk', [DataProdukController::class, 'index'])->name('produks.index');
        Route::delete('/dataproduk/{kode_produk}', [DataProdukController::class, 'destroy'])->name('produks.destroy');
        Route::get('/tambahproduk', [DataProdukController::class, 'create'])->name('produks.create');
        Route::post('/produks', [DataProdukController::class, 'store'])->name('produks.store');

        Route::get('/dataakun', [DataAkunController::class, 'index'])->name('akun.index');
        Route::delete('/dataakun/{id}', [DataAkunController::class, 'destroy'])->name('akun.destroy');
        Route::post('/akuns', [DataAkunController::class, 'store'])->name('akun.store');
        Route::patch('/dataakun/toggle-status/{id}', [DataAkunController::class, 'toggleStatus'])->name('akun.toggleStatus');


        Route::get('/produk', [ProdukController::class, 'create'])->name('produk.create');
        Route::get('/produk/{param}', [ProdukController::class, 'createdetail'])->name('produk.detail');

        Route::get('/myownformula', [MyOwnFormulaController::class, 'index'])->name('myownformula.index');
        Route::get('/validasi', [ValidationController::class, 'index'])->name('validasi.index');
        Route::post('/validasi/{id}', [ValidationController::class, 'validateFormula'])->name('formula.validate');

        Route::get('/auxiliary', [AuxiliaryController::class, 'index'])->name('auxiliary.index');
        Route::post('/auxiliary/calculate', [AuxiliaryController::class, 'calculate'])->name('auxiliary.calculate');
        Route::get('/tambahauxiliary', [AuxiliaryController::class, 'create'])->name('auxiliary.create');
        Route::post('/auxiliary/store', [AuxiliaryController::class, 'store'])->name('auxiliary.store');

        Route::get('/datarasioauxiliary', [DataRasioAuxiliaryController::class, 'index'])->name('aux.index');
        Route::delete('/datarasioauxiliary/{id}', [DataRasioAuxiliaryController::class, 'destroy'])->name('aux.destroy');

        Route::get('/dataartikel', [DataArtikelController::class, 'index'])->name('artikel.index');
        Route::delete('/dataartikel/{id}', [DataArtikelController::class, 'destroy'])->name('artikel.destroy');
        Route::get('/detailinfoproduk/{id}', [DataArtikelController::class, 'detail'])->name('artikel.detail');
        Route::put('/artikel/{id}', [DataArtikelController::class, 'update'])->name('artikel.update');
        Route::get('/tambahartikel', [DataArtikelController::class, 'create'])->name('artikel.create');
        Route::post('/artikel', [DataArtikelController::class, 'store'])->name('artikel.store');
    });
    
    // Routes for Admin
    Route::middleware('userAkses:admin')->group(function () {
        Route::get('/admin', [HomeAController::class, 'showHomeA'])->name('admin.home');
        Route::get('/formulaA', [SearchAController::class, 'showSearchForm'])->name('formulaA.search');
        Route::get('/formulaA/search', [SearchAController::class, 'search'])->name('formulaA.search.results');
        Route::get('/formulaA/{id}', [SearchAController::class, 'handleFormula'])->name('formulaA.open');
        Route::get('/get-modelsA', [SearchAController::class, 'getModels'])->name('getA.models');
        Route::post('/formulaA/bycolor', [SearchAController::class, 'searchByColor'])->name('formulaA.search.byColor');

        Route::get('/tambahformulaA', [TambahFormulaAController::class, 'create'])->name('formulaA.create');
        Route::post('/formulaA/store', [TambahFormulaAController::class, 'store'])->name('formulaA.store');
        // Route untuk menampilkan data berdasarkan ID formula
        Route::get('/lihatdataA/{id}', [FormulaAController::class, 'lihatData'])->name('lihatdataA');
        // Route untuk menghapus data berdasarkan ID formula
        Route::get('/hapusdataA/{id}', [FormulaAController::class, 'hapusData'])->name('hapusdataA');

        Route::post('/tambahkomponenA', [TambahKomponenAController::class, 'store'])->name('tambahkomponenA');
        Route::post('/hapusdetailformulaA', [FormulaAController::class, 'hapusDetailFormula'])->name('hapusdetailformulaA');

        Route::get('/tambahwarnaA', [TambahWarnaAController::class, 'create'])->name('warnaA.create');
        Route::post('/warnaA', [TambahWarnaAController::class, 'store'])->name('warnaA.store');

        Route::get('/tambahmobilA', [TambahMobilAController::class, 'create'])->name('mobilA.create');
        Route::post('/mobilA', [TambahMobilAController::class, 'store'])->name('mobilA.store');

        Route::get('/produkA', [ProdukAController::class, 'create'])->name('produkA.create');
        Route::get('/produkA/{param}', [ProdukAController::class, 'createdetail'])->name('produkA.detail');

        Route::get('/myownformulaA', [MyOwnFormulaAController::class, 'index'])->name('myownformulaA.index');

        Route::get('/auxiliaryA', [AuxiliaryController::class, 'indexa'])->name('auxiliary.indexa');
        Route::post('/auxiliaryA/calculate', [AuxiliaryController::class, 'calculatea'])->name('auxiliary.calculatea');

    });
    // Katalog produk
    Route::get('/katalog', [ProdukController::class, 'create2']);
    Route::get('/artikel/{id}', [ProdukController::class, 'show'])->name('artikel.show');
    
    // Logout Route
    Route::get('logout', [SesiController::class, 'logout']);
    
    //auxiliary keterangan
    Route::get('/get-keterangan/{kode_produk_utama}', [AuxiliaryController::class, 'getKeterangan']);
    

});



