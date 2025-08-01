@extends('layouts.app')

@section('content')
<div class="p-6 bg-white rounded shadow text-center">
    <h2 class="text-xl font-semibold mb-4">QR Code untuk: {{ $barang->nama_barang }}</h2>
    <div class="flex justify-center">
        {!! $qr !!}
    </div>
    <p class="mt-4 font-mono text-lg">{{ $barang->id_barang }}</p>

    <div class="mt-6">
        <a href="{{ route('data-barang.index') }}" class="bg-gray-300 text-black px-4 py-2 rounded">Kembali</a>
    </div>
</div>
@endsection
