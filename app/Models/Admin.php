<?php

namespace App\Models;


use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{

    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'admin';

    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'nama',
        'userName',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function produks()
    {
        return $this->hasMany(Produk::class, 'id_admin', 'id_admin');
    }
}
