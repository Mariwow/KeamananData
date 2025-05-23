<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Keranjang</title>
  
  <style>
    td{
      margin-top: 100px;
    }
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
        <div>
          <strong>{{ $item['nama_barang'] }}</strong><br>
          <p class="price">Rp{{ number_format($item['harga_barang'], 0, ',', '.') }}</p>
        </div>

        <!-- Tombol Hapus -->
        <div>
          <button type="submit" form="form-hapus-{{ $id }}" class="btn btn-outline-danger">
            <i class="bi bi-trash"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- FORM HAPUS (di luar keranjang-item untuk menghindari nesting) -->
  @endforeach

  <!-- Tombol Checkout (di luar foreach, masih dalam form utama) -->
  <div class="checkout-bar d-flex justify-content-between align-items-center">
    <div>
      <strong>Total:</strong> <span id="total-harga">Rp0</span>
    </div>
    <button type="submit" class="btn btn-success" style="color:white;">Checkout</button>
  </div>
</form>
  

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

 
</body>
</html>