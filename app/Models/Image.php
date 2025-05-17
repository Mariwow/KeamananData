<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $table = 'image';
    protected $primaryKey = 'image_id';
    public $timestamps = false;

    protected $fillable = [
        'barang_id',
        'directory',
    ];

    // Image.php
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

}
   