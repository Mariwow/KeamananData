<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang yang Masa Penitipannya Sudah Habis </title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <strong>ReUse Mart</strong><br>
        Jl. Green Eco Park No. 456 Yogyakarta<br><br>
        <strong><u>LAPORAN Barang yang Masa Penitipannya Sudah Habis</u></strong><br>
        Tanggal cetak: {{ $tanggalCetak }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Id Penitip</th>
                <th>Nama Penitip</th>
                <th>Tanggal Masuk</th>
                <th>Tanggal Akhir</th>
                <th>Batas Ambil</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $item)
                <tr>
                    <td>{{ strtoupper(substr($item->nama_barang, 0, 1)) . $item->id_barang }}</td>
                    <td>{{ ucwords(strtolower($item->nama_barang)) }}</td>
                    <td>{{ $item->id_penitip }}</td>
                    <td>{{ $item->nama_penitip }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_akhir)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->batas_ambil)->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada data penitipan yang sudah habis masa penitipannya.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
