<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Barang;
use Illuminate\Support\Carbon;

class UpdateStatusDonasi extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'barang:update-donasi';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mengubah status barang yang tidak diambil penitip menjadi "Barang Untuk Donasi"';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai proses pengecekan barang untuk donasi...');

        // Tentukan tanggal hari ini
        $today = Carbon::today();

        // Cari barang yang memenuhi kriteria untuk didonasikan
        $barangUntukDonasi = Barang::where(function ($query) use ($today) {
            // Kondisi 1: Lewat > 7 hari dari tanggal_akhir
            $query->where('tanggal_akhir', '<', $today->copy()->subDays(7))
                  // ATAU Kondisi 2: Sudah melewati batas_ambil
                  ->orWhere('batas_ambil', '<', $today);
        })
        // Dan pastikan barang tersebut belum diambil kembali atau sudah jadi donasi
        ->where('status_barang', '!=', 'Diambil Kembali')
        ->where('status_barang', '!=', 'Barang Untuk Donasi')
        ->whereNull('tanggal_ambil');

        // Hitung jumlah barang yang akan diupdate untuk ditampilkan di log
        $count = $barangUntukDonasi->count();

        if ($count > 0) {
            // Lakukan update massal
            $barangUntukDonasi->update(['status_barang' => 'Barang Untuk Donasi']);
            $this->info("{$count} barang telah berhasil diubah statusnya menjadi 'Barang Untuk Donasi'.");
        } else {
            $this->info('Tidak ada barang yang perlu diubah statusnya saat ini.');
        }

        $this->info('Proses selesai.');

        return 0; // Mengembalikan 0 menandakan command berhasil
    }
}