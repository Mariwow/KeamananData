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
    .container-profile {
      background: #FFFFFF;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 10px;
      border: 1px solid #ccc;
      margin: 30px 0px 0px 20px;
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
    <div style="display: flex; flex-direction: column; gap: 16px;">
        <div class="container-poinPenitip">
            <p style="font-size: 18px; margin: 0;"><strong>Poin Reward🪙</strong></p>
            <p style="font-size: 18px; color: #016839; margin: 4px 0;"><strong>{{ $penitip->poin_penitip }}</strong></p>
            <p style="font-size: 10px; text-align: center; margin: 0;"><strong>Unduh aplikasi untuk menukarkan poin dengan merchandise menarik!</strong></p>
        </div>

        <div class="container-saldo">
            <p style="font-size: 18px; margin: 0;"><strong>Saldo 💸</strong></p>
            <p style="font-size: 18px; color: #016839; margin: 4px 0;"><strong>Rp {{ $penitip->saldo }}</strong></p>
            <p style="font-size: 10px; text-align: center; margin: 0;"><strong>Ayo tingkatkan lagi penjualanmu !</strong></p>
        </div>
    </div>
    <div class="container-profile"style="flex-direction: column; align-items: stretch;">
        <div>
            <ul class="nav nav-underline custom-tabs" style="margin-top: -30px; margin-left: -20px;">
                <li class="nav-item" style="margin-right: 20px;">
                    <a class="nav-link" id="tab-profilePenitip" onclick="window.location.href='/profilePenitip';"><strong>Profile</strong></a>
                </li>
                <li class="nav-item" style="margin-right: 20px;">
                    <a class="nav-link" id="tab-daftarBarang" onclick="window.location.href='/daftarBarang';"><strong>Daftar Barang</strong></a>
                </li>
                <li class="nav-item" style="margin-right: 20px;">
                    <a class="nav-link" id="tab-penjualan" onclick="window.location.href='/penjualan';"><strong>Penjualan</strong></a>
                </li>
                <li class="nav-item" style="margin-right: 20px;">
                    <a class="nav-link" id="tab-penarikan" onclick="window.location.href='/penarikan';"><strong>Penarikan</strong></a>
                </li>
            </ul>
        </div>
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <form  method="GET" action="{{ route('penitip.daftarBarang') }}" class="search-container" style="display: flex; align-items: center; gap: 5px;">
                    <input type="text" placeholder="Cari Barang Anda" name="search" />
                    <button type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
        </div>
    @foreach ($barang as $item)
    <div class="container-daftarBarang">
       <div class="d-flex flex-column align-items-center">
            @foreach ($item->images->take(2) as $img)
                <img src="{{ asset('gambarBarang/' . $img->directory) }}" alt="Gambar Barang" style="height: 44px; width: 44px; object-fit: cover; border-radius: 5px; margin-bottom: 5px;" />
            @endforeach

            @if ($item->images->count() < 2)
                @for ($i = $item->images->count(); $i < 2; $i++)
                    <img src="{{ asset('images/default.png') }}" alt="Default" style="height: 44px; width: 44px; object-fit: cover; border-radius: 5px; margin-bottom: 5px;" />
                @endfor
            @endif
        </div>
            <div class="container text-center" style="padding-bottom: 0px; width:100%;">
                <div class="row">
                    <div class="col">
                        <strong>{{ $item->nama_barang }}</strong><br>
                        <span style="color: #016839; font-weight: bold;">Rp {{ number_format($item->harga_barang, 0, ',', '.') }}</span>
                    </div>
                    <div class="col">
                        <strong>Status</strong><br>
                        <span style="color: #016839; font-weight: bold;">{{ $item->status_barang }}</span>
                    </div>
                    <div class="col">
                        <strong>Tanggal Habis</strong><br>
                        <span style="color: #016839; font-weight: bold;">
                            {{
                                optional(optional($item->tanggal_akhir))
                                    ? \Carbon\Carbon::parse($item->tanggal_akhir)->translatedFormat('d M Y')
                                    : '-'
                            }}
                        </span>
                    </div>
                    <div class="col">
                        <strong>Batas Ambil</strong><br>
                        <span style="color: #016839; font-weight: bold;">
                            {{
                                optional(optional($item->batas_ambil))
                                    ? \Carbon\Carbon::parse($item->batas_ambil)->translatedFormat('d M Y')
                                    : '-'
                            }}
                        </span>
                    </div>
                    <div class="col">
                        <strong>Tanggal Ambil</strong><br>
                        <span style="color: #016839; font-weight: bold;">
                            {{
                                (!empty($item->tanggal_ambil) && $item->tanggal_ambil !== '0000-00-00 00:00:00')
                                    ? \Carbon\Carbon::parse($item->tanggal_ambil)->translatedFormat('d M Y')
                                    : '-'
                            }}
                        </span>
                    </div>
                    <div class="col">
                        <div class="d-flex flex-column gap-2">
                            @if (
                                strtolower($item->status_barang) !== 'terjual' &&
                                strtolower($item->status_barang) !== 'diambil' &&
                                strtolower($item->status_barang) !== 'diambil kembali'
                            )
                                @if($item->status_perpanjangan !== 'ya')
                                    <!-- Tombol Perpanjang -->
                                    <button type="button" class="btn btn-success text-white" data-bs-toggle="modal" data-bs-target="#perpanjangModal{{ $item->id_barang }}">
                                        <strong>Perpanjang</strong>
                                    </button>

                                    <!-- Modal Perpanjang -->
                                    <div class="modal fade" id="perpanjangModal{{ $item->id_barang }}" tabindex="-1" aria-labelledby="perpanjangModalLabel{{ $item->id_barang }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h1 class="modal-title fs-5 text-danger" id="perpanjangModalLabel{{ $item->id_barang }}">PERPANJANGAN HANYA BISA DILAKUKAN 1X</h1>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Apakah anda yakin ingin memperpanjang masa penitipan</p>
                                                    <p><strong>{{ $item->nama_barang }}</strong> selama 30 hari kedepan?</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <form action="{{ route('penitipan.perpanjang', $item->id_barang) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success text-white"><strong>Ya, Perpanjang</strong></button>
                                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><strong>Close</strong></button>
                                                        @if (session('success'))
                                                            <div class="alert alert-success mt-2">
                                                                {{ session('success') }}
                                                            </div>
                                                        @endif
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Tombol Ambil -->
                                <button type="button" class="btn btn-danger text-white" data-bs-toggle="modal" data-bs-target="#ambilModal{{ $item->id_barang }}">
                                    <strong>Ambil</strong>
                                </button>

                                <!-- Modal Ambil -->
                                <div class="modal fade" id="ambilModal{{ $item->id_barang }}" tabindex="-1" aria-labelledby="ambilModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="ambilModalLabel">Pengambilan Barang</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Apakah anda yakin tidak memperpanjang masa penitipan</p>
                                                <p><strong>{{ $item->nama_barang }}</strong> selama 30 hari kedepan?</p>
                                                <hr>
                                                <p class="text-danger">Batas Ambil <strong>
                                                    {{
                                                        optional(optional($item->batas_ambil))
                                                            ? \Carbon\Carbon::parse($item->batas_ambil)->translatedFormat('d M Y')
                                                            : '-'
                                                    }}</strong></p>
                                                <p class="text-danger">Lewat dari tanggal tersebut barang akan didonasikan!!</p>
                                            </div>
                                            <div class="modal-footer">
                                                <form method="POST" action="{{ route('penitipan.ambilBarang', $item->id_barang) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success text-white"><strong>Ambil Barang</strong></button>
                                                </form>
                                                <button type="button" class="btn btn-danger text-white" data-bs-dismiss="modal"><strong>Close</strong></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Tombol Lihat Detail (Selalu tampil) -->
                            <button type="button" class="btn btn-success text-white" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $item->id_barang }}">
                                Lihat Detail
                            </button>

                            <!-- Modal Lihat Detail -->
                            <div class="modal fade" id="exampleModal{{ $item->id_barang }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel{{ $item->id_barang }}">DETAIL BARANG {{ $item->nama_barang }}</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div style="display: flex; flex-direction: column; gap: 6px; text-align: left;">
                                                <div style="display: flex;"><div style="width: 180px; font-weight: bold;">Nama</div><div>: {{ $item->nama_barang }}</div></div>
                                                <div style="display: flex;"><div style="width: 180px; font-weight: bold;">Berat</div><div>: {{ $item->berat_barang }} kg</div></div>
                                                <div style="display: flex;"><div style="width: 180px; font-weight: bold;">Deskripsi</div><div>: {{ $item->deskripsi_barang }}</div></div>
                                                <div style="display: flex;"><div style="width: 180px; font-weight: bold;">Harga</div><div>: Rp {{ number_format($item->harga_barang, 0, ',', '.') }}</div></div>
                                                <div style="display: flex;"><div style="width: 180px; font-weight: bold;">Garansi</div><div>: {{ $item->garansi }}</div></div>
                                                <div style="display: flex;"><div style="width: 180px; font-weight: bold;">Status</div><div>: {{ $item->status_barang }}</div></div>
                                                <div style="display: flex;"><div style="width: 180px; font-weight: bold;">Tanggal Masuk</div><div>: {{ $item->tanggal_masuk }}</div></div>
                                                <div style="display: flex;"><div style="width: 180px; font-weight: bold;">Tanggal Akhir Penitipan</div><div>: {{ $item->tanggal_akhir }}</div></div>
                                                <div style="display: flex;"><div style="width: 180px; font-weight: bold;">Batas Ambil</div><div>: {{ $item->batas_ambil }}</div></div>
                                                <div style="display: flex;"><div style="width: 180px; font-weight: bold;">Tanggal Ambil</div><div>: {{ $item->tanggal_ambil }}</div></div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @if ($item->status_barang === 'diambil')
                    <div class="mt-2 text-center">
                        <span style="color: #FF0000;"><strong>Silahkan Ambil Barang Anda Di Kantor ReUseMart</strong></span>
                    </div>
                @endif
                @if ($item->status_perpanjangan === 'ya')
                    <span class="badge text-bg-success" style="margin-bottom: 0px; width:100%;">Diperpanjang</span>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    <!-- <div class="container-daftarBarang">
        <img src="{{ asset('images/ikatpinggang.png') }}" alt=""  style="height: 44px; width: 44px;"/>
        <div class="container text-center">
            <div class="row">
                <div class="col">
                    <strong>Ikat Pinggang LV</strong><br>
                    <span style="color: #016839; font-weight: bold;">Rp 200.000</span>
                </div>
                <div class="col">
                    <strong>Status</strong><br>
                    <span style="color: #dc3545; font-weight: bold;">Belum Terjual</span>
                </div>
                <div class="col">
                    <strong>Masa Penjualan</strong><br>
                    <span style="color: #dc3545; font-weight: bold;">02 Mei 2025</span>
                </div>
            </div>
        </div>
        <div style="align-self: flex-end; text-align: right;">
            <p style="margin: 0;">Apakah ingin melakukan perpanjangan?</p>
            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                <button type="button" class="btn btn-success"><strong>YA</strong></button>
                <button type="button" class="btn btn-danger"><strong>TIDAK</strong></button>
            </div>
        </div>
    </div> -->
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
        if (path.includes("profilePenitip")) {
            document.getElementById("tab-profilePenitip").classList.add("active");
        } else if (path.includes("daftarBarang")) {
            document.getElementById("tab-daftarBarang").classList.add("active");
        } else if (path.includes("penjualan")) {
            document.getElementById("tab-penjualan").classList.add("active");
        }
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