<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Komisi extends Model
{
    protected $table = 'komisi';
    protected $primaryKey = 'id_komisi';
    public $timestamps = false;

    protected $fillable = [
        'id_komisi',
        'komisi_pegawai',
        'komisi_penitip',
        'komisi_reusemart',
        'id_barang',
        'id_pegawai',
        'id_penitip',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }

    public function penitip()
    {
        return $this->belongsTo(Penitip::class, 'id_penitip');
    }

    public function detailTransaksi()
    {
        return $this->hasOneThrough(
            Detail_transaksi::class,
            Barang::class,
            'id_barang', // Foreign key on Barang table
            'id_barang', // Foreign key on Detail_transaksi table
            'id_barang', // Local key on Komisi table
            'id_barang'  // Local key on Barang table
        );
    }

    // New relationship: Through Barang and Detail_transaksi to Transaksi_penjualan
    public function transaksiPenjualan()
    {
        return $this->hasOneThrough(
            Transaksi_penjualan::class,
            Detail_transaksi::class,
            'id_barang', // Foreign key on Detail_transaksi
            'id_transaksi', // Foreign key on Transaksi_penjualan
            'id_transaksi', // Local key on Komisi (assuming id_barang is foreign key on Komisi)
            'id_transaksi' // Local key on Detail_transaksi
        );
    }
}
