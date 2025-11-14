<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    .container-kelola1 {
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
    .container-kolomPenitip {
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
  <div class="container-kelola1" style="flex-direction: column; align-items: stretch; cursor:pointer;">
    <div>
      <ul class="nav nav-underline custom-tabs" style="margin-top: -30px; margin-left: -20px;">
          <li class="nav-item" style="margin-right: 20px;">
              <a class="nav-link" id="tab-penitip" onclick="window.location.href='/kelolaPenitip';"><strong>Penitip</strong></a>
          </li>
          <li class="nav-item" style="margin-right: 20px;">
              <a class="nav-link" id="tab-merchandise"><strong>Pesan</strong></a>
          </li>
          <li class="nav-item" style="margin-right: 20px;">
              <a class="nav-link" id="tab-pegawai" onclick="window.location.href='/pembayaran';"><strong>Pembayaran</strong></a>
          </li>
          <li class="nav-item" style="margin-right: 20px;">
              <a class="nav-link" id="tab-pegawai" onclick="window.location.href='/klaimMerchandise';"><strong>Klaim Merchandise</strong></a>
          </li>
        </ul>
    </div>
    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <form class="search-container" action="{{ route('penitip.index') }}" method="GET" style="display: flex; align-items: center; gap: 5px;">
                <input type="text" placeholder="Cari Penitip" name="search" />
                <button type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
            <button type="button" class="btn btn-outline-dark border" onclick="sortList()" style="width: 50px; margin-top: -20px">
                <i class="bi bi-sort-alpha-up" style="font-size: 20px"></i>
            </button>
        </div>
        <div style="display: flex; align-items: center; gap: 10px; margin-left: auto; margin-top: -20px">
            <div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index: 1050;">
                <div id="success-toast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3000">
                    <div class="d-flex">
                        <div class="toast-body">
                            Sukses! {{ session('success') }}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>

                <div id="error-toast" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3000">
                    <div class="d-flex">
                        <div class="toast-body">
                            Gagal! Terjadi kesalahan.
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-success" style="width: 200px; height: 40px;" data-bs-toggle="modal" data-bs-target="#modalTambahPenitip">
                <strong><i class="bi bi-plus-square-fill" style="font-size: 20px"></i> Tambah Penitip</strong>
            </button>
            <div class="modal fade" id="modalTambahPenitip" tabindex="-1" aria-labelledby="modalTambahPenitipLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content rounded-4 p-4">
                        <div class="modal-body">
                            <form id="tambahPenitipForm" action="{{ route('penitip.register') }}" method="POST" enctype="multipart/form-data" onsubmit="event.preventDefault(); confirmTambahPenitip();">
                            @csrf
                                <div style="display: flex; gap: 20px;">
                                    <!-- Kolom Foto -->
                                    <div style="border: 1px solid #ccc; width: 200px; text-align: center;">
                                        <img src="{{ asset('images/fotoprofil.png') }}" alt="Foto Profil" style="width: 150px; height: auto; margin: 20px auto 10px;" />
                                        <button type="button" class="btn btn-outline-light" style="border: 2px solid #ccc; color: #000000; width: 150px; padding: 8px 0; margin: 10px auto;">
                                            <strong>Pilih Foto</strong>
                                        </button>
                                        <small style="color: #555; font-size: 10px; display: block; margin-bottom: 10px;">
                                            Besar file: maksimum 10 MB.<br>Ekstensi file: JPG, JPEG, PNG
                                        </small>
                                    </div>
                                    <!-- Kolom Input -->
                                    <div style="flex: 1;">
                                        <div class="mb-2">
                                            <label class="form-label"><strong>Nama</strong></label>
                                            <input type="text" name="nama_penitip" class="form-control @error('nama_penitip') is-invalid @enderror" value="{{ old('nama_penitip') }}">
                                            @error('nama_penitip')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label"><strong>Email</strong></label>
                                            <input type="email" name="email_penitip" class="form-control @error('email_penitip') is-invalid @enderror" value="{{ old('email_penitip') }}">
                                            @error('email_penitip')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label"><strong>Password</strong></label>
                                            <input type="password" name="password_penitip" class="form-control @error('password_penitip') is-invalid @enderror">
                                            @error('password_penitip')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label"><strong>Konfirmasi Password</strong></label>
                                            <input type="password" name="password_penitip_confirmation" class="form-control">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label"><strong>Alamat</strong></label>
                                            <input type="text" name="alamat_penitip" class="form-control @error('alamat_penitip') is-invalid @enderror">
                                            @error('alamat_penitip')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label"><strong>No. Telp</strong></label>
                                            <input type="text" name="telp_penitip" class="form-control @error('telp_penitip') is-invalid @enderror" value="{{ old('telp_penitip') }}">
                                            @error('telp_penitip')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label"><strong>No. KTP</strong></label>
                                            <input type="text" name="no_ktp" class="form-control @error('no_ktp') is-invalid @enderror" value="{{ old('no_ktp') }}">
                                            @error('no_ktp')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label"><strong>Upload KTP</strong></label>
                                            <input class="form-control @error('foto_ktp') is-invalid @enderror" name="foto_ktp" type="file">
                                            @error('foto_ktp')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <button type="submit" class="btn btn-success fw-bold px-4" style="background-color: #016839;">Simpan</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container text-center" style="margin-top: -20px;">
        <div class="row align-items-start" style=" margin-right: 30px;">
            <div class="col">
                <strong>ID Penitip</strong>
            </div>
            <div class="col">
                <strong>Nama</strong>
            </div>
            <div class="col">
                <strong>Email</strong>
            </div>
            <div class="col">
                <strong>No.Telp</strong>
            </div>
            <div class="col">
                <strong>Rating</strong>
            </div>
            <div class="col-auto">
                <strong>Poin</strong>
            </div>
            <div class="col-auto">
                <strong>Action</strong>
            </div>
        </div>
    </div>
    <div class="container-kolomPenitip py-2">
        <div class="container" style="font-size: 14px;">
            @foreach ($penitipList as $index => $org)
            <div class="row align-items-start mb-3 border-bottom pb-2" style="margin-left: 20px">
                <div class="col d-flex align-items-start">
                    <span class="mt-2">{{ $org->id_penitip }}</span>
                </div>
                <div class="col d-flex align-items-start">
                    <span class="mt-2">{{ $org->nama_penitip }}</span>
                </div>
                <div class="col d-flex align-items-start">
                    <span class="mt-2">{{ $org['email_penitip'] }}</span>
                </div>
                <div class="col d-flex align-items-start" style="margin-left:120px">
                    <span class="mt-2">{{ $org['telp_penitip'] }}</span>
                </div>
                <div class="col d-flex align-items-start">
                    <span class="mt-2">{{ $org['rating_penitip'] ?? 0 }}</span>
                </div>
                <div class="col d-flex align-items-start">
                    <span class="mt-2">{{ $org['poin_penitip'] ?? 0 }}</span>
                </div>
                <div class="col-auto d-flex align-items-start justify-content-end ms-auto" style="gap: 10px;">
                    <form id="deletePenitipForm{{ $org->id_penitip }}" action="{{ route('penitip.delete', $org->id_penitip) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmDeletePenitip('{{ $org->id_penitip }}')">
                            <i class="bi bi-trash3-fill"></i>
                        </button>
                    </form>
                    <button class="border-0 bg-transparent p-0" data-bs-toggle="modal" data-bs-target="#editPenitip{{ $index }}">
                        <i class="bi bi-pencil-square" style="font-size: 1.5rem; color: #016839"></i>
                    </button>
                </div>
            </div>
            <div class="modal fade" id="editPenitip{{ $index }}" tabindex="-1" aria-labelledby="editPenitip{{ $index }}Label" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl">
                    <div class="modal-content rounded-4 p-4">
                        <form action="{{ route('penitip.update', $org['id_penitip']) }}" method="POST">
                            @csrf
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
                                            <label class="form-label"><strong>Nama Penitip</strong></label>
                                            <input type="text" name="nama_penitip" class="form-control" value="{{ old('nama', $org->nama_penitip) }}">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label"><strong>Email</strong></label>
                                            <input type="email" name="email_penitip" class="form-control" value="{{ old('email', $org->email_penitip) }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label"><strong>No. Telp</strong></label>
                                            <input type="text" name="telp_penitip" class="form-control" value="{{ old('telp', $org->telp_penitip) }}">
                                        </div>
                                        <div class="d-flex justify-content-between mt-3">
                                            <button type="reset" class="btn btn-secondary fw-bold px-4">Reset</button>
                                            <button type="submit" class="btn btn-success fw-bold px-4" style="background-color: #016839;">Simpan</button>
                                        </div>
                                    </div>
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
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  <script>
    function handleSearch(event) {
        event.preventDefault();
        const query = event.target.search.value;
        alert('Cari: ' + query); // Ganti ini sesuai kebutuhan
    }
    </script>
    <script>
        function toggleCsModal() {
        const modal = document.getElementById("CsModal");
        modal.style.display = modal.style.display === "none" ? "block" : "none";
        }

        document.getElementById("CsName").addEventListener("click", toggleCsModal);

        // Optional: Click outside to close the modal
        document.addEventListener("click", function(event) {
        const container = document.getElementById("CsContainer");
        const modal = document.getElementById("CsModal");
        if (!container.contains(event.target)) {
            modal.style.display = "none";
        }
        });
    </script>
    <script>
        function confirmDeletePenitip(id) {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data penitip ini akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#016839',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deletePenitipForm' + id).submit();
                }
            });
        }
    </script>
    @if ($errors->any())
    <script>
        var myModal = new bootstrap.Modal(document.getElementById('modalTambahPenitip'));
        myModal.show();
    </script>
    @endif
    <script>
        function confirmTambahPenitip() {
            Swal.fire({
                title: 'Konfirmasi Tambah Penitip',
                text: "Yakin ingin menambahkan penitip ini?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#016839',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, tambahkan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('tambahPenitipForm').submit();
                }
            });
        }
    </script>
    <script>
        // Mendapatkan path URL saat ini
        const path = window.location.pathname;

        // Logika tab aktif berdasarkan path
        if (path.includes("kelolaPenitip")) {
            document.getElementById("tab-penitip").classList.add("active");
        } else if (path.includes("kelolaMerchandise")) {
            document.getElementById("tab-merchandise").classList.add("active");
        } else if (path.includes("kelolaPegawai")) {
            document.getElementById("tab-pegawai").classList.add("active");
        } else if (path.includes("kelolaJabatan")) {
            document.getElementById("tab-jabatan").classList.add("active");
        }
    </script>
    <script>
        if (window.location.search.includes('search=')) {
            if (performance.navigation.type === 1) {
                // Ini reload
                window.location.href = window.location.pathname;
            }
        }
    </script>
    @if (session('success'))
    <script>
        var toast = new bootstrap.Toast(document.getElementById('success-toast'));
        toast.show();
    </script>
    @endif
    @if ($errors->any())
    <script>
        var toast = new bootstrap.Toast(document.getElementById('error-toast'));
        toast.show();
    </script>
    @endif
</div>
</body>
