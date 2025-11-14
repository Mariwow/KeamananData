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
      font-family: poppins, sans-serif;
      overflow-x: hidden;
    }
    .background {
      min-height: 100vh;
      background:  #113C23;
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
      height: 400px;
      width: 300px;
    }
    .fox-img {
      height: 500px;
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
        <div class="container2">
          <img src="{{ asset('images/logo.png') }}" alt="logo" class="logo"/>
          <p style="font-weight: bold; font-family: 'Lato'; font-size: 25px; margin-top: 5px; color: #016839;">Lupa Password</p>
          <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <p style="font-weight: bold;">Masukkan Email Anda</p>
            <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan Email" required>
            <p style="margin: 0px; font-size: 12px;">Kami akan mengirimkan password baru ke email anda</p>
            <div style="display: grid; gap: 10px; margin-top: 20px;">
              <button type="submit" style="width: 300px; height: 30px; background-color: #016839; color: white; font-size: 16px; font-weight: bold; border: none; border-radius: 10px; cursor: pointer;">
                Kirim
              </button>
              
            </div>
          </form>
          <a href="/login"
            style="display: inline-block; width: 300px; height: 30px; background-color: white;
                    color: #016839; font-size: 16px; font-weight: bold; border-radius: 10px;
                    text-align: center; line-height: 30px; text-decoration: none; border: 1px solid #016839;">
              Batal
          </a>
        </div>
        <img src="{{ asset('images/fox-password.png') }}" alt="Fox" class="fox-img" />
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