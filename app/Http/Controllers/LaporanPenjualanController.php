<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Kategori;
use Illuminate\Support\Carbon;
use App\Models\Barang;
use App\Models\Penitip;


class LaporanPenjualanController extends Controller
{
    public function tampilPdfKategori()
    {
        $tahun = 2025;
        $data = $this->ambilDataKategori($tahun);

        $pdf = \PDF::loadView('pdfPenjualanPerKategori', compact('data', 'tahun'))
                ->setPaper('a4'); // Ukuran A4

        return $pdf->stream("laporan-kategori-{$tahun}.pdf");
    }

    public function cetakPdfKategori()
    {
        $tahun = 2025;
        $data = $this->ambilDataKategori($tahun);

        $pdf = \PDF::loadView('pdfPenjualanPerKategori', compact('data', 'tahun'))
                ->setPaper('a4'); // Ukuran A4

        return $pdf->download("laporan-kategori-{$tahun}.pdf");
    }

    private function ambilDataKategori($tahun)
    {
        $urutanKategori = [
            'Elektronik & Gadget',
            'Pakaian & Aksesoris',
            'Perabotan Rumah Tangga',
            'Buku, Alat Tulis, & Peralatan Sekolah',
            'Hobi, Mainan, & Koleksi',
            'Perlengkapan Bayi & Anak',
            'Otomotif & Aksesoris',
            'Perlengkapan Taman & Outdoor',
            'Peralatan Kantor & Industri',
            'Kosmetik & Perawatan Diri',
        ];

        $data = [];

        foreach ($urutanKategori as $namaKategori) {
            $kategori = Kategori::where('kategori', $namaKategori)->first();

            if ($kategori) {
                $terjual = Barang::where('id_kategori', $kategori->id_kategori)
                    ->whereYear('tanggal_masuk', $tahun)
                    ->where(function ($query) {
                        $query->where('status_barang', 'Terjual')
                              ->orWhere('status_barang', 'terjual');
                    })->count();

                $gagalTerjual = Barang::where('id_kategori', $kategori->id_kategori)
                    ->whereYear('tanggal_masuk', $tahun)
                    ->where('status_barang', 'Barang Untuk Donasi')
                    ->count();

                $data[] = [
                    'nama' => $namaKategori,
                    'terjual' => $terjual,
                    'gagal_terjual' => $gagalTerjual,
                ];
            } else {
                $data[] = [
                    'nama' => $namaKategori,
                    'terjual' => '...',
                    'gagal_terjual' => '...',
                ];
            }
        }

        return $data;
    }

    public function tampilPdfPenitipanHabis()
    {
        $tanggalCetak = Carbon::now(); // misalnya 21 Maret 2025
        $bulan = $tanggalCetak->month;
        $tahun = $tanggalCetak->year;

        $data = Barang::join('penitip', 'barang.id_penitip', '=', 'penitip.id_penitip')
            ->whereMonth('tanggal_akhir', $bulan)
            ->whereYear('tanggal_akhir', $tahun)
            ->select(
                'barang.id_barang',
                'barang.nama_barang',
                'barang.tanggal_masuk',
                'barang.tanggal_akhir',
                'barang.batas_ambil',
                'penitip.id_penitip',
                'penitip.nama_penitip'
            )
            ->orderBy('barang.tanggal_akhir', 'asc')
            ->get();

        return Pdf::loadView('pdfMasaPenitipanHabis', [
                'data' => $data,
                'tanggalCetak' => $tanggalCetak->format('d F Y'),
            ])
            ->setPaper('a4')
            ->stream("laporan-penitipan-habis.pdf");
    }

    public function downloadPdfPenitipanHabis()
    {
        $tanggalCetak = Carbon::now();
        $bulan = $tanggalCetak->month;
        $tahun = $tanggalCetak->year;

        $data = Barang::join('penitip', 'barang.id_penitip', '=', 'penitip.id_penitip')
            ->whereMonth('tanggal_akhir', $bulan)
            ->whereYear('tanggal_akhir', $tahun)
            ->select(
                'barang.id_barang',
                'barang.nama_barang',
                'barang.tanggal_masuk',
                'barang.tanggal_akhir',
                'barang.batas_ambil',
                'penitip.id_penitip',
                'penitip.nama_penitip'
            )
            ->orderBy('barang.tanggal_akhir', 'asc')
            ->get();

        return Pdf::loadView('pdfMasaPenitipanHabis', [
                'data' => $data,
                'tanggalCetak' => $tanggalCetak->format('d F Y'),
            ])
            ->setPaper('a4')
            ->download("laporan-penitipan-habis.pdf");
    }

}
