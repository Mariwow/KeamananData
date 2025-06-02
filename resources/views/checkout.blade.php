<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>checkout</title>
  <style>
    .container-checkout {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 80px 200px 0px 100px;
      border-radius: 10px;
      flex-direction: column;
    }
    .checkout-item{
      display: grid;
      grid-template-columns: 1fr 3fr 1fr;
      align-items: center;
      justify-content: space-between;
      width: 100%;
      width-max:500px;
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
    .penitip-item {
      font-weight: bold;
      margin-bottom: 10px;
    }
    .container-checkout-menu{

    }
  </style>
</head>
<body>
  @include('navbar')
  <div class ="container-checkout">
  @php
    $total = 0;
    foreach ($checkoutItems as $item) {
          $total += $item['harga_barang'];
      }
      $ongkir = 0;
      if ($total < 1500000) {
          $ongkir = 100000;
      }
  @endphp

    @forelse($checkoutItems as $id => $item)
    <div class="penitip-item">
      <strong>{{ $item['nama_penitip'] }}</strong>
    </div>
      <div class="checkout-item">
        <img style="height: 70px;" src="{{ asset('gambarBarang/' . ($item['foto_barang'] ?? 'default.png')) }}">
        <div>
          <strong>{{ $item['nama_barang'] }}</strong><br>
        <span>Rp{{ number_format($item['harga_barang'], 0, ',', '.') }}</span>
        </div>
      </div>
    @empty
      <p>Tidak ada barang yang dipilih untuk checkout.</p>
    @endforelse
  </div>
  <div class="container-checkout-menu">
    <form action="{{ route('Transaksi_penjualan.store') }}" method="POST">
    @csrf
      <div class="container-shipping">
      <p>Opsi Pengiriman</p>
      <div class="container-shipping-option">
          <input type="radio" name="pengiriman" value="Ambil Sendiri">
          <label for="ambil-sendiri">Ambil Sendiri</label>
          <input type="radio" name="pengiriman" value="Kurir">
          <label for="jasa-pengiriman">Kurir</label>
      </div>
    </div>
    <div class="container-address">
      <p>Pilih Alamat</p>
      <select name="id_alamat" class="form-select" id="alamatSelect" disabled>
          <option value="" selected>-</option>
          @forelse ($alamatList as $alamat)
              <option value="{{ $alamat->id_alamat }}">{{ $alamat->alamat }}</option>
          @empty
              <option disabled>Tidak ada alamat yang mengandung "Yogyakarta"</option>
          @endforelse
      </select>
    </div>
    <div class="container-poin" >
      <p>Jumlah Poin Anda</p>
       <p style="font-size: 18px; color: #016839; margin: 4px 0;"><strong>{{ $pembeli->poin_pembeli }}</strong></p>
      <div class="container-poin-exchange">
        <p>Jumlah Poin yang ingin ditukar</p>
        <div style="display: flex; gap: 8px; align-items: center;">
            <input type="number" name="poin" id="poinInput"
                  max="{{ $pembeli->poin_pembeli }}" min="0"
                  class="form-control" style="max-width: 100px;">
            <button type="button" class="btn btn-outline-success btn-sm" id="useAllPoin">
                Gunakan Semua
            </button>
        </div>
      </div>
    </div>
    <div class="container-price">
      <p>Total Harga</p>
      <p class="price">Rp{{ number_format($total, 0, ',', '.') }}</p>
    </div>
    <div>
      <p>Poin yang akan didapatkan: <strong id="poinDapatText">0</strong></p>
    </div>
      <input type="hidden" name="ongkir" id="ongkirHidden">
      <input type="hidden" name="total_barang" id="totalBarangHidden">
      <input type="hidden" name="total_harga" id="totalHargaHidden">
      <input type="hidden" name="total_setelah_poin" id="totalSetelahHidden">
      <input type="hidden" name="poin_input" id="potonganPoinHidden">
    <button type="submit" class="btn btn-success" style="color:white;">Buat Pesanan</button>
    </form>
  </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const poinInput = document.getElementById('poinInput');
    const useAllBtn = document.getElementById('useAllPoin');
    const pengirimanRadios = document.querySelectorAll('input[name="pengiriman"]');
    const alamatSelect = document.getElementById('alamatSelect');
    const priceElement = document.querySelector('.price');

    const ongkirHidden = document.getElementById('ongkirHidden');
    const totalHargaHidden = document.getElementById('totalHargaHidden');
    const totalSetelahHidden = document.getElementById('totalSetelahHidden');
    const potonganPoinHidden = document.getElementById('potonganPoinHidden');

    const maxPoin = {{ $pembeli->poin_pembeli }};
    const totalBarang = {{ $total }}; // harga barang dari controller (tanpa ongkir)

    function updateHarga() {
        const pengiriman = document.querySelector('input[name="pengiriman"]:checked')?.value;

        // Hitung ongkir dinamis
        let ongkir = 0;
        if (pengiriman === 'Kurir' && totalBarang < 1500000) {
            ongkir = 100000;
        }

        // Hitung potongan poin
        let poin = parseInt(poinInput.value) || 0;
        poin = Math.max(0, Math.min(poin, maxPoin));
        let potongan = poin * 100;

        // Hitung total
        const totalHarga = totalBarang + ongkir;
        const totalSetelah = Math.max(0, totalHarga - potongan);

        // Tampilkan
        priceElement.textContent = 'Rp' + totalSetelah.toLocaleString('id-ID');

        // Simpan ke hidden input
        ongkirHidden.value = ongkir;
        totalHargaHidden.value = totalHarga;
        totalSetelahHidden.value = totalSetelah;
        potonganPoinHidden.value = potongan;
        totalBarangHidden.value = totalBarang; 

        // Enable/disable alamat
        alamatSelect.disabled = pengiriman !== 'Kurir';
        if (pengiriman !== 'Kurir') alamatSelect.selectedIndex = 0;
    }

    // Event listeners
    pengirimanRadios.forEach(radio => radio.addEventListener('change', updateHarga));
    poinInput.addEventListener('input', updateHarga);
    useAllBtn.addEventListener('click', () => {
        poinInput.value = maxPoin;
        updateHarga();
    });

    // Jalankan saat awal
    updateHarga();
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const totalBarang = {{ $total }}; 
    const poinDapatText = document.getElementById('poinDapatText');
    const poinDapatHidden = document.getElementById('poinDapatHidden');

    function hitungPoin(totalBarang) {
        let poin = Math.floor(totalBarang / 10000); // 1 poin tiap 10rb

        if (totalBarang > 500000) {
            const bonus = Math.floor(poin * 0.2); // bonus 20%
            poin += bonus;
        }

        return poin;
    }

    const poin = hitungPoin(totalBarang);
    poinDapatText.textContent = poin;
    poinDapatHidden.value = poin;
});
</script>




</body>
</html>