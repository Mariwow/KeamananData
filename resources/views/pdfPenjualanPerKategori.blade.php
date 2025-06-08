<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kategori Tahun {{ $tahun }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            border: 1px solid #000;
            padding: 10px;
            margin-bottom: 20px;
        }
        .header h3, .header p {
            margin: 0;
            padding: 0;
        }
        .title {
            font-size: 16px;
            text-align: left;
            margin: 10px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
        .total-row td {
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>
    <p style="font-size: 16px"><strong>ReUse Mart</strong><br>
    Jl. Green Eco Park No. 456 Yogyakarta</p>
    <div class="title">
        <u><strong>LAPORAN PENJUALAN PER KATEGORI BARANG</strong></u><br>
        Tahun : {{ $tahun }}<br>
        Tanggal cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
    </div>
    <table>
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Jumlah item terjual</th>
                <th>Jumlah item gagal terjual</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalTerjual = 0;
                $totalGagal = 0;
            @endphp

            @foreach($data as $item)
                <tr>
                    <td>{{ $item['nama'] }}</td>
                    <td>{{ is_numeric($item['terjual']) ? $item['terjual'] : '....' }}</td>
                    <td>{{ is_numeric($item['gagal_terjual']) ? $item['gagal_terjual'] : '....' }}</td>
                </tr>
                @php
                    $totalTerjual += is_numeric($item['terjual']) ? $item['terjual'] : 0;
                    $totalGagal += is_numeric($item['gagal_terjual']) ? $item['gagal_terjual'] : 0;
                @endphp
            @endforeach

            <tr class="total-row">
                <td>Total</td>
                <td>{{ $totalTerjual > 0 ? $totalTerjual : '....' }}</td>
                <td>{{ $totalGagal > 0 ? $totalGagal : '....' }}</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
