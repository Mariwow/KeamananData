<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Barang;
use App\Models\Penitip;
use App\Models\Organisasi;
use App\Models\Request_donasi;
use App\Http\Controllers\controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Models\Komisi;
use App\Models\Transaksi_penjualan;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;


use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function donasiPDF(Request $request)
    {
        $tahunInput = $request->query('tahun'); // ambil dari ?tahun=xxxx

        $donasi = Donasi::with(['barang', 'penitip', 'pegawai', 'request', 'request.organisasi'])
            ->when($tahunInput, function ($query, $tahunInput) {
                $query->whereYear('tanggal_donasi', $tahunInput);
            })
            ->get();

        $tahun = $tahunInput ?? now()->year;
        $tanggalCetak = now()->format('d F Y');

        $pdf = PDF::loadView('pdfLaporanDonasi', compact('donasi', 'tahun', 'tanggalCetak'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('laporan_donasi_barang.pdf');
    }

    public function previewPDFDonasi(Request $request)
    {
        $tahunInput = $request->query('tahun');

        $donasi = Donasi::with(['barang', 'penitip', 'pegawai', 'request', 'request.organisasi'])
            ->when($tahunInput, function ($query, $tahunInput) {
                $query->whereYear('tanggal_donasi', $tahunInput);
            })
            ->get();

        $tahun = $tahunInput ?? now()->year;
        $tanggalCetak = now()->format('d F Y');

        $pdf = PDF::loadView('pdfLaporanDonasi', compact('donasi', 'tahun', 'tanggalCetak'));

        return $pdf->stream('laporan_donasi_barang.pdf');
    }


    public function requestPDF()
    {
        $request = Request_donasi::with('organisasi')->get();

        $tanggalCetak = now()->format('d F Y');

        $pdf = PDF::loadView('pdfLaporanRequestDonasi', compact('request', 'tanggalCetak'))->setPaper('A4', 'portrait');
        return $pdf->download('laporan_request_barang.pdf');
    }
    public function previewPDFRequest()
    {
        $request = Request_donasi::with('organisasi')->get();

        $tanggalCetak = now()->format('d F Y');

        $pdf = Pdf::loadView('pdfLaporanRequestDonasi', compact('request', 'tanggalCetak'));
        return $pdf->stream('laporan_request_barang.pdf');
    }

    private function getBarangTersedia()
    {
        // Mengambil data barang dengan status 'Tersedia'
        // Eager load relasi 'penitip' dan 'pegawai' untuk optimasi query (menghindari N+1 problem)
        return Barang::with(['penitip', 'pegawai'])
                     ->where('status_barang', 'Tersedia')
                     ->get();
    }

    public function tampilkanStokGudang()
    {
        $barangTersedia = $this->getBarangTersedia();
        $tanggalCetak = Carbon::now();

        // Mengirim data ke view
        // View ini akan digunakan untuk tampilan HTML dan juga dasar untuk PDF
        return view('stok_gudang_pdf', compact('barangTersedia', 'tanggalCetak'));
    }

    public function downloadStokGudangPdf()
    {
        $barangTersedia = $this->getBarangTersedia();
        $tanggalCetak = Carbon::now();

        // Membuat PDF dari view
        $pdf = PDF::loadView('stok_gudang_pdf', compact('barangTersedia', 'tanggalCetak'));
        
        // Atur orientasi kertas menjadi landscape agar tabel muat
        $pdf->setPaper('a4', 'landscape');

        // Unduh file PDF dengan nama dinamis
        return $pdf->download('laporan-stok-gudang-' . $tanggalCetak->format('Y-m-d') . '.pdf');
    }

    public function generateLaporanKomisi(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $tanggalCetak = Carbon::now()->format('d F Y');

        // CORRECTED QUERY:
        // This query now filters by the transaction date ('tanggal_pesan')
        // instead of 'tanggal_ambil'.
        $komisiList = Komisi::with(['barang', 'barang.detailTransaksi.transaksi'])
            ->whereHas('barang.detailTransaksi.transaksi', function ($query) use ($bulan, $tahun) {
                $query->where('status_transaksi', 'selesai') // Ensure the transaction was successful
                    ->whereMonth('tanggal_pesan', $bulan)
                    ->whereYear('tanggal_pesan', $tahun);
            })
            ->get();

        $namaBulan = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F');

        $view = view('pdfLaporanKomisiBulanan', compact('komisiList', 'bulan', 'tahun', 'namaBulan', 'tanggalCetak'));

        if ($request->action === 'tampilkan') {
            return Pdf::loadHTML($view)->stream('laporan-komisi.pdf');
        } else {
            return Pdf::loadHTML($view)->download("laporan_komisi_{$bulan}_{$tahun}.pdf");
        }
    }

    public function formLaporanPenitip()
    {
        $penitips = Penitip::orderBy('nama_penitip')->get();
        $tahunTersedia = DB::table('transaksi_penjualan')
            ->select(DB::raw('YEAR(tanggal_pesan) as tahun'))
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        return view('laporan', compact('penitips', 'tahunTersedia'));
    }

    public function cetakLaporanPenitip($id, Request $request)
    {
        $penitip = Penitip::findOrFail($id);

        // Ambil barang dari penitip ini yang sudah masuk transaksi penjualan BERHASIL
        $barangList = Barang::with(['detailTransaksi.transaksi'])
            ->where('id_penitip', $id)
            ->whereHas('detailTransaksi.transaksi', function ($query) {
                $query->where('status_transaksi', 'selesai'); // atau 'berhasil' sesuai sistem Anda
            })
            ->get();

        $bulan = now()->translatedFormat('F');
        $tahun = now()->year;
        $tanggalCetak = now()->translatedFormat('d F Y');

        $pdf = Pdf::loadView('pdfLaporanPenitip', compact('penitip', 'barangList', 'bulan', 'tahun', 'tanggalCetak'));

        return $request->mode === 'preview'
            ? $pdf->stream('laporan_penitip.pdf')
            : $pdf->download('laporan_penitip.pdf');
    }

    public function generateLaporanPenitipTertentu(Request $request)
    {
        $ids_penitip_tertentu = ['T21']; 

        $tanggalSatuBulanLalu = Carbon::now()->subMonth();

        $laporanBarang = Barang::with('penitip')
                               ->whereIn('id_penitip', $ids_penitip_tertentu)
                               ->where('tanggal_masuk', '>=', $tanggalSatuBulanLalu)
                               ->get();

        $data = [
            'laporanBarang' => $laporanBarang,
        ];

        $routeName = $request->route()->getName();

        if ($routeName == 'laporan.penitip.tertentu.tampilkan') {
            return view('template_laporan_penitip_tertentu', $data);

        } elseif ($routeName == 'laporan.penitip.tertentu.download') {
            $pdf = PDF::loadView('template_laporan_penitip_tertentu', $data);
            $namaFile = 'laporan-barang-penitip-terpilih-'.time().'.pdf';
            return $pdf->download($namaFile);
        }
    }
    public function index(Request $request)
    {
        $activities = ActivityLog::latest()->get();
        return view('logmonitor', compact('activities'));
    }
}