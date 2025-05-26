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
      width: 400px;
      margin: auto;
      padding: 30px;
      border: 1px solid #ccc;
      position: relative;
      z-index: 1;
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

    .items {
      margin-top: 15px;
    }

    .items div {
      display: flex;
      justify-content: space-between;
      margin: 2px 0;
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

    <div class="items">
      @php
        $totalBarang = 0;
      @endphp
      @foreach($notaKurir->detail_transaksi as $detail)
        <div>
          <span>{{ $detail->barang->nama_barang }}</span>
          <span>{{ number_format($detail->barang->harga_barang, 0, ',', '.') }}</span>
        </div>
        @php $totalBarang += $detail->barang->harga_barang; @endphp
      @endforeach
      <div>Total<strong><span>{{ number_format($totalBarang, 0, ',', '.') }}</span></strong></div>
      <div>Ongkos Kirim<strong>{{ number_format($notaKurir->ongkos_kirim, 0, ',', '.') }}</strong></div>
      <div>Total<strong>{{ number_format($notaKurir->total_harga, 0, ',', '.') }}</strong></div>
      <div>Potongan {{ $notaKurir->potongan_poin / 100 }} poin <strong>-{{ number_format($notaKurir->potongan_poin, 0, ',', '.') }}</strong></div>
      <div><strong><span>Total Bayar : {{ number_format($notaKurir->total_setelah_poin, 0, ',', '.') }}</span></strong></div>
    </div>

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
