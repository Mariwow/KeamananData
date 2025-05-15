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
      background:rgb(255, 255, 255); /* perbaikan warna */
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
      background: #FFFFFF;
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
      background: #FFFFFF;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 10px;
      border: 1px solid #ccc;
      margin: 30px 0px 10px 20px;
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
    main{
        margin-top: 40px;
    }
  </style>
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
@include('navbar')
<div class="backgroundHome" style="margin-top: 40px;">
<div style="display: flex; gap: 20px;">
    <div class="container-poin" style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; height: 200px; border: 1px solid #ccc; padding: 10px; box-sizing: border-box;">
      <p style="font-size: 18px; margin: 0;"><strong>Poin Pembeli</strong></p>
      <p style="font-size: 18px; color: #016839; margin: 4px 0;"><strong>{{ session('poin_pembeli', '0') }}</strong></p>
      <p style="font-size: 10px; text-align: center; margin: 0;"><strong>Unduh aplikasi untuk menukarkan poin dengan merchandise menarik!</strong></p>
    </div>
    <div class="container-profile" style=" justify-content: center; align-items: center; display: flex; flex-direction: column; gap: 6px; padding: 10px; box-sizing: border-box; margin-left: 20px; align-items: flex-start;">
      <ul class="nav nav-underline" style="margin-left: 50px; display: flex; gap: 30px;">
        <li class="nav-item">
          <a class="nav-link active" style="color: #016839;" aria-current="page" href="#"><strong>Profile</strong></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" style="color: #016839;" href="{{ route('alamat') }}"><strong>Alamat</strong></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" style="color: #016839;" href="{{ route('pesanan') }}"><strong>Pesanan</strong></a>
        </li>
      </ul>
      <hr style="border: 2px solid; width: 100%; margin-top: 10px;">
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
            <p style="flex-grow: 1; text-align: center;">{{ session('nama_pembeli', 'Refo') }}</p>
            <button class="btn w-25" style="background-color: #016839; color: white; font-weight: bold; border-radius: 10px;" data-bs-toggle="modal" data-bs-target="#ubahNama">
              <i class="bi bi-pencil-fill me-2"></i>Ubah
            </button>
            <div class="modal fade" id="ubahNama" tabindex="-1" aria-labelledby="ubahNama" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 p-2">
                  <div class="modal-header border-0">
                      <h5 class="modal-title fw-bold" id="ubahNama">Ubah Nama</h5>
                      <button type="button" class="btn-close bg-success p-2 rounded" data-bs-dismiss="modal" aria-label="Close" style="color: white;"></button>
                  </div>
                  <div class="modal-body">
                    <p class="mb-20 text-start">Nama hanya bisa diubah 1x, pastikan nama sudah benar</p>
                    <label for="ubahNama" class="form-label fw-bold text-start d-block mb-2">Nama</label>
                    <input type="text" class="form-control" id="ubahNama" placeholder="Ketik nama disini" style="height: 60px; font-size: 18px; margin-top: 10px;">
                  </div>
                  <div class="modal-footer border-0 justify-content-center">
                      <button type="button" class="btn btn-success px-5 py-2 fw-bold rounded-3 w-75" style="background-color: #016839;">Simpan</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center; width: 500px; padding: 0 20px;">
            <p><strong>Email</strong></p>
            <p style="flex-grow: 1; text-align: center;">{{ session('email_pembeli', 'Refo') }}</p>
            <button class="btn w-25" style="background-color: #016839; color: white; font-weight: bold; border-radius: 10px;" data-bs-toggle="modal" data-bs-target="#ubahEmail">
              <i class="bi bi-pencil-fill me-2"></i>Ubah
            </button>
            <div class="modal fade" id="ubahEmail" tabindex="-1" aria-labelledby="ubahEmail" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 p-2">
                  <div class="modal-header border-0">
                      <h5 class="modal-title fw-bold" id="ubahEmail">Ubah Email</h5>
                      <button type="button" class="btn-close bg-success p-2 rounded" data-bs-dismiss="modal" aria-label="Close" style="color: white;"></button>
                  </div>
                  <div class="modal-body">
                    <p class="mb-20 text-start">Email hanya bisa diubah 1x, pastikan email sudah benar</p>
                    <label for="ubahEmail" class="form-label fw-bold text-start d-block mb-2">Email</label>
                    <input type="text" class="form-control" id="ubahEmail" placeholder="Ketik email disini" style="height: 60px; font-size: 18px; margin-top: 10px;">
                  </div>
                  <div class="modal-footer border-0 justify-content-center">
                      <button type="button" class="btn btn-success px-5 py-2 fw-bold rounded-3 w-75" style="background-color: #016839;">Simpan</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center; width: 500px; padding: 0 20px;">
            <p><strong>Nomor HP</strong></p>
            <p style="flex-grow: 1; text-align: center;">{{ session('telp_pembeli', 'Refo') }}</p>
            <button class="btn w-25" style="background-color: #016839; color: white; font-weight: bold; border-radius: 10px;" data-bs-toggle="modal" data-bs-target="#ubahNoHp">
              <i class="bi bi-pencil-fill me-2"></i>Ubah
            </button>
            <div class="modal fade" id="ubahNoHp" tabindex="-1" aria-labelledby="ubahNoHp" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 p-2">
                  <div class="modal-header border-0">
                      <h5 class="modal-title fw-bold" id="ubahNoHp">Ubah Nomor HandPhone</h5>
                      <button type="button" class="btn-close bg-success p-2 rounded" data-bs-dismiss="modal" aria-label="Close" style="color: white;"></button>
                  </div>
                  <div class="modal-body">
                    <p class="mb-20 text-start">Nomor HP hanya bisa diubah 1x, pastikan nomor sudah benar</p>
                    <label for="ubahNoHp" class="form-label fw-bold text-start d-block mb-2">Nomor HP</label>
                    <input type="text" class="form-control" id="ubahNoHp" placeholder="Ketik Nomor HP disini" style="height: 60px; font-size: 18px; margin-top: 10px;">
                  </div>
                  <div class="modal-footer border-0 justify-content-center">
                      <button type="button" class="btn btn-success px-5 py-2 fw-bold rounded-3 w-75" style="background-color: #016839;">Simpan</button>
                  </div>
                </div>
              </div>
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

</div>
</body>
</html>