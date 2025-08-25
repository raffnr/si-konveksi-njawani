<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpdatePesanan extends Model
{
    use HasFactory;

    protected $table = 'update_pesanan';

    // Kita buat agar updated_at tidak diisi otomatis, karena sudah ada 'tanggal_update'
    const UPDATED_AT = null;

    protected $fillable = [
        'id_pesanan',
        'id_admin',
        'status_pesanan',
        'tanggal_update',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }
}
