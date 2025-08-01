<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;//menginpor class darinamspase
use Illuminate\Support\Facades\DB;
use App\Models\BarangKeluar;                                        //$
use App\Models\DataBarang;
use App\Models\JenisBarang;
use Carbon\Carbon;

class BarangKeluarController extends Controller
{
    public function index(Request $request)// menginpor class dari folde lain
{
    $query = BarangKeluar::with(['dataBarang', 'jenisBarang']);

    if ($request->filled('cari')) {
        $search = $request->cari;
        $query->where('nama_barang', 'like', "%$search%")
              ->orWhere('id_transaksi', 'like', "%$search%");
    }

    $barangKeluar = $query->orderBy('tanggal_keluar', 'desc')->get();

    return view('barang_keluar.index', compact('barangKeluar')); //menutup dan mengembalikan fungsi
}


    public function create()
    {
        $kode = $this->generateKode();
        $jenisBarang = JenisBarang::all(); // ⬅️ Ini ditambahkan agar tidak undefined
        return view('barang_keluar.create', compact('kode', 'jenisBarang'));
    }

    public function store(Request $request)
{
    // dd($request->all());
    try {
        $request->validate([
            'id_transaksi' => 'required|unique:barang_keluar,id_transaksi',
            'nama_barang' => 'required',
            'jenis_barang' => 'required',
            'tanggal_keluar' => 'required|date',
            'jumlah_keluar' => 'required|integer|min:1',
            'harga_jual' => 'required|numeric',
            'total_jual' => 'required|numeric',
        ]);

        // Ambil data barang berdasarkan QR Code (id_barang)
        $barang = DataBarang::where('id_barang', $request->qr_code)->first();

        if (!$barang) {
            return back()->with('error', 'Barang tidak ditemukan berdasarkan QR Code.');
        }

        if ($barang->stok < $request->jumlah_keluar) {
            return back()->with('error', 'Stok tidak mencukupi. Tersedia: ' . $barang->stok);
        }

        // Simpan data ke tabel barang_keluar
        BarangKeluar::create([
            'id_transaksi' => $request->id_transaksi,
            'barang_id' => $barang->id,
            'nama_barang' => $barang->nama_barang,
            'jenis_barang' => $request->jenis_barang, // disimpan sebagai ID atau nama (sesuai kebutuhan)
            'tanggal_keluar' => $request->tanggal_keluar,
            'jumlah_keluar' => $request->jumlah_keluar,
            'harga_jual' => $request->harga_jual,
            'total_jual' => $request->total_jual,
        ]);

        // Kurangi stok
        $barang->stok -= $request->jumlah_keluar;
        $barang->save();

        return redirect()->route('barang-keluar.index')->with('success', 'Data berhasil disimpan.');
    } catch (\Exception $e) {
        return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
    }
}

    public function edit($id)
{
    $barangKeluar = BarangKeluar::findOrFail($id);
    return view('barang_keluar.edit', compact('barangKeluar'));
}
public function update(Request $request, $id)
{
    $barangKeluar = BarangKeluar::findOrFail($id);

    $request->validate([
        'tanggal_keluar' => 'required|date',
        'jumlah_keluar' => 'required|integer|min:1',
    ]);

    $dataBarang = $barangKeluar->dataBarang;
// percabangan digunakan untuk mmbuat keputusan berdasrkan kondisi
    if (!$dataBarang) {
        return redirect()->back()->with('error', 'Data barang tidak ditemukan.');
    }

    $hargaJual = $dataBarang->harga_jual;

    $barangKeluar->update([
        'tanggal_keluar' => $request->tanggal_keluar,
        'jumlah_keluar'  => $request->jumlah_keluar,
        'harga_jual'     => $hargaJual,
        'total_keluar'   => $hargaJual * $request->jumlah_keluar,
    ]);

    return redirect()->route('barang-keluar.index')->with('success', 'Data berhasil diperbarui.');
}

// ✅ METHOD PRIVATE UNTUK MEMBUAT KODE TRANSAKSI OTOMATIS
   private function generateKode()
{
    $prefix = 'TK-' . Carbon::now()->format('Y'); // contoh: TK-2025

    // Cari kode terakhir yang sesuai tahun ini
    $lastCode = DB::table('barang_keluar')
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

    public function destroy($id)
    {
        BarangKeluar::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus.');
    }
}
