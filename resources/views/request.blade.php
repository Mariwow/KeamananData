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
                        <a class="nav-link active" style="color: #016839; font-size: 20px;" aria-current="page" href="#"><strong>Request Donasi</strong></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="color: #016839; font-size: 20px;" href="{{ route('donasi') }}"><strong>Donasi</strong></a>
                    </li>
                </ul>
                <hr style="border: 2px solid #; width: 100%; margin-top: 10px;">
                <div class="w-100 px-3 ">
                    <form class="d-flex align-items-center position-relative" role="search" style="width: 95%; justify-content: center; margin: 0 auto;">
                        <i class="bi bi-search position-absolute" style="left: 20px; color: gray; font-size: 1.25rem;"></i>
                        <input class="form-control2 custom-search-input2 ps-5" type="search" placeholder="Cari request" aria-label="Search Request">
                    </form>

                    <div class="d-flex border rounded overflow-hidden request-item" style="width: 95%; justify-content: center; margin: 20px auto;">
                        <div class="text-center fw-bold py-2 px-3" style="left:60px; width: 15%;">Nama Organisasi</div>
                        <div class="text-center fw-bold py-2 px-3 border-start" style="width: 35%;">Request</div>
                        <div class="text-center fw-bold py-2 px-3 border-start" style="width: 60%; left:-60px;">Tanggal Request</div>
                    </div>

                    </div>
                    @php
                        $requestList = [
                            [
                                'nama' => 'Palang ABC',
                                'request' => 'lemari, kulkas, baju, bekas, absba, asjbajbsjbas, asbjabs, ajsbja, , asubs',
                                'tanggal' => '20/12/2004',
                                'foto' => 'images/fotoprofil.png'
                            ],
                            [
                                'nama' => 'Palang ABC',
                                'request' => 'lemari, kulkas, baju, bekas, absba, asjbajbsjbas, asbjabs, ajsbja, , asubs',
                                'tanggal' => '20/12/2004',
                                'foto' => 'images/fotoprofil.png'
                            ],
                            [
                                'nama' => 'Palang ABC',
                                'request' => 'lemari, kul',
                                'tanggal' => '20/12/2004',
                                'foto' => 'images/fotoprofil.png'
                            ],
                        ];
                    @endphp

                    <div class="align-items-center position-relative" role="search" style="width: 93%; justify-content: center; margin: 0 auto;">
                        @foreach ($requestList as $index => $req)
                            <div class="d-flex justify-content-between align-items-center px-3 py-2 mb-3 request-item">         
                                <!-- Left: Logo + Org Name -->
                                <div class="d-flex align-items-center" style="min-width: 400px;">
                                    <img src="{{ $req['foto'] }}" alt="profile" class="rounded-circle px-3" style="height: 55px; min-width: px;" />
                                    <div class="fw-bold px-3">{{ $req['nama'] }}</div>
                                </div>

                                <!-- Middle: Request -->
                                <div class="text-center" style="min-width: 240px; max-width: 240px; word-break: break-word; overflow-wrap: break-word; white-space: normal;">
                                    {{ $req['request'] }}
                                </div>


                                <!-- Middle Right: Date -->
                                <div class="text-center" style="min-width: 500px;">
                                    {{ $req['tanggal'] }}
                                </div>

                                <!-- Right: Buttons -->
                                <div class="d-flex gap-2">
                                    <button class="btn btn-danger" style="width:120px; height:50px;">Hapus</button>
                                    <button class="btn btn-success" style="width:200px; background-color:#016839;" data-bs-toggle="modal" data-bs-target="#donasiModal">
                                        <span class="px-1 rounded">Donasi</span>kan
                                    </button>
                                </div>
                        </div>
                        
                    @endforeach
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
    <!-- Donasi Modal -->
    <div class="modal fade" id="donasiModal" tabindex="-1" aria-labelledby="donasiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content p-4 rounded-4">
            <div class="d-flex gap-4">
                <!-- Left Side: Profile and Request Info -->
                <div class="text-center">
                <img src="https://cdn-icons-png.flaticon.com/512/620/620851.png" alt="Fox" class="rounded-circle mb-2" width="120">
                <h5 class="fw-bold">Palang Merah Indonesia</h5>
                <div class="text-start mt-3">
                    <label class="fw-bold">Request</label>
                    <input type="text" class="form-control mb-3" value="Kursi Kayu" disabled>
                    <label class="fw-bold">Riwayat</label>
                    <div class="border p-2 rounded" style="height: 150px; overflow-y: auto;">
                    <!-- Dummy Riwayat List -->
                    <div class="d-flex align-items-center gap-2 border rounded p-2 mb-2">
                        <img src="https://cdn-icons-png.flaticon.com/512/2747/2747583.png" width="30">
                        <div>
                        <div class="fw-bold">Kursi Jati</div>
                        <small>2025-04-05</small>
                        </div>
                    </div>
                    <!-- Repeat this div if needed -->
                    </div>
                </div>
                </div>

                <!-- Right Side: Donation Form -->
                <div class="w-100 ps-4">
                <label class="fw-bold">Barang Donasi</label>
                <input type="text" class="form-control mb-3" placeholder="Barang yang didonasikan">

                <div class="row mb-3">
                    <div class="col">
                    <label class="fw-bold">Tanggal Diterima</label>
                    <input type="date" class="form-control">
                    </div>
                    <div class="col">
                    <label class="fw-bold">Nama Penerima</label>
                    <input type="text" class="form-control">
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-success px-4">Donasikan</button>
                </div>
                </div>
            </div>
            </div>
        </div>
    </div>

</body>