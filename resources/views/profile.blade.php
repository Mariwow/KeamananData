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
      margin: 30px 0px 0px 20px;
      height: 500px;
      width: 1200px;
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
  </style>
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="backgroundHome">
    <nav class="navbar navbar-light" style="background-color: #ffffff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <div class="container-fluid d-flex align-items-center justify-content-between px-3 px-md-5 py-2">
            <!-- Left: Logo -->
            <div class="d-flex align-items-center" style="margin-left: 100px;">
            <img src="{{ asset('images/logo.png') }}" alt="logo" class="logo" style="height: 40px;" />
            </div>
            <form class="d-flex align-items-center" role="search">
            <input class="form-control me-2 custom-search-input" type="search" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline-success custom-search-button" type="submit">Search</button>
            </form>
                <!-- Right: Cart + Profile + Refo -->
            <div class="d-flex align-items-center" style="margin-right: 100px;">
            <i class="bi bi-cart-fill me-4" style="font-size: 1.75rem; color: #003c1f;"></i>
            <!-- Refo Section -->
            <div class="d-flex align-items-center gap-2" id="refoContainer" style="position: relative;">
            <img src="{{ asset('images/profile.png') }}" alt="profile" class="rounded-circle" style="height: 44px; width: 44px;" />
            <span class="fw-bold d-none d-sm-inline" id="refoName" style="cursor: pointer;">Refo</span>
            </div>
            </div>
        </div>
    </nav>
    <div style="display: flex; gap: 20px;">
  <div class="container-poin" style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; height: 200px; border: 1px solid #ccc; padding: 10px; box-sizing: border-box;">
    <p style="font-size: 18px; margin: 0;"><strong>Poin Pembeli</strong></p>
    <p style="font-size: 18px; color: #016839; margin: 4px 0;"><strong>2000</strong></p>
    <p style="font-size: 10px; text-align: center; margin: 0;"><strong>Unduh aplikasi untuk menukarkan poin dengan merchandise menarik!</strong></p>
  </div>
  <div class="container-profile" style="display: flex; flex-direction: column;gap: 6px; padding: 10px; box-sizing: border-box; margin-left: 20px;">
  <ul class="nav nav-underline">
    <li class="nav-item">
        <a class="nav-link active" style="color: #016839;" aria-current="page" href="{{ route('profile') }}"><strong>Profile</strong></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" style="color: #016839;" href="{{ route('alamat') }}"><strong>Alamat</strong></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" style="color: #016839;" href="{{ route('pesanan') }}"><strong>Pesanan</strong></a>
    </li>
  </ul>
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
</div>
