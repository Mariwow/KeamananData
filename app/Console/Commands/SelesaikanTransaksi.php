<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaksi_penjualan;
use App\Services\FCMService;
use Carbon\Carbon;
use App\Services\FcmChannel;


class SelesaikanTransaksi extends Command
{
    protected $signature = 'transaksi:selesaikan {id}';
    protected $description = 'Menandai transaksi sebagai selesai dan kirim notifikasi';

    public function handle()
    {
        $id = $this->argument('id');
        $transaksi = Transaksi_penjualan::with(['pembeli', 'detail_transaksi.barang.penitip'])->find($id);

        if (!$transaksi) {
            $this->error("❌ Transaksi dengan ID {$id} tidak ditemukan.");
            return 1;
        }

        $transaksi->status_transaksi = 'selesai';
        $transaksi->tanggal_lunas = Carbon::now();
        $transaksi->save();

        $fcm = new Fcmchannel();

        $tokenPembeli = $transaksi->pembeli->fcm_pembeli ?? null;
        $fcm->sendNotification($tokenPembeli, 'Pesanan Selesai', 'Transaksi Anda telah selesai.');

        foreach ($transaksi->detail_transaksi as $detail) {
            $penitip = $detail->barang->penitip;
            $tokenPenitip = $penitip->fcm_token ?? null;
            $fcm->sendNotification($tokenPenitip, 'Barang Terjual', 'Barang Anda telah berhasil terjual.');
        }

        $this->info("✅ Transaksi ID {$id} berhasil diselesaikan dan notifikasi dikirim.");
        return 0;
    }
}
