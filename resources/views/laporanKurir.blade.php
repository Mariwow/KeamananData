<!DOCTYPE html>
<html lang="en">
<head>
   
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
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

   <h4><u>LAPORAN PENGIRIMAN KURIR</u></h4>

<p>ID Kurir: {{ 'P19' }}</p> 
<p>Bulan: {{ \Carbon\Carbon::now()->translatedFormat('F') }}</p> 
<p>Tahun: {{ \Carbon\Carbon::now()->year }}</p> 
<p>Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>

<table>
    <thead>
        <tr>
            <th>Nama Barang</th>
            <th>Tanggal Kirim</th>
            <th>Nama Kurir</th>
            <th>Status Barang</th>
            <th>Biaya Ongkir</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($result as $data) 
        <tr>
            <td>{{ $data['nama_barang'] }}</td> 
            <td>{{ \Carbon\Carbon::parse($data['tanggal_jadwal_kirim'])->format('d-m-Y') }}</td> 
            <td>{{ $data['nama_kurir'] }}</td> 
            <td>{{ $data['status_barang'] }}</td> 
            <td>Rp{{ number_format($data['ongkir'], 0, ',', '.') }}</td> 
        </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>