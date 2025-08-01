@extends('layouts.app')
@section('title', 'Edit Barang Keluar')

@section('content')
    <div class="p-6 bg-white rounded shadow">
        <h2 class="text-2xl font-semibold mb-6">Edit Barang Keluar</h2>

        <form action="{{ route('barang-keluar.update', $barangKeluar->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <!-- ID Transaksi -->
                <div>
                    <label class="block mb-1">ID Transaksi</label>
                    <input type="text" name="id_transaksi" class="form-control" value="{{ $barangKeluar->id_transaksi }}"
                        readonly>
                </div>

                <!-- Tanggal Keluar -->
                <div>
                    <label class="block mb-1">Tanggal Keluar</label>
                    <input type="date" name="tanggal_keluar" class="form-control"
                        value="{{ \Carbon\Carbon::parse($barangKeluar->tanggal_keluar)->format('Y-m-d') }}" required>
                </div>

                <!-- Jumlah Keluar -->
                <div>
                    <label class="block mb-1">Jumlah Keluar</label>
                    <input type="number" name="jumlah_keluar" id="jumlah_keluar" class="form-control"
                        value="{{ $barangKeluar->jumlah_keluar }}" required>
                </div>

                <!-- Harga Jual -->
                <div>
                    <label class="block mb-1">Harga Jual</label>
                    <input type="text" class="form-control bg-gray-100 cursor-not-allowed"
                        value="Rp. {{ number_format($barangKeluar->harga_jual, 0, ',', '.') }}" readonly>
                    <input type="hidden" name="harga_jual" id="harga_jual" value="{{ $barangKeluar->harga_jual }}">
                </div>

                <!-- Total -->
                <div>
                    <label class="block mb-1">Total</label>
                    <input type="text" id="total_keluar" name="total_keluar" class="form-control"
                        value="Rp. {{ number_format($barangKeluar->total_keluar, 0, ',', '.') }}" readonly>
                </div>

                <!-- Tombol -->
                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('barang-keluar.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const jumlahInput = document.getElementById("jumlah_keluar");
            const hargaInput = document.getElementById("harga_jual");
            const totalInput = document.getElementById("total_keluar");

            function formatRupiah(angka) {
                return 'Rp. ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            function hitungTotal() {
                const harga = parseInt(hargaInput.value) || 0;
                const jumlah = parseInt(jumlahInput.value) || 0;
                totalInput.value = formatRupiah(harga * jumlah);
            }

            jumlahInput.addEventListener("input", hitungTotal);

            hitungTotal(); // hitung saat halaman dibuka
        });
    </script>
@endsection