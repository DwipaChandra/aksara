<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function show(): View
    {
        $user = Auth::user();

        return view('account.show', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'theme' => ['sometimes', 'required', 'in:light,dark'],
            'current_password' => ['nullable', 'required_with:new_password'],
            'new_password' => ['nullable', Password::min(6), 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'current_password.required_with' => 'Kata sandi saat ini harus diisi jika ingin mengganti kata sandi.',
        ]);

        if (! empty($validated['new_password'])) {
            if (! Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors([
                    'current_password' => 'Kata sandi saat ini salah.',
                ]);
            }
            $user->password = Hash::make($validated['new_password']);
        }

        $user->name = $validated['name'];
        $user->bio = $validated['bio'];
        $user->theme = $validated['theme'] ?? ($user->theme ?? 'light');
        $user->save();

        return back()->with('success', 'Pengaturan profil Anda berhasil diperbarui.');
    }
}
