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
    <h4><u>LAPORAN REQUEST DONASI</u></h4>
    <p>Tanggal cetak: {{ $tanggalCetak }}</p>

    <table>
        <thead>
            <tr>
                <th>ID Organisasi</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Request</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($request as $r)
                <tr>
                    <td>{{ $r->organisasi->id_organisasi ?? '-' }}</td>
                    <td>{{ $r->organisasi->nama_organisasi ?? '-' }}</td>
                    <td>{{ $r->organisasi->alamat_organisasi ?? '-' }}</td>
                    <td>{{ $r->barang_request ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
