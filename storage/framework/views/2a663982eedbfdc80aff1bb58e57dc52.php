<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>RapidTech.mrq – <?php echo e(__('Servis Laptop Merauke')); ?></title>

    
    <?php
        $jumlahLaptop = \App\Support\Usaha::laptopDitangani();
        $videos = \App\Support\Usaha::video();
        $metaDesc = __('Servis laptop di Merauke: install ulang Windows, cleaning, repasta, ganti baterai, dan perbaikan layar. Diagnosa gratis, garansi 2 bulan, buka setiap hari 09.00-22.00 WIT.');
        $canon = secure_url(\App\Support\Bahasa::en() ? '/en' : '/');
        $ogImage = secure_url('/images/logo.png');
        $ld = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => 'RapidTech.mrq',
            'description' => $metaDesc,
            'url' => $canon,
            'image' => $ogImage,
            'telephone' => '+6282199547682',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jalur 2, Bambu Pemali',
                'addressLocality' => 'Merauke',
                'addressRegion' => 'Papua Selatan',
                'postalCode' => '99614',
                'addressCountry' => 'ID',
            ],
            'geo' => ['@type' => 'GeoCoordinates', 'latitude' => -8.506302, 'longitude' => 140.392217],
            'openingHoursSpecification' => [[
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                'opens' => '09:00',
                'closes' => '22:00',
            ]],
            'sameAs' => ['https://www.instagram.com/rapidtech_mrq'],
        ];
    ?>
    <meta name="description" content="<?php echo e($metaDesc); ?>" />
    <link rel="canonical" href="<?php echo e($canon); ?>" />
    <?php echo $__env->make('partials.hreflang', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="RapidTech.mrq" />
    <meta property="og:title" content="RapidTech.mrq – <?php echo e(__('Servis Laptop Merauke')); ?>" />
    <meta property="og:description" content="<?php echo e($metaDesc); ?>" />
    <meta property="og:url" content="<?php echo e($canon); ?>" />
    <meta property="og:image" content="<?php echo e($ogImage); ?>" />
    <meta name="twitter:card" content="summary" />
    <script type="application/ld+json"><?php echo json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>

    
    <link rel="icon" type="image/jpeg" href="/images/logo.png" />
    <link rel="shortcut icon" href="/images/logo.png" />

    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            blue: '#3B82F6',
                            blueDim: '#1D4ED8',
                            dark: '#0D0F14',
                            card: '#13161E',
                            border: '#1E2330',
                            muted: '#6B7280',
                            text: '#E2E8F0',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    animation: {
                        'fade-up': 'fadeUp 0.7s ease both',
                        'glow-pulse': 'glowPulse 3s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeUp: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateY(24px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateY(0)'
                            },
                        },
                        glowPulse: {
                            '0%, 100%': {
                                boxShadow: '0 0 20px 2px rgba(59,130,246,0.25)'
                            },
                            '50%': {
                                boxShadow: '0 0 40px 8px rgba(59,130,246,0.45)'
                            },
                        }
                    }
                }
            }
        }
    </script>

    
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap"
        rel="stylesheet" />

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        /* ── Base ─────────────────────────────────────────────── */
        html,
        body {
            background-color: #0D0F14;
            color: #E2E8F0;
            transition: background-color 0.4s ease, color 0.4s ease;
        }

        /* ── Light Mode Base ──────────────────────────────────── */
        html.light body {
            background-color: #F0F4FF;
            color: #1E2330;
        }

        /* Scanline texture overlay */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: repeating-linear-gradient(0deg,
                    rgba(255, 255, 255, 0.015) 0px,
                    rgba(255, 255, 255, 0.015) 1px,
                    transparent 1px,
                    transparent 4px);
            pointer-events: none;
            z-index: 0;
            transition: opacity 0.4s ease;
        }

        html.light body::before {
            opacity: 0.3;
        }

        /* ── Hero orb ─────────────────────────────────────────── */
        .hero-orb {
            position: absolute;
            width: 700px;
            height: 700px;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.18) 0%, transparent 70%);
            filter: blur(60px);
            top: -120px;
            left: 50%;
            transform: translateX(-50%);
            animation: glowPulse 4s ease-in-out infinite;
        }

        /* ── Navbar glass ─────────────────────────────────────── */
        .navbar-glass {
            background: rgba(13, 15, 20, 0.82);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(30, 35, 48, 0.8);
            transition: background 0.4s ease, border-color 0.4s ease;
        }

        html.light .navbar-glass {
            background: rgba(240, 244, 255, 0.88);
            border-bottom: 1px solid rgba(203, 213, 225, 0.8);
        }

        /* ── Mobile menu transition ───────────────────────────── */
        #mobile-menu {
            transition: max-height 0.35s ease, opacity 0.35s ease;
        }

        /* ── CTA button glow ──────────────────────────────────── */
        .btn-primary {
            background: linear-gradient(135deg, #3B82F6 0%, #1D4ED8 100%);
            box-shadow: 0 0 0 0 rgba(59, 130, 246, 0);
            transition: box-shadow 0.3s ease, transform 0.2s ease;
        }

        .btn-primary:hover {
            box-shadow: 0 0 24px 6px rgba(59, 130, 246, 0.4);
            transform: translateY(-2px);
        }

        /* ── Stat card ────────────────────────────────────────── */
        .stat-card {
            border: 1px solid #1E2330;
            background: rgba(19, 22, 30, 0.7);
            transition: border-color 0.3s, background 0.4s ease;
        }

        .stat-card:hover {
            border-color: rgba(59, 130, 246, 0.4);
        }

        html.light .stat-card {
            border: 1px solid #CBD5E1;
            background: rgba(255, 255, 255, 0.8);
        }

        /* ── Light mode: brand overrides ─────────────────────── */
        html.light .text-brand-text { color: #1E2330 !important; }
        html.light .text-brand-muted { color: #64748B !important; }
        html.light .bg-brand-card { background-color: #FFFFFF !important; }
        html.light .bg-brand-dark { background-color: #F0F4FF !important; }
        html.light .border-brand-border { border-color: #CBD5E1 !important; }
        html.light .border-t.border-brand-border { border-color: #CBD5E1 !important; }

        html.light [class*="bg-brand-card"] {
            background-color: #FFFFFF;
        }
        html.light [class*="border-brand-border"] {
            border-color: #CBD5E1;
        }
        html.light [class*="bg-brand-dark"] {
            background-color: #F0F4FF;
        }
        html.light footer {
            background-color: #E8EDF8;
            border-top-color: #CBD5E1;
        }
        html.light .hero-orb {
            background: radial-gradient(circle, rgba(59, 130, 246, 0.12) 0%, transparent 70%);
        }

        /* ── Theme Toggle Button ─────────────────────────────── */
        #theme-toggle {
            position: relative;
            width: 44px;
            height: 24px;
            border-radius: 9999px;
            background: linear-gradient(135deg, #1D4ED8, #3B82F6);
            border: none;
            cursor: pointer;
            transition: background 0.4s ease, box-shadow 0.3s ease;
            box-shadow: 0 0 10px 2px rgba(59, 130, 246, 0.3);
            flex-shrink: 0;
        }

        html.light #theme-toggle {
            background: linear-gradient(135deg, #F59E0B, #FBBF24);
            box-shadow: 0 0 10px 2px rgba(251, 191, 36, 0.4);
        }

        #theme-toggle-thumb {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 18px;
            height: 18px;
            border-radius: 9999px;
            background: white;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
        }

        html.light #theme-toggle-thumb {
            transform: translateX(20px);
        }

        #theme-toggle-icon-moon { display: inline; }
        #theme-toggle-icon-sun { display: none; }
        html.light #theme-toggle-icon-moon { display: none; }
        html.light #theme-toggle-icon-sun { display: inline; }

        /* ── Cara Kerja: travelling dot ───────────────────────── */
        @keyframes travelDot {
            0% {
                left: 0%;
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                left: 100%;
                opacity: 0;
            }
        }

        /* ── Animation delay utilities ────────────────────────── */
        .delay-100 {
            animation-delay: 0.1s;
        }

        .delay-200 {
            animation-delay: 0.2s;
        }

        .delay-300 {
            animation-delay: 0.3s;
        }

        .delay-500 {
            animation-delay: 0.5s;
        }

        /* ── WA Team Modal ────────────────────────────────────── */
        #wa-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(7, 9, 14, 0.75);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        #wa-modal-overlay.open {
            opacity: 1;
            pointer-events: all;
        }

        #wa-modal {
            background: linear-gradient(135deg, #13161E 0%, #0D0F14 100%);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 24px;
            padding: 2rem;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 0 60px 10px rgba(59, 130, 246, 0.12),
                0 25px 50px rgba(0, 0, 0, 0.6);
            transform: translateY(24px) scale(0.97);
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1),
                opacity 0.3s ease;
            opacity: 0;
            position: relative;
            overflow: hidden;
        }

        #wa-modal-overlay.open #wa-modal {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        #wa-modal::before {
            content: '';
            position: absolute;
            top: -80px;
            left: -80px;
            width: 240px;
            height: 240px;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        #wa-modal::after {
            content: '';
            position: absolute;
            bottom: -60px;
            right: -60px;
            width: 180px;
            height: 180px;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        .wa-contact-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid rgba(30, 35, 48, 0.8);
            background: rgba(19, 22, 30, 0.6);
            text-decoration: none;
            transition: border-color 0.25s ease, background 0.25s ease,
                transform 0.25s ease, box-shadow 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .wa-contact-card:hover {
            border-color: rgba(37, 211, 102, 0.45);
            background: rgba(37, 211, 102, 0.07);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(37, 211, 102, 0.1);
        }

        .wa-contact-card .wa-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #1a472a 0%, #15803d 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 800;
            color: #4ade80;
            font-family: 'JetBrains Mono', monospace;
            flex-shrink: 0;
            border: 1px solid rgba(74, 222, 128, 0.2);
        }

        .wa-contact-card .wa-info {
            flex: 1;
            min-width: 0;
        }

        .wa-contact-card .wa-name {
            font-size: 14px;
            font-weight: 700;
            color: #E2E8F0;
            margin-bottom: 2px;
        }

        .wa-contact-card .wa-number {
            font-size: 12px;
            font-family: 'JetBrains Mono', monospace;
            color: #6B7280;
        }

        .wa-contact-card .wa-btn-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: rgba(37, 211, 102, 0.12);
            border: 1px solid rgba(37, 211, 102, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #25D366;
            font-size: 16px;
            flex-shrink: 0;
            transition: background 0.2s, border-color 0.2s;
        }

        .wa-contact-card:hover .wa-btn-icon {
            background: rgba(37, 211, 102, 0.22);
            border-color: rgba(37, 211, 102, 0.4);
        }

        @keyframes modalCardIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #wa-modal-overlay.open .wa-contact-card:nth-child(1) {
            animation: modalCardIn 0.4s ease 0.1s both;
        }

        #wa-modal-overlay.open .wa-contact-card:nth-child(2) {
            animation: modalCardIn 0.4s ease 0.18s both;
        }

        #wa-modal-overlay.open .wa-contact-card:nth-child(3) {
            animation: modalCardIn 0.4s ease 0.26s both;
        }

        #wa-modal-overlay.open .wa-contact-card:nth-child(4) {
            animation: modalCardIn 0.4s ease 0.34s both;
        }

        /* Kartu lokasi yang sedang dipilih di peta */
        .lokasi-card.is-active { border-color: rgba(59, 130, 246, .7) !important; box-shadow: 0 0 0 3px rgba(59, 130, 246, .15); }
        .lokasi-card.is-active .lokasi-num { background-color: #2563EB; color: #fff; }
        .leaflet-popup-content a { color: #fff !important; }

        /* ══════════════════════════════════════════════════════════
           LIGHT MODE: penyesuaian kontras (mode gelap tidak berubah)
           ══════════════════════════════════════════════════════════ */

        /* Aksen pastel yang dibuat untuk latar gelap -> versi lebih pekat */
        html.light .text-blue-400 { color: #2563EB; }
        html.light .text-blue-300 { color: #1D4ED8; }
        html.light .text-green-400 { color: #16A34A; }
        html.light .text-orange-400 { color: #EA580C; }
        html.light .text-pink-400 { color: #DB2777; }
        html.light .text-red-400 { color: #DC2626; }
        html.light .bg-green-400 { background-color: #22C55E; }
        html.light .group:hover .group-hover\:text-blue-300 { color: #1D4ED8; }
        html.light .text-blue-400\/70 { color: rgba(37, 99, 235, .8); }

        /* Efek hover tombol & menu: jangan jadi kotak gelap di mode terang */
        html.light .hover\:bg-brand-border:hover { background-color: #E2E8F0; }
        html.light .hover\:bg-brand-card:hover { background-color: #FFFFFF; }

        /* Garis pemisah tipis (h-px bg-brand-border) */
        html.light .bg-brand-border { background-color: #CBD5E1; }

        /* Kartu Best Deal: gradasi ke putih, teks biru tua */
        html.light .best-deal-card {
            background-image: linear-gradient(to bottom, #DBEAFE 0%, #FFFFFF 70%);
            box-shadow: 0 10px 30px -10px rgba(37, 99, 235, .35);
        }
        html.light .best-deal-card .text-blue-200 { color: #1E3A8A; }
        html.light .best-deal-card .text-blue-300\/70 { color: #475569; }
        html.light .best-deal-card .text-blue-300 { color: #2563EB; }
        html.light .best-deal-card .text-blue-400\/60 { color: #94A3B8; }
        html.light .best-deal-card .text-white { color: #0F172A; }
        html.light .best-deal-card .bg-blue-500\/25 { background-color: #BFDBFE; }
        html.light .best-deal-card .bg-blue-500 .text-white,
        html.light .best-deal-card .bg-blue-500.text-white,
        html.light .best-deal-card .bg-blue-600.text-white,
        html.light .best-deal-card a.text-white { color: #FFFFFF; }
        html.light .best-deal-card .text-green-400 { color: #15803D; }
        html.light .best-deal-card .bg-green-500\/20 { background-color: #DCFCE7; }

        /* Kartu "Keamanan datamu" */
        html.light .data-card {
            background-image: linear-gradient(to bottom, #DBEAFE 0%, #FFFFFF 75%);
            border-color: rgba(37, 99, 235, .35);
        }

        /* CTA "Masih bingung?": dibuat biru pekat supaya teks putih tetap terbaca */
        html.light .cta-card {
            background-image: linear-gradient(135deg, #2563EB 0%, #1D4ED8 55%, #1E3A8A 100%);
            border-color: rgba(37, 99, 235, .5);
            box-shadow: 0 20px 50px -15px rgba(30, 64, 175, .55);
        }
        html.light .cta-card .text-blue-300 { color: #BFDBFE; }
        html.light .cta-card .text-blue-200\/70 { color: rgba(219, 234, 254, .9); }
        html.light .cta-card .text-blue-300\/50 { color: rgba(191, 219, 254, .75); }
        html.light .cta-card .bg-blue-500\/15 { background-color: rgba(255, 255, 255, .12); }
        html.light .cta-card .border-blue-400\/30 { border-color: rgba(255, 255, 255, .3); }

        /* Bayangan di atas peta */
        html.light .map-fade { background-image: linear-gradient(to bottom, rgba(240, 244, 255, .6), transparent); }

        /* Modal "Pilih Tim" versi terang */
        html.light #wa-modal-overlay { background: rgba(15, 23, 42, .45); }
        html.light #wa-modal {
            background: linear-gradient(135deg, #FFFFFF 0%, #F0F4FF 100%);
            border-color: rgba(37, 99, 235, .25);
            box-shadow: 0 0 60px 10px rgba(37, 99, 235, .10), 0 25px 50px rgba(15, 23, 42, .25);
        }
        html.light #wa-modal .text-white { color: #0F172A; }
        html.light #wa-modal .text-gray-500 { color: #64748B; }
        html.light #wa-modal .text-gray-600 { color: #94A3B8; }
        html.light #wa-modal .border-gray-700 { border-color: #CBD5E1; }
        html.light .wa-contact-card { background: #FFFFFF; border-color: #E2E8F0; }
        html.light .wa-contact-card:hover { background: #F0FDF4; border-color: rgba(22, 163, 74, .45); }
        html.light .wa-contact-card .wa-avatar {
            background: linear-gradient(135deg, #DCFCE7 0%, #BBF7D0 100%);
            color: #15803D;
            border-color: rgba(22, 163, 74, .25);
        }
        html.light .wa-contact-card .wa-name { color: #0F172A; }
        html.light .wa-contact-card .wa-number { color: #64748B; }
        html.light .wa-contact-card .wa-btn-icon { color: #16A34A; background: #DCFCE7; border-color: rgba(22, 163, 74, .25); }

        /* Ikon yang disembunyikan tetap tersembunyi, apa pun urutan CSS Font Awesome & Tailwind */
        [class*="fa-"].hidden { display: none !important; }

        /* Bagian video IG hanya tampil di desktop browser (sembunyi di HP & iPad) */
        @media (max-width: 1024px), (hover: none) and (pointer: coarse) {
            .video-desktop-only { display: none !important; }
        }
    </style>
</head>

<body class="dark font-sans antialiased relative">

    
    <?php
        $rtTeks = [
            'modeTerang' => __('Mode Terang'),
            'modeGelap' => __('Mode Gelap'),
            'buka' => __('Buka Sekarang'),
            'tutup' => __('Tutup'),
            'melayani' => __('Melayani area Merauke & sekitarnya'),
            'sedangTutup' => __('Sedang Tutup'),
            'chat' => __('Chat'),
            'rute' => __('Rute'),
            'perbesarFoto' => __('Klik foto untuk perbesar'),
            'waSalamLayanan' => __('Halo RapidTech, saya mau pesan layanan:'),
            'waSalamKonsul' => __('Halo RapidTech, saya mau konsultasi mengenai laptop saya.'),
            'waLabelMetode' => __('Metode pengantaran'),
            'waLabelAlamat' => __('Alamat / Patokan'),
            'waMetodeAntar' => __('Antar sendiri ke rumah teknisi'),
            'waMetodeJemput' => __('Jemput / Take Away oleh tim RapidTech'),
            'waMetodeKurir' => __('Kirim via kurir / ojek online'),
        ];
    ?>
    <script>
        window.RT_TEKS = <?php echo json_encode($rtTeks, 15, 512) ?>;
    </script>

    
    
    
    <header class="navbar-glass fixed top-0 inset-x-0 z-50">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                
                <a href="#" class="flex items-center gap-2 group">
                    <img src="/images/logo.png" alt="RapidTech.mrq Logo"
                        class="w-8 h-8 rounded-lg object-cover
                                ring-1 ring-blue-600/40
                                group-hover:ring-blue-500/70 transition-all duration-200" />
                    <span class="text-lg font-bold tracking-tight text-brand-text">
                        Rapid<span class="text-brand-blue">Tech</span><span
                            class="text-brand-muted font-light">.mrq</span>
                    </span>
                </a>

                
                <div class="hidden md:flex items-center gap-1">
                    <?php $__currentLoopData = [['href' => '#about', 'label' => 'Tentang Kami'], ['href' => '#services', 'label' => 'Layanan'], ['href' => '#how', 'label' => 'Cara Kerja'], ['href' => '#gallery', 'label' => 'Galeri'], ['href' => '#faq', 'label' => 'FAQ'], ['href' => '#location', 'label' => 'Lokasi']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e($item['href']); ?>"
                            class="px-4 py-2 rounded-md text-sm font-medium text-brand-muted
                              hover:text-brand-text hover:bg-brand-border transition-all duration-200">
                            <?php echo e(__($item['label'])); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    
                    <div class="ml-2"><?php echo $__env->make('partials.pilih-bahasa', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>

                    
                    <button id="theme-toggle" aria-label="Toggle dark/light mode" title="Toggle mode">
                        <div id="theme-toggle-thumb">
                            <span id="theme-toggle-icon-moon" style="color:#1D4ED8;">🌙</span>
                            <span id="theme-toggle-icon-sun" style="color:#F59E0B;">☀️</span>
                        </div>
                    </button>

                    <a href="#contact"
                        class="ml-4 btn-primary flex items-center gap-2 px-4 py-2 rounded-lg
                           text-sm font-semibold text-white">
                        <i class="fa-solid fa-headset text-xs"></i>
                        <?php echo e(__('Butuh Bantuan')); ?>

                    </a>
                </div>

                
                <div class="md:hidden flex items-center gap-2">
                    <?php echo $__env->make('partials.pilih-bahasa', ['ringkas' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <button id="theme-toggle-mobile" onclick="toggleTheme()"
                        aria-label="Toggle dark/light mode"
                        class="flex items-center justify-center w-9 h-9 rounded-lg
                               text-brand-muted hover:text-brand-text hover:bg-brand-border transition">
                        <i class="fa-solid fa-moon text-sm text-brand-blue" id="mobile-header-icon-moon"></i>
                        <i class="fa-solid fa-sun text-sm text-yellow-400 hidden" id="mobile-header-icon-sun"></i>
                    </button>
                    <button id="menu-btn"
                        class="flex items-center justify-center w-9 h-9 rounded-lg
                                text-brand-muted hover:text-brand-text hover:bg-brand-border transition"
                        aria-label="<?php echo e(__('Buka menu')); ?>">
                        <i class="fa-solid fa-bars text-base" id="menu-icon"></i>
                    </button>
                </div>
            </div>

            
            <div id="mobile-menu" class="md:hidden overflow-hidden max-h-0 opacity-0">
                <div class="pb-4 pt-2 flex flex-col gap-1 border-t border-brand-border mt-1">
                    <?php $__currentLoopData = [['href' => '#about', 'icon' => 'fa-circle-info', 'label' => 'Tentang Kami'], ['href' => '#services', 'icon' => 'fa-screwdriver-wrench', 'label' => 'Layanan'], ['href' => '#how', 'icon' => 'fa-list-check', 'label' => 'Cara Kerja'], ['href' => '#gallery', 'icon' => 'fa-images', 'label' => 'Galeri'], ['href' => '#faq', 'icon' => 'fa-circle-question', 'label' => 'FAQ'], ['href' => '#location', 'icon' => 'fa-location-dot', 'label' => 'Lokasi'], ['href' => '#contact', 'icon' => 'fa-headset', 'label' => 'Butuh Bantuan']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e($item['href']); ?>"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium
                               text-brand-muted hover:text-brand-text hover:bg-brand-border transition">
                            <i class="fa-solid <?php echo e($item['icon']); ?> w-4 text-brand-blue"></i>
                            <?php echo e(__($item['label'])); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    
                    <button onclick="toggleTheme()"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium
                               text-brand-muted hover:text-brand-text hover:bg-brand-border transition w-full text-left"
                        id="mobile-theme-btn">
                        <i class="fa-solid fa-circle-half-stroke w-4 text-brand-blue"></i>
                        <span id="mobile-theme-label"><?php echo e(__('Mode Terang')); ?></span>
                    </button>
                </div>
            </div>
        </nav>
    </header>
    


    
    
    
    <section id="hero" class="relative min-h-screen flex items-center overflow-hidden pt-16">

        
        <div class="hero-orb" aria-hidden="true"></div>

        
        <div class="absolute inset-0 z-0"
            style="background-image: radial-gradient(rgba(59,130,246,0.12) 1px, transparent 1px);
                background-size: 36px 36px;">
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 w-full">
            <div class="max-w-3xl mx-auto text-center">

                
                <div
                    class="animate-fade-up inline-flex items-center gap-2 px-3 py-1.5 mb-6
                         rounded-full border border-blue-600/30 bg-blue-600/10 text-blue-400
                         text-xs font-mono font-medium tracking-widest uppercase">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span>
                    Merauke &mdash; <?php echo e(__('Jasa Servis Laptop Profesional')); ?>

                </div>

                
                <h1
                    class="animate-fade-up delay-100 text-4xl sm:text-5xl lg:text-6xl font-extrabold
                        leading-tight tracking-tight text-brand-text mb-6">
                    <?php echo e(__('Kembalikan Performa')); ?>

                    <span class="relative inline-block">
                        <span class="text-brand-blue"><?php echo e(__('Laptopmu')); ?></span>
                        <svg class="absolute -bottom-1 left-0 w-full" viewBox="0 0 220 10"
                            xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M2 8 Q110 2 218 8" stroke="#3B82F6" stroke-width="2.5" fill="none"
                                stroke-linecap="round" opacity="0.6" />
                        </svg>
                    </span>
                    <br /><?php echo e(__('Seperti Baru.')); ?>

                </h1>

                
                <p
                    class="animate-fade-up delay-200 text-base sm:text-lg text-brand-muted
                       leading-relaxed max-w-xl mx-auto mb-10">
                    <?php echo e(__('RapidTech.mrq hadir untuk menangani laptop lambat, overheat, hingga masalah sistem operasi yang bikin kerja terhambat —')); ?>

                    <span class="text-brand-text font-medium"><?php echo e(__('cepat, tuntas, dan bergaransi')); ?></span>.
                </p>

                
                <div class="animate-fade-up delay-300 flex flex-wrap justify-center gap-2 mb-10">
                    <?php $__currentLoopData = [['icon' => 'fa-gauge-high', 'text' => 'Laptop Lambat'], ['icon' => 'fa-temperature-high', 'text' => 'Overheat'], ['icon' => 'fa-hard-drive', 'text' => 'Instal / Repair OS'], ['icon' => 'fa-battery-quarter', 'text' => 'Baterai Drop'], ['icon' => 'fa-display', 'text' => 'Layar Rusak']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span
                            class="flex items-center gap-1.5 px-3 py-1.5 rounded-full
                                  bg-brand-card border border-brand-border
                                  text-xs font-medium text-brand-muted">
                            <i class="fa-solid <?php echo e($pill['icon']); ?> text-brand-blue text-[10px]"></i>
                            <?php echo e(__($pill['text'])); ?>

                        </span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                
                <div class="animate-fade-up delay-500 flex flex-col sm:flex-row justify-center gap-3">
                    <a href="#services"
                        class="btn-primary inline-flex items-center justify-center gap-2
                          px-7 py-3.5 rounded-xl text-sm font-bold text-white">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                        <?php echo e(__('Lihat Layanan Kami')); ?>

                    </a>
                    <a href="https://wa.me/6282199547682" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2
                          px-7 py-3.5 rounded-xl text-sm font-semibold
                          border border-brand-border text-brand-text
                          hover:border-blue-600/50 hover:bg-brand-card transition-all duration-200">
                        <i class="fa-brands fa-whatsapp text-green-400"></i>
                        <?php echo e(__('Hubungi via WhatsApp')); ?>

                    </a>
                </div>

                
                <div class="animate-fade-up delay-500 mt-16 grid grid-cols-3 gap-4 max-w-lg mx-auto">
                    <div class="stat-card rounded-xl p-4 text-center">
                        <p class="text-2xl font-extrabold font-mono text-brand-blue" data-laptop-ditangani>
                            <?php echo e($jumlahLaptop); ?>

                        </p>
                        <p class="text-xs text-brand-muted mt-0.5 leading-snug">
                            <?php echo e(__('Laptop Ditangani')); ?>

                        </p>
                    </div>
                    <?php $__currentLoopData = [['value' => '1-5j', 'label' => 'Umumnya Selesai'], ['value' => '2 Bln', 'label' => 'Garansi Servis']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="stat-card rounded-xl p-4 text-center">
                            <p class="text-2xl font-extrabold font-mono text-brand-blue">
                                <?php echo e(__($stat['value'])); ?>

                            </p>
                            <p class="text-xs text-brand-muted mt-0.5 leading-snug">
                                <?php echo e(__($stat['label'])); ?>

                            </p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                
                <div class="mt-16 flex justify-center">
                    <a href="#services"
                        class="flex flex-col items-center gap-1.5 text-brand-muted
                           hover:text-brand-blue transition group">
                        <span class="text-xs font-mono tracking-widest uppercase opacity-60">Scroll</span>
                        <i
                            class="fa-solid fa-chevron-down text-sm animate-bounce
                               group-hover:text-brand-blue"></i>
                    </a>
                </div>

            </div>
        </div>
    </section>
    


    
    
    
    <section id="about" class="relative z-10 py-24 px-4 sm:px-6 lg:px-8">
        <div
            class="absolute inset-x-0 top-0 h-px bg-gradient-to-r
                 from-transparent via-blue-600/30 to-transparent">
        </div>

        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">

                
                <div>
                    <span
                        class="inline-flex items-center gap-2 px-3 py-1.5 mb-4 rounded-full
                             border border-blue-600/30 bg-blue-600/10 text-blue-400
                             text-xs font-mono font-medium tracking-widest uppercase">
                        <i class="fa-solid fa-circle-info text-[10px]"></i>
                        <?php echo e(__('Tentang Kami')); ?>

                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-text tracking-tight">
                        <?php echo e(__('Teknisi Lokal Merauke, Kerjanya Bisa Kamu Pantau')); ?>

                    </h2>
                    <p class="mt-4 text-brand-muted text-base leading-relaxed">
                        <?php echo e(__('RapidTech.mrq adalah tim kecil teknisi laptop yang berbasis di Jalur 2, Bambu Pemali, Merauke. Sudah :n laptop kami tangani, dari yang sekadar lambat sampai yang harus dibongkar total.', ['n' => $jumlahLaptop])); ?>

                    </p>
                    <p class="mt-3 text-brand-muted text-base leading-relaxed">
                        <?php echo e(__('Cara kerja kami sederhana: jelaskan masalahnya sebelum mengerjakan, sebutkan biayanya sebelum membongkar, dan kabari kamu lewat WhatsApp sampai laptop siap diambil.')); ?>

                    </p>

                    <?php
                        $values = [
                            ['icon' => 'fa-receipt', 'title' => 'Biaya disepakati di depan', 'desc' => 'Estimasi diberikan setelah diagnosa. Tidak ada pengerjaan sebelum kamu setuju.'],
                            ['icon' => 'fa-house-laptop', 'title' => 'Dikerjakan di tempat kami', 'desc' => 'Laptopmu tidak dioper ke pihak lain. Kamu boleh menunggu atau menitipkan.'],
                            ['icon' => 'fa-shield-halved', 'title' => 'Garansi 2 bulan', 'desc' => 'Kalau masalah muncul karena pengerjaan kami, kami perbaiki tanpa biaya.'],
                        ];
                    ?>
                    <div class="mt-8 flex flex-col gap-4">
                        <?php $__currentLoopData = $values; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-600/15 flex items-center
                                         justify-center shrink-0">
                                    <i class="fa-solid <?php echo e($v['icon']); ?> text-blue-400 text-base"></i>
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-brand-text"><?php echo e(__($v['title'])); ?></h3>
                                    <p class="text-xs text-brand-muted leading-relaxed mt-0.5"><?php echo e(__($v['desc'])); ?></p>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                
                
                <?php
                    $crew = [
                        ['name' => 'Naufal', 'peran' => '', 'foto' => null],
                        ['name' => 'Lutfi', 'peran' => '', 'foto' => null],
                        ['name' => 'Wawan', 'peran' => '', 'foto' => null],
                        ['name' => 'Erza', 'peran' => '', 'foto' => null],
                    ];
                ?>
                <div class="rounded-2xl border border-brand-border bg-brand-card p-6 sm:p-8">
                    <p class="text-xs font-mono font-semibold tracking-widest uppercase text-blue-400 mb-1">
                        <?php echo e(__('Orang di balik servisnya')); ?>

                    </p>
                    <p class="text-sm text-brand-muted mb-6">
                        <?php echo e(__('Kenalan dulu dengan tim yang akan menangani laptopmu.')); ?>

                    </p>
                    <div class="grid grid-cols-2 gap-4">
                        <?php $__currentLoopData = $crew; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex flex-col items-center text-center p-4 rounded-xl
                                        bg-brand-dark border border-brand-border">
                                <?php if($c['foto']): ?>
                                    <img src="<?php echo e($c['foto']); ?>" alt="<?php echo e(__('Foto')); ?> <?php echo e($c['name']); ?>" loading="lazy"
                                        class="w-16 h-16 rounded-full object-cover mb-3" />
                                <?php else: ?>
                                    <div class="w-16 h-16 rounded-full bg-blue-600/20 border border-blue-500/30
                                                flex items-center justify-center mb-3">
                                        <span class="text-xl font-extrabold font-mono text-blue-400">
                                            <?php echo e(strtoupper(substr($c['name'], 0, 1))); ?>

                                        </span>
                                    </div>
                                <?php endif; ?>
                                <p class="text-sm font-bold text-brand-text"><?php echo e($c['name']); ?></p>
                                <p class="text-[11px] text-brand-muted font-mono mt-0.5">
                                    <?php echo e($c['peran'] ? __($c['peran']) : __('Tim RapidTech')); ?>

                                </p>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

            </div>
        </div>
    </section>
    


    
    
    
    <section id="services" class="relative z-10 py-24 px-4 sm:px-6 lg:px-8">
        <div
            class="absolute inset-x-0 top-0 h-px bg-gradient-to-r
                 from-transparent via-blue-600/30 to-transparent">
        </div>

        <div class="max-w-7xl mx-auto">

            <div class="text-center mb-14">
                <span
                    class="inline-flex items-center gap-2 px-3 py-1.5 mb-4 rounded-full
                         border border-blue-600/30 bg-blue-600/10 text-blue-400
                         text-xs font-mono font-medium tracking-widest uppercase">
                    <i class="fa-solid fa-screwdriver-wrench text-[10px]"></i>
                    <?php echo e(__('Layanan & Harga')); ?>

                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-text tracking-tight">
                    <?php echo e(__('Pilih Layanan yang Kamu Butuhkan')); ?>

                </h2>
                <p class="mt-3 text-brand-muted text-base max-w-xl mx-auto">
                    <?php echo e(__('Harga transparan, tanpa biaya tersembunyi. Semua layanan bergaransi 2 bulan,')); ?>

                    <a href="#garansi" class="text-blue-400 hover:underline"><?php echo e(__('lihat ketentuannya')); ?></a>.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                
                <div
                    class="relative flex flex-col rounded-2xl border border-brand-border
                         bg-brand-card p-6 hover:border-blue-600/40
                         hover:-translate-y-1 transition-all duration-300 group">
                    <div
                        class="w-11 h-11 rounded-xl bg-blue-600/15 flex items-center
                             justify-center mb-5">
                        <i class="fa-solid fa-arrow-rotate-right text-blue-400 text-lg"></i>
                    </div>
                    <h3 class="text-base font-bold text-brand-text mb-1"><?php echo e(__('Install Ulang OS')); ?></h3>
                    <p class="text-xs text-brand-muted leading-relaxed mb-4 flex-1">
                        <?php echo e(__('Windows 10 / 11 bersih. Termasuk driver dasar, aktivasi trial, dan setup awal.')); ?>

                    </p>
                    <div class="mb-5">
                        <span class="text-xs text-brand-muted font-mono"><?php echo e(__('Mulai dari')); ?></span>
                        <p class="text-2xl font-extrabold font-mono text-brand-text mt-0.5">
                            Rp 100<span class="text-brand-blue">k</span>
                        </p>
                    </div>
                    <button type="button" onclick="openWaModal('Install Ulang OS')"
                        class="w-full flex items-center justify-center gap-2 py-2.5 px-4
                           rounded-xl border border-brand-border text-sm font-semibold
                           text-brand-text hover:border-blue-500 hover:text-blue-400
                           hover:bg-blue-600/10 transition-all duration-200 cursor-pointer">
                        <i class="fa-brands fa-whatsapp text-green-400 text-sm"></i>
                        <?php echo e(__('Pesan Sekarang')); ?>

                    </button>
                </div>

                
                <div
                    class="relative flex flex-col rounded-2xl border border-brand-border
                         bg-brand-card p-6 hover:border-blue-600/40
                         hover:-translate-y-1 transition-all duration-300 group">
                    <div
                        class="w-11 h-11 rounded-xl bg-blue-600/15 flex items-center
                             justify-center mb-5">
                        <i class="fa-brands fa-windows text-blue-400 text-lg"></i>
                    </div>
                    <h3 class="text-base font-bold text-brand-text mb-1"><?php echo e(__('Lisensi Windows 11 Pro')); ?></h3>
                    <p class="text-xs text-brand-muted leading-relaxed mb-4 flex-1">
                        <?php echo e(__('Aktivasi permanen Windows 11 Pro original. Tidak akan expired dan tetap aktif setelah reset.')); ?>

                    </p>
                    <div class="mb-5">
                        <span class="text-xs text-brand-muted font-mono"><?php echo e(__('Harga')); ?></span>
                        <p class="text-2xl font-extrabold font-mono text-brand-text mt-0.5">
                            Rp 150<span class="text-brand-blue">k</span>
                        </p>
                    </div>
                    <button type="button" onclick="openWaModal('Lisensi Windows 11 Pro')"
                        class="w-full flex items-center justify-center gap-2 py-2.5 px-4
                           rounded-xl border border-brand-border text-sm font-semibold
                           text-brand-text hover:border-blue-500 hover:text-blue-400
                           hover:bg-blue-600/10 transition-all duration-200 cursor-pointer">
                        <i class="fa-brands fa-whatsapp text-green-400 text-sm"></i>
                        <?php echo e(__('Pesan Sekarang')); ?>

                    </button>
                </div>

                
                <div
                    class="relative flex flex-col rounded-2xl border border-brand-border
                         bg-brand-card p-6 hover:border-blue-600/40
                         hover:-translate-y-1 transition-all duration-300 group">
                    <div
                        class="w-11 h-11 rounded-xl bg-blue-600/15 flex items-center
                             justify-center mb-5">
                        <i class="fa-solid fa-wind text-blue-400 text-lg"></i>
                    </div>
                    <h3 class="text-base font-bold text-brand-text mb-1"><?php echo e(__('Cleaning Internal')); ?></h3>
                    <p class="text-xs text-brand-muted leading-relaxed mb-4 flex-1">
                        <?php echo e(__('Bersihkan debu di kipas, heatsink, dan komponen internal agar sirkulasi udara optimal.')); ?>

                    </p>
                    <div class="mb-5">
                        <span class="text-xs text-brand-muted font-mono"><?php echo e(__('Harga')); ?></span>
                        <p class="text-2xl font-extrabold font-mono text-brand-text mt-0.5">
                            Rp 50<span class="text-brand-blue">k</span>
                        </p>
                    </div>
                    <button type="button" onclick="openWaModal('Cleaning Internal')"
                        class="w-full flex items-center justify-center gap-2 py-2.5 px-4
                           rounded-xl border border-brand-border text-sm font-semibold
                           text-brand-text hover:border-blue-500 hover:text-blue-400
                           hover:bg-blue-600/10 transition-all duration-200 cursor-pointer">
                        <i class="fa-brands fa-whatsapp text-green-400 text-sm"></i>
                        <?php echo e(__('Pesan Sekarang')); ?>

                    </button>
                </div>

                
                <div
                    class="best-deal-card relative flex flex-col rounded-2xl border-2 border-blue-500
                         bg-gradient-to-b from-blue-600/10 to-brand-card p-6
                         hover:-translate-y-1 transition-all duration-300
                         shadow-[0_0_28px_4px_rgba(59,130,246,0.15)]
                         hover:shadow-[0_0_40px_8px_rgba(59,130,246,0.28)]">
                    <div class="absolute -top-3.5 left-1/2 -translate-x-1/2">
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full
                                  bg-blue-500 text-white text-[11px] font-bold tracking-wide
                                  shadow-lg shadow-blue-500/40 uppercase">
                            <i class="fa-solid fa-star text-yellow-300 text-[9px]"></i>
                            Best Deal
                        </span>
                    </div>
                    <div
                        class="w-11 h-11 rounded-xl bg-blue-500/25 flex items-center
                             justify-center mb-5 mt-1">
                        <i class="fa-solid fa-fire-flame-curved text-blue-300 text-lg"></i>
                    </div>
                    <h3 class="text-base font-bold text-blue-200 mb-1"><?php echo e(__('Cleaning + Repasta')); ?></h3>
                    <p class="text-xs text-blue-300/70 leading-relaxed mb-4 flex-1">
                        <?php echo e(__('Cleaning menyeluruh ditambah penggantian thermal paste CPU/GPU untuk suhu optimal dan performa maksimal.')); ?>

                    </p>
                    <div class="mb-5">
                        <div class="flex items-center gap-2 mb-0.5">
                            <span class="text-xs text-blue-400/60 font-mono line-through">Rp 200k</span>
                            <span
                                class="text-[10px] px-1.5 py-0.5 rounded bg-green-500/20
                                      text-green-400 font-bold"><?php echo e(__('HEMAT')); ?> 25%</span>
                        </div>
                        <p class="text-2xl font-extrabold font-mono text-white mt-0.5">
                            Rp 150<span class="text-blue-300">k</span>
                        </p>
                    </div>
                    <button type="button" onclick="openWaModal('Cleaning + Repasta')"
                        class="w-full flex items-center justify-center gap-2 py-2.5 px-4
                           rounded-xl bg-blue-600 hover:bg-blue-500 text-white
                           text-sm font-bold transition-all duration-200
                           shadow-md shadow-blue-600/30 cursor-pointer">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <?php echo e(__('Pesan Sekarang')); ?>

                    </button>
                </div>

                
                <div
                    class="relative flex flex-col rounded-2xl border border-brand-border
                         bg-brand-card p-6 hover:border-blue-600/40
                         hover:-translate-y-1 transition-all duration-300 group">
                    <div
                        class="w-11 h-11 rounded-xl bg-blue-600/15 flex items-center
                             justify-center mb-5">
                        <i class="fa-solid fa-battery-quarter text-blue-400 text-lg"></i>
                    </div>
                    <h3 class="text-base font-bold text-brand-text mb-1"><?php echo e(__('Ganti Baterai')); ?></h3>
                    <p class="text-xs text-brand-muted leading-relaxed mb-4 flex-1">
                        <?php echo e(__('Baterai cepat habis, menggembung, atau tidak mau mengisi. Kami cek kondisinya dulu, lalu carikan baterai yang cocok untuk tipe laptopmu.')); ?>

                    </p>
                    <div class="mb-5">
                        <span class="text-xs text-brand-muted font-mono"><?php echo e(__('Harga')); ?></span>
                        <p class="text-2xl font-extrabold font-mono text-brand-text mt-0.5">
                            <?php echo e(__('Cek Unit')); ?>

                        </p>
                        <span class="text-[11px] text-green-400 font-mono"><?php echo e(__('Diagnosa gratis')); ?></span>
                    </div>
                    <button type="button" onclick="openWaModal('Ganti Baterai')"
                        class="w-full flex items-center justify-center gap-2 py-2.5 px-4
                           rounded-xl border border-brand-border text-sm font-semibold
                           text-brand-text hover:border-blue-500 hover:text-blue-400
                           hover:bg-blue-600/10 transition-all duration-200 cursor-pointer">
                        <i class="fa-brands fa-whatsapp text-green-400 text-sm"></i>
                        <?php echo e(__('Tanya Harga')); ?>

                    </button>
                </div>

                
                <div
                    class="relative flex flex-col rounded-2xl border border-brand-border
                         bg-brand-card p-6 hover:border-blue-600/40
                         hover:-translate-y-1 transition-all duration-300 group">
                    <div
                        class="w-11 h-11 rounded-xl bg-blue-600/15 flex items-center
                             justify-center mb-5">
                        <i class="fa-solid fa-display text-blue-400 text-lg"></i>
                    </div>
                    <h3 class="text-base font-bold text-brand-text mb-1"><?php echo e(__('Perbaikan Layar')); ?></h3>
                    <p class="text-xs text-brand-muted leading-relaxed mb-4 flex-1">
                        <?php echo e(__('Layar bergaris, berkedip, retak, atau tidak tampil. Kami pastikan dulu sumber masalahnya di panel, kabel, atau komponen lain sebelum memberi harga.')); ?>

                    </p>
                    <div class="mb-5">
                        <span class="text-xs text-brand-muted font-mono"><?php echo e(__('Harga')); ?></span>
                        <p class="text-2xl font-extrabold font-mono text-brand-text mt-0.5">
                            <?php echo e(__('Cek Unit')); ?>

                        </p>
                        <span class="text-[11px] text-green-400 font-mono"><?php echo e(__('Diagnosa gratis')); ?></span>
                    </div>
                    <button type="button" onclick="openWaModal('Perbaikan Layar')"
                        class="w-full flex items-center justify-center gap-2 py-2.5 px-4
                           rounded-xl border border-brand-border text-sm font-semibold
                           text-brand-text hover:border-blue-500 hover:text-blue-400
                           hover:bg-blue-600/10 transition-all duration-200 cursor-pointer">
                        <i class="fa-brands fa-whatsapp text-green-400 text-sm"></i>
                        <?php echo e(__('Tanya Harga')); ?>

                    </button>
                </div>

            </div>
        </div>
    </section>
    


    
    
    
    <section id="how" class="relative z-10 py-24 px-4 sm:px-6 lg:px-8 overflow-hidden">
        <div
            class="absolute inset-x-0 top-0 h-px bg-gradient-to-r
                 from-transparent via-blue-600/30 to-transparent">
        </div>
        <div
            class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r
                 from-transparent via-blue-600/30 to-transparent">
        </div>

        <div class="max-w-5xl mx-auto">

            <div class="text-center mb-16">
                <span
                    class="inline-flex items-center gap-2 px-3 py-1.5 mb-4 rounded-full
                         border border-blue-600/30 bg-blue-600/10 text-blue-400
                         text-xs font-mono font-medium tracking-widest uppercase">
                    <i class="fa-solid fa-list-check text-[10px]"></i>
                    <?php echo e(__('Cara Kerja')); ?>

                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-text tracking-tight">
                    <?php echo e(__('Servis Mudah, Tanpa Ribet')); ?>

                </h2>
                <p class="mt-3 text-brand-muted text-base max-w-lg mx-auto">
                    <?php echo e(__('Cukup 4 langkah dan laptopmu kembali prima — semua dikerjakan langsung di tempat kami.')); ?>

                </p>
            </div>

            <div class="relative">

                
                <div class="hidden lg:block absolute top-[52px] left-[12.5%] right-[12.5%] h-px z-0">
                    <div
                        class="w-full h-full bg-gradient-to-r
                             from-blue-600/20 via-blue-500/50 to-blue-600/20 relative">
                        <div class="absolute top-1/2 -translate-y-1/2 w-3 h-3 rounded-full
                                 bg-blue-400 shadow-[0_0_10px_3px_rgba(59,130,246,0.6)]"
                            style="animation: travelDot 4s ease-in-out infinite;"></div>
                    </div>
                </div>

                <?php
                    $steps = [
                        [
                            'num' => '01',
                            'icon' => 'fa-comments',
                            'title' => 'Konsultasi',
                            'desc' =>
                                'Ceritakan keluhan laptopmu via WhatsApp atau langsung datang ke tempat kami. Gratis, tanpa biaya diagnosa awal.',
                            'color' => 'from-blue-600/20 to-blue-600/5',
                            'ring' => 'ring-blue-500/40',
                        ],
                        [
                            'num' => '02',
                            'icon' => 'fa-magnifying-glass',
                            'title' => 'Diagnosa',
                            'desc' =>
                                'Teknisi kami memeriksa kondisi hardware & software secara menyeluruh, lalu memberikan estimasi biaya sebelum pengerjaan dimulai.',
                            'color' => 'from-blue-600/20 to-blue-600/5',
                            'ring' => 'ring-blue-500/40',
                        ],
                        [
                            'num' => '03',
                            'icon' => 'fa-screwdriver-wrench',
                            'title' => 'Pengerjaan',
                            'desc' =>
                                'Servis dikerjakan langsung oleh teknisi berpengalaman. Kamu bisa menunggu atau meninggalkan laptopmu — estimasi selesai dikirim via WA.',
                            'color' => 'from-blue-600/20 to-blue-600/5',
                            'ring' => 'ring-blue-500/40',
                        ],
                        [
                            'num' => '04',
                            'icon' => 'fa-circle-check',
                            'title' => 'Selesai & Garansi',
                            'desc' =>
                                'Laptop diserahkan kembali beserta laporan singkat hasil servis. Garansi 2 bulan berlaku: kalau masalah muncul karena pengerjaan kami, kami tanggung jawab.',
                            'color' => 'from-green-600/20 to-green-600/5',
                            'ring' => 'ring-green-500/40',
                        ],
                    ];
                ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-4 relative z-10">
                    <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex flex-col items-center text-center group">
                            <div class="relative mb-5">
                                <div
                                    class="w-[104px] h-[104px] rounded-full border border-brand-border
                                     flex items-center justify-center
                                     bg-gradient-to-b <?php echo e($step['color']); ?>

                                     ring-2 ring-transparent group-hover:<?php echo e($step['ring']); ?>

                                     transition-all duration-300
                                     group-hover:shadow-[0_0_20px_4px_rgba(59,130,246,0.2)]">
                                    <i
                                        class="fa-solid <?php echo e($step['icon']); ?> text-2xl
                                       <?php echo e($loop->last ? 'text-green-400' : 'text-blue-400'); ?>

                                       group-hover:scale-110 transition-transform duration-300"></i>
                                </div>
                                <span
                                    class="absolute -top-2 -right-2 w-7 h-7 rounded-full
                                      bg-brand-dark border border-brand-border
                                      flex items-center justify-center
                                      text-[11px] font-mono font-bold
                                      <?php echo e($loop->last ? 'text-green-400 border-green-500/30' : 'text-blue-400'); ?>">
                                    <?php echo e($step['num']); ?>

                                </span>
                            </div>

                            <?php if(!$loop->last): ?>
                                <div
                                    class="lg:hidden w-px h-8 bg-gradient-to-b
                                 from-blue-500/40 to-transparent mb-5">
                                </div>
                            <?php endif; ?>

                            <h3 class="text-base font-bold text-brand-text mb-2"><?php echo e(__($step['title'])); ?></h3>
                            <p class="text-xs text-brand-muted leading-relaxed max-w-[200px]">
                                <?php echo e(__($step['desc'])); ?>

                            </p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="mt-16 text-center">
                <p class="text-sm text-brand-muted mb-4">
                    <?php echo e(__('Siap mulai? Konsultasi pertama gratis — tidak ada kewajiban servis.')); ?>

                </p>
                <a href="https://wa.me/6282199547682?text=<?php echo e(rawurlencode(__('Halo RapidTech, saya mau konsultasi dulu'))); ?>"
                    target="_blank" rel="noopener noreferrer"
                    class="btn-primary inline-flex items-center gap-2
                       px-6 py-3 rounded-xl text-sm font-bold text-white">
                    <i class="fa-brands fa-whatsapp"></i>
                    <?php echo e(__('Mulai Konsultasi Gratis')); ?>

                </a>
            </div>

        </div>
    </section>
    


    
    
    
    
    <section id="garansi" class="relative z-10 py-24 px-4 sm:px-6 lg:px-8">
        <div
            class="absolute inset-x-0 top-0 h-px bg-gradient-to-r
                 from-transparent via-blue-600/30 to-transparent">
        </div>

        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-14">
                <span
                    class="inline-flex items-center gap-2 px-3 py-1.5 mb-4 rounded-full
                         border border-green-600/30 bg-green-600/10 text-green-400
                         text-xs font-mono font-medium tracking-widest uppercase">
                    <i class="fa-solid fa-shield-halved text-[10px]"></i>
                    <?php echo e(__('Garansi & Data')); ?>

                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-text tracking-tight">
                    <?php echo e(__('Garansi 2 Bulan untuk Pekerjaan Kami')); ?>

                </h2>
                <p class="mt-3 text-brand-muted text-base max-w-xl mx-auto">
                    <?php echo e(__('Kami menanggung apa yang kami kerjakan. Supaya adil untuk dua pihak, ini batasannya.')); ?>

                </p>
            </div>

            <?php
                $covered = [
                    'Masalah yang muncul akibat pengerjaan kami, misalnya laptop jadi sering bluescreen setelah servis.',
                    'Hasil servis yang tidak bertahan, misalnya suhu kembali panas tidak wajar setelah cleaning dan repasta.',
                    'Instalasi atau aktivasi yang kami lakukan bermasalah dalam masa garansi.',
                ];
                $notCovered = [
                    'Laptop jatuh, penyok, retak, atau terkena cairan setelah diambil.',
                    'Kerusakan baru pada bagian yang tidak kami kerjakan.',
                    'Masalah dari software atau virus yang terpasang setelah servis.',
                ];
                $dataPolicy = [
                    'Kami tidak membuka file pribadimu di luar keperluan servis.',
                    'Sebelum install ulang, kami tanyakan dulu data mana yang perlu diselamatkan.',
                    'Laptopmu tidak dipinjamkan atau dipakai untuk keperluan lain.',
                ];
            ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                
                <div class="flex flex-col rounded-2xl border border-brand-border bg-brand-card p-6">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 rounded-xl bg-green-600/15 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-circle-check text-green-400"></i>
                        </div>
                        <h3 class="text-base font-bold text-brand-text"><?php echo e(__('Ditanggung garansi')); ?></h3>
                    </div>
                    <ul class="flex flex-col gap-3">
                        <?php $__currentLoopData = $covered; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex items-start gap-2 text-xs text-brand-muted leading-relaxed">
                                <i class="fa-solid fa-check text-green-400 text-[10px] mt-1 shrink-0"></i>
                                <?php echo e(__($line)); ?>

                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <p class="mt-5 text-[11px] text-brand-muted font-mono leading-relaxed">
                        <?php echo e(__('Untuk suku cadang (baterai, layar), ketentuan garansinya kami sampaikan saat servis.')); ?>

                    </p>
                </div>

                
                <div class="flex flex-col rounded-2xl border border-brand-border bg-brand-card p-6">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 rounded-xl bg-orange-500/15 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-circle-xmark text-orange-400"></i>
                        </div>
                        <h3 class="text-base font-bold text-brand-text"><?php echo e(__('Tidak ditanggung')); ?></h3>
                    </div>
                    <ul class="flex flex-col gap-3">
                        <?php $__currentLoopData = $notCovered; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex items-start gap-2 text-xs text-brand-muted leading-relaxed">
                                <i class="fa-solid fa-xmark text-orange-400 text-[10px] mt-1 shrink-0"></i>
                                <?php echo e(__($line)); ?>

                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <div class="mt-5 p-3 rounded-xl bg-brand-dark border border-brand-border">
                        <p class="text-xs font-semibold text-brand-text mb-1"><?php echo e(__('Cara klaim')); ?></p>
                        <p class="text-[11px] text-brand-muted leading-relaxed">
                            <?php echo e(__('Chat kami di WhatsApp, ceritakan kendalanya, lalu bawa laptopnya. Kalau masuk garansi, kami perbaiki tanpa biaya.')); ?>

                        </p>
                    </div>
                </div>

                
                <div class="data-card flex flex-col rounded-2xl border border-blue-600/40 bg-gradient-to-b from-blue-600/10 to-brand-card p-6">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 rounded-xl bg-blue-600/20 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-lock text-blue-400"></i>
                        </div>
                        <h3 class="text-base font-bold text-brand-text"><?php echo e(__('Keamanan datamu')); ?></h3>
                    </div>
                    <ul class="flex flex-col gap-3">
                        <?php $__currentLoopData = $dataPolicy; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex items-start gap-2 text-xs text-brand-muted leading-relaxed">
                                <i class="fa-solid fa-check text-blue-400 text-[10px] mt-1 shrink-0"></i>
                                <?php echo e(__($line)); ?>

                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    


    
    
    
    <section id="gallery" class="relative z-10 py-24 px-4 sm:px-6 lg:px-8 overflow-hidden">
        <div
            class="absolute inset-x-0 top-0 h-px bg-gradient-to-r
                     from-transparent via-blue-600/30 to-transparent">
        </div>

        
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2
                     w-[600px] h-[400px] rounded-full
                     bg-radial-[circle] pointer-events-none"
            style="background: radial-gradient(circle, rgba(59,130,246,0.06) 0%, transparent 70%);"></div>

        <div class="max-w-6xl mx-auto">

            
            <div class="text-center mb-14">
                <span
                    class="inline-flex items-center gap-2 px-3 py-1.5 mb-4 rounded-full
                             border border-blue-600/30 bg-blue-600/10 text-blue-400
                             text-xs font-mono font-medium tracking-widest uppercase">
                    <i class="fa-solid fa-images text-[10px]"></i>
                    <?php echo e(__('Galeri Hasil Kerja')); ?>

                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-text tracking-tight">
                    <?php echo e(__('Bukti Nyata Servis Kami')); ?>

                </h2>
                <p class="mt-3 text-brand-muted text-base max-w-xl mx-auto">
                    <?php echo e(__('Setiap laptop yang masuk ditangani dengan serius — ini sebagian hasil kerja kami.')); ?>

                </p>
            </div>

            <?php
                $gallery = [
                    [
                        'img' => '/images/gallery/1.jpeg',
                        'tag' => 'Cleaning Internal',
                        'tag_color' => 'blue',
                        'caption' =>
                            'Pembongkaran total laptop gaming — debu 2 tahun dibersihkan dari heatsink & kipas.',
                        'detail' => 'Suhu turun 18°C setelah proses cleaning',
                        'icon' => 'fa-wind',
                    ],
                    [
                        'img' => '/images/gallery/2.jpeg',
                        'tag' => 'Repasta CPU',
                        'tag_color' => 'orange',
                        'caption' =>
                            'Penggantian thermal paste CPU & GPU — laptop kembali dingin dan performa optimal.',
                        'detail' => 'Thermal paste premium grade diganti baru',
                        'icon' => 'fa-fire-flame-curved',
                    ],
                    [
                        'img' => '/images/gallery/3edit.jpeg',
                        'tag' => 'Install Ulang OS',
                        'tag_color' => 'green',
                        'caption' =>
                            'Windows 11 Pro terinstal bersih dengan lisensi digital permanen. Laptop siap pakai.',
                        'detail' => 'Aktivasi Windows berhasil & permanen',
                        'icon' => 'fa-circle-check',
                    ],
                    [
                        'img' => '/images/gallery/4.jpeg',
                        'tag' => 'Selesai & Siap',
                        'tag_color' => 'blue',
                        'caption' =>
                            'Laptop dikembalikan dalam kondisi prima — bersih, terawat, dan siap digunakan kembali.',
                        'detail' => 'Garansi 2 bulan setelah servis',
                        'icon' => 'fa-laptop',
                    ],
                ];

                $tagColors = [
                    'blue' => [
                        'border' => 'rgba(59,130,246,0.4)',
                        'bg' => 'rgba(59,130,246,0.15)',
                        'text' => '#93C5FD',
                    ],
                    'orange' => [
                        'border' => 'rgba(251,146,60,0.4)',
                        'bg' => 'rgba(251,146,60,0.15)',
                        'text' => '#FDC293',
                    ],
                    'green' => [
                        'border' => 'rgba(74,222,128,0.4)',
                        'bg' => 'rgba(74,222,128,0.15)',
                        'text' => '#86EFAC',
                    ],
                    'purple' => [
                        'border' => 'rgba(167,139,250,0.4)',
                        'bg' => 'rgba(167,139,250,0.15)',
                        'text' => '#C4B5FD',
                    ],
                ];
            ?>

            
            <?php
                try {
                    $dbPosts = \App\Models\Post::tampil()->latest()->take(6)->get();
                } catch (\Throwable $e) {
                    $dbPosts = collect();
                }
            ?>

            <?php if($dbPosts->isNotEmpty()): ?>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2 sm:gap-4">
                    <?php $__currentLoopData = $dbPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('partials.post-card', ['post' => $post], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 gallery-grid">

                <?php $__currentLoopData = $gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $color = $tagColors[$item['tag_color']];
                        $isWide = $i === 0 || $i === 4; // first and last span 2 cols on lg
                    ?>

                    <div class="gallery-card group relative flex flex-col rounded-2xl overflow-hidden
                             border border-brand-border bg-brand-card
                             hover:border-blue-600/40 hover:-translate-y-1
                             transition-all duration-400
                             <?php echo e($isWide ? 'lg:col-span-2' : ''); ?>"
                        style="transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;">

                        
                        <div class="relative overflow-hidden <?php echo e($isWide ? 'h-64' : 'h-52'); ?>">
                            <img src="<?php echo e($item['img']); ?>" alt="<?php echo e(__($item['caption'])); ?>"
                                class="w-full h-full object-cover
                                    group-hover:scale-105 transition-transform duration-500 ease-out"
                                loading="lazy" />

                            
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-brand-dark/80 via-transparent to-transparent
                                     opacity-60 group-hover:opacity-80 transition-opacity duration-300">
                            </div>

                            
                            <div class="absolute top-3 left-3">
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold"
                                    style="border: 1px solid <?php echo e($color['border']); ?>;
                                         background: <?php echo e($color['bg']); ?>;
                                         color: <?php echo e($color['text']); ?>;
                                         backdrop-filter: blur(8px);">
                                    <i class="fa-solid <?php echo e($item['icon']); ?> text-[9px]"></i>
                                    <?php echo e(__($item['tag'])); ?>

                                </span>
                            </div>

                            
                            <div
                                class="absolute top-3 right-3 w-8 h-8 rounded-lg
                                     bg-black/40 backdrop-blur-sm border border-white/10
                                     flex items-center justify-center
                                     opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <i class="fa-solid fa-magnifying-glass-plus text-white text-xs"></i>
                            </div>
                        </div>

                        
                        <div class="p-5 flex flex-col gap-3 flex-1">
                            <p class="text-sm text-brand-text leading-relaxed font-medium">
                                <?php echo e(__($item['caption'])); ?>

                            </p>
                            <div
                                class="flex items-center gap-2 mt-auto pt-2
                                     border-t border-brand-border/60">
                                <div class="w-1.5 h-1.5 rounded-full flex-shrink-0"
                                    style="background: <?php echo e($color['text']); ?>;
                                        box-shadow: 0 0 6px 2px <?php echo e($color['bg']); ?>;">
                                </div>
                                <p class="text-xs text-brand-muted font-mono"><?php echo e(__($item['detail'])); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>
            <?php endif; ?>

            
            <div class="mt-12 text-center">
                <?php if($dbPosts->isNotEmpty()): ?>
                    <a href="<?php echo e(\App\Support\Bahasa::route('galeri.index')); ?>"
                        class="inline-flex items-center gap-2 px-6 py-3 mb-6 rounded-xl bg-blue-600 hover:bg-blue-500
                               text-white text-sm font-bold transition-all duration-200 shadow-md shadow-blue-600/30">
                        <i class="fa-solid fa-images"></i>
                        <?php echo e(__('Lihat semua postingan')); ?>

                    </a>
                <?php endif; ?>
                <p class="text-sm text-brand-muted mb-4">
                    <?php echo e(__('Mau lihat proses servis lebih lengkap? Follow Instagram kami.')); ?>

                </p>
                <a href="https://www.instagram.com/rapidtech_mrq" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-xl
                           border border-brand-border text-sm font-semibold text-brand-muted
                           hover:border-pink-500/40 hover:text-pink-400 hover:bg-pink-500/10
                           transition-all duration-200">
                    <i class="fa-brands fa-instagram text-pink-400"></i>
                    @rapidtech_mrq
                </a>
            </div>

        </div>
    </section>
    


    
    
    
    <section id="video" class="video-desktop-only relative z-10 py-24 px-4 sm:px-6 lg:px-8">
        <div
            class="absolute inset-x-0 top-0 h-px bg-gradient-to-r
                 from-transparent via-blue-600/30 to-transparent">
        </div>

        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <span
                    class="inline-flex items-center gap-2 px-3 py-1.5 mb-4 rounded-full
                         border border-blue-600/30 bg-blue-600/10 text-blue-400
                         text-xs font-mono font-medium tracking-widest uppercase">
                    <i class="fa-solid fa-play text-[10px]"></i>
                    <?php echo e(__('Dokumentasi Video')); ?>

                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-text tracking-tight">
                    <?php echo e(__('Sorotan RapidTech.mrq')); ?>

                </h2>
                <p class="mt-3 text-brand-muted text-base max-w-xl mx-auto">
                    <?php echo e(__('Tonton langsung cuplikan video dari RapidTech.mrq di sini tanpa perlu membuka aplikasi lain.')); ?>

                </p>
            </div>

            <?php if($videos !== []): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
                    <?php $__currentLoopData = $videos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="w-full max-w-[380px] mx-auto rounded-2xl border border-brand-border bg-brand-card overflow-hidden flex flex-col">
                            <?php if($v['tipe'] === 'file'): ?>
                                <div class="relative w-full aspect-[9/16] bg-black">
                                    <video src="<?php echo e($v['src']); ?>" controls playsinline preload="metadata"
                                        style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block;"></video>
                                </div>
                            <?php else: ?>
                                <div class="relative w-full h-[560px] sm:h-[620px] bg-white overflow-hidden">
                                    <iframe src="<?php echo e($v['src']); ?>" title="<?php echo e($v['judul'] ? __($v['judul']) : __('Sorotan RapidTech.mrq').' #'.($i + 1)); ?>" loading="lazy"
                                        width="100%" height="100%" scrolling="no" allowtransparency="true" frameborder="0"
                                        style="position:absolute;inset:0;width:100%;height:100%;min-width:0;max-width:100%;border:0;display:block;"
                                        allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share" allowfullscreen></iframe>
                                </div>
                            <?php endif; ?>
                            <?php if($v['judul'] || $v['kategori']): ?>
                                <div class="p-4">
                                    <?php if($v['kategori']): ?>
                                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-blue-600/15 text-blue-400 text-[11px] font-semibold mb-2">
                                            <?php echo e(__($v['kategori'])); ?>

                                        </span>
                                    <?php endif; ?>
                                    <?php if($v['judul']): ?>
                                        <h3 class="text-sm font-bold text-brand-text leading-snug"><?php echo e(__($v['judul'])); ?></h3>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="mt-8 text-center">
                    <a href="https://www.instagram.com/rapidtech_mrq" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-brand-border text-sm font-semibold text-brand-muted hover:border-pink-500/40 hover:text-pink-400 hover:bg-pink-500/10 transition">
                        <i class="fa-brands fa-instagram text-pink-400"></i>
                        <?php echo e(__('Lihat konten lainnya di @rapidtech_mrq')); ?>

                    </a>
                </div>
            <?php else: ?>
                <div class="rounded-2xl border border-dashed border-brand-border bg-brand-card p-8 text-center">
                    <i class="fa-solid fa-film text-brand-blue text-2xl mb-3"></i>
                    <h3 class="text-base font-bold text-brand-text"><?php echo e(__('Sorotan video RapidTech.mrq')); ?></h3>
                    <p class="text-sm text-brand-muted mt-1 max-w-md mx-auto">
                        <?php echo e(__('Video dari @rapidtech_mrq akan tampil di sini dan bisa diputar langsung tanpa keluar dari website.')); ?>

                    </p>
                </div>
            <?php endif; ?>
        </div>
    </section>
    


    
    
    
    <section id="guide" class="relative z-10 py-24 px-4 sm:px-6 lg:px-8">
        <div
            class="absolute inset-x-0 top-0 h-px bg-gradient-to-r
                 from-transparent via-blue-600/30 to-transparent">
        </div>

        <div class="max-w-5xl mx-auto">

            <div class="text-center mb-14">
                <span
                    class="inline-flex items-center gap-2 px-3 py-1.5 mb-4 rounded-full
                         border border-blue-600/30 bg-blue-600/10 text-blue-400
                         text-xs font-mono font-medium tracking-widest uppercase">
                    <i class="fa-solid fa-globe text-[10px]"></i>
                    <?php echo e(__('Panduan Website')); ?>

                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-text tracking-tight">
                    <?php echo e(__('Pesan Layanan Lewat Website')); ?>

                </h2>
                <p class="mt-3 text-brand-muted text-base max-w-lg mx-auto">
                    <?php echo e(__('Cukup 3 langkah sederhana — dari pilih layanan sampai jadwal servis dikonfirmasi.')); ?>

                </p>
            </div>

            <?php
                $guide = [
                    [
                        'num' => '1',
                        'icon' => 'fa-solid fa-hand-pointer',
                        'title' => 'Pilih Layanan',
                        'desc' =>
                            'Telusuri daftar layanan di bagian Layanan & Harga. Pilih yang sesuai kebutuhan laptopmu: Install Ulang, Lisensi, Cleaning, paket Best Deal, ganti baterai, atau perbaikan layar.',
                        'detail' =>
                            'Tidak yakin butuh apa? Scroll ke atas dan baca deskripsi tiap layanan, atau langsung konsultasi dulu.',
                    ],
                    [
                        'num' => '2',
                        'icon' => 'fa-brands fa-whatsapp',
                        'title' => 'Klik Pesan & WA Otomatis',
                        'desc' =>
                            'Tekan tombol "Pesan Sekarang" di kartu layanan pilihanmu. Kamu akan diarahkan ke WhatsApp dengan pesan terisi otomatis — tinggal kirim.',
                        'detail' => 'Pastikan WhatsApp sudah terinstal di HP-mu agar proses redirect berjalan lancar.',
                    ],
                    [
                        'num' => '3',
                        'icon' => 'fa-solid fa-calendar-check',
                        'title' => 'Konfirmasi Jadwal',
                        'desc' =>
                            'Tim kami akan membalas dan mengonfirmasi jadwal servis. Tersedia opsi antar-jemput laptop untuk wilayah Merauke (syarat & ketentuan berlaku).',
                        'detail' => 'Jam operasional: Senin–Minggu, 09.00–22.00 WIT.',
                    ],
                ];
            ?>

            <div class="relative flex flex-col lg:flex-row gap-6 lg:gap-0 items-stretch">
                <?php $__currentLoopData = $guide; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="relative flex-1 flex flex-col group">

                        
                        <?php if(!$loop->last): ?>
                            <div
                                class="hidden lg:flex absolute top-10 right-0 translate-x-1/2 z-20
                             items-center justify-center w-8">
                                <div class="w-full h-px bg-gradient-to-r from-blue-500/40 to-blue-500/40"></div>
                                <i class="fa-solid fa-chevron-right absolute text-blue-500/50 text-xs"></i>
                            </div>
                        <?php endif; ?>

                        <div
                            class="flex flex-col h-full rounded-2xl border border-brand-border
                             bg-brand-card p-6 lg:mx-3
                             hover:border-blue-600/40 hover:-translate-y-1
                             transition-all duration-300">
                            <div class="flex items-center gap-3 mb-5">
                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-600/15 flex items-center
                                     justify-center shrink-0
                                     group-hover:bg-blue-600/25 transition-colors duration-300">
                                    <i class="<?php echo e($g['icon']); ?> text-blue-400 text-base"></i>
                                </div>
                                <span
                                    class="font-mono text-4xl font-extrabold text-blue-600/20
                                      group-hover:text-blue-600/35 transition-colors duration-300
                                      leading-none select-none">
                                    0<?php echo e($g['num']); ?>

                                </span>
                            </div>
                            <h3 class="text-base font-bold text-brand-text mb-2"><?php echo e(__($g['title'])); ?></h3>
                            <p class="text-xs text-brand-muted leading-relaxed flex-1"><?php echo e(__($g['desc'])); ?></p>
                            <div
                                class="mt-5 flex items-start gap-2 p-3 rounded-xl
                                 bg-brand-dark border border-brand-border">
                                <i class="fa-solid fa-circle-info text-blue-400/70 text-xs mt-0.5 shrink-0"></i>
                                <p class="text-[11px] text-brand-muted leading-relaxed"><?php echo e(__($g['detail'])); ?></p>
                            </div>
                        </div>

                        
                        <?php if(!$loop->last): ?>
                            <div class="lg:hidden flex flex-col items-center py-2">
                                <div class="w-px h-6 bg-gradient-to-b from-blue-500/40 to-transparent"></div>
                                <i class="fa-solid fa-chevron-down text-blue-500/40 text-xs"></i>
                            </div>
                        <?php endif; ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

        </div>
    </section>
    


    
    
    
    <section id="faq" class="relative z-10 py-24 px-4 sm:px-6 lg:px-8">
        <div
            class="absolute inset-x-0 top-0 h-px bg-gradient-to-r
                 from-transparent via-blue-600/30 to-transparent">
        </div>

        <div class="max-w-2xl mx-auto">

            <div class="text-center mb-12">
                <span
                    class="inline-flex items-center gap-2 px-3 py-1.5 mb-4 rounded-full
                         border border-blue-600/30 bg-blue-600/10 text-blue-400
                         text-xs font-mono font-medium tracking-widest uppercase">
                    <i class="fa-solid fa-circle-question text-[10px]"></i>
                    FAQ
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-text tracking-tight">
                    <?php echo e(__('Pertanyaan yang Sering Ditanya')); ?>

                </h2>
                <p class="mt-3 text-brand-muted text-base">
                    <?php echo e(__('Belum ketemu jawaban? Langsung tanya via WhatsApp.')); ?>

                </p>
            </div>

            <?php
                $faqs = [
                    [
                        'id' => 'faq-1',
                        'icon' => 'fa-clock',
                        'q' => 'Berapa lama pengerjaan servis?',
                        'a' =>
                            'Kebanyakan servis selesai dalam 1 sampai 5 jam. Masalah yang lebih berat bisa sampai 10 jam, tergantung jenis kerusakan dan antrean. Kamu akan dapat kabar via WhatsApp saat laptop sudah siap diambil.',
                    ],
                    [
                        'id' => 'faq-2',
                        'icon' => 'fa-shield-halved',
                        'q' => 'Apakah lisensi Windows yang dijual original?',
                        'a' =>
                            'Ya, lisensi yang kami pasang original. Lisensi berlaku permanen untuk laptopmu dan tidak hilang saat laptop di-reset. Kalau suatu saat perlu install ulang total, kode lisensinya sudah kami catat sehingga bisa dipasang lagi.',
                    ],
                    [
                        'id' => 'faq-3',
                        'icon' => 'fa-location-dot',
                        'q' => 'Di mana lokasi layanan RapidTech.mrq?',
                        'a' =>
                            'Kami melayani wilayah Merauke dan sekitarnya dengan konsep rumahan (by home), bukan ruko. Ada dua titik rumah teknisi (Jalur 2 Bambu Pemali & Gg. Mandala 3 Spadem) agar kamu bisa pilih yang paling dekat, atau pakai layanan jemput / kurir.',
                    ],
                    [
                        'id' => 'faq-4',
                        'icon' => 'fa-battery-half',
                        'q' => 'Apakah bisa ganti baterai atau perbaiki layar?',
                        'a' =>
                            'Bisa. Harganya tergantung tipe laptop dan suku cadang yang cocok, jadi kami cek unitmu dulu (gratis) lalu kirim estimasi biaya. Pengerjaan baru dimulai setelah kamu setuju.',
                    ],
                    [
                        'id' => 'faq-5',
                        'icon' => 'fa-shield-halved',
                        'q' => 'Garansinya berlaku untuk apa saja?',
                        'a' =>
                            'Garansi 2 bulan berlaku untuk masalah yang muncul akibat pengerjaan kami, misalnya laptop jadi sering bluescreen setelah servis. Kerusakan karena jatuh, penyok, atau terkena cairan tidak termasuk. Rinciannya ada di bagian Garansi & Data.',
                    ],
                ];
            ?>

            <div class="flex flex-col gap-3" id="faq-list">
                <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="faq-item rounded-2xl border border-brand-border bg-brand-card
                         overflow-hidden transition-all duration-300 hover:border-blue-600/30"
                        id="<?php echo e($faq['id']); ?>">

                        <button
                            class="faq-trigger w-full flex items-center justify-between
                                gap-4 px-5 py-4 text-left group"
                            aria-expanded="false" aria-controls="<?php echo e($faq['id']); ?>-body">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-lg bg-blue-600/15 flex items-center
                                     justify-center shrink-0">
                                    <i class="fa-solid <?php echo e($faq['icon']); ?> text-blue-400 text-xs"></i>
                                </div>
                                <span
                                    class="text-sm font-semibold text-brand-text
                                      group-hover:text-blue-300 transition-colors duration-200">
                                    <?php echo e(__($faq['q'])); ?>

                                </span>
                            </div>
                            <div
                                class="faq-chevron shrink-0 w-7 h-7 rounded-lg border border-brand-border
                                 flex items-center justify-center
                                 transition-all duration-300 group-hover:border-blue-600/40">
                                <i
                                    class="fa-solid fa-chevron-down text-brand-muted text-xs
                                   transition-transform duration-300"></i>
                            </div>
                        </button>

                        <div class="faq-body overflow-hidden max-h-0 transition-all duration-300 ease-in-out"
                            id="<?php echo e($faq['id']); ?>-body">
                            <div class="px-5 pb-5 pt-1">
                                <div class="flex gap-3">
                                    <div
                                        class="w-px bg-gradient-to-b from-blue-500/50
                                         to-transparent shrink-0 ml-4 rounded-full">
                                    </div>
                                    <p class="text-sm text-brand-muted leading-relaxed pl-2">
                                        <?php echo e(__($faq['a'])); ?>

                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div
                class="mt-10 flex flex-col sm:flex-row items-center justify-between
                     gap-4 p-5 rounded-2xl border border-brand-border bg-brand-card">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-green-500/15 flex items-center
                             justify-center shrink-0">
                        <i class="fa-brands fa-whatsapp text-green-400 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-brand-text"><?php echo e(__('Masih ada pertanyaan?')); ?></p>
                        <p class="text-xs text-brand-muted"><?php echo e(__('Kami siap membantu via WhatsApp.')); ?></p>
                    </div>
                </div>
                <a href="https://wa.me/6282199547682?text=<?php echo e(rawurlencode(__('Halo RapidTech, saya punya pertanyaan'))); ?>"
                    target="_blank" rel="noopener noreferrer"
                    class="shrink-0 btn-primary inline-flex items-center gap-2
                       px-5 py-2.5 rounded-xl text-sm font-bold text-white">
                    <i class="fa-brands fa-whatsapp"></i>
                    <?php echo e(__('Tanya Sekarang')); ?>

                </a>
            </div>

        </div>
    </section>
    


    
    
    
    <section id="location" class="relative z-10 py-24 px-4 sm:px-6 lg:px-8">
        <div
            class="absolute inset-x-0 top-0 h-px bg-gradient-to-r
                     from-transparent via-blue-600/30 to-transparent">
        </div>

        <div class="max-w-6xl mx-auto">

            
            <div class="text-center mb-14">
                <span
                    class="inline-flex items-center gap-2 px-3 py-1.5 mb-4 rounded-full
                             border border-blue-600/30 bg-blue-600/10 text-blue-400
                             text-xs font-mono font-medium tracking-widest uppercase">
                    <i class="fa-solid fa-location-dot text-[10px]"></i>
                    <?php echo e(__('Lokasi Kami')); ?>

                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-text tracking-tight">
                    <?php echo e(__('Kunjungi Tempat Servis Kami')); ?>

                </h2>
                <p class="mt-3 text-brand-muted text-base max-w-xl mx-auto">
                    <?php echo e(__('Saat ini layanan kami masih berbasis rumahan (bukan ruko). Dua titik di peta adalah rumah teknisi kami — bukan cabang toko — supaya kamu bisa titip laptop di lokasi yang paling dekat.')); ?>

                </p>
            </div>

            <div class="mb-6 rounded-2xl border border-brand-border bg-brand-card p-4 sm:p-5 flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-600/15 flex items-center justify-center shrink-0 mt-0.5">
                    <i class="fa-solid fa-house-laptop text-blue-400 text-sm"></i>
                </div>
                <p class="text-xs sm:text-sm text-brand-muted leading-relaxed">
                    <strong class="text-brand-text"><?php echo e(__('Usaha rumahan, bukan ruko / cabang:')); ?></strong>
                    <?php echo e(__('Untuk menjaga biaya servis tetap terjangkau, pengerjaan masih dilakukan dari rumah masing-masing teknisi. Foto rumah tempat penitipan tersedia di setiap titik lokasi agar kamu yakin datang ke alamat yang tepat.')); ?>

                </p>
            </div>

            
            <?php
                $lokasi = \App\Support\Usaha::lokasi();
                $pesanWa = rawurlencode(__('Halo RapidTech, saya mau konsultasi mengenai laptop saya'));
            ?>

            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">

                
                <div class="lg:col-span-2 relative h-[380px] lg:h-auto lg:min-h-[460px] rounded-2xl overflow-hidden border border-brand-border
                             shadow-[0_0_30px_4px_rgba(59,130,246,0.08)]">
                    <div id="rapidtech-map" class="absolute inset-0" style="z-index:1;"></div>

                    <div class="map-fade absolute top-0 inset-x-0 h-8 pointer-events-none
                                 bg-gradient-to-b from-brand-dark/30 to-transparent z-10">
                    </div>

                    <div class="absolute top-3 right-3 z-20 pointer-events-none">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full
                                      bg-brand-dark/80 backdrop-blur-sm
                                      border border-green-500/30 text-green-400
                                      text-[11px] font-mono font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span>
                            <?php echo e(count($lokasi)); ?> <?php echo e(__('Rumah Teknisi')); ?>

                        </span>
                    </div>
                </div>

                
                <div class="flex flex-col gap-4">
                    <?php $__currentLoopData = $lokasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="lokasi-card group rounded-2xl border border-brand-border bg-brand-card p-5 cursor-pointer
                                    transition-all duration-200 hover:border-blue-500/50"
                            data-lokasi="<?php echo e($i); ?>" role="button" tabindex="0"
                            aria-label="<?php echo e(__('Tampilkan :nama di peta', ['nama' => $l['nama']])); ?>">
                            <div class="flex items-start gap-3">
                                <span class="lokasi-num w-9 h-9 shrink-0 rounded-xl bg-blue-600/15 text-blue-400 font-mono font-extrabold
                                             flex items-center justify-center text-sm transition-colors"><?php echo e($i + 1); ?></span>
                                <div class="min-w-0 flex-1">
                                    <span class="inline-block px-2 py-0.5 rounded-full bg-blue-600/15 text-blue-400 text-[10px] font-semibold mb-1">
                                        <?php echo e(__('Rumah Teknisi')); ?> · <?php echo e($l['kontak']); ?>

                                    </span>
                                    <p class="text-sm font-semibold text-brand-text leading-snug"><?php echo e($l['nama']); ?></p>
                                    <p class="text-xs text-brand-muted leading-relaxed mt-0.5"><?php echo e($l['alamat']); ?></p>
                                    <?php if($l['patokan'] !== ''): ?>
                                        <p class="text-[11px] text-brand-muted mt-1"><?php echo e(__('Patokan:')); ?> <?php echo e($l['patokan']); ?></p>
                                    <?php endif; ?>
                                </div>
                                <i class="fa-solid fa-location-crosshairs text-brand-muted text-xs mt-1 group-hover:text-blue-400 transition-colors"
                                    title="<?php echo e(__('Lihat di peta')); ?>"></i>
                            </div>

                            <div class="mt-4 flex items-center gap-2">
                                <a href="https://wa.me/<?php echo e($l['wa']); ?>?text=<?php echo e($pesanWa); ?>" target="_blank" rel="noopener noreferrer"
                                    class="flex-1 min-w-0 flex items-center gap-2.5 px-3 py-2 rounded-xl border border-green-500/30 bg-green-500/10
                                           hover:bg-green-500/20 hover:border-green-500/50 transition">
                                    <i class="fa-brands fa-whatsapp text-green-400 text-lg"></i>
                                    <span class="min-w-0 leading-tight">
                                        <span class="block text-xs font-bold text-brand-text"><?php echo e($l['kontak']); ?></span>
                                        <span class="block text-[11px] font-mono text-brand-muted"><?php echo e($l['wa_tampil']); ?></span>
                                    </span>
                                </a>
                                <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo e($l['lat']); ?>,<?php echo e($l['lng']); ?>"
                                    target="_blank" rel="noopener noreferrer" title="<?php echo e(__('Rute Google Maps ke :nama', ['nama' => $l['nama']])); ?>"
                                    class="shrink-0 flex flex-col items-center justify-center w-16 py-2 rounded-xl
                                           bg-gradient-to-r from-blue-600 to-blue-500 text-white
                                           hover:shadow-lg hover:shadow-blue-600/30 transition">
                                    <i class="fa-solid fa-diamond-turn-right text-base"></i>
                                    <span class="text-[10px] font-semibold mt-0.5"><?php echo e(__('Rute')); ?></span>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    
                    <div class="rounded-2xl border border-brand-border bg-brand-card p-5 flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-600/15 flex items-center justify-center shrink-0">
                            <i class="fa-regular fa-clock text-blue-400"></i>
                        </div>
                        <div>
                            <p class="text-xs text-brand-muted font-mono uppercase tracking-wide"><?php echo e(__('Jam Operasional')); ?></p>
                            <p class="text-sm font-semibold text-brand-text mt-0.5"><?php echo e(__('Senin – Minggu')); ?></p>
                            <p class="text-xs text-brand-muted"><?php echo e(__('09.00 – 22.00 WIT')); ?></p>
                            <div class="flex items-center gap-1.5 mt-1.5" id="status-badge-location">
                                <span id="status-dot-location"
                                    class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span>
                                <span id="status-text-location" class="text-xs text-green-400 font-medium"><?php echo e(__('Buka Sekarang')); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    

    
    <div id="foto-lokasi-modal" role="dialog" aria-modal="true" aria-labelledby="foto-lokasi-judul"
        class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/80 backdrop-blur-sm p-4">
        <div class="relative max-w-4xl w-full flex flex-col items-center gap-3">
            <button type="button" id="foto-lokasi-tutup" aria-label="<?php echo e(__('Tutup pop-up')); ?>"
                class="self-end w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
            <img id="foto-lokasi-img" src="" alt=""
                class="max-w-full max-h-[78vh] w-auto h-auto object-contain rounded-2xl shadow-2xl bg-black/40" />
            <div class="text-center text-white">
                <p id="foto-lokasi-judul" class="text-sm font-bold"></p>
                <p id="foto-lokasi-alamat" class="text-xs text-gray-300 mt-0.5"></p>
            </div>
        </div>
    </div>

    <script>
        // ── Leaflet Map: titik layanan RapidTech.mrq ─────────────────────────
        (function() {
            var lokasi = <?php echo json_encode($lokasi, 15, 512) ?>;
            var pesanWa = <?php echo json_encode($pesanWa, 15, 512) ?>;
            var fotoModal = document.getElementById('foto-lokasi-modal');
            var fotoImg = document.getElementById('foto-lokasi-img');
            var fotoJudul = document.getElementById('foto-lokasi-judul');
            var fotoAlamat = document.getElementById('foto-lokasi-alamat');
            var fotoTutup = document.getElementById('foto-lokasi-tutup');

            function bukaFotoLokasi(src, judul, alamat) {
                if (!fotoModal || !fotoImg) return;
                fotoImg.src = src;
                fotoImg.alt = judul || '';
                if (fotoJudul) fotoJudul.textContent = judul || '';
                if (fotoAlamat) fotoAlamat.textContent = alamat || '';
                fotoModal.classList.remove('hidden');
                fotoModal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
            function tutupFotoLokasi() {
                if (!fotoModal) return;
                fotoModal.classList.add('hidden');
                fotoModal.classList.remove('flex');
                document.body.style.overflow = '';
            }
            if (fotoTutup) fotoTutup.addEventListener('click', tutupFotoLokasi);
            if (fotoModal) {
                fotoModal.addEventListener('click', function(e) {
                    if (e.target === fotoModal || e.target.parentElement === fotoModal) tutupFotoLokasi();
                });
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && !fotoModal.classList.contains('hidden')) tutupFotoLokasi();
                });
            }

            if (typeof L === 'undefined') return;

            var map = L.map('rapidtech-map', {
                zoomControl: true,
                scrollWheelZoom: false,
            });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                maxZoom: 19,
            }).addTo(map);

            function ikon(nomor, aktif) {
                var warna = aktif ? 'linear-gradient(135deg,#3B82F6,#1D4ED8)' : 'linear-gradient(135deg,#60A5FA,#3B82F6)';
                return L.divIcon({
                    className: '',
                    html: '<div style="position:relative;width:40px;height:40px;">' +
                        '<div style="width:40px;height:40px;background:' + warna + ';border-radius:50% 50% 50% 0;' +
                        'transform:rotate(-45deg);border:3px solid white;box-shadow:0 4px 16px rgba(59,130,246,' + (aktif ? '.7' : '.4') + ');"></div>' +
                        '<div style="position:absolute;top:8px;left:8px;width:24px;height:24px;display:flex;align-items:center;justify-content:center;' +
                        'font:800 12px JetBrains Mono,monospace;color:#1D4ED8;background:white;border-radius:50%;">' + nomor + '</div></div>',
                    iconSize: [40, 40],
                    iconAnchor: [20, 40],
                    popupAnchor: [0, -44],
                });
            }

            function esc(t) {
                return String(t).replace(/[&<>"]/g, function(c) {
                    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c];
                });
            }

            function popup(l, i) {
                var rute = 'https://www.google.com/maps/dir/?api=1&destination=' + l.lat + ',' + l.lng;
                var wa = 'https://wa.me/' + l.wa + '?text=' + pesanWa;
                var foto = l.foto
                    ? '<button type="button" data-zoom-lokasi="' + i + '" style="position:relative;display:block;width:100%;padding:0;margin:0 0 8px;border:0;border-radius:8px;overflow:hidden;background:#0f172a;cursor:zoom-in;">' +
                      '<img src="' + esc(l.foto) + '" alt="' + esc(l.nama) + '" style="width:100%;height:auto;max-height:220px;object-fit:contain;display:block;margin:0 auto;" />' +
                      '<span style="position:absolute;right:6px;bottom:6px;padding:3px 8px;border-radius:999px;background:rgba(15,23,42,.8);color:#fff;font-size:10px;font-weight:600;display:inline-flex;align-items:center;gap:4px;">' +
                      '<i class="fa-solid fa-magnifying-glass-plus"></i> ' + esc(RT_TEKS.perbesarFoto || 'Perbesar') + '</span></button>'
                    : '';
                return '<div style="font-family:Inter,sans-serif;min-width:220px;padding:2px 0;">' +
                    foto +
                    '<div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">' +
                    '<span style="width:24px;height:24px;border-radius:7px;background:#1D4ED8;color:#fff;display:flex;align-items:center;justify-content:center;font:800 11px JetBrains Mono,monospace;">' + (i + 1) + '</span>' +
                    '<strong style="font-size:13px;color:#1e293b;">' + esc(l.nama) + '</strong></div>' +
                    '<p style="font-size:11px;color:#64748b;margin:0 0 10px;line-height:1.5;">' + esc(l.alamat) + '</p>' +
                    '<div style="display:flex;gap:6px;">' +
                    '<a href="' + wa + '" target="_blank" rel="noopener noreferrer" style="flex:1;display:flex;align-items:center;justify-content:center;gap:5px;padding:7px 8px;border-radius:9px;background:#16A34A;color:#fff;font-size:11px;font-weight:700;text-decoration:none;">' + esc(RT_TEKS.chat) + ' ' + esc(l.kontak) + '</a>' +
                    '<a href="' + rute + '" target="_blank" rel="noopener noreferrer" style="display:flex;align-items:center;justify-content:center;padding:7px 10px;border-radius:9px;background:#2563EB;color:#fff;font-size:11px;font-weight:700;text-decoration:none;">' + esc(RT_TEKS.rute) + '</a>' +
                    '</div></div>';
            }

            map.on('popupopen', function(e) {
                var btn = e.popup.getElement().querySelector('[data-zoom-lokasi]');
                if (!btn) return;
                btn.addEventListener('click', function() {
                    var idx = parseInt(btn.getAttribute('data-zoom-lokasi'), 10);
                    var item = lokasi[idx];
                    if (item && item.foto) {
                        bukaFotoLokasi(item.foto, item.nama + ' (' + item.kontak + ')', item.alamat);
                    }
                });
            });

            var kartu = document.querySelectorAll('.lokasi-card');
            var marker = lokasi.map(function(l, i) {
                var m = L.marker([l.lat, l.lng], { icon: ikon(i + 1, false) }).addTo(map);
                m.bindPopup(popup(l, i), { maxWidth: 300, autoPanPadding: [24, 24] });
                m.on('click', function() { pilih(i, false); });
                return m;
            });

            var aktif = -1;
            function pilih(i, geserPeta) {
                aktif = i;
                marker.forEach(function(m, j) { m.setIcon(ikon(j + 1, j === i)); m.setZIndexOffset(j === i ? 1000 : 0); });
                kartu.forEach(function(k, j) { k.classList.toggle('is-active', j === i); });
                if (geserPeta) {
                    map.flyTo([lokasi[i].lat, lokasi[i].lng], 16, { duration: 0.6 });
                    marker[i].openPopup();
                }
            }

            kartu.forEach(function(k, i) {
                k.addEventListener('click', function(e) {
                    if (e.target.closest('a')) return; // tombol WA & Rute tetap jalan normal
                    pilih(i, true);
                });
                k.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); pilih(i, true); }
                });
            });

            function tampilkanSemua() {
                map.fitBounds(L.latLngBounds(lokasi.map(function(l) { return [l.lat, l.lng]; })), { padding: [50, 50], maxZoom: 16 });
            }
            tampilkanSemua();

            // Render ulang setelah section masuk layar (ukuran kontainer baru final)
            var mapObserver = new IntersectionObserver(function(entries) {
                if (entries[0].isIntersecting) {
                    map.invalidateSize();
                    if (aktif === -1) tampilkanSemua();
                    mapObserver.disconnect();
                }
            }, { threshold: 0.1 });
            mapObserver.observe(document.getElementById('rapidtech-map'));
        })();
    </script>


    
    
    
    <section id="contact" class="relative z-10 py-24 px-4 sm:px-6 lg:px-8 overflow-hidden">
        <div
            class="absolute inset-x-0 top-0 h-px bg-gradient-to-r
                 from-transparent via-blue-600/30 to-transparent">
        </div>

        <div class="max-w-4xl mx-auto">
            <div
                class="cta-card relative rounded-3xl overflow-hidden border border-blue-500/40
                     bg-gradient-to-br from-blue-700/30 via-blue-600/20 to-brand-card
                     shadow-[0_0_60px_10px_rgba(59,130,246,0.15)] p-10 sm:p-14 text-center">

                <div
                    class="absolute -top-16 -left-16 w-56 h-56 rounded-full
                         bg-blue-500/20 blur-3xl pointer-events-none">
                </div>
                <div
                    class="absolute -bottom-16 -right-16 w-56 h-56 rounded-full
                         bg-blue-700/20 blur-3xl pointer-events-none">
                </div>
                <div class="absolute inset-0 pointer-events-none"
                    style="background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px);
                        background-size: 28px 28px;">
                </div>

                <div class="relative z-10">
                    <span
                        class="inline-flex items-center gap-2 px-3 py-1.5 mb-6 rounded-full
                             border border-blue-400/30 bg-blue-500/15 text-blue-300
                             text-xs font-mono font-medium tracking-widest uppercase">
                        <i class="fa-solid fa-headset text-[10px]"></i>
                        <?php echo e(__('Butuh Bantuan')); ?>

                    </span>

                    <h2
                        class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight
                            leading-tight mb-4">
                        <?php echo e(__('Masih bingung? Konsultasikan')); ?><br class="hidden sm:block" />
                        <?php echo e(__('masalah perangkat Anda')); ?>

                        <span class="relative inline-block">
                            <?php echo e(__('gratis!')); ?>

                            <svg class="absolute -bottom-1 left-0 w-full" viewBox="0 0 120 8"
                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M2 6 Q60 1 118 6" stroke="#93C5FD" stroke-width="2" fill="none"
                                    stroke-linecap="round" opacity="0.7" />
                            </svg>
                        </span>
                    </h2>

                    <p class="text-blue-200/70 text-base max-w-lg mx-auto mb-10 leading-relaxed">
                        <?php echo e(__('Tim teknisi kami siap menjawab pertanyaanmu — tidak ada biaya konsultasi, tidak ada kewajiban lanjut servis.')); ?>

                    </p>

                    <button id="btn-hubungi-tim" onclick="openWaModal()"
                        class="inline-flex items-center gap-3 px-8 py-4 rounded-2xl
                                bg-white text-blue-700 text-base font-extrabold
                                shadow-lg shadow-blue-900/40
                                hover:bg-blue-50 hover:scale-105 hover:shadow-xl
                                hover:shadow-blue-500/30 transition-all duration-300
                                cursor-pointer border-0">
                        <span
                            class="flex items-center justify-center w-8 h-8 rounded-xl
                                  bg-green-500 shadow-md shadow-green-500/40">
                            <i class="fa-brands fa-whatsapp text-white text-base"></i>
                        </span>
                        <?php echo e(__('Hubungi Tim Kami')); ?>

                        <i class="fa-solid fa-arrow-right text-sm opacity-60"></i>
                    </button>

                    <p class="mt-6 text-xs text-blue-300/50 font-mono">
                        <i class="fa-solid fa-lock text-[9px] mr-1"></i>
                        <?php echo e(__('Konsultasi gratis, tanpa kewajiban lanjut servis')); ?>

                    </p>
                </div>
            </div>
        </div>
    </section>
    


    
    
    
    <footer class="relative z-10 border-t border-brand-border bg-brand-dark">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">

                
                <div class="flex flex-col gap-4">
                    <a href="#" class="flex items-center gap-2 w-fit">
                        <img src="/images/logo.png" alt="RapidTech.mrq Logo"
                            class="w-8 h-8 rounded-lg object-cover ring-1 ring-blue-600/40" />
                        <span class="text-lg font-bold tracking-tight text-brand-text">
                            Rapid<span class="text-brand-blue">Tech</span><span
                                class="text-brand-muted font-light">.mrq</span>
                        </span>
                    </a>
                    <p class="text-xs text-brand-muted leading-relaxed max-w-xs">
                        <?php echo e(__('Jasa servis laptop profesional untuk wilayah Merauke dan sekitarnya. Cepat, tuntas, dan bergaransi.')); ?>

                    </p>
                    <div class="flex items-center gap-2 mt-1">
                        
                        <button type="button" onclick="openWaModal()"
                            aria-label="<?php echo e(__('Hubungi tim via WhatsApp')); ?>" title="<?php echo e(__('Pilih tim yang ingin dihubungi')); ?>"
                            class="w-8 h-8 rounded-lg border border-brand-border flex items-center
                               justify-center text-brand-muted hover:text-green-400
                               hover:border-green-500/40 hover:bg-green-500/10 transition-all duration-200 cursor-pointer">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                        </button>
                        <a href="https://www.instagram.com/rapidtech_mrq?igsi=ZDNlZDc0MzIxNw==" aria-label="Instagram"
                            class="w-8 h-8 rounded-lg border border-brand-border flex items-center
                               justify-center text-brand-muted hover:text-pink-400
                               hover:border-pink-500/40 hover:bg-pink-500/10 transition-all duration-200">
                            <i class="fa-brands fa-instagram text-sm"></i>
                        </a>
                    </div>
                </div>

                
                <div>
                    <p
                        class="text-xs font-mono font-semibold text-brand-muted
                           tracking-widest uppercase mb-4">
                        <?php echo e(__('Navigasi')); ?></p>
                    <ul class="flex flex-col gap-2">
                        <?php $__currentLoopData = [['href' => '#about', 'label' => 'Tentang Kami'], ['href' => '#services', 'label' => 'Layanan & Harga'], ['href' => '#how', 'label' => 'Cara Kerja'], ['href' => '#garansi', 'label' => 'Garansi & Data'], ['href' => '#guide', 'label' => 'Panduan Website'], ['href' => '#faq', 'label' => 'FAQ'], ['href' => '#contact', 'label' => 'Butuh Bantuan']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <a href="<?php echo e($link['href']); ?>"
                                    class="text-sm text-brand-muted hover:text-brand-blue
                                       transition-colors duration-200 flex items-center gap-2 group">
                                    <i
                                        class="fa-solid fa-chevron-right text-[9px] text-brand-border
                                           group-hover:text-brand-blue transition-colors duration-200"></i>
                                    <?php echo e(__($link['label'])); ?>

                                </a>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>

                
                <div>
                    <p
                        class="text-xs font-mono font-semibold text-brand-muted
                           tracking-widest uppercase mb-4">
                        <?php echo e(__('Layanan')); ?></p>
                    <ul class="flex flex-col gap-2">
                        <?php $__currentLoopData = ['Install Ulang OS', 'Lisensi Windows 11 Pro', 'Cleaning Internal', 'Cleaning + Repasta', 'Ganti Baterai', 'Perbaikan Layar', 'Servis Keyboard']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="text-sm text-brand-muted flex items-center gap-2">
                                <i class="fa-solid fa-circle text-[5px] text-blue-600/60"></i>
                                <?php echo e(__($svc)); ?>

                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <div class="mt-6 p-3 rounded-xl border border-brand-border bg-brand-card">
                        <p
                            class="text-[11px] font-mono font-semibold text-brand-muted
                               uppercase tracking-wide mb-2">
                            <i class="fa-regular fa-clock text-blue-400 mr-1"></i>
                            <?php echo e(__('Jam Operasional')); ?>

                        </p>
                        <p class="text-xs text-brand-text"><?php echo e(__('Senin – Minggu')); ?></p>
                        <p class="text-xs text-brand-muted"><?php echo e(__('09.00 – 22.00 WIT')); ?></p>
                        <p class="text-xs text-brand-muted mt-1 flex items-center gap-1" id="status-badge-footer">
                            <span id="status-dot-footer"
                                class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span>
                            <span id="status-text-footer"><?php echo e(__('Melayani area Merauke & sekitarnya')); ?></span>
                        </p>
                    </div>
                </div>

            </div>
        </div>

        
        <div class="border-t border-brand-border">
            <div
                class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5
                     flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-xs text-brand-muted text-center sm:text-left">
                    &copy; <span id="footer-year"></span>
                    <span class="text-brand-text font-semibold">
                        Rapid<span class="text-brand-blue">Tech</span>.mrq
                    </span>
                    &mdash; <?php echo e(__('Hak cipta dilindungi.')); ?>

                </p>
                <div class="flex items-center gap-3">
                    <?php echo $__env->make('partials.pilih-bahasa', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <p class="text-xs text-brand-muted font-mono">
                        <?php echo e(__('Merauke, Papua Selatan')); ?> 🇮🇩
                    </p>
                </div>
            </div>
        </div>

    </footer>
    


    
    
    
    <div id="wa-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="wa-modal-title"
        onclick="handleOverlayClick(event)">
        <div id="wa-modal" class="max-h-[90vh] overflow-y-auto">

            
            <div class="relative z-10 flex items-start justify-between mb-4">
                <div>
                    <div
                        class="inline-flex items-center gap-2 px-2.5 py-1 mb-2 rounded-full
                             border border-green-500/25 bg-green-500/10 text-green-400
                             text-[11px] font-mono font-medium tracking-widest uppercase">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span>
                        <?php echo e(__('Tim Online')); ?>

                    </div>
                    <h3 id="wa-modal-title" class="text-lg font-extrabold text-white leading-snug">
                        <?php echo e(__('Pesan & Hubungi Tim')); ?>

                    </h3>
                    <p class="text-xs text-gray-500 mt-1"><?php echo e(__('Konsultasi gratis — bisa antar sendiri, jemput di tempat, atau via kurir')); ?></p>
                </div>
                <button id="wa-modal-close" onclick="closeWaModal()" aria-label="<?php echo e(__('Tutup pop-up')); ?>"
                    class="flex items-center justify-center w-8 h-8 rounded-lg
                            border border-gray-700 text-gray-500
                            hover:border-red-500/40 hover:text-red-400 hover:bg-red-500/10
                            transition-all duration-200 flex-shrink-0 mt-1">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            
            <?php
                $layananModal = [
                    'Konsultasi Umum',
                    'Install Ulang OS',
                    'Lisensi Windows 11 Pro',
                    'Cleaning Internal',
                    'Cleaning + Repasta',
                    'Ganti Baterai',
                    'Perbaikan Layar',
                ];
            ?>
            <div class="relative z-10 flex flex-col gap-3 mb-4">
                <label class="flex flex-col gap-1">
                    <span class="text-[11px] font-semibold text-gray-400"><?php echo e(__('Keperluan / Layanan')); ?></span>
                    <select id="wa-modal-layanan"
                        class="w-full px-3 py-2 rounded-xl border border-brand-border bg-brand-dark text-brand-text text-xs font-medium focus:outline-none focus:border-blue-500">
                        <?php $__currentLoopData = $layananModal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itemLayanan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($itemLayanan); ?>"><?php echo e(__($itemLayanan)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>

                <div>
                    <span class="block text-[11px] font-semibold text-gray-400 mb-1.5"><?php echo e(__('Cara Pengantaran Laptop (Take Away)')); ?></span>
                    <div class="flex flex-col gap-1.5">
                        <label class="flex items-start gap-2.5 p-2.5 rounded-xl border border-brand-border bg-brand-dark/60 cursor-pointer hover:border-blue-500/50 transition">
                            <input type="radio" name="wa_metode" value="antar" checked class="mt-0.5 accent-blue-500" />
                            <span class="text-xs leading-snug">
                                <strong class="block text-brand-text"><i class="fa-solid fa-house-laptop text-blue-400 mr-1"></i><?php echo e(__('Antar Sendiri')); ?></strong>
                                <span class="text-[11px] text-gray-500"><?php echo e(__('Bawa langsung ke rumah teknisi (Bambu Pemali / Spadem)')); ?></span>
                            </span>
                        </label>
                        <label class="flex items-start gap-2.5 p-2.5 rounded-xl border border-brand-border bg-brand-dark/60 cursor-pointer hover:border-blue-500/50 transition">
                            <input type="radio" name="wa_metode" value="jemput" class="mt-0.5 accent-blue-500" />
                            <span class="text-xs leading-snug">
                                <strong class="block text-brand-text"><i class="fa-solid fa-motorcycle text-blue-400 mr-1"></i><?php echo e(__('Jemput / Take Away Tim')); ?></strong>
                                <span class="text-[11px] text-gray-500"><?php echo e(__('Sibuk? Tim kami datang jemput laptop ke tempatmu')); ?></span>
                            </span>
                        </label>
                        <label class="flex items-start gap-2.5 p-2.5 rounded-xl border border-brand-border bg-brand-dark/60 cursor-pointer hover:border-blue-500/50 transition">
                            <input type="radio" name="wa_metode" value="kurir" class="mt-0.5 accent-blue-500" />
                            <span class="text-xs leading-snug">
                                <strong class="block text-brand-text"><i class="fa-solid fa-box text-blue-400 mr-1"></i><?php echo e(__('Kirim via Kurir / Ojol')); ?></strong>
                                <span class="text-[11px] text-gray-500"><?php echo e(__('Kirim lewat ojek online atau kurir lokal ke titik terdekat')); ?></span>
                            </span>
                        </label>
                    </div>
                </div>

                <div id="wa-modal-alamat-wrap" class="hidden flex-col gap-1">
                    <label class="flex flex-col gap-1">
                        <span class="text-[11px] font-semibold text-gray-400"><?php echo e(__('Alamat / Patokan Penjemputan (opsional)')); ?></span>
                        <input id="wa-modal-alamat" type="text" placeholder="<?php echo e(__('Contoh: Jl. Brawijaya, dekat ...')); ?>"
                            class="w-full px-3 py-2 rounded-xl border border-brand-border bg-brand-dark text-brand-text text-xs focus:outline-none focus:border-blue-500" />
                    </label>
                    <p class="text-[11px] text-gray-500 leading-snug"><?php echo e(__(config('rapidtech.antar.catatan_biaya'))); ?></p>
                </div>
            </div>

            
            <p class="relative z-10 text-[11px] font-semibold text-gray-400 mb-2"><?php echo e(__('Pilih teknisi untuk kirim ke WhatsApp:')); ?></p>
            <div class="relative z-10 flex flex-col gap-2.5">

                <?php $team = \App\Support\Usaha::tim(); ?>

                <?php $__currentLoopData = $team; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="https://wa.me/<?php echo e($member['phone']); ?>?text=<?php echo e(rawurlencode(__('Halo RapidTech, saya mau konsultasi mengenai laptop saya'))); ?>"
                        data-wa-link data-phone="<?php echo e($member['phone']); ?>"
                        target="_blank" rel="noopener noreferrer" class="wa-contact-card">
                        <div class="wa-avatar"><?php echo e(strtoupper(substr($member['name'], 0, 1))); ?></div>
                        <div class="wa-info">
                            <div class="wa-name"><?php echo e($member['name']); ?></div>
                            <div class="wa-number"><?php echo e($member['display']); ?></div>
                        </div>
                        <div class="wa-btn-icon">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

            
            <div class="relative z-10 mt-5 flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-lock text-gray-600 text-[9px]"></i>
                <span class="text-[11px] text-gray-600 font-mono"><?php echo e(__('Nomormu hanya dipakai untuk urusan servis')); ?></span>
            </div>

        </div>
    </div>
    


    
    
    
    <script>
        // ── 0. Dark / Light Mode Toggle ───────────────────────────────
        (function() {
            // Default: dark mode. Only switch to light if explicitly saved.
            const saved = localStorage.getItem('rapidtech-theme');
            if (saved === 'light') {
                document.documentElement.classList.add('light');
                document.documentElement.classList.remove('dark');
            } else {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
            }
        })();

        function toggleTheme() {
            const html = document.documentElement;
            const isLight = html.classList.contains('light');
            if (isLight) {
                html.classList.remove('light');
                html.classList.add('dark');
                localStorage.setItem('rapidtech-theme', 'dark');
            } else {
                html.classList.remove('dark');
                html.classList.add('light');
                localStorage.setItem('rapidtech-theme', 'light');
            }
            updateMobileThemeLabel();
        }

        function updateMobileThemeLabel() {
            const isLight = document.documentElement.classList.contains('light');
            const label = document.getElementById('mobile-theme-label');
            if (label) label.textContent = isLight ? RT_TEKS.modeGelap : RT_TEKS.modeTerang;

            // Sync mobile header icons
            const moonIcon = document.getElementById('mobile-header-icon-moon');
            const sunIcon = document.getElementById('mobile-header-icon-sun');
            if (moonIcon) moonIcon.classList.toggle('hidden', isLight);
            if (sunIcon) sunIcon.classList.toggle('hidden', !isLight);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('theme-toggle');
            if (toggleBtn) toggleBtn.addEventListener('click', toggleTheme);
            updateMobileThemeLabel();
        });

        window.toggleTheme = toggleTheme;

        // ── 1. Navbar mobile menu toggle ──────────────────────────────
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');
        let menuOpen = false;

        menuBtn.addEventListener('click', () => {
            menuOpen = !menuOpen;
            mobileMenu.style.maxHeight = menuOpen ? mobileMenu.scrollHeight + 'px' : '0';
            mobileMenu.style.opacity = menuOpen ? '1' : '0';
            menuIcon.className = menuOpen ?
                'fa-solid fa-xmark text-base text-brand-blue' :
                'fa-solid fa-bars text-base';
        });

        mobileMenu.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => {
                menuOpen = false;
                mobileMenu.style.maxHeight = '0';
                mobileMenu.style.opacity = '0';
                menuIcon.className = 'fa-solid fa-bars text-base';
            });
        });

        // ── 2. Smooth scroll dengan offset navbar ─────────────────────
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (!target) return;
                e.preventDefault();
                const navbarHeight = document.querySelector('header').offsetHeight;
                const targetTop = target.getBoundingClientRect().top +
                    window.scrollY -
                    navbarHeight -
                    16;
                window.scrollTo({
                    top: targetTop,
                    behavior: 'smooth'
                });
            });
        });

        // ── 3. Navbar shadow on scroll ────────────────────────────────
        const header = document.querySelector('header');
        window.addEventListener('scroll', () => {
            header.classList.toggle('shadow-lg', window.scrollY > 10);
            header.classList.toggle('shadow-black/40', window.scrollY > 10);
        }, {
            passive: true
        });

        // ── 4. Scroll-reveal fade-up tiap section ─────────────────────
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.08
        });

        document.querySelectorAll('section').forEach(el => {
            if (el.id === 'hero' || el.id === 'video') return;
            el.style.opacity = '0';
            el.style.transform = 'translateY(28px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            revealObserver.observe(el);
        });

        // ── 5. FAQ accordion ─────────────────────────────────────────
        document.querySelectorAll('.faq-trigger').forEach(trigger => {
            trigger.addEventListener('click', () => {
                const item = trigger.closest('.faq-item');
                const body = item.querySelector('.faq-body');
                const chevron = item.querySelector('.faq-chevron i');
                const isOpen = trigger.getAttribute('aria-expanded') === 'true';

                // Tutup semua lainnya
                document.querySelectorAll('.faq-item').forEach(other => {
                    if (other !== item) {
                        other.querySelector('.faq-body').style.maxHeight = '0';
                        other.querySelector('.faq-trigger').setAttribute('aria-expanded', 'false');
                        other.querySelector('.faq-chevron i').style.transform = 'rotate(0deg)';
                        other.querySelector('.faq-chevron').classList.remove('border-blue-500/50',
                            'bg-blue-600/10');
                        other.classList.remove('border-blue-600/40');
                    }
                });

                // Toggle item ini
                if (isOpen) {
                    body.style.maxHeight = '0';
                    trigger.setAttribute('aria-expanded', 'false');
                    chevron.style.transform = 'rotate(0deg)';
                    trigger.querySelector('.faq-chevron').classList.remove('border-blue-500/50',
                        'bg-blue-600/10');
                    item.classList.remove('border-blue-600/40');
                } else {
                    body.style.maxHeight = body.scrollHeight + 'px';
                    trigger.setAttribute('aria-expanded', 'true');
                    chevron.style.transform = 'rotate(180deg)';
                    trigger.querySelector('.faq-chevron').classList.add('border-blue-500/50',
                        'bg-blue-600/10');
                    item.classList.add('border-blue-600/40');
                }
            });
        });

        // ── 6. Tahun dinamis footer ───────────────────────────────────
        document.getElementById('footer-year').textContent = new Date().getFullYear();

        // ── 7. WhatsApp Team Modal (dengan opsi Take Away / Kurir) ───
        const waOverlay = document.getElementById('wa-modal-overlay');
        const waLayanan = document.getElementById('wa-modal-layanan');
        const waAlamatWrap = document.getElementById('wa-modal-alamat-wrap');
        const waAlamat = document.getElementById('wa-modal-alamat');

        function updateWaLinks() {
            const layanan = waLayanan ? waLayanan.value : 'Konsultasi Umum';
            const radio = waOverlay.querySelector('input[name="wa_metode"]:checked');
            const metode = radio ? radio.value : 'antar';
            const alamat = waAlamat ? waAlamat.value.trim() : '';

            if (waAlamatWrap) {
                waAlamatWrap.classList.toggle('hidden', metode === 'antar');
                waAlamatWrap.classList.toggle('flex', metode !== 'antar');
            }

            const labelMetode = metode === 'jemput'
                ? RT_TEKS.waMetodeJemput
                : (metode === 'kurir' ? RT_TEKS.waMetodeKurir : RT_TEKS.waMetodeAntar);

            const baris = [];
            if (layanan && layanan !== 'Konsultasi Umum') {
                baris.push(RT_TEKS.waSalamLayanan + ' ' + layanan);
            } else {
                baris.push(RT_TEKS.waSalamKonsul);
            }
            baris.push(RT_TEKS.waLabelMetode + ': ' + labelMetode);
            if (metode !== 'antar' && alamat) {
                baris.push(RT_TEKS.waLabelAlamat + ': ' + alamat);
            }

            const teks = encodeURIComponent(baris.join('\n'));
            waOverlay.querySelectorAll('[data-wa-link]').forEach(a => {
                const phone = a.getAttribute('data-phone');
                if (phone) a.href = 'https://wa.me/' + phone + '?text=' + teks;
            });
        }

        function openWaModal(layanan) {
            if (waLayanan) {
                waLayanan.value = layanan || 'Konsultasi Umum';
            }
            updateWaLinks();
            waOverlay.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        if (waLayanan) waLayanan.addEventListener('change', updateWaLinks);
        if (waAlamat) waAlamat.addEventListener('input', updateWaLinks);
        waOverlay.querySelectorAll('input[name="wa_metode"]').forEach(r => r.addEventListener('change', updateWaLinks));
        updateWaLinks();

        // ── 8. Realtime "Laptop Ditangani" counter ────────────────────
        const laptopEls = document.querySelectorAll('[data-laptop-ditangani]');
        function refreshStatistik() {
            if (!laptopEls.length || typeof fetch !== 'function') return;
            fetch('/statistik.json', { cache: 'no-store' })
                .then(r => r.ok ? r.json() : null)
                .then(data => {
                    if (data && typeof data.laptop_ditangani === 'number') {
                        laptopEls.forEach(el => { el.textContent = String(data.laptop_ditangani); });
                    }
                })
                .catch(() => {});
        }
        if (laptopEls.length) {
            setInterval(refreshStatistik, 30000);
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) refreshStatistik();
            });
        }

        function closeWaModal() {
            waOverlay.classList.remove('open');
            document.body.style.overflow = '';
        }

        function handleOverlayClick(e) {
            if (e.target === waOverlay) closeWaModal();
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && waOverlay.classList.contains('open')) {
                closeWaModal();
            }
        });

        // Expose to global scope for onclick attributes
        window.openWaModal = openWaModal;
        window.closeWaModal = closeWaModal;
        window.handleOverlayClick = handleOverlayClick;

        // ── Realtime Store Status (WIT UTC+9) ────────────────────────
        function updateStoreStatus() {
            // Get current time in UTC, then add 9 hours for WIT (Waktu Indonesia Timur)
            const now = new Date();
            const utcTime = now.getTime() + (now.getTimezoneOffset() * 60000);
            const witTime = new Date(utcTime + (3600000 * 9));

            const day = witTime.getDay(); // 0 = Sunday, 1 = Monday ... 6 = Saturday
            const hour = witTime.getHours();

            // Open Mon-Sat (1-6) from 09:00 to 21:59 (sebelum jam 22:00)
            const isOpen = (hour >= 9 && hour < 22);

            const dotLoc = document.getElementById('status-dot-location');
            const textLoc = document.getElementById('status-text-location');

            const dotFoot = document.getElementById('status-dot-footer');
            const textFoot = document.getElementById('status-text-footer');

            if (isOpen) {
                // Update Location
                if (dotLoc) {
                    dotLoc.className = 'w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse';
                }
                if (textLoc) {
                    textLoc.textContent = RT_TEKS.buka;
                    textLoc.className = 'text-xs text-green-400 font-medium';
                }

                // Update Footer
                if (dotFoot) {
                    dotFoot.className = 'w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse';
                }
                if (textFoot) {
                    textFoot.textContent = RT_TEKS.melayani;
                }
            } else {
                // Update Location
                if (dotLoc) {
                    dotLoc.className = 'w-1.5 h-1.5 rounded-full bg-red-500';
                }
                if (textLoc) {
                    textLoc.textContent = RT_TEKS.tutup;
                    textLoc.className = 'text-xs text-red-500 font-medium';
                }

                // Update Footer
                if (dotFoot) {
                    dotFoot.className = 'w-1.5 h-1.5 rounded-full bg-red-500';
                }
                if (textFoot) {
                    textFoot.textContent = RT_TEKS.sedangTutup;
                }
            }
        }

        // Run immediately and then every minute
        updateStoreStatus();
        setInterval(updateStoreStatus, 60000);
    </script>

</body>

</html>
<?php /**PATH D:\My Project Coding gweh\rapidtech-mrq\resources\views/welcome.blade.php ENDPATH**/ ?>