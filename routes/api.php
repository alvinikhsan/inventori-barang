<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataBarangController;
use App\Models\DataBarang;

Route::get('/barang/{id}', function ($id) {
$barang = DataBarang::with('jenis')->find($id);

    if (!$barang) {
        return response()->json(['message' => 'Barang tidak ditemukan'], 404);
    }

    return response()->json([
        'nama_barang' => $barang->nama_barang,
        'stok_barang' => $barang->stok_barang,
        'harga_beli' => $barang->harga_beli,
        'jenis_barang' => $barang->jenis->nama_jenis ?? '-', // jika relasi ada
    ]);
});