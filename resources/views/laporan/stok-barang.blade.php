@extends('layouts.app')

@section('title', 'Laporan Stok Barang')

@section('content')
    <div class="container">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h1 class="text-2xl font-semibold mb-4">Laporan Stok Barang</h1>

            {{-- Form Filter --}}
            <form method="GET" action="{{ route('laporan.stok-barang') }}" class="mb-3">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label>Jenis Barang</label>
                        <select name="jenis" class="form-control">
                            <option value="">Semua Jenis</option>
                            @foreach($jenisBarang as $jenis)
                                <option value="{{ $jenis->id_jenis_barang }}" {{ request('jenis') == $jenis->id_jenis_barang ? 'selected' : '' }}>
                                    {{ $jenis->nama_jenis_barang }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-8 d-flex gap-2 align-items-end">
                        <button type="submit" class="btn btn-success">Filter</button>
                        <a href="{{ route('laporan.stok-barang') }}" class="btn btn-secondary">Reset</a>
                        @if(Auth::user()->role === 'manager')
                            <a href="{{ route('laporan.pdf', ['jenis' => request('jenis')]) }}" class="btn btn-primary">Cetak
                                PDF</a>
                        @endif
                    </div>
                </div>
            </form>

            {{-- Tabel Data --}}
            <table class="table table-bordered mt-3">
                <thead class="table-secondary">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Jenis</th>
                        <th>Stok</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_barang }}</td>
                            <td>{{ $item->jenisBarang->nama_jenis_barang ?? '-' }}</td>
                            <td>{{ $item->stok }}</td>
                            <td>Rp{{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection