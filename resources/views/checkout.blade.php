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
    .container-checkout {
      background:rgb(255, 255, 255);
      border-radius: 5px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 40px;
      margin: 10px 60px 0px 60px;
      width: auto;
      height: auto;
    }
    .container-barangCO {
      background:rgb(255, 255, 255);
      border-radius: 5px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 40px;
      max-width: 1200px;
      width: 150px;
      height: 150px;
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
  <div style="margin-left: 100px; margin-top: 40px;">
    <p style="font-size: 20px; color: #016839">
        <strong>Pesanan Anda</strong>
    </p>
  </div>
  <div class="container text-center">
    <div class="row align-items-start">
        <div class="col">
        One of three columns
        </div>
        <div class="col">
        One of three columns
        </div>
        <div class="col">
        One of three columns
        </div>
        <div class="col">
        One of three columns
        </div>
    </div>
  </div>
  <div class="container-checkout">
    <div class="container-barangCO">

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