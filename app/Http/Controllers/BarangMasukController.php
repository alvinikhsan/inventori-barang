<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\BarangMasuk;
use App\Models\DataBarang;
use App\Models\JenisBarang;
use Carbon\Carbon;

class BarangMasukController extends Controller
{
    public function index(Request $request)
{
    $query = BarangMasuk::with('dataBarang'); 

    if ($request->filled('cari')) {
        $search = $request->cari;
        $query->where('nama_barang', 'like', "%$search%")
              ->orWhere('id_transaksi', 'like', "%$search%");
    }

    $barangMasuk = $query->orderBy('tanggal_masuk', 'desc')->get();

    return view('barang_masuk.index', compact('barangMasuk'));
}


    public function create()
    {
        $kode = $this->generateKode(); // Fungsi generate kode TM-xxxx
        $jenisBarang = JenisBarang::all(); // Ambil semua data jenis barang

        return view('barang_masuk.create', compact('kode', 'jenisBarang'));
    }

    public function store(Request $request)
    {
    // dd($request->all());

        $request->validate([
            'id_transaksi' => 'required|unique:barang_masuk,id_transaksi',
            'nama_barang' => 'required',
            'jenis_barang' => 'required',
            'tanggal_masuk' => 'required|date',
            'jumlah_masuk' => 'required|integer',
            'harga_beli' => 'required|integer',
            'total_beli' => 'requered'
        ]);

        $total = $request->jumlah_masuk * $request->harga_beli;
// fitur scan qr code
        $barang = DataBarang::where('id_barang', $request->qr_code)->first();

        BarangMasuk::create([
            'id_transaksi' => $request->id_transaksi,
            'barang_id' => $barang->id,
            'nama_barang' => $barang->nama_barang, 
            'jenis_barang' => $barang->jenisBarang->nama_jenis_barang, 
            'tanggal_masuk' => $request->tanggal_masuk,
            'jumlah_masuk' => $request->jumlah_masuk,
            'harga_beli' => $request->harga_beli,
            'total_beli' => $total,

            
        ]);

        $barang->stok = ($barang->stok ?? 0) + $request->jumlah_masuk;
        $barang->save();

        return redirect()->route('barang-masuk.index')->with('success', 'Data berhasil ditambahkan dan stok diperbarui');
    }

   public function edit($id)
{
    $barangMasuk = BarangMasuk::findOrFail($id);
    return view('barang_masuk.edit', compact('barangMasuk'));
}

public function update(Request $request, $id)
{
    $barangMasuk = BarangMasuk::findOrFail($id);

    // Validasi input dari form
    $request->validate([
        'tanggal_masuk' => 'required|date',
        'jumlah_masuk' => 'required|integer|min:1',
    ]);

    // Ambil data barang dari relasi
    $dataBarang = $barangMasuk->dataBarang; // relasi harus ada di model

    if (!$dataBarang) {
        return redirect()->back()->with('error', 'Data barang tidak ditemukan.');
    }

    $hargaBeli = $dataBarang->harga_beli;

    // Update data barang masuk
    $barangMasuk->update([
        'tanggal_masuk' => $request->tanggal_masuk,
        'jumlah_masuk'  => $request->jumlah_masuk,
        'harga_beli'    => $hargaBeli,
        'total_beli'    => $hargaBeli * $request->jumlah_masuk,
    ]);

    return redirect()->route('barang-masuk.index')->with('success', 'Data berhasil diperbarui.');
}



    public function destroy($id)
    {
        BarangMasuk::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus');
    }

    private function generateKode()
    {
        $prefix = 'TM-' . Carbon::now()->format('Y'); // contoh: TM-2025

        // Cari kode terakhir yang mirip
        $lastCode = DB::table('barang_masuk')
            ->where('id_transaksi', 'like', $prefix . '-%')
            ->orderBy('id_transaksi', 'desc')
            ->value('id_transaksi');

        if ($lastCode) {
            $lastNumber = (int) substr($lastCode, strrpos($lastCode, '-') + 1);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . '-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }
}
