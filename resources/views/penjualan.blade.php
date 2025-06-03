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
      height: 550px;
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
            <p style="font-size: 18px; color: #016839; margin: 4px 0;"><strong>2000</strong></p>
            <p style="font-size: 10px; text-align: center; margin: 0;"><strong>Unduh aplikasi untuk menukarkan poin dengan merchandise menarik!</strong></p>
        </div>

        <div class="container-saldo">
            <p style="font-size: 18px; margin: 0;"><strong>Saldo 💸</strong></p>
            <p style="font-size: 18px; color: #016839; margin: 4px 0;"><strong>Rp 200.000</strong></p>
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
        </ul>
    </div>
    @if(isset($penjualan) && $penjualan->barang)
        @foreach ($penjualan->barang->where('status_barang', 'terjual') as $barang)
            <div class="container-daftarBarang mt-3 p-3 border rounded">
                <img src="{{ asset('images/ikatpinggang.png') }}" alt="" style="height: 44px; width: 44px;" />
                <div class="container text-center">
                    <div class="row">
                        <div class="col">
                            <strong>{{ $barang->nama_barang }}</strong><br>
                            <span style="color: #016839; font-weight: bold;">
                                Rp {{ number_format($barang->harga_barang, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="col">
                            <strong>Profit</strong><br>
                            <span style="color: #016839; font-weight: bold;">
                                + Rp {{ number_format($barang->harga_barang, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="col">
                            <strong>Tanggal Terjual</strong><br>
                            <span style="color: #016839; font-weight: bold;">
                                {{ \Carbon\Carbon::parse($barang->tanggal_ambil)->translatedFormat('d F Y') }}
                            </span>
                        </div>
                    </div>
                </div>
                @if (strtolower($barang->status_perpanjangan) === 'ya')
                    <span class="badge text-bg-success mt-2">Diperpanjang</span>
                @endif
            </div>
        @endforeach
    @else
        <p>Tidak ada data penjualan tersedia.</p>
    @endif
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
        if (path.includes("profilePenitip")) {
            document.getElementById("tab-profilePenitip").classList.add("active");
        } else if (path.includes("daftarBarang")) {
            document.getElementById("tab-daftarBarang").classList.add("active");
        } else if (path.includes("penjualan")) {
            document.getElementById("tab-penjualan").classList.add("active");
        }
    </script>
</div>
</body>
</html>