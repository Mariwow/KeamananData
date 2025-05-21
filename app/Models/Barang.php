<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Image;
use App\Models\Diskusi;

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
        'tanggal_garansi',
        'status_barang',
        'tanggal_masuk',
        'tanggal_akhir',
        'batas_ambil'
    ];

    public $timestamps = false;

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
        return $this->hasOne(Detail_penitipan::class, 'id_barang');
    }

}
   