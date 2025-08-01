@extends('layouts.app')

@section('title', 'Barang Keluar')

@section('content')
    <div class="p-6">
        <div class="bg-white rounded-xl shadow p-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Barang Keluar</h3>
                <a href="{{ route('barang-keluar.create') }}"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">+ Tambah</a>
            </div>

            {{-- Optional Search Bar --}}
            <div class="mb-4">
                <form action="{{ route('barang-keluar.index') }}" method="GET">
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama / ID transaksi..."
                        class="border border-gray-300 rounded-lg px-3 py-2 w-1/3 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded ml-2">Cari</button>
                </form>
            </div>


            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left text-gray-700">
                    <thead class="bg-gray-100 font-semibold">
                        <tr>
                            <th class="px-4 py-2 border">No</th>
                            <th class="px-4 py-2 border">ID Transaksi</th>
                            <th class="px-4 py-2 border">Nama Barang</th>
                            <th class="px-4 py-2 border">Tanggal keluar</th>
                            <th class="px-4 py-2 border">Jenis Barang</th>
                            <th class="px-4 py-2 border">Jumlah Keluar</th>
                            <th class="px-4 py-2 border">Harga Jual</th>
                            <th class="px-4 py-2 border">Total Jual</th>
                            <th class="px-4 py-2 border">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangKeluar as $index => $barang)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                                <td class="px-4 py-2 border">{{ $barang->id_transaksi }}</td>
                                <td class="px-4 py-2 border">{{ $barang->nama_barang }}</td>
                                <td class="px-4 py-2 border">{{ date('d-m-Y', strtotime($barang->tanggal_keluar)) }}</td>
                                <td class="px-4 py-2 border">{{ $barang->jenisBarang->nama_jenis_barang ?? '-' }}</td>
                                <td class="px-4 py-2 border">{{ $barang->jumlah_keluar }}</td>
                                <td class="px-4 py-2 border">Rp.{{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                                <td class="px-4 py-2 border">Rp.{{ number_format($barang->total_jual, 0, ',', '.') }}</td>
                                <td class="px-4 py-2 border text-center">
                                    <a href="{{ route('barang-keluar.edit', $barang->id) }}"
                                        class="text-blue-600 hover:text-blue-800" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('barang-keluar.destroy', $barang->id) }}" method="POST"
                                        class="inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-gray-500">Data barang Keluar belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Notifikasi sukses/error --}}
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                timer: 2000,
                showConfirmButton: false,
                timerProgressBar: true
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session("error") }}',
                timer: 3000,
                showConfirmButton: false,
                timerProgressBar: true
            });
        </script>
    @endif

    {{-- Konfirmasi Hapus --}}
    <script>
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e3342f',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection