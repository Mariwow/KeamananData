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
    .container-poin {
        background: FFFFFF;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 40px;
        margin: 30px 0px 0px 50px;
        width: 200px;
        height:200px;
    }
    .container-profile {
        background: FFFFFF;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1px solid #ccc;
        margin: 30px 20px 20px 20px;
        height: 100%;
        min-height: 1000px;
        width: 1655px;
    }
    .container-2{
        background: FFFFFF;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 40px;
        margin: 30px 0px 0px 50px;
        width: 300px;
        height: 400px;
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

    .form-control2 {
        font-family: sans-serif;
        width: 100%;
        height: 40px;
        border-radius: 10px;
        padding: 4px 5px 5px 5px;
        font-size: 16px;
        border: 1.5px solid #898989;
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

    .custom-search-input2 {
        height: 38px;
        padding: 19px 12px;
        font-size: 1rem;
        line-height: 1.5;
        border-radius: 0.375rem;
    }
    </style>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="backgroundHome">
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
                        <i class="bi bi-cart-fill me-4" style="font-size: 1.75rem; color: #003c1f;"></i>
                        <div class="d-flex align-items-center gap-2" id="refoContainer" style="position: relative;">
                            <img src="{{ asset('images/profile.png') }}" alt="profile" class="rounded-circle" style="height: 44px; width: 44px;" />
                            <span class="fw-bold d-none d-sm-inline" id="refoName" style="cursor: pointer;">Owner</span>
                        </div>
                </div>
            </div>
        </nav>
        <div style="display: flex; gap: 20px;">
            <div class="container-profile" style="display: flex; flex-direction: column; gap: 6px; padding: 10px; box-sizing: border-box; margin-left: 20px; align-items: flex-start;">
                <ul class="nav nav-underline" style="margin-left: 50px; display: flex; gap: 30px;">
                    <li class="nav-item">
                        <a class="nav-link active" style="color: #016839; font-size: 20px;" aria-current="page" href="#"><strong>Laporan</strong></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="color: #016839; font-size: 20px;" href="{{ route('request') }}"><strong>Request Donasi</strong></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="color: #016839; font-size: 20px;" href="{{ route('donasi') }}"><strong>Donasi</strong></a>
                    </li>
                </ul>
                <hr style="border: 2px solid #; width: 100%; margin-top: 10px;">
                <div class="w-100 px-3 mt-4">
                    <div class="list-group" style="width: 95%; justify-content: center; margin: 0 auto;">
                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                            <span>Penjualan Bulanan Keseluruhan</span>
                            <div>
                                <button class="btn btn-outline-success me-2"><i class="bi bi-file-earmark-text me-1"></i> Tampilkan</button>
                                <button class="btn btn-success"><i class="bi bi-download me-1"></i> Download</button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                            <span>Laporan Komisi Bulanan per Produk</span>
                            <div>
                                <button class="btn btn-outline-success me-2"><i class="bi bi-file-earmark-text me-1"></i> Tampilkan</button>
                                <button class="btn btn-success"><i class="bi bi-download me-1"></i> Download</button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                            <span>Laporan Stok Gudang</span>
                            <div>
                                <button class="btn btn-outline-success me-2"><i class="bi bi-file-earmark-text me-1"></i> Tampilkan</button>
                                <button class="btn btn-success"><i class="bi bi-download me-1"></i> Download</button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                            <span>Laporan Penjualan per Kategori Barang</span>
                            <div>
                                <button class="btn btn-outline-success me-2"><i class="bi bi-file-earmark-text me-1"></i> Tampilkan</button>
                                <button class="btn btn-success"><i class="bi bi-download me-1"></i> Download</button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                            <span>Laporan Barang yang Masa Penitipannya Sudah Habis</span>
                            <div>
                                <button class="btn btn-outline-success me-2"><i class="bi bi-file-earmark-text me-1"></i> Tampilkan</button>
                                <button class="btn btn-success"><i class="bi bi-download me-1"></i> Download</button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                            <span>Laporan Donasi Barang</span>
                            <div>
                                <button class="btn btn-outline-success me-2"><i class="bi bi-file-earmark-text me-1"></i> Tampilkan</button>
                                <button class="btn btn-success"><i class="bi bi-download me-1"></i> Download</button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                            <span>Laporan Request Donasi</span>
                            <div>
                                <button class="btn btn-outline-success me-2"><i class="bi bi-file-earmark-text me-1"></i> Tampilkan</button>
                                <button class="btn btn-success"><i class="bi bi-download me-1"></i> Download</button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2">
                            <span>Laporan Transaksi Penitip</span>
                            <div>
                                <button class="btn btn-outline-success me-2"><i class="bi bi-file-earmark-text me-1"></i> Tampilkan</button>
                                <button class="btn btn-success"><i class="bi bi-download me-1"></i> Download</button>
                            </div>
                        </div>
                    </div>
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
    </div>
</body>