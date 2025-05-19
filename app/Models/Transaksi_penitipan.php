<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi_penitipan extends Model
{
    protected $table = 'transaksi_penitipan';
    protected $primaryKey = 'id_transaksi_penitipan';
    public $timestamps = false;

    protected $fillable = [
        'id_transaksi_penitipan',
        'id_penitip',
        'id_pegawai',
        'tanggal_masuk',
        'tanggal_akhir',
        'batas_ambil',
    ];

    public function penitip()
    {
        return $this->belongsTo(Penitip::class, 'id_penitip');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }

    public function detailPenitipan()
    {
        return $this->hasMany(Detail_penitipan::class, 'id_transaksi_penitipan');
    }
}
