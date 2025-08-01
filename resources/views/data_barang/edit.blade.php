@extends('layouts.app')
@section('title', ' Edit Data Barang')


@section('content')
    <div class="p-6 bg-white rounded shadow">
        <h2 class="text-2xl font-semibold mb-6">Edit Data Barang</h2>

        <form action="{{ route('data-barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-8">
                <div class="flex flex-col items-center justify-center border border-dashed p-4 rounded">
                    <label class="mb-2">Foto</label>
                    @if ($barang->foto)
                        <img src="{{ asset('storage/' . $barang->foto) }}" class="w-20 h-14 object-cover mb-2" alt="Foto">
                    @endif
                    <input type="file" name="foto">
                </div>

                <div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Nama Barang</label>
                        <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}"
                            class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Jenis Barang</label>
                        <select name="id_jenis_barang" class="w-full border rounded px-3 py-2" required>
                            @foreach($jenisBarang as $jenis)
                                <option value="{{ $jenis->id_jenis_barang }}" {{ $jenis->id_jenis_barang == $barang->id_jenis_barang ? 'selected' : '' }}>
                                    {{ $jenis->nama_jenis_barang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Stok</label>
                        <input type="number" name="stok" value="{{ $barang->stok }}" class="w-full border rounded px-3 py-2"
                            required>
                    </div>
                    <div class="mb-4">
                        <label for="stok_minimum" class="block font-medium">Stok Minimum</label>
                        <input type="number" name="stok_minimum" id="stok_minimum" class="border rounded w-full p-2"
                            value="{{ old('stok_minimum', $barang->stok_minimum ?? '') }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Harga Jual</label>
                        <input type="number" name="harga_jual" value="{{ $barang->harga_jual }}"
                            class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Harga Beli</label>
                        <input type="number" name="harga_beli" value="{{ $barang->harga_beli }}"
                            class="w-full border rounded px-3 py-2" required>
                    </div>
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <a href="{{ route('data-barang.index') }}" class="bg-gray-300 text-black px-4 py-2 rounded mr-2">Batal</a>
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection