<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pegawai extends Model
{
    protected $table = 'pegawai';
    protected $primaryKey = 'id_pegawai';
    public $timestamps = false;

    protected $fillable = [
        'id_penitip',
        'nama_penitip',
        'email_penitip',
        'password_penitip',
        'telp_penitip',
        'rating_penitip',
        'poin_penitip',
        'badge_penitip',
        'id_jabatan',

    ];

    public function jabatan()
    {
        return $this->hasMany(Jabatan::class, 'id_jabatan');
    }
}
