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
      <form class="input-text" role="search">
        <i class="bi bi-search position-absolute" style="margin-left: 15px; color:#898989;"></i>
        <input class="form-controlNav"  placeholder="Apa yang kau mau..." aria-label="Search">
      </form>
    </div>

    <div style="align-items: center; justify-content: center; display: flex; max-width: 300px; margin-left: 10px;">
      <i class="bi bi-cart-fill me-4" style="font-size: 1.75rem; color: #003c1f;"></i>
      <div class="navbar-profil"id="refoContainer" style="position: relative;">
        <img src="{{ asset('images/profile.png') }}" alt="profile" class="rounded-circle" style="height: 44px; width: 44px;" />
        <span class="fw-bold d-none d-sm-inline" id="refoName" style="cursor: pointer;">{{ session('nama_pembeli', 'Refo') }}</span>
        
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
              <button class="log-out" onclick="toggleRefoModal()">Log out <i class="bi bi-box-arrow-right" style="color: white; font-weight: bold;"></i></button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </nav>

</body>
<script>
    function toggleRefoModal() {
      const modal = document.getElementById("refoModal");
      modal.style.display = modal.style.display === "none" ? "block" : "none";
    }

    document.getElementById("refoContainer").addEventListener("click", toggleRefoModal);

    // Optional: Click outside to close the modal
    document.addEventListener("click", function(event) {
      const container = document.getElementById("refoContainer");
      const modal = document.getElementById("refoModal");
      if (!container.contains(event.target)) {
        modal.style.display = "none";
      }
    });
  </script>
</html>