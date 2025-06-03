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
      cursor: pointer;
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
  @include('navbar')
<div class="backgroundHome" style="margin-top: 50px;">
  <div style="display: flex; gap: 20px;">
    <div style="display: flex; flex-direction: column; gap: 16px;">
        <div class="container-poinPenitip">
            <p style="font-size: 18px; margin: 0;"><strong>Poin Reward🪙</strong></p>
            <p style="font-size: 18px; color: #016839; margin: 4px 0;"><strong>
            {{ $penitip->poin_penitip }}
          </strong></p>
            <p style="font-size: 10px; text-align: center; margin: 0;"><strong>Unduh aplikasi untuk menukarkan poin dengan merchandise menarik!</strong></p>
        </div>
        <div class="container-saldo">
            <p style="font-size: 18px; margin: 0;"><strong>Saldo 💸</strong></p>
            <p style="font-size: 18px; color: #016839; margin: 4px 0;"><strong>Rp  {{ $penitip->saldo }}</strong></p>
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
              <p style="flex-grow: 1; text-align: center;">{{ $penitip->nama_penitip }}</p>
            </div>
            <div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center; width: 500px; padding: 0 20px;">
              <p><strong>Email</strong></p>
              <p style="flex-grow: 1; text-align: center;">{{ $penitip->email_penitip }}</p>
            </div>
            <div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center; width: 500px; padding: 0 20px;">
              <p><strong>Nomor Telepon</strong></p>
              <p style="flex-grow: 1; text-align: center;">{{ $penitip->telp_penitip }}</p>
            </div>
            <div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center; width: 500px; padding: 0 20px;">
              <p><strong>Rating</strong></p>
              <div class="stars" style="flex-grow: 1; text-align: center;">
                      @php
                        $rating = $penitip->rating_penitip;
                        $fullStars = floor($rating);
                        $halfStar = ($rating - $fullStars) >= 0.25 && ($rating - $fullStars) < 0.75;
                        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                      @endphp

                      {{-- Full stars --}}
                      @for ($i = 0; $i < $fullStars; $i++)
                        <i class="fas fa-star" style="color: #FFA500;"></i>
                      @endfor

                      {{-- Half star --}}
                      @if ($halfStar)
                        <i class="fas fa-star-half-alt" style="color: #FFA500;"></i>
                      @endif

                      {{-- Empty stars --}}
                      @for ($i = 0; $i < $emptyStars; $i++)
                        <i class="far fa-star" style="color: #FFA500;"></i>
                      @endfor

                      <div class="reviews">({{ number_format($rating, 1) }} Stars)</div>
                    </div>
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