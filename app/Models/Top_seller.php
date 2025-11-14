<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Top_seller extends Model
{
    protected $table = 'top_seller';
    protected $primaryKey = 'id_top_seller';
    public $timestamps = false;

    protected $fillable = [
        'id_top_seller',
        'nama_seller',
        'periode',
        'id_penitip',
    ];

    public function penitip()
    {
        return $this->belongsTo(Penitip::class, 'id_penitip');
    }
}
