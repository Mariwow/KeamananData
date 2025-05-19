<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Detail_penitipan extends Model
{
    protected $table = 'detail_penitipan';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'nota_penitipan',
        'id_transaksi_penitipan',
        'id_barang',
    ];

    // Relationships (you may need to customize based on actual related models)
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    public function transaksiPenitipan()
    {
        return $this->belongsTo(Transaksi_penitipan::class, 'id_transaksi_penitipan');
    }
}
