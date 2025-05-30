<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaksi_penjualan;
use Carbon\Carbon;

class BatalkanTransaksiExpired extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:batalkan-transaksi-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membatalkan transaksi jika bukti transfer belum diunggah dalam waktu tertentu';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();

        $expiredTransaksis = Transaksi_penjualan::where('status_transaksi', 'belum dibayar')
            ->where('batas_pembayaran', '<', $now)
            ->get();

        foreach ($expiredTransaksis as $transaksi) {
            $transaksi->status_transaksi = 'gagal';
            $transaksi->save();

            // Ubah status barang kembali jadi 'tersedia'
            foreach ($transaksi->detail_transaksi as $detail) {
                $barang = $detail->barang;
                $barang->status_barang = 'tersedia';
                $barang->save();
            }
            $this->info("Transaksi ID {$transaksi->id_transaksi} dibatalkan.");
            $this->info("Command dijalankan pada " . now());
        }
        return 0;
    }
    

}
