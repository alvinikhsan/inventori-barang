@extends('layouts.app')
@section('title', 'Tambah Barang Keluar')

@section('content')
    <div class="p-6 bg-white rounded shadow">
        <h2 class="text-2xl font-semibold mb-6">Tambah Barang Keluar</h2>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('barang-keluar.store') }}" method="POST">
            @csrf
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Preview -->
                <div>
                    <label class="font-bold block mb-2">Preview Barang</label>
                    <div class="border rounded p-4 shadow-sm bg-gray-50">
                        <div class="flex justify-center mb-4">
                            <img id="gambar_barang" src="{{ asset('img/default.png') }}" class="object-contain max-h-40">
                        </div>
                        <p><strong>Nama Barang:</strong> <span id="nama_barang">-</span></p>
                        <input type="hidden" name="nama_barang" id="nama_barang_input">
                        <p><strong>Stok Tersedia:</strong> <span id="stok_barang">-</span></p>
                        <p><strong>Harga Jual:</strong> <span id="harga_jual_preview">-</span></p>
                        <input type="hidden" id="harga_jual" name="harga_jual">
                    </div>
                </div>

                <!-- Form -->
                <div class="space-y-4">
                    <div>
                        <label>ID Transaksi</label>
                        <input type="text" name="id_transaksi" class="form-control" value="{{ $kode }}" readonly>
                    </div>

                    <div>
                        <label>Tanggal Keluar</label>
                        <input type="date" name="tanggal_keluar" class="form-control" required>
                    </div>

                    <div>
                        <label>QR Barang</label>
                        <button type="button" id="scanBtn" class="btn btn-primary mb-2">
                            <i class="bi bi-qr-code-scan"></i> Scan QR
                        </button>
                        <div id="scanner" class="border rounded bg-black hidden" style="width: 100%; height: 200px;"></div>
                        <input type="hidden" id="qr_code" name="qr_code">
                    </div>

                    <div>
                        <label>Jenis Barang</label>
                        <select name="jenis_barang" id="jenis_barang" class="form-control" required>
                            <option value="">-- Pilih Jenis --</option>
                            @foreach ($jenisBarang as $item)
                                <option value="{{ $item->id_jenis_barang }}">{{ $item->nama_jenis_barang }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Jumlah Keluar</label>
                        <input type="number" id="jumlah_keluar" name="jumlah_keluar" class="form-control" required>
                    </div>

                    <div>
                        <label>Total</label>
                        <input type="hidden" id="total" name="total_jual">
                        <input type="text" id="total_display" class="form-control bg-gray-100" readonly>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <a href="{{ route('barang-keluar.index') }}" class="btn btn-success">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script>
        let scannerInstance;
        let isProcessing = false;

        document.getElementById('scanBtn').addEventListener('click', function () {
            const scannerEl = document.getElementById("scanner");
            if (!scannerInstance) {
                scannerInstance = new Html5Qrcode("scanner");
            }

            scannerEl.classList.remove('hidden');
            scannerEl.style.display = 'block';
            isProcessing = false;

            scannerInstance.start(
                { facingMode: "environment" },
                { fps: 10, qrbox: 200 },
                async qrCodeMessage => {
                    if (isProcessing) return;
                    isProcessing = true;

                    const cleanedCode = qrCodeMessage.trim();
                    document.getElementById("qr_code").value = cleanedCode;

                    try {
                        const res = await fetch(`/barang/${encodeURIComponent(cleanedCode)}`);
                        if (!res.ok) throw new Error("Barang tidak ditemukan.");
                        const data = await res.json();

                        document.getElementById("nama_barang").textContent = data.nama_barang || '-';
                        document.getElementById("nama_barang_input").value = data.nama_barang || '';
                        document.getElementById("stok_barang").textContent = data.stok_barang || '-';

                        // Harga jual ke preview dan hidden input
                        const hargaJual = parseInt(data.harga_jual) || 0;
                        document.getElementById("harga_jual").value = hargaJual;
                        document.getElementById("harga_jual_preview").textContent = formatRupiah(hargaJual);

                        // Jenis
                        document.getElementById("jenis_barang").value = data.jenis_id || '';

                        // Gambar
                        if (data.foto) {
                            const path = data.foto.startsWith('http') ? data.foto : `/storage/${data.foto}`;
                            document.getElementById("gambar_barang").src = path;
                        }

                        await scannerInstance.stop();
                        await scannerInstance.clear();
                        scannerInstance = null;
                        scannerEl.innerHTML = "";
                        scannerEl.classList.add('hidden');
                        scannerEl.style.display = 'none';

                        document.getElementById("jumlah_keluar").focus();
                        hitungTotal();

                    } catch (err) {
                        alert(err.message || "Barang tidak ditemukan.");
                        if (scannerInstance) {
                            await scannerInstance.stop();
                            await scannerInstance.clear();
                            scannerInstance = null;
                            scannerEl.innerHTML = "";
                            scannerEl.classList.add('hidden');
                            scannerEl.style.display = 'none';
                        }
                    }
                },
                err => { }
            ).catch(err => {
                alert("Gagal membuka kamera.");
            });
        });

        document.getElementById("jumlah_keluar").addEventListener("input", hitungTotal);

        function hitungTotal() {
            const harga = parseInt(document.getElementById("harga_jual").value) || 0;
            const jumlah = parseInt(document.getElementById("jumlah_keluar").value) || 0;
            const total = harga * jumlah;

            document.getElementById("total").value = total;
            document.getElementById("total_display").value = formatRupiah(total);
        }

        function formatRupiah(angka) {
            return 'Rp. ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
    </script>
@endsection