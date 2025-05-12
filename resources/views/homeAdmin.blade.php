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
    /* Make the carousel container have space around it */
    #carouselExampleIndicators {
      margin: 20px 50px 0 50px; /* top, right, bottom, left */
      border-radius: 20px;
      overflow: hidden;
    }

    /* Make sure the images respect the rounded corners */
    .carousel-item img {
      height: 300px; /* Keep consistent height */
      width: 100%;
      object-fit: cover;
      border-radius: 20px;
    }

    /* Optional: apply inner padding to the slide content */
    .carousel-item {
      padding: 10px;
    }
    .containerKategori {
      background: #FFFFFF;
      border-radius: 20px;
      border: 1px;
      padding: 20px;
      box-shadow: 0 15px 20px rgba(0, 0, 0, 0.1);
      margin: 20px 60px 0 60px;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }
    .containerRekomendasi {
      background: #FFFFFF;
      border-radius: 20px;
      border: 2px solid;
      padding: 20px;
      box-shadow: 0 15px 20px rgba(0, 0, 0, 0.1);
      margin: -60px 60px 0 60px;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }
    .kategori-card {
      width: 150px;
      height: 150px;
      border-radius: 12px;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transition: transform 0.2s;
      background-color: #ffffff;
    }

    .kategori-card:hover {
      transform: translateY(-5px);
    }

    .kategori-img {
      height: 90px;
      object-fit: contain;
      margin-top: 5px;
      padding: 0;
    }

    .kategori-card .card-title {
      margin-top: 2px;
      font-size: 14px;
    }

    .custom-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 20px;
    }
    .custom-grid .card {
      width: 100%;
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
        <div class="d-flex align-items-center gap-2" id="adminContainer" style="position: relative;">
          <img src="{{ asset('images/profile.png') }}" alt="profile" class="rounded-circle" style="height: 44px; width: 44px;" />
          <span class="fw-bold d-none d-sm-inline" id="adminName" style="cursor: pointer;">Admin</span>
          <div id="adminModal" class="position-absolute top-100 start-0 p-3" style="z-index: 1050; display: none; width: 300px; margin-top: 10px; margin-left: -70px;">
            <div class="bg-white border rounded shadow p-3">
              <p style="color: #016839; cursor: pointer;" onclick="window.location.href='#';"><strong>Pengaturan</strong></p>
              <hr style="border: 1px solid #ccc; width: 100%; margin: 20px auto;">
              <p style="color: #016839; cursor: pointer;" onclick="window.location.href='/kelolaOrganisasi';"><strong>Kelola Organisasi</strong></p>
              <hr style="border: 1px solid #ccc; width: 100%; margin: 20px auto;">
              <p style="color: #016839; cursor: pointer;" onclick="window.location.href='/kelolaMerchandise';"><strong>Kelola Merchandise</strong></p>
              <hr style="border: 1px solid #ccc; width: 100%; margin: 20px auto;">
              <p style="color: #016839; cursor: pointer;" onclick="window.location.href='/kelolaPegawai';"><strong>Kelola Pegawai</strong></p>
              <hr style="border: 1px solid #ccc; width: 100%; margin: 20px auto;">
              <p style="color: #016839; cursor: pointer;" onclick="window.location.href='/kelolaJabatan';"><strong>Kelola Jabatan</strong></p>
              <div class="d-flex justify-content-end">
                <button class="btn btn-sm btn-danger" onclick="toggleAdminModal()">Close <i class="bi bi-box-arrow-right"></i></button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </nav>
  <div id="carouselExampleIndicators" class="carousel slide">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
      <img src="{{ asset('images/gambar1.jpg') }}" alt="" class="d-block w-100"/>
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/gambar2.jpg') }}" class="d-block w-100" alt="...">
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/gambar3.jpg') }}" class="d-block w-100" alt="...">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
    @php
    $categories = [
      ['image' => 'images/gadget.png', 'title' => 'Gadget & Elektronik'],
      ['image' => 'images/baju.png', 'title' => 'Pakaian & Aksesoris'],
      ['image' => 'images/rumah.png', 'title' => 'Perabotan Rumah Tangga'],
      ['image' => 'images/buku.png', 'title' => 'Buku, Alat Tulis & Peralatan Sekolah'],
      ['image' => 'images/ps.png', 'title' => 'Hobi, Mainan, & Koleksi'],
      ['image' => 'images/bayi.png', 'title' => 'Perlengkapan Bayi & Anak'],
      ['image' => 'images/car.png', 'title' => 'Otomotif & Aksesoris'],
      ['image' => 'images/gadget.png', 'title' => 'Gadget dan Elektronik'],
    ];
  @endphp
    <div class="containerKategori d-flex justify-content-start align-items-center">
        <p class="fw-bold mb-3 text-black">Kategori</p>
        <div class="d-flex flex-row gap-3">
            @foreach ($categories as $category)
                <div class="card kategori-card">
                    <img src="{{ asset($category['image']) }}" class="card-img-top kategori-img" alt="...">
                    <div class="card-body text-center p-2">
                        <p class="card-title mb-1">{{ $category['title'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
  </div>
  <div class="containerRekomendasi d-flex justify-content-start align-items-center">
    <p class="fw-bold mb-3 text-black">Rekomendasi</p>
  </div>
    @php
    $productGroups = [
      [
        ['image' => 'images/samsung.png', 'title' => 'Smartphone Samsung', 'price' => 'Rp2.000.000'],
        ['image' => 'images/ikatpinggang.png', 'title' => 'Ikat Pinggang LV', 'price' => 'Rp200.000'],
        ['image' => 'images/mejabelajar.png', 'title' => 'Meja Belajar IKEA', 'price' => 'Rp1.000.000'],
        ['image' => 'images/kursijati.png', 'title' => 'Kursi Jati', 'price' => 'Rp2.000.000'],
        ['image' => 'images/lemari.png', 'title' => 'Lemari Zoka', 'price' => 'Rp2.500.000'],
      ],
      [
        ['image' => 'images/rakbuku.png', 'title' => 'Rak Buku 3 Tingkat', 'price' => 'Rp1.200.000'],
        ['image' => 'images/lampuphilips.png', 'title' => 'Lampu Philips', 'price' => 'Rp500.000'],
        ['image' => 'images/novel.png', 'title' => 'Novel Tere Liye', 'price' => 'Rp100.000'],
        ['image' => 'images/pensil.png', 'title' => 'Pensil ABC', 'price' => 'Rp75.000'],
        ['image' => 'images/binder.png', 'title' => 'Binder Dolphin', 'price' => 'Rp30.000'],
      ],
      [
        ['image' => 'images/penghapus.png', 'title' => 'Penghapus Snowman', 'price' => 'Rp15.000'],
        ['image' => 'images/laptop.png', 'title' => 'Laptop Vivo', 'price' => 'Rp15.000.000'],
        ['image' => 'images/pensilPilot.png', 'title' => 'Pensil Pilot', 'price' => 'Rp20.000'],
        ['image' => 'images/tamia.png', 'title' => 'Mobil Tamia', 'price' => 'Rp300.000'],
        ['image' => 'images/jumanji.png', 'title' => 'Puzzle Jumanji', 'price' => 'Rp150.000'],
      ],
      [
        ['image' => 'images/teddy.png', 'title' => 'Boneka Teddy', 'price' => 'Rp200.000'],
        ['image' => 'images/ironman.png', 'title' => 'Action Figure IronMan', 'price' => 'Rp350.000'],
        ['image' => 'images/kuromi.png', 'title' => 'Set Peralatan Lukis Kuromi', 'price' => 'Rp250.000'],
        ['image' => 'images/jaketBayi.png', 'title' => 'Jaket Bayi HnM', 'price' => 'Rp200.000'],
        ['image' => 'images/binder.png', 'title' => 'Binder Dolphin', 'price' => 'Rp30.000'],
      ],
    ];
  @endphp
  @foreach ($productGroups as $index => $products)
    <div class="custom-grid mt-4 mb-2 {{ $index > 1 ? 'hidden-group d-none' : '' }}" style="margin: 0 50px 0 70px;">
      @foreach ($products as $product)
        <div class="card" style="width: 14rem; margin: 5px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 8px;">
          <img src="{{ asset($product['image']) }}" class="card-img-top" alt="..." style="height: 180px; object-fit: cover; border-top-left-radius: 8px; border-top-right-radius: 8px;">
          <div class="card-body p-2" style="padding: 10px;">
            <h6 class="card-title mb-1" style="font-size: 14px; font-weight: bold;">{{ $product['title'] }}</h6>
            <p class="card-text mb-0" style="font-size: 12px;"><strong>{{ $product['price'] }}</strong></p>
          </div>
        </div>
      @endforeach
    </div>
  @endforeach
  <div class="text-center mt-3">
    <button id="showMoreBtn" class="btn btn-success" style="width: 300px; margin-bottom: 20px; margin-top: 20px">Show More</button>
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
  <script>
    function toggleAdminModal() {
      const modal = document.getElementById("adminModal");
      modal.style.display = modal.style.display === "none" ? "block" : "none";
    }

    document.getElementById("adminName").addEventListener("click", toggleAdminModal);

    // Optional: Click outside to close the modal
    document.addEventListener("click", function(event) {
      const container = document.getElementById("adminContainer");
      const modal = document.getElementById("adminModal");
      if (!container.contains(event.target)) {
        modal.style.display = "none";
      }
    });
  </script>
  <script>
    document.getElementById('showMoreBtn').addEventListener('click', function () {
      document.querySelectorAll('.hidden-group').forEach(function (el) {
        el.classList.remove('d-none');
      });
      this.style.display = 'none'; // Sembunyikan tombol setelah diklik
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
</div>
</body>
</html>