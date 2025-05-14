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

    .form-control3 {
        width: 77%;
        height: 30px;
        padding: 0 10px;
        font-size: 16px;
        border-radius: 1px;
        border: 1px solid #113C23;
        box-sizing: border-box;
        margin: 10px 3px 10px 3px;
        text-align: center;
        font-weight: bold;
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

    .container-kolomRequest {
      background:rgb(255, 255, 255);
      border-radius: 5px;
      border: 1px solid;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      margin: 20px auto;
      width: 95%;
      justify-content: center;
      margin: 20px auto;
    }
    
    .request-item {
        border: 1px solid black !important;
        border-radius: 10px;
    }

    .modal-content {
        border-radius: 20px;
        border: none;
    }

    .form-controlReq {
      font-family: sans-serif;
      width: 100%;
      max-width: 1000px;
      height: 40px;
      border-radius: 5px;
      padding-left: 10px;
      font-size: 16px;
      border: 1.5px solid #898989;
      box-sizing: border-box;
      padding-left: 45px;
    }
    .input-textReq{
      padding: 0px;
      width: 100%;
      align-items: center;
      display:flex;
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
                        <a class="nav-link" style="color: #016839; font-size: 20px;" href="{{ route('laporan') }}"><strong>Laporan</strong></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="color: #016839; font-size: 20px;" href="{{ route('request') }}"><strong>Request Donasi</strong></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" style="color: #016839; font-size: 20px;" aria-current="page" href="{{ route('donasi') }}"><strong>Donasi</strong></a>
                    </li>
                </ul>
                <hr style="border: 2px solid #; width: 100%; margin-top: 10px;">
                <div class="w-100 px-3 ">
                    <form method="GET" action="{{ route('donasi') }}" class="d-flex align-items-center mb-4" role="search" style="width: 95%; margin: 0 auto;">
                        <i class="bi bi-search position-absolute ms-3" style="color: gray;"></i>
                        <input type="text" name="search" class="form-control ps-5" placeholder="Cari donasi..." value="{{ request('search') }}" style="border-radius: 10px;">
                    </form>
                    <div class="w-100 px-3">
                        <h4 class="fw-bold mt-4 mb-3" style="color: #016839; margin-left:40px;">Daftar Donasi</h4>

                        <!-- Header -->
                        <div class="d-flex border rounded fw-bold text-center request-item" style="width: 95%; margin: 0 auto;">
                            <div class="py-2 px-3" style="width: 20%;">Organisasi</div>
                            <div class="py-2 px-3 border-start" style="width: 20%;">Barang Request</div>
                            <div class="py-2 px-3 border-start" style="width: 15%;">Penitip</div>
                            <div class="py-2 px-3 border-start" style="width: 15%;">Penerima</div>
                            <div class="py-2 px-3 border-start" style="width: 10%;">Tanggal</div>
                            <div class="py-2 px-3 border-start" style="width: 10%;">Pegawai</div>
                            <div class="py-2 px-3 border-start" style="width: 10%;">Aksi</div>
                        </div>

                        <!-- Isi -->
                        @foreach ($donasiList as $donasi)
                            <div class="d-flex align-items-center border rounded mb-2 request-item"
                                style="width: 95%; justify-content: center; margin: 10px auto; padding: 10px 0;">

                                <!-- Organisasi -->
                                <div class="d-flex align-items-center text-truncate px-2" style="width: 20%;">
                                    <img src="{{ asset('images/fotoprofil.png') }}" alt="Logo"
                                        class="rounded-circle me-2" style="height: 40px; width: 40px;">
                                    <span class="text-truncate" style="font-size: 0.9rem;">{{ $donasi->request->organisasi->nama_organisasi ?? '-' }}</span>
                                </div>

                                <!-- Barang Request -->
                                <div class="text-center text-truncate px-2" style="width: 20%;">
                                    {{ $donasi->request->barang_request ?? '-' }}
                                </div>

                                <!-- Penitip -->
                                <div class="text-center px-2" style="width: 15%;">
                                    {{ $donasi->penitip->nama_penitip ?? '-' }}
                                </div>

                                <!-- Penerima -->
                                <div class="text-center px-2" style="width: 15%;">
                                    {{ $donasi->nama_penerima }}
                                </div>

                                <!-- Tanggal -->
                                <div class="text-center px-2" style="width: 10%;">
                                    {{ \Carbon\Carbon::parse($donasi->tanggal_donasi)->format('Y-m-d') }}
                                </div>

                                <!-- Pegawai -->
                                <div class="text-center px-2" style="width: 10%;">
                                    {{ $donasi->pegawai->nama_pegawai ?? '-' }}
                                </div>

                                <!-- Aksi -->
                                <div class="text-center px-2" style="width: 10%;">
                                    <form action="{{ route('donasi.destroy', $donasi->id_donasi) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm px-3" onclick="return confirm('Hapus donasi ini?')">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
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
    </div>
</body>
</html>