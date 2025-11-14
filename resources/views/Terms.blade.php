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

        .judul {
            font-size: 60px;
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
        .container {
            margin-top: 50px;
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
        /* Make the carousel container have space around it */
        #carouselExampleIndicators {
            margin: 20px 50px 0 50px; /* top, right, bottom, left */
            border-radius: 20px;
            overflow: hidden;
        }

        /* Make sure the images respect the rounded corners */
        .carousel-item img {
            height: 300px; /* Keep consistent height */
            width: 100%;
            object-fit: cover;
            border-radius: 20px;
        }

        /* Optional: apply inner padding to the slide content */
        .carousel-item {
            padding: 10px;
        }
        .containerKategori {
            background: #FFFFFF;
            border-radius: 20px;
            border: 1px;
            padding: 20px;
            box-shadow: 0 15px 20px rgba(0, 0, 0, 0.1);
            margin: 20px 60px 0 60px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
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
        .kategori-card {
            width: 150px;
            height: 150px;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.2s;
            background-color: #ffffff;
        }

        .kategori-card:hover {
            transform: translateY(-5px);
        }

        .kategori-img {
            height: 90px;
            object-fit: contain;
            margin-top: 5px;
            padding: 0;
        }

        .kategori-card .card-title {
            margin-top: 2px;
            font-size: 14px;
        }

        .custom-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
        }
        .custom-grid .card {
            width: 100%;
        }
        main{
            padding-top: 40px;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-light" style="background-color: #ffffff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <div class="container-fluid d-flex align-items-center justify-content-between px-3 px-md-5 py-2">
            <div class="d-flex align-items-center" style="margin-left: 100px;">
                <img src="{{ asset('images/logo.png') }}" alt="logo" class="logo" style="height: 40px;" />
            </div>
            <form class="d-flex align-items-center" role="search">
                <input class="form-control me-2 custom-search-input" type="search" placeholder="Search" aria-label="Search">
                <button class="btn btn-outline-success custom-search-button" type="submit">Search</button>
            </form>
            <div class="d-flex align-items-center" style="margin-right: 100px;">
                <button class="btn btn-outline-success me-2" style="width:120px;"></i><strong>LOGIN</strong></button>
            </div>
        </div>
    </nav>
    <div class="container mb-3">
        <h1 class="judul">Terms & Conditions ReUseMart</h1>
    </div>
    <div class="container">
        <p>
            ReUseMart adalah sebuah platform digital berbasis aplikasi dan website yang berfungsi sebagai marketplace untuk penjualan dan pembelian barang-barang bekas layak pakai (preloved). ReUseMart hadir dengan tujuan untuk mendukung ekonomi sirkular dan memberikan solusi berkelanjutan bagi masyarakat yang ingin menjual atau membeli barang bekas dengan mudah, aman, dan terpercaya.
        </p>
        <br><br>

        <p style="font-weight: bold;">Pendaftaran Pengguna</p>
        <ul>
            <li>Setiap pengguna wajib mendaftar dan membuat akun sebelum dapat melakukan transaksi di platform ReUseMart. Informasi yang diberikan harus akurat dan valid.</li>
        </ul>
        <br><br>

        <p style="font-weight: bold;">Barang yang Dijual</p>
        <ul>
            <li>Barang yang dijual harus merupakan barang bekas layak pakai dan tidak melanggar hukum atau hak pihak lain. ReUseMart berhak menolak atau menghapus daftar barang yang tidak sesuai kebijakan.</li>
        </ul>
        <br><br>

        <p style="font-weight: bold;">Transaksi dan Pembayaran</p>
        <ul>
            <li>Semua transaksi dilakukan melalui sistem pembayaran yang telah disediakan oleh ReUseMart. ReUseMart tidak bertanggung jawab atas transaksi yang dilakukan di luar platform.</li>
        </ul>
        <br><br>

        <p style="font-weight: bold;">Pengiriman dan Pengambilan Barang</p>
        <ul>
            <li>Penjual dan pembeli bertanggung jawab untuk menyepakati metode pengiriman atau pengambilan barang. ReUseMart menyediakan opsi pengiriman melalui mitra logistik atau pengambilan langsung sesuai kesepakatan.</li>
        </ul>
        <br><br>

        <p style="font-weight: bold;">Keamanan dan Penipuan</p>
        <ul>
            <li>ReUseMart mengutamakan keamanan pengguna dan memiliki sistem pelaporan terhadap aktivitas mencurigakan atau penipuan. Pengguna yang melanggar ketentuan dapat dikenai sanksi hingga pemblokiran akun.</li>
        </ul>
        <br><br>

        <p style="font-weight: bold;">Kebijakan Pengembalian</p>
        <ul>
            <li>Karena barang yang dijual merupakan barang bekas, kebijakan pengembalian dapat disesuaikan oleh masing-masing penjual. ReUseMart mendorong penjual untuk mencantumkan informasi ini secara jelas.</li>
        </ul>
        <br><br>

        <p style="font-weight: bold;">Perubahan Ketentuan</p>
        <ul>
            <li>ReUseMart berhak untuk mengubah syarat dan ketentuan sewaktu-waktu dengan atau tanpa pemberitahuan sebelumnya. Pengguna disarankan untuk secara berkala meninjau halaman Syarat & Ketentuan.</li>
        </ul>
        <br><br>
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
    <script>
        function toggleRefoModal() {
        const modal = document.getElementById("refoModal");
        modal.style.display = modal.style.display === "none" ? "block" : "none";
        }

        document.getElementById("refoName").addEventListener("click", toggleRefoModal);

        // Optional: Click outside to close the modal
        document.addEventListener("click", function(event) {
        const container = document.getElementById("refoContainer");
        const modal = document.getElementById("refoModal");
        if (!container.contains(event.target)) {
            modal.style.display = "none";
        }
        });
    </script>
    <script>
        document.getElementById('showMoreBtn').addEventListener('click', function () {
        document.querySelectorAll('.hidden-group').forEach(function (el) {
            el.classList.remove('d-none');
        });
        this.style.display = 'none'; // Sembunyikan tombol setelah diklik
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
    </div>
</body>
</html>