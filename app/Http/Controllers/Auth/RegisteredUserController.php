<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Konsumen; // 1. PASTIKAN MENGGUNAKAN MODEL KONSUMEN
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        // Method ini tidak perlu diubah, biarkan seperti ini
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 2. KITA AKAN MENGUBAH BAGIAN VALIDASI DI BAWAH INI
        $request->validate([
            'nama' => ['required', 'string', 'max:255'], // Menggunakan 'nama' sesuai form
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.Konsumen::class],
            'no_telepon' => ['required', 'string', 'max:15'], // Menambahkan validasi untuk no_telepon
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 3. KITA AKAN MENGUBAH BAGIAN PEMBUATAN USER DI BAWAH INI
        $user = Konsumen::create([
            'nama' => $request->nama, // Menggunakan 'nama'
            'email' => $request->email,
            'no_telepon' => $request->no_telepon, // Menambahkan 'no_telepon'
            'password' => Hash::make($request->password),
        ]);

        // Sisa kode di bawah ini tidak perlu diubah
        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}