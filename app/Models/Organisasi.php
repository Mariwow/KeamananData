<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Organisasi extends Model
{
    protected $table = 'organisasi';
    protected $primaryKey = 'id_organisasi';
    public $incrementing = false; 
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_organisasi',
        'nama_organisasi',
        'alamat_organisasi',
        'email_organisasi',
        'password_organisasi',
        'telp_organisasi',
        'id_jabatan',
    ];

    public function jabatan()
    {
        return $this->hasMany(Jabatan::class, 'id_jabatan');
    }
}
