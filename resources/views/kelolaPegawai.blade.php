<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Page</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    .container-kelola3 {
      background: #FFFFFF;
      border-radius: 5px;
      border: 1px solid;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 40px;
      margin: 20px 60px 0px 60px;
      width: auto;
      height: auto;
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
    .container-kolomPegawai {
      background:rgb(255, 255, 255);
      border-radius: 5px;
      border: 1px solid;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      margin-top: -20px;
      margin-left: -20px;
      width: auto;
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
    .custom-tabs .nav-link {
        color: black;
        border-bottom: 2px solid transparent;
        cursor: pointer;
    }

    .custom-tabs .nav-link.active {
        color: #147b4c; /* Warna hijau seperti pada gambar */
        border-bottom: 3px solid #147b4c;
    }

    .custom-tabs .nav-link:hover {
        color: #147b4c;
    }

    .custom-tabs {
        border-bottom: 2px solid #ccc;
    }
    .search-container {
        position: relative;
        width: 600px;
        margin-top: -20px;
        margin-left: -20px;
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
<div class="backgroundHome" style="margin-top: 50px;">
  <div class="container-kelola3" style="flex-direction: column; align-items: stretch;">
    <div>
        <ul class="nav nav-underline custom-tabs" style="margin-top: -30px; margin-left: -20px;">
            <li class="nav-item" style="margin-right: 20px;">
                <a class="nav-link" id="tab-organisasi" onclick="window.location.href='/kelolaOrganisasi';"><strong>Organisasi</strong></a>
            </li>
            <li class="nav-item" style="margin-right: 20px;">
                <a class="nav-link" id="tab-merchandise" onclick="window.location.href='/kelolaMerchandise';"><strong>Merchandise</strong></a>
            </li>
            <li class="nav-item" style="margin-right: 20px;">
                <a class="nav-link" id="tab-pegawai" onclick="window.location.href='/kelolaPegawai';"><strong>Pegawai</strong></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-jabatan" onclick="window.location.href='/kelolaPenitip';"><strong>Jabatan</strong></a>
            </li>
        </ul>
    </div>
    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <form class="search-container" method="GET" action="{{ route('kelolaPegawai') }}" style="display: flex; align-items: center; gap: 5px;">
                <input type="text" placeholder="Cari Pegawai" name="search" value="{{ request('search') }}" />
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
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahPegawai" style="width: 200px; height: 40px; color:white;">
                <strong><i class="fa-solid fa-plus" style="font-size: 18px;"></i> Tambah Pegawai</strong>
            </button>
        </div>
    </div>
    <div class="container text-center" style="margin-top: -20px;">
        <div class="row align-items-center fw-bold">
            <div class="col" style="margin-left:10px;">Nama</div>
            <div class="col" style="margin-left:70px;">No. Telp</div>
            <div class="col" style="margin-left:120px;">Email</div>
            <div class="col" style="margin-left:70px;">Jabatan</div>
            <div class="col" style="margin-left:70px;">Tanggal Lahir</div>
            <div class="col text-end pe-4">Edit</div>
        </div>
    </div>
    <div class="container-kolomPegawai py-2">
        <div class="container" style="font-size: 14px;">
            @foreach ($pegawai as $index => $org)
            <div class="row align-items-start mb-3 border-bottom pb-2">
                <div class="col d-flex align-items-start">
                    <span class="mt-2">{{ $org->nama_pegawai }}</span>
                </div>
                <div class="col d-flex align-items-start">
                    <span class="mt-2">{{ $org->telp_pegawai }}</span>
                </div>
                <div class="col d-flex align-items-start" style="margin-left:60px">
                    <span class="mt-2">{{ $org->email_pegawai }}</span>
                </div>
                @if ($org->id_jabatan == 1)
                    <div class="col d-flex align-items-start">
                        <span class="mt-2">Owner</span>
                    </div>
                @elseif ($org->id_jabatan == 2)
                    <div class="col d-flex align-items-start">
                        <span class="mt-2">CS</span>
                    </div>
                @elseif ($org->id_jabatan == 3)
                    <div class="col d-flex align-items-start">
                        <span class="mt-2">Admin</span>
                    </div>
                @elseif ($org->id_jabatan == 4)
                    <div class="col d-flex align-items-start">
                        <span class="mt-2">Pegawai Gudang</span>
                    </div>
                @elseif ($org->id_jabatan == 5)
                    <div class="col d-flex align-items-start">
                        <span class="mt-2">Hunter</span>
                    </div>
                @elseif ($org->id_jabatan == 6)
                    <div class="col d-flex align-items-start">
                        <span class="mt-2">Kurir</span>
                    </div>
                @elseif ($org->id_jabatan == 7)
                    <div class="col d-flex align-items-start">
                        <span class="mt-2">QC</span>
                    </div>
                @elseif ($org->id_jabatan == 8)
                    <div class="col d-flex align-items-start">
                        <span class="mt-2">pembeli</span>
                    </div>
                @elseif ($org->id_jabatan == 9)
                    <div class="col d-flex align-items-start">
                        <span class="mt-2">organisasi</span>
                    </div>
                @elseif ($org->id_jabatan == 10)
                    <div class="col d-flex align-items-start">
                        <span class="mt-2">penitip</span>
                    </div>
                @endif
                <div class="col d-flex align-items-start">
                    <span class="mt-2">{{ $org->tanggal_lahir }}</span>
                </div>
                <div class="col-auto d-flex align-items-start justify-content-end ms-auto" style="gap: 10px;">
                    <form id="deleteForm{{ $org->id_pegawai }}" action="{{ route('pegawai.destroy', $org->id_pegawai) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('{{ $org->id_pegawai }}')">
                            <i class="bi bi-trash3-fill"></i>
                        </button>
                    </form>
                    <button class="border-0 bg-transparent p-0" data-bs-toggle="modal" data-bs-target="#editPegawai{{ $index }}">
                        <i class="bi bi-pencil-square" style="font-size: 1.5rem; color: #016839"></i>
                    </button>
                </div>
            </div>
            <div class="modal fade" id="editPegawai{{ $index }}" tabindex="-1" aria-labelledby="editPegawai{{ $index }}Label" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 p-4">
                        <div class="modal-body">
                            <div style="display: flex; gap: 20px;">
                                <div style="border: 1px solid #ccc; width: 200px; text-align: center;">
                                    <img src="{{ asset('images/fotoprofil.png') }}" alt="Foto Profil" style="width: 150px; height: auto; margin: 20px auto 10px;" />
                                    <form id="resetForm{{ $org->id_pegawai }}" action="{{ route('pegawai.resetPassword', $org->id_pegawai) }}" method="POST">
                                        @csrf
                                        <button type="button" onclick="confirmReset('{{ $org->id_pegawai }}')" class="btn btn-outline-dark">
                                            <strong>Reset Password</strong>
                                        </button>
                                    </form>
                                    <small style="color: #555; font-size: 10px; display: block; margin-bottom: 10px;">
                                        Mereset password menjadi tanggal lahir dengan template <hr>  2025-12-31
                                    </small>
                                </div>
                                <div style="flex: 1;">
                                    <form id="editForm{{ $org->id_pegawai }}" action="{{ route('pegawai.update', $org->id_pegawai) }}" method="POST" onsubmit="event.preventDefault(); confirmEdit('{{ $org->id_pegawai }}')">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-2">
                                            <label class="form-label"><strong>Nama Pegawai</strong></label>
                                            <input type="text" 
                                                class="form-control @error('nama_pegawai') is-invalid @enderror" 
                                                name="nama_pegawai" 
                                                value="{{ old('nama_pegawai', $org->nama_pegawai) }}">
                                            @error('nama_pegawai')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="mb-2">
                                            <label class="form-label"><strong>No. Telp</strong></label>
                                            <input type="text" 
                                                class="form-control @error('telp_pegawai') is-invalid @enderror" 
                                                name="telp_pegawai" 
                                                value="{{ old('telp_pegawai', $org->telp_pegawai) }}">
                                            @error('telp_pegawai')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="mb-2">
                                            <label class="form-label"><strong>Email</strong></label>
                                            <input type="email" 
                                                class="form-control @error('email_pegawai') is-invalid @enderror" 
                                                name="email_pegawai" 
                                                value="{{ old('email_pegawai', $org->email_pegawai) }}">
                                            @error('email_pegawai')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><strong>Jabatan</strong></label>
                                            <select class="form-select @error('id_jabatan') is-invalid @enderror" name="id_jabatan">
                                                <option value="1" {{ old('id_jabatan', $org->id_jabatan) == 1 ? 'selected' : '' }}>Owner</option>
                                                <option value="2" {{ old('id_jabatan', $org->id_jabatan) == 2 ? 'selected' : '' }}>Customer Service</option>
                                                <option value="3" {{ old('id_jabatan', $org->id_jabatan) == 3 ? 'selected' : '' }}>Admin</option>
                                                <option value="4" {{ old('id_jabatan', $org->id_jabatan) == 4 ? 'selected' : '' }}>Pegawai Gudang</option>
                                                <option value="5" {{ old('id_jabatan', $org->id_jabatan) == 5 ? 'selected' : '' }}>Hunter</option>
                                                <option value="6" {{ old('id_jabatan', $org->id_jabatan) == 6 ? 'selected' : '' }}>Kurir</option>
                                                <option value="7" {{ old('id_jabatan', $org->id_jabatan) == 7 ? 'selected' : '' }}>Quality Control</option>
                                            </select>
                                            @error('id_jabatan')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="d-flex justify-content-between">
                                            <button type="submit" class="btn btn-success fw-bold px-4" style="background-color: #016839; color:white;">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        </div>
    </div>
    <!-- Modal Tambah Pegawai -->
    <div class="modal fade" id="modalTambahPegawai" tabindex="-1" aria-labelledby="modalTambahPegawaiLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 p-4">
                <div class="modal-body">
                    <div style="display: flex; gap: 20px;">
                        <div style="border: 1px solid #ccc; width: 200px; text-align: center;">
                            <img src="{{ asset('images/fotoprofil.png') }}" alt="Foto Profil" style="width: 150px; height: auto; margin: 20px auto 10px;" />
                            <button type="button" class="btn btn-outline-light" style="border: 2px solid #ccc; color: #000000; width: 150px; padding: 8px 0; margin: 10px auto;">
                            <strong>Pilih Foto</strong>
                            </button>
                            <small style="color: #555; font-size: 10px; display: block; margin-bottom: 10px;">
                            Besar file: maksimum 10 MB.<br>Ekstensi file: JPG, JPEG, PNG
                            </small>
                        </div>

                        <div style="flex: 1;">
                            <form id="tambahPegawaiForm" action="{{ route('pegawai.register') }}" method="POST" onsubmit="event.preventDefault(); confirmTambah();">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label"><strong>Nama Pegawai</strong></label>
                                <input type="text" class="form-control @error('nama_pegawai') is-invalid @enderror" name="nama_pegawai" value="{{ old('nama_pegawai') }}">
                                @error('nama_pegawai')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label class="form-label"><strong>No. Telp</strong></label>
                                <input type="text" class="form-control @error('telp_pegawai') is-invalid @enderror" name="telp_pegawai" value="{{ old('telp_pegawai') }}">
                                @error('telp_pegawai')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label class="form-label"><strong>Email</strong></label>
                                <input type="email" class="form-control @error('email_pegawai') is-invalid @enderror" name="email_pegawai" value="{{ old('email_pegawai') }}">
                                @error('email_pegawai')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label class="form-label"><strong>Password</strong></label>
                                <input type="password" class="form-control @error('password_pegawai') is-invalid @enderror" name="password_pegawai">
                                @error('password_pegawai')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-2">
                                <label class="form-label"><strong>Konfirmasi Password</strong></label>
                                <input type="password" class="form-control" name="password_pegawai_confirmation">
                            </div>
                            <div class="mb-2">
                                <label class="form-label"><strong>Tanggal Lahir</strong></label>
                                <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}">
                                @error('tanggal_lahir')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><strong>Jabatan</strong></label>
                                <select class="form-select @error('id_jabatan') is-invalid @enderror" name="id_jabatan">
                                <option value="">-- Pilih Jabatan --</option>
                                <option value="1">Owner</option>
                                <option value="2">Customer Service</option>
                                <option value="3">Admin</option>
                                <option value="4">Pegawai Gudang</option>
                                <option value="5">Hunter</option>
                                <option value="6">Kurir</option>
                                <option value="7">Quality Control</option>
                                </select>
                                @error('id_jabatan')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-success fw-bold px-4" style="background-color: #016839; color:white;">Tambah</button>
                            </div>
                            </form>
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
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  <script>
    function handleSearch(event) {
        event.preventDefault();
        const query = event.target.search.value;
        alert('Cari: ' + query); // Ganti ini sesuai kebutuhan
    }
    </script>
    <script>
        function toggleSelectAll() {
            const selectAllCheckbox = document.getElementById('selectAllCheckbox');
            const checkboxes = document.querySelectorAll('.form-check-input:not(#selectAllCheckbox)');
            
            checkboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
            });
        }
    </script>
    <script>
        // Mendapatkan path URL saat ini
        const path = window.location.pathname;

        // Logika tab aktif berdasarkan path
        if (path.includes("kelolaOrganisasi")) {
            document.getElementById("tab-organisasi").classList.add("active");
        } else if (path.includes("kelolaMerchandise")) {
            document.getElementById("tab-merchandise").classList.add("active");
        } else if (path.includes("kelolaPegawai")) {
            document.getElementById("tab-pegawai").classList.add("active");
        } else if (path.includes("kelolaJabatan")) {
            document.getElementById("tab-jabatan").classList.add("active");
        }
    </script>
    <script>
        function toggleSelectAll() {
            const isChecked = document.getElementById("selectAllCheckbox").checked;
            document.querySelectorAll('.pegawai-checkbox').forEach(cb => cb.checked = isChecked);
        }
    </script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Data pegawai ini akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#016839',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
            }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm' + id).submit();
            }
            });
        }
    </script>
    <script>
        function confirmEdit(id) {
            Swal.fire({
            title: 'Simpan Perubahan?',
            text: "Perubahan data pegawai akan disimpan.",
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#016839',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, simpan',
            cancelButtonText: 'Batal'
            }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('editForm' + id).submit();
            }
            });
        }
    </script>
    <script>
        function confirmTambah() {
            Swal.fire({
            title: 'Konfirmasi Tambah Pegawai',
            text: "Yakin ingin menambahkan pegawai ini?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#016839',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, tambahkan',
            cancelButtonText: 'Batal'
            }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('tambahPegawaiForm').submit();
            }
            });
        }
    </script>
    <script>
        function confirmReset(id) {
            Swal.fire({
            title: 'Yakin ingin reset password?',
            text: "Password akan diubah menjadi tanggal lahir pegawai.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#016839',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, reset',
            cancelButtonText: 'Batal'
            }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('resetForm' + id).submit();
            }
            });
        }
    </script>
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const tambahModal = new bootstrap.Modal(document.getElementById('modalTambahPegawai'));
                tambahModal.show();
            });
        </script>
    @endif
    @if (session('edit_modal_id'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalId = 'editPegawai{{ session('edit_modal_id') }}';
                const editModal = new bootstrap.Modal(document.getElementById(modalId));
                editModal.show();
            });
        </script>
    @endif
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
            });
        </script>
    @endif
</div>
</body>
</html>