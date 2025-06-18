<!DOCTYPE html>
<html>
<head>
    <title>Laporan Barang Titipan</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h1 { text-align: center; }
    </style>
</head>
<body>
    <h1>Laporan Barang Titipan</h1>
    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Nama Penitip</th>
                <th>Tanggal Titip</th>
                <th>Status Barang</th>
                <th>Harga Barang</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporanBarang as $item)
                <tr>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->penitip ? $item->penitip->nama_penitip : 'Tidak Ditemukan' }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d F Y') }}</td>
                    <td>{{ $item->status_barang }}</td>
                    <td>Rp {{ number_format($item->harga_barang, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data barang yang dititipkan dalam 1 bulan terakhir untuk penitip yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>