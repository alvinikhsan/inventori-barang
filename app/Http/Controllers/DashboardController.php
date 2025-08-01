<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DataBarang;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Ambil input bulan dan tahun (optional)
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        // Barang Masuk dengan filter
        $jumlahBarangMasuk = DB::table('barang_masuk')
            ->when($bulan && $tahun, function ($query) use ($bulan, $tahun) {
                $query->whereMonth('tanggal_masuk', $bulan)
                      ->whereYear('tanggal_masuk', $tahun);
            })
            ->count();

        // Barang Keluar dengan filter
        $jumlahBarangKeluar = DB::table('barang_keluar')
            ->when($bulan && $tahun, function ($query) use ($bulan, $tahun) {
                $query->whereMonth('tanggal_keluar', $bulan)
                      ->whereYear('tanggal_keluar', $tahun);
            })
            ->count();

        // Total stok
        $jumlahStokBarang = DataBarang::sum('stok');

        // Barang stok rendah
        // $barangTerkecil = DataBarang::orderBy('stok')->get();

        $barangStokRendah = DataBarang::whereColumn('stok', '<', 'stok_minimum')->get();
        return view('dashboard.dashboard', [
            'jumlahBarangMasuk' => $jumlahBarangMasuk,
            'jumlahBarangKeluar' => $jumlahBarangKeluar,
            'jumlahStokBarang' => $jumlahStokBarang,
            // 'barangTerkecil' => $barangTerkecil,
            'barangStokRendah' => $barangStokRendah,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ]);
    }



}