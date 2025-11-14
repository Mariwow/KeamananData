<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Request_donasi extends Model
{
    protected $table = 'request_donasi';
    protected $primaryKey = 'id_request';
    public $timestamps = false;

    protected $fillable = [
        'id_request',
        'tgl_request',
        'id_organisasi',
        'barang_request',
        'status_request',
    ];

    public function organisasi()
    {
        return $this->belongsTo(Organisasi::class, 'id_organisasi');
    }
}
