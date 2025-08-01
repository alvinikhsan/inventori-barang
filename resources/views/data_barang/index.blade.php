@extends('layouts.app')
@section('title', 'Data Barang')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-semibold">Data Barang</h1>
            <a href="{{ route('data-barang.create') }}"
                class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-4 py-2 rounded">
                + Tambah
            </a>
        </div>

        <div class="mb-4">
            <form action="{{ route('data-barang.index') }}" method="GET">
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau ID barang..."
                    class="border rounded px-3 py-2 w-1/3" />
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded ml-2">Cari</button>
            </form>
        </div>


        <table class="w-full table-auto border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2">No.</th>
                    <th class="border px-4 py-2">ID Barang (QR)</th>
                    <th class="border px-4 py-2">Foto</th>
                    <th class="border px-4 py-2">Nama Barang</th>
                    <th class="border px-4 py-2">Jenis Barang</th>
                    <th class="border px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $i => $barang)
                    <tr class="border">
                        <td class="border px-4 py-2 text-center">{{ $i + 1 }}</td>

                        <td class="border px-4 py-2 text-center">
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <strong>{{ $barang->id_barang ?? '-' }}</strong>

                                @if(session('qr_generated') == $barang->id && Storage::disk('public')->exists('qr/qr-' . Str::slug($barang->id_barang) . '.png'))
                                    <a href="{{ asset('storage/qr/qr-' . Str::slug($barang->id_barang) . '.png') }}" download>
                                        <img src="{{ asset('storage/qr/qr-' . Str::slug($barang->id_barang) . '.png') }}"
                                            alt="QR Code" class="w-16 h-16">
                                    </a>
                                @endif
                            </div>
                        </td>

                        <td class="border px-4 py-2 text-center">
                            @if($barang->foto)
                                <img src="{{ asset('storage/' . $barang->foto) }}" class="w-20 h-14 object-cover mx-auto"
                                    alt="Foto Barang">
                            @else
                                <span class="text-red-500 italic text-sm">Foto Barang</span>
                            @endif
                        </td>

                        <td class="border px-4 py-2">{{ $barang->nama_barang }}</td>
                        <td class="border px-4 py-2">{{ $barang->jenisBarang->nama_jenis_barang ?? '-' }}</td>
                        {{-- Generate QR Code --}}
                        <td class="border px-4 py-2 text-center space-x-2">
                            <a href="{{ route('data-barang.qr', ['id' => $barang->id]) }}"
                                class="bg-blue-500 text-white px-2 py-1 rounded text-sm">
                                Generate <i class="fas fa-qrcode"></i>
                            </a>

                            <a href="{{ route('data-barang.show', $barang->id) }}" class="text-green-500 text-xl"><i
                                    class="fas fa-eye"></i></a>
                            <a href="{{ route('data-barang.edit', $barang->id) }}" class="text-red-500 text-xl"><i
                                    class="fas fa-pen"></i></a>
                            <form action="{{ route('data-barang.destroy', $barang->id) }}" method="POST" class="inline"
                                onsubmit="return confirm('Yakin ingin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-black text-xl ml-1"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection