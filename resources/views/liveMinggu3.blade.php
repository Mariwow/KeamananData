<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Komisi Hunter</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800">

<div class="max-w-2xl mx-auto px-4 py-6">
    <h1 class="text-xl font-bold mb-1">Laporan Komisi Hunter</h1>
    <p class="text-sm text-gray-600 mb-4">Data komisi untuk hunter <strong>{{ $hunterName }}</strong> dalam 1 bulan terakhir.</p>

    @if($komisiList->isEmpty())
        <div class="bg-white p-4 rounded border text-center">
            <p class="text-gray-500 text-sm">Tidak ada data komisi ditemukan.</p>
        </div>
    @else
        @foreach ($komisiList as $komisi)
            @php
                $status = $komisi->barang->status_barang;
                $statusColor = $status === 'Terjual' ? 'text-green-700' : 'text-blue-700';
                $komisiFormatted = number_format($komisi->komisi_pegawai, 0, ',', '.');
            @endphp

            <div class="bg-white mb-3 p-3 rounded border">
                <div class="font-semibold text-gray-800">{{ $komisi->barang->nama_barang }}</div>
                <div class="text-sm text-gray-600 mb-1">Dititipkan: {{ \Carbon\Carbon::parse($komisi->barang->tanggal_masuk)->format('d M Y') }}</div>
                
                <div class="text-sm">
                    <span class="text-gray-500">Status:</span>
                    <span class="{{ $statusColor }}">{{ $status }}</span>
                </div>
                <div class="text-sm">
                    <span class="text-gray-500">Komisi:</span>
                    <span class="font-medium {{ $komisi->komisi_pegawai > 0 ? 'text-green-600' : 'text-gray-500' }}">
                        Rp{{ $komisiFormatted }}
                    </span>
                </div>
            </div>
        @endforeach
    @endif
</div>

</body>
</html>
