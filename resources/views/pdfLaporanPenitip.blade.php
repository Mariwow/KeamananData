<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Laporan Donasi</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid black; padding: 6px; text-align: left; }
        h2, h4 { margin: 0; }
    </style>
</head>
<body>
    <h2>ReUse Mart</h2>
    <p>Jl. Green Eco Park No. 456 Yogyakarta</p>

    <h4><u>LAPORAN TRANSAKSI PENITIP</u></h4>
    <P>ID Penitip: {{ $penitip->id_penitip }}</P>
    <p>Nama Penitip: {{ $penitip->nama_penitip }}</p>
    <p>Bulan : {{ $bulan }}</p>
    <p>Tahun : {{ $tahun }}</p>
    <p>Tanggal cetak: {{ $tanggalCetak }}</p>
    <table>
        <thead>
            <tr>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Tanggal Masuk</th>
                <th>Tanggal Laku</th>
                <th>harga Jual Bersih (sudah dipotong Komisi)</th>
                <th>Bonus terjual cepat</th>
                <th>Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($barangList as $barang)
                <tr>
                    <td>{{ $barang->id_barang }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ \Carbon\Carbon::parse($barang->tanggal_masuk)->format('d-m-Y') }}</td>
                    <td>
                        {{ $barang->detailTransaksi && $barang->detailTransaksi->transaksi && $barang->detailTransaksi->transaksi->tanggal_lunas 
                            ? \Carbon\Carbon::parse($barang->detailTransaksi->transaksi->tanggal_lunas)->format('d-m-Y')
                            : '-' 
                        }}
                    </td>
                    <td>-</td>
                    <td>
                        <p>-</p>
                    </td>
                    <td>
                        Rp{{ number_format(optional($barang->komisi)->komisi_penitip ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>