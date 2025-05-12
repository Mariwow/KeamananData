<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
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
      background: FFFFFF;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      align-items: center;
      gap: 10px;
      border: 1px solid #ccc;
      margin: 30px 0px 25px 20px;
      min-height: 500px;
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
                <p style="font-size: 18px; color: #016839; margin: 4px 0;"><strong>2000</strong></p>
                <p style="font-size: 10px; text-align: center; margin: 0;"><strong>Unduh aplikasi untuk menukarkan poin dengan merchandise menarik!</strong></p>
            </div>
            <div class="container-pesanan" style="display: flex; flex-direction: column;gap: 6px; padding: 10px; box-sizing: border-box; margin-left: 20px;">
                <ul class="nav nav-underline">
                    <li class="nav-item">
                        <a class="nav-link" style="color: #016839;" href="{{ route('profile') }}"><strong>Profile</strong></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="color: #016839;" href="{{ route('alamat') }}"><strong>Alamat</strong></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" style="color: #016839;" aria-current="page" href="{{ route('pesanan') }}"><strong>Pesanan</strong></a>
                    </li>
                </ul>
                <hr style="border: 2px solid #; width: 100%; margin-top: 10px;">
                <div class="w-100 d-flex justify-content-start px-4">
                    <form class="d-flex align-items-center position-relative me-3" style="width: 100%;" role="search">
                        <i class="bi bi-search position-absolute" style="left: 10px; color: gray;"></i>
                        <input class="form-control custom-search-input ps-5" type="search" placeholder="Cari Pesanan" aria-label="CariPesanan" style="width: 2000px;">
                    </form>
                </div>
                <div class="status-filter px-4 mt-3">
                    <div class="d-flex flex-wrap gap-2">
                        <label class="fw-bold me-2 mt-1">Status</label>
                        <button type="button" class="btn btn-status active">Semua</button>
                        <button type="button" class="btn btn-status">Belum dibayar</button>
                        <button type="button" class="btn btn-status">Diproses</button>
                        <button type="button" class="btn btn-status">Dikirim</button>
                        <button type="button" class="btn btn-status">Siap Diambil</button>
                        <button type="button" class="btn btn-status">Gagal</button>
                        <button type="button" class="btn btn-status">Selesai</button>
                    </div>
                </div>

                <div class="mt-4 mx-4 p-3 border rounded w-100" style="background-color: #fff; border: 1px solid #ccc;">
                    <div class="d-flex align-items-center mb-2">
                        <small class="text-muted me-2">29/04/2025</small>
                        <span class="badge bg-danger me-2">Gagal</span>
                        <small class="text-muted me-2">25.04.19</small>
                    </div>
                    <div class="border border-danger p-2 rounded bg-white m-2">
                        <strong>Digagalkan CS karena anda tidak mengirimkan bukti transfer dalam kurun waktu yang ditentukan</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <!-- Daftar Produk -->
                        <div class="flex-grow-1">
                            <!-- Produk 1 -->
                            <div class="d-flex align-items-center border-bottom pb-2 mb-2">
                                <img src="{{ asset('images/jaketBayi.png') }}" alt="jaket" class="me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                <div>
                                    <div><strong>Jaket Bayi MnH</strong></div>
                                    <div class="text-muted small">Ibu Suryati</div>
                                    <div class="fw-bold" style="color: #016839;">Rp 200.000</div>
                                </div>
                            </div>

                            <!-- Produk 2 -->
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('images/teddy.png') }}" alt="boneka" class="me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                <div>
                                    <div><strong>Boneka Teddy</strong></div>
                                    <div class="text-muted small">Ibu Suryati</div>
                                    <div class="fw-bold" style="color: #016839;">Rp 200.000</div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Belanja -->
                        <div class="d-flex flex-column justify-content-center align-items-center text-center" style="min-width: 200px;">
                            <div class="fw-bold text-end">Total Belanja</div>
                            <div class="fw-bold fs-5 text-end" style="color: #016839;">Rp 500.000</div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 mx-4 p-3 border rounded w-100" style="background-color: #fff; border: 1px solid #ccc;">
                    <div class="d-flex align-items-center mb-2">
                        <small class="text-muted me-2">29/04/2025</small>
                        <span class="badge bg-warning me-2">Diproses</span>
                        <small class="text-muted me-2">25.04.19</small>
                    </div>
                    <div class="border border-warning p-2 rounded bg-white m-2">
                        <strong>Bukti transfer masih ditinjau oleh CS</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <!-- Daftar Produk -->
                        <div class="flex-grow-1">
                            <!-- Produk 1 -->
                            <div class="d-flex align-items-center border-bottom pb-2 mb-2">
                                <img src="{{ asset('images/jaketBayi.png') }}" alt="jaket" class="me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                <div>
                                    <div><strong>Jaket Bayi MnH</strong></div>
                                    <div class="text-muted small">Ibu Suryati</div>
                                    <div class="fw-bold" style="color: #016839;">Rp 200.000</div>
                                </div>
                            </div>

                            <!-- Produk 2 -->
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('images/teddy.png') }}" alt="boneka" class="me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                <div>
                                    <div><strong>Boneka Teddy</strong></div>
                                    <div class="text-muted small">Ibu Suryati</div>
                                    <div class="fw-bold style=" style="color: #016839;">Rp 200.000</div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Belanja -->
                        <div class="d-flex flex-column justify-content-center align-items-center text-center" style="min-width: 200px;">
                            <div class="fw-bold text-end">Total Belanja</div>
                            <div class="fw-bold fs-5 text-end" style="color: #016839;">Rp 500.000</div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 mx-4 p-3 border rounded w-100" style="background-color: #fff; border: 1px solid #ccc;">
                    <div class="d-flex align-items-center mb-2">
                        <small class="text-muted me-2">29/04/2025</small>
                        <span class="badge bg-danger me-2">Belum dibayar</span>
                        <small class="text-muted me-2">25.04.19</small>
                    </div>
                    <div class="d-flex justify-content-between">
                        <!-- Daftar Produk -->
                        <div class="flex-grow-1">
                            <!-- Produk 1 -->
                            <div class="d-flex align-items-center border-bottom pb-2 mb-2">
                                <img src="{{ asset('images/jaketBayi.png') }}" alt="jaket" class="me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                <div>
                                    <div><strong>Jaket Bayi MnH</strong></div>
                                    <div class="text-muted small">Ibu Suryati</div>
                                    <div class="fw-bold" style="color: #016839;">Rp 200.000</div>
                                </div>
                            </div>

                            <!-- Produk 2 -->
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('images/teddy.png') }}" alt="boneka" class="me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                <div>
                                    <div><strong>Boneka Teddy</strong></div>
                                    <div class="text-muted small">Ibu Suryati</div>
                                    <div class="fw-bold" style="color: #016839;">Rp 200.000</div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Belanja -->
                        <div class="d-flex flex-column justify-content-center align-items-center text-center" style="min-width: 200px;">
                            <div class="fw-bold text-end">Total Belanja</div>
                            <div class="fw-bold fs-5 text-end" style="color: #016839;">Rp 500.000</div>
                        </div>
                    </div>
                    <!-- Total + Countdown -->
                    <div class="d-flex justify-content-between align-items-center mb-2 mt-3">
                        <div>
                            <div><strong>Batas upload bukti transfer:</strong> <span class="text-danger fw-bold">14:59</span></div>
                            <a href="#" class="d-block text-success small mt-1" data-bs-toggle="modal" data-bs-target="#panduanPembayaran"><i class="bi bi-info-circle-fill"  style="color: #016839;"></i> Panduan pembayaran</a>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-danger fw-bold px-4 text-white" data-bs-toggle="modal" data-bs-target="#buktiTransferModal">
                                Kirim bukti transfer
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-4 mx-4 p-3 border rounded w-100" style="background-color: #fff; border: 1px solid #ccc;">
                    <div class="d-flex align-items-center mb-2">
                        <small class="text-muted me-2">29/04/2025</small>
                        <span class="badge me-2" style="background-color: #016839;">Dikirim</span>
                        <small class="text-muted me-2">25.04.19</small>
                    </div>
                    <div class="d-flex justify-content-between">
                        <!-- Daftar Produk -->
                        <div class="flex-grow-1">
                            <!-- Produk 1 -->
                            <div class="d-flex align-items-center border-bottom pb-2 mb-2">
                                <img src="{{ asset('images/jaketBayi.png') }}" alt="jaket" class="me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                <div>
                                    <div><strong>Jaket Bayi MnH</strong></div>
                                    <div class="text-muted small">Ibu Suryati</div>
                                    <div class="fw-bold" style="color: #016839;">Rp 200.000</div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Belanja -->
                        <div class="d-flex flex-column justify-content-center align-items-center text-center" style="min-width: 200px;">
                            <div class="fw-bold text-end">Total Belanja</div>
                            <div class="fw-bold fs-5 text-end" style="color: #016839;">Rp 500.000</div>
                        </div>
                    </div>
                    <!-- Total + Countdown -->
                    <div class="align-items-center mb-2 mt-3">
                        <div class="d-flex justify-content-end">
                            <button class="btn fw-bold px-5" style="border: 1px solid #016839; color: #016839;" data-bs-toggle="modal" data-bs-target="#unduhNota">
                                Unduh Nota
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-4 mx-4 p-3 border rounded w-100" style="background-color: #fff; border: 1px solid #ccc;">
                    <div class="d-flex align-items-center mb-2">
                        <small class="text-muted me-2">29/04/2025</small>
                        <span class="badge me-2" style="background-color: #016839;">Selesai</span>
                        <small class="text-muted me-2">25.04.19</small>
                    </div>
                    <div class="d-flex justify-content-between">
                        <!-- Daftar Produk -->
                        <div class="flex-grow-1">
                            <!-- Produk 1 -->
                            <div class="d-flex align-items-center border-bottom pb-2 mb-2">
                                <img src="{{ asset('images/jaketBayi.png') }}" alt="jaket" class="me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                <div>
                                    <div><strong>Jaket Bayi MnH</strong></div>
                                    <div class="text-muted small">Ibu Suryati</div>
                                    <div class="fw-bold" style="color: #016839;">Rp 200.000</div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Belanja -->
                        <div class="d-flex flex-column justify-content-center align-items-center text-center" style="min-width: 200px;">
                            <div class="fw-bold text-end">Total Belanja</div>
                            <div class="fw-bold fs-5 text-end" style="color: #016839;">Rp 500.000</div>
                        </div>
                    </div>
                    <!-- Total + Countdown -->
                    <div class="d-flex flex-row-reverse align-items-center mb-2 mt-3">
                        <div class="p-2">
                            <button class="btn fw-bold px-4 text-white" style="background-color:#016839; color: #016839;" data-bs-toggle="modal" data-bs-target="#beriPenilaian">
                                Beri Penilaian
                            </button>
                        </div>
                        <div>
                            <button class="btn fw-bold px-5" style="border: 1px solid #016839; color: #016839;" data-bs-toggle="modal" data-bs-target="#unduhNota">
                                Unduh Nota
                            </button>
                        </div>
                    </div>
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
                    <p class="text-muted mb-0">Jaket Bayi MnH</p>
                    <p class="text-muted">Boneka Teddy</p>
                    <p class="mb-1"><strong>Total :</strong> <span class="text-success fw-bold">Rp 500.000</span></p>
                    <p class="text-danger fw-semibold" style="font-size: 14px;">
                    Mohon periksa kembali pesanan anda sebelum mengirim bukti transfer
                    </p>
                    <div class="mb-3">
                        <label class="form-label fw-bold" for="uploadBukti">Pilih file</label>
                        <input class="form-control2" type="file" id="uploadBukti" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" for="catatan">Catatan (optional) :</label>
                        <textarea class="form-control2" id="catatan" rows="3"></textarea>
                    </div>
                    <div class="d-grid">
                        <button class="btn fw-bold" style="background-color: #016839; color: white; border-radius: 12px;">Simpan</button>
                    </div>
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
                        <br>
                        1. Silahkan melakukan transfer pada bank ACB dengan nomor rekening 6485433350 atas nama Raka
                        Pratama
                        <br>
                        2. Setelah melakukan pembayaran pembeli dapat mengirimkan bukti transfer pada tombol kirim bukti
                        transfer pada bagian kanan pesanan untuk bukti transfer berupa foto (.jpg .png .jpeg)
                        <br>
                        3. Pembeli dapat memberikan pesan yang bersifat opsional
                        </strong>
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

    <!-- Modal -->
    <div class="modal fade" id="beriPenilaian" tabindex="-1" aria-labelledby="beriPenilaian" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content p-4" style="border-radius: 20px;">
                <div class="d-flex align-items-center mb-2">
                    <span class="me-2" style="font-size: 20px; color: black;"><strong>Beri Penilaian</strong></span>
                    <i type="button" class="fa-solid fa-rectangle-xmark rounded ms-auto" data-bs-dismiss="modal" aria-label="Close" style="color: #016839; font-size: 2.5rem; cursor: pointer;"></i>
                </div>
                <div class="d-flex justify-content-between">
                    <!-- Daftar Produk -->
                    <div class="flex-grow-1">
                        <!-- Produk 1 -->
                        <div class="d-flex align-items-center border-bottom pb-2 mb-2">
                            <img src="{{ asset('images/jaketBayi.png') }}" alt="jaket" class="me-3" style="width: 60px; height: 60px; object-fit: cover;">
                            <div>
                                <div><strong>Jaket Bayi MnH</strong></div>
                                <div class="text-muted small">Ibu Suryati</div>
                                <div class="fw-bold" style="color: #016839;">Rp 200.000</div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Belanja -->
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
                    </div>
                </div>
                <!-- Total + Countdown -->
                <div class="d-flex justify-content-center align-items-center mb-2 mt-3">
                    <button class="btn fw-bold py-2 text-white" style="font-size: 20px; background-color:#016839; width: 200px;" data-bs-dismiss="modal" aria-label="Close">
                        OKE
                    </button>
                </div>
            </div>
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

</body>
</html>