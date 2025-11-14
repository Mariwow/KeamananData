<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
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
    .penitip-item {
      font-weight: bold;
      margin-bottom: 10px;
    }
    .container-checkout-menu{
      bottom: 0;
      left: 0;
      width: 100%;
      background-color: white;
      box-shadow: 0 -3px 12px rgba(0, 0, 0, 0.1);
      padding: 80px 100px 0px 100px;
      display: flex;
      flex-direction: column;
      gap: 16px;
      margin-top: 100px;
      width: 100%;
      max-width: 1200px;
    }
    .container-shipping{
      display: grid;
      grid-template-columns: 3fr 1fr 1fr;
      align-items: center;
      justify-content: space-between;
      padding-bottom : 15px;
    }
    .container-address{
      display: grid;
      grid-template-columns: 1fr 1fr;
      align-items: center;
      justify-content: space-between;
      padding-bottom : 15px;
    }
    .container-checkout-menu .btn-success {
      width: 100%;
      font-weight: bold;
      font-size: 16px;
      padding: 12px;
      border-radius: 8px;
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
      <div class="checkout-item">
        <img style="height: 70px;" src="{{ asset('gambarBarang/' . ($item['foto_barang'] ?? 'default.png')) }}">
        <div>
          <strong>{{ $item['nama_barang'] }}</strong><br>
          <p>{{ $item['nama_penitip'] }}</p>
        <span style="font-weight: bold; color: #016839;">Rp{{ number_format($item['harga_barang'], 0, ',', '.') }}</span>
        </div>
      </div>
    @empty
      <p>Tidak ada barang yang dipilih untuk checkout.</p>
    @endforelse



  <div class="container-checkout-menu">
    <form action="{{ route('Transaksi_penjualan.store') }}" method="POST">
    @csrf
      <div class="container-shipping">
        <strong>Opsi Pengiriman</strong>
        <div>
          <input type="radio" name="pengiriman" value="Ambil Sendiri" checked>
          <label for="ambil-sendiri">Ambil Sendiri</label>
        </div>
        <div>
          <input type="radio" name="pengiriman" value="antar kurir">
          <label for="jasa-pengiriman">Kurir</label>
        </div>
      </div>
    <div class="container-address">
      <strong>Pilih Alamat</strong>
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
      <strong>Jumlah Poin Anda</strong>
      <p style="font-size: 18px; color: #016839; margin-bottom: 15px ;">
        <strong id="currentPoinText">{{ $pembeli->poin_pembeli }}</strong>
      </p>
      <div class="container-poin-exchange">
        <strong>Jumlah Poin yang ingin ditukar</strong>
        <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 15px;">
            <input type="number" name="poin" id="poinInput"
                  max="{{ $pembeli->poin_pembeli }}" min="0"
                  class="form-control" style="max-width: 100px;" value="0">
            <button type="button" class="btn btn-outline-success btn-sm" id="useAllPoin">
                Gunakan Semua
            </button>
        </div>
      </div>
    </div>
    <div class="container-price">
      <strong>Total Harga</strong>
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
        if (pengiriman === 'antar kurir' && totalBarang < 1500000) {
            ongkir = 100000;
        }

        const maxPoinBerdasarkanHarga = Math.floor(totalBarang / 100);
        const poinLimit = Math.min(maxPoin, maxPoinBerdasarkanHarga);

        // Hitung potongan poin
        let poin = parseInt(poinInput.value) || 0;
        poin = Math.max(0, Math.min(poin, maxPoin));
        document.getElementById('currentPoinText').textContent = maxPoin - poin;
        poinInput.value = poin;
        let potongan = poin * 100;

        // Hitung total
        
        const totalSetelah = Math.max(0, totalBarang - potongan);
        const totalHarga = totalSetelah + ongkir;


        // Tampilkan
        priceElement.textContent = 'Rp' + totalHarga.toLocaleString('id-ID');

        // Simpan ke hidden input
        ongkirHidden.value = ongkir;
        totalHargaHidden.value = totalHarga;
        totalSetelahHidden.value = totalSetelah;
        potonganPoinHidden.value = potongan;
        totalBarangHidden.value = totalBarang; 

        // Enable/disable alamat
        alamatSelect.disabled = pengiriman !== 'antar kurir';
        if (pengiriman !== 'antar kurir') {
            alamatSelect.selectedIndex = 0;
        } else {
            // otomatis pilih alamat pertama yang tersedia (indeks pertama setelah placeholder)
            const firstOptionIndex = Array.from(alamatSelect.options).findIndex(opt => opt.value !== "");
            if (firstOptionIndex > 0) {
                alamatSelect.selectedIndex = firstOptionIndex;
            }
        }
    }

    // Event listeners
    pengirimanRadios.forEach(radio => radio.addEventListener('change', updateHarga));
    poinInput.addEventListener('input', updateHarga);
    useAllBtn.addEventListener('click', () => {
    poinInput.value = Math.min(maxPoin, Math.floor(totalBarang / 100));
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  @if (session('success_checkout'))
    let timerInterval;
    Swal.fire({
      icon: 'success',
      title: 'Pesanan Berhasil Dibuat!',
      html: `
        Silakan lakukan pembayaran dalam waktu <b><span id="countdown">60</span></b> detik.`,
      timer: 60000,
      timerProgressBar: true,
      confirmButtonText: 'Bayar Sekarang',
      confirmButtonColor: '#016839',
      didOpen: () => {
        const countdownEl = Swal.getHtmlContainer().querySelector('#countdown');
        let secondsLeft = 60;
        timerInterval = setInterval(() => {
          secondsLeft--;
          countdownEl.textContent = secondsLeft;
        }, 1000);
      },
      willClose: () => {
        clearInterval(timerInterval);
      }
    }).then(() => {
      window.location.href = '/pembayaran'; // Ganti ke route pembayaran aslimu
    });
  @endif
</script>


</body>
</html>