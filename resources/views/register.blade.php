<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register Page</title>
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
    .containerReg {
    background: rgb(237, 226, 194);
    border-radius: 20px;
    padding: 60px; /* increased padding */
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 40px;
    max-width: 1000px;
    }

.containerRegister {
  background: rgba(255, 255, 255, 0.7);
  border-radius: 20px;
  padding: 40px;
  box-shadow: 0 10px 20px rgba(0,0,0,0.1);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: flex-start;
  gap: 10px;
  width: 500px;
  height: auto; /* increased width */
}

    .fox-img {
      height: 300px;
      width: auto;
    }
    .logo {
      width: 100px;
      align-self: center;
    }
    .form-controlRegister {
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
      <div class="containerReg">
        <div class="containerRegister">
            <p style="font-weight: bold; font-family: 'Lato'; font-size: 20px; margin-top: 5px; color: #016839;">DAFTAR SEKARANG</p>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px 20px; width: 100%;">
                <!-- Baris 1: Nama & Email -->
                <input type="text" class="form-controlRegister" placeholder="Masukkan Nama/Organisasi">
                <input type="email" class="form-controlRegister" placeholder="Masukkan Email">
                <!-- Baris 2: Nomor Telepon & Password -->
                <input type="tel" class="form-controlRegister" id="no_telp" placeholder="Masukkan Nomor Telepon">
                <input type="password" class="form-controlRegister" id="password" placeholder="Masukkan Password">
                <!-- Baris 3: Alamat & Konfirmasi Password -->
                <textarea class="form-controlRegister" placeholder="Masukkan Alamat" style="height: 160px;"></textarea>
                <input type="password" class="form-controlRegister" id="konfirmasiPassword" placeholder="Masukkan Ulang Password">
                <!-- Baris 4: Kosong kiri & tombol + link kanan -->
                <div></div>
                <div style="display: flex; flex-direction: column; gap: 10px; margin-top: -105px;">
                    <button type="button" style="width: 100%; height: 40px; background-color: #016839; color: white; font-size: 16px; font-weight: bold; border: none; border-radius: 10px; cursor: pointer;">
                    Register
                    </button>
                    <button onclick="window.location.href='/login';" style="background: none; border: none; padding: 0; font-weight: bold; font-family: 'Lato'; font-size: 14px; color: black; cursor: pointer;">
                    Punya Akun?
                    <span style="color: #016839; text-decoration: underline;">Masuk</span>
                    </button>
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
  </div>
</body>
</html>
