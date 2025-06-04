<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pesanan Page</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.0.0/dist/css/coreui.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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
    .container-poin {
      background: FFFFFF;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 40px;
      margin: 30px 0px 0px 50px;
      width: 200px;
      height:200px;
    }
    .container-pesanan {
      background: #FFFFFF;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 10px;
      border: 1px solid #ccc;
      margin: 30px 0px 10px 20px;
      height: auto;
      width: 1200px;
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
      width: 600px;
      padding: 6px 12px;
      font-size: 1rem;
      line-height: 1.5;
      border-radius: 0.375rem;
    }

    .btn-status {
        background-color: white;
        color: #555;
        border: 1px solid #ccc;
        border-radius: 10px;
        padding: 6px 18px;
        font-size: 14px;
        margin-right: 6px;
        transition: all 0.3s ease;
    }

    .btn-status:hover {
        background-color: #e6f2ec;
        color: #016839;
        border-color: #016839;
    }

    .btn-status.active {
        background-color: #e6f2ec;
        color: #016839;
        border: 1px solid #016839;
    }

    .fox{
        width: 250px;
    }
    main{
        margin-top: 40px;
    }

        .star {
            font-size: 24px;
            color: #ccc;
            cursor: pointer;
        }
        .star.filled {
            color: orange;
        }

    </style>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    @include('navbar')
    <main></main>
    <div class="backgroundHome">
        <div style="display: flex; gap: 20px;">
            <div class="container-poin" style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; height: 200px; border: 1px solid #ccc; padding: 10px; box-sizing: border-box;">
                <p style="font-size: 18px; margin: 0;"><strong>Poin Pembeli</strong></p>
                <p style="font-size: 18px; color: #016839; margin: 4px 0;"><strong>{{ session('poin_pembeli', '0') }}</strong></p>
                <p style="font-size: 10px; text-align: center; margin: 0;"><strong>Unduh aplikasi untuk menukarkan poin dengan merchandise menarik!</strong></p>
            </div>
            <div class="container-pesanan" style=" justify-content: center; align-items: center; display: flex; flex-direction: column; gap: 6px; padding: 10px; box-sizing: border-box; margin-left: 20px; align-items: flex-start;">
                <ul class="nav nav-underline" style="margin-left: 50px; display: flex; gap: 30px;">
                    <li class="nav-item">
                    <a class="nav-link" style="color: #016839;" href="{{ route('profile') }}"><strong>Profile</strong></a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" style="color: #016839;" href="{{ route('alamat') }}"><strong>Alamat</strong></a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link active" style="color: #016839;" href="{{ route('pesanan') }}"><strong>Pesanan</strong></a>
                    </li>
                </ul>
                <hr style="border: 2px solid; width: 100%; margin-top: 10px;">
                <div class="w-100 d-flex justify-content-start px-4">
                    <form class="d-flex align-items-center position-relative me-3" style="width: 100%;" role="search">
                        <i class="bi bi-search position-absolute" style="left: 10px; color: gray;"></i>
                        <input class="form-control custom-search-input ps-5" type="search" placeholder="Cari Pesanan" aria-label="CariPesanan" style="width: 2000px;">
                    </form>
                </div>
               @php
                    $grouped = $transaksis->groupBy(function ($item) {
                        return optional($item->detail_transaksi->first())->nota_transaksi;
                    });
                @endphp
                @if ($grouped->isEmpty())
                    <div class="d-flex justify-content-center align-items-center" style="height: 300px; margin-left: 400px;">
                        <div class="text-center">
                            <h5 class="mt-3 text-muted">Anda belum memiliki transaksi apapun</h5>
                        </div>
                    </div>
                @else
                    @foreach ($grouped as $nota => $transaksiGroup)
                        @php
                            $transaksi = $transaksiGroup->first();
                            $details = $transaksi->detail_transaksi;
                        @endphp
                        <div class="mt-4 mx-4 border rounded" style="background-color: #fff; border: 1px solid #ccc; width: 1130px;">
                            <div class="d-flex align-items-center mb-2 position-relative">
                                    <span class="badge position-absolute top-50 start-50 translate-middle 
                                        @if($transaksi->status_transaksi == 'berhasil') 
                                            bg-success 
                                        @elseif($transaksi->status_transaksi == 'diproses') 
                                            bg-warning 
                                        @elseif($transaksi->status_transaksi == 'disiapkan') 
                                            bg-success
                                        @elseif($transaksi->status_transaksi == 'gagal') 
                                            bg-danger 
                                        @elseif($transaksi->status_transaksi == 'belum dibayar') 
                                            bg-danger 
                                        @endif" style="width: 100%; height: 30px;">
                                        {{ $transaksi->status_transaksi }}
                                    </span>
                                </div>
                            <div class="d-flex flex-column p-3">
                                {{-- Tanggal Lunas dan Nomor Nota --}}
                                <div class="d-flex align-items-center mb-2 position-relative">
                                    <small class="text-muted me-2">{{ \Carbon\Carbon::parse($transaksi->tgl_lunas)->format('d/m/Y') }} || </small>
                                    <small class="text-muted ms-1">nomor nota : {{ $nota }}</small>
                                </div>

                                {{-- Pesan jika gagal --}}
                                @if($transaksi->status_transaksi == 'gagal')
                                    <div class="text-danger fw-bold mt-1">Anda Gagal Melakukan Pembayaran</div>
                                @endif
                            </div>
                            <div class="d-flex justify-content-between p-3">
                                <!-- Daftar Produk -->
                                <div class="flex-grow-1">
                                    @foreach ($details as $detail)
                                    <div class="border-bottom pb-2 mb-2">
                                        <div style="float: right; margin-right: 30px;">
                                            @if($transaksi->status_transaksi === 'berhasil' && $detail->barang->rating_barang == null)
                                                <button class="btn btn-success"
                                                    data-bs-toggle="modal" 
                                                    data-barang="{{ $detail->barang->nama_barang }}"
                                                data-penitip="{{ $detail->barang->penitip->nama_penitip }}"
                                                    data-harga="{{ $detail->barang->harga_barang }}"
                                                    data-gambar="{{ asset('gambarBarang/' . optional($detail->barang->images->first())->directory) }}"
                                                    data-id-barang="{{ $detail->barang->id_barang }}"
                                                    data-id-transaksi="{{ $transaksi->id_transaksi }}"
                                                    data-bs-target="#beriPenilaian" style="color:white;">
                                                    Beri Penilaian
                                                </button>
                                            @endif
                                        </div>
                                        <div class="d-flex">
                                            <img src="{{ asset('gambarBarang/' . optional($detail->barang->images->first())->directory) }}" alt="jaket" class="me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                            <div>
                                                <div><strong>{{ $detail->barang->nama_barang }}</strong></div>
                                                <div class="text-muted small">{{ $detail->barang->penitip->nama_penitip }}</div>
                                                <div class="fw-bold" style="color: #016839;"> Rp {{ number_format($detail->barang->harga_barang, 0, '.', '.') }}</div>
                                            </div>
                                        </div>
                                    </div>   
    
                                    @endforeach

                                    {{-- Metode Pengiriman dan Ongkir ditampilkan SEKALI di bawah daftar barang --}}
                                    <div class="mt-2">
                                        <div class="text-muted small"><strong>Metode Pengiriman: </strong>{{ $transaksi->metode_pengiriman }}</div>
                                        <div class="text-muted small"><strong>Ongkos Kirim: </strong>Rp {{ number_format($transaksi->ongkos_kirim, 0, '.', '.') }}</div>
                                    </div>
                                </div>

                                <!-- Total Belanja -->
                                <div class="d-flex flex-column justify-content-center align-items-center text-center" style="min-width: 200px;">
                                    <div class="fw-bold text-end">Total Belanja</div>
                                    <div class="fw-bold fs-5 text-end" style="color: #016839;">Rp {{ number_format($transaksi->total_harga, 0, '.', '.') }}</div>
                                </div>
                            </div>

                            @if($transaksi->status_transaksi == 'belum dibayar')
                                <div class="d-flex justify-content-end me-5">
                                    @php
                                        $barangList = $details->map(function($d) {
                                            return $d->barang->nama_barang;
                                        })->toArray();
                                    @endphp
                                    
                                    <button
                                        class="btn btn-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#buktiTransferModal"
                                        data-nota="{{ $nota }}"
                                        data-barang='@json($barangList)'
                                        data-total="{{ $transaksi->total_setelah_poin }}"
                                        data-transaksi="{{ $detail->id_transaksi }}">Kirim Bukti Transfer
                                    </button>
                                    <button class="btn btn-secondary ms-2" data-bs-toggle="modal" data-bs-target="#panduanPembayaran">Panduan Pembayaran</button>
                                </div>
                            @endif

                            <!-- Tombol Aksi -->
                            @if ($transaksi->status_transaksi !== 'gagal')
                                <div class="align-items-center mb-2 mt-3">
                                    <div class="d-flex justify-content-end gap-2">
                                        @if ($transaksi->metode_pengiriman === 'ambil sendiri' && $transaksi->status_transaksi === 'berhasil')
                                            <button class="btn fw-bold px-4" style="border: 1px solid #016839; color: #016839;" data-bs-toggle="modal" data-bs-target="#unduhNota">
                                                Unduh Nota
                                            </button>
                                            <button class="btn fw-bold px-4" style="background-color: #016839; color: #fff;">
                                                Beri Penilaian
                                            </button>
                                        @elseif ($transaksi->metode_pengiriman === 'antar kurir' && in_array($transaksi->status_transaksi, ['berhasil', 'disiapkan']))
                                            <button class="btn fw-bold px-5" style="border: 1px solid #016839; color: #016839;" data-bs-toggle="modal" data-bs-target="#unduhNota">
                                                Unduh Nota
                                            </button>
                                        @endif
                                    </div>
                                </div>
                                @if($transaksi->status_transaksi === 'belum dibayar')
                                   <p style="font-weight: bold; margin-left: 15px;">Batas Pembayaran: <span id="timer-{{ $transaksi->id_transaksi }}" style="color: red;"></span></p>
                                   <span id="status-transaksi-{{ $transaksi->id_transaksi }}" class="d-none">
                                    {{ $transaksi->status_transaksi }}
                                </span>
                                @endif
                            @endif
                        </div>
                    @endforeach 
                   
                @endif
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
            document.querySelectorAll('.btn-status').forEach(button => {
                button.addEventListener('click', () => { document.querySelectorAll('.btn-status').forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                });
            });
        </script>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="buktiTransferModal" tabindex="-1" aria-labelledby="buktiTransferLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-4" style="border-radius: 20px;">
                <div class="d-flex justify-content-between align-items-start">
                    <h5 class="fw-bold">Kirim Bukti Transfer</h5>
                    <i type="button" class="fa-solid fa-rectangle-xmark rounded ms-auto" data-bs-dismiss="modal" aria-label="Close" style="color: #016839; font-size: 2.5rem; cursor: pointer;"></i>
                </div>
                <hr />
                <div>
                    <p class="mb-1"><strong>Pesanan anda :</strong></p>
                    <p id="modalNota" class="text-muted"></p>
                    <div id="modalBarang" class="mb-2"></div>
                    <p class="mb-1"><strong>Total :</strong> <span id="modalTotal" class="text-success fw-bold"></span></p>

                    <!-- Form -->
                    <form id="buktiForm" action="" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id_transaksi" id="idTransaksi">
                        <div class="mb-3">
                            <label class="form-label fw-bold" for="uploadBukti">Pilih file</label>
                            <input class="form-control2" type="file" id="uploadBukti" name="bukti_transfer" />
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn fw-bold" style="background-color: #016839; color: white; border-radius: 12px;">Simpan</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="panduanPembayaran" tabindex="-1" aria-labelledby="panduanPembayaran" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content p-4" style="border-radius: 20px;">
                <div class="d-flex justify-content-between align-items-start">
                    <p class="text-dark" style="font-size: 20px;">
                        <strong>
                        Panduan Pembayaran <br>
                        Pembayaran melalui ATM dan m-banking dapat dilakukan melalui Bank Mandiri, Bank BNI, Bank BRI dan
                        Bank CIMB Niaga di seluruh Indonesia
                        <br></strong><br>
                        1. Silahkan melakukan transfer pada bank ACB dengan nomor rekening 6485433350 atas nama Raka
                        Pratama
                        <br>
                        2. Setelah melakukan pembayaran pembeli dapat mengirimkan bukti transfer pada tombol kirim bukti
                        transfer pada bagian kanan pesanan untuk bukti transfer berupa foto (.jpg .png .jpeg)
                        <br>
                        3. Pembeli dapat memberikan pesan yang bersifat opsional
                    </p>
                    <i type="button" class="fa-solid fa-rectangle-xmark rounded ms-auto" data-bs-dismiss="modal" aria-label="Close" style="color: #016839; font-size: 2.5rem; cursor: pointer;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="unduhNota" tabindex="-1" aria-labelledby="unduhNota" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content p-4" style="border-radius: 20px;">
                <div class="d-flex flex-column align-items-center">
                    <p class="text-dark" style="font-size: 20px;">
                        <strong>
                        Nota Berhasil diunduh
                        </strong>
                    </p>
                    <img src="{{ asset('images/maskot-shadow 1.png') }}" class="fox py-3">
                    <button class="btn fw-bold py-2 text-white" style="font-size: 20px; background-color:#016839; color: #016839; width: 200px;" data-bs-dismiss="modal" aria-label="Close">
                        OKE
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Penilaian -->
    <div class="modal fade" id="beriPenilaian" tabindex="-1" aria-labelledby="beriPenilaian" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form method="POST" id="formRating" action="">
                @csrf
                @method('PUT') {{-- karena kita update data --}}
                <div class="modal-content p-4" style="border-radius: 20px;">
                    <div class="d-flex align-items-center mb-2">
                        <span class="me-2" style="font-size: 20px; color: black;"><strong>Beri Penilaian</strong></span>
                        <i type="button" class="fa-solid fa-rectangle-xmark rounded ms-auto" data-bs-dismiss="modal" aria-label="Close" style="color: #016839; font-size: 2.5rem; cursor: pointer;"></i>
                    </div>
                    <div class="d-flex justify-content-between">
                        <!-- Daftar Produk -->
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center border-bottom pb-2 mb-2">
                                <img id="gambarBarang" src="" class="me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                <div>
                                    <div><strong id="namaBarang">Barang: </strong></div>
                                    <div class="text-muted small" id="namaPenitip">Penitip: </div>
                                    <div class="fw-bold" style="color: #016839;" id="hargaBarang">Harga: </div>
                                </div>
                            </div>
                        </div>

                         <div class="d-flex flex-column justify-content-center align-items-center text-center" style="min-width: 200px;">
                        <div class="fw-bold text-end">Rating</div>
                        <div class="d-flex rating">
                            <span class="fa fa-star star" data-value="1"></span>
                            <span class="fa fa-star star" data-value="2"></span>
                            <span class="fa fa-star star" data-value="3"></span>
                            <span class="fa fa-star star" data-value="4"></span>
                            <span class="fa fa-star star" data-value="5"></span>
                        </div>
                        <input type="hidden" name="rating" id="ratingValue">
                        <input type="hidden" name="id_transaksi" id="idTransaksi">
                        <input type="hidden" name="id_barang" id="idBarang">
                    </div>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-2 mt-3">
                    <button type="submit" class="btn fw-bold py-2 text-white" style="font-size: 20px; background-color:#016839; width: 200px;" id="submitRating" aria-label="Close">
                        Simpan
                    </button>
                </div>
            </div>
            </form>
        </div>
    </div>



    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const stars = document.querySelectorAll('.star');
            const ratingInput = document.getElementById('ratingValue');

            stars.forEach((star, index) => {
                star.addEventListener('click', () => {
                    const rating = index + 1;
                    ratingInput.value = rating;

                    stars.forEach((s, i) => {
                        s.classList.toggle('filled', i < rating);
                    });
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('buktiTransferModal');

            if (!modal) return;

            modal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;

                const nota = button.getAttribute('data-nota');
                const barangJSON = button.getAttribute('data-barang');
                const total = parseInt(button.getAttribute('data-total'));
                const idTransaksi = button.getAttribute('data-transaksi');

                // Set isi nota dan total
                document.getElementById('modalNota').textContent = nota;
                document.getElementById('modalTotal').textContent = total.toLocaleString('id-ID', {
                    style: 'currency',
                    currency: 'IDR'
                });
                document.getElementById('idTransaksi').value = idTransaksi;

                // Render semua barang sebagai list bold
                const barangContainer = document.getElementById('modalBarang');
                barangContainer.innerHTML = ''; // Kosongkan isi sebelumnya

                try {
                    const barangList = JSON.parse(barangJSON || '[]');
                    barangList.forEach(namaBarang => {
                        const item = document.createElement('div');
                        item.innerHTML = `<strong>${namaBarang}</strong>`;
                        barangContainer.appendChild(item);
                    });
                } catch (e) {
                    barangContainer.innerHTML = '<span class="text-danger">Gagal memuat daftar barang.</span>';
                }

                // (Optional) jika kamu pakai <form id="buktiForm">, set action-nya
                const form = document.getElementById('buktiForm');
                if (form) {
                    form.action = `/transaksi/${idTransaksi}/upload-bukti`;
                }
                form.addEventListener('submit', function (e) {
                    if (!form.action) {
                        e.preventDefault();
                        alert('Form belum siap! Harap buka modal dengan benar.');
                    }
                });
            });
        });
    </script>
    
<script>
document.addEventListener("DOMContentLoaded", function () {
    @foreach ($transaksis as $transaksi)
        const statusElem{{ $transaksi->id_transaksi }} = document.getElementById("status-transaksi-{{ $transaksi->id_transaksi }}");
        const currentStatus{{ $transaksi->id_transaksi }} = statusElem{{ $transaksi->id_transaksi }}?.textContent?.trim();

        // Lanjutkan hanya jika status awal adalah "belum dibayar"
        @if($transaksi->status_transaksi === 'belum dibayar')
            if (currentStatus{{ $transaksi->id_transaksi }} !== 'belum dibayar') return;

            const deadline{{ $transaksi->id_transaksi }} = new Date("{{ $transaksi->tanggal_pesan }}").getTime() + 60000;
            const timerElement{{ $transaksi->id_transaksi }} = document.getElementById("timer-{{ $transaksi->id_transaksi }}");

            const countdown{{ $transaksi->id_transaksi }} = setInterval(function () {
                const now = new Date().getTime();
                const distance = deadline{{ $transaksi->id_transaksi }} - now;

                if (distance < 0) {
                    clearInterval(countdown{{ $transaksi->id_transaksi }});

                    // ❗ cek ulang status saat terakhir
                    const latestStatus = statusElem{{ $transaksi->id_transaksi }}?.textContent?.trim();
                    if (latestStatus !== 'belum dibayar') {
                        console.log("Lewat timeout tapi status sudah berubah, tidak update.");
                        return;
                    }

                    timerElement{{ $transaksi->id_transaksi }}.innerHTML = "❌ Waktu habis";

                    fetch("{{ url('/transaksi/expire/' . $transaksi->id_transaksi) }}", {
                        method: "PATCH",
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    }).then(response => {
                        if (response.ok) {
                            console.log("Status updated.");
                            location.reload();
                        } else {
                            console.error("Failed to update.");
                        }
                    });
                } else {
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                    timerElement{{ $transaksi->id_transaksi }}.innerHTML = minutes + "m " + seconds + "s ";
                }
            }, 1000);
        @endif
    @endforeach
});

</script>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('beriPenilaian');

        modal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const idTransaksi = button.getAttribute('data-id-transaksi');
            const barang = button.getAttribute('data-barang');
            const idBarang = button.getAttribute('data-id-barang');
            const penitip = button.getAttribute('data-penitip');
            const harga = button.getAttribute('data-harga');

            // Set data isi konten modal
            modal.querySelector('#gambarBarang').src = button.getAttribute('data-gambar') || '{{ asset('images/default-image.png') }}';
            modal.querySelector('#namaBarang').textContent = 'Barang: ' + barang;
            modal.querySelector('#idTransaksi').value = idTransaksi;
            modal.querySelector('#namaPenitip').textContent = 'Penitip: ' + penitip;
            modal.querySelector('#hargaBarang').textContent = 'Harga: ' + parseInt(harga).toLocaleString('id-ID', {
                style: 'currency',
                currency: 'IDR'
            });
            modal.querySelector('#idBarang').value = idBarang;

            // 🚀 Set action form dinamis berdasarkan idBarang
            const form = document.getElementById('formRating');
            form.action = `/barang/${idBarang}/rating`;
        });

        // ⭐️ Rating star click handler
        const stars = document.querySelectorAll('.star');
        const ratingInput = document.getElementById('ratingValue');
        stars.forEach((star, index) => {
            star.addEventListener('click', () => {
                const rating = index + 1;
                ratingInput.value = rating;
                stars.forEach((s, i) => s.classList.toggle('filled', i < rating));
            });
        });

        // 🧪 Validasi dan debug rating
        document.getElementById('submitRating').addEventListener('click', (e) => {
            const rating = document.getElementById('ratingValue').value;
            const idBarang = document.getElementById('idBarang').value;

            if (!rating) {
                e.preventDefault();
                alert('Silakan pilih rating terlebih dahulu.');
                return;
            }

            console.log('Rating:', rating);
            console.log('ID Barang:', idBarang);
        });
    });
</script>

</body>
</html>