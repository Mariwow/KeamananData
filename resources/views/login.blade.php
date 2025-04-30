<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Page</title>
  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: sans-serif;
      overflow-x: hidden;
    }
    .background {
      min-height: 100vh;
      background: linear-gradient(to top right, rgb(252, 255, 254) 50%, #113C23 50%);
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
      background: rgb(237, 226, 194);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 40px;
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
  </style>
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <div class="background">
    <div class="content-wrapper">
      <div class="container">
        <img src="{{ asset('images/maskot-shadow 1.png') }}" alt="Fox" class="fox-img" />
        <div class="container2">
          <img src="{{ asset('images/logo.png') }}" alt="logo" class="logo"/>
          <p style="font-weight: bold; font-family: 'Lato'; font-size: 20px; margin-top: 5px; color: #016839;">LOGIN</p>
          <input type="email" class="form-control" id="email" placeholder="Masukkan  Email Anda">
          <input type="password" class="form-control" id="password" placeholder="Masukkan Password Anda">
          <div style="align-self: flex-start; margin-top: -5px; margin-bottom: 10px;">
            <button onclick="window.location.href='#';"
              style="background: none; border: none; padding: 0; font-weight: bold; font-family: 'Lato'; font-size: 14px; color: #016839; text-decoration: underline; cursor: pointer;">
              Lupa Password?
            </button>
          </div>
          <div style="display: grid; gap: 10px;">
            <button type="button" style="width: 300px; height: 30px; background-color: #016839; color: white; font-size: 16px; font-weight: bold; border: none; border-radius: 10px; cursor: pointer;">
              Login
            </button>
          </div>
          <button onclick="window.location.href='/register';" style="background: none; border: none; padding: 0; font-weight: bold; font-family: 'Lato'; font-size: 14px; color: black; cursor: pointer;">
            Tidak Memiliki Akun? 
            <span style="color: #016839; text-decoration: underline; cursor: pointer;" onclick="window.location.href='#';">Daftar</span>
          </button>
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
  </div>
</body>
</html>
