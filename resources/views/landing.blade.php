<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aksara — Temukan Buku yang Bermanfaat</title>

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

        .rotating-bookshelf {
            --shelf-ink: #292a25;
            --shelf-muted: #77786e;
            --shelf-accent: #8d5f1e;
            position: relative;
            isolation: isolate;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 50% 48%, rgba(196, 181, 253, 0.20) 0%, rgba(224, 231, 255, 0.12) 28%, transparent 58%),
                linear-gradient(180deg, #FAF9F6 0%, #F9F8FC 48%, #FAF9F6 100%);
            color: var(--shelf-ink);
        }
        .rotating-bookshelf::before,
        .rotating-bookshelf::after {
            content: "";
            position: absolute;
            left: 0;
            z-index: 0;
            width: 100%;
            height: 118px;
            pointer-events: none;
        }
        .rotating-bookshelf::before {
            top: 0;
            background: linear-gradient(180deg, #FAF9F6 0%, rgba(250, 249, 246, 0.96) 35%, transparent 100%);
        }
        .rotating-bookshelf::after {
            bottom: 0;
            background: linear-gradient(0deg, #FAF9F6 0%, rgba(250, 249, 246, 0.92) 38%, transparent 100%);
        }
        .bookshelf-layout {
            position: relative;
            z-index: 1;
            width: 100%;
        }
        .bookshelf-stage-wrap {
            position: relative;
            width: 100%;
            min-width: 0;
            height: min(760px, 82vh);
            min-height: 580px;
            margin-inline: auto;
            overflow: hidden;
            background: transparent;
        }
        .bookshelf-canvas {
            position: absolute;
            top: 116px;
            left: 0;
            width: 100%;
            height: calc(100% - 116px);
            display: block;
            touch-action: pan-y;
            cursor: grab;
            outline: none;
        }
        .bookshelf-canvas.is-dragging { cursor: grabbing; }
        .bookshelf-canvas.has-book { cursor: pointer; }
        .bookshelf-heading {
            position: absolute;
            z-index: 1;
            top: 34px;
            left: 50%;
            width: max-content;
            max-width: calc(100% - 40px);
            transform: translateX(-50%);
            text-align: center;
            pointer-events: none;
        }
        .bookshelf-heading p,
        .bookshelf-eyebrow {
            margin: 0;
            color: var(--shelf-accent);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
        }
        .bookshelf-heading h2 {
            margin: 8px 0 0;
            color: #292a25;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(25px, 3vw, 38px);
            font-weight: 600;
            line-height: 1.1;
        }
        .bookshelf-empty {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            padding: 28px;
            color: var(--shelf-ink);
            text-align: center;
        }
        .bookshelf-dialog {
            position: fixed;
            inset: 0;
            width: min(420px, calc(100% - 32px));
            max-width: 420px;
            max-height: calc(100vh - 32px);
            margin: auto;
            padding: 0;
            overflow: auto;
            border: 0;
            border-radius: 14px;
            color: #242721;
            background: #f4f1eb;
            box-shadow: 0 24px 80px rgba(20, 20, 18, .28);
        }
        .bookshelf-dialog::backdrop {
            background: rgba(24, 25, 22, .58);
            backdrop-filter: blur(3px);
        }
        .bookshelf-dialog-close {
            position: absolute;
            z-index: 1;
            top: 12px;
            right: 12px;
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border: 1px solid #d6d0c5;
            border-radius: 50%;
            color: #34372f;
            background: #f4f1eb;
            font-size: 24px;
            line-height: 1;
            cursor: pointer;
        }
        .bookshelf-dialog-body {
            display: grid;
            grid-template-columns: 1fr;
            justify-items: center;
            gap: 18px;
            padding: 38px 28px 24px;
        }
        .bookshelf-detail-content {
            width: 100%;
            transition: opacity .22s ease, transform .22s ease;
        }
        .bookshelf-detail-content > div:first-child {
            text-align: center;
        }
        .bookshelf-detail-content.is-changing {
            opacity: .25;
            transform: translateY(8px);
        }
        .bookshelf-cover {
            display: block;
            width: 112px;
            aspect-ratio: 2 / 3;
            margin: 0;
            border-radius: 2px 6px 6px 2px;
            object-fit: cover;
            background: #a6573f;
            box-shadow: 8px 12px 22px rgba(37, 34, 28, .18), 2px 0 0 rgba(255,255,255,.55) inset;
        }
        .bookshelf-book-category {
            display: inline-flex;
            align-items: center;
            min-height: 25px;
            margin: 0 8px 14px 0;
            padding: 0 9px;
            border: 1px solid #d6d0c5;
            border-radius: 99px;
            color: #56584f;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
        }
        .bookshelf-rating {
            color: #8d5f1e;
            font-size: 11px;
            font-weight: 700;
        }
        .bookshelf-dialog h3 {
            margin: 0;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(24px, 7vw, 30px);
            font-weight: 600;
            line-height: 1.15;
            text-align: center;
        }
        .bookshelf-author {
            margin: 9px 0 0;
            color: #77786e;
            font-size: 13px;
            text-align: center;
        }
        .bookshelf-synopsis {
            max-height: 132px;
            margin: 16px 0 0;
            overflow: auto;
            color: #5f6058;
            font-size: 13px;
            line-height: 1.75;
            scrollbar-color: #b9b2a7 transparent;
        }
        .bookshelf-actions {
            display: grid;
            gap: 8px;
            margin-top: 16px;
        }
        .bookshelf-action {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid #262923;
            border-radius: 3px;
            color: #f7f4ed;
            background: #262923;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: background .18s ease, color .18s ease, transform .18s ease;
            cursor: pointer;
        }
        .bookshelf-action:hover { background: #41463e; }
        .bookshelf-action:active { transform: translateY(1px); }
        .bookshelf-action-secondary {
            border-color: #d3cec4;
            color: #34372f;
            background: transparent;
        }
        .bookshelf-action-secondary:hover { background: #e9e5dc; }
        .bookshelf-save-status {
            min-height: 18px;
            margin: 2px 0 0;
            color: #6b6d63;
            font-size: 11px;
        }
        .bookshelf-save-status a { color: #7d5422; font-weight: 700; }
        .bookshelf-empty-copy {
            max-width: 290px;
            color: #696b62;
            font-size: 14px;
            line-height: 1.7;
        }
        @media (max-width: 767px) {
            .bookshelf-stage-wrap { min-height: 55vh; height: 55vh; }
            .bookshelf-canvas { top: 94px; height: calc(100% - 94px); }
            .bookshelf-heading { top: 18px; }
            .bookshelf-dialog {
                width: min(390px, calc(100% - 24px));
                max-height: calc(100vh - 24px);
            }
            .bookshelf-dialog-body {
                grid-template-columns: 1fr;
                gap: 14px;
                padding: 44px 20px 20px;
            }
            .bookshelf-cover { width: 104px; margin-bottom: 0; }
            .bookshelf-synopsis { max-height: 112px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .bookshelf-detail-content,
            .bookshelf-action { transition-duration: .01ms; }
        }

        /* 3D Realistic Physical Book Stage */
        .book-3d-stage {
            perspective: 1400px;
            perspective-origin: 50% 50%;
            --offset-x: 125px;
            position: relative;
            width: 100%;
            height: 300px;
        }
        @media (min-width: 640px) {
            .book-3d-stage {
                --offset-x: 160px;
                height: 360px;
            }
        }
        @media (min-width: 1024px) {
            .book-3d-stage {
                --offset-x: 195px;
                height: 400px;
            }
        }

        /* Elemen Buku Fisik 3D yang Berpindah Nyata (Pergerakan Sinematik Berbobot) */
        .book-card-item {
            position: absolute;
            top: 48%;
            left: 50%;
            width: 11.5rem; /* ~184px */
            aspect-ratio: 2 / 3;
            transform-style: preserve-3d;
            border-radius: 4px 6px 6px 4px;
            cursor: pointer;
            user-select: none;
            will-change: transform, opacity, filter;
            transition: transform 0.62s cubic-bezier(0.22, 1, 0.36, 1),
                        opacity 0.56s ease,
                        filter 0.56s ease,
                        box-shadow 0.60s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Animasi Transisi Teks Metadata Buku yang Cepat & Halus */
        @keyframes textQuickGlide {
            0% {
                opacity: 0.25;
                transform: translateY(3px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .text-quick-glide {
            animation: textQuickGlide 0.20s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @media (min-width: 640px) {
            .book-card-item {
                width: 13.5rem; /* ~216px */
            }
        }
        @media (min-width: 1024px) {
            .book-card-item {
                width: 15.5rem; /* ~248px */
            }
        }

        /* 1. Posisi Tengah (Fokus Aktif Sinematik / Sorotan Utama Kamera) */
        .book-card-item.pos-center {
            transform: translate(-50%, -50%) translate3d(0, 0px, 20px) rotateY(0deg) scale(1);
            transform-origin: center center;
            z-index: 30;
            opacity: 1;
            visibility: visible;
            filter: blur(0px) brightness(1);
            box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.20), 0 8px 18px -4px rgba(15, 23, 42, 0.08);
            cursor: default;
        }

        /* 2. Posisi Kiri (Buku Sebelumnya, Kedalaman Lensa 3D & Sudut Presisi) */
        .book-card-item.pos-left {
            transform: translate(-50%, -50%) translate3d(calc(-1 * var(--offset-x)), 6px, -50px) rotateY(13deg) scale(0.74);
            transform-origin: center right;
            z-index: 20;
            opacity: 0.74;
            visibility: visible;
            filter: blur(0.4px) brightness(0.95);
            box-shadow: -8px 18px 26px -8px rgba(15, 23, 42, 0.15);
        }
        .book-card-item.pos-left:hover {
            transform: translate(-50%, -50%) translate3d(calc(-1 * var(--offset-x)), 2px, -30px) rotateY(8deg) scale(0.77);
            opacity: 0.96;
            filter: blur(0px) brightness(1);
            box-shadow: -10px 22px 30px -8px rgba(15, 23, 42, 0.20);
        }

        /* 3. Posisi Kanan (Buku Berikutnya, Kedalaman Lensa 3D & Sudut Presisi) */
        .book-card-item.pos-right {
            transform: translate(-50%, -50%) translate3d(var(--offset-x), 6px, -50px) rotateY(-13deg) scale(0.74);
            transform-origin: center left;
            z-index: 20;
            opacity: 0.74;
            visibility: visible;
            filter: blur(0.4px) brightness(0.95);
            box-shadow: 8px 18px 26px -8px rgba(15, 23, 42, 0.15);
        }
        .book-card-item.pos-right:hover {
            transform: translate(-50%, -50%) translate3d(var(--offset-x), 2px, -30px) rotateY(-8deg) scale(0.77);
            opacity: 0.96;
            filter: blur(0px) brightness(1);
            box-shadow: 10px 22px 30px -8px rgba(15, 23, 42, 0.20);
        }

        /* 4. Posisi Jauh Kiri (Offscreen Left dengan Peluruhan Perspektif Halus) */
        .book-card-item.pos-far-left {
            transform: translate(-50%, -50%) translate3d(calc(-1.85 * var(--offset-x)), 16px, -140px) rotateY(20deg) scale(0.5);
            transform-origin: center right;
            z-index: 10;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            filter: blur(1.5px) brightness(0.85);
            box-shadow: none;
        }

        /* 5. Posisi Jauh Kanan (Offscreen Right dengan Peluruhan Perspektif Halus) */
        .book-card-item.pos-far-right {
            transform: translate(-50%, -50%) translate3d(calc(1.85 * var(--offset-x)), 16px, -140px) rotateY(-20deg) scale(0.5);
            transform-origin: center left;
            z-index: 10;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            filter: blur(1.5px) brightness(0.85);
            box-shadow: none;
        }

        /* 6. Posisi Tersembunyi (Sisa Buku Lainnya) */
        .book-card-item.pos-hidden {
            transform: translate(-50%, -50%) translate3d(0px, 20px, -200px) scale(0.3);
            z-index: 0;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            box-shadow: none;
        }

        /* Detail Fisik pada Setiap Buku */
        .book-spine-crease {
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 7px;
            background: linear-gradient(to right, rgba(0,0,0,0.14) 0%, rgba(255,255,255,0.22) 40%, rgba(0,0,0,0.06) 100%);
            z-index: 10;
            pointer-events: none;
            border-radius: 1px 0 0 1px;
        }

        .book-pages-edge {
            position: absolute;
            top: 2px;
            right: 0;
            bottom: 2px;
            width: 4px;
            background: repeating-linear-gradient(to bottom, #FAF8F5, #FAF8F5 1px, #E8E5DD 1px, #E8E5DD 2px);
            box-shadow: inset 1px 0 2px rgba(0,0,0,0.18);
            z-index: 10;
            pointer-events: none;
            border-radius: 0 1px 1px 0;
        }

        .book-depth-layer {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 11;
            transition: opacity 0.60s ease;
            opacity: 0;
        }
        .pos-left .book-depth-layer {
            opacity: 1;
            background: linear-gradient(to right, rgba(255,255,255,0.06) 0%, transparent 45%, rgba(0,0,0,0.16) 100%);
        }
        .pos-right .book-depth-layer {
            opacity: 1;
            background: linear-gradient(to left, rgba(255,255,255,0.06) 0%, transparent 45%, rgba(0,0,0,0.16) 100%);
        }

        .book-gloss {
            position: absolute;
            inset: 0;
            background: linear-gradient(115deg, transparent 35%, rgba(255,255,255,0.08) 45%, rgba(255,255,255,0.22) 50%, transparent 58%);
            pointer-events: none;
            z-index: 12;
            opacity: 0;
            transform: translateX(-100%);
        }
        .pos-center .book-gloss {
            animation: glossSweep 0.62s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        @keyframes glossSweep {
            0% { transform: translateX(-100%); opacity: 0; }
            35% { opacity: 0.95; }
            100% { transform: translateX(110%); opacity: 0; }
        }

        /* Overlay Blending Bawah Sinematik Khusus Buku Depan Saat Hover */
        .book-hover-overlay {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 74%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 1.5rem 1rem 1.15rem 1rem;
            background: linear-gradient(
                to top,
                rgba(12, 10, 9, 0.98) 0%,
                rgba(12, 10, 9, 0.94) 14%,
                rgba(12, 10, 9, 0.86) 28%,
                rgba(12, 10, 9, 0.74) 42%,
                rgba(12, 10, 9, 0.58) 55%,
                rgba(12, 10, 9, 0.40) 67%,
                rgba(12, 10, 9, 0.24) 78%,
                rgba(12, 10, 9, 0.12) 87%,
                rgba(12, 10, 9, 0.04) 94%,
                rgba(12, 10, 9, 0.01) 98%,
                transparent 100%
            );
            z-index: 15;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.42s cubic-bezier(0.16, 1, 0.3, 1);
            border-bottom-left-radius: 4px;
            border-bottom-right-radius: 6px;
        }

        .book-hover-content {
            transform: translateY(8px);
            opacity: 0;
            transition: transform 0.42s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.42s ease;
        }

        /* Hanya muncul saat buku aktif di depan (pos-center) di-hover */
        .book-card-item.pos-center:hover .book-hover-overlay {
            opacity: 1;
        }
        .book-card-item.pos-center:hover .book-hover-content {
            transform: translateY(0);
            opacity: 1;
        }

        .book-card-item.pos-center:hover {
            transform: translate(-50%, -50%) translateX(0px) rotateY(0deg) scale(1.025) translateY(-8px);
            box-shadow: 0 22px 38px -10px rgba(15, 23, 42, 0.20), 0 6px 14px -3px rgba(15, 23, 42, 0.08);
        }

        /* Sembunyikan total pada buku posisi samping agar tidak bocor */
        .book-card-item.pos-left .book-hover-overlay,
        .book-card-item.pos-right .book-hover-overlay,
        .book-card-item.pos-far-left .book-hover-overlay,
        .book-card-item.pos-far-right .book-hover-overlay,
        .book-card-item.pos-hidden .book-hover-overlay {
            display: none !important;
            opacity: 0 !important;
            pointer-events: none !important;
        }

        /* Typewriter Cursor Blinking */
        @keyframes typeCursorBlink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }
        .typewriter-blink {
            animation: typeCursorBlink 0.75s infinite ease-in-out;
        }

        /* Subtle Breathing & Ripple Effect untuk Dot Indikator Hitam (Tempo Cepat & Halus) */
        @keyframes dotSubtlePulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.18);
                opacity: 0.85;
            }
        }

        @keyframes dotRippleWave {
            0% {
                transform: scale(1);
                opacity: 0.45;
            }
            70% {
                transform: scale(2.6);
                opacity: 0;
            }
            100% {
                transform: scale(2.6);
                opacity: 0;
            }
        }

        .dot-indicator-core {
            animation: dotSubtlePulse 1.6s ease-in-out infinite;
            will-change: transform, opacity;
        }

        .dot-indicator-ripple {
            animation: dotRippleWave 1.6s cubic-bezier(0.16, 1, 0.3, 1) infinite;
            will-change: transform, opacity;
        }

        /* Ambient Studio Lighting (Clean, Fresh, Pure Luminous Tones - No Muddy/Dirty Shadows) */
        @keyframes auraBreathAmber {
            0% {
                transform: translate3d(0, 0, 0) scale(0.98);
                opacity: 0.45;
            }
            50% {
                transform: translate3d(-16px, 12px, 0) scale(1.08);
                opacity: 0.68;
            }
            100% {
                transform: translate3d(12px, -8px, 0) scale(0.96);
                opacity: 0.48;
            }
        }

        @keyframes auraBreathBlue {
            0% {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: 0.16;
            }
            50% {
                transform: translate3d(18px, -14px, 0) scale(1.10);
                opacity: 0.30;
            }
            100% {
                transform: translate3d(-14px, 12px, 0) scale(0.94);
                opacity: 0.18;
            }
        }

        @keyframes auraCoreSoft {
            0% {
                transform: translate3d(-50%, -50%, 0) scale(0.94);
                opacity: 0.45;
            }
            50% {
                transform: translate3d(-50%, -50%, 0) scale(1.06);
                opacity: 0.72;
            }
            100% {
                transform: translate3d(-50%, -50%, 0) scale(0.96);
                opacity: 0.50;
            }
        }

        .book-aura-amber {
            background: radial-gradient(circle, rgba(255, 255, 255, 0.95) 0%, rgba(254, 240, 138, 0.65) 25%, rgba(253, 224, 71, 0.32) 50%, rgba(250, 249, 246, 0) 74%);
            animation: auraBreathAmber 18s cubic-bezier(0.42, 0, 0.58, 1) infinite alternate;
            will-change: transform, opacity;
            pointer-events: none;
        }

        .book-aura-blue {
            background: radial-gradient(circle, rgba(255, 255, 255, 0.90) 0%, rgba(224, 242, 254, 0.55) 28%, rgba(186, 230, 253, 0.24) 52%, rgba(250, 249, 246, 0) 76%);
            animation: auraBreathBlue 24s cubic-bezier(0.42, 0, 0.58, 1) infinite alternate;
            will-change: transform, opacity;
            pointer-events: none;
        }

        .book-aura-core {
            background: radial-gradient(circle, rgba(255, 255, 255, 0.95) 0%, rgba(254, 249, 195, 0.52) 35%, rgba(250, 249, 246, 0) 72%);
            animation: auraCoreSoft 14s cubic-bezier(0.42, 0, 0.58, 1) infinite alternate;
            will-change: transform, opacity;
            pointer-events: none;
        }

        /* Monoline Concentric Pattern (Tepat Terikat pada Lebar & Posisi Buku - Statis Saat Hover) */
        .book-monoline-right {
            position: absolute;
            top: 48%;
            left: 50%;
            width: 11.5rem;
            aspect-ratio: 2 / 3;
            transform: translate(-50%, -50%) translate3d(var(--offset-x), 6px, -55px) rotateY(-13deg) scale(0.74);
            transform-origin: center left;
            pointer-events: none;
            z-index: 5;
            user-select: none;
        }
        .book-monoline-left {
            position: absolute;
            top: 48%;
            left: 50%;
            width: 11.5rem;
            aspect-ratio: 2 / 3;
            transform: translate(-50%, -50%) translate3d(calc(-1 * var(--offset-x)), 6px, -55px) rotateY(13deg) scale(0.74);
            transform-origin: center right;
            pointer-events: none;
            z-index: 5;
            user-select: none;
        }
        @media (min-width: 640px) {
            .book-monoline-right, .book-monoline-left {
                width: 13.5rem;
            }
        }
        @media (min-width: 1024px) {
            .book-monoline-right, .book-monoline-left {
                width: 15.5rem;
            }
        }

        /* Styling Tombol Kalkulator Membaca (Hanya Highlight Teks - Background & Border Konsisten) */
        .reading-calc-btn {
            background-color: #ffffff;
            border: 1px solid #e5e5e5;
            color: #a3a3a3;
            transition: color 0.2s ease;
        }
        .reading-calc-btn:hover {
            color: #404040;
        }
        .reading-calc-btn.active {
            color: #171717 !important;
            font-weight: 600 !important;
        }
        .reading-calc-btn.active:hover {
            color: #171717 !important;
        }
        /* Testimonial Wall of Love — Modern Cards & Central Gradient Aura */
        .testimonial-card {
            transition: transform 0.32s cubic-bezier(0.16, 1, 0.3, 1),
                        border-color 0.32s ease,
                        box-shadow 0.32s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .testimonial-card:hover {
            transform: translateY(-4px);
        }

        /* Seamless Infinite Marquee Scroll (Bergerak Silang / Arah Berlawanan) */
        @keyframes marqueeScrollLeft {
            0% {
                transform: translate3d(0, 0, 0);
            }
            100% {
                transform: translate3d(-50%, 0, 0);
            }
        }
        @keyframes marqueeScrollRight {
            0% {
                transform: translate3d(-50%, 0, 0);
            }
            100% {
                transform: translate3d(0, 0, 0);
            }
        }
        .animate-marquee-left {
            display: flex;
            width: max-content;
            animation: marqueeScrollLeft 40s linear infinite;
            will-change: transform;
        }
        .animate-marquee-right {
            display: flex;
            width: max-content;
            animation: marqueeScrollRight 40s linear infinite;
            will-change: transform;
        }
        .animate-marquee-left:hover,
        .animate-marquee-right:hover {
            animation-play-state: paused;
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-marquee-left,
            .animate-marquee-right {
                animation: none;
                overflow-x: auto;
            }
        }

        @keyframes auraFloat {
            0%, 100% {
                transform: translate(-50%, -50%) scale(1);
                opacity: 0.82;
            }
            50% {
                transform: translate(-50%, -50%) scale(1.06);
                opacity: 0.98;
            }
        }
        .animate-aura-float {
            animation: auraFloat 9s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-[#FAF9F6] text-stone-900 antialiased min-h-screen flex flex-col justify-between overflow-x-hidden selection:bg-stone-900 selection:text-white">
    @include('landing.home')
    @include('landing.rak-buku')
    @include('landing.ulasan-komunitas')
    @include('landing.faq')
    @include('landing.cta')
    @include('landing.footer')
    <!-- Tombol kembali ke atas -->
    <button type="button"
            id="back-to-top"
            class="fixed right-5 bottom-5 z-50 w-12 h-12 rounded-full bg-[#c4bbaa] text-stone-900 shadow-[0_8px_24px_-8px_rgba(28,25,23,0.45)] opacity-0 invisible pointer-events-none translate-y-3 flex items-center justify-center cursor-pointer transition-all duration-200 ease-out hover:bg-[#a89e8d] hover:-translate-y-1 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#a89e8d]"
            aria-label="Kembali ke atas"
            title="Kembali ke atas">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.25" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
        </svg>
    </button>

    <!-- Vanilla JavaScript: Elemen Buku Fisik Bergerak di Ruang 3D + Auto-Slide 6 Detik -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Tombol kembali ke atas
            const backToTopButton = document.getElementById('back-to-top');
            if (backToTopButton) {
                const updateBackToTopButton = () => {
                    const isAtPageBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 24;

                    if (window.scrollY > 0 && !isAtPageBottom) {
                        backToTopButton.classList.remove('opacity-0', 'invisible', 'pointer-events-none', 'translate-y-3');
                        backToTopButton.classList.add('opacity-100', 'visible', 'pointer-events-auto', 'translate-y-0');
                    } else {
                        backToTopButton.classList.add('opacity-0', 'invisible', 'pointer-events-none', 'translate-y-3');
                        backToTopButton.classList.remove('opacity-100', 'visible', 'pointer-events-auto', 'translate-y-0');
                    }
                };

                window.addEventListener('scroll', updateBackToTopButton, { passive: true });
                updateBackToTopButton();

                backToTopButton.addEventListener('click', () => {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }

            // FAQ: hanya satu pertanyaan terbuka dalam satu waktu
            const faqItems = document.querySelectorAll('#faq-accordion .faq-item');
            faqItems.forEach((item) => {
                item.addEventListener('toggle', () => {
                    if (!item.open) return;

                    faqItems.forEach((otherItem) => {
                        if (otherItem !== item) {
                            otherItem.removeAttribute('open');
                        }
                    });
                });
            });

            const books = JSON.parse(document.getElementById('landing-books-data').textContent);
            const total = books.length;
            let currentIndex = 0;
            let isTransitioning = false;
            const AUTO_SLIDE_DELAY = 6000; // 6 Detik
            let slideTimer = null;
            let slideStartTime = 0;
            let remainingTime = AUTO_SLIDE_DELAY;
            let isPaused = false;

            const carouselContainer = document.getElementById('carousel-container');
            const bookCards = Array.from(document.querySelectorAll('.book-card-item'));
            const metaContainer = document.getElementById('book-meta-container');
            const titleEl = document.getElementById('book-title');
            const authorEl = document.getElementById('book-author');
            const ratingEl = document.getElementById('book-rating');
            const btnPrev = document.getElementById('prev-book');
            const btnNext = document.getElementById('next-book');

            // Typewriter Effect pada Eyebrow Label
            const typewriterPhrases = [
                "Pengalaman Membaca Buku #1",
                "Pengalaman Menulis Karya #1",
                "Pengalaman Menyusun Buku #1",
                "Pengalaman Komunitas Literasi #1",
                "Pengalaman Menemukan Wawasan #1",
                "Pengalaman Berbagi Inspirasi #1",
                "Pengalaman Belajar Hal Baru #1",
                "Pengalaman Menulis Cerita #1",
                "Pengalaman Bedah Buku Daring #1",
                "Pengalaman Menjelajahi Pengetahuan #1"
            ];

            const typeTextEl = document.getElementById('typewriter-text');
            if (typeTextEl) {
                let pIndex = 0;
                let cIndex = typewriterPhrases[0].length;
                let isDeleting = true;

                function stepTypewriter() {
                    const phrase = typewriterPhrases[pIndex];

                    if (isDeleting) {
                        cIndex--;
                        typeTextEl.textContent = phrase.substring(0, cIndex);
                    } else {
                        cIndex++;
                        typeTextEl.textContent = phrase.substring(0, cIndex);
                    }

                    // Kecepatan: mengetik dibuat cepat (38ms), menghapus dibuat lebih santai/lambat (58ms)
                    let delay = isDeleting ? 58 : 38;

                    if (!isDeleting && cIndex === phrase.length) {
                        // Saat teks penuh: tahan lebih lama (2.6 detik) sebelum perlahan dihapus
                        delay = 2600;
                        isDeleting = true;
                    } else if (isDeleting && cIndex === 0) {
                        // Saat teks kosong: cepat langsung mulai mengetik kalimat baru (220ms)
                        isDeleting = false;
                        pIndex = (pIndex + 1) % typewriterPhrases.length;
                        delay = 220;
                    }

                    setTimeout(stepTypewriter, delay);
                }

                setTimeout(stepTypewriter, 2600);
            }

            // Posisi 3D Nyata: Elemen buku yang berpindah posisi secara fisik
            function updateCarousel() {
                const cur = currentIndex;

                bookCards.forEach((card, i) => {
                    let diff = i - cur;
                    if (diff > total / 2) diff -= total;
                    if (diff < -total / 2) diff += total;

                    card.classList.remove('pos-center', 'pos-left', 'pos-right', 'pos-far-left', 'pos-far-right', 'pos-hidden');

                    if (diff === 0) {
                        card.classList.add('pos-center');
                        card.title = `Buku aktif: ${books[i].title}`;
                    } else if (diff === -1) {
                        card.classList.add('pos-left');
                        card.title = `Klik untuk geser ke buku sebelumnya: ${books[i].title}`;
                    } else if (diff === 1) {
                        card.classList.add('pos-right');
                        card.title = `Klik untuk geser ke buku berikutnya: ${books[i].title}`;
                    } else if (diff <= -2) {
                        card.classList.add('pos-far-left');
                    } else if (diff >= 2) {
                        card.classList.add('pos-far-right');
                    }
                });

                // Perbarui informasi teks buku aktif secara instan dengan animasi cepat
                const curBook = books[cur];
                if (titleEl) titleEl.textContent = curBook.title;
                if (authorEl) authorEl.textContent = curBook.author;
                if (ratingEl) ratingEl.textContent = curBook.rating;

                if (metaContainer) {
                    metaContainer.classList.remove('text-quick-glide');
                    void metaContainer.offsetWidth; // Trigger reflow bersih untuk memulai animasi cepat
                    metaContainer.classList.add('text-quick-glide');
                }
            }

            function goToPrev() {
                if (isTransitioning) return;
                isTransitioning = true;
                currentIndex = (currentIndex - 1 + total) % total;
                updateCarousel();
                setTimeout(() => { isTransitioning = false; }, 320);
                startOrResumeSlide();
            }

            function goToNext() {
                if (isTransitioning) return;
                isTransitioning = true;
                currentIndex = (currentIndex + 1) % total;
                updateCarousel();
                setTimeout(() => { isTransitioning = false; }, 320);
                startOrResumeSlide();
            }

            // Klik langsung pada kartu buku
            bookCards.forEach((card, i) => {
                card.addEventListener('click', () => {
                    if (isTransitioning) return;
                    let diff = i - currentIndex;
                    if (diff > total / 2) diff -= total;
                    if (diff < -total / 2) diff += total;

                    if (diff === -1) {
                        goToPrev();
                    } else if (diff === 1) {
                        goToNext();
                    }
                });

                // Aksesibilitas keyboard Enter / Spasi
                card.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        card.click();
                    }
                });
            });

            // Tombol panah navigasi
            if (btnPrev) btnPrev.addEventListener('click', goToPrev);
            if (btnNext) btnNext.addEventListener('click', goToNext);

            // Inisialisasi awal posisi panggung buku
            updateCarousel();

            function isAnyBookHovered() {
                return bookCards.some(card => {
                    try {
                        return card.matches(':hover');
                    } catch (e) {
                        return false;
                    }
                });
            }

            // Auto-Slide Timer (Otomatis berpindah slide setiap 6 detik)
            function startOrResumeSlide() {
                if (slideTimer) {
                    clearTimeout(slideTimer);
                    slideTimer = null;
                }

                if (isPaused || isAnyBookHovered() || document.hidden) {
                    return;
                }

                slideTimer = setTimeout(() => {
                    if (!isPaused && !isAnyBookHovered() && !document.hidden) {
                        goToNext();
                    }
                }, AUTO_SLIDE_DELAY);
            }

            // Jeda sementara auto-slide saat buku di-hover
            function pauseSlide() {
                isPaused = true;
                if (slideTimer) {
                    clearTimeout(slideTimer);
                    slideTimer = null;
                }
            }

            // Lanjutkan auto-slide saat mouse meninggalkan buku
            function resumeSlide() {
                setTimeout(() => {
                    if (!isAnyBookHovered()) {
                        isPaused = false;
                        startOrResumeSlide();
                    }
                }, 60);
            }

            // Jeda slide HANYA saat kursor mouse berada tepat di atas fisik kartu buku
            bookCards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    pauseSlide();
                });

                card.addEventListener('mouseleave', () => {
                    resumeSlide();
                });
            });

            // Navigasi Keyboard Panah
            window.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowLeft') {
                    goToPrev();
                } else if (e.key === 'ArrowRight') {
                    goToNext();
                }
            });

            // Sentuhan Layar HP (Touch Swipe)
            let touchStartX = 0;
            let touchEndX = 0;
            carouselContainer.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });

            carouselContainer.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                const diff = touchEndX - touchStartX;
                if (Math.abs(diff) > 40) {
                    if (diff > 0) {
                        goToPrev();
                    } else {
                        goToNext();
                    }
                }
            }, { passive: true });

            // Siklus tab visibility browser
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    pauseSlide();
                } else {
                    resumeSlide();
                }
            });

            // 10. Kalkulator Interaktif Target Membaca Harian
            const readingTargetData = {
                '5': { hours: '~30 Jam', memory: '+18%' },
                '10': { hours: '~61 Jam', memory: '+34%' },
                '15': { hours: '~91 Jam', memory: '+48%' },
                '20': { hours: '~122 Jam', memory: '+64%' }
            };

            const calcBtns = document.querySelectorAll('.reading-calc-btn');
            const calcBooksDisplay = document.getElementById('calc-books-display');
            const calcDetailDisplay = document.getElementById('calc-detail-display');
            const calcMemoryText = document.getElementById('calc-memory-text');

            const activeClasses = ['active', 'text-neutral-900', 'font-semibold'];
            const inactiveClasses = ['text-neutral-400', 'hover:text-neutral-700'];

            calcBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const minutes = btn.getAttribute('data-minutes');
                    if (!minutes || !readingTargetData[minutes]) return;

                    // Update styling tombol aktif & tidak aktif
                    calcBtns.forEach(b => {
                        b.classList.remove(...activeClasses);
                        b.classList.add(...inactiveClasses);
                    });

                    btn.classList.remove(...inactiveClasses);
                    btn.classList.add(...activeClasses);

                    // Transisi micro-fade halus pada angka hasil
                    if (calcBooksDisplay) {
                        calcBooksDisplay.style.opacity = '0.25';
                        calcBooksDisplay.style.transform = 'translateY(2px)';
                    }
                    if (calcDetailDisplay) {
                        calcDetailDisplay.style.opacity = '0.25';
                    }

                    setTimeout(() => {
                        const target = readingTargetData[minutes];
                        if (calcBooksDisplay) {
                            calcBooksDisplay.textContent = target.hours;
                            calcBooksDisplay.style.opacity = '1';
                            calcBooksDisplay.style.transform = 'translateY(0)';
                        }
                        if (calcMemoryText) {
                            calcMemoryText.textContent = target.memory;
                        }
                        if (calcDetailDisplay) {
                            calcDetailDisplay.style.opacity = '1';
                        }
                    }, 120);
                });
            });

            // Mulai auto-slide 6 detik pertama
            startOrResumeSlide();
        });
    </script>
</body>
</html>