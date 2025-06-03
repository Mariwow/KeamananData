<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Keranjang</title>
  
  <style>
    .container-keranjang {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 80px 100px 0px 100px;
      border-radius: 10px;
    }

    .keranjang-item {
      display: grid;
      grid-template-columns: 1fr 1fr 3fr 1fr;
      align-items: center;
      justify-content: space-between;
      width: 100%;
      width-max: 600px;
      box-shadow: 0 5px 10px rgba(0,0,0,0.1);
      padding: 20px;
    }
    .price{
      font-weight: bold;
      color:  #016839;
    }
    .checkout-bar {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background-color: white;
      padding: 15px 20px;
      box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
      z-index: 999;
    }
    .checkout-bar{
      display: grid;
      justify-content: space-between;
      align-items: center;
      grid-template-columns: 8fr 1fr 1fr;
      padding: 20px 100px 20px 100px;
      font-size: 20px;
    }
  </style>
</head>
<body>
 @include('navbar')

<form method="POST" action="{{ route('Transaksi_penjualan.checkout') }}">
  @csrf

  @foreach($cart as $id => $item)
    <div class="container-keranjang">
      <div class="keranjang-item">
        <!-- Checkbox -->
        <input type="checkbox" class="item-check" name="checkout_items[]" value="{{ $id }}"
               data-harga="{{ $item['harga_barang'] }}"
               style="transform: scale(1.5); margin-right: 10px;">

        <!-- Gambar -->
        <img src="{{ asset('gambarBarang/' . ($item['foto_barang'] ?? 'default.png')) }}"
             alt="Foto barang"
             style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px;">

        <!-- Detail Barang -->
        <div >
          <strong>{{ $item['nama_barang'] }}</strong><br>
          <p style="margin: 0px;">{{ $item['nama_penitip'] }}</p>
          <p class="price" style="font-size: 20px;">Rp{{ number_format($item['harga_barang'], 0, ',', '.') }}</p>
        </div>
      </div>
    </div>

    <!-- FORM HAPUS (di luar keranjang-item untuk menghindari nesting) -->
  @endforeach

  <!-- Tombol Checkout (di luar foreach, masih dalam form utama) -->
  <div class="checkout-bar">
    <div>
      <strong>Total:</strong> <span id="total-harga">Rp0</span>
    </div>
    
  </form>
  <form id="deleteItemsForm" method="POST" action="{{ route('cart.massRemove') }}">
    @csrf
    <input type="hidden" name="delete_ids" id="delete_ids_input">
    <button type="button" class="btn btn-outline-danger"  data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" style="margin-left: 50px;">
      <i class="bi bi-trash"></i>
    </button>
  </form> <button type="submit" class="btn btn-success" style="color:white; ">Checkout</button> 
  </div>

  <!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmDeleteModalLabel">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        Apakah Anda yakin ingin menghapus barang-barang yang dipilih dari keranjang?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-danger" id="confirmDeleteBtn" style="color: white;">Hapus</button>
      </div>
    </div>
  </div>
</div>
  
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const checkboxes = document.querySelectorAll('.item-check');
      const totalHargaSpan = document.getElementById('total-harga');

      function updateTotal() {
        let total = 0;
        checkboxes.forEach(cb => {
          if (cb.checked) {
            total += parseInt(cb.dataset.harga);
          }
        });
        totalHargaSpan.textContent = 'Rp' + total.toLocaleString('id-ID');
      }

      checkboxes.forEach(cb => cb.addEventListener('change', updateTotal));
    });
  </script>

  <script>
  document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.item-check');
    const deleteForm = document.getElementById('deleteItemsForm');
    const deleteInput = document.getElementById('delete_ids_input');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

    // Saat klik tombol konfirmasi di modal
    confirmDeleteBtn.addEventListener('click', function () {
      const selected = Array.from(checkboxes)
        .filter(cb => cb.checked)
        .map(cb => cb.value);

      if (selected.length === 0) {
        alert("Pilih minimal 1 barang untuk dihapus.");
        return;
      }

      deleteInput.value = selected.join(',');
      deleteForm.submit();
    });
  });
</script>

</body>
</html>