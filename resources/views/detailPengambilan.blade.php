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
    .container-detailPengiriman {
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
            <div class="container-detailPengiriman"style="flex-direction: column; align-items: stretch;">
                <div>
                    <ul class="nav nav-underline custom-tabs" style="margin-top: -30px; margin-left: -20px; display: flex; align-items: center; gap: 5px;">
                        <a href="/pengambilanBarang" style="display: flex; align-items: center; gap: 5px; text-decoration: none; color: inherit;">
                        <i class="bi bi-arrow-left-square-fill" style="font-size: 30px;"></i>
                        <span><strong>K E M B A L I</strong></span>
                        </a>
                    </ul>
                </div>
                <!-- Container Utama Horizontal -->
                <div class="container-daftarBarang" style="display: flex; flex-direction: row; gap: 40px; align-items: flex-start; flex-wrap: wrap;">
                    <!-- Kolom Kiri: Daftar Barang -->
                    <div class="container-barang1" style="flex: 2; display: flex; flex-direction: column; gap: 20px;">
                        @foreach ($transaksiPengambilan->detail_transaksi as $detail)
                            @php
                                $barang = $detail->barang;
                            @endphp
                            <div style="display: flex; flex-direction: row; gap: 30px; margin-bottom: 50px; max-width: 100%; flex-wrap: wrap;">
                                <!-- Kolom Gambar -->
                                <div style="display: flex; flex-direction: column; align-items: center; max-width: 300px; flex: 1;">
                                    <div style="width: 100%; height: 200px; margin-bottom: 15px;">
                                        <img id="mainImage-{{ $barang->id_barang }}"
                                            src="{{ asset('gambarBarang/' . $barang->images->first()->directory) }}"
                                            alt="gambar utama"
                                            style="width: 100%; height: 100%; object-fit: contain; border-radius: 5px;" />
                                    </div>
                                    <div style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap;">
                                        @foreach ($barang->images as $img)
                                            <img 
                                                src="{{ asset('gambarBarang/' . $img->directory) }}"
                                                alt="thumbnail"
                                                class="thumbnail-img"
                                                data-main="mainImage-{{ $barang->id_barang }}"
                                                style="width: 60px; height: 60px; object-fit: cover; border: 2px solid #ccc; border-radius: 5px; cursor: pointer;"
                                                onclick="switchImage(this)" />
                                        @endforeach
                                    </div>
                                </div>
                                <!-- Kolom Informasi -->
                                <div style="flex: 2; max-width: 600px;">
                                    <h4 style="margin-bottom: 10px;"><strong>{{ $barang->nama_barang }}</strong></h4>
                                    <div style="margin-bottom: 10px;">
                                        <strong>Penitip:</strong> {{ $barang->penitip->nama_penitip }} <br>
                                        <strong>Rating:</strong> 
                                        @php
                                            $rating = $barang->penitip->rating_penitip;
                                            $fullStars = floor($rating);
                                            $halfStar = ($rating - $fullStars) >= 0.25 && ($rating - $fullStars) < 0.75;
                                            $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                        @endphp

                                        @for ($i = 0; $i < $fullStars; $i++)
                                            <i class="fas fa-star" style="color: #FFA500;"></i>
                                        @endfor

                                        @if ($halfStar)
                                            <i class="fas fa-star-half-alt" style="color: #FFA500;"></i>
                                        @endif

                                        @for ($i = 0; $i < $emptyStars; $i++)
                                            <i class="far fa-star" style="color: #FFA500;"></i>
                                        @endfor

                                        <span style="margin-left: 5px;">({{ number_format($rating, 1) }} Stars)</span>
                                    </div>
                                    <p style="font-size: 24px; color: #016839;"><strong>Rp.{{ number_format($barang->harga_barang, 0, ',', '.') }}</strong></p>
                                    <p>{{ $barang->deskripsi_barang }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <!-- Kolom Kanan: Nota Transaksi -->
                    <div style="flex: 1; display: flex; flex-direction: column; align-items: flex-start; border-left: 1px solid #ccc; padding-left: 20px;">
                        <h5><strong>Nota Transaksi</strong></h5>
                        <ul>
                            @foreach($transaksiPengambilan->detail_transaksi as $detail)
                                <li>{{ $detail->nota_transaksi }}</li>
                            @endforeach
                        </ul>
                        <p><strong>Tanggal Pesan:</strong> {{ \Carbon\Carbon::parse($transaksiPengambilan->tanggal_pesan)->format('d M Y') }}</p>
                        <p><strong>Tanggal Lunas:</strong> {{ \Carbon\Carbon::parse($transaksiPengambilan->tanggal_lunas)->format('d M Y') }}</p>
                        <p><strong>Metode Pengiriman:</strong> {{ $transaksiPengambilan->metode_pengiriman }}</p>
                        <p><strong>Alamat Pengiriman:</strong> {{ $transaksiPengambilan->alamat_pengiriman }}</p>
                        <p><strong>Total Harga Barang:</strong> Rp {{ number_format($transaksiPengambilan->total_harga_barang, 0, ',', '.') }}</p>
                        <p><strong>Ongkir:</strong> Rp {{ number_format($transaksiPengambilan->ongkir, 0, ',', '.') }}</p>
                        <p><strong>Total Harga:</strong> <span style="color: #016839;"><strong>Rp {{ number_format($transaksiPengambilan->total_harga, 0, ',', '.') }}</strong></span></p>
                    </div>
                </div>`
            </div>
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
    <script>
        function switchImage(el) {
        const mainId = el.getAttribute('data-main');
        const mainImg = document.getElementById(mainId);
        mainImg.src = el.src;
        }
    </script>
    <script>
        const thumbnails = document.querySelectorAll('.thumbnail-img');
        thumbnails.forEach(img => {
        img.addEventListener('click', function () {
            thumbnails.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('mainImage').src = this.src;
        });
        });

        // Set thumbnail pertama sebagai aktif
        if (thumbnails.length > 0) thumbnails[0].classList.add('active');
    </script>
</div>
</body>
</html>