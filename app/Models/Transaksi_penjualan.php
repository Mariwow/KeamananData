<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi_penjualan extends Model
{
    protected $table = 'transaksi_penjualan';
    protected $primaryKey = 'id_transaksi';
    public $timestamps = false;

    protected $fillable = [
        'id_transaksi',
        'id_pembeli',
        'id_pegawai',
        'tanggal_pesan',
        'tanggal_lunas',
        'tanggal_kirim_ambil',
        'metode_pengiriman',
        'alamat_pengiriman',
        'total_harga_barang',
        'ongkos_kirim',
        'total_harga',
        'potongan_poin',
        'total_setelah_poin',
        'bukti_transfer',
        'poin_pesanan',
        'total_poin',
        'status_transaksi',
        'batas_transaksi',
        'id_kurir',
    ];

    // Relationships
    public function pembeli()
    {
        return $this->belongsTo(Pembeli::class, 'id_pembeli');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }

    public function detail_transaksi()
    {
        return $this->hasMany(Detail_transaksi::class, 'id_transaksi');
    }

    public function kurir()
    {
        return $this->belongsTo(Pegawai::class, 'id_kurir');
    }

}
