<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    use HasFactory;

    protected $table = 'detail_pesanan';

    // Karena ini pivot table tanpa primary key 'id', kita non-aktifkan incrementing
    public $incrementing = false;
    // Dan kita tidak perlu mendefinisikan primary key di sini

    // Kita harus membuat model ini tidak memiliki kolom created_at dan updated_at jika tidak ada di migrasi
    public $timestamps = false; // Atau true jika ada di migrasi Anda

    protected $fillable = [
        'id_pesanan',
        'id_produk',
        'nama_produk',
        'kuantitas',
        'harga_saat_pesan',
        'bahan',
        'warna_bahan',
        'ukuran',
    ];

    /**
     * Relasi ke Pesanan.
     */
    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    /**
     * Relasi ke Produk.
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
