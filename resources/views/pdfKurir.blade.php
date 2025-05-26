<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Struk ReUseMart</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: white;
      margin: 0;
      padding: 20px;
    }

    .receipt {
      width: 100%;
      max-width: 700px;
      margin: auto;
      padding: 30px;
      border: 1px solid #ccc;
    }

    .receipt::after {
      content: "";
      background-size: 300px;
      opacity: 0.1;
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      top: 0;
      z-index: 0;
      pointer-events: none;
    }

    .logo {
      text-align: center;
      margin-bottom: 10px;
    }

    .logo img {
      height: 40px;
    }

    .header {
      text-align: center;
      color: #009879;
      font-weight: bold;
      margin-bottom: 20px;
    }

    .section {
      margin-top: 20px;
      margin-bottom: 10px;
      font-size: 14px;
    }

    .section div {
      margin: 2px 0;
    }

    .items-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
      margin-top: 15px;
    }

    .items-table td {
      padding: 4px 6px;
    }

    .items-table td.name {
      text-align: left;
      width: 70%;
    }

    .items-table td.value {
      text-align: right;
      width: 30%;
    }

    .footer {
      margin-top: 20px;
      font-size: 14px;
    }

    .signature {
      margin-top: 80px;
      border-top: 1px dotted #000;
      padding-top: 10px;
      text-align: center;
      font-size: 13px;
    }
  </style>
</head>
<body>
  <div class="receipt">
    <div class="logo">
    </div>
    <div class="header">Jl. Green Eco Park No. 456 Yogyakarta</div>
    <div class="section">
      <div>No Nota : {{ $notaKurir->detail_transaksi->first()->nota_transaksi ?? '-' }}</div>
      <div>Tanggal pesan : {{ date('d/m/Y H:i', strtotime($notaKurir->tanggal_pesan)) }}</div>
      <div>Lunas pada : {{ date('d/m/Y H:i', strtotime($notaKurir->tanggal_lunas)) }}</div>
      <div>Tanggal kirim : {{ date('d/m/Y', strtotime($notaKurir->tanggal_kirim_ambil)) }}</div>
    </div>
    <div class="section">
      <div><strong>Pembeli:</strong> {{ $notaKurir->pembeli->email_pembeli }} / {{$notaKurir->pembeli->nama_pembeli }}</div>
      <div>{{ optional($notaKurir->pembeli->alamat->first())->alamat_lengkap ?? '-' }}</div>
      <div><strong>Delivery:</strong> {{$notaKurir->metode_pengiriman }} ({{ $notaKurir->pegawai->nama_pegawai }})</div>
    </div>
    <table class="items-table">
      @php $totalBarang = 0; @endphp
      @foreach($notaKurir->detail_transaksi as $detail)
        <tr>
          <td class="name">{{ $detail->barang->nama_barang }}</td>
          <td class="value">{{ number_format($detail->barang->harga_barang, 0, ',', '.') }}</td>
        </tr>
        @php $totalBarang += $detail->barang->harga_barang; @endphp
      @endforeach
      <tr>
        <td class="name"><strong>Total</strong></td>
        <td class="value"><strong>{{ number_format($totalBarang, 0, ',', '.') }}</strong></td>
      </tr>
      <tr>
        <td class="name">Ongkos Kirim</td>
        <td class="value">{{ number_format($notaKurir->ongkos_kirim, 0, ',', '.') }}</td>
      </tr>
      <tr>
        <td class="name">Potongan {{ $notaKurir->potongan_poin / 100 }} poin</td>
        <td class="value">-{{ number_format($notaKurir->potongan_poin, 0, ',', '.') }}</td>
      </tr>
      <tr>
        <td class="name"><strong>Total Bayar</strong></td>
        <td class="value"><strong>{{ number_format($notaKurir->total_setelah_poin, 0, ',', '.') }}</strong></td>
      </tr>
    </table>
    <div class="section">
      <div>Poin dari pesanan ini : {{ $notaKurir->poin_pesanan }}</div>
      <div>Total poin customer : {{ $notaKurir->total_poin }}</div>
    </div>

    <div class="section">
      <div>QC oleh: {{ $notaKurir->pegawai->nama_pegawai }} ({{ $notaKurir->pegawai->id_pegawai }})</div>
      <div>Diterima oleh:</div>
    </div>

    <div class="signature">
      (...........................................)<br>
      Tanggal: ........................
    </div>
  </div>
</body>
</html>
