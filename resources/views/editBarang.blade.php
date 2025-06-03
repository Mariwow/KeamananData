<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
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
            background:rgb(255, 255, 255); /* perbaikan warna */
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
        .container-profile {
            background: #FFFFFF;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #ccc;
            margin: 30px 0px 10px 20px;
            height: 550px;
            width: 1200px;
        }
        .container-2{
            background: FFFFFF;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 40px;
            margin: 30px 0px 0px 50px;
            width: 300px;
            height: 400px;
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
        main{
            margin-top: 40px;
        }

        .container-penitipan {
            background: #FFFFFF;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #ccc;
            height: auto;
            width: auto;
        }

        .search-container {
            position: relative;
            width: 600px;
            margin-top: -20px;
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
    <div class="backgroundHome" style="margin-top: 40px;">
    <div class="container mt-5">
        <div class="container-penitipan" style="flex-direction: column; align-items: stretch; margin-bottom: 30px;">
            <a href="{{ route('penitipanBarang') }}" class="btn btn-success" style="width: 200px; height: 40px; color:white;">
                <strong><i class="fa-solid fa-arrow-left" style="font-size: 18px;"></i> Kembali</strong>
            </a>
            <form action="{{ route('barang.update', $barang->id_barang) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <h4 class="mb-3">Edit Barang</h4>
                <div class="row mb-3">
                    <div class="col">
                        <label for="nama_barang" class="form-label">Nama Barang</label>
                        <input type="text" class="form-control" name="nama_barang" value="{{ $barang->nama_barang }}" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col">
                        <label for="id_kategori" class="form-label">Kategori</label>
                        <select name="id_kategori" class="form-control" required>
                            @foreach ($kategori as $kat)
                                <option value="{{ $kat->id_kategori }}" {{ $barang->id_kategori == $kat->id_kategori ? 'selected' : '' }}>{{ $kat->kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col">
                        <label for="id_pegawai" class="form-label">Hunter</label>
                        <select name="id_pegawai" class="form-control" required>
                            @foreach ($hunter as $h)
                                <option value="{{ $h->id_pegawai }}" {{ $barang->id_pegawai == $h->id_pegawai ? 'selected' : '' }}>{{ $h->nama_pegawai }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col">
                        <label for="id_penitip" class="form-label">Penitip</label>
                        <select name="id_penitip" class="form-control" required>
                            @foreach ($penitip as $p)
                                <option value="{{ $p->id_penitip }}" {{ $barang->id_penitip == $p->id_penitip ? 'selected' : '' }}>{{ $p->nama_penitip }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="deskripsi_barang" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi_barang" class="form-control" rows="2">{{ $barang->deskripsi_barang }}</textarea>
                </div>

                <div class="row mb-3">
                    <div class="col">
                        <label for="berat_barang" class="form-label">Berat Barang (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="berat_barang" value="{{ $barang->berat_barang }}" required>
                    </div>
                    <div class="col">
                        <label for="harga_barang" class="form-label">Harga</label>
                        <input type="number" class="form-control" name="harga_barang" value="{{ $barang->harga_barang }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="garansi" class="form-label">Tanggal Garansi</label>
                    <input type="date" class="form-control" name="garansi" value="{{ $barang->garansi }}">
                </div>

                <div class="row mb-3">
                    <div class="col">
                        <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                        <input type="text" class="form-control" name="tanggal_masuk" value="{{ $barang->tanggal_masuk }}" readonly>
                    </div>
                    <div class="col">
                        <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" name="tanggal_akhir" value="{{ $barang->tanggal_akhir }}" readonly>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="status_barang" class="form-label">Status</label>
                    <select class="form-control" name="status_barang" required 
                        @if($barang->status_barang == 'Diambil Kembali') disabled @endif>
                        <option value="Tersedia" {{ $barang->status_barang == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="diambil" {{ $barang->status_barang == 'diambil' ? 'selected' : '' }}>diambil</option>
                        <option value="Diambil Kembali" {{ $barang->status_barang == 'Diambil Kembali' ? 'selected' : '' }}>Diambil Kembali</option>
                        <option value="terjual" {{ $barang->status_barang == 'terjual' ? 'selected' : '' }}>terjual</option>
                        <option value="didonasikan" {{ $barang->status_barang == 'didonasikan' ? 'selected' : '' }}>didonasikan</option>
                    </select>
                </div>

                <label for="status_barang" class="form-label">Select Barang dan simpan untuk hapus</label>
                <div class="preview-container d-flex gap-2 mt-2 flex-wrap">
                    @foreach ($barang->images as $img)
                        <div class="position-relative" style="display: inline-block;">
                            <img src="{{ asset('gambarBarang/' . $img->directory) }}" style="width:100px;height:100px;object-fit:cover;border:1px solid #ccc;border-radius:8px;">
                            <input type="checkbox" name="hapus_gambar[]" value="{{ $img->image_id }}" style="position: absolute; top: 5px; right: 5px;">
                        </div>
                    @endforeach
                </div>

                {{-- Tambah ini --}}
                <div class="mb-3 mt-4">
                    <label for="foto_barang" class="form-label">Tambah Foto Baru</label>
                    <input type="file" class="form-control" name="foto_barang[]" multiple>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </form>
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
    <!-- Script Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"crossorigin="anonymous"></script>
  <script>
    document.querySelectorAll('.fa-eye-slash').forEach(function(icon) {
      icon.addEventListener('click', function() {
        const input = this.previousElementSibling;
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);

        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
      });
    });
  </script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Delegasi event: toggle garansi di tiap barang-item
    document.getElementById('barangContainer').addEventListener('change', function (e) {
        if (e.target.name.startsWith('has_garansi')) {
            const barangItem = e.target.closest('.barang-item');
            const showGaransi = e.target.value === 'yes';
            const garansiContainer = barangItem.querySelector('.garansiContainer');
            if (garansiContainer) {
                garansiContainer.style.display = showGaransi ? 'block' : 'none';
            }
        }
    });

    // Trigger toggle awal untuk item pertama
    document.querySelectorAll('.barang-item').forEach((item) => {
        const checkedRadio = item.querySelector('input[name^="has_garansi"]:checked');
        if (checkedRadio) {
            const event = new Event('change');
            checkedRadio.dispatchEvent(event);
        }
    });
});
</script>

<script>

<script>
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('btn-hapus-barang')) {
        const container = document.getElementById('barangContainer');
        const barangItems = container.querySelectorAll('.barang-item');

        if (barangItems.length > 1) {
            e.target.closest('.barang-item').remove();
        } else {
            alert("Minimal harus ada 1 barang.");
        }
    }
});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Event delegasi untuk preview gambar
        document.getElementById('barangContainer').addEventListener('change', function (e) {
            if (e.target && e.target.classList.contains('image-input')) {
                const input = e.target;
                const previewContainer = input.closest('.mb-3').querySelector('.preview-container');
                previewContainer.innerHTML = ''; // Hapus preview lama

                const files = input.files;
                if (files) {
                    [...files].forEach(file => {
                        if (!file.type.startsWith('image/')) return;

                        const reader = new FileReader();
                        reader.onload = function (e) {
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.style.width = '100px';
                            img.style.height = '100px';
                            img.style.objectFit = 'cover';
                            img.style.border = '1px solid #ccc';
                            img.style.borderRadius = '8px';
                            img.style.marginRight = '8px';
                            previewContainer.appendChild(img);
                        };
                        reader.readAsDataURL(file);
                    });
                }
            }
        });
    });
</script>

<script>
document.querySelector('form').addEventListener('submit', function (e) {
    const existingImages = document.querySelectorAll('.preview-container input[type="checkbox"]').length;
    const checkedToDelete = document.querySelectorAll('.preview-container input[type="checkbox"]:checked').length;
    const newImages = document.querySelector('input[name="foto_barang[]"]').files.length;

    const totalImagesAfter = (existingImages - checkedToDelete) + newImages;

    if (totalImagesAfter < 2) {
        e.preventDefault();
        alert("Minimal harus ada 2 foto setelah perubahan.");
        return;
    }

    if (totalImagesAfter > 5) {
        e.preventDefault();
        alert("Maksimal hanya 5 foto yang diizinkan.");
        return;
    }
});
</script>


</div>
</body>
</html>
