@extends('layouts.app')

@section('title', 'Laporan Barang Keluar')

@section('content')
    <div class="card p-3">
        <h5><strong>Laporan Barang Keluar</strong></h5>
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label>Tanggal Awal</label>
                <input type="date" name="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}">
            </div>
            <div class="col-md-3">
                <label>Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
            </div>
            <div class="col-md-3">
                <label>Jenis Barang</label>
                <select name="jenis" class="form-select">
                    <option value="">Semua</option>
                    @foreach ($jenisBarang as $jenis)
                        <option value="{{ $jenis->id_jenis_barang }}" {{ request('jenis') == $jenis->id_jenis_barang ? 'selected' : '' }}>
                            {{ $jenis->nama_jenis_barang }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-success">Filter</button>
                <a href="{{ route('laporan.barang-keluar') }}" class="btn btn-secondary">Reset</a>
                @if(Auth::user()->role === 'manager')
                    <a href="{{ route('laporan.pdf-barang-keluar', request()->all()) }}" class="btn btn-primary">Cetak PDF</a>
                @endif
            </div>
        </form>

        <table class="table mt-4 table-bordered text-center">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>Nama Barang</th>
                    <th>Tanggal Keluar</th>
                    <th>Jenis Barang</th>
                    <th>Jumlah Keluar</th>
                    <th>Harga Jual</th>
                    <th>Total Jual</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->id_transaksi }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_keluar)->format('d-m-Y') }}</td>
                        <td>{{ $item->dataBarang->jenisBarang->nama_jenis_barang ?? '-' }}</td>
                        <td>{{ $item->jumlah_keluar }}</td>
                        <td>Rp{{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                        <td>Rp{{ number_format($item->total_jual, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection