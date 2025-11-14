<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Komisi Bulanan</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 11px; }
        .header, .footer { width: 100%; text-align: center; position: fixed; }
        .header { top: 0px; }
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: center; }
    </style>
</head>
<body>
    <div>
        <h3 style="text-align: center;">ReUse Mart</h3>
        <p style="text-align: center;">Jl. Green Eco Park No. 456 Yogyakarta</p>

        <h4 style="text-align: center;">LAPORAN KOMISI BULANAN</h4>
    </div>

    <div class="content">
        <p><strong>Bulan:</strong> {{ $namaBulan }}</p>
        <p><strong>Tahun:</strong> {{ $tahun }}</p>
        <p><strong>Tanggal Cetak:</strong> {{ $tanggalCetak }}</p>

        <table>
            <thead>
                <tr>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Harga Jual (Rp)</th>
                    <th>Tanggal Masuk</th>
                    <th>Tanggal Laku</th>
                    <th>Komisi Hunter (Rp)</th>
                    <th>Komisi ReUse Mart (Rp)</th>
                    <th>Bonus Penitip (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalKomisiHunter = 0;
                    $totalKomisiReusemart = 0;
                    $totalBonusPenitip = 0;
                @endphp
                
                @forelse ($komisiList as $komisi)
                    <tr>
                        <td>{{-- Kode Produk --}}
                            {{ strtoupper(substr($komisi->barang->nama_barang, 0, 1)) . preg_replace('/[^0-9]/', '', $komisi->barang->id_barang) }}
                        </td>
                        <td class="text-left">{{-- Nama Produk --}}
                            {{ $komisi->barang->nama_barang }}
                        </td>
                        <td class="text-right">{{-- Harga Jual --}}
                            {{ number_format($komisi->barang->harga_barang, 0, ',', '.') }}
                        </td>
                        <td>{{-- Tanggal Masuk --}}
                            {{ \Carbon\Carbon::parse($komisi->barang->tanggal_masuk)->format('d-m-Y') }}
                        </td>
                        <td>{{-- Tanggal Laku --}}
                            {{ $komisi->barang->detailTransaksi && $komisi->barang->detailTransaksi->transaksi ? \Carbon\Carbon::parse($komisi->barang->detailTransaksi->transaksi->tanggal_pesan)->format('d-m-Y') : '-' }}
                        </td>
                        <td class="text-right">{{-- Komisi Hunter --}}
                            {{ number_format($komisi->komisi_pegawai, 0, ',', '.') }}
                        </td>
                        <td class="text-right">{{-- Komisi ReUse Mart --}}
                            {{ number_format($komisi->komisi_reusemart, 0, ',', '.') }}
                        </td>
                        <td class="text-right">{{-- Bonus Penitip --}}
                            {{ number_format($komisi->komisi_penitip, 0, ',', '.') }}
                        </td>
                    </tr>
                    @php
                        $totalKomisiHunter += $komisi->komisi_pegawai;
                        $totalKomisiReusemart += $komisi->komisi_reusemart;
                        $totalBonusPenitip += $komisi->komisi_penitip;
                    @endphp
                @empty
                    {{-- Blok ini akan ditampilkan jika $komisiList kosong --}}
                    <tr class="no-data-row">
                        <td colspan="8">Tidak ada data Laporan Komisi untuk periode ini.</td>
                    </tr>
                @endforelse

                @if (!$komisiList->isEmpty())
                    <tr class="total-row">
                        <td colspan="5"><strong>TOTAL</strong></td>
                        <td class="text-right"><strong>{{ number_format($totalKomisiHunter, 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($totalKomisiReusemart, 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($totalBonusPenitip, 0, ',', '.') }}</strong></td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</body>
</html>