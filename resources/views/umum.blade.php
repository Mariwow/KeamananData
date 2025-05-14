<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Umum Page</title>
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
            margin: -200px 60px 0 60px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        .kategori-card {
            width: 140px;
            flex: 0 0 auto;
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
        main{
            padding-top: 40px;
        }

        .kategori-scroll {
            max-width: 100%;
            overflow-x: auto;
            display: flex;
            gap: 15px;
            padding-bottom: 10px;
            scroll-behavior: smooth;
        }
        .kategori-scroll::-webkit-scrollbar {
            display: none;
        }

    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-light" style="background-color: #ffffff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <div class="container-fluid d-flex align-items-center justify-content-between px-3 px-md-5 py-2">
            <div class="d-flex align-items-center" style="margin-left: 100px;">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="logo" class="logo" style="height: 40px;" />
                </a>
            </div>
            <form class="d-flex align-items-center" role="search" method="GET" action="{{ route('umum.search') }}">
                <input class="form-control me-2 custom-search-input" type="search" name="q" placeholder="Search" aria-label="Search" value="{{ request('q') }}">
                <button class="btn btn-outline-success custom-search-button" type="submit">Search</button>
            </form>
            <div class="d-flex align-items-center" style="margin-right: 100px;">
                <a href="{{ route('login') }}">
                    <button class="btn btn-outline-success me-2" style="width:120px;"></i><strong>LOGIN</strong></button>
                </a>
            </div>
        </div>
    </nav>
    <main>

    </main>
    <div class="backgroundHome">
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
        <div class="containerKategori">
            <p class="fw-bold mb-3 text-black">Kategori</p>
            <div class="d-flex align-items-center position-relative" style="max-width: 1280px; overflow: hidden; margin: auto;">
                <button class="btn btn-outline-secondary me-2" id="scrollLeftBtn"><i class="bi bi-chevron-left"></i></button>
                <div class="kategori-scroll d-flex" id="kategoriScroll">
                    @foreach ($kategori as $item)
                        <div class="card kategori-card me-3" onclick="filterByKategori('{{ $item->id_kategori }}')">
                            <img src="{{ asset('images/' . $item->gambar) }}" class="card-img-top kategori-img" alt="...">
                            <div class="card-body text-center p-2">
                                <p class="card-title mb-1">{{ $item->kategori }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button class="btn btn-outline-secondary ms-2" id="scrollRightBtn"><i class="bi bi-chevron-right"></i></button>
            </div>
        </div>
    </div>
       <div class="containerRekomendasi d-flex justify-content-start align-items-center">
       <p class="fw-bold mb-3 text-black">Rekomendasi</p>
    </div>
           <div class="custom-grid mt-4 mb-2" style="margin: 0 50px 0 70px;">
                @foreach ($barang as $product)
                    <a href="{{ route('detail.barang', ['id' => $product->id_barang]) }}" style="text-decoration: none; color: inherit;">
                        <div class="card {{ $loop->iteration > 10 ? 'hidden-group d-none' : '' }}" style="width: 14rem; margin: 5px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 8px;">
                            @if ($product->images)
                                <img src="{{ asset('gambarBarang/' . optional($product->images->first())->directory) }}" class="card-img-top" alt="..." style="height: 180px; object-fit: cover; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                            @else
                                <img src="{{ asset('images/default.png') }}" class="card-img-top" alt="Default Image" style="height: 180px; object-fit: cover; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                            @endif
                            <div class="card-body p-2">
                                <h6 class="card-title mb-1" style="font-size: 14px; font-weight: bold;">{{ $product->nama_barang }}</h6>
                                <p class="card-text mb-0" style="font-size: 12px;"><strong>Rp{{ number_format($product->harga_barang, 0, ',', '.') }}</strong></p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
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
    <script>
        document.getElementById('showMoreBtn').addEventListener('click', function () {
        document.querySelectorAll('.hidden-group').forEach(function (el) {
            el.classList.remove('d-none');
        });
        this.style.display = 'none'; // Sembunyikan tombol setelah diklik
        });
    </script>
        <script>
        document.getElementById("scrollLeftBtn").addEventListener("click", function () {
            document.getElementById("kategoriScroll").scrollBy({
                left: -300,
                behavior: "smooth"
            });
        });

        document.getElementById("scrollRightBtn").addEventListener("click", function () {
            document.getElementById("kategoriScroll").scrollBy({
                left: 300,
                behavior: "smooth"
            });
        });
    </script>
    <script>
        function filterByKategori(id_kategori) {
            fetch(`/filter-barang/${id_kategori}`)
                .then(response => response.json())
                .then(data => {
                    const container = document.querySelector('.custom-grid');
                    container.innerHTML = ''; // Bersihkan produk lama

                    if (data.length === 0) {
                        container.innerHTML = '<p class="text-muted">Barang tidak ditemukan untuk kategori ini.</p>';
                        return;
                    }

                    data.forEach(product => {
                    const image = product.images && product.images.length > 0 
                        ? `/gambarBarang/${product.images[0].directory}` 
                        : `/images/default.png`;

                    const card = `
                        <a href="/detail-barang/${product.id_barang}" style="text-decoration: none; color: inherit;">
                            <div class="card" style="width: 14rem; margin: 5px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 8px;">
                                <img src="${image}" class="card-img-top" alt="..." style="height: 180px; object-fit: cover; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                                <div class="card-body p-2">
                                    <h6 class="card-title mb-1" style="font-size: 14px; font-weight: bold;">${product.nama_barang}</h6>
                                    <p class="card-text mb-0" style="font-size: 12px;"><strong>Rp${Number(product.harga_barang).toLocaleString('id-ID')}</strong></p>
                                </div>
                            </div>
                        </a>
                    `;
                    container.insertAdjacentHTML('beforeend', card);
                });
                    // Sembunyikan tombol Show More
                document.getElementById('showMoreBtn').style.display = 'none';
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
    </div>
</body>
</html>