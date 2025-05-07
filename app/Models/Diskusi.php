<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Diskusi extends Model
{
    protected $table = 'diskusi';
    protected $primaryKey = 'id_diskusi';
    public $timestamps = false;

    protected $fillable = [
        'id_diskusi',
        'id_barang',
        'id_penitip',
        'id_pembeli',
        'id_pegawai',
        'chat_diskusi',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    public function penitip()
    {
        return $this->belongsTo(Penitip::class, 'id_penitip');
    }

    public function pembeli()
    {
        return $this->belongsTo(Pembeli::class, 'id_pembeli');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }
}
