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
    .container-barang1 {
      background: #FFFFFF;
      border-radius: 5px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 40px;
      margin: 60px 0px 0px 60px;
      width: 500px;
      height: 500px;
    }
    .container-bg {
      background:rgb(255, 255, 255);
      border-radius: 5px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 40px;
      margin: 30px auto;
      max-width: 1200px;
      width: 100%;
      height: auto;
    }
    .container-gratong {
      background:rgb(255, 255, 255);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 10px;
      border: 1px solid #016839;
      margin: 20px 0px 0px 30px;
      height: 100px;
      width: 470px;
    }
    .container-diskusi{
      background: rgb(255, 255, 255);
      border: 5px solid #016839;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      gap: 20px;
      width: 100%;
      height: 300px;
    }
    .container-chat{
      background: rgb(255, 255, 255);
      border: 2px solid #016839;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      gap: 40px;
      margin-top: -20px; /* Mengatur margin top agar tidak keluar */
      width: 100%; /* Memastikan lebar penuh */
      /* max-width: 470px; Batas lebar maksimum */
      height: 100px;
    }
    .container-serupa {
      background: rgb(255, 255, 255);
      border: 1px solid #016839;
      border-radius: 20px;
      padding: 20px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
      display: flex;
      flex-wrap: wrap; /* supaya item turun baris jika tidak muat */
      align-items: flex-start;
      justify-content: space-between;
      text-align: center;
      gap: 10px;
      width: 100%;
      max-width: 1000px;
      height: auto; /* opsional untuk batas lebar /* tambahkan jika ukuran sempit */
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
          <span class="fw-bold d-none d-sm-inline" id="refoName" style="cursor: pointer;">Refo</span>
        </div>
      </div>
    </div>
  </nav>
  <div class="container-bg">
    <div style="flex: 1">
      <div style="align-self: flex-start; margin-left: 10px;">
        <p class="text-muted mb-0" style="font-size: 14px;">
          <strong>Pakaian & Aksesoris</strong> / <span style="color: #016839;">Jaket Bayi MnH</span>
        </p>
      </div>
        <div style="display: flex; align-items: center;">
            <div class="container-barang1">
                <img src="{{ asset('images/jaketBayi.png') }}" alt="jaket" class="jaket" style="width: 100%; height: 100%; object-fit: cover; border-radius: 5px;"/>
            </div>
            <div style="margin-left: 60px; margin-top: 50px;">
                <h4><strong>Jaket Bayi HnM</strong></h4>
                <img src="{{ asset('images/profilePenitip.png') }}" alt="profile" class="profile" style="height: 80px; margin-top: 20px;"/>
                <p style="font-size: 40px; margin-top: 30px; color: #016839;"><strong>Rp 200.000</strong></p>
                <p>Jaket ini baru dipakai selama 1 bulan saja dan masih memiliki</p>
                <p>kualitas yang bagus disertai tidak adanya kerusakan</p>
                <hr></hr>
                <button type="button" class="btn btn-outline-success" style="width: 400px; margin-left: 30px;"><strong>Beli Sekarang</strong></button>
                <button type="button" class="btn btn-outline-success" style="margin-left: 20px"><i class="fa-regular fa-heart"></i></button>
                <div class="container-gratong" style="display: flex; align-items: center;">
                    <i class="fa-solid fa-truck-fast" style="font-size: 48px; color: #016839;"></i>
                    <div style="margin-left: 20px;">
                        <p style="font-size: 30px; color: #016839; margin: 0;"><strong>Gratis Ongkir</strong></p>
                        <p style="font-size: 14px; margin: 0;  text-decoration: underline;">Dengan minimal pembelian Rp.1.000.000</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-diskusi">
      <p style="font-size: 18px; margin-top: -25px;"><strong>Diskusi Produk</strong></p>
      <div class="container-chat" style="justify-content: flex-start;">
        <img src="{{ asset('images/profile.png') }}" alt="profile" class="rounded-circle" style="height: 44px; width: 44px;" />
        <div style="text-align: left;">
          <p style="font-size: 18px"><strong>Refo - Februari 2025</strong></p>
          <p>Jaketnya terbuat dari bahan apa kak?</p>
        </div>
        <button style="background: none; border: none; cursor: pointer; margin-left: 510px;">
          <a class="bi bi-arrow-up-right-square-fill" style="font-size: 25px; color: #016839;" ></a>
        </button>
      </div>
    </div>
    @php
      $products = [
        ['image' => 'images/rakbuku.png', 'description' => 'Rp1.200.000'],
        ['image' => 'images/lampuphilips.png', 'description' => 'Rp500.000'],
        ['image' => 'images/novel.png', 'description' => 'Rp100.000'],
        ['image' => 'images/pensil.png', 'description' => 'Rp75.000'],
        ['image' => 'images/binder.png', 'description' => 'Rp30.000'],
      ];
    @endphp
    <div class="container-serupa">
    <p style="font-size: 18px; text-align: center; width: 100%; margin-bottom: 20px;"><strong>Produk Serupa</strong></p>
      @foreach ($products as $product)
        <div class="card" style="width: 18%; min-width: 150px;">
          <img src="{{ asset($product['image']) }}" class="card-img-top" alt="...">
          <div class="card-body">
            <p class="card-text">{{ $product['description'] }}</p>
          </div>
        </div>
      @endforeach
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
