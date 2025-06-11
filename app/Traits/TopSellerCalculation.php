<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

trait TopSellerCalculation
{
    /**
     * Fungsi ini menghitung dan mengembalikan data Top Seller 
     * untuk periode (bulan & tahun) yang diberikan.
     */
    public function calculateTopSellerForPeriod(Carbon $periode)
    {
        $month = $periode->month;
        $year =  $periode->year;

        // Query ini sama seperti sebelumnya, untuk mencari #1 seller
        return DB::table('penitip')
            ->leftJoinSub(
                DB::table('transaksi_penjualan')
                    ->join('detail_transaksi', 'transaksi_penjualan.id_transaksi', '=', 'detail_transaksi.id_transaksi')
                    ->join('barang', 'detail_transaksi.id_barang', '=', 'barang.id_barang')
                    ->whereIn('transaksi_penjualan.status_transaksi', ['Selesai', 'berhasil', 'dikirim'])
                    ->whereYear('transaksi_penjualan.tanggal_pesan', $year)
                    ->whereMonth('transaksi_penjualan.tanggal_pesan', $month)
                    ->select(
                        'barang.id_penitip',
                        DB::raw('SUM(barang.harga_barang) as total_penjualan_periode')
                    )
                    ->groupBy('barang.id_penitip'),
                'sales',
                'penitip.id_penitip', '=', 'sales.id_penitip'
            )
            ->select(
                'penitip.id_penitip',
                'penitip.nama_penitip',
                DB::raw('COALESCE(sales.total_penjualan_periode, 0) as total_penjualan')
            )
            ->orderByDesc('total_penjualan')
            ->first(); // Kita hanya butuh peringkat pertama
    }
}