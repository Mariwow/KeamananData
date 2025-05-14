<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Request Donasi Page</title>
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
      margin: 100px 60px 0px 60px;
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
    .container-kolomOrganisasi {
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
    .logo {
      width: 75px;
      height: 35px;
    }
    .form-controlNav {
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
    .input-text{
      padding: 0px;
      width: 100%;
      align-items: center;
      display:flex;
    }
    nav{
      width: 100%;
      background-color: rgb(255, 255, 255);
      box-shadow: 0px 0px 3px black;
      display: grid;
      grid-template-columns: 1fr 3fr 1fr;
      height : 60px;
      position: fixed;
      z-index: 1000;
    }
    .navbar-profil {
      cursor: pointer;
      display: flex;
      align-items: center;
    }
    #refoModal {
      display: none;
      position: absolute;
      top: 100%;
      background-color: white;
      border-radius: 5px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      z-index: 1000;
      margin-top: 10px;
      right: 0;
      padding: 15px;
      width: 200px;
      height: auto;
      box-sizing: border-box;
    }

    .refo-modal-content {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
    }

    .refo-left {
      width: 170px;
      align-items: center;
      display: flex;
      flex-direction: column;
    }

    .refo-right {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 10px;
      color: #016839; 
      cursor: pointer;
    }
    .log-out{
      background-color:rgb(219, 3, 3);
      color: white;
      border: none;
      padding: 10px 10px;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
      font-size: 10px;
    }
  </style>
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav>
        <div style="align-items: center; justify-content: center; display: flex; max-width: 300px;">
        <a href="{{ route('home') }}">
            <img src="{{ asset('images/logo.png') }}" alt="logo" class="logo" style="height: 40px;" />
        </a>
        </div>
        <div style="align-items: center; justify-content: space-between; display: flex; max-width: 800px;">
        <form class="input-text" role="search">
            <i class="bi bi-search position-absolute" style="margin-left: 15px; color:#898989;"></i>
            <input class="form-controlNav"  placeholder="Apa yang kau mau..." aria-label="Search">
        </form>
        </div>
        <div style="align-items: center; justify-content: center; display: flex; max-width: 300px; margin-left: 10px;">
        <i class="bi bi-cart-fill me-4" style="font-size: 1.75rem; color: #003c1f;"></i>
        <div class="navbar-profil"id="refoContainer" style="position: relative;">
            <img src="{{ asset('images/profile.png') }}" alt="profile" class="rounded-circle" style="height: 44px; width: 44px;" />
            <span class="fw-bold d-none d-sm-inline" id="refoName" style="cursor: pointer;">Organisasi</span>  
            <!-- modal -->
            <div id="refoModal">
            <div class="refo-modal-content">
                <div class="refo-right">
                <p onclick="window.location.href='{{ route('requestDonasi') }}';"><strong>Request Donasi</strong></p>
                <button class="log-out" onclick="toggleRefoModal()">Log out <i class="bi bi-box-arrow-right" style="color: white; font-weight: bold;"></i></button>
                </div>
            </div>
            </div>
        </div>
        </div>
    </nav>
    <div class="backgroundHome">
    <div class="container-kelola1" style="flex-direction: column; align-items: stretch;">
        <div>
            <ul class="nav nav-underline custom-tabs" style="margin-top: -30px; margin-left: -20px;">
                <li class="nav-item" style="margin-right: 20px;">
                    <a class="nav-link" id="tab-requestDonasi" onclick="window.location.href='/requestDonasi';"><strong>Request</strong></a>
                </li>
            </ul>
        </div>
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <form class="search-container" action="{{ route('requestDonasi') }}" method="GET" style="display: flex; align-items: center; gap: 5px;">
                    <input type="text" placeholder="Cari Request Donasi" name="search" />
                    <button type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
                <button type="button" class="btn btn-outline-dark border" onclick="sortList()" style="width: 50px; margin-top: -20px">
                    <i class="bi bi-sort-alpha-up" style="font-size: 20px"></i>
                </button>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; margin-left: auto; margin-top: -20px">
                <button type="button" class="btn btn-success" style="width: 200px; height: 40px;" data-bs-toggle="modal" data-bs-target="#modalTambahRequest">
                    <strong><i class="bi bi-plus-square-fill" style="font-size: 20px"></i> Tambah Request</strong>
                </button>
                <div class="modal fade" id="modalTambahRequest" tabindex="-1" aria-labelledby="modalTambahRequestLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content rounded-4 p-4">
                            <div class="modal-body">
                                <div style="position: relative; padding: 20px;">
                                    <i type="button" class="fa-solid fa-rectangle-xmark" data-bs-dismiss="modal" aria-label="Close" style="position: absolute; top: 10px; right: 10px; color: #016839; font-size: 2.5rem; cursor: pointer;"></i>
                                    <p style="font-size: 20px;"><strong>Request Barang</strong></p>
                                    <p>Tulis Barang yang Kamu Butuhkan</p>
                                    <form id="requestForm" action="{{ route('request.store') }}" method="POST">
                                      @csrf
                                      <textarea name="barang_request" placeholder="Contoh: Lampu Belajar" style="width: 100%; height: 150px; font-size: 16px; padding: 10px;"></textarea>
                                      <div class="d-flex justify-content-center mt-3">
                                          <button type="submit" class="btn btn-success fw-bold px-4" style="background-color: #016839; width: 150px;">
                                              Request
                                          </button>
                                      </div>
                                  </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container text-center" style="margin-top: -20px;">
            <div class="row align-items-start" style=" margin-right: 30px;">
                <div class="col" style="margin-left:-60px;">
                    <strong>Request Barang</strong>
                </div>
                <div class="col" style="margin-left: 300px; margin-right: 300px">
                    <strong>Tanggal Request</strong>
                </div>
                <div class="col" style="margin-right:-140px;">
                    <strong>Status Request</strong>
                </div>
                <div class="col" style="margin-right:-140px;">
                    <strong>Action</strong>
                </div>
            </div>
        </div>
        <div class="container-kolomOrganisasi py-2">
            <div class="container" style="font-size: 14px;">
                @foreach ($requestList as $index => $org)
                <div class="row align-items-start mb-3 border-bottom pb-2" style="margin-left: 20px">
                    <div class="col d-flex align-items-start">
                        <span class="mt-2">{{ $org->barang_request }}</span>  <!-- Menampilkan Request Barang -->
                    </div>
                    <div class="col d-flex align-items-start">
                        <span class="mt-2">{{ \Carbon\Carbon::parse($org->tgl_request)->format('Y-m-d') }}</span>  <!-- Menampilkan Tanggal -->
                    </div>
                    <div class="col d-flex align-items-start">
                        <span class="mt-2">{{ ucfirst($org->status_request) }}</span>  <!-- Menampilkan Status Request dengan Huruf Kapital -->
                    </div>
                    <div class="col-auto d-flex align-items-start justify-content-end ms-auto" style="gap: 10px;">
                        <form action="{{ route('request.delete', $org->id_request) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus request ini?')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-danger btn-sm">
                              <i class="bi bi-trash3-fill"></i>
                          </button>
                        </form>
                        <button class="border-0 bg-transparent p-0" data-bs-toggle="modal" data-bs-target="#editRequest{{ $index }}">
                            <i class="bi bi-pencil-square" style="font-size: 1.5rem; color: #016839"></i>
                        </button>
                    </div>
                </div>
                <div class="modal fade" id="editRequest{{ $index }}" tabindex="-1" aria-labelledby="editRequest{{ $index }}Label" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-4 p-4">
                            <div class="modal-body">
                                <div style="position: relative; padding: 20px;">
                                    <i type="button" class="fa-solid fa-rectangle-xmark" data-bs-dismiss="modal" aria-label="Close" style="position: absolute; top: 10px; right: 10px; color: #016839; font-size: 2.5rem; cursor: pointer;"></i>
                                    <p style="font-size: 20px;"><strong>Update Request Barang</strong></p>
                                    <p>Tulis Barang yang Kamu Butuhkan</p>
                                    <form method="POST" action="{{ route('request_donasi.update', $org->id_request) }}">
                                      @csrf
                                      @method('PUT')
                                      <textarea name="barang_request" style="width: 100%; height: 150px; font-size: 16px; padding: 10px;">{{ $org->barang_request }}</textarea>
                                      <div class="d-flex justify-content-center mt-3 gap-2">
                                          <button type="submit" class="btn btn-success fw-bold px-4" style="background-color: #016839; width: 150px;">
                                              Update
                                          </button>
                                      </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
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
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  <script>
    function handleSearch(event) {
        event.preventDefault();
        const query = event.target.search.value;
        alert('Cari: ' + query); // Ganti ini sesuai kebutuhan
    }
    </script>
    <script>
        function toggleSelectAll() {
            const selectAllCheckbox = document.getElementById('selectAllCheckbox');
            const checkboxes = document.querySelectorAll('.form-check-input:not(#selectAllCheckbox)');
            
            checkboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
            });
        }
    </script>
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
        // Mendapatkan path URL saat ini
        const path = window.location.pathname;

        // Logika tab aktif berdasarkan path
        if (path.includes("requestDonasi")) {
            document.getElementById("tab-requestDonasi").classList.add("active");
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
</div>
