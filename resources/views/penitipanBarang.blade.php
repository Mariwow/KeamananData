<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Penitipan Barang</title>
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

        .container-penitipan {
            background: #FFFFFF;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #ccc;
            height: auto;
            width: auto;
        }

        .search-container {
            position: relative;
            width: 600px;
            margin-top: -20px;
        }
        .search-container input {
            width: 100%;
            padding: 10px 40px 10px 15px; /* padding kanan untuk ikon */
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        .search-container button {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            border: none;
            background: none;
            padding: 0;
            color: #888;
            cursor: pointer;
        }
    </style>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
@include('navbar')
    <div class="backgroundHome" style="margin-top: 40px;">
        <div class="container mt-5">
            <div class="container-penitipan"style="flex-direction: column; align-items: stretch; margin-bottom: 30px;">
                <div>
                    <ul class="nav nav-underline custom-tabs" style="margin-top: -30px; margin-left: -20px;">
                        <li class="nav-item" style="margin-right: 20px;">
                            <a class="nav-link" id="tab-kelolaBarang" onclick="window.location.href='/kelolaBarang';"><strong>Kelola Barang</strong></a>
                        </li>
                        <li class="nav-item" style="margin-right: 20px;">
                            <a class="nav-link" id="tab-pengambilan" onclick="window.location.href='/pengambilanBarang';"><strong>Pengambilan Barang</strong></a>
                        </li>
                        <li class="nav-item" style="margin-right: 20px;">
                            <a class="nav-link" id="tab-pengiriman" onclick="window.location.href='/pengirimanBarang';"><strong>Pengiriman Barang</strong></a>
                        </li>
                    </ul>
                </div>
                <hr>
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <form class="search-container" method="GET" action="{{ route('penitipanBarang') }}">
                            <input type="text" placeholder="Cari Penitipan" name="search" value="{{ request('search') }}" />
                            <button type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </form>
                        <button type="button" class="btn btn-outline-dark border" onclick="sortList()" style="width: 50px; margin-top: -20px">
                            <i class="bi bi-sort-alpha-up" style="font-size: 20px"></i>
                        </button>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; margin-left: auto; margin-top: -20px">
                        <!-- Tombol trigger modal -->
                        <a href="{{ route('tambah.barang') }}" class="btn btn-success" style="width: 200px; height: 40px; color:white;">
                            <strong><i class="fa-solid fa-plus" style="font-size: 18px;"></i> Tambah Barang</strong>
                        </a>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3">
                    @foreach ($barang as $item)
                    <div class="border rounded p-3 d-flex align-items-center justify-content-between" style="box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex flex-column align-items-center">
                                @foreach ($item->images->take(2) as $img)
                                    <img src="{{ asset('gambarBarang/' . $img->directory) }}" alt="Foto" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; margin-bottom: 5px;">
                                @endforeach
                                @if ($item->images->count() < 2)
                                    @for ($i = $item->images->count(); $i < 2; $i++)
                                        <img src="{{ asset('images/default.png') }}" alt="Default" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; margin-bottom: 5px;">
                                    @endfor
                                @endif
                            </div>
                            <div>
                                <div><strong>{{ $item->nama_barang }}</strong></div>
                                <div class="text-muted">{{ $item->penitip->nama_penitip ?? '-' }}</div>
                                <div class="text-muted">{{ $item->kategori->kategori ?? '-' }}</div>
                                <div class="text-muted">{{ $item->berat_barang }} kg, Rp {{ number_format($item->harga_barang, 0, ',', '.') }}</div>
                                <div class="text-muted">Hunter : {{ $item->pegawai->nama_pegawai ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="text-muted">Status: {{ $item->status_barang }}</div>
                            <div class="text-muted">Tanggal Garansi: {{ $item->id_kategori == '1' ? $item->garansi : '-' }}</div>
                            <div class="text-muted">Tanggal Masuk: {{ $item->tanggal_masuk }}</div>
                            <div class="text-muted">Tanggal Akhir: {{ $item->tanggal_akhir }}</div>
                            <div class="text-muted">QC: {{ $item->transaksiPenitipan->pegawai->nama_pegawai ?? '-' }}</div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('detail.barang', ['id' => $item->id_barang]) }}" class="btn btn-outline-success"><i class="bi bi-eye"></i></a>
                            <button class="btn btn-outline-info"><i class="bi bi-download"></i></button>
                            <button class="btn btn-outline-primary"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                    @endforeach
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