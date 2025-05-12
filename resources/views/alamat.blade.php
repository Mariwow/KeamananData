<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Alamat Page</title>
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
    .container-alamat {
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
      font-family: sans-serif;
      width: 100%;
      height: 40px;
      border-radius: 10px;
      padding: 0 10px;
      font-size: 16px;
      border: 1.5px solid #898989;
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
      width: 600px;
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
    <main></main>
    <div class="backgroundHome">
        <div style="display: flex; gap: 20px;">
            <div class="container-poin" style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; height: 200px; border: 1px solid #ccc; padding: 10px; box-sizing: border-box;">
                <p style="font-size: 18px; margin: 0;"><strong>Poin Pembeli</strong></p>
                <p style="font-size: 18px; color: #016839; margin: 4px 0;"><strong>2000</strong></p>
                <p style="font-size: 10px; text-align: center; margin: 0;"><strong>Unduh aplikasi untuk menukarkan poin dengan merchandise menarik!</strong></p>
            </div>
            <div class="container-alamat" style=" justify-content: center; align-items: center; display: flex; flex-direction: column; gap: 6px; padding: 40px; box-sizing: border-box; margin-left: 20px; align-items: flex-start;">
            <ul class="nav nav-underline" style="margin-left: 21px; display: flex; gap: 30px; margin-top: -3px">
                <li class="nav-item">
                    <a class="nav-link" style="color: #016839;" href="{{ route('profile') }}"><strong>Profile</strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" style="color: #016839;" aria-current="page" href="{{ route('alamat') }}"><strong>Alamat</strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" style="color: #016839;" href="{{ route('pesanan') }}"><strong>Pesanan</strong></a>
                </li>
                </ul>
                <hr style="border: 2px solid; width: 100%; margin-top: 10px;">
                <form class="d-flex align-items-center position-relative" role="search">
                    <i class="bi bi-search position-absolute" style="left: 10px;  color: gray;"></i>
                    <input class="form-control me-5 custom-search-input ps-5" type="search" style="width: 100%; max-width: 900px;"placeholder="Cari Alamat" aria-label="Cari Alamat">
                    <button class="btn  px-4 py-2" type="button" style="background-color: #016839; color: white; border-radius: 10px; font-weight: bold; width: 100%" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                        <i class="bi bi-plus-lg me-2"></i>Tambah alamat baru
                    </button>
                </form>
                <div class="align-items-center mt-4 w-75">
                    <!-- Example Address Card -->
                    <div class="border rounded p-3 mb-3 d-flex justify-content-between align-items-center" style="box-shadow: 0 2px 5px rgba(0,0,0,0.1); width: 1100px ">
                        <div>
                            <p class="mb-0">Jl. Babarsari No.43, Janti, Caturtunggal, Kec. Depok,<br>
                                Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn" style="background-color:rgb(197, 0, 0); color: white; font-weight: bold; border-radius: 10px; width: 150px;">
                                <i class="bi bi-trash me-2"></i>Hapus
                            </button>
                            <button class="btn" style="background-color: #016839; color: white; font-weight: bold; border-radius: 10px; width: 150px;" data-bs-toggle="modal" data-bs-target="#editAddressModal">
                                <i class="bi bi-pencil-fill me-2"></i>Ubah
                            </button>
                        </div>
                    </div>
                </div>
                <div class="align-items-center mt-2 w-75">
                    <!-- Example Address Card -->
                    <div class="border rounded p-3 mb-3 d-flex justify-content-between align-items-center" style="box-shadow: 0 2px 5px rgba(0,0,0,0.1); width: 1100px">
                        <div>
                            <p class="mb-0">Jl. Babarsari No.43, Janti, Caturtunggal, Kec. Depok,<br>
                                Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn" style="background-color:rgb(197, 0, 0); color: white; font-weight: bold; border-radius: 10px; width: 150px;">
                                <i class="bi bi-trash me-2"></i>Hapus
                            </button>
                            <button class="btn" style="background-color: #016839; color: white; font-weight: bold; border-radius: 10px; width: 150px;" data-bs-toggle="modal" data-bs-target="#editAddressModal">
                                <i class="bi bi-pencil-fill me-2"></i>Ubah
                            </button>
                        </div>
                    </div>
                </div>
                <div class="align-items-center mt-2 w-75">
                    <!-- Example Address Card -->
                    <div class="border rounded p-3 mb-3 d-flex justify-content-between align-items-center" style="box-shadow: 0 2px 5px rgba(0,0,0,0.1); width: 1100px">
                        <div>
                            <p class="mb-0">Jl. Babarsari No.43, Janti, Caturtunggal, Kec. Depok,<br>
                                Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn" style="background-color:rgb(197, 0, 0); color: white; font-weight: bold; border-radius: 10px; width: 150px;">
                                <i class="bi bi-trash me-2"></i>Hapus
                            </button>
                            <button class="btn" style="background-color: #016839; color: white; font-weight: bold; border-radius: 10px; width: 150px;" data-bs-toggle="modal" data-bs-target="#editAddressModal">
                                <i class="bi bi-pencil-fill me-2"></i>Ubah
                            </button>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
    </div>
    <!-- Add Address Modal -->
    <div class="modal fade" id="addAddressModal" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 py-3 px-4">
                <div class="modal-header border-0 d-flex justify-content-between align-items-start">
                    <h5 class="modal-title fw-bold " id="addAddressModalLabel">Tambah Alamat</h5>
                    <i type="button" class="fa-solid fa-rectangle-xmark rounded ms-auto" data-bs-dismiss="modal" aria-label="Close" style="color: #016839; font-size: 2.5rem; cursor: pointer;"></i>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Pastikan alamat sudah benar</p>
                    <label for="addAlamat" class="form-label fw-bold">Alamat</label>
                    <textarea class="form-control h-100" id="addAlamat" rows="3">Isi alamat</textarea>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-success px-5 py-2 fw-bold rounded-3 w-75" style="background-color: #016839; color:white">Simpan</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Edit Address Modal -->
    <div class="modal fade" id="editAddressModal" tabindex="-1" aria-labelledby="editAddressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 py-3 px-4">
                <div class="modal-header border-0 d-flex justify-content-between align-items-start">
                    <h5 class="modal-title fw-bold " id="editAddressModalLabel">Ubah Alamat</h5>
                    <i type="button" class="fa-solid fa-rectangle-xmark rounded ms-auto" data-bs-dismiss="modal" aria-label="Close" style="color: #016839; font-size: 2.5rem; cursor: pointer;"></i>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Pastikan alamat sudah benar</p>
                    <label for="editAlamat" class="form-label fw-bold">Alamat</label>
                    <textarea class="form-control h-100" id="editAlamat" rows="3">Jl. Babarsari No.43, Janti, Caturtunggal, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281</textarea>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-success px-5 py-2 fw-bold rounded-3 w-75" style="background-color: #016839;">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>