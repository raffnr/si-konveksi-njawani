<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatPesananController extends Controller
{
    public function index()
    {
        $pesanans = Auth::user()->pesanans()->with('detailPesanans.produk')->latest()->get();

        return view('pesanan-saya.index', compact('pesanans'));
    }
}