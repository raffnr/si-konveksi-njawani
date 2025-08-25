<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profil.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        // $user akan berisi instance dari model Konsumen yang sedang login
        $user = $request->user();

        // Validasi data yang masuk
        $validatedData = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            // Rule ini memastikan email unik, tetapi mengabaikan email milik pengguna saat ini
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('konsumen')->ignore($user->id_konsumen, 'id_konsumen')],
            'no_telepon' => ['required', 'string', 'max:15'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ]);

        // Mengisi dan menyimpan data baru
        $user->fill($validatedData);

        // Jika email diubah, reset verifikasi email (opsional)
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        // Kembali ke halaman profil dengan pesan sukses
        return redirect()->route('profil.edit')->with('status', 'profil-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
