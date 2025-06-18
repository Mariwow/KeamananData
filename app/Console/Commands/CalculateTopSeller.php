<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Penitip;
use App\Models\Top_seller;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CalculateTopSeller extends Command
{
    protected $signature = 'app:calculate-top-seller {--periode= : Opsional. Hitung untuk periode YYYY-MM.}';
    protected $description = 'Finalisasi Top Seller bulan lalu dan berikan bonus poin.';

    public function handle()
    {
        $periodeInput = $this->option('periode');
        $periode = $periodeInput ? Carbon::createFromFormat('Y-m', $periodeInput) : Carbon::now()->subMonth();
        
        $this->info("Memulai finalisasi Top Seller untuk periode: " . $periode->format('F Y'));
        
        $topSellerData = DB::table('transaksi_penjualan')
            ->join('detail_transaksi', 'transaksi_penjualan.id_transaksi', '=', 'detail_transaksi.id_transaksi')
            ->join('barang', 'detail_transaksi.id_barang', '=', 'barang.id_barang')
            ->join('penitip', 'barang.id_penitip', '=', 'penitip.id_penitip')
            ->select(
                'penitip.id_penitip',
                'penitip.nama_penitip',
                DB::raw('SUM(barang.harga_barang) as total_penjualan')
            )
            ->where('transaksi_penjualan.status_transaksi', 'Selesai')
            ->whereYear('transaksi_penjualan.tanggal_pesan', $periode->year)
            ->whereMonth('transaksi_penjualan.tanggal_pesan', $periode->month)
            ->groupBy('penitip.id_penitip', 'penitip.nama_penitip')
            ->orderBy('total_penjualan', 'desc')
            ->first();

        if (!$topSellerData || $topSellerData->total_penjualan == 0) {
            $this->info('Tidak ada penjualan "Selesai" di periode ini. Tidak ada Top Seller untuk difinalisasi.');
            return 0;
        }
        
        Top_seller::updateOrCreate(
            // Kunci untuk mencari data:
            ['periode' => $periode->startOfMonth()->format('Y-m-d')],
            [
                'nama_seller' => $topSellerData->nama_penitip,
                'id_penitip' => $topSellerData->id_penitip,
            ]
        );
        
        $this->info("Finalisasi Top Seller berhasil: {$topSellerData->nama_penitip}.");

        $penitip = Penitip::find($topSellerData->id_penitip);
        if ($penitip) {
            $bonusPoin = floor($topSellerData->total_penjualan * 0.01); 
            $penitip->increment('poin_penitip', $bonusPoin);
            $this->info("Bonus {$bonusPoin} poin diberikan kepada {$penitip->nama_penitip}.");
        }
        
        $this->info('Proses finalisasi selesai.');
        return 0;
    }
}