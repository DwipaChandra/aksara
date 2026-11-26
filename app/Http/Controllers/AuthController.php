<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman autentikasi untuk masuk (login).
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }

        return view('auth.auth', [
            'initialTab' => 'login',
        ]);
    }

    /**
     * Tampilkan halaman autentikasi untuk pendaftaran (register).
     */
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.auth', [
            'initialTab' => 'register',
        ]);
    }

    /**
     * Proses masuk ke akun. Mendukung pengiriman formulir biasa dan realtime JSON via fetch/AJAX.
     */
    public function login(Request $request): JsonResponse|RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Email atau username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $loginInput = trim($credentials['login']);
        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $user = User::where($field, strtolower($loginInput))
            ->orWhere($field, $loginInput)
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            if ($request->expectsJson() || $request->isXmlHttpRequest()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kombinasi akun atau kata sandi tidak cocok.',
                    'errors' => [
                        'login' => ['Kombinasi akun atau kata sandi tidak cocok.'],
                    ],
                ], 422);
            }

            return back()->withErrors([
                'login' => 'Kombinasi akun atau kata sandi tidak cocok.',
            ])->onlyInput('login');
        }

        if (! $user->is_active) {
            if ($request->expectsJson() || $request->isXmlHttpRequest()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun Anda dinonaktifkan oleh administrator.',
                    'errors' => [
                        'login' => ['Akun Anda dinonaktifkan oleh administrator.'],
                    ],
                ], 403);
            }

            return back()->withErrors([
                'login' => 'Akun Anda dinonaktifkan oleh administrator.',
            ])->onlyInput('login');
        }

        Auth::login($user);
        $request->session()->regenerate();

        $destination = $user->isAdmin()
            ? route('admin.dashboard')
            : redirect()->intended(route('home'))->getTargetUrl();

        if ($request->expectsJson() || $request->isXmlHttpRequest()) {
            return response()->json([
                'success' => true,
                'message' => 'Selamat datang kembali, '.$user->name.'!',
                'redirect' => $destination,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'role' => $user->role,
                ],
            ]);
        }

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang di Admin Control Panel.');
        }

        return redirect()->intended(route('home'))
            ->with('success', 'Selamat datang kembali, '.$user->name.'.');
    }

    /**
     * Proses pendaftaran akun baru langsung tersimpan realtime ke basis data.
     */
    public function register(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username ini sudah digunakan.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'username' => strtolower(trim($validated['username'])),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        if ($request->expectsJson() || $request->isXmlHttpRequest()) {
            return response()->json([
                'success' => true,
                'message' => 'Akun berhasil dibuat dan tersimpan ke database. Mengalihkan...',
                'redirect' => route('home'),
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'role' => $user->role,
                ],
            ]);
        }

        return redirect()->route('home')->with('success', 'Akun berhasil dibuat. Selamat datang di Aksara!');
    }

    /**
     * Pengecekan realtime ketersediaan username di basis data.
     */
    public function checkUsername(Request $request): JsonResponse
    {
        $raw = trim((string) $request->query('username', ''));

        if ($raw === '') {
            return response()->json([
                'status' => 'empty',
                'available' => false,
                'message' => 'Masukkan username yang ingin digunakan.',
            ]);
        }

        if (strlen($raw) < 3) {
            return response()->json([
                'status' => 'invalid',
                'available' => false,
                'message' => 'Username minimal 3 karakter.',
            ]);
        }

        if (strlen($raw) > 50) {
            return response()->json([
                'status' => 'invalid',
                'available' => false,
                'message' => 'Username maksimal 50 karakter.',
            ]);
        }

        if (! preg_match('/^[a-zA-Z0-9_\-]+$/', $raw)) {
            return response()->json([
                'status' => 'invalid',
                'available' => false,
                'message' => 'Hanya huruf, angka, tanda hubung (-), dan garis bawah (_).',
            ]);
        }

        $exists = User::where('username', strtolower($raw))->exists();

        return response()->json([
            'status' => $exists ? 'taken' : 'available',
            'available' => ! $exists,
            'message' => $exists ? 'Username ini sudah digunakan.' : 'Username tersedia!',
        ]);
    }

    /**
     * Pengecekan realtime ketersediaan email di basis data.
     */
    public function checkEmail(Request $request): JsonResponse
    {
        $raw = trim((string) $request->query('email', ''));

        if ($raw === '') {
            return response()->json([
                'status' => 'empty',
                'available' => false,
                'message' => 'Masukkan alamat email.',
            ]);
        }

        if (! filter_var($raw, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'status' => 'invalid',
                'available' => false,
                'message' => 'Format email belum valid.',
            ]);
        }

        $exists = User::where('email', strtolower($raw))->exists();

        return response()->json([
            'status' => $exists ? 'taken' : 'available',
            'available' => ! $exists,
            'message' => $exists ? 'Email ini sudah terdaftar.' : 'Email dapat digunakan!',
        ]);
    }

    /**
     * Keluar dari sesi (logout).
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Anda telah keluar dari sesi.');
    }
}
