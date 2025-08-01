@extends('layouts.app')
@section('title', 'Jenis Barang')

@section('content')
    <div class="p-6 bg-white rounded shadow">
        <div class="flex justify-between mb-4">
            <h2 class="text-xl font-semibold">Jenis Barang</h2>
            <button onclick="showModal()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                + Tambah
            </button>
        </div>

        <div class="flex items-center gap-2 mb-4">
            <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Cari..."
                class="border rounded px-2 py-1 w-1/3">
            <button onclick="resetSearch()"
                class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 py-1 rounded">Reset</button>
        </div>

        <table id="jenisTable" class="table-auto w-full text-left border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2">Id_Jenis_Barang</th>
                    <th class="border px-4 py-2">Nama_Jenis_Barang</th>
                    <th class="border px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $i => $jenis)
                    <tr>
                        <td class="border px-4 py-2">{{ $i + 1 }}</td>
                        <td class="border px-4 py-2">{{ $jenis->nama_jenis_barang }}</td>
                        <td class="border px-4 py-2">
                            <form action="{{ route('jenis-barang.destroy', $jenis->id_jenis_barang) }}" method="POST"
                                class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin?')" class="text-red-500"><i
                                        class="fas fa-trash"></i></button>
                            </form>
                            <button onclick="editJenis('{{ $jenis->id_jenis_barang }}', '{{ $jenis->nama_jenis_barang }}')"
                                class="text-green-500 ml-2">
                                <i class="fas fa-edit"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex justify-center items-center">
        <div class="bg-white p-6 rounded shadow w-1/3">
            <form id="form" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="text" name="nama_jenis_barang" id="namaJenis" placeholder="Nama Jenis"
                    class="border rounded w-full p-2 mb-4" required>
                <div class="flex justify-end">
                    <button type="button" onclick="closeModal()" class="bg-gray-300 px-4 py-2 rounded mr-2">Batal</button>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showModal() {
            document.getElementById('modal').classList.remove('hidden');
            document.getElementById('form').action = '{{ route("jenis-barang.store") }}';
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('namaJenis').value = '';
        }

        function closeModal() {
            document.getElementById('modal').classList.add('hidden');
        }

        function editJenis(id, nama) {
            document.getElementById('modal').classList.remove('hidden');
            document.getElementById('form').action = '/jenis-barang/' + id;
            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('namaJenis').value = nama;
        }

        function filterTable() {
            const input = document.getElementById("searchInput").value.toLowerCase();
            const rows = document.querySelectorAll("#jenisTable tbody tr");

            rows.forEach(row => {
                const cells = row.querySelectorAll("td");
                let match = false;
                for (let i = 0; i < cells.length - 1; i++) {
                    if (cells[i].innerText.toLowerCase().includes(input)) {
                        match = true;
                        break;
                    }
                }
                row.style.display = match ? "" : "none";
            });
        }

        function resetSearch() {
            document.getElementById("searchInput").value = "";
            filterTable(); // Trigger to show all again
        }
    </script>
@endsection