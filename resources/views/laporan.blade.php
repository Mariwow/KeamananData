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
    .container-profile {
        background: FFFFFF;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1px solid #ccc;
        margin: 30px 20px 20px 20px;
        height: 100%;
        min-height: 1000px;
        width: 1655px;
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

    .form-control2 {
        font-family: sans-serif;
        width: 100%;
        height: 40px;
        border-radius: 10px;
        padding: 4px 5px 5px 5px;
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
        padding: 6px 12px;
        font-size: 1rem;
        line-height: 1.5;
        border-radius: 0.375rem;
    }

    .custom-search-input2 {
        height: 38px;
        padding: 19px 12px;
        font-size: 1rem;
        line-height: 1.5;
        border-radius: 0.375rem;
    }
    </style>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    @include('navbar')
    <div class="backgroundHome" style="margin-top: 50px;">
        <div style="display: flex; gap: 20px;">
            <div class="container-profile" style="display: flex; flex-direction: column; gap: 6px; padding: 10px; box-sizing: border-box; margin-left: 20px; align-items: flex-start;">
                <ul class="nav nav-underline" style="margin-left: 50px; display: flex; gap: 30px;">
                    <li class="nav-item">
                        <a class="nav-link active" style="color: #016839; font-size: 20px;" aria-current="page" href="#"><strong>Laporan</strong></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="color: #016839; font-size: 20px;" href="{{ route('request') }}"><strong>Request Donasi</strong></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="color: #016839; font-size: 20px;" href="{{ route('donasi') }}"><strong>Donasi</strong></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="color: #016839; font-size: 20px;" href="{{ route('Penilaian1') }}"><strong>Penilaian 1</strong></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="color: #016839; font-size: 20px;" href="{{ route('logmonitor') }}"><strong>Log Monitoring</strong></a>
                    </li>
                </ul>
                <hr style="border: 2px solid #; width: 100%; margin-top: 10px;">
                <div class="w-100 px-3 mt-4">
                    <div class="list-group" style="width: 95%; justify-content: center; margin: 0 auto;">
                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                            <span>Penjualan Bulanan Keseluruhan</span>
                            <form action="{{ route('laporan.penjualan.bulanan') }}" method="POST" target="_blank">
                                @csrf
                                <div class="d-flex align-items-center">
                                    <select class="form-select me-2" name="tahun" required>
                                        <option value="" disabled selected>Pilih Tahun</option>
                                        @foreach ($tahunTersedia as $t)
                                            <option value="{{ $t }}">{{ $t }}</option>
                                        @endforeach
                                    </select>

                                    <button type="submit" name="action" value="tampilkan" class="btn btn-outline-success me-2 d-flex align-items-center">
                                        <i class="bi bi-file-earmark-text me-1"></i> Tampilkan
                                    </button>

                                    <button type="submit" name="action" value="download" class="btn btn-success d-flex align-items-center">
                                        <i class="bi bi-download me-1"></i> Download
                                    </button>
                                </div>
                            </form>
                        </div>
                        <form action="{{ route('laporan.komisi.generate') }}" method="POST" target="_blank">
                            @csrf
                            <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                                <span>Laporan Komisi Bulanan per Produk</span>
                                <div class="d-flex align-items-center">
                                    <select class="form-select me-2" name="bulan" required>
                                        <option value="" disabled selected>Pilih Bulan</option>
                                        @foreach ([1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'] as $key => $nama)
                                            <option value="{{ $key }}">{{ $nama }}</option>
                                        @endforeach
                                    </select>

                                    <select class="form-select me-2" name="tahun" required>
                                        <option value="" disabled selected>Pilih Tahun</option>
                                        @foreach ($tahunTersedia as $tahun)
                                            <option value="{{ $tahun }}">{{ $tahun }}</option>
                                        @endforeach
                                    </select>

                                    <button type="submit" name="action" value="tampilkan" class="btn btn-outline-success me-2 d-flex align-items-center">
                                        <i class="bi bi-file-earmark-text me-1"></i> Tampilkan
                                    </button>

                                    <button type="submit" name="action" value="download" class="btn btn-success d-flex align-items-center">
                                        <i class="bi bi-download me-1"></i> Download
                                    </button>
                                </div>
                            </div>
                        </form>
                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                            <span>Laporan Stok Gudang</span>
                            <div>
                                {{-- Tombol Tampilkan mengarah ke route 'laporan.stok.tampilkan' dan membuka di tab baru --}}
                                <a href="{{ route('laporan.stok.tampilkan') }}" target="_blank" class="btn btn-outline-success me-2">
                                    <i class="bi bi-file-earmark-text me-1"></i> Tampilkan
                                </a>
                                {{-- Tombol Download mengarah ke route 'laporan.stok.download' --}}
                                <a href="{{ route('laporan.stok.download') }}" class="btn btn-success">
                                    <i class="bi bi-download me-1"></i> Download
                                </a>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                            <span>Laporan Penjualan per Kategori Barang</span>
                            
                            {{-- Satu form untuk kedua aksi, akan membuka hasil di tab baru --}}
                            <form method="POST" target="_blank">
                                @csrf
                                <div class="d-flex align-items-center">
                                    <select class="form-select me-2" name="tahun" required>
                                        <option value="" disabled selected>Pilih Tahun</option>
                                        {{-- Loop untuk menampilkan tahun dari 2022 hingga tahun saat ini --}}
                                        @foreach (range(2022, date('Y')) as $t)
                                            <option value="{{ $t }}">{{ $t }}</option>
                                        @endforeach
                                    </select>

                                    {{-- TOMBOL TAMPILKAN: Mengirim form ke route 'tampilPdfKategori' --}}
                                    <button type="submit" formaction="{{ route('tampilPdfKategori') }}" class="btn btn-outline-success me-2 d-flex align-items-center">
                                        <i class="bi bi-file-earmark-text me-1"></i> Tampilkan
                                    </button>

                                    {{-- TOMBOL DOWNLOAD: Mengirim form ke route 'cetakPdfKategori' --}}
                                    <button type="submit" formaction="{{ route('cetakPdfKategori') }}" class="btn btn-success d-flex align-items-center">
                                        <i class="bi bi-download me-1"></i> Download
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                            <span>Laporan Barang yang Masa Penitipannya Sudah Habis</span>
                            <div>
                                <a href="{{ route('tampilPdfPenitipanHabis') }}"  class="btn btn-outline-success me-2">
                                    <i class="bi bi-file-earmark-text me-1"></i> Tampilkan
                                </a>
                                <a  href="{{ route('downloadPdfPenitipanHabis') }}" class="btn btn-success">
                                    <i class="bi bi-download me-1"></i> Download
                                </a>
                         </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                            <span>Laporan Donasi Barang</span>
                            <div>
                                <form class="d-flex align-items-center mb-3" method="GET" action="{{ route('laporan.donasi.preview') }}" target="_blank">
                                    <label class="me-2 mb-0">Pilih Tahun:</label>
                                    <select name="tahun" class="form-select me-2" style="width: 150px;">
                                        @for ($i = now()->year; $i >= 2022; $i--)
                                            <option value="{{ $i }}" {{ request('tahun') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                    <button type="submit" class="btn btn-outline-success me-2">
                                        <i class="bi bi-file-earmark-text me-1"></i> Tampilkan
                                    </button>
                                            <button type="submit" formaction="{{ route('laporan.donasi') }}" class="btn btn-success text-white" name="action" value="download">
                                                <strong><i class="bi bi-download me-1"></i> Download</strong>
                                            </button>
                                </form>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                            <span>Laporan Request Donasi</span>
                            <div>
                                <a href="{{ route('laporan.request.preview') }}" target="_blank" class="btn btn-outline-success me-2">
                                    <i class="bi bi-file-earmark-text me-1"></i> Tampilkan
                                </a>
                                <a href="{{ route('laporan.request') }}" class="btn btn-success text-white">
                                    <strong><i class="bi bi-download me-1"></i> Download</strong>
                                </a>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                            <span>Laporan Transaksi Penitip</span>
                            <form action="" method="GET" id="laporanForm">
                                <div class="d-flex align-items-center gap-3">
                                    <select class="form-select" name="id_penitip" id="id_penitip" style="width: 300px;">
                                        <option value="">-- Pilih Nama Penitip --</option>
                                        @foreach($penitips as $penitip)
                                            <option value="{{ $penitip->id_penitip }}">{{ $penitip->nama_penitip }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-outline-success" onclick="tampilkanPDF()"><i class="bi bi-file-earmark-text me-1"></i> Tampilkan</button>
                                    <button type="button" class="btn btn-success text-white" onclick="downloadPDF()"><strong><i class="bi bi-download me-1"></i> Download</strong></button>
                                </div>
                            </form>
                        </div>
                         <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 mb-3">
                            <span>Laporan Pengiriman Kurir</span>
                            <form action="{{ route('laporan.kurir') }}" method="GET" id="laporanForm">
                                <div class="d-flex align-items-center gap-3">
                                    <button type="submit" name="mode" value="preview" class="btn btn-outline-success">
                                        <i class="bi bi-file-earmark-text me-1"></i> Tampilkan
                                    </button>
                                    <button type="submit" name="mode" value="download" class="btn btn-success text-white">
                                        <strong><i class="bi bi-download me-1"></i> Download</strong>
                                    </button>
                                </div>
                            </form>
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
        <script>
        function tampilkanPDF() {
            let id = document.getElementById('id_penitip').value;
            if (id) {
                window.open(`/laporan-transaksi-penitip/${id}?mode=preview`, '_blank');
            }
        }

        function downloadPDF() {
            let id = document.getElementById('id_penitip').value;
            if (id) {
                window.open(`/laporan-transaksi-penitip/${id}?mode=download`, '_blank');
            }
        }
        </script>
    </div>
</body>
</html>