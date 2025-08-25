<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Midtrans\Snap;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Midtrans\Notification;
use Midtrans\Config;

class PaymentController extends Controller
{
    public function processPayment(Request $request)
{
    // Ambil semua data dari request
    $data = $request->all();
    $produk = Produk::findOrFail($data['product_id']);
    $konsumen = Auth::user();

    // Buat ID Pesanan unik untuk transaksi
    $orderId = 'INV-' . time();

    // Siapkan parameter untuk Midtrans
    $params = [
        'transaction_details' => [
            'order_id' => $orderId,
            'gross_amount' => (int)$data['down_payment'],
        ],
        'item_details' => [[
            'id' => $produk->id_produk,
            'price' => (int)$data['down_payment'],
            'quantity' => 1,
            'name' => 'DP untuk ' . $produk->nama_produk,
        ]],
        'customer_details' => [
            'first_name' => $konsumen->nama,
            'email' => $konsumen->email,
            'phone' => $konsumen->no_telepon,
        ],
        // Tambahkan callback URL di sini
        'callbacks' => [
            'finish' => route('pesanan-saya.index')
        ],
        // Tambahkan data custom untuk disimpan saat notifikasi
        'custom_field1' => json_encode($data),
        'custom_field2' => $konsumen->id_konsumen, // Menyimpan ID konsumen
    ];

    try {
        // GANTI BAGIAN INI: Dari getSnapToken() ke createTransaction()
        $transaction = Snap::createTransaction($params);
        $paymentUrl = $transaction->redirect_url;
        
        // Langsung redirect pengguna ke halaman pembayaran Midtrans
        return redirect($paymentUrl);

    } catch (\Exception $e) {
        // Jika gagal membuat transaksi, kembali dengan pesan error
        return redirect()->back()->with('error', 'Gagal memulai pembayaran: ' . $e->getMessage());
    }
}

    public function handleNotification(Request $request)
{
    // 1. Tambahkan Log untuk Debugging
    // Ini akan mencatat semua data yang masuk dari Midtrans ke file laravel.log
    Log::info('Midtrans notification received:', $request->all());

    // 2. Konfigurasi Server Key Midtrans
    Config::$serverKey = config('services.midtrans.serverKey');
    Config::$isProduction = config('services.midtrans.isProduction');

    try {
        // 3. INI BAGIAN YANG DIPERBAIKI: Buat instance notifikasi DARI INPUT MENTAH
        $notification = new Notification();
        
        // 4. Ambil status dan order_id
        $transactionStatus = $notification->transaction_status;
        $fraudStatus = $notification->fraud_status;
        $orderId = $notification->order_id;
        
        // 5. Verifikasi Keamanan (Signature Key)
        $signatureKey = hash('sha512', $orderId . $notification->status_code . $notification->gross_amount . config('services.midtrans.serverKey'));
        if ($notification->signature_key != $signatureKey) {
            Log::error('Invalid Midtrans signature.', ['order_id' => $orderId]);
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 403);
        }
        
        // 6. Cek apakah pesanan sudah ada untuk menghindari duplikasi data
        $existingOrder = Pesanan::where('id_pesanan_midtrans', $orderId)->first();
        if ($existingOrder) {
            Log::info('Order already exists.', ['order_id' => $orderId]);
            return response()->json(['status' => 'ok', 'message' => 'Order already processed.']);
        }

        // 7. Logika utama berdasarkan status transaksi
        if ($transactionStatus == 'settlement' || ($transactionStatus == 'capture' && $fraudStatus == 'accept')) {
            
            $orderData = json_decode($notification->custom_field1, true);
            $konsumenId = $notification->custom_field2;

            $produk = Produk::find($orderData['product_id']);
            if (!$produk) {
                Log::error('Product not found for order.', ['order_data' => $orderData]);
                return response()->json(['status' => 'error', 'message' => 'Product not found.'], 404);
            }

            // BUAT PESANAN DI DATABASE
            $pesanan = Pesanan::create([
                'id_pesanan_midtrans' => $orderId,
                'id_konsumen' => $konsumenId,
                'tanggal' => now(),
                'referensi_desain' => $orderData['design_path'] ?? null,
                'total_biaya' => (int)$orderData['total_biaya'],
                'status_pembayaran' => 'dp_paid',
                'status_pesanan' => 'diproses',
            ]);

            DetailPesanan::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'id_produk' => $orderData['product_id'],
                'nama_produk' => $produk->nama_produk,
                'kuantitas' => (int)$orderData['quantity'],
                'harga_saat_pesan' => $produk->harga,
                'bahan' => $orderData['jenis_bahan'],
                'warna_bahan' => $orderData['warna_bahan'],
                'ukuran' => $orderData['ukuran'],
            ]);

            Log::info('Order successfully created.', ['order_id' => $orderId, 'pesanan_id' => $pesanan->id_pesanan]);
        }
        
        return response()->json(['status' => 'ok', 'message' => 'Notification processed successfully.']);

    } catch (\Exception $e) {
        // Catat error yang terjadi ke log
        Log::error('Error handling Midtrans notification: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}
}