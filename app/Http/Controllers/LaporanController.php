<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Barang;
use App\Models\Penitip;
use App\Models\Organisasi;
use App\Models\Request_donasi;
use App\Http\Controllers\controller;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function donasiPDF()
    {
        $donasi = Donasi::with(['barang', 'penitip', 'pegawai', 'request', 'request.organisasi'])->get();

        $tahun = now()->year;
        $tanggalCetak = now()->format('d F Y');

        $pdf = PDF::loadView('pdfLaporanDonasi', compact('donasi', 'tahun', 'tanggalCetak'))->setPaper('A4', 'portrait');
        return $pdf->download('laporan_donasi_barang.pdf');
    }
    public function previewPDFDonasi()
    {
        $donasi = Donasi::with(['barang', 'penitip', 'pegawai', 'request', 'request.organisasi'])->get();

        $tahun = now()->year;
        $tanggalCetak = now()->format('d F Y');

        $pdf = Pdf::loadView('pdfLaporanDonasi', compact('donasi', 'tahun', 'tanggalCetak'));
        return $pdf->stream('laporan_donasi_barang.pdf');
    }

    public function requestPDF()
    {
        $request = Request_donasi::with('organsiasi')->get();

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
}
