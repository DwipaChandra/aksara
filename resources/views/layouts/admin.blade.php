<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' — Aksara Admin' : 'Admin Control Panel — Aksara' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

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
        <!-- Desktop Admin Sidebar -->
        <aside id="desktopSidebar" class="hidden md:flex flex-col fixed inset-y-0 left-0 bg-[#F8F9FA] border-r border-[#E4E4E7] z-30">
            <!-- Header Sidebar: Logo + ADMIN PANEL badge & Gemini Collapse/Expand Toggle -->
            <div class="h-16 px-4 flex items-center border-b border-[#E4E4E7] overflow-hidden">
                <!-- Expanded: Logo & Badge + Collapse Button -->
                <div class="sidebar-expanded-show flex items-center justify-between w-full">
                    <div class="flex items-center gap-2 min-w-0">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                            <span class="text-[#B45309] shrink-0"><x-icon name="book" size="20" /></span>
                            <span class="font-serif font-bold text-lg text-[#18181B] sidebar-text truncate">AKSARA</span>
                        </a>
                        <span class="text-[10px] font-semibold tracking-wider uppercase px-1.5 py-0.5 rounded bg-zinc-200 text-zinc-800 sidebar-text shrink-0">
                            Admin
                        </span>
                    </div>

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

            <!-- Main Nav -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto overflow-x-hidden">
                <a href="{{ route('admin.dashboard') }}" 
                   class="sidebar-nav-item sidebar-has-tooltip flex items-center gap-3 px-3 py-2.5 rounded-md text-[14px] font-medium transition relative {{ request()->routeIs('admin.dashboard') ? 'bg-[#18181B] text-white' : 'text-[#71717A] hover:text-[#18181B] hover:bg-[#FAFAFA]' }}"
                   title="Dashboard Statistik">
                    <span class="shrink-0"><x-icon name="dashboard" /></span>
                    <span class="sidebar-text truncate">Home (Statistik)</span>
                    <span class="sidebar-tooltip">Home (Statistik)</span>
                </a>

                <a href="{{ route('admin.books-official.index') }}" 
                   class="sidebar-nav-item sidebar-has-tooltip flex items-center gap-3 px-3 py-2.5 rounded-md text-[14px] font-medium transition relative {{ request()->routeIs('admin.books-official.*') ? 'bg-[#18181B] text-white' : 'text-[#71717A] hover:text-[#18181B] hover:bg-[#FAFAFA]' }}"
                   title="Buku Admin">
                    <span class="shrink-0"><x-icon name="book-admin" /></span>
                    <span class="sidebar-text truncate">Buku Admin</span>
                    <span class="sidebar-tooltip">Buku Admin (Resmi)</span>
                </a>

                <a href="{{ route('admin.books-community.index') }}" 
                   class="sidebar-nav-item sidebar-has-tooltip flex items-center gap-3 px-3 py-2.5 rounded-md text-[14px] font-medium transition relative {{ request()->routeIs('admin.books-community.*') ? 'bg-[#18181B] text-white' : 'text-[#71717A] hover:text-[#18181B] hover:bg-[#FAFAFA]' }}"
                   title="Buku Pengguna">
                    <span class="shrink-0"><x-icon name="book-user" /></span>
                    <span class="sidebar-text truncate">Buku Pengguna</span>
                    <span class="sidebar-tooltip">Buku Pengguna</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" 
                   class="sidebar-nav-item sidebar-has-tooltip flex items-center gap-3 px-3 py-2.5 rounded-md text-[14px] font-medium transition relative {{ request()->routeIs('admin.categories.*') ? 'bg-[#18181B] text-white' : 'text-[#71717A] hover:text-[#18181B] hover:bg-[#FAFAFA]' }}"
                   title="Kategori">
                    <span class="shrink-0"><x-icon name="category" /></span>
                    <span class="sidebar-text truncate">Kategori</span>
                    <span class="sidebar-tooltip">Kategori & Genre</span>
                </a>

                <a href="{{ route('admin.users.index') }}" 
                   class="sidebar-nav-item sidebar-has-tooltip flex items-center gap-3 px-3 py-2.5 rounded-md text-[14px] font-medium transition relative {{ request()->routeIs('admin.users.*') ? 'bg-[#18181B] text-white' : 'text-[#71717A] hover:text-[#18181B] hover:bg-[#FAFAFA]' }}"
                   title="Pengguna">
                    <span class="shrink-0"><x-icon name="users" /></span>
                    <span class="sidebar-text truncate">Pengguna</span>
                    <span class="sidebar-tooltip">Pengguna Terdaftar</span>
                </a>
            </nav>

            <!-- Footer Sidebar: Links -->
            <div class="p-3 border-t border-[#E4E4E7] bg-[#F8F9FA] overflow-hidden space-y-1">
                <!-- Expanded Links -->
                <div class="sidebar-expanded-show flex flex-col space-y-1 w-full">
                    <a href="{{ route('home') }}" class="flex items-center justify-between px-3 py-2 rounded text-[13px] font-medium text-[#71717A] hover:text-[#18181B] hover:bg-white transition">
                        <span class="flex items-center gap-2.5 min-w-0">
                            <x-icon name="external-link" size="16" />
                            <span class="truncate">Lihat Website</span>
                        </span>
                        <span class="text-xs">&rarr;</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded text-[13px] font-medium text-[#B91C1C] hover:bg-[#FEF2F2] transition text-left">
                            <x-icon name="logout" size="16" />
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>

                <!-- Collapsed Links (Icon only) -->
                <div class="sidebar-collapsed-show hidden flex flex-col items-center justify-center gap-2 py-1">
                    <a href="{{ route('home') }}" class="p-2 text-[#71717A] hover:text-[#18181B] hover:bg-zinc-200/60 rounded-md transition relative sidebar-has-tooltip" title="Lihat Website">
                        <x-icon name="external-link" size="18" />
                        <span class="sidebar-tooltip">Lihat Website Utama</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="flex justify-center">
                        @csrf
                        <button type="submit" class="p-2 text-[#71717A] hover:text-[#B91C1C] hover:bg-zinc-200/60 rounded-md transition relative sidebar-has-tooltip" title="Keluar">
                            <x-icon name="logout" size="16" />
                            <span class="sidebar-tooltip">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Mobile Drawer Admin -->
        <div id="adminMobileDrawerBackdrop" class="fixed inset-0 bg-black/40 z-40 hidden md:hidden"></div>
        <div id="adminMobileDrawer" class="fixed inset-y-0 left-0 w-[240px] bg-[#F8F9FA] border-r border-[#E4E4E7] z-50 transform -translate-x-full transition-transform duration-200 md:hidden flex flex-col">
            <div class="h-16 px-6 flex items-center justify-between border-b border-[#E4E4E7]">
                <div class="flex items-center gap-2">
                    <span class="text-[#B45309]"><x-icon name="book" size="20" /></span>
                    <span class="font-serif font-bold text-lg text-[#18181B]">AKSARA</span>
                </div>
                <button type="button" id="closeAdminMobileDrawer" class="p-1 text-[#71717A]">
                    <x-icon name="x" size="20" />
                </button>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded text-[14px] {{ request()->routeIs('admin.dashboard') ? 'bg-[#18181B] text-white' : 'text-[#71717A]' }}">
                    <x-icon name="dashboard" /> <span>Home (Statistik)</span>
                </a>
                <a href="{{ route('admin.books-official.index') }}" class="flex items-center gap-3 px-3 py-2 rounded text-[14px] {{ request()->routeIs('admin.books-official.*') ? 'bg-[#18181B] text-white' : 'text-[#71717A]' }}">
                    <x-icon name="book-admin" /> <span>Buku Admin</span>
                </a>
                <a href="{{ route('admin.books-community.index') }}" class="flex items-center gap-3 px-3 py-2 rounded text-[14px] {{ request()->routeIs('admin.books-community.*') ? 'bg-[#18181B] text-white' : 'text-[#71717A]' }}">
                    <x-icon name="book-user" /> <span>Buku Pengguna</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2 rounded text-[14px] {{ request()->routeIs('admin.categories.*') ? 'bg-[#18181B] text-white' : 'text-[#71717A]' }}">
                    <x-icon name="category" /> <span>Kategori</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2 rounded text-[14px] {{ request()->routeIs('admin.users.*') ? 'bg-[#18181B] text-white' : 'text-[#71717A]' }}">
                    <x-icon name="users" /> <span>Pengguna</span>
                </a>
            </nav>
            <div class="p-3 border-t border-[#E4E4E7] space-y-1">
                <a href="{{ route('home') }}" class="flex items-center gap-2 px-3 py-2 text-xs text-[#71717A]">
                    <x-icon name="external-link" size="14" /> <span>Website Utama</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 px-3 py-2 text-xs text-[#B91C1C]">
                        <x-icon name="logout" size="14" /> <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Workspace -->
        <div id="mainContentArea" class="flex-1 flex flex-col min-w-0 min-h-screen">
            <!-- Top Navbar Admin (64px) -->
            <header class="sticky top-0 z-20 h-16 bg-white border-b border-[#E4E4E7] flex items-center justify-between px-4 sm:px-8">
                <!-- Zona Kiri: Toggle + Breadcrumb -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <button type="button" id="openAdminMobileDrawer" class="md:hidden p-1.5 text-[#18181B] border border-[#E4E4E7] rounded" title="Buka Menu">
                        <x-icon name="menu" size="20" />
                    </button>
                    <nav class="text-xs sm:text-[13px] text-[#71717A] flex items-center gap-1.5 font-medium">
                        <span>Admin</span>
                        <span>/</span>
                        <span class="text-[#18181B] font-semibold">{{ $breadcrumb ?? 'Dashboard' }}</span>
                    </nav>
                </div>

                <!-- Zona Tengah: Admin Quick Search -->
                <div class="hidden md:block flex-1 max-w-[380px] mx-4">
                    <form action="{{ route('admin.books-community.index') }}" method="GET" class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#71717A]">
                            <x-icon name="search" size="16" />
                        </span>
                        <input type="text" 
                               name="q" 
                               value="{{ request('q') }}"
                               placeholder="Cari kode (BK-xxx/ADM-xxx), judul, atau email..." 
                               class="w-full pl-9 pr-4 py-2 text-[13px] bg-[#FAFAFA] border border-[#E4E4E7] rounded-md focus:bg-white focus:outline-none focus:border-[#18181B] transition">
                    </form>
                </div>

                <!-- Zona Kanan: Contextual Button & Admin Info -->
                <div class="flex items-center gap-3">
                    @isset($actionButton)
                        {!! $actionButton !!}
                    @endisset

                    <div class="hidden sm:flex items-center gap-2 pl-3 border-l border-[#E4E4E7]">
                        <span class="text-[11px] font-semibold tracking-wider uppercase px-2 py-0.5 rounded bg-amber-50 text-[#B45309] border border-amber-200">
                            Administrator
                        </span>
                        <span class="text-[13px] font-semibold text-[#18181B]">
                            {{ auth()->user()->name }}
                        </span>
                    </div>
                </div>
            </header>

            <!-- Alerts -->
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
            </div>

            <!-- Page Body -->
            <main class="flex-1 px-4 sm:px-8 py-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const openBtn = document.getElementById('openAdminMobileDrawer');
            const closeBtn = document.getElementById('closeAdminMobileDrawer');
            const drawer = document.getElementById('adminMobileDrawer');
            const backdrop = document.getElementById('adminMobileDrawerBackdrop');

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
