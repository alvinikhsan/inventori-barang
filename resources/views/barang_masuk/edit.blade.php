@extends('layouts.app')
@section('title', 'Edit Barang Masuk')

@section('content')
    <div class="p-6 bg-white rounded shadow">
        <h2 class="text-2xl font-semibold mb-6">Edit Barang Masuk</h2>

        <form action="{{ route('barang-masuk.update', $barangMasuk->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <!-- ID Transaksi -->
                <div>
                    <label class="block mb-1">ID Transaksi</label>
                    <input type="text" name="id_transaksi" class="form-control" value="{{ $barangMasuk->id_transaksi }}"
                        readonly>
                </div>

                <!-- Tanggal Masuk -->
                <!-- Tanggal Masuk -->
                <div>
                    <label class="block mb-1">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control"
                        value="{{ \Carbon\Carbon::parse($barangMasuk->tanggal_masuk)->format('Y-m-d') }}" required>
                </div>


                <!-- Jumlah Masuk -->
                <div>
                    <label class="block mb-1">Jumlah Masuk</label>
                    <input type="number" name="jumlah_masuk" id="jumlah_masuk" class="form-control"
                        value="{{ $barangMasuk->jumlah_masuk }}" required>
                </div>

                <!-- Harga Beli -->
                <div>
                    <label class="block mb-1">Harga Beli</label>
                    <input type="text" class="form-control bg-gray-100 cursor-not-allowed"
                        value="Rp. {{ number_format($barangMasuk->harga_beli, 0, ',', '.') }}" readonly>
                    <input type="hidden" name="harga_beli" id="harga_beli" value="{{ $barangMasuk->harga_beli }}">
                </div>

                <!-- Total Beli -->
                <div>
                    <label class="block mb-1">Total Beli</label>
                    <input type="text" id="total_beli" name="total_beli" class="form-control"
                        value="Rp. {{ number_format($barangMasuk->total_beli, 0, ',', '.') }}" readonly>
                </div>

                <!-- Tombol -->
                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('barang-masuk.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const jumlahInput = document.getElementById("jumlah_masuk");
            const hargaHidden = document.getElementById("harga_beli");
            const totalInput = document.getElementById("total_beli");

            function formatRupiah(angka) {
                return 'Rp. ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            function hitungTotal() {
                const harga = parseInt(hargaHidden.value) || 0;
                const jumlah = parseInt(jumlahInput.value) || 0;
                const total = harga * jumlah;
                totalInput.value = formatRupiah(total);
            }

            jumlahInput.addEventListener("input", hitungTotal);

            // Jalankan sekali saat halaman load
            hitungTotal();
        });
    </script>
@endsection