<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $barang->nama_barang }}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
    .container-barang1 {
      background: #FFFFFF;
      border-radius: 5px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 40px;
      margin: 60px 0px 0px 60px;
      width: 500px;
      height: 500px;
    }
    .container-bg {
      background:rgb(255, 255, 255);
      border-radius: 5px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 40px;
      margin: 30px auto;
      max-width: 1200px;
      width: 100%;
      height: auto;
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
      height: 100%;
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
      flex-wrap: wrap;
      align-items: flex-start;
      justify-content: flex-start; /* Ganti dari space-between jika ingin semua kiri */
      text-align: center;
      gap: 15px;
      width: 100%;
      max-width: 1000px;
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

    .profile-card {
      display: flex;
      align-items: center;
      background-color: #ffffff;
      padding: 16px 20px;
      max-width: 500px;
    }

    .info {
      display: flex;
      flex-direction: column;
    }

    .name {
      font-size: 18px;
      font-weight: bold;
      margin-bottom: 6px;
    }

    .stars {
      display: flex;
      align-items: center;
    }

    .stars span {
      color: #FFA500;
      font-size: 18px;
      margin-right: 2px;
    }

    .reviews {
      font-size: 14px;
      color: #999;
      margin-left: 8px;
    }

    .thumbnail-img.active {
      border: 2px solid #016839;
      box-shadow: 0 0 5px #016839;
    }
  </style>
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  @include('navbar')
<div class="backgroundHome" style="margin-top: 50px;">
  <div class="container-bg">
    <div style="flex: 1">
      <div style="align-self: flex-start; margin-left: 10px;">
        <p class="text-muted mb-0" style="font-size: 14px;">
          <strong>Pakaian & Aksesoris</strong> / <span style="color: #016839;">Jaket Bayi MnH</span>
        </p>
      </div>
        <div style="display: flex; align-items: center;">
            <!-- Gambar Utama dan Thumbnail -->
              <div class="container-barang1" style="flex-direction: column; justify-content: flex-start; gap: 20px;">
                <!-- Gambar Utama -->
                <div style="width: 100%; height: 400px;">
                  <img id="mainImage" 
                      src="{{ asset('gambarBarang/' . $barang->images->first()->directory) }}" 
                      alt="gambar utama" 
                      style="width: 100%; height: 100%; object-fit: cover; border-radius: 5px;" />
                </div>

                <!-- Thumbnail -->
                <div class="d-flex justify-content-center gap-2">
                  @foreach ($barang->images as $img)
                    <img 
                      src="{{ asset('gambarBarang/' . $img->directory) }}" 
                      alt="thumbnail" 
                      class="thumbnail-img" 
                      style="width: 70px; height: 70px; object-fit: cover; border: 2px solid #ccc; border-radius: 5px; cursor: pointer;" 
                      onclick="switchImage(this.src)" />
                  @endforeach
                </div>
              </div>
            <div style="margin-left: 60px; margin-top: 50px;">
                <h4><strong>{{ $barang->nama_barang }}</strong></h4>

                <div class="profile-card">
                  <img src="{{ asset('images/profile.png') }}" alt="Avatar" style="width:70px; margin: 0 20px 0 -20px;">
                  <div class="info">
                    <div class="name">{{ $barang->penitip->nama_penitip }}</div>
                    <div class="stars">
                      @php
                        $rating = $barang->penitip->rating_penitip;
                        $fullStars = floor($rating);
                        $halfStar = ($rating - $fullStars) >= 0.25 && ($rating - $fullStars) < 0.75; // show half if between .25 and .75
                        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                      @endphp

                      {{-- Full stars --}}
                      @for ($i = 0; $i < $fullStars; $i++)
                        <i class="fas fa-star" style="color: #FFA500;"></i>
                      @endfor

                      {{-- Half star --}}
                      @if ($halfStar)
                        <i class="fas fa-star-half-alt" style="color: #FFA500;"></i>
                      @endif

                      {{-- Empty stars --}}
                      @for ($i = 0; $i < $emptyStars; $i++)
                        <i class="far fa-star" style="color: #FFA500;"></i>
                      @endfor

                      <div class="reviews">({{ number_format($rating, 1) }} Stars)</div>
                    </div>
                  </div>
                </div>

                <p style="font-size: 40px;; color: #016839;"><strong>Rp.{{ number_format($barang->harga_barang, 0, ',', '.') }}</strong></p>
                <p>{{ $barang->deskripsi_barang }}</p>
                @if ($statusGaransi === 'habis')
                    <span class="badge bg-danger">Garansi telah habis ({{ $tanggalFormat }})</span>
                @elseif ($statusGaransi === 'aktif')
                    <span class="badge bg-success">Garansi masih berlaku hingga {{ $tanggalFormat }}</span>
                @endif
                <hr></hr>
                <button type="button" class="btn btn-outline-success" style="width: 400px; margin-left: 30px;"><strong>Beli Sekarang</strong></button>
                <button type="button" class="btn btn-outline-success" style="margin-left: 20px"><i class="fa-regular fa-heart"></i></button>
                <div class="container-gratong" style="display: flex; align-items: center;">
                    <i class="fa-solid fa-truck-fast" style="font-size: 48px; color: #016839;"></i>
                    <div style="margin-left: 20px;">
                        <p style="font-size: 30px; color: #016839; margin: 0;"><strong>Gratis Ongkir</strong></p>
                        <p style="font-size: 14px; margin: 0;  text-decoration: underline;">Dengan minimal pembelian Rp.1.000.000</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-diskusi">
      <p style="font-size: 18px; margin-top: -25px;"><strong>Diskusi Produk</strong></p>
      @php
          $isPegawai = session('id_jabatan'); // CS = 3, Admin = 2
          $idPegawai = session('id_pegawai');
          $idPembeli = session('id_pembeli') ?? null;
      @endphp

      @foreach ($barang->diskusiProduk as $diskusi)
          @php
              $isFromPegawai = $diskusi->pegawai !== null;
              $isFromPembeli = $diskusi->pembeli !== null;
          @endphp

          <div class="container-chat d-flex mb-2"
              style="justify-content: {{ $isFromPegawai ? 'flex-end' : 'flex-start' }};">
              
              @if (!$isFromPegawai)
                  <img src="{{ asset('images/profile.png') }}" alt="profile"
                      class="rounded-circle me-2" style="height: 44px; width: 44px;" />
              @endif

              <div style="text-align: left; background-color: {{ $isFromPegawai ? '#d1f5e0' : '#f1f1f1' }};
                  border-radius: 10px; padding: 10px; max-width: 60%;">
                  <p class="mb-1" style="font-size: 16px;">
                      <strong>
                          {{ $diskusi->pembeli->nama_pembeli ?? $diskusi->pegawai->nama_pegawai ?? 'Anonim' }}
                      </strong>
                  </p>
                  <p class="mb-0">{{ $diskusi->chat_diskusi }}</p>
              </div>

              @if ($isFromPegawai)
                  <img src="{{ asset('images/profile.png') }}" alt="profile"
                      class="rounded-circle ms-2" style="height: 44px; width: 44px;" />
              @endif
          </div>
      @endforeach
      @if ($idPembeli || $isPegawai)
      <form action="{{ route('diskusi.store') }}" method="POST" class="d-flex mt-4" style="gap: 10px;">
          @csrf
          <input type="hidden" name="id_barang" value="{{ $barang->id_barang }}">

          <input type="text" name="pesan_diskusi_produk" class="form-control"
              placeholder="Tulis pertanyaan..." style="width: 100%; max-width: 1000px;">

          <button type="submit" class="btn btn-success" style="background-color: #016839; color: white;">
              Kirim
          </button>
      </form>
      @endif

    </div>
      <div class="container-serupa">
        <p style="font-size: 18px; text-align: center; width: 100%; margin-bottom: 20px;"><strong>Produk Serupa</strong></p>
        @foreach ($barangLain as $product)
            <a href="{{ route('detail.barang', ['id' => $product->id_barang]) }}" style="text-decoration: none; color: inherit;">
                <div class="card" style="width: 18%; min-width: 150px;">
                    @if ($product->images)
                        <img src="{{ asset('gambarBarang/' . $product->images->first()->directory) }}" class="card-img-top" alt="..." style="height: 150px; object-fit: cover; border-radius: 5px;">
                    @else
                        <img src="{{ asset('images/default.png') }}" class="card-img-top" alt="Default Image" style="height: 150px; object-fit: cover; border-radius: 5px;">
                    @endif
                    <div class="card-body">
                        <h6 class="card-title mb-1" style="font-size: 14px; font-weight: bold;">{{ $product->nama_barang }}</h6>
                        <p class="card-text mb-0" style="font-size: 12px;"><strong>Rp{{ number_format($product->harga_barang, 0, ',', '.') }}</strong></p>
                    </div>
                </div>
            </a>
        @endforeach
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
  <script>
    function switchImage(src) {
      const mainImg = document.getElementById('mainImage');
      mainImg.src = src;
    }
  </script>
  <script>
    const thumbnails = document.querySelectorAll('.thumbnail-img');
    thumbnails.forEach(img => {
      img.addEventListener('click', function () {
        thumbnails.forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        document.getElementById('mainImage').src = this.src;
      });
    });

    // Set thumbnail pertama sebagai aktif
    if (thumbnails.length > 0) thumbnails[0].classList.add('active');
  </script>
</div>
</body>
</html>