<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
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
      background: #EFEFEF; /* perbaikan warna */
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
    .container-poinPenitip{
        background: #FFFFFF;
        border-radius: 10px;
        display: flex;
        flex-direction: column; 
        align-items: center; 
        justify-content: center; 
        gap: 6px; 
        width : 200px;
        height: 200px; 
        border: 1px solid #ccc; 
        padding: 10px; 
        box-sizing: border-box;
        margin: 35px 0px 0px 20px;
    }
    .container-saldo{
        background: #FFFFFF;
        border-radius: 10px;
        display: flex;
        flex-direction: column; 
        align-items: center; 
        justify-content: center; 
        gap: 6px; 
        width : 200px;
        height: 200px; 
        border: 1px solid #ccc; 
        padding: 10px; 
        box-sizing: border-box;
        margin: 10px 0px 0px 20px;
    }
    .container-pengiriman {
      background: #FFFFFF;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 10px;
      border: 1px solid #ccc;
      margin: 30px 0px 0px 170px;
      height: auto;
      width: 1200px;
    }
    .container-daftarBarang{
      background:rgb(255, 255, 255);
      border-radius: 20px;
      border: 1px solid;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 40px;
      margin-top: 15px;
      width: auto;
      height: auto;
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
    .custom-tabs .nav-link {
        color: black;
        border-bottom: 2px solid transparent;
        cursor: pointer;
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
        margin-top: 10px;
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
    .btn-status {
        background-color: white;
        color: #555;
        border: 1px solid #ccc;
        border-radius: 10px;
        padding: 6px 18px;
        font-size: 14px;
        margin-right: 6px;
        transition: all 0.3s ease;
    }

    .btn-status:hover {
        background-color: #e6f2ec;
        color: #016839;
        border-color: #016839;
    }

    .btn-status.active {
        background-color: #e6f2ec;
        color: #016839;
        border: 1px solid #016839;
    }
  </style>
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  @include('navbar')
    <div class="backgroundHome" style="margin-top: 50px;">
        <div style="display: flex; gap: 20px;">
            <div class="container-pengiriman"style="flex-direction: column; align-items: stretch;">
            <div>
                <ul class="nav nav-underline custom-tabs" style="margin-top: -30px; margin-left: -20px;">
                    <li class="nav-item" style="margin-right: 20px;">
                        <a class="nav-link" id="tab-kelolaBarang" onclick="window.location.href='/penitipanBarang';"><strong>Kelola Barang</strong></a>
                    </li>
                    <li class="nav-item" style="margin-right: 20px;">
                        <a class="nav-link" id="tab-pengambilan" onclick="window.location.href='/pengambilanBarang';"><strong>Pengambilan Barang</strong></a>
                    </li>
                    <li class="nav-item" style="margin-right: 20px;">
                        <a class="nav-link" id="tab-pengiriman" onclick="window.location.href='/pengirimanBarang';"><strong>Pengiriman Barang</strong></a>
                    </li>
                </ul>
            </div>
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <form  method="GET" class="search-container" style="display: flex; align-items: center; gap: 5px;">
                        <input type="text" placeholder="Cari Transaksi Disini" name="search" />
                        <button type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>
            </div>
            @foreach($transaksi as $t)
            <div class="container-daftarBarang">
                <div class="container text-center" style="padding-bottom: 0px; width:100%;">
                    <div class="row">
                        <div class="col border-end pe-4">
                            <strong>ID Transaksi</strong><br>
                            <span style="color: #016839; font-weight: bold;"> {{ $t->id_transaksi }}</span>
                        </div>
                        <div class="col border-end pe-4">
                            <strong>Nama Pembeli</strong><br>
                            <span style="color: #016839; font-weight: bold;">
                                {{ $t->pembeli->nama_pembeli ?? '-' }}
                            </span>
                        </div>
                        <div class="col border-end pe-4">
                            <strong>Item</strong><br>
                            <span style="color: #016839; font-weight: bold;">
                                @foreach($t->detail_transaksi->take(2) as $detail)
                                    <li>{{ $detail->barang->nama_barang }}</li>
                                @endforeach
                            </span>
                        </div>
                        <div class="col border-end pe-4">
                            <strong>Tanggal Lunas</strong><br>
                            <span style="color: #016839; font-weight: bold;"> 
                                {{ optional(optional($t->tanggal_lunas))
                                ? \Carbon\Carbon::parse($t->tanggal_lunas)->translatedFormat('d M Y')
                                : '-' }}
                            </span>
                        </div>
                        <div class="col border-end pe-4">
                            <strong>Status Transaksi</strong><br>
                            <span style="font-weight: bold; color: {{ strtolower($t->status_transaksi) == 'gagal' ? 'red' : '#016839' }};">
                                {{ $t->status_transaksi }}
                            </span>
                        </div>
                        <div class="col border-end pe-4">
                            <div class="d-flex flex-column">
                                <a href="{{ url('/detailPengiriman/' . $t->id_transaksi) }}" class="btn btn-success text-white mb-2">
                                    <strong>Lihat Detail</strong>
                                </a>
                                @if(strtolower($t->status_transaksi) != 'gagal')
                                    @if(strtolower($t->status_transaksi) != 'gagal' && (empty($t->tanggal_kirim_ambil) || $t->tanggal_kirim_ambil == '0000-00-00 00:00:00'))
                                        <button type="button" class="btn btn-danger text-white" data-bs-toggle="modal" data-bs-target="#jadwalPengirimanModal{{ $t->id_transaksi }}">
                                            <strong>Buat Jadwal</strong>
                                        </button>
                                    @endif
                                    <div class="modal fade" id="jadwalPengirimanModal{{ $t->id_transaksi }}" tabindex="-1" aria-labelledby="jadwalPengirimanModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form action="{{ route('atur.jadwal', $t->id_transaksi) }}" method="POST">
                                                @csrf
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Jadwal Pengiriman Barang <strong>ID Transaksi {{ $t->id_transaksi }}</strong></h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-start">
                                                        <p><strong>Pembeli :</strong>
                                                            <span style="color: #016839;"><strong>{{ $t->pembeli->nama_pembeli ?? '-' }}</strong></span>
                                                        </p>
                                                        <p><strong>Nama Barang :</strong>
                                                            <span style="color: #016839;"><strong>{{ $t->detail_transaksi->take(2)->pluck('barang.nama_barang')->implode(', ') }}</strong></span>
                                                        </p>
                                                        <p><strong>Total Harga Barang :</strong>
                                                            <span style="color: #016839;"><strong>Rp {{ number_format($t->total_harga_barang, 0, ',', '.') }}</strong></span>
                                                        </p>
                                                        <p><strong>Ongkir :</strong>
                                                            <span style="color: #016839;"><strong>Rp {{ number_format($t->ongkir, 0, ',', '.') }}</strong></span>
                                                        </p>
                                                        <p ><strong>Total Harga :</strong> 
                                                            <span style="color: #016839;"><strong>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</strong></span>
                                                        </p>
                                                        @php
                                                            $tanggalLunas = \Carbon\Carbon::parse($t->tanggal_lunas);
                                                            $batasWaktu = $tanggalLunas->copy()->setTime(16, 0);
                                                            $hariTanggalLunas = $tanggalLunas->toDateString(); // ambil tanggalnya aja
                                                            $besok = $tanggalLunas->copy()->addDay()->toDateString(); // besok dari tanggal lunas

                                                            // tentukan tanggal minimal pengiriman
                                                            $tanggalMinPengiriman = $tanggalLunas->gt($batasWaktu) ? $besok : $hariTanggalLunas;
                                                        @endphp
                                                        <p><strong>Jadwal Pengiriman :</strong></p>
                                                        <input type="date" name="tanggal_kirim_ambil" id="tanggal_kirim"
                                                                class="form-control"
                                                                min="{{ $tanggalMinPengiriman }}"
                                                                value="{{ $tanggalMinPengiriman }}" required>
                                                        <small class="text-muted">*Pengiriman tidak bisa dilakukan di hari yang sama jika transaksi masuk setelah jam 16:00</small>
                                                        <p><strong>Pilih Kurir:</strong></p>
                                                        <select name="id_kurir" class="form-control" required>
                                                            <option value="">-- Pilih Kurir --</option>
                                                            @php
                                                                $kurirs = \App\Models\Pegawai::where('id_jabatan', 6)->get();
                                                            @endphp
                                                            @foreach ($kurirs as $kurir)
                                                                <option value="{{ $kurir->id_pegawai }}">{{ $kurir->nama_pegawai }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Save changes</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                                @if(!empty($t->tanggal_kirim_ambil) && $t->tanggal_kirim_ambil != '0000-00-00 00:00:00')
                                    <a href="{{ route('cetakNotaKurir', ['id_transaksi' => $t->id_transaksi]) }}" class="btn btn-success text-white">
                                        <strong>Nota Kurir</strong>
                                    </a>
                                    @if($t->status_transaksi != 'dikirim' && !empty($t->tanggal_kirim_ambil))
                                        <button class="btn btn-warning text-white kirim-btn mt-2" data-id="{{ $t->id_transaksi }}">
                                            <strong>Kirim Barang</strong>
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                    @if(!empty($t->tanggal_kirim_ambil) && $t->tanggal_kirim_ambil != '0000-00-00 00:00:00')
                        <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
                            <p class="fw-bold m-0" style="color:rgb(249, 108, 33)">
                                Jadwal pengiriman telah diatur pada tanggal {{ optional(optional($t->tanggal_kirim_ambil))
                                ? \Carbon\Carbon::parse($t->tanggal_kirim_ambil)->translatedFormat('d M Y')
                                : '-' }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
  <!-- Footer -->
  <footer class="pt-4 px-5">
            <div class="row">
                <div class="col-4 col-md">
                    <h5 class="bold mb-4 mt-4">Reusemart</h5>
                    <ul class="list-unstyled text-small">
                        <li>
                            <p class="m-0 mb-3 bold" style="color: #016839;">Contact us</p>
                        </li>
                        <li>
                            <p class="m-0 mb-2"> reusemart@gmail.com</p>
                        </li>
                        <li>
                            <p class="m-0 mb-2">+62-2345-6789</p>
                        </li>
                        <li>
                            <p class="m-0 mb-2" style="width: 16rem;">Jalan Tambakbayan No.88, Babarsari, Depok,
                                Sleman</p>
                        </li>
                    </ul>
                </div>
                <div class="col-4 col-md">
                    <ul class="ms-5 list-unstyled text-small">
                        <li><a href="{{ url('about') }}" class="text-decoration-none">
                                <p class="bold mb-0" style="color:rgb(255, 255, 255); margin-top: 70px;">About</p>
                            </a></li>
                        <li><a href="{{ url('Terms') }}" class="text-decoration-none">
                                <p class="bold mt-2" style="color:rgb(255, 255, 255);">Terms & Condition</p>
                            </a></li>
                        <li>
                            <p class="bold mt-4" style="color:rgb(255, 255, 255);">Follow Us</p>
                        </li>
                        <li>
                            <ul class="list-unstyled d-flex">
                                <li><a class="link-light" href="https://facebook.com"><i
                                    class="fa-brands fa-square-facebook fa-2x"></i></a></li>
                                <li class="ms-3"><a class="link-light" href="https://instagram.com"><i
                                    class="fa-brands fa-square-instagram fa-2x"></i></a></li>
                                <li class="ms-3"><a class="link-light" href="https://x.com"><i
                                    class="fa-brands fa-square-x-twitter fa-2x"></i></a></li>
                                <li class="ms-3"><a class="link-light" href="https://linkedin.com"><i
                                    class="fa-brands fa-linkedin fa-2x"></i></a></li>
                            </ul>
                        </li>
                    </ul>
                </div>

                <div class="col-md-4">
                    <h5 class="mt-5 text-center text-white bold">Get In Touch</h5>
                    <h2 class="text-center text-white bold">Join Our Newsletter</p>
                        <form class="d-flex mt-5">
                            <input type="email" class="form-control" placeholder="Your email">
                            <button type="submit" class="btn btn-dark ms-4 rounded-pill">Subscribe</button>
                        </form>
                </div>
            </div>
            <div class="text-center mt-5">
                <p class="text-white pb-3 m-0"> Reusemart Copyright © 2025. All rights reserved.</p>
            </div>
        </footer>
    <!-- Script Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"crossorigin="anonymous"></script>
  <script>
    document.querySelectorAll('.fa-eye-slash').forEach(function(icon) {
      icon.addEventListener('click', function() {
        const input = this.previousElementSibling;
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);

        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
      });
    });
  </script>
  <script>
    function togglePenitipModal() {
      const modal = document.getElementById("penitipModal");
      modal.style.display = modal.style.display === "none" ? "block" : "none";
    }

    document.getElementById("penitipName").addEventListener("click", togglePenitipModal);

    // Optional: Click outside to close the modal
    document.addEventListener("click", function(event) {
      const container = document.getElementById("penitipContainer");
      const modal = document.getElementById("penitipModal");
      if (!container.contains(event.target)) {
        modal.style.display = "none";
      }
    });
  </script>
  <script>
        // Mendapatkan path URL saat ini
        const path = window.location.pathname;
        // Logika tab aktif berdasarkan path
        if (path.includes("kelolaBarang")) {
            document.getElementById("tab-kelolaBarang").classList.add("active");
        } else if (path.includes("pengambilanBarang")) {
            document.getElementById("tab-pengambilan").classList.add("active");
        } else if (path.includes("pengirimanBarang")) {
            document.getElementById("tab-pengiriman").classList.add("active");
        }
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.kirim-btn').forEach(function (button) {
            button.addEventListener('click', function () {
                const id = this.dataset.id;

                fetch(`/transaksi/kirim/${id}`, {
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                }).then(response => {
                    if (response.ok) {
                        location.reload(); // reload untuk update status di halaman
                    } else {
                        alert('Gagal mengirim barang!');
                    }
                });
            });
        });
    });
    </script>

    <script>
        if (window.location.search.includes('search=')) {
            if (performance.navigation.type === 1) {
                // Ini reload
                window.location.href = window.location.pathname;
            }
        }
    </script>
    @if (session('success'))
    <script>
        var toast = new bootstrap.Toast(document.getElementById('success-toast'));
        toast.show();
    </script>
    @endif

    @if ($errors->any())
    <script>
        var toast = new bootstrap.Toast(document.getElementById('error-toast'));
        toast.show();
    </script>
    @endif
</div>
</body>
</html>