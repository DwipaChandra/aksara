<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="readerHtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $chapter->title }} — {{ $book->title }} — Aksara</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400..700;1,6..72,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="readerBody" class="bg-[#FFFFFF] text-[#18181B] antialiased transition-colors duration-200">
    <!-- Reader Top Bar (56px) -->
    <header id="readerHeader" class="sticky top-0 z-30 h-14 bg-white/95 backdrop-blur border-b border-[#E4E4E7] flex items-center justify-between px-4 sm:px-8 transition-colors duration-200">
        <!-- Kiri: Kembali ke Detail Buku -->
        <a href="{{ route('books.show', $book->slug) }}" class="inline-flex items-center gap-2 text-xs sm:text-[13px] font-medium text-[#71717A] hover:text-[#18181B] transition">
            <x-icon name="arrow-left" size="16" />
            <span class="hidden sm:inline">Detail Buku</span>
        </a>

        <!-- Tengah: Judul Buku + Nomor & Judul Bab -->
        <div class="text-center truncate px-3 max-w-[50vw]">
            <span class="text-xs text-[#71717A] truncate block sm:inline font-sans">{{ $book->title }} &bull;</span>
            <span class="text-xs sm:text-[13px] font-semibold text-[#18181B] truncate">Bab {{ $chapter->chapter_number }}: {{ $chapter->title }}</span>
        </div>

        <!-- Kanan: Drawer Daftar Bab, Font Toggle & Dark Mode Toggle -->
        <div class="flex items-center gap-2">
            <!-- Toggle Serif / Sans -->
            <button type="button" id="toggleFontBtn" title="Ganti Tipografi (Serif / Sans)" class="p-1.5 rounded text-xs font-semibold border border-[#E4E4E7] text-[#71717A] hover:text-[#18181B] hover:border-zinc-400 transition px-2">
                <span id="fontIndicator">Serif</span>
            </button>

            <!-- Toggle Light / Dark -->
            <button type="button" id="toggleThemeBtn" title="Mode Gelap/Terang" class="p-1.5 rounded border border-[#E4E4E7] text-[#71717A] hover:text-[#18181B] hover:border-zinc-400 transition">
                <span id="themeMoon"><x-icon name="moon" size="16" /></span>
                <span id="themeSun" class="hidden"><x-icon name="sun" size="16" /></span>
            </button>

            <!-- Drawer Daftar Bab -->
            <button type="button" id="openChapterDrawer" title="Daftar Bab" class="p-1.5 rounded border border-[#E4E4E7] text-[#71717A] hover:text-[#18181B] hover:border-zinc-400 transition">
                <x-icon name="list" size="16" />
            </button>
        </div>
    </header>

    <!-- Chapter Drawer Backdrop -->
    <div id="chapterDrawerBackdrop" class="fixed inset-0 bg-black/40 z-40 hidden transition-opacity"></div>
    <!-- Chapter Drawer Panel -->
    <aside id="chapterDrawer" class="fixed inset-y-0 right-0 w-[300px] sm:w-[360px] bg-white border-l border-[#E4E4E7] z-50 transform translate-x-full transition-transform duration-200 flex flex-col">
        <div class="h-14 px-6 flex items-center justify-between border-b border-[#E4E4E7]">
            <span class="text-[13px] font-semibold uppercase tracking-wider text-[#71717A]">Daftar Bab</span>
            <button type="button" id="closeChapterDrawer" class="p-1 text-[#71717A] hover:text-[#18181B]">
                <x-icon name="x" size="18" />
            </button>
        </div>
        <div class="flex-1 overflow-y-auto p-4 divide-y divide-[#E4E4E7]">
            @foreach($book->publishedChapters as $ch)
                <a href="{{ route('reader.show', ['book' => $book->slug, 'chapter_number' => $ch->chapter_number]) }}" 
                   class="block py-3 px-3 rounded text-[13px] transition {{ $ch->id === $chapter->id ? 'bg-[#18181B] text-white font-medium' : 'text-[#18181B] hover:bg-[#FAFAFA]' }}">
                    <div class="text-[11px] {{ $ch->id === $chapter->id ? 'text-zinc-300' : 'text-[#71717A]' }}">Bab {{ $ch->chapter_number }}</div>
                    <div class="truncate">{{ $ch->title }}</div>
                </a>
            @endforeach
        </div>
    </aside>

    <!-- Reader Canvas: Max width 68ch, line-height 1.75, default 18px -->
    <main class="min-h-[85vh] py-12 px-5">
        <div id="readingCanvas" class="max-w-[68ch] mx-auto font-editorial text-[18px] leading-[1.75]">
            {{ $slot }}
        </div>
    </main>

    <!-- Script for reader preferences (Dark mode & Font toggle & Drawer) -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const body = document.getElementById('readerBody');
            const header = document.getElementById('readerHeader');
            const canvas = document.getElementById('readingCanvas');
            const toggleThemeBtn = document.getElementById('toggleThemeBtn');
            const themeMoon = document.getElementById('themeMoon');
            const themeSun = document.getElementById('themeSun');
            const toggleFontBtn = document.getElementById('toggleFontBtn');
            const fontIndicator = document.getElementById('fontIndicator');

            // Theme Management
            const savedTheme = localStorage.getItem('aksara_reader_theme') || 'light';
            function applyTheme(theme) {
                if (theme === 'dark') {
                    body.classList.remove('bg-[#FFFFFF]', 'text-[#18181B]');
                    body.classList.add('bg-[#121212]', 'text-[#E4E4E7]');
                    header.classList.remove('bg-white/95', 'border-[#E4E4E7]');
                    header.classList.add('bg-[#18181B]', 'border-zinc-800');
                    themeMoon.classList.add('hidden');
                    themeSun.classList.remove('hidden');
                } else {
                    body.classList.add('bg-[#FFFFFF]', 'text-[#18181B]');
                    body.classList.remove('bg-[#121212]', 'text-[#E4E4E7]');
                    header.classList.add('bg-white/95', 'border-[#E4E4E7]');
                    header.classList.remove('bg-[#18181B]', 'border-zinc-800');
                    themeMoon.classList.remove('hidden');
                    themeSun.classList.add('hidden');
                }
                localStorage.setItem('aksara_reader_theme', theme);
            }
            applyTheme(savedTheme);

            toggleThemeBtn.addEventListener('click', () => {
                const current = localStorage.getItem('aksara_reader_theme') || 'light';
                applyTheme(current === 'light' ? 'dark' : 'light');
            });

            // Font Management
            const savedFont = localStorage.getItem('aksara_reader_font') || 'serif';
            function applyFont(font) {
                if (font === 'sans') {
                    canvas.classList.remove('font-editorial');
                    canvas.classList.add('font-sans');
                    fontIndicator.textContent = 'Sans';
                } else {
                    canvas.classList.remove('font-sans');
                    canvas.classList.add('font-editorial');
                    fontIndicator.textContent = 'Serif';
                }
                localStorage.setItem('aksara_reader_font', font);
            }
            applyFont(savedFont);

            toggleFontBtn.addEventListener('click', () => {
                const current = localStorage.getItem('aksara_reader_font') || 'serif';
                applyFont(current === 'serif' ? 'sans' : 'serif');
            });

            // Chapter Drawer
            const openChapterDrawer = document.getElementById('openChapterDrawer');
            const closeChapterDrawer = document.getElementById('closeChapterDrawer');
            const chapterDrawer = document.getElementById('chapterDrawer');
            const chapterDrawerBackdrop = document.getElementById('chapterDrawerBackdrop');

            function toggleChapterDrawer(open) {
                if (open) {
                    chapterDrawer.classList.remove('translate-x-full');
                    chapterDrawerBackdrop.classList.remove('hidden');
                } else {
                    chapterDrawer.classList.add('translate-x-full');
                    chapterDrawerBackdrop.classList.add('hidden');
                }
            }

            if (openChapterDrawer) openChapterDrawer.addEventListener('click', () => toggleChapterDrawer(true));
            if (closeChapterDrawer) closeChapterDrawer.addEventListener('click', () => toggleChapterDrawer(false));
            if (chapterDrawerBackdrop) chapterDrawerBackdrop.addEventListener('click', () => toggleChapterDrawer(false));
        });
    </script>
</body>
</html>
