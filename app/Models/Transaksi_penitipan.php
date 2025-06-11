<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Transaksi_penitipan extends Model
{
    protected $table = 'transaksi_penitipan';
    protected $primaryKey = 'id_transaksi_penitipan';
    public $timestamps = false;
    protected $keyType = 'int'; // Sesuai dengan database: int(11)
    public $incrementing = true; // Sesuai dengan database: AUTO_INCREMENT

    protected $fillable = [
        'id_transaksi_penitipan',
        'id_penitip',
        'id_pegawai',
    ];

    // --- RELASI DATABASE ---

    public function penitip()
    {
        return $this->belongsTo(\App\Models\Penitip::class, 'id_penitip');
    }

    public function pegawai()
    {
        return $this->belongsTo(\App\Models\Pegawai::class, 'id_pegawai');
    }

    public function detailPenitipan()
    {
        // Ganti \App\Models\Detail_penitipan menjadi \App\Models\DetailPenitipan
        return $this->hasMany(\App\Models\DetailPenitipan::class, 'id_transaksi_penitipan');
    }

    // --- ATRIBUT CUSTOM (ACCESSOR) ---

    /**
     * ✅ SOLUSI FINAL: Mengambil tanggal dari barang pertama dalam transaksi.
     * Ini adalah logika yang benar sesuai struktur database Anda.
     */
    public function getTanggalTransaksiAttribute()
    {
        // Ambil record detail_penitipan yang pertama
        $firstDetail = $this->detailPenitipan->first();

        // Jika ada detail, dan detail itu punya relasi barang, dan tanggal masuknya ada
        if ($firstDetail && $firstDetail->barang && $firstDetail->barang->tanggal_masuk) {
            // Gunakan tanggal_masuk dari barang tersebut sebagai tanggal transaksi
            return Carbon::parse($firstDetail->barang->tanggal_masuk)->toDateTimeString();
        }

        // Fallback jika tidak ada data sama sekali, kembalikan tanggal hari ini
        return now()->toDateTimeString();
    }

    /**
     * ✅ Accessor status yang aman
     */
    public function getStatusAttribute()
    {
        $firstDetail = $this->detailPenitipan->first();
        if ($firstDetail && $firstDetail->barang) {
            return $firstDetail->barang->status_barang;
        }
        return 'Tidak Diketahui';
    }

    /**
     * ✅ Accessor total harga yang aman
     */
    public function getTotalHargaAttribute()
    {
        return $this->detailPenitipan->sum(function ($detail) {
            if ($detail->barang) {
                return $detail->barang->harga_barang ?? 0;
            }
            return 0;
        });
    }
}