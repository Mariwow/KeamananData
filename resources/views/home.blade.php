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
  border: 1px;
  padding: 20px;
  box-shadow: 0 15px 20px rgba(0, 0, 0, 0.1);
  margin: 20px 60px 0 60px;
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

      <!-- Modal (Positioned Below but Floating Over Content) -->
      <div id="refoModal" class="position-absolute top-100 start-0 p-3" style="z-index: 1050; display: none; width: 300px; margin-top: 10px; margin-left: -70px;">
        <div class="bg-white border rounded shadow p-3">
          <h5 class="mb-2"><strong>Poin Pembeli</strong></h5>
          <h5 class="mb-2" style="color: #016839"><strong>2000</strong></h5>
          <hr style="border: 1px solid #ccc; width: 100%; margin: 20px auto;">
          <p style="color: #016839; cursor: pointer;" onclick="window.location.href='#';"><strong>Pengaturan</strong></p>
          <p style="color: #016839; cursor: pointer;" onclick="window.location.href='{{ route('pesanan') }}';"><strong>Pesanan</strong></p>
          <div class="d-flex justify-content-end">
            <button class="btn btn-sm btn-danger" onclick="toggleRefoModal()">Close <i class="bi bi-box-arrow-right"></i></button>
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
  <div class="containerKategori d-flex justify-content-start align-items-center">
  <p class="fw-bold mb-3 text-black">Kategori</p>
  <div class="d-flex flex-row gap-3">
    <div class="card kategori-card">
      <img src="{{ asset('images/gadget.png') }}" class="card-img-top kategori-img" alt="...">
      <div class="card-body text-center p-2">
        <p class="card-title mb-1">Gadget & Elektronik</p>
      </div>
    </div>
    <div class="card kategori-card">
      <img src="{{ asset('images/baju.png') }}" class="card-img-top kategori-img" alt="...">
      <div class="card-body text-center p-2">
        <p class="card-title mb-1">Pakaian & Aksesoris</p>
      </div>
    </div>
    <div class="card kategori-card">
      <img src="{{ asset('images/rumah.png') }}" class="card-img-top kategori-img" alt="...">
      <div class="card-body text-center p-2">
        <p class="card-title mb-1">Perabotan Rumah Tangga</p>
      </div>
    </div>
    <div class="card kategori-card">
      <img src="{{ asset('images/buku.png') }}" class="card-img-top kategori-img" alt="...">
      <div class="card-body text-center p-2">
        <p class="card-title mb-1">Buku, Alat Tulis & Peralatan Sekolah</p>
      </div>
    </div>
    <div class="card kategori-card">
      <img src="{{ asset('images/ps.png') }}" class="card-img-top kategori-img" alt="...">
      <div class="card-body text-center p-2">
        <p class="card-title mb-1">Hobi, Mainan, & Koleksi</p>
      </div>
    </div>
    <div class="card kategori-card">
      <img src="{{ asset('images/bayi.png') }}" class="card-img-top kategori-img" alt="...">
      <div class="card-body text-center p-2">
        <p class="card-title mb-1">Perlengkapan Bayi & Anak</p>
      </div>
    </div>
    <div class="card kategori-card">
      <img src="{{ asset('images/car.png') }}" class="card-img-top kategori-img" alt="...">
      <div class="card-body text-center p-2">
        <p class="card-title mb-1">Otomotif & Aksesoris</p>
      </div>
    </div>
    <div class="card kategori-card">
      <img src="{{ asset('images/gadget.png') }}" class="card-img-top kategori-img" alt="...">
      <div class="card-body text-center p-2">
        <p class="card-title mb-1">Gadget dan Elektronik</p>
      </div>
    </div>
  </div>
  </div>
  <div class="containerRekomendasi d-flex justify-content-start align-items-center">
    <p class="fw-bold mb-3 text-black">Rekomendasi</p>
  </div>
  <div class="custom-grid mx-auto mt-4 mb-2" style="margin: 0 60px;">
    <div class="card">
      <img src="{{ asset('images/samsung.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Smartphone Samsung</h6>
        <p class="card-text mb-0"><strong>Rp2.000.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/ikatpinggang.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Ikat Pinggang LV</h6>
        <p class="card-text mb-0"><strong>Rp200.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/mejabelajar.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Meja Belajar IKEA</h6>
        <p class="card-text mb-0"><strong>Rp1.000.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/kursijati.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Kursi Jati</h6>
        <p class="card-text mb-0"><strong>Rp2.000.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/lemari.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Lemari Zoka</h6>
        <p class="card-text mb-0"><strong>Rp2.500.000</strong></p>
      </div>
    </div>
  </div>

  <div class="custom-grid mx-auto mt-4 mb-2" style="margin: 0 60px;">
    <div class="card">
      <img src="{{ asset('images/rakbuku.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Rak Buku 3 Tingkat</h6>
        <p class="card-text mb-0"><strong>Rp1.200.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/lampuphilips.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Lampu Philips</h6>
        <p class="card-text mb-0"><strong>Rp500.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/novel.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Novel Tere Liye</h6>
        <p class="card-text mb-0"><strong>Rp100.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/pensil.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Pensil ABC</h6>
        <p class="card-text mb-0"><strong>Rp75.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/binder.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Binder Dolphin</h6>
        <p class="card-text mb-0"><strong>Rp30.000</strong></p>
      </div>
    </div>
  </div>

  <div class="custom-grid mx-auto mt-4 mb-2" style="margin: 0 60px;">
    <div class="card">
      <img src="{{ asset('images/penghapus.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Penghapus Snowman</h6>
        <p class="card-text mb-0"><strong>Rp15.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/laptop.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Laptop Vivo</h6>
        <p class="card-text mb-0"><strong>Rp15.000.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/pensilPilot.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Pensil Pilot</h6>
        <p class="card-text mb-0"><strong>Rp20.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/tamia.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Mobil Tamia</h6>
        <p class="card-text mb-0"><strong>Rp300.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/jumanji.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Puzzle Jumanji</h6>
        <p class="card-text mb-0"><strong>Rp150.000</strong></p>
      </div>
    </div>
  </div>

  <div class="custom-grid mx-auto mt-4 mb-2" style="margin: 0 60px;">
    <div class="card">
      <img src="{{ asset('images/teddy.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Boneka Teddy</h6>
        <p class="card-text mb-0"><strong>Rp200.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/ironman.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Action Figure IronMan</h6>
        <p class="card-text mb-0"><strong>Rp350.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/kuromi.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Set Peralatan Lukis Kuromi</h6>
        <p class="card-text mb-0"><strong>Rp250.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/jaketBayi.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Jaket Bayi HnM</h6>
        <p class="card-text mb-0"><strong>Rp200.000</strong></p>
      </div>
    </div>
    <div class="card">
      <img src="{{ asset('images/binder.png') }}" class="card-img-top" alt="...">
      <div class="card-body p-2">
        <h6 class="card-title mb-1">Binder Dolphin</h6>
        <p class="card-text mb-0"><strong>Rp30.000</strong></p>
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
  <script>
  function toggleRefoModal() {
    const modal = document.getElementById("refoModal");
    modal.style.display = modal.style.display === "none" ? "block" : "none";
  }

  document.getElementById("refoName").addEventListener("click", toggleRefoModal);

  // Optional: Click outside to close the modal
  document.addEventListener("click", function(event) {
    const container = document.getElementById("refoContainer");
    const modal = document.getElementById("refoModal");
    if (!container.contains(event.target)) {
      modal.style.display = "none";
    }
  });
</script>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
</div>
