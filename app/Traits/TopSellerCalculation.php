<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

trait TopSellerCalculation
{
    /**
     * Menghitung data top seller untuk periode tertentu.
     * Hanya menghitung transaksi dengan status 'Selesai'.
     *
     * @param Carbon $periode
     * @return object|null
     */
    public function calculateTopSellerForPeriod(Carbon $periode)
    {
        return DB::table('transaksi_penjualan')
            ->join('detail_transaksi', 'transaksi_penjualan.id_transaksi', '=', 'detail_transaksi.id_transaksi')
            ->join('barang', 'detail_transaksi.id_barang', '=', 'barang.id_barang')
            ->join('penitip', 'barang.id_penitip', '=', 'penitip.id_penitip')
            ->select(
                'penitip.id_penitip',
                'penitip.nama_penitip',
                // Menjumlahkan harga barang, karena setiap baris detail adalah 1 unit
                DB::raw('SUM(barang.harga_barang) as total_penjualan')
            )
            ->where('transaksi_penjualan.status_transaksi', 'Selesai') // <-- Kondisi Krusial
            ->whereYear('transaksi_penjualan.tanggal_pesan', $periode->year)
            ->whereMonth('transaksi_penjualan.tanggal_pesan', $periode->month)
            ->groupBy('penitip.id_penitip', 'penitip.nama_penitip')
            ->orderByDesc('total_penjualan')
            ->first(); // Ambil hanya 1 hasil teratas
    }
}