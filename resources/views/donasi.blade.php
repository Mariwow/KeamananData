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

    .form-control3 {
        width: 77%;
        height: 30px;
        padding: 0 10px;
        font-size: 16px;
        border-radius: 1px;
        border: 1px solid #113C23;
        box-sizing: border-box;
        margin: 10px 3px 10px 3px;
        text-align: center;
        font-weight: bold;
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

    .container-kolomRequest {
      background:rgb(255, 255, 255);
      border-radius: 5px;
      border: 1px solid;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      margin: 20px auto;
      width: 95%;
      justify-content: center;
      margin: 20px auto;
    }
    
    .request-item {
        border: 1px solid black !important;
        border-radius: 10px;
    }

    .modal-content {
        border-radius: 20px;
        border: none;
    }

    .form-controlReq {
      font-family: sans-serif;
      width: 100%;
      max-width: 1000px;
      height: 40px;
      border-radius: 5px;
      padding-left: 10px;
      font-size: 16px;
      border: 1.5px solid #898989;
      box-sizing: border-box;
      padding-left: 45px;
    }
    .input-textReq{
      padding: 0px;
      width: 100%;
      align-items: center;
      display:flex;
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
                        <a class="nav-link" style="color: #016839; font-size: 20px;" href="{{ route('laporan') }}"><strong>Laporan</strong></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="color: #016839; font-size: 20px;" href="{{ route('request') }}"><strong>Request Donasi</strong></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" style="color: #016839; font-size: 20px;" aria-current="page" href="{{ route('donasi') }}"><strong>Donasi</strong></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="color: #016839; font-size: 20px;" href="{{ route('Penilaian1') }}"><strong>Penilaian 1</strong></a>
                    </li>
                </ul>
                <hr style="border: 2px solid #; width: 100%; margin-top: 10px;">
                <div class="w-100 px-3 ">
                    <form method="GET" action="{{ route('donasi') }}" class="d-flex align-items-center mb-2" role="search" style="width: 95%; margin: 0 auto;">
                        <i class="bi bi-search position-absolute ms-3" style="color: gray;"></i>
                        <input type="text" name="search" class="form-control ps-5" placeholder="Cari donasi..." value="{{ request('search') }}" style="border-radius: 10px;">
                    </form>
                    <div class="w-100 px-3">
                        <h4 class="fw-bold mb-3" style="color: #016839; margin-left:40px;">Daftar Donasi</h4>

                        <!-- Header -->
                        <div class="d-flex border rounded fw-bold text-center request-item" style="width: 95%; margin: 0 auto;">
                            <div class="py-2 px-3" style="width: 20%;">Organisasi</div>
                            <div class="py-2 px-3 border-start" style="width: 20%;">Barang Request</div>
                            <div class="py-2 px-3 border-start" style="width: 15%;">Penitip</div>
                            <div class="py-2 px-3 border-start" style="width: 15%;">Penerima</div>
                            <div class="py-2 px-3 border-start" style="width: 10%;">Tanggal</div>
                            <div class="py-2 px-3 border-start" style="width: 10%;">Pegawai</div>
                            <div class="py-2 px-3 border-start" style="width: 10%;">Aksi</div>
                        </div>

                        <!-- Isi -->
                        @foreach ($donasiList as $donasi)
                            @php $modalId = $donasi->id_donasi; @endphp
                            <div class="d-flex align-items-center border rounded mb-2 request-item"
                                style="width: 95%; justify-content: center; margin: 10px auto; padding: 10px 0;">

                                <!-- Organisasi -->
                                <div class="d-flex align-items-center text-truncate px-2" style="width: 20%;">
                                    <img src="{{ asset('images/fotoprofil.png') }}" alt="Logo"
                                        class="rounded-circle me-2" style="height: 40px; width: 40px;">
                                    <span class="text-truncate" style="font-size: 0.9rem;">{{ $donasi->request->organisasi->nama_organisasi ?? '-' }}</span>
                                </div>

                                <!-- Barang Request -->
                                <div class="text-center text-truncate px-2" style="width: 20%;">
                                    {{ $donasi->request->barang_request ?? '-' }}
                                </div>

                                <!-- Penitip -->
                                <div class="text-center px-2" style="width: 15%;">
                                    {{ $donasi->penitip->nama_penitip ?? '-' }}
                                </div>

                                <!-- Penerima -->
                                <div class="text-center px-2" style="width: 15%;">
                                    {{ $donasi->nama_penerima }}
                                </div>

                                <!-- Tanggal -->
                                <div class="text-center px-2" style="width: 10%;">
                                    {{ \Carbon\Carbon::parse($donasi->tanggal_donasi)->format('Y-m-d') }}
                                </div>

                                <!-- Pegawai -->
                                <div class="text-center px-2" style="width: 10%;">
                                    {{ $donasi->pegawai->nama_pegawai ?? '-' }}
                                </div>

                                <!-- Aksi -->
                                <div class="text-center px-2 d-flex" style="width: 10%;">
                                    <form action="{{ route('donasi.destroy', $donasi->id_donasi) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm px-3" onclick="return confirm('Hapus donasi ini?')">Hapus</button>
                                    </form>
                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editRequestModal{{ $donasi->request->id_request }}">
                                        <strong>Ubah</strong>
                                    </button>
                                </div>
                            </div>

                            <div class="modal fade" id="editRequestModal{{ $donasi->request->id_request }}" tabindex="-1" aria-labelledby="editRequestModalLabel{{ $donasi->request->id_request }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" style="max-width: 800px;">
                                    <div class="modal-content rounded-4 p-4">
                                        <form action="{{ route('donasi.update', $donasi->id_donasi) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="id_request" value="{{ $donasi->request->id_request }}">
                                            <input type="hidden" name="id_pegawai" value="{{ session('id_pegawai') }}">

                                            <div class="modal-body">
                                                <div style="display: flex; gap: 20px;">
                                                    <!-- Kolom Kiri -->
                                                    <div style="border: 1px solid #ccc; width: 300px; text-align: center; border-radius: 10px;">
                                                        <img src="{{ asset('images/fotoprofil.png') }}" alt="Foto Profil" style="width: 200px; height: auto; margin: 20px auto 10px;" />
                                                        <input type="text" class="form-control3" value="{{ $donasi->request->organisasi->nama_organisasi }}" readonly>
                                                    </div>

                                                    <!-- Kolom Kanan -->
                                                    <div style="flex: 1;">
                                                        <div class="mb-2">
                                                            <label class="form-label"><strong>Request</strong></label>
                                                            <input type="text" class="form-control" value="{{ $donasi->request->barang_request }}" readonly>
                                                        </div>

                                                        <div class="mb-3">
                                                        <label class="form-label"><strong>Riwayat Request</strong></label>
                                                        <div style="height: 230px; overflow-y: auto; border: 1px solid #ccc; border-radius: 10px; padding: 10px;">
                                                            @php
                                                                $historiOrganisasi = $historiDonasi->where('id_organisasi', $donasi->request->organisasi->id_organisasi);
                                                            @endphp

                                                            @foreach ($historiOrganisasi as $histori)
                                                                <div style="display: flex; align-items: center; margin-bottom: 10px; border: 1px solid #ddd; padding: 6px 10px; border-radius: 8px;">
                                                                    <img src="{{ asset('images/fotoprofil.png') }}" alt="foto" style="width: 40px; height: 40px; object-fit: cover; border-radius: 5px; margin-right: 10px;">
                                                                    <div>
                                                                        <strong style="font-size: 14px;">{{ $histori->barang_request }}</strong><br>
                                                                        <span style="font-size: 12px; color: gray;">{{ \Carbon\Carbon::parse($histori->tgl_request)->format('d M Y') }}</span>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="my-2"><strong>Barang Donasi</strong></div>

                                                <div class="mb-3">
                                                    <label class="form-label"><strong>Pilih Barang</strong></label>
                                                    <select class="form-select" name="id_barang" id="selectBarang{{ $modalId }}" required>
                                                        <option value="" disabled>-- Pilih Barang --</option>
                                                        @foreach ($barangDonasi as $barang)
                                                            <option value="{{ $barang->id_barang }}"
                                                                data-img="{{ asset('gambarBarang/' . $barang->images->first()->directory) }}"
                                                                data-price="Rp{{ number_format($barang->harga_barang, 0, ',', '.') }}"
                                                                {{ $donasi->id_barang == $barang->id_barang ? 'selected' : '' }}>
                                                                {{ $barang->nama_barang }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div id="previewBarang{{ $modalId }}" class="d-flex align-items-center gap-3 mt-2" style="display: none;">
                                                    <img id="barangPreviewImg{{ $modalId }}" src="" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                                    <div>
                                                        <div id="barangPreviewName{{ $modalId }}" class="fw-bold"></div>
                                                        <div id="barangPreviewPrice{{ $modalId }}" style="color: gray;"></div>
                                                    </div>
                                                </div>

                                                <div class="row mt-4">
                                                    <div class="col-md-6">
                                                        <label class="form-label"><strong>Tanggal Diterima</strong></label>
                                                        <input type="date" class="form-control" name="tanggal_donasi"
                                                            value="{{ \Carbon\Carbon::parse($donasi->tanggal_donasi)->format('Y-m-d') }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label"><strong>Nama Penerima</strong></label>
                                                        <input type="text" class="form-control" name="nama_penerima"
                                                            value="{{ $donasi->nama_penerima }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label"><strong>Status Barang</strong></label>
                                                        <input type="text" class="form-control" name="status_barang"
                                                            value="{{ $donasi->barang->status_barang ?? '' }}" required>
                                                    </div>
                                                </div>

                                                <div class="d-flex justify-content-end mt-4">
                                                    <button type="button" class="btn btn-outline-success me-2" data-bs-dismiss="modal" style="font-weight: bold;">BATAL</button>
                                                    <button type="submit" class="btn btn-success" style="width:200px; background-color:#016839; color:white;">
                                                        <strong>Donasikan</strong>
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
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
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const selected = select.options[select.selectedIndex];
                if (selected && selected.dataset.img) {
                    img.src = selected.dataset.img;
                    name.textContent = selected.textContent;
                    price.textContent = selected.dataset.price;
                    preview.style.display = 'flex';
                }
            });
        </script>
    </div>
</body>
</html>