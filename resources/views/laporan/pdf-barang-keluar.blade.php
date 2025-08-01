<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Keluar</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }

        .header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .logo {
            width: 60px;
            height: 60px;
            object-fit: contain;
            margin-right: 15px;
        }

        .header-text {
            line-height: 1.4;
        }

        .header-text h1 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
        }

        .header-text p {
            margin: 2px 0;
            font-size: 11px;
        }

        h2 {
            text-align: center;
            margin: 10px 0 0;
            font-size: 18px;
        }

        p.date-range {
            text-align: center;
            margin: 0 0 15px;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: center;
        }

        th {
            background-color: #555;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    {{-- Header --}}
    <div class="header">
        <img src="{{ public_path('icons/imga1.png') }}" class="logo" alt="Logo">
        <div class="header-text">
            <h1>TOKO JAYLA TECH.ID</h1>
            <p>Jl. Raya Jember, Dusun Krajan, Kedawung, Kec. Kabat,</p>
            <p>Kabupaten Banyuwangi, Jawa Timur 68461</p>
        </div>
    </div>

    {{-- Judul --}}
    <h2>Laporan Barang Keluar</h2>
    <p class="date-range">{{ $tanggalCetak }}</p>

    {{-- Tabel --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Nama Barang</th>
                <th>Tanggal Keluar</th>
                <th>Jenis Barang</th>
                <th>Jumlah Keluar</th>
                <th>Harga Jual</th>
                <th>Total Jual</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->id_transaksi }}</td>
                    <td>{{ $item->dataBarang->nama_barang ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_keluar)->format('d-m-Y') }}</td>
                    <td>{{ $item->dataBarang->jenisBarang->nama_jenis_barang ?? '-' }}</td>
                    <td>{{ $item->jumlah_keluar }}</td>
                    <td>Rp{{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                    <td>Rp{{ number_format($item->total_jual, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>