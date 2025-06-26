<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class Penitip extends Model
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $table = 'penitip';
    protected $primaryKey = 'id_penitip';
    public $incrementing = false;
    protected $keyType = 'string';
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
        'no_ktp',
        'foto_ktp',
        'id_jabatan',
        'saldo',
        'fcm_token',
        'alamat_penitip',
        'nominal',
    ];

    public function jabatan()
    {
        return $this->hasMany(Jabatan::class, 'id_jabatan');
    }
  
    public function transaksiPenitipan()
    {
        return $this->hasMany(Transaksi_penitipan::class, 'id_penitip');
    }

    public function barang()
    {
        return $this->hasMany(Barang::class, 'id_penitip');
    }
}
