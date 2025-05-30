<?php

// app/Console/Commands/UpdateBarangHangus.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaksi_penjualan;
use Carbon\Carbon;

class UpdateBarangHangus extends Command
{
    protected $signature = 'barang:update-hangus';
    protected $description = 'Update status barang jadi hangus jika tanggal_kirim_ambil sudah lewat';

    public function handle()
    {
        $now = Carbon::now();
        $count = 0;

        $transaksis = Transaksi_penjualan::with('detail_transaksi.barang')
            ->where('tanggal_kirim_ambil', '<', $now)
            ->get();

        foreach ($transaksis as $transaksi) {
            foreach ($transaksi->detail_transaksi as $detail) {
                $barang = $detail->barang;
                if ($barang && $barang->status_barang !== 'hangus') {
                    $barang->status_barang = 'hangus';
                    $barang->save();
                    $count++;
                }
            }
        }

        $this->info("Berhasil menghanguskan {$count} barang.");
    }
}
