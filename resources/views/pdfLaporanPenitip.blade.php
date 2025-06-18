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
         @if($barangList->isEmpty())
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data transaksi</td>
                </tr>
            @else
        <tbody>
            @foreach ($barangList as $barang)
                @php
                    $inisial = $barang->nama_barang ? strtoupper(substr($barang->nama_barang, 0, 1)) : '-';
                    $idBarang = $barang->id_barang ?? '-';
                    $komisi = optional($barang->komisi)->komisi_penitip ?? 0;

                    $tanggalMasuk = \Carbon\Carbon::parse($barang->tanggal_masuk);
                    $tanggalLunas = optional($barang->detailTransaksi->transaksi)->tanggal_lunas;
                    $tanggalLunasCarbon = $tanggalLunas ? \Carbon\Carbon::parse($tanggalLunas) : null;

                    $selisihHari = $tanggalLunasCarbon ? $tanggalMasuk->diffInDays($tanggalLunasCarbon) : null;

                    $komisiReusemart = optional($barang->komisi)->komisi_reusemart ?? 0;
                    $bonus = ($selisihHari !== null && $selisihHari <= 7) ? round(0.1 * $komisiReusemart) : 0;

                    $pendapatan = $komisi + $bonus;
                @endphp
                <tr>
                    <td>{{ $inisial . $idBarang }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $tanggalMasuk->format('d-m-Y') }}</td>
                    <td>{{ $tanggalLunasCarbon ? $tanggalLunasCarbon->format('d-m-Y') : '-' }}</td>
                    <td>Rp{{ number_format($komisi, 0, ',', '.') }}</td>
                    <td>Rp{{ number_format($bonus, 0, ',', '.') }}</td>
                    <td>Rp{{ number_format($pendapatan, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        @endif
    </table>
</body>
</html>