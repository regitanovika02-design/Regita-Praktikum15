<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman edit profil (SB Admin 2)
     */
    public function edit(Request $request): View
    {
        // Ambil data user + relasi profiles
        $user = $request->user()->load('profile');

        // Diarahkan ke file baru yang fix berada di folder admin
        return view('admin.profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Memperbarui informasi profil
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:15'],
            'bio'   => ['nullable', 'string'],
        ]);

        $user->name = $request->name;
        $user->save();

        // Amankan jika record di tabel profiles belum ada
        if (!$user->profile) {
            $user->profile()->create();
            $user->refresh();
        }

        $user->profile->update([
            'phone' => $request->phone,
            'bio'   => $request->bio,
        ]);

        return Redirect::route('profile.edit')->with('success', 'Profil penulis berhasil diperbarui!');
    }

    /**
     * Hapus Akun
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        if ($user->profile) {
            $user->profile->delete();
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}