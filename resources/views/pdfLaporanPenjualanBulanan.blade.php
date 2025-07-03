<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
        th {
            background-color: #e0e0e0;
        }
        .title {
            text-align: center;
            margin-top: 10px;
        }
        .chart {
            margin-top: 40px;
            text-align: center;
        }
    </style>
</head>
<body>
    <h3 class="title">ReUse Mart</h3>
    <p class="title">Jl. Green Eco Park No. 456 Yogyakarta</p>
    <h4 class="title"><u>LAPORAN PENJUALAN BULANAN</u></h4>
    <p class="title">Tahun: {{ $tahun }}</p>
    <p class="title">Tanggal cetak: {{ $tanggalCetak }}</p>

    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Jumlah Barang Terjual</th>
                <th>Jumlah Penjualan Kotor</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalBarang = 0;
                $totalPenjualan = 0;
            @endphp
            @for ($i = 1; $i <= 12; $i++)
                @php
                    $found = $dataBulanan->firstWhere('bulan', $i);
                    $jumlah = $found->jumlah_barang ?? '-';
                    $penjualan = $found->jumlah_penjualan ?? '-';
                    if (is_numeric($jumlah)) $totalBarang += $jumlah;
                    if (is_numeric($penjualan)) $totalPenjualan += $penjualan;
                @endphp
                <tr>
                    <td>{{ $bulanLabels[$i] }}</td>
                    <td>{{ is_numeric($jumlah) ? $jumlah : '....' }}</td>
                    <td>{{ is_numeric($penjualan) ? number_format($penjualan, 0, ',', '.') : '....' }}</td>
                </tr>
            @endfor
            <tr>
                <th>Total</th>
                <th>{{ $totalBarang }}</th>
                <th>{{ number_format($totalPenjualan, 0, ',', '.') }}</th>
            </tr>
        </tbody>
    </table>

    <div class="chart">
        @php
            // Gunakan QuickChart.io untuk hasil grafik statis sebagai image base64
            $chartUrl = 'https://quickchart.io/chart?c=' . urlencode(json_encode([
                'type' => 'bar',
                'data' => [
                    'labels' => ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
                    'datasets' => [[
                        'label' => 'Penjualan Bulanan',
                        'data' => json_decode($chartData),
                        'backgroundColor' => 'rgba(0,123,255,0.6)',
                    ]]
                ]
            ]));

            $chartImage = base64_encode(file_get_contents($chartUrl));
        @endphp

        <img src="data:image/png;base64,{{ $chartImage }}" style="max-width: 100%;" alt="Grafik Penjualan Bulanan">
    </div>
</body>
</html>
