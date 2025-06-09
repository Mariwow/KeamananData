<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Klaim_merchandise extends Model
{
    protected $table = 'klaim_merchandise';
    protected $primaryKey = 'id_klaim';
    public $timestamps = false;

    protected $fillable = [
        'id_klaim',
        'id_pembeli',
        'id_merchandise',
        'tanggal_klaim',
        'jumlah_klaim',
        'tanggal_ambil',
        'status_klaim',
    ];

    public function pembeli()
    {
        return $this->belongsTo(Pembeli::class, 'id_pembeli');
    }

    public function merchandise()
    {
        return $this->belongsTo(Merchandise::class, 'id_merchandise');
    }

}
