<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Barang</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .logo {
            width: 70px;
            height: 70px;
            object-fit: contain;
            margin-right: 15px;
        }

        .header-text {
            line-height: 1.4;
        }

        .header-text h1 {
            margin: 0;
            font-size: 16px;
        }

        .header-text p {
            margin: 2px 0 0;
            font-size: 11px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
            font-size: 18px;
        }

        p.date-range {
            text-align: center;
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 6px;
            text-align: center;
        }

        th {
            background-color: #4a4a4a;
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
            <h1><strong>TOKO JAYLA TECH.ID</strong></h1>
            <p>Jl. Raya Jember, Dusun Krajan, Kedawung, Kec. Kabat,</p>
            <p>Kabupaten Banyuwangi, Jawa Timur 68461</p>
        </div>
    </div>

    {{-- Judul --}}
    <h2>Laporan Stok Barang</h2>
    <p class="date-range">{{ $tanggalCetak }}</p>

    {{-- Tabel --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Jenis</th>
                <th>Stok</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Total Modal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->jenisBarang->nama_jenis_barang ?? '-' }}</td>
                    <td>{{ $item->stok }}</td>
                    <td>Rp{{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                    <td>Rp{{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                    <td>Rp{{ number_format($item->stok * $item->harga_beli, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>