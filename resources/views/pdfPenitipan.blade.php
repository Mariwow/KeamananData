<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .title { font-weight: bold; font-size: 16px; }
        .nota-header { margin-bottom: 10px; }
        .info { margin: 5px 0; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th, .table td { text-align: left; padding: 5px; }
    </style>
</head>
<body>
    <div class="nota-header">
        <div class="title">ReUse Mart</div>
        <div>Jl. Green Eco Park No. 456 Yogyakarta</div>
    </div>

    <div class="info">No Nota : {{ $nota }}</div>
    <div class="info">Tanggal penitipan : {{ \Carbon\Carbon::parse($barangList->first()->tanggal_masuk)->format('d/m/Y') }}</div>
    <div class="info">Masa penitipan sampai: {{ \Carbon\Carbon::parse($barangList->first()->tanggal_akhir)->format('d/m/Y') }}</div>

    <div class="info" style="margin-top:10px;">
        <strong>Penitip : {{ $penitip->id_penitip }}/ {{ $penitip->nama_penitip }}</strong><br>
        {{ $penitip->alamat_penitip }}<br>
        Delivery: Kurir ReUseMart ({{ $transaksi->pegawai->nama_pegawai ?? '-' }})
    </div>

    <table class="table">
        @foreach ($barangList as $barang)
        <tr>
            <td>{{ $barang->nama_barang }}<br>
                @if ($barang->garansi)
                    Garansi ON {{ \Carbon\Carbon::parse($barang->garansi)->format('F Y') }}<br>
                @endif
                Berat barang: {{ $barang->berat_barang }} kg
            </td>
            <td style="text-align: right;">{{ number_format($barang->harga_barang, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <div style="margin-top: 40px;">
        Diterima dan QC oleh:
        <br><br>
        {{ $transaksi->pegawai->id_pegawai ?? '-' }} - {{ $transaksi->pegawai->nama_pegawai ?? '-' }}
    </div>
</body>
</html>
