@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">Selamat datang </h3>

        {{-- Alert stok rendah --}}
        @if($barangStokRendah->count() > 0)
            <div class="alert alert-danger animate__animated animate__fadeInDown animate__faster mb-4">
                <strong><i class="fas fa-bell animate__animated animate__tada me-2"></i> Peringatan Stok Rendah!</strong>
                <ul class="mt-2 mb-0 ps-3">
                    @foreach($barangStokRendah as $barang)
                        <li>
                            <span class="fw-bold">{{ $barang->nama_barang }}</span> (Stok: {{ $barang->stok }})
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Filter Bulan dan Tahun --}}
        <form method="GET" class="mb-4">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label>Bulan</label>
                    <select name="bulan" class="form-select">
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}" {{ request('bulan') == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                                {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Tahun</label>
                    <select name="tahun" class="form-select">
                        @for ($y = date('Y'); $y >= 2020; $y--)
                            <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary" type="submit">Tampilkan</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </form>

        {{-- Ringkasan --}}
        <div class="row mb-4">
            {{-- Barang Masuk --}}
            <div class="col-md-4">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <img src="{{ asset('icons/barang-masuk.png') }}" width="50" class="mb-2" alt="Barang Masuk">
                        <h1>{{ $jumlahBarangMasuk }}</h1>
                        <p class="mb-0">
                            Barang Masuk
                            @if(request('bulan') && request('tahun'))
                                <br>
                                <small class="text-muted">
                                    ({{ DateTime::createFromFormat('!m', request('bulan'))->format('F') }}
                                    {{ request('tahun') }})
                                </small>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            {{-- Barang Keluar --}}
            <div class="col-md-4">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <img src="{{ asset('icons/barang-keluar.png') }}" width="50" class="mb-2" alt="Barang Keluar">
                        <h1>{{ $jumlahBarangKeluar }}</h1>
                        <p class="mb-0">
                            Barang Keluar
                            @if(request('bulan') && request('tahun'))
                                <br>
                                <small class="text-muted">
                                    ({{ DateTime::createFromFormat('!m', request('bulan'))->format('F') }}
                                    {{ request('tahun') }})
                                </small>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            {{-- Stok Barang --}}
            <div class="col-md-4">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <img src="{{ asset('icons/stok-barang.png') }}" width="50" class="mb-2" alt="Stok Barang">
                        <h1>{{ $jumlahStokBarang }}</h1>
                        <p class="mb-1">Stok Barang Tersedia</p>
                        <div class="progress mt-2">
                            <div class="progress-bar bg-success" role="progressbar"
                                style="width: {{ $jumlahStokBarang > 0 ? '100%' : '0%' }};">
                                {{ $jumlahStokBarang > 0 ? 'Ready' : 'Kosong' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Barang Stok Rendah --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <strong>Barang dengan Stok Rendah</strong>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0 table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Stok</th>
                            <th>Stok Minimum</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangStokRendah as $index => $barang)
                            <tr class="table-danger">
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $barang->nama_barang }}</td>
                                <td>{{ $barang->stok }}</td>
                                <td>{{ $barang->stok_minimum }}</td>
                                <td>
                                    <span class="badge bg-danger">Stok Rendah</span>
                                </td>
                                <td>
                                    <a href="{{ route('data-barang.show', $barang->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Semua stok aman</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <style>
        .hover-shadow:hover {
            transform: scale(1.03);
            transition: 0.3s;
        }

        .alert-danger {
            background-color: #fff3cd;
            border-color: #ffeeba;
            color: #856404;
            border: 1px solid;
            padding: 15px;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(255, 193, 7, 0.2);
        }

        .badge {
            padding: 5px 10px;
            font-size: 0.85rem;
        }
    </style>
@endpush