<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PesananController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi data dari form
        $validated = $request->validate([
            'product_id' => 'required|string|exists:produk,id_produk',
            'quantity' => 'required|integer|min:24',
            'jenis_bahan' => 'required|string|max:255',
            'warna_bahan' => 'required|string|max:255',
            'ukuran' => 'required|string|max:255',
            'design_file' => 'nullable|file|mimes:jpg,png,pdf,zip,ai,cdr,psd|max:5120', // max 5MB
        ]);

        // 2. Handle file upload jika ada
        $designPath = null;
        if ($request->hasFile('design_file')) {
            // Simpan file di storage/app/public/designs
            $designPath = $request->file('design_file')->store('designs', 'public');
        }

        // 3. Simpan data ke tabel 'pesanan'
        // Kita belum punya kolom total_biaya, jadi kita skip dulu atau beri nilai default
        $pesanan = Pesanan::create([
            'id_konsumen' => Auth::id(), // ID konsumen yang sedang login
            'tanggal' => now(),
            'referensi_desain' => $designPath,
            'total_biaya' => 0, // Placeholder, bisa dihitung nanti oleh admin
        ]);

        // 4. Simpan data ke tabel 'detail_pesanan'
        DetailPesanan::create([
            'id_pesanan' => $pesanan->id_pesanan,
            'id_produk' => $validated['product_id'],
            'kuantitas' => $validated['quantity'],
            'bahan' => $validated['jenis_bahan'],
            'warna_bahan' => $validated['warna_bahan'],
            'ukuran' => $validated['ukuran'],
        ]);

        // 5. Redirect kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Pesanan Anda telah berhasil dibuat! Kami akan segera menghubungi Anda.');
    }

    public function review(Request $request)
    {
        // 1. Validasi data dari form detail produk
        $validated = $request->validate([
            'product_id' => 'required|string|exists:produk,id_produk',
            'quantity' => 'required|integer|min:24',
            'jenis_bahan' => 'required|string|max:255',
            'warna_bahan' => 'required|string|max:255',
            'ukuran' => 'required|string|max:255',
            'design_file' => 'nullable|file|mimes:jpg,png,pdf,zip,ai,cdr,psd|max:5120',
        ]);

        // Simpan file sementara jika ada
        $designPath = null;
        if ($request->hasFile('design_file')) {
            $designPath = $request->file('design_file')->store('temp_designs', 'public');
        }

        // 2. Ambil data produk dari DB
        $produk = Produk::findOrFail($validated['product_id']);

        // 3. Lakukan kalkulasi
        $subtotal = $produk->harga * $validated['quantity'];
        $down_payment = $subtotal * 0.5; // DP 50%

        // 4. Gabungkan semua data untuk dikirim ke view
        $dataPenawaran = array_merge($validated, [
            'produk' => $produk,
            'subtotal' => $subtotal,
            'down_payment' => $down_payment,
            'design_path' => $designPath,
        ]);

        // 5. Tampilkan view penawaran dengan membawa semua data
        return view('pesanan.penawaran', $dataPenawaran);
    }
}