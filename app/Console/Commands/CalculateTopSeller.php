<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Penitip;
use App\Models\Top_seller;
use Carbon\Carbon;
use App\Traits\TopSellerCalculation; // ✅ Gunakan Trait

class CalculateTopSeller extends Command
{
    use TopSellerCalculation; // ✅ Panggil Trait di sini

    protected $signature = 'app:calculate-top-seller {--periode= : Opsional. Hitung untuk periode YYYY-MM.}';
    protected $description = 'Finalisasi Top Seller bulan lalu dan berikan bonus poin.';

    public function handle()
    {
        $periodeInput = $this->option('periode');
        $periode = $periodeInput ? Carbon::createFromFormat('Y-m', $periodeInput) : Carbon::now()->subMonth();
        
        $this->info("Memulai finalisasi Top Seller untuk periode: " . $periode->format('F Y'));
        
        // ✅ Panggil fungsi dari Trait untuk menghitung
        $topSellerData = $this->calculateTopSellerForPeriod($periode);

        if (!$topSellerData || $topSellerData->total_penjualan == 0) {
            $this->info('Tidak ada penjualan di periode ini. Tidak ada Top Seller untuk difinalisasi.');
            return 0;
        }
        
        // Cek apakah data top seller untuk periode ini sudah ada, lalu update/create
        Top_seller::updateOrCreate(
            ['periode' => $periode->format('Y-m-01')],
            [
                'nama_seller' => $topSellerData->nama_penitip,
                'id_penitip' => $topSellerData->id_penitip,
            ]
        );
        
        $this->info("Finalisasi Top Seller: {$topSellerData->nama_penitip}.");

        // Berikan bonus poin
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