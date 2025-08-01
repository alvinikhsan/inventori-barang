@extends('layouts.app')
@section('title', 'Show Data Barang')

@section('content')
    <div class="p-6 bg-white rounded shadow">
        <h2 class="mb-4 text-gray-600 font-semibold">Detail Barang</h2>

        <div class="bg-white shadow-md p-4 rounded-lg flex gap-6 items-start">
            {{-- Gambar Barang --}}
            {{-- <div class="flex-shrink-0">
                @if ($data_barang->foto)
                    <img src="{{ asset('storage/foto_barang/' . $data_barang->foto) }}" alt="Foto Barang" class="w-64 rounded">
                @else
                    <img src="https://via.placeholder.com/200x150?text=No+Image" alt="Foto Barang" class="w-64 rounded">
                @endif
            </div> --}}   

            {{-- Informasi --}}
            <div class="grid grid-cols-2 gap-4 w-full">
                <div>
                    <p class="text-gray-500">ID Barang</p>
                    <div class="flex items-center gap-2">
                        <img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(100)->generate($data_barang->id)) !!}"
                            alt="QR Code">
                        <strong class="text-lg">{{ $data_barang->id }}</strong>
                    </div>
                </div>

                <div>
                    <p class="text-gray-500">Harga Jual</p>
                    <p class="text-xl font-semibold">Rp {{ number_format($data_barang->harga_jual, 0, ',', '.') }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Nama Barang</p>
                    <p class="text-lg">{{ $data_barang->nama_barang }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Harga Beli</p>
                    <p class="text-xl font-semibold">Rp {{ number_format($data_barang->harga_beli, 0, ',', '.') }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Jenis Barang</p>
                    <p>{{ $data_barang->jenisBarang->nama_jenis_barang ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Total Stok</p>
                    <p>{{ $data_barang->stok }}</p>
                </div>
            </div>
        </div>

        {{-- Tombol Kembali --}}
        <div class="mt-6">
            <a href="{{ route('data-barang.index') }}"
                class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                ← Kembali
            </a>
        </div>
    </div>
@endsection