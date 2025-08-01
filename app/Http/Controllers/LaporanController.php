<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\DataBarang;
use App\Models\JenisBarang;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function stokBarang(Request $request)
    {
        $query = DataBarang::with('jenisBarang');

        if ($request->filled('jenis')) {
            $query->where('id_jenis_barang', (int) $request->jenis);
        }

        $data = $query->get();
        $jenisBarang = JenisBarang::all();

        return view('laporan.stok-barang', compact('data', 'jenisBarang'));
    }

    public function stokBarangPdf(Request $request)
    {
        if (Auth::user()->role !== 'manager') abort(403);

        $query = DataBarang::with('jenisBarang');

        if ($request->filled('jenis')) {
            $query->where('id_jenis_barang', $request->jenis);
        }

        $data = $query->get();
        $tanggalCetak = Carbon::now()->format('d F Y');

        $pdf = Pdf::loadView('laporan.pdf', [
            'data' => $data,
            'tanggalCetak' => $tanggalCetak
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan.pdf');
    }

    public function barangMasuk(Request $request)
    {
        $query = BarangMasuk::with('dataBarang.jenisBarang');

        if ($request->filled('jenis')) {
            $query->whereHas('dataBarang', function ($q) use ($request) {
                $q->where('id_jenis_barang', $request->jenis);
            });
        }

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_masuk', [$request->tanggal_awal, $request->tanggal_akhir]);
        }

        $data = $query->get();
        $jenisBarang = JenisBarang::all();

        return view('laporan.barang-masuk', compact('data', 'jenisBarang'));
    }

    public function barangMasukPdf(Request $request)
    {
        if (Auth::user()->role !== 'manager') abort(403);

        $query = BarangMasuk::with('dataBarang.jenisBarang');

        if ($request->filled('jenis')) {
            $query->whereHas('dataBarang', function ($q) use ($request) {
                $q->where('id_jenis_barang', $request->jenis);
            });
        }

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_masuk', [$request->tanggal_awal, $request->tanggal_akhir]);
            $tanggalCetak = Carbon::parse($request->tanggal_awal)->translatedFormat('d F Y') . ' - ' . Carbon::parse($request->tanggal_akhir)->translatedFormat('d F Y');
        } else {
            $tanggalCetak = Carbon::now()->translatedFormat('d F Y');
        }

        $data = $query->get();

        $pdf = Pdf::loadView('laporan.pdf-barang-masuk', compact('data', 'tanggalCetak'))->setPaper('a4', 'portrait');
        return $pdf->download('laporan-barang-masuk.pdf');
    }

    public function barangKeluar(Request $request)
    {
        $query = BarangKeluar::with('dataBarang.jenisBarang');

        if ($request->filled('jenis')) {
            $query->whereHas('dataBarang', function ($q) use ($request) {
                $q->where('id_jenis_barang', $request->jenis);
            });
        }

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_keluar', [$request->tanggal_awal, $request->tanggal_akhir]);
        }

        $data = $query->get();
        $jenisBarang = JenisBarang::all();

        return view('laporan.barang-keluar', compact('data', 'jenisBarang'));
    }

    public function barangKeluarPdf(Request $request)
    {
        if (Auth::user()->role !== 'manager') abort(403);

        $query = BarangKeluar::with('dataBarang.jenisBarang');

        if ($request->filled('jenis')) {
            $query->whereHas('dataBarang', function ($q) use ($request) {
                $q->where('id_jenis_barang', $request->jenis);
            });
        }

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_keluar', [$request->tanggal_awal, $request->tanggal_akhir]);
            $tanggalCetak = Carbon::parse($request->tanggal_awal)->translatedFormat('d F Y') . ' - ' . Carbon::parse($request->tanggal_akhir)->translatedFormat('d F Y');
        } else {
            $tanggalCetak = Carbon::now()->translatedFormat('d F Y');
        }

        $data = $query->get();

        $pdf = Pdf::loadView('laporan.pdf-barang-keluar', compact('data', 'tanggalCetak'))->setPaper('a4', 'portrait');
        return $pdf->download('laporan-barang-keluar.pdf');
    }
}
