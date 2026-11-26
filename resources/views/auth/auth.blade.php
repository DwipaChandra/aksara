<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ ($initialTab ?? 'login') === 'register' ? 'Daftar Akun Baru' : 'Masuk ke Akun' }} — Aksara</title>

    <!-- Google Fonts: Playfair Display, Lora, & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=Playfair+Display:ital,wght@0,500..900;1,500..900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .font-serif-editorial {
            font-family: 'Playfair Display', 'Lora', Georgia, serif;
        }
        .font-subheadline {
            font-family: 'Lora', Georgia, serif;
        }
    </style>
</head>
<body class="bg-[#FAF9F6] text-stone-900 antialiased min-h-screen flex flex-col justify-between selection:bg-stone-900 selection:text-white relative overflow-x-hidden">

    <!-- Ambient Subtle Background Glows -->
    <div class="absolute top-0 right-1/4 w-96 h-96 bg-amber-100/40 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="absolute bottom-10 left-1/4 w-96 h-96 bg-orange-100/30 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <!-- Top Navigation Header -->
    <header class="w-full border-b border-stone-200/80 bg-[#FAF9F6]/90 backdrop-blur-sm sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-6 sm:px-10 lg:px-16 py-3.5 sm:py-4 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('landing') }}" class="flex items-center gap-2 group" title="Kembali ke Landing Page Aksara">
                <span class="text-stone-900 text-xs sm:text-sm select-none leading-none" aria-hidden="true">&#9660;</span>
                <span class="font-serif-editorial font-bold text-xl sm:text-2xl tracking-tight text-stone-900">AKSARA</span>
            </a>

            <!-- Back to Landing Link -->
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-[13px] font-medium text-stone-600 hover:text-stone-900 transition-colors">
                <span>&larr;</span>
                <span>Kembali ke Halaman Depan</span>
            </a>
        </div>
    </header>

    <!-- Main Auth Center Stage -->
    <main class="flex-1 flex items-center justify-center px-4 sm:px-6 py-10 sm:py-14 z-10">
        <div class="w-full max-w-[460px]">
            <!-- Main Auth Card -->
            <div class="bg-white/95 backdrop-blur-md border border-stone-200/90 rounded-2xl p-6 sm:p-9 shadow-[0_12px_40px_-15px_rgba(28,25,23,0.08)]">
                
                <!-- Card Header -->
                <div class="text-center mb-7">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-stone-100 text-stone-900 mb-3 border border-stone-200/60">
                        <svg class="w-5 h-5 text-stone-800" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <h1 id="authTitle" class="font-serif-editorial font-bold text-2xl sm:text-[26px] text-stone-900 tracking-tight">
                        {{ ($initialTab ?? 'login') === 'register' ? 'Buat Akun Baru' : 'Masuk ke Akun' }}
                    </h1>
                    <p id="authSubtitle" class="font-subheadline text-xs sm:text-[13px] text-stone-500 mt-1.5 leading-relaxed">
                        {{ ($initialTab ?? 'register') === 'register' ? 'Daftarkan akun untuk membaca, menyimpan, dan menulis karya Anda.' : 'Lanjutkan membaca dan mengelola tulisan Anda di Aksara.' }}
                    </p>
                </div>

                <!-- Tab Segmented Control -->
                <div class="grid grid-cols-2 p-1 bg-stone-100 rounded-xl mb-6 border border-stone-200/60 select-none">
                    <button type="button" 
                            id="tabBtnLogin"
                            class="py-2 text-xs sm:text-[13px] font-semibold rounded-lg transition-all duration-200 flex items-center justify-center gap-1.5 cursor-pointer {{ ($initialTab ?? 'login') === 'login' ? 'bg-white text-stone-900 shadow-xs' : 'text-stone-500 hover:text-stone-900' }}">
                        <span>Masuk</span>
                    </button>
                    <button type="button" 
                            id="tabBtnRegister"
                            class="py-2 text-xs sm:text-[13px] font-semibold rounded-lg transition-all duration-200 flex items-center justify-center gap-1.5 cursor-pointer {{ ($initialTab ?? 'login') === 'register' ? 'bg-white text-stone-900 shadow-xs' : 'text-stone-500 hover:text-stone-900' }}">
                        <span>Daftar Akun</span>
                    </button>
                </div>

                <!-- Global Live Feedback Alerts -->
                <div id="liveAlertBox" class="hidden mb-5">
                    <div id="liveAlertInner" class="p-3.5 rounded-lg text-xs leading-relaxed flex items-start gap-2.5 border">
                        <span id="liveAlertIcon" class="shrink-0 mt-0.5"></span>
                        <div id="liveAlertMsg" class="flex-1 font-medium"></div>
                    </div>
                </div>

                <!-- Server Flash Feedback (Fallback) -->
                @if(session('success'))
                    <div class="mb-5 p-3.5 rounded-lg text-xs leading-relaxed flex items-start gap-2.5 bg-green-50 text-green-800 border border-green-200">
                        <svg class="w-4 h-4 text-green-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-5 p-3.5 rounded-lg text-xs leading-relaxed flex items-start gap-2.5 bg-red-50 text-red-800 border border-red-200">
                        <svg class="w-4 h-4 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 p-3.5 rounded-lg text-xs leading-relaxed bg-red-50 text-red-800 border border-red-200">
                        <div class="font-semibold mb-1">Periksa kembali data Anda:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- ============================================== -->
                <!-- 1. LOGIN FORM PANEL                            -->
                <!-- ============================================== -->
                <div id="panelLogin" class="{{ ($initialTab ?? 'login') === 'login' ? 'block' : 'hidden' }}">
                    <form id="formLogin" method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf

                        <!-- Login Field (Email or Username) -->
                        <div>
                            <label for="loginField" class="block text-xs font-semibold text-stone-800 mb-1.5">
                                Email atau Username
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                </span>
                                <input type="text" 
                                       id="loginField" 
                                       name="login" 
                                       value="{{ old('login') }}" 
                                       required 
                                       autocomplete="username"
                                       placeholder="nama@email.com atau username"
                                       class="w-full pl-9 pr-3 py-2.5 text-xs sm:text-[13px] bg-stone-50 border border-stone-200 rounded-lg focus:bg-white focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition">
                            </div>
                            <p id="error-login" class="text-[11px] text-red-600 mt-1 hidden"></p>
                        </div>

                        <!-- Password Field -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="loginPassword" class="block text-xs font-semibold text-stone-800">
                                    Kata Sandi
                                </label>
                            </div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                                    </svg>
                                </span>
                                <input type="password" 
                                       id="loginPassword" 
                                       name="password" 
                                       required 
                                       autocomplete="current-password"
                                       placeholder="••••••••"
                                       class="w-full pl-9 pr-10 py-2.5 text-xs sm:text-[13px] bg-stone-50 border border-stone-200 rounded-lg focus:bg-white focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition">
                                <button type="button" 
                                        class="toggle-password-btn absolute inset-y-0 right-0 pr-3 flex items-center text-stone-400 hover:text-stone-700 transition"
                                        data-target="loginPassword"
                                        title="Tampilkan / Sembunyikan sandi">
                                    <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                    <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                                </button>
                            </div>
                            <p id="error-password" class="text-[11px] text-red-600 mt-1 hidden"></p>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                id="btnSubmitLogin"
                                class="w-full mt-2 py-2.5 px-4 bg-stone-900 text-[#FAF9F6] text-xs sm:text-[13px] font-semibold rounded-lg hover:bg-stone-800 transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer shadow-sm">
                            <span class="btn-spinner hidden">
                                <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                            </span>
                            <span class="btn-text">Masuk ke Aksara</span>
                        </button>
                    </form>

                    <!-- Toggle to Register Link -->
                    <div class="mt-6 text-center text-xs text-stone-500">
                        Belum memiliki akun?
                        <button type="button" 
                                onclick="switchAuthTab('register')" 
                                class="font-semibold text-stone-900 hover:underline cursor-pointer ml-1">
                            Daftar di sini
                        </button>
                    </div>
                </div>

                <!-- ============================================== -->
                <!-- 2. REGISTER FORM PANEL                         -->
                <!-- ============================================== -->
                <div id="panelRegister" class="{{ ($initialTab ?? 'login') === 'register' ? 'block' : 'hidden' }}">
                    <form id="formRegister" method="POST" action="{{ route('register') }}" class="space-y-4">
                        @csrf

                        <!-- Full Name Field -->
                        <div>
                            <label for="regName" class="block text-xs font-semibold text-stone-800 mb-1.5">
                                Nama Lengkap
                            </label>
                            <input type="text" 
                                   id="regName" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required 
                                   autocomplete="name"
                                   placeholder="Contoh: Pramoedya Ananta"
                                   class="w-full px-3 py-2.5 text-xs sm:text-[13px] bg-stone-50 border border-stone-200 rounded-lg focus:bg-white focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition">
                            <p id="reg-error-name" class="text-[11px] text-red-600 mt-1 hidden"></p>
                        </div>

                        <!-- Username Field with Real-time DB Availability Checker -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="regUsername" class="block text-xs font-semibold text-stone-800">
                                    Username
                                </label>
                                <span id="usernameCheckBadge" class="text-[11px] font-medium hidden"></span>
                            </div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400 text-xs">@</span>
                                <input type="text" 
                                       id="regUsername" 
                                       name="username" 
                                       value="{{ old('username') }}" 
                                       required 
                                       autocomplete="username"
                                       placeholder="nama_pengguna"
                                       class="w-full pl-7 pr-3 py-2.5 text-xs sm:text-[13px] bg-stone-50 border border-stone-200 rounded-lg focus:bg-white focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition">
                            </div>
                            <p id="reg-error-username" class="text-[11px] text-red-600 mt-1 hidden"></p>
                            <p class="text-[11px] text-stone-400 mt-1">Huruf kecil, angka, atau garis bawah (_).</p>
                        </div>

                        <!-- Email Field with Real-time DB Availability Checker -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="regEmail" class="block text-xs font-semibold text-stone-800">
                                    Alamat Email
                                </label>
                                <span id="emailCheckBadge" class="text-[11px] font-medium hidden"></span>
                            </div>
                            <input type="email" 
                                   id="regEmail" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autocomplete="email"
                                   placeholder="nama@domain.com"
                                   class="w-full px-3 py-2.5 text-xs sm:text-[13px] bg-stone-50 border border-stone-200 rounded-lg focus:bg-white focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition">
                            <p id="reg-error-email" class="text-[11px] text-red-600 mt-1 hidden"></p>
                        </div>

                        <!-- Password Field with Strength Indicator -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="regPassword" class="block text-xs font-semibold text-stone-800">
                                    Kata Sandi (Minimal 6 karakter)
                                </label>
                                <span id="passStrengthLabel" class="text-[11px] font-medium text-stone-400"></span>
                            </div>
                            <div class="relative">
                                <input type="password" 
                                       id="regPassword" 
                                       name="password" 
                                       required 
                                       autocomplete="new-password"
                                       placeholder="••••••••"
                                       class="w-full pl-3 pr-10 py-2.5 text-xs sm:text-[13px] bg-stone-50 border border-stone-200 rounded-lg focus:bg-white focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition">
                                <button type="button" 
                                        class="toggle-password-btn absolute inset-y-0 right-0 pr-3 flex items-center text-stone-400 hover:text-stone-700 transition"
                                        data-target="regPassword"
                                        title="Tampilkan / Sembunyikan sandi">
                                    <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                    <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                                </button>
                            </div>
                            <!-- Strength Bar -->
                            <div class="grid grid-cols-3 gap-1.5 mt-1.5 h-1">
                                <div id="passBar1" class="h-full bg-stone-200 rounded-full transition-colors duration-200"></div>
                                <div id="passBar2" class="h-full bg-stone-200 rounded-full transition-colors duration-200"></div>
                                <div id="passBar3" class="h-full bg-stone-200 rounded-full transition-colors duration-200"></div>
                            </div>
                            <p id="reg-error-password" class="text-[11px] text-red-600 mt-1 hidden"></p>
                        </div>

                        <!-- Confirm Password Field -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="regPasswordConfirm" class="block text-xs font-semibold text-stone-800">
                                    Konfirmasi Kata Sandi
                                </label>
                                <span id="passMatchBadge" class="text-[11px] font-medium hidden"></span>
                            </div>
                            <div class="relative">
                                <input type="password" 
                                       id="regPasswordConfirm" 
                                       name="password_confirmation" 
                                       required 
                                       autocomplete="new-password"
                                       placeholder="••••••••"
                                       class="w-full pl-3 pr-10 py-2.5 text-xs sm:text-[13px] bg-stone-50 border border-stone-200 rounded-lg focus:bg-white focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition">
                                <button type="button" 
                                        class="toggle-password-btn absolute inset-y-0 right-0 pr-3 flex items-center text-stone-400 hover:text-stone-700 transition"
                                        data-target="regPasswordConfirm"
                                        title="Tampilkan / Sembunyikan sandi">
                                    <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                    <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                                </button>
                            </div>
                            <p id="reg-error-password_confirmation" class="text-[11px] text-red-600 mt-1 hidden"></p>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                id="btnSubmitRegister"
                                class="w-full mt-3 py-2.5 px-4 bg-stone-900 text-[#FAF9F6] text-xs sm:text-[13px] font-semibold rounded-lg hover:bg-stone-800 transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer shadow-sm">
                            <span class="btn-spinner hidden">
                                <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                            </span>
                            <span class="btn-text">Daftar Akun Baru</span>
                        </button>
                    </form>

                    <!-- Toggle to Login Link -->
                    <div class="mt-6 text-center text-xs text-stone-500">
                        Sudah memiliki akun?
                        <button type="button" 
                                onclick="switchAuthTab('login')" 
                                class="font-semibold text-stone-900 hover:underline cursor-pointer ml-1">
                            Masuk di sini
                        </button>
                    </div>
                </div>

            </div>

            <!-- Footer Meta Text -->
            <p class="text-center text-xs text-stone-400 mt-6 font-medium">
                &copy; {{ date('Y') }} Aksara &mdash; Platform Literasi &amp; Publikasi Mandiri
            </p>
        </div>
    </main>

    <!-- Real-time Auth Controller Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const checkUsernameUrl = "{{ route('auth.check-username') }}";
            const checkEmailUrl = "{{ route('auth.check-email') }}";

            // Elements
            const tabBtnLogin = document.getElementById('tabBtnLogin');
            const tabBtnRegister = document.getElementById('tabBtnRegister');
            const panelLogin = document.getElementById('panelLogin');
            const panelRegister = document.getElementById('panelRegister');
            const authTitle = document.getElementById('authTitle');
            const authSubtitle = document.getElementById('authSubtitle');

            const liveAlertBox = document.getElementById('liveAlertBox');
            const liveAlertInner = document.getElementById('liveAlertInner');
            const liveAlertIcon = document.getElementById('liveAlertIcon');
            const liveAlertMsg = document.getElementById('liveAlertMsg');

            // 1. Tab Switching Function
            window.switchAuthTab = function(tab) {
                hideAlert();
                if (tab === 'register') {
                    panelLogin.classList.add('hidden');
                    panelRegister.classList.remove('hidden');

                    tabBtnRegister.classList.add('bg-white', 'text-stone-900', 'shadow-xs');
                    tabBtnRegister.classList.remove('text-stone-500');

                    tabBtnLogin.classList.remove('bg-white', 'text-stone-900', 'shadow-xs');
                    tabBtnLogin.classList.add('text-stone-500');

                    authTitle.textContent = 'Buat Akun Baru';
                    authSubtitle.textContent = 'Daftarkan akun untuk membaca, menyimpan, dan menulis karya Anda.';
                    document.title = 'Daftar Akun Baru — Aksara';
                    history.replaceState(null, '', '{{ route("register") }}');
                } else {
                    panelRegister.classList.add('hidden');
                    panelLogin.classList.remove('hidden');

                    tabBtnLogin.classList.add('bg-white', 'text-stone-900', 'shadow-xs');
                    tabBtnLogin.classList.remove('text-stone-500');

                    tabBtnRegister.classList.remove('bg-white', 'text-stone-900', 'shadow-xs');
                    tabBtnRegister.classList.add('text-stone-500');

                    authTitle.textContent = 'Masuk ke Akun';
                    authSubtitle.textContent = 'Lanjutkan membaca dan mengelola tulisan Anda di Aksara.';
                    document.title = 'Masuk ke Akun — Aksara';
                    history.replaceState(null, '', '{{ route("login") }}');
                }
            };

            tabBtnLogin.addEventListener('click', () => switchAuthTab('login'));
            tabBtnRegister.addEventListener('click', () => switchAuthTab('register'));

            // 2. Alert Notification Helpers
            function showAlert(type, message) {
                liveAlertBox.classList.remove('hidden');
                if (type === 'error') {
                    liveAlertInner.className = 'p-3.5 rounded-lg text-xs leading-relaxed flex items-start gap-2.5 bg-red-50 text-red-800 border border-red-200';
                    liveAlertIcon.innerHTML = '<svg class="w-4 h-4 text-red-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>';
                } else {
                    liveAlertInner.className = 'p-3.5 rounded-lg text-xs leading-relaxed flex items-start gap-2.5 bg-green-50 text-green-800 border border-green-200';
                    liveAlertIcon.innerHTML = '<svg class="w-4 h-4 text-green-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
                }
                liveAlertMsg.textContent = message;
            }

            function hideAlert() {
                liveAlertBox.classList.add('hidden');
                liveAlertMsg.textContent = '';
            }

            // 3. Password Visibility Toggles
            document.querySelectorAll('.toggle-password-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const targetId = btn.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    if (!input) return;

                    const eyeOpen = btn.querySelector('.eye-open');
                    const eyeClosed = btn.querySelector('.eye-closed');

                    if (input.type === 'password') {
                        input.type = 'text';
                        eyeOpen?.classList.add('hidden');
                        eyeClosed?.classList.remove('hidden');
                    } else {
                        input.type = 'password';
                        eyeOpen?.classList.remove('hidden');
                        eyeClosed?.classList.add('hidden');
                    }
                });
            });

            // 4. Real-time DB Username Availability Checker
            const regUsername = document.getElementById('regUsername');
            const usernameBadge = document.getElementById('usernameCheckBadge');
            let usernameTimer = null;

            if (regUsername && usernameBadge) {
                regUsername.addEventListener('input', () => {
                    clearTimeout(usernameTimer);
                    const val = regUsername.value.trim();

                    if (!val) {
                        usernameBadge.classList.add('hidden');
                        return;
                    }

                    usernameBadge.classList.remove('hidden', 'text-green-600', 'text-red-600');
                    usernameBadge.classList.add('text-stone-400');
                    usernameBadge.textContent = 'Memeriksa ke database...';

                    usernameTimer = setTimeout(async () => {
                        try {
                            const res = await fetch(`${checkUsernameUrl}?username=${encodeURIComponent(val)}`);
                            const data = await res.json();
                            usernameBadge.classList.remove('text-stone-400', 'text-green-600', 'text-red-600');

                            if (data.available) {
                                usernameBadge.classList.add('text-green-600');
                                usernameBadge.textContent = '✓ ' + data.message;
                            } else {
                                usernameBadge.classList.add('text-red-600');
                                usernameBadge.textContent = '✗ ' + data.message;
                            }
                        } catch (err) {
                            usernameBadge.classList.add('hidden');
                        }
                    }, 350);
                });
            }

            // 5. Real-time DB Email Availability Checker
            const regEmail = document.getElementById('regEmail');
            const emailBadge = document.getElementById('emailCheckBadge');
            let emailTimer = null;

            if (regEmail && emailBadge) {
                regEmail.addEventListener('input', () => {
                    clearTimeout(emailTimer);
                    const val = regEmail.value.trim();

                    if (!val || !val.includes('@')) {
                        emailBadge.classList.add('hidden');
                        return;
                    }

                    emailBadge.classList.remove('hidden', 'text-green-600', 'text-red-600');
                    emailBadge.classList.add('text-stone-400');
                    emailBadge.textContent = 'Memeriksa ke database...';

                    emailTimer = setTimeout(async () => {
                        try {
                            const res = await fetch(`${checkEmailUrl}?email=${encodeURIComponent(val)}`);
                            const data = await res.json();
                            emailBadge.classList.remove('text-stone-400', 'text-green-600', 'text-red-600');

                            if (data.available) {
                                emailBadge.classList.add('text-green-600');
                                emailBadge.textContent = '✓ ' + data.message;
                            } else {
                                emailBadge.classList.add('text-red-600');
                                emailBadge.textContent = '✗ ' + data.message;
                            }
                        } catch (err) {
                            emailBadge.classList.add('hidden');
                        }
                    }, 400);
                });
            }

            // 6. Real-time Password Strength Meter
            const regPassword = document.getElementById('regPassword');
            const passStrengthLabel = document.getElementById('passStrengthLabel');
            const passBar1 = document.getElementById('passBar1');
            const passBar2 = document.getElementById('passBar2');
            const passBar3 = document.getElementById('passBar3');

            function updatePasswordStrength() {
                if (!regPassword) return;
                const val = regPassword.value;
                if (!val) {
                    passStrengthLabel.textContent = '';
                    passBar1.className = 'h-full bg-stone-200 rounded-full transition-colors';
                    passBar2.className = 'h-full bg-stone-200 rounded-full transition-colors';
                    passBar3.className = 'h-full bg-stone-200 rounded-full transition-colors';
                    return;
                }

                let score = 0;
                if (val.length >= 6) score++;
                if (val.length >= 8 && /[A-Z0-9]/.test(val)) score++;
                if (val.length >= 10 && /[^A-Za-z0-9]/.test(val)) score++;

                if (score === 1) {
                    passStrengthLabel.textContent = 'Cukup';
                    passStrengthLabel.className = 'text-[11px] font-medium text-amber-600';
                    passBar1.className = 'h-full bg-amber-500 rounded-full transition-colors';
                    passBar2.className = 'h-full bg-stone-200 rounded-full transition-colors';
                    passBar3.className = 'h-full bg-stone-200 rounded-full transition-colors';
                } else if (score === 2) {
                    passStrengthLabel.textContent = 'Kuat';
                    passStrengthLabel.className = 'text-[11px] font-medium text-emerald-600';
                    passBar1.className = 'h-full bg-emerald-500 rounded-full transition-colors';
                    passBar2.className = 'h-full bg-emerald-500 rounded-full transition-colors';
                    passBar3.className = 'h-full bg-stone-200 rounded-full transition-colors';
                } else if (score >= 3) {
                    passStrengthLabel.textContent = 'Sangat Kuat';
                    passStrengthLabel.className = 'text-[11px] font-medium text-emerald-700';
                    passBar1.className = 'h-full bg-emerald-600 rounded-full transition-colors';
                    passBar2.className = 'h-full bg-emerald-600 rounded-full transition-colors';
                    passBar3.className = 'h-full bg-emerald-600 rounded-full transition-colors';
                } else {
                    passStrengthLabel.textContent = 'Lemah (< 6 karakter)';
                    passStrengthLabel.className = 'text-[11px] font-medium text-red-500';
                    passBar1.className = 'h-full bg-red-400 rounded-full transition-colors';
                    passBar2.className = 'h-full bg-stone-200 rounded-full transition-colors';
                    passBar3.className = 'h-full bg-stone-200 rounded-full transition-colors';
                }
            }

            if (regPassword) regPassword.addEventListener('input', () => {
                updatePasswordStrength();
                checkPasswordMatch();
            });

            // 7. Real-time Password Confirmation Match
            const regConfirm = document.getElementById('regPasswordConfirm');
            const passMatchBadge = document.getElementById('passMatchBadge');

            function checkPasswordMatch() {
                if (!regConfirm || !passMatchBadge) return;
                const p1 = regPassword?.value || '';
                const p2 = regConfirm.value;

                if (!p2) {
                    passMatchBadge.classList.add('hidden');
                    return;
                }

                passMatchBadge.classList.remove('hidden', 'text-green-600', 'text-red-600');
                if (p1 === p2) {
                    passMatchBadge.classList.add('text-green-600');
                    passMatchBadge.textContent = '✓ Sandi cocok';
                } else {
                    passMatchBadge.classList.add('text-red-600');
                    passMatchBadge.textContent = '✗ Konfirmasi belum cocok';
                }
            }

            if (regConfirm) regConfirm.addEventListener('input', checkPasswordMatch);

            // 8. Real-time AJAX Login Form Submission
            const formLogin = document.getElementById('formLogin');
            const btnSubmitLogin = document.getElementById('btnSubmitLogin');

            if (formLogin) {
                formLogin.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    hideAlert();

                    const btnText = btnSubmitLogin.querySelector('.btn-text');
                    const btnSpinner = btnSubmitLogin.querySelector('.btn-spinner');
                    const origText = btnText.textContent;

                    // UI Loading State
                    btnSubmitLogin.disabled = true;
                    btnSpinner.classList.remove('hidden');
                    btnText.textContent = 'Memverifikasi akun...';

                    // Clear previous field errors
                    document.getElementById('error-login')?.classList.add('hidden');
                    document.getElementById('error-password')?.classList.add('hidden');

                    const formData = new FormData(formLogin);

                    try {
                        const response = await fetch(formLogin.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: formData
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            btnText.textContent = '✓ Berhasil! Masuk ke halaman utama...';
                            btnSubmitLogin.classList.remove('bg-stone-900', 'hover:bg-stone-800');
                            btnSubmitLogin.classList.add('bg-emerald-600');
                            showAlert('success', data.message || 'Berhasil masuk ke akun.');

                            setTimeout(() => {
                                window.location.href = data.redirect || '{{ route("home") }}';
                            }, 500);
                        } else {
                            // Validation or Credentials Error
                            btnSubmitLogin.disabled = false;
                            btnSpinner.classList.add('hidden');
                            btnText.textContent = origText;

                            const msg = data.message || 'Kombinasi akun atau kata sandi tidak cocok.';
                            showAlert('error', msg);

                            if (data.errors) {
                                if (data.errors.login) {
                                    const errEl = document.getElementById('error-login');
                                    if (errEl) {
                                        errEl.textContent = data.errors.login[0];
                                        errEl.classList.remove('hidden');
                                    }
                                }
                                if (data.errors.password) {
                                    const errEl = document.getElementById('error-password');
                                    if (errEl) {
                                        errEl.textContent = data.errors.password[0];
                                        errEl.classList.remove('hidden');
                                    }
                                }
                            }
                        }
                    } catch (err) {
                        // Fallback: Submit natively if network error
                        formLogin.submit();
                    }
                });
            }

            // 9. Real-time AJAX Register Form Submission
            const formRegister = document.getElementById('formRegister');
            const btnSubmitRegister = document.getElementById('btnSubmitRegister');

            if (formRegister) {
                formRegister.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    hideAlert();

                    const btnText = btnSubmitRegister.querySelector('.btn-text');
                    const btnSpinner = btnSubmitRegister.querySelector('.btn-spinner');
                    const origText = btnText.textContent;

                    // UI Loading State
                    btnSubmitRegister.disabled = true;
                    btnSpinner.classList.remove('hidden');
                    btnText.textContent = 'Menyimpan ke database...';

                    // Clear previous field errors
                    document.querySelectorAll('[id^="reg-error-"]').forEach(el => el.classList.add('hidden'));

                    const formData = new FormData(formRegister);

                    try {
                        const response = await fetch(formRegister.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: formData
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            btnText.textContent = '✓ Akun aktif! Mengalihkan ke halaman utama...';
                            btnSubmitRegister.classList.remove('bg-stone-900', 'hover:bg-stone-800');
                            btnSubmitRegister.classList.add('bg-emerald-600');
                            showAlert('success', data.message || 'Akun berhasil dibuat dan tersimpan.');

                            setTimeout(() => {
                                window.location.href = data.redirect || '{{ route("home") }}';
                            }, 550);
                        } else {
                            btnSubmitRegister.disabled = false;
                            btnSpinner.classList.add('hidden');
                            btnText.textContent = origText;

                            const msg = data.message || 'Gagal mendaftar. Periksa data isian formulir.';
                            showAlert('error', msg);

                            if (data.errors) {
                                Object.keys(data.errors).forEach(field => {
                                    const errEl = document.getElementById(`reg-error-${field}`);
                                    if (errEl) {
                                        errEl.textContent = data.errors[field][0];
                                        errEl.classList.remove('hidden');
                                    }
                                });
                            }
                        }
                    } catch (err) {
                        // Fallback: Submit natively
                        formRegister.submit();
                    }
                });
            }
        });
    </script>
</body>
</html>
