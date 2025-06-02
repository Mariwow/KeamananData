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
        \Log::info("🔍 Menjalankan pengecekan transaksi expired pada: " . now());

    $now = Carbon::now();

    $expiredTransaksis = Transaksi_penjualan::with('detail_transaksi.barang')
        ->where('status_transaksi', 'belum dibayar')
        ->where('batas_transaksi', '<', $now)
        ->get();

        \Log::info("📦 Jumlah transaksi ditemukan: " . $expiredTransaksis->count());

        foreach ($expiredTransaksis as $transaksi) {
            $transaksi->status_transaksi = 'gagal';
            $transaksi->save();

            \Log::info("✅ Transaksi {$transaksi->id_transaksi} disimpan dengan status: {$transaksi->status_transaksi}");

            foreach ($transaksi->detail_transaksi as $detail) {
                $barang = $detail->barang;
                $barang->status_barang = 'tersedia';
                $barang->save();

                \Log::info("✅ Barang {$barang->id_barang} diubah jadi: {$barang->status_barang}");
            }
        }
    }
}
