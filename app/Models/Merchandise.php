<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Merchandise extends Model
{
    protected $table = 'merchandise';
    protected $primaryKey = 'id_merchandise';
    public $timestamps = false;

    protected $fillable = [
        'id_merchandise',
        'nama_merchandise',
        'stock_merchandise',
        'poin_merchandise',
        'foto_merchandise',
    ];

    public function klaimMerchandises()
    {
        return $this->hasMany(Klaim_merchandise::class, 'id_klaim');
    }
}
