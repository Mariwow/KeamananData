<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TopSellerController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'periode' => 'nullable|date_format:Y-m',
        ]);

        $periode = $request->input('periode') ? Carbon::parse($request->input('periode')) : Carbon::now();
        $month = $periode->month;
        $year =  $periode->year;

        // Subquery untuk menghitung total penjualan pada periode yang dipilih
        $salesSubquery = DB::table('transaksi_penjualan')
            ->join('detail_transaksi', 'transaksi_penjualan.id_transaksi', '=', 'detail_transaksi.id_transaksi')
            ->join('barang', 'detail_transaksi.id_barang', '=', 'barang.id_barang')
            
            // ✅ PERBAIKAN 1: Menggunakan status yang benar
            ->whereIn('transaksi_penjualan.status_transaksi', ['Selesai'])
            // ->whereIn('transaksi_penjualan.status_transaksi', ['Selesai', 'berhasil', 'dikirim'])
            // ✅ PERBAIKAN 2: Menggunakan tanggal_pesan yang lebih andal
            ->whereYear('transaksi_penjualan.tanggal_pesan', $year)
            ->whereMonth('transaksi_penjualan.tanggal_pesan', $month)
            
            ->select(
                'barang.id_penitip',
                DB::raw('SUM(barang.harga_barang) as total_penjualan_periode')
            )
            ->groupBy('barang.id_penitip');

        // Query utama untuk menggabungkan semua penitip dengan data penjualan mereka
        $topSellers = DB::table('penitip')
            ->leftJoinSub($salesSubquery, 'sales', function ($join) {
                $join->on('penitip.id_penitip', '=', 'sales.id_penitip');
            })
            ->select(
                'penitip.nama_penitip',
                DB::raw('COALESCE(sales.total_penjualan_periode, 0) as total_penjualan')
            )
            ->orderByDesc('total_penjualan')
            ->orderBy('penitip.nama_penitip', 'asc')
            ->limit(10)
            ->get();

        return response()->json($topSellers);
    }
}