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
        @php
                // Hitung total penjualan di awal untuk menentukan tampilan tabel
                $totalTerjual = array_sum(array_column($data, 'terjual'));
                $totalGagal = array_sum(array_column($data, 'gagal_terjual'));
            @endphp

            {{-- Cek apakah ada penjualan sama sekali --}}
            @if ($totalTerjual == 0 && $totalGagal == 0)
                {{-- JIKA TIDAK ADA PENJUALAN: Tampilkan satu baris pesan --}}
                <tr>
                    {{-- `colspan="3"` membuat sel ini memakai 3 kolom --}}
                    <td colspan="3" class="no-data-cell" style="text-align: center;">
                        Tidak ada penjualan pada tahun {{ $tahun }}
                    </td>
                </tr>
            @else
                {{-- JIKA ADA PENJUALAN: Tampilkan data seperti biasa --}}
                @foreach($data as $item)
                    <tr>
                        <td>{{ $item['nama'] }}</td>
                        <td style="text-align: center;">{{ $item['terjual'] > 0 ? $item['terjual'] : '-' }}</td>
                        <td style="text-align: center;">{{ $item['gagal_terjual'] > 0 ? $item['gagal_terjual'] : '-' }}</td>
                    </tr>
                @endforeach

                {{-- Tampilkan baris total --}}
                <tr class="total-row">
                    <td>Total</td>
                    <td>{{ $totalTerjual }}</td>
                    <td>{{ $totalGagal }}</td>
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>
