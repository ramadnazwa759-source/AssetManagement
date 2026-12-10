<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisAsetController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriAsetController;
use App\Http\Controllers\SubKategoriAsetController;
use App\Http\Controllers\LokasiAsetController;
use App\Http\Controllers\PeminjamanAsetController;
use App\Http\Controllers\PengembalianAsetController;


// ROUTE FIKS
// =====================================================
// LOGIN
// =====================================================

Route::get('/', [UserController::class, 'login'])
    ->name('auth.login');

Route::post('/login', [UserController::class, 'authenticate'])
    ->name('auth.authenticate');

// =====================================================
// ASSET MANAGEMENT
// =====================================================
Route::middleware('asset.auth')->group(function () {

    Route::get(
        '/asset-management/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

    Route::post(
        '/asset-management/logout',
        [UserController::class, 'logout']
    )->name('auth.logout');

    // Kategori Aset
    Route::get('/kategori', [KategoriAsetController::class, 'index'])
        ->name('kategori.index');

    Route::get('/kategori/tambah', [KategoriAsetController::class, 'create'])
        ->name('kategori.create');

    Route::post('/kategori', [KategoriAsetController::class, 'store'])
        ->name('kategori.store');

    Route::get('/kategori/{id}', [KategoriAsetController::class, 'show'])
        ->name('kategori.show');

    Route::get('/kategori/{id}/ubah', [KategoriAsetController::class, 'edit'])
        ->name('kategori.edit');

    Route::put('/kategori/{id}', [KategoriAsetController::class, 'update'])
        ->name('kategori.update');

    //Sub Kategori Aset
    Route::get(
        '/kategori/{id_kategori}/sub-kategori',
        [SubKategoriAsetController::class, 'index']
    )->name('kategori.sub-kategori.index');

    Route::get(
        '/kategori/{id_kategori}/sub-kategori/tambah',
        [SubKategoriAsetController::class, 'create']
    )->name('kategori.sub-kategori.create');

    Route::post(
        '/kategori/{id_kategori}/sub-kategori',
        [SubKategoriAsetController::class, 'store']
    )->name('kategori.sub-kategori.store');

    Route::get(
        '/kategori/{id_kategori}/sub-kategori/{id}/ubah',
        [SubKategoriAsetController::class, 'edit']
    )->name('kategori.sub-kategori.edit');

    Route::put(
        '/kategori/{id_kategori}/sub-kategori/{id}',
        [SubKategoriAsetController::class, 'update']
    )->name('kategori.sub-kategori.update');

    // Lokasi Aset
    Route::get('/lokasi', [LokasiAsetController::class, 'index'])
        ->name('lokasi.index');

    Route::get('/lokasi/tambah', [LokasiAsetController::class, 'create'])
        ->name('lokasi.create');

    Route::post('/lokasi', [LokasiAsetController::class, 'store'])
        ->name('lokasi.store');

    Route::get('/lokasi/{id}', [LokasiAsetController::class, 'show'])
        ->name('lokasi.show');

    Route::get('/lokasi/{id}/ubah', [LokasiAsetController::class, 'edit'])
        ->name('lokasi.edit');

    Route::put('/lokasi/{id}', [LokasiAsetController::class, 'update'])
        ->name('lokasi.update');

    Route::delete('/lokasi/{id}', [LokasiAsetController::class, 'destroy'])
        ->name('lokasi.destroy');

    // Jenis Aset
    
    Route::get('/jenis-aset', [JenisAsetController::class, 'index'])
        ->name('jenis-aset.index');

    Route::get('/jenis-aset/tambah', [JenisAsetController::class, 'create'])
        ->name('jenis-aset.create');

    Route::post('/jenis-aset', [JenisAsetController::class, 'store'])
        ->name('jenis-aset.store');

    Route::get('/jenis-aset/{id}/ubah', [JenisAsetController::class, 'edit'])
        ->name('jenis-aset.edit');

    Route::put('/jenis-aset/{id}', [JenisAsetController::class, 'update'])
        ->name('jenis-aset.update');

    Route::post('/jenis-aset/{id}/stok', [JenisAsetController::class, 'addStock'])
        ->name('jenis-aset.stok');

    Route::patch('/jenis-aset/{id}/status', [JenisAsetController::class, 'ubahStatus'])
        ->name('jenis-aset.status');

    
    // Data Aset

    Route::get('/aset', [AsetController::class, 'index'])
        ->name('aset.index');

    Route::get('/aset/{kode_aset}', [AsetController::class, 'show'])
        ->name('aset.show');

    Route::get('/aset/{kode_aset}/ubah', [AsetController::class, 'edit'])
        ->name('aset.edit');

    Route::put('/aset/{kode_aset}', [AsetController::class, 'update'])
        ->name('aset.update');

    Route::patch('/aset/{kode_aset}/status', [AsetController::class, 'ubahStatus'])
        ->name('aset.status');
    
    // Peminjaman Aset
    Route::resource('peminjaman', PeminjamanAsetController::class)
        ->only(['index', 'create', 'store', 'show']);

    Route::post('/peminjaman/{id}/batal', [PeminjamanAsetController::class, 'batal'])
        ->name('peminjaman.batal');

    // Pengembalian Aset
    Route::get('/pengembalian/{id}/create', [PengembalianAsetController::class, 'create'])
        ->name('pengembalian.create');

    Route::post('/pengembalian/{id}', [PengembalianAsetController::class, 'store'])
        ->name('pengembalian.store');

    Route::get('/pengembalian/detail/{id}', [PengembalianAsetController::class, 'show'])
        ->name('pengembalian.show');

    // logout
    Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/auth/login'); // atau route('login') jika route login sudah bernama 'login'
})->middleware('auth')->name('auth.logout');
});
