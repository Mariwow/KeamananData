<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tambah Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            <div class="container-penitipan"style="flex-direction: column; align-items: stretch; margin-bottom: 30px;">
                <a href="{{ route('penitipanBarang') }}" class="btn btn-success" style="width: 200px; height: 40px; color:white;">
                    <strong><i class="fa-solid fa-arrow-left" style="font-size: 18px;"></i> Kembali</strong>
                </a>
                <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- ✅ WRAPPER untuk semua barang -->
                    <div id="barangContainer">
                        <div class="barang-item container-penitipan" style="flex-direction: column; align-items: stretch; margin-bottom: 30px;">
                            <h4 class="mb-3">Tambah Barang Baru</h4>

                            <div class="row mb-3">
                                <div class="col">
                                    <label for="nama_barang" class="form-label">Nama Barang</label>
                                    <input type="text" class="form-control" name="nama_barang[]" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col">
                                    <label for="id_kategori" class="form-label">Kategori</label>
                                    <select name="id_kategori[]" class="form-control" required>
                                        @foreach ($kategori as $kat)
                                            <option value="{{ $kat->id_kategori }}">{{ $kat->kategori }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col">
                                    <label for="id_pegawai" class="form-label">Pilih Pegawai (Hunter)</label>
                                    <select name="id_pegawai[]" class="form-control" required>
                                        <option value="" disabled selected>-- Pilih Hunter --</option>
                                        @foreach ($hunter as $h)
                                            <option value="{{ $h->id_pegawai }}">{{ $h->nama_pegawai }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col">
                                    <label for="id_qc" class="form-label">Pilih Pegawai QC</label>
                                    <select name="id_qc" class="form-control" required>
                                        <option value="" disabled selected>-- Pilih QC --</option>
                                        @foreach ($qcList as $qc)
                                            <option value="{{ $qc->id_pegawai }}">{{ $qc->nama_pegawai }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col">
                                    <label for="id_penitip" class="form-label">Pilih Penitip</label>
                                    <select name="id_penitip[]" class="form-control" required>
                                        <option value="" disabled selected>-- Pilih Penitip --</option>
                                        @foreach ($penitip as $p)
                                            <option value="{{ $p->id_penitip }}">{{ $p->nama_penitip }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi_barang" class="form-label">Deskripsi Barang</label>
                                <textarea name="deskripsi_barang[]" class="form-control" rows="2"></textarea>
                            </div>

                            <div class="row mb-3">
                                <div class="col">
                                    <label for="berat_barang" class="form-label">Berat Barang (kg)</label>
                                    <input type="number" step="0.01" class="form-control" name="berat_barang[]" required>
                                </div>
                                <div class="col">
                                    <label for="harga_barang" class="form-label">Harga Barang</label>
                                    <input type="number" class="form-control" name="harga_barang[]" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="form-label">Memiliki Garansi?</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="has_garansi[0]" value="yes">
                                    <label class="form-check-label">Ya</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="has_garansi[0]" value="no" checked>
                                    <label class="form-check-label">Tidak</label>
                                </div>
                            </div>

                            <div class="row mb-3 garansiContainer" style="display: none;">
                                <div class="col">
                                    <label class="form-label">Tanggal Garansi</label>
                                    <input type="date" class="form-control" name="garansi[]">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col">
                                    <label for="tanggal_masuk" class="form-label">Tanggal Masuk Gudang</label>
                                    <input type="date" class="form-control" name="tanggal_masuk[]" value="{{ now()->toDateString() }}" readonly>
                                </div>
                                <div class="col">
                                    <label for="tanggal_akhir" class="form-label">Tanggal Akhir (30 hari setelah masuk)</label>
                                    <input type="date" class="form-control" name="tanggal_akhir[]" value="{{ now()->addDays(30)->toDateString() }}" readonly>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="status_barang" class="form-label">Status Barang</label>
                                <input type="text" class="form-control" name="status_barang[]" value="Tersedia" readonly>
                            </div>

                            <div class="mb-3">
                                <label for="foto_barang[]" class="form-label">Foto Barang (min. 2)</label>
                                <input type="file" class="form-control image-input" name="foto_barang_0[]" multiple required>
                                <div class="preview-container d-flex gap-2 mt-2 flex-wrap"></div>
                            </div>
                        </div>
                    </div>

                    <!-- ✅ Tombol Tambah dan Simpan -->
                    <div class="text-end d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-secondary" onclick="tambahBarang()">+ Tambah Barang</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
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
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("success") }}',
            confirmButtonColor: '#016839'
        });
    });
</script>
@endif


<script>
function tambahBarang() {
    const container = document.getElementById('barangContainer');
    const barangItems = container.querySelectorAll('.barang-item');
    const lastBarang = barangItems[barangItems.length - 1];
    const clone = lastBarang.cloneNode(true);
    const index = barangItems.length;

    // Bersihkan nilai input
    clone.querySelectorAll('input, select, textarea').forEach((input) => {
        if (input.type === 'radio') {
            input.checked = false;
        } else if (input.type === 'file') {
            input.value = '';
        } else if (!input.readOnly) {
            input.value = '';
        }
    });

    // Reset nama radio
    clone.querySelectorAll('input[type=radio]').forEach((radio) => {
        const base = radio.name.split('[')[0];
        radio.name = `${base}[${index}]`;
    });

    // Reset nama file input
    clone.querySelectorAll('input[type=file]').forEach((fileInput) => {
        fileInput.name = `foto_barang_${index}[]`;
    });

    // Kosongkan preview
    const previewContainer = clone.querySelector('.preview-container');
    if (previewContainer) previewContainer.innerHTML = '';

    // Tambahkan tombol hapus jika belum ada
    let deleteBtn = clone.querySelector('.btn-hapus-barang');
    if (!deleteBtn) {
        deleteBtn = document.createElement('button');
        deleteBtn.type = 'button';
        deleteBtn.className = 'btn btn-danger btn-sm mt-3 btn-hapus-barang';
        deleteBtn.innerText = 'Hapus Barang Ini';
        clone.appendChild(deleteBtn);
    }

    container.appendChild(clone);
}
</script>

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
    e.preventDefault(); // Cegah submit langsung

    const form = this;
    const barangItems = document.querySelectorAll('.barang-item');

    for (let i = 0; i < barangItems.length; i++) {
        const fileInput = barangItems[i].querySelector(`input[name="foto_barang_${i}[]"]`);
        const fileCount = fileInput.files.length;

        if (fileCount < 2) {
            Swal.fire({
                icon: 'warning',
                title: `Barang ke-${i + 1} harus memiliki minimal 2 foto.`,
                confirmButtonText: 'OK'
            });
            return;
        }

        if (fileCount > 5) {
            Swal.fire({
                icon: 'warning',
                title: `Barang ke-${i + 1} maksimal hanya 5 foto.`,
                confirmButtonText: 'OK'
            });
            return;
        }
    }

    // ✅ Jika validasi lulus, tampilkan konfirmasi SweetAlert
    Swal.fire({
        title: 'Simpan Barang?',
        text: "Pastikan semua data sudah benar.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit(); // Submit form jika user klik "Simpan"
        }
    });
});

</script>

</div>
</body>
</html>
