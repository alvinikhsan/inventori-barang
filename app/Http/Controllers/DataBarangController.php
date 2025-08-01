<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\DataBarang;
use App\Models\JenisBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DataBarangController extends Controller
{
    // Menampilkan semua data barang dan fitur pencarian
    public function index(Request $request)
    {
        $query = \App\Models\DataBarang::with('jenisBarang');

        if ($request->filled('cari')) {
            $keyword = $request->cari;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_barang', 'like', "%$keyword%")
                  ->orWhere('id_barang', 'like', "%$keyword%");
            });
        }

        $data = $query->get();

        return view('data_barang.index', compact('data'));
    }

    // Menampilkan form tambah barang
    public function create()
    {
        $jenisBarang = JenisBarang::all();
        return view('data_barang.create', compact('jenisBarang'));
    }

    // Menyimpan data barang baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'id_jenis_barang' => 'required',
            'stok' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'harga_beli' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        // Membuat ID Barang unik secara otomatis (contoh: BRG-001)
        $data['id_barang'] = 'BRG-' . str_pad(DataBarang::max('id') + 1, 3, '0', STR_PAD_LEFT);

        // Simpan foto barang jika ada
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('foto_barang', 'public');
            $data['foto'] = $foto;
        }

        // Simpan ke database
        DataBarang::create($data);

        return redirect()->route('data-barang.index')->with('success', 'Data Barang berhasil ditambahkan.');
    }

    // Menampilkan form edit barang
    public function edit($id)
    {
        $barang = DataBarang::findOrFail($id);
        $jenisBarang = JenisBarang::all();
        return view('data_barang.edit', compact('barang', 'jenisBarang'));
    }

    // Memperbarui data barang
    public function update(Request $request, DataBarang $data_barang)
    {
        $request->validate([
            'nama_barang' => 'required',
            'id_jenis_barang' => 'required',
            'stok' => 'required|numeric',
            'stok_minimum' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'harga_beli' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        // Jika ada foto baru, hapus yang lama dan simpan yang baru
        if ($request->hasFile('foto')) {
            if ($data_barang->foto && Storage::disk('public')->exists($data_barang->foto)) {
                Storage::disk('public')->delete($data_barang->foto);
            }

            $foto = $request->file('foto')->store('foto_barang', 'public');
            $data['foto'] = $foto;
        }

        // Update data
        $data_barang->update($data);

        return redirect()->route('data-barang.index')->with('success', 'Data Barang berhasil diperbarui.');
    }

    // Menampilkan detail barang
    public function show(DataBarang $data_barang)
    {
        return view('data_barang.show', compact('data_barang'));
    }

    // Menghapus data barang
    public function destroy($id)
    {
        $barang = DataBarang::findOrFail($id);

        // Hapus foto jika ada
        if ($barang->foto && Storage::disk('public')->exists($barang->foto)) {
            Storage::disk('public')->delete($barang->foto);
        }

        $barang->delete();

        return redirect()->route('data-barang.index')->with('success', 'Data Barang berhasil dihapus.');
    }

    // Generate QR Code berdasarkan id_barang
    public function generateQR($id)
    {
        $barang = DataBarang::findOrFail($id);

        if (!$barang->id_barang) {
            return redirect()->back()->with('error', 'ID Barang belum tersedia.');
        }

        $qrText = $barang->id_barang;
        $filename = 'qr-' . Str::slug($qrText) . '.png';
        $path = 'qr/' . $filename;

        // Cek apakah QR Code sudah ada, jika belum buat baru
        if (!Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, QrCode::format('png')->size(150)->generate($qrText));
        }

        return redirect()->route('data-barang.index')->with('qr_generated', $id);
    }

    // Mengambil data barang berdasarkan QR code (id_barang)
    public function getBarangByQR($kode)
    {
        $barang = DataBarang::where('id_barang', $kode)->first();

        if (!$barang) {
            return response()->json(['message' => 'Barang tidak ditemukan.'], 404);
        }

        return response()->json([
            'nama_barang' => $barang->nama_barang,
            'stok_barang' => $barang->stok,
            'harga_jual' => $barang->harga_jual,
            'harga_beli' => $barang->harga_beli,
            'foto' => $barang->foto,
            'jenis_id' => $barang->id_jenis_barang,
        ]);
    }
}
