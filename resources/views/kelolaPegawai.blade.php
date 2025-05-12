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
            <form class="search-container" onsubmit="return handleSearch(event)" style="display: flex; align-items: center; gap: 5px;">
                <input type="text" placeholder="Cari Pegawai" name="search" />
                <button type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
            <button type="button" class="btn btn-outline-dark border" onclick="sortList()" style="width: 50px; margin-top: -20px">
                <i class="bi bi-sort-alpha-up" style="font-size: 20px"></i>
            </button>
        </div>
        <div style="display: flex; align-items: center; gap: 10px; margin-left: auto; margin-top: -20px">
            <button type="button" class="btn btn-danger" style="width: 100px; height: 40px; color:white;"><strong>Hapus</strong></button>
            <button type="button" class="btn btn-success" style="width: 200px; height: 40px; color:white;">
                <strong><i class="fa-solid fa-plus" style="font-size: 18x"></i> Tambah Pegawai</strong>
            </button>
        </div>
    </div>
    <div class="container text-center" style="margin-top: -20px;">
        <div class="row align-items-start" style=" margin-right: 30px;">
            <div class="col">
                <input id="selectAllCheckbox" class="form-check-input" style="border: 1px solid; margin-right: 5px;" type="checkbox" aria-label="Checkbox for following text input" onclick="toggleSelectAll()">
                Pilih Semua
            </div>
            <div class="col">
                <strong>Nama</strong>
            </div>
            <div class="col">
                <strong>No. Telp</strong>
            </div>
            <div class="col">
                <strong>Email</strong>
            </div>
            <div class="col">
                <strong>Jabatan</strong>
            </div>
            <div class="col-auto">
                <strong>Edit</strong>
            </div>
        </div>
    </div>
    @php
        $pegawaiList = [
            [
                'nama' => 'Raka',
                'telp' => '081234567777',
                'email' => 'rakaowner@gmail.com',
                'jabatan' => 'Owner',
                'foto' => 'images/profile.png'
            ],
            [
                'nama' => 'Raka',
                'telp' => '081234567777',
                'email' => 'rakaowner@gmail.com',
                'jabatan' => 'Owner',
                'foto' => 'images/profile.png'
            ],
            [
                'nama' => 'Raka',
                'telp' => '081234567777',
                'email' => 'rakaowner@gmail.com',
                'jabatan' => 'Owner',
                'foto' => 'images/profile.png'
            ],
        ];
    @endphp
    <div class="container-kolomPegawai py-2">
        <div class="container" style="font-size: 14px;">
            @foreach ($pegawaiList as $index => $org)
            <div class="row align-items-start mb-3 border-bottom pb-2" style="margin-left: 20px">
                <div class="col d-flex align-items-start">
                    <input class="form-check-input" style="border: 1px solid; margin-left: 35px; margin-right: 30px; margin-top: 20px;" type="checkbox">
                    <img src="{{ asset($org['foto']) }}" alt="profile" class="rounded-circle" style="height: 44px; width: 44px;" />
                </div>
                <div class="col d-flex align-items-start">
                    <span class="mt-2">{{ $org['nama'] }}</span>
                </div>
                <div class="col d-flex align-items-start">
                    <span class="mt-2">{{ $org['telp'] }}</span>
                </div>
                <div class="col d-flex align-items-start" style="margin-left:120px">
                    <span class="mt-2">{{ $org['email'] }}</span>
                </div>
                <div class="col d-flex align-items-start">
                    <span class="mt-2">{{ $org['jabatan'] }}</span>
                </div>
                <div class="col-auto d-flex align-items-start justify-content-end ms-auto">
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
                                    <button type="button" class="btn btn-outline-light" style="border: 2px solid #ccc; color: #000000; width: 150px; padding: 8px 0; margin: 10px auto;">
                                        <strong>Pilih Foto</strong>
                                    </button>
                                    <small style="color: #555; font-size: 10px; display: block; margin-bottom: 10px;">
                                        Besar file: maksimum 10 MB.<br>Ekstensi file: JPG, JPEG, PNG
                                    </small>
                                </div>
                                <div style="flex: 1;">
                                    <div class="mb-2">
                                        <label class="form-label"><strong>Nama Pegawai</strong></label>
                                        <input type="text" class="form-control" value="{{ $org['nama'] }}" style="margin-top: 2px">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label"><strong>No. Telp</strong></label>
                                        <input type="text" class="form-control" value="{{ $org['telp'] }}" style="margin-top: 2px">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label"><strong>Email</strong></label>
                                        <input type="email" class="form-control" value="{{ $org['email'] }}" style="margin-top: 2px">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><strong>Jabatan</strong></label>
                                        <select class="form-select" name="jabatan" style="margin-top: 2px; border: 1px solid">
                                            <option value="owner" {{ $org['jabatan'] == 'owner' ? 'selected' : '' }}>Owner</option>
                                            <option value="cs" {{ $org['jabatan'] == 'cs' ? 'selected' : '' }}>Customer Service</option>
                                            <option value="pegawai gudang" {{ $org['jabatan'] == 'pegawai gudang' ? 'selected' : '' }}>Pegawai Gudang</option>
                                            <option value="hunter" {{ $org['jabatan'] == 'hunter' ? 'selected' : '' }}>Hunter</option>
                                            <option value="qc" {{ $org['jabatan'] == 'qc' ? 'selected' : '' }}>Quality Control</option>
                                            <option value="kurir" {{ $org['jabatan'] == 'kurir' ? 'selected' : '' }}>Kurir</option>
                                            <option value="admin" {{ $org['jabatan'] == 'admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-danger me-2" style="width: 100px;"><strong>Hapus</strong></button>
                                        <button type="button" class="btn btn-success fw-bold px-4" style="background-color: #016839;">Simpan</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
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
</div>
</body>
</html>