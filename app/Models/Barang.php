<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Image;
use App\Models\Diskusi;
use App\Models\DetailPenitipan;
use App\Models\Detail_transaksi;
use App\Models\Komisi;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_barang',
        'id_pegawai',
        'id_penitip',
        'id_kategori',
        'nama_barang',
        'berat_barang',
        'deskripsi_barang',
        'harga_barang',
        'garansi',
        'status_barang',
        'status_perpanjangan',
        'tanggal_masuk',
        'tanggal_akhir',
        'batas_ambil',
        'tanggal_ambil',
        'status_rating',
    ];

    public $timestamps = false;

    // Define relationships
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }

    public function penitip()
    {
        return $this->belongsTo(Penitip::class, 'id_penitip');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function donasi()
    {
        return $this->hasOne(Donasi::class, 'id_barang');
    }

    // Add the image relationship
    public function images()
    {
        return $this->hasMany(Image::class, 'barang_id', 'id_barang');
    }
    
    public function diskusiProduk()
    {
        return $this->hasMany(Diskusi::class, 'id_barang', 'id_barang');
    }

    public function detailPenitipan()
    {
        return $this->hasOne(DetailPenitipan::class, 'id_barang', 'id_barang');
    }

    public function detailTransaksi()
    {
        return $this->hasOne(Detail_transaksi::class, 'id_barang');
    }

    public function komisi()
    {
        return $this->hasOne(Komisi::class, 'id_barang');
    }


    public function transaksiPenitipan()
    {
        return $this->hasOneThrough(
            \App\Models\Transaksi_penitipan::class,
            \App\Models\DetailPenitipan::class,
            'id_barang',                 // Foreign key on detail_penitipan
            'id_transaksi_penitipan',   // Foreign key on transaksi_penitipan
            'id_barang',                // Local key on barang
            'id_transaksi_penitipan'    // Local key on detail_penitipan
        );
    }

    public function komisi()
    {
        return $this->hasOne(Komisi::class, 'id_barang', 'id_barang');
    }

    public function detailTransaksi()
    {
        return $this->hasOne(Detail_transaksi::class, 'id_barang', 'id_barang');
    }


}