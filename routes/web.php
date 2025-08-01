<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JenisBarangController;
use App\Http\Controllers\DataBarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Models\DataBarang;

Route::get('/', function () {
    return view('welcome');
});

// ------------------- AUTH -----------------------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ------------------- ROUTE SETELAH LOGIN -----------------------
Route::middleware('auth')->group(function () {
    
    // Semua role bisa akses dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 🧑‍💼 Role: Pegawai
    Route::middleware('can:isPegawai')->group(function () {
        Route::resource('jenis-barang', JenisBarangController::class);
        Route::resource('data-barang', DataBarangController::class);
        Route::resource('barang-masuk', BarangMasukController::class)->except(['show']);
        Route::resource('barang-keluar', BarangKeluarController::class)->except(['show']);
        Route::get('/barang/{kode}', [DataBarangController::class, 'getBarangByQR']);
        // QR Code
        Route::get('/data-barang/generate-qr/{id}', [DataBarangController::class, 'generateQR'])->name('data-barang.qr');
        Route::get('/data-barang/{id}/qr', [DataBarangController::class, 'generateQR'])->name('data-barang.qr');
    });

    Route::middleware('can:isManager')->group(function () {
         Route::resource('user', UserController::class)->except(['show']);
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
    });

    // 📊 Role: Manager dan Pegawai bisa akses laporan
    Route::prefix('laporan')->group(function () {
        Route::get('/stok-barang', [LaporanController::class, 'stokBarang'])->name('laporan.stok-barang');
        Route::get('/stok-barang/pdf', [LaporanController::class, 'stokBarangPdf'])->name('laporan.pdf');
        Route::get('/barang-masuk', [LaporanController::class, 'barangMasuk'])->name('laporan.barang-masuk');
        Route::get('/barang-masuk/pdf', [LaporanController::class, 'barangMasukPdf'])->name('laporan.pdf-barang-masuk');
        Route::get('/barang-keluar', [LaporanController::class, 'barangKeluar'])->name('laporan.barang-keluar');
        Route::get('/barang-keluar/pdf', [LaporanController::class, 'barangKeluarPdf'])->name('laporan.pdf-barang-keluar');
        
    });

    // Scan QR Code (boleh semua)
    Route::get('/barang/{id}', function ($id) {
        $barang = DataBarang::where('id_barang', $id)->first();
        if ($barang) {
            return response()->json([
                'id_barang' => $barang->id_barang,
                'nama_barang' => $barang->nama_barang,
                'stok_barang' => $barang->stok,
                'harga_beli' => $barang->harga_beli,
                'jenis_id' => $barang->id_jenis_barang,
                'foto' => $barang->foto,
            ]);
        }
        return response()->json(['message' => 'Barang tidak ditemukan'], 404);
    });
});
