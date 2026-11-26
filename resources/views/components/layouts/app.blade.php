<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ auth()->check() && auth()->user()->theme === 'dark' ? 'dark' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' — Aksara' : 'Aksara — Minimalist Social Reading & Publishing' }}</title>

    <!-- Google Fonts: Plus Jakarta Sans & Newsreader -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://covers.openlibrary.org">
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400..700;1,6..72,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Early Sidebar State Init (Prevents FOUC on page load) -->
    <script>
        try {
            if (localStorage.getItem('aksara_sidebar_collapsed') === 'true') {
                document.documentElement.classList.add('sidebar-collapsed');
            }
        } catch (e) {}
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFFFFF] text-[#18181B] antialiased">
    <div class="min-h-screen flex">
        <!-- Desktop Sidebar -->
        <aside id="desktopSidebar" class="hidden md:flex flex-col fixed inset-y-0 left-0 bg-[#F8F9FA] border-r border-[#E4E4E7] z-30">
            <!-- Header Sidebar: Logo Wordmark & Gemini-style Collapse/Expand Toggle -->
            <div class="h-16 px-4 flex items-center border-b border-[#E4E4E7] overflow-hidden">
                <!-- Expanded State: Logo Wordmark (Left) + Collapse Button (Right) -->
                <div class="sidebar-expanded-show flex items-center justify-between w-full">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-[#18181B] hover:opacity-90 transition min-w-0" title="Aksara — Beranda">
                        <span class="text-[#B45309] shrink-0">
                            <x-icon name="book" size="20" />
                        </span>
                        <span class="font-serif font-bold text-xl tracking-tight text-[#18181B] sidebar-text truncate">AKSARA</span>
                    </a>

                    <!-- Circular Collapse Button (Gemini style) -->
                    <button type="button" 
                            class="desktop-sidebar-toggle w-8 h-8 rounded-full flex items-center justify-center text-[#71717A] hover:text-[#18181B] hover:bg-zinc-200/70 transition shrink-0" 
                            title="Tutup sidebar"
                            aria-label="Tutup sidebar">
                        <x-icon name="panel-left-close" size="18" />
                    </button>
                </div>

                <!-- Collapsed State: Logo transforms to Expand Button on hover (Gemini style) -->
                <div class="sidebar-collapsed-show hidden w-full h-full">
                    <div class="sidebar-gemini-logo desktop-sidebar-toggle" title="Buka sidebar" aria-label="Buka sidebar">
                        <!-- Default Book Icon (fades out on hover) -->
                        <div class="gemini-logo-icon">
                            <span class="text-[#B45309]">
                                <x-icon name="book" size="22" />
                            </span>
                        </div>

                        <!-- Expand Icon Button (reveals on hover) -->
                        <div class="gemini-expand-btn">
                            <x-icon name="panel-left-open" size="19" />
                            <span class="sidebar-tooltip">Buka sidebar</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto overflow-x-hidden">
                <a href="{{ route('home') }}" 
                   class="sidebar-nav-item sidebar-has-tooltip flex items-center justify-between px-3 py-2.5 rounded-md text-[14px] font-medium transition relative {{ request()->routeIs('home') || request()->is('/') ? 'bg-[#18181B] text-white' : 'text-[#71717A] hover:text-[#18181B] hover:bg-[#FAFAFA]' }}"
                   title="Home">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="shrink-0"><x-icon name="home" /></span>
                        <span class="sidebar-text truncate">Home</span>
                    </div>
                    <span class="sidebar-tooltip">Home</span>
                </a>

                @auth
                    @php
                        $followingCount = auth()->user()->following()->count();
                    @endphp
                @endauth
                <a href="{{ route('following') }}" 
                   class="sidebar-nav-item sidebar-has-tooltip flex items-center justify-between px-3 py-2.5 rounded-md text-[14px] font-medium transition relative {{ request()->routeIs('following') ? 'bg-[#18181B] text-white' : 'text-[#71717A] hover:text-[#18181B] hover:bg-[#FAFAFA]' }}"
                   title="Following">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="shrink-0 relative">
                            <x-icon name="following" />
                            @auth
                                @if(isset($followingCount) && $followingCount > 0)
                                    <span class="sidebar-collapsed-show hidden absolute -top-1 -right-1 w-2 h-2 rounded-full bg-amber-500"></span>
                                @endif
                            @endauth
                        </span>
                        <span class="sidebar-text truncate">Following</span>
                    </div>
                    @auth
                        @if(isset($followingCount) && $followingCount > 0)
                            <span class="sidebar-badge-count text-xs px-2 py-0.5 rounded-full {{ request()->routeIs('following') ? 'bg-zinc-700 text-zinc-200' : 'bg-[#E4E4E7] text-[#18181B]' }}">
                                {{ $followingCount }}
                            </span>
                        @endif
                    @endauth
                    <span class="sidebar-tooltip">Following @auth @if(isset($followingCount) && $followingCount > 0) ({{ $followingCount }}) @endif @endauth</span>
                </a>

                <a href="{{ route('library') }}" 
                   class="sidebar-nav-item sidebar-has-tooltip flex items-center justify-between px-3 py-2.5 rounded-md text-[14px] font-medium transition relative {{ request()->routeIs('library') ? 'bg-[#18181B] text-white' : 'text-[#71717A] hover:text-[#18181B] hover:bg-[#FAFAFA]' }}"
                   title="Perpustakaan">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="shrink-0"><x-icon name="bookmark" /></span>
                        <span class="sidebar-text truncate">Perpustakaan</span>
                    </div>
                    <span class="sidebar-tooltip">Perpustakaan</span>
                </a>

                <a href="{{ route('studio.index') }}" 
                   class="sidebar-nav-item sidebar-has-tooltip flex items-center justify-between px-3 py-2.5 rounded-md text-[14px] font-medium transition relative {{ request()->routeIs('studio.*') ? 'bg-[#18181B] text-white' : 'text-[#71717A] hover:text-[#18181B] hover:bg-[#FAFAFA]' }}"
                   title="Karya Saya">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="shrink-0"><x-icon name="studio" /></span>
                        <span class="sidebar-text truncate">Karya Saya</span>
                    </div>
                    <span class="sidebar-tooltip">Karya Saya (Studio)</span>
                </a>

                <a href="{{ route('account') }}" 
                   class="sidebar-nav-item sidebar-has-tooltip flex items-center justify-between px-3 py-2.5 rounded-md text-[14px] font-medium transition relative {{ request()->routeIs('account') ? 'bg-[#18181B] text-white' : 'text-[#71717A] hover:text-[#18181B] hover:bg-[#FAFAFA]' }}"
                   title="Akun">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="shrink-0"><x-icon name="user" /></span>
                        <span class="sidebar-text truncate">Akun</span>
                    </div>
                    <span class="sidebar-tooltip">Akun</span>
                </a>

                @auth
                    @if(auth()->user()->isAdmin())
                        <div class="pt-3 mt-3 border-t border-[#E4E4E7]">
                            <a href="{{ route('admin.dashboard') }}" 
                               class="sidebar-nav-item sidebar-has-tooltip flex items-center gap-3 px-3 py-2.5 rounded-md text-[14px] font-medium text-[#B45309] hover:bg-amber-50 transition relative"
                               title="Admin Panel">
                                <span class="shrink-0"><x-icon name="dashboard" /></span>
                                <span class="sidebar-text truncate">Admin Panel</span>
                                <span class="sidebar-tooltip">Admin Panel</span>
                            </a>
                        </div>
                    @endif
                @endauth
            </nav>

            <!-- Footer Sidebar: User Profile Summary / Guest Prompt -->
            <div class="p-3 border-t border-[#E4E4E7] bg-[#F8F9FA] overflow-hidden">
                @auth
                    <!-- Expanded User Profile -->
                    <div class="sidebar-expanded-show flex items-center justify-between p-2 rounded-md hover:bg-[#FAFAFA] transition">
                        <a href="{{ route('author.profile', auth()->user()->username) }}" class="flex items-center gap-3 min-w-0 flex-1">
                            <div class="w-8 h-8 rounded-full bg-[#18181B] text-white text-xs font-semibold flex items-center justify-center shrink-0">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-[13px] font-semibold text-[#18181B] truncate">{{ auth()->user()->name }}</div>
                                <div class="text-[12px] text-[#71717A] truncate">@<span>{{ auth()->user()->username }}</span></div>
                            </div>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                            @csrf
                            <button type="submit" title="Keluar" class="p-1.5 text-[#71717A] hover:text-[#B91C1C] transition rounded">
                                <x-icon name="logout" size="16" />
                            </button>
                        </form>
                    </div>

                    <!-- Collapsed User Profile (Icon only) -->
                    <div class="sidebar-collapsed-show hidden flex flex-col items-center justify-center gap-2 py-1">
                        <a href="{{ route('author.profile', auth()->user()->username) }}" class="relative sidebar-has-tooltip" title="{{ auth()->user()->name }} (@{{ auth()->user()->username }})">
                            <div class="w-8 h-8 rounded-full bg-[#18181B] text-white text-xs font-semibold flex items-center justify-center shrink-0 hover:ring-2 hover:ring-[#18181B] transition">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span class="sidebar-tooltip">{{ auth()->user()->name }} (@<span>{{ auth()->user()->username }}</span>)</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="flex justify-center">
                            @csrf
                            <button type="submit" title="Keluar" class="p-1.5 text-[#71717A] hover:text-[#B91C1C] transition rounded relative sidebar-has-tooltip">
                                <x-icon name="logout" size="16" />
                                <span class="sidebar-tooltip">Keluar</span>
                            </button>
                        </form>
                    </div>
                @else
                    <!-- Expanded Guest -->
                    <div class="sidebar-expanded-show p-2 space-y-2">
                        <a href="{{ route('login') }}" class="block w-full text-center px-3 py-2 text-[13px] font-medium text-[#18181B] border border-[#E4E4E7] rounded hover:bg-white transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="block w-full text-center px-3 py-2 text-[13px] font-medium text-white bg-[#18181B] rounded hover:bg-black transition">
                            Daftar Akun
                        </a>
                    </div>

                    <!-- Collapsed Guest (Icon only) -->
                    <div class="sidebar-collapsed-show hidden flex flex-col items-center justify-center gap-2 py-1">
                        <a href="{{ route('login') }}" class="p-2 text-[#18181B] hover:bg-zinc-200/60 rounded-md transition relative sidebar-has-tooltip" title="Masuk">
                            <x-icon name="user" size="18" />
                            <span class="sidebar-tooltip">Masuk ke Akun</span>
                        </a>
                    </div>
                @endauth
            </div>
        </aside>

        <!-- Mobile Drawer Navigation -->
        <div id="mobileDrawerBackdrop" class="fixed inset-0 bg-black/40 z-40 hidden md:hidden transition-opacity"></div>
        <div id="mobileDrawer" class="fixed inset-y-0 left-0 w-[240px] bg-[#F8F9FA] border-r border-[#E4E4E7] z-50 transform -translate-x-full transition-transform duration-200 ease-in-out md:hidden flex flex-col">
            <div class="h-16 px-6 flex items-center justify-between border-b border-[#E4E4E7]">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-[#18181B]">
                    <span class="text-[#B45309]"><x-icon name="book" size="20" /></span>
                    <span class="font-serif font-bold text-xl text-[#18181B]">AKSARA</span>
                </a>
                <button type="button" id="closeMobileDrawer" class="p-1 text-[#71717A] hover:text-[#18181B]">
                    <x-icon name="x" size="20" />
                </button>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-md text-[14px] {{ request()->routeIs('home') ? 'bg-[#18181B] text-white' : 'text-[#71717A] hover:text-[#18181B]' }}">
                    <x-icon name="home" /> <span>Home</span>
                </a>
                <a href="{{ route('following') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-md text-[14px] {{ request()->routeIs('following') ? 'bg-[#18181B] text-white' : 'text-[#71717A] hover:text-[#18181B]' }}">
                    <x-icon name="following" /> <span>Following</span>
                </a>
                <a href="{{ route('library') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-md text-[14px] {{ request()->routeIs('library') ? 'bg-[#18181B] text-white' : 'text-[#71717A] hover:text-[#18181B]' }}">
                    <x-icon name="bookmark" /> <span>Perpustakaan</span>
                </a>
                <a href="{{ route('studio.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-md text-[14px] {{ request()->routeIs('studio.*') ? 'bg-[#18181B] text-white' : 'text-[#71717A] hover:text-[#18181B]' }}">
                    <x-icon name="studio" /> <span>Karya Saya</span>
                </a>
                <a href="{{ route('account') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-md text-[14px] {{ request()->routeIs('account') ? 'bg-[#18181B] text-white' : 'text-[#71717A] hover:text-[#18181B]' }}">
                    <x-icon name="user" /> <span>Akun</span>
                </a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <div class="pt-3 border-t border-[#E4E4E7]">
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-md text-[14px] text-[#B45309]">
                                <x-icon name="dashboard" /> <span>Admin Panel</span>
                            </a>
                        </div>
                    @endif
                @endauth
            </nav>
            <div class="p-3 border-t border-[#E4E4E7] bg-[#F8F9FA]">
                @auth
                    <div class="flex items-center justify-between p-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-8 h-8 rounded-full bg-[#18181B] text-white text-xs font-semibold flex items-center justify-center shrink-0">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-[13px] font-semibold text-[#18181B] truncate">{{ auth()->user()->name }}</div>
                                <div class="text-[12px] text-[#71717A] truncate">@<span>{{ auth()->user()->username }}</span></div>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="p-1.5 text-[#71717A] hover:text-[#B91C1C]">
                                <x-icon name="logout" size="16" />
                            </button>
                        </form>
                    </div>
                @else
                    <div class="space-y-2">
                        <a href="{{ route('login') }}" class="block text-center px-3 py-2 text-xs font-medium border border-[#E4E4E7] rounded">Masuk</a>
                        <a href="{{ route('register') }}" class="block text-center px-3 py-2 text-xs font-medium bg-[#18181B] text-white rounded">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>

        <!-- Main Content Area -->
        <div id="mainContentArea" class="flex-1 flex flex-col min-w-0 min-h-screen">
            <!-- Sticky Top Navbar (64px) -->
            <header class="sticky top-0 z-20 h-16 bg-white border-b border-[#E4E4E7] flex items-center justify-between px-4 sm:px-8">
                <!-- Left Zone -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <button type="button" id="openMobileDrawer" class="md:hidden p-1.5 text-[#18181B] hover:bg-[#FAFAFA] rounded border border-[#E4E4E7]" title="Buka Menu">
                        <x-icon name="menu" size="20" />
                    </button>
                    <h1 class="text-base sm:text-lg font-semibold tracking-tight text-[#18181B]">
                        {{ $pageTitle ?? 'Eksplorasi Buku' }}
                    </h1>
                </div>

                <!-- Center Zone: Global Search Input -->
                <div class="hidden sm:block flex-1 max-w-[420px] mx-4">
                    <form action="{{ route('search') }}" method="GET" class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#71717A]">
                            <x-icon name="search" size="16" />
                        </span>
                        <input type="text" 
                               name="q" 
                               value="{{ request('q') }}"
                               placeholder="Cari judul buku atau nama penulis..." 
                               class="w-full pl-9 pr-4 py-2 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                    </form>
                </div>

                <!-- Right Zone: CTA & User Dropdown -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('studio.create') }}" 
                       class="inline-flex items-center gap-2 px-3.5 py-2 text-[13px] font-medium text-white bg-[#18181B] rounded-md hover:bg-black transition shadow-none">
                        <x-icon name="plus" size="16" />
                        <span class="hidden sm:inline">Tulis Buku</span>
                    </a>

                    @auth
                        <div class="relative" id="userMenuDropdown">
                            <button type="button" id="userMenuBtn" class="flex items-center gap-2 p-1 rounded-full border border-[#E4E4E7] hover:border-zinc-400 transition">
                                <div class="w-7 h-7 rounded-full bg-[#18181B] text-white text-xs font-medium flex items-center justify-center">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            </button>

                            <div id="userMenuPanel" class="hidden absolute right-0 mt-2 w-48 bg-white border border-[#E4E4E7] rounded-md shadow-sm py-1 z-30">
                                <div class="px-4 py-2 border-b border-[#E4E4E7]">
                                    <p class="text-xs font-semibold text-[#18181B] truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-[11px] text-[#71717A] truncate">@<span>{{ auth()->user()->username }}</span></p>
                                </div>
                                <a href="{{ route('author.profile', auth()->user()->username) }}" class="flex items-center gap-2 px-4 py-2 text-xs text-[#18181B] hover:bg-[#FAFAFA]">
                                    <x-icon name="eye" size="14" />
                                    <span>Profil Publik Saya</span>
                                </a>
                                <a href="{{ route('account') }}" class="flex items-center gap-2 px-4 py-2 text-xs text-[#18181B] hover:bg-[#FAFAFA]">
                                    <x-icon name="user" size="14" />
                                    <span>Pengaturan Akun</span>
                                </a>
                                <div class="border-t border-[#E4E4E7] my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-xs text-[#B91C1C] hover:bg-[#FEF2F2]">
                                        <x-icon name="logout" size="14" />
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-[13px] font-medium text-[#18181B] hover:underline px-2 py-1">
                            Masuk
                        </a>
                    @endauth
                </div>
            </header>

            <!-- Alerts / Notifications -->
            <div class="px-4 sm:px-8 pt-4">
                @if(session('success'))
                    <div class="flex items-center gap-2.5 p-3.5 mb-4 text-[13px] text-[#15803D] bg-[#F0FDF4] border border-green-200 rounded-md">
                        <x-icon name="check" size="16" />
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="flex items-center gap-2.5 p-3.5 mb-4 text-[13px] text-[#B91C1C] bg-[#FEF2F2] border border-red-200 rounded-md">
                        <x-icon name="shield" size="16" />
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-3.5 mb-4 text-[13px] text-[#B91C1C] bg-[#FEF2F2] border border-red-200 rounded-md">
                        <div class="font-medium mb-1">Terdapat kesalahan pada formulir:</div>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Page Body: Whitespace Lega (min 24px mobile, 32px desktop) -->
            <main class="flex-1 px-4 sm:px-8 py-6">
                {{ $slot }}
            </main>

            <!-- Minimalist Footer -->
            <footer class="mt-auto px-4 sm:px-8 py-6 border-t border-[#E4E4E7] text-xs text-[#71717A] flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <span class="font-serif font-bold text-[#18181B]">AKSARA</span>
                    <span>&mdash; Platform Baca & Publikasi Bergaya Editorial Minimalis</span>
                </div>
                <div>
                    <a href="https://openlibrary.org" target="_blank" rel="noreferrer" class="hover:text-[#18181B] hover:underline">Sebagian sampul katalog via Open Library</a>
                </div>
                <div>
                    &copy; {{ date('Y') }} Aksara. All rights reserved.
                </div>
            </footer>
        </div>
    </div>

    <!-- Dropdown & Mobile Drawer Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Mobile Drawer
            const openBtn = document.getElementById('openMobileDrawer');
            const closeBtn = document.getElementById('closeMobileDrawer');
            const drawer = document.getElementById('mobileDrawer');
            const backdrop = document.getElementById('mobileDrawerBackdrop');

            function toggleDrawer(open) {
                if (open) {
                    drawer.classList.remove('-translate-x-full');
                    backdrop.classList.remove('hidden');
                } else {
                    drawer.classList.add('-translate-x-full');
                    backdrop.classList.add('hidden');
                }
            }

            if (openBtn) openBtn.addEventListener('click', () => toggleDrawer(true));
            if (closeBtn) closeBtn.addEventListener('click', () => toggleDrawer(false));
            if (backdrop) backdrop.addEventListener('click', () => toggleDrawer(false));

            // User dropdown
            const userMenuBtn = document.getElementById('userMenuBtn');
            const userMenuPanel = document.getElementById('userMenuPanel');
            if (userMenuBtn && userMenuPanel) {
                userMenuBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    userMenuPanel.classList.toggle('hidden');
                });
                document.addEventListener('click', () => {
                    userMenuPanel.classList.add('hidden');
                });
            }

            // Desktop Sidebar Collapse Toggle
            const desktopToggleBtns = document.querySelectorAll('.desktop-sidebar-toggle');
            desktopToggleBtns.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const isNowCollapsed = document.documentElement.classList.toggle('sidebar-collapsed');
                    try {
                        localStorage.setItem('aksara_sidebar_collapsed', isNowCollapsed ? 'true' : 'false');
                    } catch (err) {}
                });
            });
        });
    </script>
</body>
</html>
