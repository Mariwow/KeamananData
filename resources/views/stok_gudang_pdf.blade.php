<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok Gudang</title>
    <style>
        body {
            font-family: 'sans-serif';
            font-size: 10px;
        }
        .header {
            text-align: left;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 16px;
            margin: 0;
        }
        .header p {
            margin: 0;
            font-size: 12px;
        }
        .report-title {
            text-align: center;
            margin-bottom: 5px;
        }
        .report-title h2 {
            margin: 0;
            text-decoration: underline;
            font-size: 14px;
        }
        .report-title p {
            margin: 0;
            font-size: 12px;
        }
        .content-table {
            width: 100%;
            border-collapse: collapse;
            clear: both;
        }
        .content-table th, .content-table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        .content-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>ReUse Mart</h1>
        <p>Jl. Green Eco Park No. 456 Yogyakarta</p>
    </div>

    <div class="report-title">
        <h2>LAPORAN STOK GUDANG</h2>
        <p>Tanggal cetak: {{ $tanggalCetak->translatedFormat('d F Y') }}</p>
    </div>

    <table class="content-table">
        <thead>
            <tr>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Id Penitip</th>
                <th>Nama Penitip</th>
                <th>Tanggal Masuk</th>
                <th>Perpanjangan</th>
                <th>ID Hunter</th>
                <th>Nama Hunter</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barangTersedia as $barang)
                <tr>
                    <td>{{ strtoupper(mb_substr($barang->nama_barang, 0, 1)) . $barang->id_barang }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->id_penitip }}</td>
                    {{-- Menggunakan null-safe operator (?) untuk keamanan jika relasi tidak ditemukan --}}
                    <td>{{ $barang->penitip?->nama_penitip ?? 'Data Tidak Ditemukan' }}</td>
                    <td>{{ \Carbon\Carbon::parse($barang->tanggal_masuk)->format('d/m/Y') }}</td>
                    <td>{{ $barang->status_perpanjangan }}</td>
                    <td>{{ $barang->id_pegawai ?? '-' }}</td>
                    <td>{{ $barang->pegawai?->nama_pegawai ?? '-' }}</td>
                    <td class="text-right">{{ number_format($barang->harga_barang, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data stok yang tersedia saat ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>