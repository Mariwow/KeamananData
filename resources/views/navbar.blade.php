<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>navbar</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.0.0/dist/css/coreui.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <style>
    .logo {
      width: 75px;
      height: 35px;
    }
    .form-controlNav {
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
    .input-text{
      padding: 0px;
      width: 100%;
      align-items: center;
      display:flex;
    }
    nav{
      width: 100%;
      background-color: rgb(255, 255, 255);
      box-shadow: 0px 0px 3px black;
      display: grid;
      grid-template-columns: 1fr 3fr 1fr;
      height : 60px;
      position: fixed;
      z-index: 1000;
    }
    .navbar-profil {
      cursor: pointer;
      display: flex;
      align-items: center;
    }
    #refoModal {
      display: none;
      position: absolute;
      top: 100%;
      background-color: white;
      border-radius: 5px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      z-index: 1000;
      margin-top: 10px;
      right: 0;
      padding: 15px;
      box-sizing: border-box;
    }

    .refo-modal-content {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
    }

    .refo-left {
      width: 170px;
      align-items: center;
      display: flex;
      flex-direction: column;
    }

    .refo-right {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 10px;
      color: #016839; 
      cursor: pointer;
    }
    .log-out{
      background-color:rgb(219, 3, 3);
      color: white;
      border: none;
      padding: 10px 10px;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
      font-size: 10px;
    }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <nav>
    <div style="align-items: center; justify-content: center; display: flex; max-width: 300px;">
      <a href="{{ route('home') }}">
        <img src="{{ asset('images/logo.png') }}" alt="logo" class="logo" style="height: 40px;" />
      </a>
    </div>
    <div style="align-items: center; justify-content: space-between; display: flex; max-width: 800px;">
      <form class="input-text" role="search" method="GET" action="{{ route('home.search') }}">
        <i class="bi bi-search position-absolute" style="margin-left: 15px; color:#898989;"></i>
        <input class="form-controlNav"  placeholder="Apa yang kau mau..." aria-label="Search" type="search" name="q" placeholder="Search" value="{{ request('q') }}">
      </form>
    </div>

    @if (!session('id_pembeli') && !session('id_organisasi') && !session('id_penitip') && !session('id_pegawai'))
            <div class="d-flex align-items-center" style="margin-right: 100px;">
                <a href="{{ route('login') }}">
                    <button class="btn btn-outline-success me-2" style="width:120px;"></i><strong>LOGIN</strong></button>
                </a>
            </div>
    @elseif (session('id_jabatan') == 8)
      <div style="align-items: center; justify-content: center; display: flex; max-width: 300px; margin-left: 10px;">
        <a href="{{ route('barang.indexCart') }}" style="color: #003c1f; text-decoration: none;">
          <i class="bi bi-cart-fill me-4" style="font-size: 1.75rem; color: #003c1f; cursor: pointer"></i>
        </a>
        <div class="navbar-profil"id="refoContainer" style="position: relative;">
          <img src="{{ asset('images/profile.png') }}" alt="profile" class="rounded-circle" style="height: 44px; width: 44px;" onclick="toggleRefoModal()"/>
          <span class="fw-bold d-none d-sm-inline" id="refoName" style="cursor: pointer;" onclick="toggleRefoModal()">{{ session('nama_pembeli', 'Refo') }}</span>
          <!-- modal -->
          <div id="refoModal">
            <div class="refo-modal-content">
              <div class="refo-left">
                <h5 class="mb-2"><strong>Poin Pembeli 🪙</strong></h5>
                <h5 class="mb-2" style="color: #016839"><strong>{{ session('poin_pembeli', 'Refo') }}</strong></h5>
              </div>
              <div class="refo-right">
                <p onclick="window.location.href='{{ route('profile') }}';"><strong>Pengaturan</strong></p>
                <p  onclick="window.location.href='{{ route('pesanan') }}';"><strong>Pesanan</strong></p>
                <form id="logoutForm" method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="button" class="log-out" onclick="confirmLogout()">
                    Log out <i class="bi bi-box-arrow-right" style="color: white; font-weight: bold;"></i>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    
    @elseif (session('id_jabatan') == 3)
      <div class="d-flex align-items-center" style="margin-right: 100px;">
        <i class="bi bi-cart-fill me-4" style="font-size: 1.75rem; color: #003c1f;"></i>
        <div class="d-flex align-items-center gap-2" id="adminContainer" style="position: relative;">
          <img src="{{ asset('images/profile.png') }}" alt="profile" class="rounded-circle" style="height: 44px; width: 44px;" onclick="toggleAdminModal()" />
          <span class="fw-bold d-none d-sm-inline" id="adminName" style="cursor: pointer;" onclick="toggleAdminModal()">{{ session('nama_pegawai') }}</span>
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
                <form id="logoutForm" method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="button" class="log-out" onclick="confirmLogout()">
                    Log out <i class="bi bi-box-arrow-right" style="color: white; font-weight: bold;"></i>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    
    @elseif (session('id_jabatan') == 2)
      <div class="d-flex align-items-center" style="margin-right: 100px;">
        <i class="bi bi-cart-fill me-4" style="font-size: 1.75rem; color: #003c1f;"></i>
        <div class="d-flex align-items-center gap-2" id="CsContainer" style="position: relative;">
          <img src="{{ asset('images/profile.png') }}" alt="profile" class="rounded-circle" style="height: 44px; width: 44px;" onclick="toggleCsModal()" />
          <span class="fw-bold d-none d-sm-inline" id="CsName" style="cursor: pointer;" onclick="toggleCsModal()">{{ session('nama_pegawai') }}</span>
          <div id="CsModal" class="position-absolute top-100 start-0 p-3" style="z-index: 1050; display: none; width: 300px; margin-top: 10px; margin-left: -70px;">
            <div class="bg-white border rounded shadow p-3">
              <p style="color: #016839; cursor: pointer;" onclick="window.location.href='#';"><strong>Pengaturan</strong></p>
              <hr style="border: 1px solid #ccc; width: 100%; margin: 20px auto;">
              <p style="color: #016839; cursor: pointer;" onclick="window.location.href='/kelolaPenitip';"><strong>Kelola Penitip</strong></p>
              <hr style="border: 1px solid #ccc; width: 100%; margin: 20px auto;">
              <p style="color: #016839; cursor: pointer;" onclick="window.location.href='/';"><strong>Kelola Pesan</strong></p>
              <hr style="border: 1px solid #ccc; width: 100%; margin: 20px auto;">
              <p style="color: #016839; cursor: pointer;" onclick="window.location.href='/pembayaran';"><strong>Kelola Pembayaran</strong></p>
              <hr style="border: 1px solid #ccc; width: 100%; margin: 20px auto;">
              <p style="color: #016839; cursor: pointer;" onclick="window.location.href='/klaimMerchandise';"><strong>Klaim Merchandise</strong></p>
              <div class="d-flex justify-content-end">
                <form id="logoutForm" method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="button" class="log-out" onclick="confirmLogout()">
                    Log out <i class="bi bi-box-arrow-right" style="color: white; font-weight: bold;"></i>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    @elseif (session('id_jabatan') == 10)
      <div class="d-flex align-items-center" style="margin-right: 100px;">
        <i class="bi bi-cart-fill me-4" style="font-size: 1.75rem; color: #003c1f;"></i>
        <div class="d-flex align-items-center gap-2" id="penitipContainer" style="position: relative;">
          <img src="{{ asset('images/profile.png') }}" alt="profile" class="rounded-circle" style="height: 44px; width: 44px;" onclick="togglePenitipModal()" />
          <span class="fw-bold d-none d-sm-inline" id="penitipName" style="cursor: pointer;" onclick="togglePenitipModal()">{{ session('nama_penitip') }}</span>
          <div id="penitipModal" class="position-absolute top-100 start-0 p-3" style="z-index: 1050; display: none; width: 300px; margin-top: 10px; margin-left: -70px;">
            <div style="background: white; border: 1px solid #ccc; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 16px; display: flex; justify-content: space-between; align-items: flex-start; width: 300px; font-family: sans-serif;">
              <div>
                  <p style="margin: 0; font-weight: bold;">Poin Reward 🪙</p>
                  <p style="margin: 0; color: #016839; font-weight: bold;">{{ session('poin_penitip') }}</p>
                  <p style="margin: 16px 0 0 0; font-weight: bold;">Saldo 💸</p>
                  <p style="margin: 0; color: #016839; font-weight: bold;">Rp {{ session('saldo') }}</p>
              </div>
              <div style="border-left: 1px solid #ccc; padding-left: 12px;">
                  <p style="margin: 0 0 8px 0; color: #333; cursor: pointer;" onclick="window.location.href='/profilePenitip';">Profil</p>
                  <p style="margin: 0 0 8px 0; color: #333; cursor: pointer;" onclick="window.location.href='/penjualan';">Penjualan</p>
                  <p style="margin: 0 0 8px 0; color: #333; cursor: pointer;" onclick="window.location.href='/penarikan';">Penarikan</p>
                  <form id="logoutForm" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="button" class="log-out" onclick="confirmLogout()">
                      Log out <i class="bi bi-box-arrow-right" style="color: white; font-weight: bold;"></i>
                    </button>
                  </form>
            </div>
          </div>
        </div>
      </div>
    @elseif (session('id_jabatan') == 9)
      <div style="align-items: center; justify-content: center; display: flex; max-width: 300px; margin-left: 10px;">
        <i class="bi bi-cart-fill me-4" style="font-size: 1.75rem; color: #003c1f;"></i>
        <div class="navbar-profil"id="refoContainer" style="position: relative;">
          <img src="{{ asset('images/profile.png') }}" alt="profile" class="rounded-circle" style="height: 44px; width: 44px;" />
          <span class="fw-bold d-none d-sm-inline" id="refoName" style="cursor: pointer;">{{ session('nama_organisasi') }}</span>  
          <!-- modal -->
          <div id="refoModal">
            <div class="refo-modal-content">
              <div class="refo-right">
                <p onclick="window.location.href='{{ route('requestDonasi') }}';"><strong>Request Donasi</strong></p>
                <form id="logoutForm" method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="button" class="log-out" onclick="confirmLogout()">
                    Log out <i class="bi bi-box-arrow-right" style="color: white; font-weight: bold;"></i>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    @elseif (session('id_jabatan') == 1)
      <div style="align-items: center; justify-content: center; display: flex; max-width: 300px; margin-left: 10px;">
        <i class="bi bi-cart-fill me-4" style="font-size: 1.75rem; color: #003c1f;"></i>
        <div class="navbar-profil"id="refoContainer" style="position: relative;">
          <img src="{{ asset('images/profile.png') }}" alt="profile" class="rounded-circle" style="height: 44px; width: 44px;" />
          <span class="fw-bold d-none d-sm-inline" id="refoName" style="cursor: pointer;">{{ session('nama_pegawai') }}</span>  
          <!-- modal -->
          <div id="refoModal">
            <div class="refo-modal-content">
              <div class="refo-left">
                <p onclick="window.location.href='{{ route('laporan') }}';"><strong>Laporan</strong></p>
                <p onclick="window.location.href='{{ route('request') }}';"><strong>Request Donasi</strong></p>
                <p onclick="window.location.href='{{ route('donasi') }}';"><strong>Donasi</strong></p>
                <form id="logoutForm" method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="button" class="log-out" onclick="confirmLogout()">
                    Log out <i class="bi bi-box-arrow-right" style="color: white; font-weight: bold;"></i>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      @elseif (session('id_jabatan') == 4)
        <div style="align-items: center; justify-content: center; display: flex; max-width: 300px; margin-left: 10px;">
        <i class="bi bi-cart-fill me-4" style="font-size: 1.75rem; color: #003c1f;"></i>
        <div class="navbar-profil"id="refoContainer" style="position: relative;">
          <img src="{{ asset('images/profile.png') }}" alt="profile" class="rounded-circle" style="height: 44px; width: 44px;" />
          <span class="fw-bold d-none d-sm-inline" id="refoName" style="cursor: pointer;">{{ session('nama_pegawai') }}</span>  
          <!-- modal -->
          <div id="refoModal">
            <div class="refo-modal-content">
              <div class="refo-left">
                <p onclick="window.location.href='/penitipanBarang';"><strong>Kelola Barang</strong></p>
                <p onclick="window.location.href='/pengambilanBarang';"><strong>Pengambilan Barang</strong></p>
                <p onclick="window.location.href='/pengirimanBarang';"><strong>Pengiriman Barang</strong></p>
                <form id="logoutForm" method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="button" class="log-out" onclick="confirmLogout()">
                    Log out <i class="bi bi-box-arrow-right" style="color: white; font-weight: bold;"></i>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endif
    </nav>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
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
    function togglePenitipModal() {
      const modal = document.getElementById("penitipModal");
      modal.style.display = modal.style.display === "none" ? "block" : "none";
    }

    document.getElementById("penitipName").addEventListener("click", togglePenitipModal);

    // Optional: Click outside to close the modal
    document.addEventListener("click", function(event) {
      const container = document.getElementById("penitipContainer");
      const modal = document.getElementById("penitipModal");
      if (!container.contains(event.target)) {
        modal.style.display = "none";
      }
    });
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
    document.getElementById('showMoreBtn').addEventListener('click', function () {
      document.querySelectorAll('.hidden-group').forEach(function (el) {
        el.classList.remove('d-none');
      });
      this.style.display = 'none'; // Sembunyikan tombol setelah diklik
    });
  </script>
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
    function confirmLogout() {
      Swal.fire({
        title: 'Yakin ingin logout?',
        text: "Kamu akan keluar dari akun dan kembali ke halaman umum.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#016839',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, logout',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById('logoutForm').submit();
        }
      });
    }
  </script>
</html>