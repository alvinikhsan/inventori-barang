@extends('layouts.app')
@section('title', 'Tambah Barang Masuk')

@section('content')
    <div class="p-6 bg-white rounded shadow">
        <h2 class="text-2xl font-semibold mb-6">Tambah Barang Masuk</h2>

        <form action="{{ route('barang-masuk.store') }}" method="POST">
            @csrf
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Preview Barang -->
                <div>
                    <label class="font-bold block mb-2">Preview Barang</label>
                    <div class="border rounded p-4 shadow-sm bg-gray-50">
                        <div class="flex justify-center mb-4">
                            <img id="gambar_barang" src="{{ asset('img/default.png') }}" alt="Preview Gambar"
                                class="object-contain max-h-40">
                        </div>
                        <p><strong>Nama Barang:</strong> <span id="nama_barang">-</span></p>
                        <input type="hidden" name="nama_barang" id="nama_barang_input">
                        <p><strong>Stok Barang:</strong> <span id="stok_barang">-</span></p>
                        <p><strong>Harga Beli:</strong> <span id="harga_beli_preview">-</span></p>
                        <input type="hidden" id="harga_beli" name="harga_beli">
                    </div>
                </div>

                <!-- Form Input -->
                <div class="space-y-4">
                    <div>
                        <label class="block mb-1">ID Barang Masuk</label>
                        <input type="text" name="id_transaksi" class="form-control" value="{{ $kode }}" readonly>
                    </div>

                    <div>
                        <label class="block mb-1">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" class="form-control" required>
                    </div>

                    <div>
                        <label class="block mb-1">QR Barang</label>
                        <button type="button" id="scanBtn" class="btn btn-primary mb-2">
                            <i class="bi bi-qr-code-scan"></i> Scan QR
                        </button>
                        <div id="scanner" class="border rounded bg-black hidden" style="width: 100%; height: 200px;"></div>
                        <input type="hidden" id="qr_code" name="qr_code">
                    </div>

                    <div>
                        <label class="block mb-1">Jenis Barang</label>
                        <select name="jenis_barang" id="jenis_barang" class="form-control" required>
                            <option value="">-- Pilih Jenis --</option>
                            @foreach ($jenisBarang as $item)
                                <option value="{{ $item->id_jenis_barang }}">{{ $item->nama_jenis_barang }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- <div>
                        <label class="block mb-1">Harga Beli</label>
                        <input type="text" id="harga_beli_input" class="form-control" placeholder="Rp." required>
                        <input type="hidden" id="harga_beli" name="harga_beli">
                    </div> --}}

                    <div>
                        <label class="block mb-1">Jumlah Masuk</label>
                        <input type="number" id="jumlah_masuk" name="jumlah_masuk" class="form-control" required>
                    </div>

                    <div>
                        <label class="block mb-1">Total</label>
                        <input type="text" id="total" name="total" class="form-control" readonly>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <a href="{{ route('barang-masuk.index') }}" class="btn btn-success">Batal</a>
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

                        // Isi preview
                        document.getElementById("nama_barang").textContent = data.nama_barang || '-';
                        document.getElementById("nama_barang_input").value = data.nama_barang || '';
                        document.getElementById("stok_barang").textContent = data.stok_barang || '-';

                        // Harga beli
                        const hargaBeli = parseInt(data.harga_beli) || 0;
                        document.getElementById("harga_beli_preview").textContent = formatRupiah(hargaBeli);
                        document.getElementById("harga_beli").value = hargaBeli;

                        // Gambar
                        if (data.foto) {
                            const path = data.foto.startsWith('http') ? data.foto : `/storage/${data.foto}`;
                            document.getElementById("gambar_barang").src = path;
                        }

                        // Jenis barang by value
                        document.getElementById("jenis_barang").value = data.jenis_id;

                        // Stop scanner & bersihkan
                        await scannerInstance.stop();
                        await scannerInstance.clear();
                        scannerInstance = null;

                        scannerEl.innerHTML = "";
                        scannerEl.classList.add('hidden');
                        scannerEl.style.display = 'none';

                        document.getElementById("jumlah_masuk").focus();
                        hitungTotal();

                    } catch (err) {
                        console.error("Fetch Error:", err);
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
                err => {
                    // Silent per frame error
                }
            ).catch(err => {
                console.error("Camera start error:", err);
                alert("Gagal membuka kamera. Pastikan sudah diizinkan.");
            });
        });

        function formatRupiah(angka) {
            return 'Rp. ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function parseRupiah(rp) {
            return parseInt(rp.replace(/[^0-9]/g, "")) || 0;
        }

        document.getElementById("jumlah_masuk").addEventListener("input", hitungTotal);

        function hitungTotal() {
            const harga = parseInt(document.getElementById("harga_beli").value) || 0;
            const jumlah = parseInt(document.getElementById("jumlah_masuk").value) || 0;
            document.getElementById("total").value = formatRupiah(harga * jumlah);
        }
    </script>
@endsection