<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>verifikasi Pesanan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: sans-serif;
      overflow-x: hidden;
    }
    .backgroundHome {
      min-height: 100vh;
      background: EFEFEF;
      display: flex;
      flex-direction: column;
    }
    .content-wrapper {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      width: 100%;
      max-width: 900px;
      margin: 0 auto;
    }
    .container-kelola1 {
      background: #FFFFFF;
      border-radius: 5px;
      border: 1px solid;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 40px;
      margin: 20px 60px 0px 60px;
      width: auto;
      height: auto;
    }
    .container2 {
      background: rgba(255, 255, 255, 0.7);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      gap: 10px;
      height: 300px;
      width: 300px;
    }
    .fox-img {
      height: 300px;
      width: auto;
    }
    .logo {
      width: 100px;
      align-self: center;
    }
    .form-control {
      font-family: 'Lato';
      width: 100%;
      height: 40px;
      margin-top: -10px;
      margin-bottom: 10px;
      border-radius: 10px;
      padding: 0 10px;
      font-size: 16px;
      border: 1px solid #113C23;
      box-sizing: border-box;
    }
    footer {
      background-color: #1a1a1a;
      color: #fff;
      padding: 30px 20px;
      width: 100%;
      border-radius: 10px 10px 0 0;
      margin-top: auto;
    }
    .footer-container {
      width: 100%;
      max-width: 1100px;
      margin: auto;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 30px;
    }
    .footer-links, .footer-social {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }
    .footer-links a, .footer-social a {
      color: #fff;
      text-decoration: none;
      font-size: 14px;
    }
    .custom-search-input {
      height: 38px;
      padding: 6px 12px;
      font-size: 1rem;
      line-height: 1.5;
      border-radius: 0.375rem;
    }

    .custom-search-button {
      height: 38px;
      padding: 6px 12px;
      font-size: 1rem;
      line-height: 1.5;
      border-radius: 0.375rem;
    }
    .container-kolomPenitip {
      background:rgb(255, 255, 255);
      border-radius: 5px;
      border: 1px solid;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      margin-top: -20px;
      margin-left: -20px;
      width: auto;
    }
    .containerRekomendasi {
      background: #FFFFFF;
      border-radius: 20px;
      border: 2px solid;
      padding: 20px;
      box-shadow: 0 15px 20px rgba(0, 0, 0, 0.1);
      margin: -60px 60px 0 60px;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }
    .custom-tabs .nav-link {
        color: black;
        border-bottom: 2px solid transparent;
    }

    .custom-tabs .nav-link.active {
        color: #147b4c; /* Warna hijau seperti pada gambar */
        border-bottom: 3px solid #147b4c;
    }

    .custom-tabs .nav-link:hover {
        color: #147b4c;
    }

    .custom-tabs {
        border-bottom: 2px solid #ccc;
    }
    .search-container {
        position: relative;
        width: 600px;
        margin-top: -20px;
        margin-left: -20px;
    }
    .search-container input {
        width: 100%;
        padding: 10px 40px 10px 15px; /* padding kanan untuk ikon */
        border: 1px solid #ccc;
        border-radius: 8px;
    }
    .search-container button {
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        border: none;
        background: none;
        padding: 0;
        color: #888;
        cursor: pointer;
    }
  </style>
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
@include('navbar')
<div class="backgroundHome" style="margin-top: 50px;">
  <div class="container-kelola1" style="flex-direction: column; align-items: stretch; cursor:pointer;">
    <div>
    <ul class="nav nav-underline custom-tabs" style="margin-top: -30px; margin-left: -20px;">
            <li class="nav-item" style="margin-right: 20px;">
                <a class="nav-link" id="tab-penitip" onclick="window.location.href='/kelolaPenitip';"><strong>Penitip</strong></a>
            </li>
            <li class="nav-item" style="margin-right: 20px;">
                <a class="nav-link" id="tab-merchandise"><strong>Pesan</strong></a>
            </li>
            <li class="nav-item" style="margin-right: 20px;">
                <a class="nav-link" id="tab-pegawai" onclick="window.location.href='/pembayaran';"><strong>Pembayaran</strong></a>
            </li>
            <li class="nav-item" style="margin-right: 20px;">
                <a class="nav-link" id="tab-pegawai" onclick="window.location.href='/klaimMerchandise';"><strong>Klaim Merchandise</strong></a>
            </li>
        </ul>
    </div>
    <div class="container text-center" style="margin-top: -20px;">
        <div class="row align-items-start" style=" margin-right: 30px;">
            <div class="col">
                <strong>Nomor Pesanan</strong>
            </div>
            <div class="col">
                <strong>Tanggal Pesanan</strong>
            </div>
            <div class="col">
                <strong>Total Harga</strong>
            </div>
            <div class="col"></div>
        </div>
    </div>
    <div class="container-kolomPenitip py-2">
        <div class="container" style="font-size: 14px;">
            @if ($transaksis->isEmpty())
                <div class="alert alert-info">Tidak ada transaksi yang diproses</div>
            @else
                @foreach ($transaksis as $transaksi)
                  <div class="card mb-3">
                      <div class="card-body">
                          <div class="container text-center">
                              <div class="row align-items-start" style=" margin-right: 10px;">
                                  <div class="col">
                                      <strong>{{ optional($transaksi->detail_transaksi->first())->nota_transaksi ?? '-' }}</strong>
                                  </div>
                                  <div class="col">
                                      <strong>{{ \Carbon\Carbon::parse($transaksi->tanggal_pesan)->format('d/m/Y H:i') }}</strong>
                                  </div>
                                  <div class="col">
                                      <strong>Rp{{ number_format($transaksi->total_setelah_poin, 0, ',', '.') }}</strong>
                                  </div>
                                  <div class="col">
                                      <button class="submit" style="background-color: #016839; color: white; font-weight: bold; border-radius: 10px; width: 150px;"
                                          data-bs-toggle="modal" data-bs-target="#verifikasiModal{{ $transaksi->id_transaksi }}">
                                          <i class="bi bi-pencil-fill me-2"></i>Verifikasi
                                      </button>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>

                  <!-- Modal khusus untuk transaksi ini -->
                  <div class="modal fade" id="verifikasiModal{{ $transaksi->id_transaksi }}" tabindex="-1" aria-labelledby="verifikasiModalLabel{{ $transaksi->id_transaksi }}" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content rounded-4 py-3 px-4">
                            <div class="modal-header border-0 d-flex justify-content-between align-items-start">
                                <h5 class="modal-title fw-bold">Verifikasi Transaksi</h5>
                                <i type="button" class="fa-solid fa-rectangle-xmark rounded ms-auto" data-bs-dismiss="modal" aria-label="Close" style="color: #016839; font-size: 2.5rem; cursor: pointer;"></i>
                            </div>
                            <div class="modal-body">
                                <p class="mb-2">Bukti Pembayaran</p>
                                <img src="{{ asset('storage/bukti_transfer/' . $transaksi->bukti_transfer) }}" alt="Bukti Pembayaran" class="img-fluid mb-3" style="max-width: 100%; height: auto; border-radius: 10px;">
                                <p>Total Harga: <strong>Rp{{ number_format($transaksi->total_setelah_poin, 0, ',', '.') }}</strong></p>
                                <p>Barang yang dibeli</p>
                                <ul>
                                    @foreach ($transaksi->detail_transaksi as $detail)
                                        <li>{{ $detail->barang->nama_barang }}
                                          {{ $detail->barang->harga_barang ? ' - Rp' . number_format($detail->barang->harga_barang, 0, ',', '.') : '' }}
                                          ({{ $detail->jumlah_barang }} pcs)
                                        </li>
                                    @endforeach
                                </ul>
                                <p class="mb-2">Apakah Anda yakin ingin memverifikasi transaksi ini?</p>
                            </div>
                            <div class="modal-footer border-0 justify-content-center">
                              <form action="{{ route('transaksi.indexSudahDibayar', ['id' => $transaksi->id_transaksi, 'request' => 'disiapkan']) }}" method="POST">
                                  @csrf
                                  @method('PUT')
                                  <input type="hidden" name="request" value="disiapkan">
                                  <button type="submit" class="btn btn-success px-4 py-2 fw-bold rounded-3" style="background-color: #016839; color:white">
                                      Verifikasi
                                  </button>
                              </form>

                              <form action="{{ route('transaksi.indexSudahDibayar', ['id' => $transaksi->id_transaksi, 'request' => 'gagal']) }}" method="POST">
                                  @csrf
                                  @method('PUT')
                                  <input type="hidden" name="request" value="gagal">
                                  <button type="submit" class="btn btn-danger px-4 py-2 fw-bold rounded-3" style="color:white;">
                                      Gagalkan
                                  </button>
                              </form>
                            </div>
                          </div>
                      </div>
                  </div>
              @endforeach

            @endif
        </div>
    </div>
</div>
  <!-- Footer -->
  <footer>
    <div class="footer-container">
      <div>
        <p>&copy; 2025 MyWebsite. All rights reserved.</p>
      </div>
      <div class="footer-links">
        <a href="#">Home</a>
        <a href="#">About</a>
        <a href="#">Services</a>
        <a href="#">Contact</a>
      </div>
      <div class="footer-social">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
      </div>
    </div>
  </footer>
</div>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

</body>
