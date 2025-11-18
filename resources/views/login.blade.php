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
      height: 400px;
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
          <form method="POST" action="/login/login">
            @csrf
              <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan Email Anda" required>
              <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password Anda" required>

            <div style="align-self: flex-start; margin-top: -5px; margin-bottom: 10px;">
              <a href="/lupaPassword" style="font-weight: bold; font-family: 'Lato'; font-size: 14px; color: #016839; text-decoration: underline;">Lupa Password?</a>
            </div>
            {{-- Tombol Kirim OTP --}}
            <button type="button" id="sendOtpBtn" 
              style="width: 300px; height: 30px; background-color: #707070ff; color: white; font-size: 14px; font-weight: bold; border: none; border-radius: 10px; cursor: pointer; margin-top: 10px; margin-bottom: 10px;">
              Kirim OTP
            </button>

            {{-- Input OTP muncul setelah tombol diklik --}}
              <input type="text" class="form-control" name="otp_code" placeholder="Masukkan Kode OTP">


              <div style="display: grid; gap: 10px;">
                <button type="submit" style="width: 300px; height: 30px; background-color: #016839; color: white; font-size: 16px; font-weight: bold; border: none; border-radius: 10px; cursor: pointer;">
                Login
                </button>
            </div>

            <a href="/register" style="font-weight: bold; font-family: 'Lato'; font-size: 14px; color: black;">
              Tidak Memiliki Akun? 
              <span style="color: #016839; text-decoration: underline;">Daftar</span>
            </a>
          </form>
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
  {{-- Script AJAX --}}
  <script>
    document.getElementById('sendOtpBtn').addEventListener('click', function() {
      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;

      if (!email || !password) {
        alert('Isi email dan password terlebih dahulu!');
        return;
      }

      fetch('/send-otp', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        },
        body: JSON.stringify({
          email: email,
          password: password 
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('OTP telah dikirim ke email Anda!');
        } else {
          alert(data.message || 'Gagal mengirim OTP.');
        }
      })
      .catch(error => console.error('Error:', error));
    });
    </script>
</body>
</html>