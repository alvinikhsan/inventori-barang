@extends('layouts.app')
@section('title', 'Tambah Data Barang')


@section('content')
    <div class="p-6 bg-white rounded shadow">
        <h2 class="text-2xl font-semibold mb-6">Tambah Data Barang</h2>

        <form action="{{ route('data-barang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-2 gap-8">
                <!-- Kolom kiri: Upload Foto -->
                <div class="flex flex-col items-center justify-center border border-dashed p-4 rounded">
                    <label class="mb-2">Masukkan foto</label>
                    <input type="file" name="foto" class="mb-4">
                </div>

                <!-- Kolom kanan: Form input -->
                <div>
                    <div class="mb-4">
                        <label for="id_barang" class="block text-gray-700">ID Barang</label>
                        <input type="text" name="id_barang" id="id_barang" class="w-full border rounded px-3 py-2"
                            value="{{ old('id_barang') }}" readonly placeholder="B001 (otomatis)">
                    </div>

                    <div class="mb-4">
                        <label for="nama_barang" class="block text-gray-700">Nama Barang</label>
                        <input type="text" name="nama_barang" id="nama_barang" class="w-full border rounded px-3 py-2"
                            value="{{ old('nama_barang') }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="id_jenis_barang" class="block text-gray-700">Nama Jenis Barang</label>
                        <select name="id_jenis_barang" id="id_jenis_barang" class="w-full border rounded px-3 py-2"
                            required>
                            <option value="">--Pilih Jenis Barang--</option>
                            @foreach($jenisBarang as $jenis)
                                <option value="{{ $jenis->id_jenis_barang }}">{{ $jenis->nama_jenis_barang }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="stok" class="block text-gray-700">Stok</label>
                        <input type="number" name="stok" id="stok" class="w-full border rounded px-3 py-2"
                            value="{{ old('stok') }}" required>
                    </div>
                    <div class="mb-4">
                        <label for="stok_minimum" class="block font-medium">Stok Minimum</label>
                        <input type="number" name="stok_minimum" id="stok_minimum" class="border rounded w-full p-2"
                            value="0" required>
                    </div>

                    <div class="mb-4">
                        <label for="harga_jual" class="block text-gray-700">Harga Jual</label>
                        <input type="number" name="harga_jual" id="harga_jual" class="w-full border rounded px-3 py-2"
                            value="{{ old('harga_jual') }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="harga_beli" class="block text-gray-700">Harga Beli</label>
                        <input type="number" name="harga_beli" id="harga_beli" class="w-full border rounded px-3 py-2"
                            value="{{ old('harga_beli') }}" required>
                    </div>
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <a href="{{ route('data-barang.index') }}" class="bg-gray-300 text-black px-4 py-2 rounded mr-2">Batal</a>
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
@endsection