<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
        'garansi',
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

    // Add the image relationship
    public function image()
    {
        return $this->hasOne(Image::class, 'barang_id', 'id_barang');
    }
    public function diskusiProduk()
    {
        return $this->hasMany(Diskusi::class, 'id_barang', 'id_barang');
    }

}
   