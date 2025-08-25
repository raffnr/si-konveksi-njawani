<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RiwayatPesananController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profil.destroy');
});

Route::middleware(['auth'])->prefix('produk')->name('produk.')->group(function () {
    Route::get('/', [ProdukController::class, 'index'])->name('index');
    Route::get('/{produk}', [ProdukController::class, 'show'])->name('show');
});

Route::post('/pesanan/review', [PesananController::class, 'review'])->middleware('auth')->name('pesanan.review');

Route::post('/pembayaran/proses', [PaymentController::class, 'processPayment'])->middleware('auth')->name('payment.process');

Route::post('/midtrans/notification', [PaymentController::class, 'handleNotification']);

Route::get('/pesanan-saya', [RiwayatPesananController::class, 'index'])
    ->middleware('auth')
    ->name('pesanan-saya.index');

require __DIR__.'/auth.php';
