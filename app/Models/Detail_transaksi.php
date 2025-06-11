<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Transaksi_penjualan;
use App\Models\Barang;
class Detail_transaksi extends Model
{
    protected $table = 'detail_transaksi';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'nota_transaksi',
        'id_transaksi',
        'id_barang',
    ];

    // Relationships (you may need to customize based on actual related models)
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi_penjualan::class, 'id_transaksi');
    }

}
