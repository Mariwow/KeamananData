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
    <h4><u>LAPORAN Donasi Barang</u></h4>
    <p>Tahun : {{ $tahun }}<br>
    Tanggal cetak: {{ $tanggalCetak }}</p>

    <table>
        <thead>
            <tr>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Id Penitip</th>
                <th>Nama Penitip</th>
                <th>Tanggal Donasi</th>
                <th>Organisasi</th>
                <th>Nama Penerima</th>
            </tr>
        </thead>
        <tbody>
            @if($donasi->isEmpty())
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data donasi</td>
                </tr>
            @else
            @foreach ($donasi as $d)
                <tr>
                    <td>
                        @php
                            $inisial = $d->barang->nama_barang ? strtoupper(substr($d->barang->nama_barang, 0, 1)) : '-';
                            $idBarang = $d->barang->id_barang ?? '-';
                        @endphp
                        {{ $inisial !== '-' ? $inisial . $idBarang : $idBarang }}
                    </td>
                    <td>{{ $d->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $d->penitip->id_penitip ?? '-' }}</td>
                    <td>{{ $d->penitip->nama_penitip ?? '-' }}</td>
                    <td>{{ $d->tanggal_donasi ? \Carbon\Carbon::parse($d->tanggal_donasi)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $d->request->organisasi->nama_organisasi ?? '-' }}</td>
                    <td>{{ $d->nama_penerima ?? '-' }}</td>
                </tr>
            @endforeach
            @endif
        </tbody>
    </table>
</body>
</html>
