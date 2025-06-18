<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Kategori;
use Illuminate\Support\Carbon;
use App\Models\Barang;
use App\Models\Penitip;
use App\Models\Transaksi_penjualan;
use Illuminate\Support\Facades\DB;

class LaporanPenjualanController extends Controller
{
    public function tampilPdfKategori(Request $request)
    {
        $request->validate(['tahun' => 'required|numeric|min:2022']);

        $tahun = $request->input('tahun');
        $data = $this->ambilDataKategori($tahun); // Perbaiki titik koma ganda

        $pdf = \PDF::loadView('pdfPenjualanPerKategori', compact('data', 'tahun'))
                ->setPaper('a4');

        return $pdf->stream("laporan-kategori-{$tahun}.pdf");
    }

    // Tambahkan "Request $request" sebagai parameter
    public function cetakPdfKategori(Request $request)
    {
        $request->validate(['tahun' => 'required|numeric|min:2022']);

        $tahun = $request->input('tahun');
        $data = $this->ambilDataKategori($tahun);

        $pdf = \PDF::loadView('pdfPenjualanPerKategori', compact('data', 'tahun'))
                ->setPaper('a4');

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
                    ->where(function ($query) {
                        $query->where('status_barang', 'Barang Untuk Donasi')
                              ->orWhere('status_barang', 'didonasikan');
                    })
                    ->count();

                $data[] = [
                    'nama' => $namaKategori,
                    'terjual' => $terjual,
                    'gagal_terjual' => $gagalTerjual,
                ];
            } else {
                $data[] = [
                    'nama' => $namaKategori,
                    'terjual' => 0,
                    'gagal_terjual' => 0,
                ];
            }
        }

        return $data;
    }

    public function tampilPdfPenitipanHabis()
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

    public function tampilLaporanBulanan(Request $request)
    {
        $tahun = $request->input('tahun', now()->year);

        $penjualanPerBulan = Transaksi_penjualan::whereYear('tanggal_pesan', $tahun)
            ->where('status_transaksi', 'Selesai')
            ->select(
                DB::raw('MONTH(tanggal_pesan) as bulan'),
                DB::raw('SUM(total_setelah_poin) as jumlah_penjualan')
            )
            ->groupBy(DB::raw('MONTH(tanggal_pesan)'))
            ->get()
            ->keyBy('bulan'); 

        $barangPerBulan = Transaksi_penjualan::whereYear('transaksi_penjualan.tanggal_pesan', $tahun)
            ->where('transaksi_penjualan.status_transaksi', 'Selesai')
            ->join('detail_transaksi', 'transaksi_penjualan.id_transaksi', '=', 'detail_transaksi.id_transaksi')
            ->select(
                DB::raw('MONTH(transaksi_penjualan.tanggal_pesan) as bulan'),
                DB::raw('COUNT(DISTINCT detail_transaksi.id_barang) as jumlah_barang')
            )
            ->groupBy(DB::raw('MONTH(transaksi_penjualan.tanggal_pesan)'))
            ->get()
            ->keyBy('bulan');

        $dataBulanan = [];
        $bulanLabels = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei',
            6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        
        $mergedData = [];
        for ($i = 1; $i <= 12; $i++) {
            $mergedData[$i] = (object)[
                'bulan' => $i,
                'nama_bulan' => $bulanLabels[$i],
                'jumlah_barang' => $barangPerBulan->has($i) ? $barangPerBulan[$i]->jumlah_barang : 0,
                'jumlah_penjualan' => $penjualanPerBulan->has($i) ? $penjualanPerBulan[$i]->jumlah_penjualan : 0,
            ];
        }
        
        $dataBulanan = collect($mergedData)->filter(function($item) {
            return $item->jumlah_penjualan > 0 || $item->jumlah_barang > 0;
        });

        $grafikData = array_fill(1, 12, 0);
        foreach ($penjualanPerBulan as $item) {
            $grafikData[$item->bulan] = (int)$item->jumlah_penjualan;
        }

        $chartData = json_encode(array_values($grafikData));
        $tanggalCetak = Carbon::now()->format('d F Y');

        $pdf = Pdf::loadView('pdfLaporanPenjualanBulanan', compact('dataBulanan', 'tahun', 'tanggalCetak', 'bulanLabels', 'chartData'))
                ->setPaper('A4', 'portrait');

        if ($request->action === 'download') {
            return $pdf->download("laporan_penjualan_bulanan_{$tahun}.pdf");
        }

        return $pdf->stream('laporan_penjualan_bulanan.pdf');
    }   

    public function showDropdownTahun()
    {
        $tahunTersedia = Transaksi_penjualan::select(DB::raw('YEAR(tanggal_pesan) as tahun'))
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        return view('laporan', compact('tahunTersedia'));
    }
}
