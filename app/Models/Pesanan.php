<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'id_konsumen',
        'tanggal',
        'referensi_desain',
        'total_biaya',
        'id_pesanan_midtrans', 
        'status_pembayaran',
        'status_pesanan',
    ];

    // Konversi kolom tanggal menjadi objek Carbon secara otomatis
    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Relasi ke Konsumen.
     */
    public function konsumen()
    {
        return $this->belongsTo(Konsumen::class, 'id_konsumen', 'id_konsumen');
    }

    /**
     * Relasi ke DetailPesanan.
     */
    public function detailPesanans()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    /**
     * Relasi ke UpdatePesanan untuk melihat riwayat.
     */
    public function updateHistory()
    {
        return $this->hasMany(UpdatePesanan::class, 'id_pesanan', 'id_pesanan')->orderBy('tanggal_update', 'desc');
    }

    /**
     * Relasi ke DownPayment.
     */
    public function downPayment()
    {
        return $this->hasOne(DownPayment::class, 'id_pesanan', 'id_pesanan');
    }

    /**
     * Relasi ke Pelunasan.
     */
    public function pelunasan()
    {
        return $this->hasOne(Pelunasan::class, 'id_pesanan', 'id_pesanan');
    }
}
