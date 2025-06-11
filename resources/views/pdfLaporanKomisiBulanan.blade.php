<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: center; }
    </style>
</head>
<body>
    <h3 style="text-align: center;">ReUse Mart</h3>
    <p style="text-align: center;">Jl. Green Eco Park No. 456 Yogyakarta</p>

    <h4 style="text-align: center;">LAPORAN KOMISI BULANAN</h4>
    <p>Bulan: {{ $namaBulan }}</p>
    <p>Tahun: {{ $tahun }}</p>
    <p>Tanggal cetak: {{ $tanggalCetak }}</p>

    <table>
        <thead>
            <tr>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Harga Jual</th>
                <th>Tanggal Masuk</th>
                <th>Tanggal Laku</th>
                <th>Komisi Hunter</th>
                <th>Komisi ReUse Mart</th>
                <th>Bonus Penitip</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalKomisi = 0;
            @endphp
            @foreach ($komisiList as $komisi)
                <tr>
                    <td>{{ strtoupper(substr($komisi->barang->nama_barang, 0, 1)) . preg_replace('/[^0-9]/', '', $komisi->barang->id_barang) }}</td>
                    <td>{{ $komisi->barang->nama_barang }}</td>
                    <td>{{ number_format($komisi->barang->harga_barang, 0, ',', '.') }}</td>
                    <td>{{ \Carbon\Carbon::parse($komisi->barang->tanggal_masuk)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($komisi->barang->tanggal_ambil)->format('d/m/Y') }}</td>
                    <td>{{ number_format($komisi->komisi_pegawai, 0, ',', '.') }}</td>
                    <td>{{ number_format($komisi->komisi_reusemart, 0, ',', '.') }}</td>
                    <td>{{ number_format($komisi->komisi_penitip, 0, ',', '.') }}</td>
                </tr>
                @php
                    $totalKomisi += $komisi->komisi_pegawai + $komisi->komisi_reusemart + $komisi->komisi_penitip;
                @endphp
            @endforeach
            <tr>
                <td colspan="5"><strong>Total</strong></td>
                <td colspan="3"><strong>{{ number_format($totalKomisi, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
