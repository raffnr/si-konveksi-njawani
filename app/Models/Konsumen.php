<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Konsumen extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'konsumen';
    protected $primaryKey = 'id_konsumen';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_telepon',
        'alamat',
        'foto_profil'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relasi one-to-many ke model Pesanan.
     * Satu Konsumen bisa memiliki banyak Pesanan.
     */
    public function pesanans()
    {
        return $this->hasMany(Pesanan::class, 'id_konsumen', 'id_konsumen');
    }
}
