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
        <div class="d-flex align-items-center gap-2" id="penitipContainer" style="position: relative;">
          <img src="{{ asset('images/profile.png') }}" alt="profile" class="rounded-circle" style="height: 44px; width: 44px;" />
          <span class="fw-bold d-none d-sm-inline" id="penitipName" style="cursor: pointer;">Penitip</span>
          <div id="penitipModal" class="position-absolute top-100 start-0 p-3" style="z-index: 1050; display: none; width: 300px; margin-top: 10px; margin-left: -70px;">
            <div style="background: white; border: 1px solid #ccc; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 16px; display: flex; justify-content: space-between; align-items: flex-start; width: 300px; font-family: sans-serif;">
                <div>
                    <p style="margin: 0; font-weight: bold;">Poin Reward 🪙</p>
                    <p style="margin: 0; color: #016839; font-weight: bold;">2000</p>
                    <p style="margin: 16px 0 0 0; font-weight: bold;">Saldo 💸</p>
                    <p style="margin: 0; color: #016839; font-weight: bold;">Rp 200.000</p>
                </div>
                <div style="border-left: 1px solid #ccc; padding-left: 12px;">
                    <p style="margin: 0 0 8px 0; color: #333; cursor: pointer;" onclick="window.location.href='/profilePenitip';">Profil</p>
                    <p style="margin: 0 0 8px 0; color: #333; cursor: pointer;" onclick="window.location.href='/penjualan';">Penjualan</p>
                    <button class="btn btn-danger" style="margin-top: 12px; font-weight: bold; cursor: pointer;" onclick="togglePenitipModal()">
                        Keluar <i class="bi bi-box-arrow-right"></i>
                    </button>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </nav>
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
      <div style="flex: 1; display: flex; flex-direction: row; gap: 20px; margin-top: -20px;">
          <div class="container-2" style="border: 1px solid #ccc; position: relative;">
            <img src="{{ asset('images/fotoprofil.png') }}" alt="" class="d-block" style="width: 100%; margin-top: -120px;" />
            <button type="button" class="btn btn-outline-light" style="border: 2px solid #ccc; position: absolute; bottom: 70px; left: 50%; transform: translateX(-50%); color: #000000; width: 200px; padding: 10px 0;">
              <strong>Pilih Foto</strong>
            </button>
            <div style="position: absolute; bottom: 10px; left: 50%; transform: translateX(-50%); text-align: center; width: 200px;">
              <small style="color: #555; font-size: 10px; display: block; line-height: 1.2;">
                Besar file: maksimum 10 MB.<br>Ekstensi file yang diperbolehkan: JPG, JPEG, PNG
              </small>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 20px; margin-top: 20px; text-align: center; margin-left: 150px;">
            <div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center; width: 500px; padding: 0 20px;">
              <p><strong>Nama</strong></p>
              <p style="flex-grow: 1; text-align: center;">Penitip</p>
            </div>
            <div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center; width: 500px; padding: 0 20px;">
              <p><strong>Email</strong></p>
              <p style="flex-grow: 1; text-align: center;">penitip@gmail.com</p>
            </div>
            <div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center; width: 500px; padding: 0 20px;">
              <p><strong>Nomor Telepon</strong></p>
              <p style="flex-grow: 1; text-align: center;">08541236987</p>
            </div>
            <button class="btn btn-outline-light"style="border: 2px solid #ccc; margin-top: 20px; color: #000000; width: 500px; padding: 10px 0;" data-bs-toggle="modal" data-bs-target="#ubahPassword">
              <strong>Atur Ulang Password</strong>
            </button>
            <div class="modal fade" id="ubahPassword" tabindex="-1" aria-labelledby="ubahPassword" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 p-2">
                  <div class="modal-header border-0">
                      <h5 class="modal-title fw-bold" id="ubahNoHp">Ubah Password</h5>
                      <button type="button" class="btn-close bg-success p-2 rounded" data-bs-dismiss="modal" aria-label="Close" style="color: white;"></button>
                  </div>
                  <div class="modal-body">
                    <label for="passLama" class="form-label fw-bold text-start d-block mb-2">Masukkan Password Lama</label>
                    <div style="position: relative;">
                      <input type="password" class="form-control" id="passLama" style="height: 40px; font-size: 18px; margin-top: 10px; padding-right: 30px;">
                      <i class="fa-solid fa-eye-slash"  style="position: absolute; right: 10px; top: 12px; cursor: pointer;"></i>
                    </div>
                    <label for="passBaru" class="form-label fw-bold text-start d-block mb-2">Masukkan Password Baru</label>
                    <div style="position: relative;">
                      <input type="password" class="form-control" id="passBaru" style="height: 40px; font-size: 18px; margin-top: 10px; padding-right: 30px;">
                      <i class="fa-solid fa-eye-slash"  style="position: absolute; right: 10px; top: 12px; cursor: pointer;"></i>
                    </div>
                    <label for="passBaruKonfir" class="form-label fw-bold text-start d-block mb-2">Masukkan Ulang Password Baru</label>
                    <div style="position: relative;">
                      <input type="password" class="form-control" id="passBaruKonfir" style="height: 40px; font-size: 18px; margin-top: 10px; padding-right: 30px;">
                      <i class="fa-solid fa-eye-slash"  style="position: absolute; right: 10px; top: 12px; cursor: pointer;"></i>
                    </div>
                  </div>
                  <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-success px-5 py-2 fw-bold rounded-3 w-75" style="background-color: #016839;">Simpan</button>
                  </div>
                </div>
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
