<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Penitip;
use App\Services\FcmChannel;
use Carbon\Carbon;

class KirimNotifikasiPenitipan extends Command
{
    protected $signature = 'app:kirim-notifikasi-penitipan';
    protected $description = 'Kirim notifikasi FCM ke penitip untuk H-3 dan Hari H masa penitipan';

    public function handle()
    {
        $today = Carbon::now('Asia/Jakarta')->startOfDay();

        Penitip::with('barang')->each(function ($penitip) use ($today) {
            if (!$penitip->expo_push_token) return;

            foreach ($penitip->barang as $barang) {
                $durasi = $barang->status_perpanjangan === 'ya' ? 60 : 30;
                $tanggalAkhir = Carbon::parse($barang->tanggal_masuk, 'Asia/Jakarta')->addDays($durasi)->startOfDay();

                // ✅ Tambahkan log di dalam foreach barang
                \Log::info("📦 Barang {$barang->nama_barang} | Tanggal Akhir: {$tanggalAkhir->toDateString()} | Hari Ini: {$today->toDateString()}");

                if ($today->equalTo($tanggalAkhir)) {
                    FcmChannel::sendNotification(
                        $penitip->expo_push_token,
                        'Masa Titip Berakhir Hari Ini',
                        "Barang '{$barang->nama_barang}' masa titipnya berakhir hari ini."
                    );
                } elseif ($today->equalTo($tanggalAkhir->copy()->subDays(3))) {
                    FcmChannel::sendNotification(
                        $penitip->expo_push_token,
                        'Masa Titip Akan Berakhir',
                        "Barang '{$barang->nama_barang}' akan berakhir dalam 3 hari."
                    );
                }
            }
        });

        $this->info("Notifikasi penitipan dikirim.");
    }
}