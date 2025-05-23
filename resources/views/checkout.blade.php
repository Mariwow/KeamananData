<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>checkout</title>
  <style>
    .contaier-checkout {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 80px 100px 0px 100px;
      border-radius: 10px;
    }
  </style>
</head>
<body>
  @include('navbar')
  <div class ="container-checkout">
    @php
        $cart = session('cart', []);
        $selectedItems = session('checkout_items', []);
    @endphp

    @foreach($checkoutItems as $item)
      <div>
        <p>{{ $item['nama_barang'] }}</p>
        <p>Rp{{ number_format($item['harga_barang'], 0, ',', '.') }}</p>
    </div>
    @endforeach

    
@forelse($checkoutItems as $id => $item)
  <div>
    <strong>{{ $item['nama_barang'] }}</strong><br>
    <span>Rp{{ number_format($item['harga_barang'], 0, ',', '.') }}</span>
  </div>
@empty
  <p>Tidak ada barang yang dipilih untuk checkout.</p>
@endforelse
  </div>
  
  
</body>
</html>