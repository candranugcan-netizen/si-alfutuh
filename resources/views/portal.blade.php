<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Sekolah Islam Al Futuh - TAUD, RA &amp; Online Academy</title>
    <meta name="description" content="Portal Resmi Sekolah Islam Al Futuh Semin, Gunungkidul. Pilih unit pendidikan: TAUD Al Futuh, RA Al Futuh, dan Al Futuh Online Academy.">

    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --brand-green-deep: #0d4a2b;
            --brand-green-primary: #15803d;
            --brand-green-subtle: #f0fdf4;
            --brand-green-border: #bbf7d0;

            --brand-orange-deep: #9a3412;
            --brand-orange-primary: #d9531e;
            --brand-orange-subtle: #fff7ed;
            --brand-orange-border: #fed7aa;

            --brand-academy-deep: #0b2d48;
            --brand-academy-primary: #0f3b5c;
            --brand-academy-gold-text: #855606;
            --brand-academy-subtle: #eef4f9;
            --brand-academy-border: #c5d7e8;

            --surface-white: #ffffff;
            --surface-canvas: #f5f7fa;
            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #475569;
            --border-subtle: #e2e8f0;
            --border-strong: #cbd5e1;

            --radius-sm: 0.5rem;
            --radius-md: 0.875rem;
            --radius-lg: 1.125rem;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-body);
            background-color: var(--surface-canvas);
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            line-height: 1.6;
            overflow-x: clip;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, .font-heading {
            font-family: 'Outfit', sans-serif;
            color: var(--text-heading);
            letter-spacing: -0.02em;
        }

        a[href], button {
            cursor: pointer;
        }
        a:focus-visible, button:focus-visible {
            outline: 3px solid var(--brand-orange-primary);
            outline-offset: 2px;
        }

        .portal-container {
            width: 100%;
            max-width: 1180px;
            margin-inline: auto;
            padding-inline: clamp(1rem, 3vw, 2rem);
        }

        /* Header / Navbar */
        .portal-navbar {
            background-color: var(--surface-white);
            border-bottom: 1px solid var(--border-subtle);
            padding-block: 0.7rem;
        }
        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
            min-width: 0;
        }
        .brand-logo {
            width: 42px;
            height: 42px;
            object-fit: contain;
            border-radius: 50%;
            background-color: var(--surface-white);
            border: 2px solid var(--brand-green-border);
            padding: 2px;
            flex-shrink: 0;
        }
        .brand-text {
            min-width: 0;
        }
        .brand-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: clamp(0.95rem, 2.6vw, 1.25rem);
            line-height: 1.15;
            color: var(--brand-green-deep);
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .brand-subtitle {
            font-size: 0.72rem;
            font-weight: 500;
            color: var(--text-muted);
            display: block;
            line-height: 1.2;
        }
        .nav-portal-btn {
            min-height: 44px;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 0.88rem;
            white-space: nowrap;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }
        .nav-portal-btn-outline {
            color: var(--brand-green-deep);
            background-color: var(--surface-white);
            border: 1.5px solid var(--brand-green-primary);
        }
        .nav-portal-btn-outline:hover {
            background-color: var(--brand-green-subtle);
            color: var(--brand-green-deep);
        }
        .nav-portal-btn-solid {
            color: #ffffff;
            background-color: var(--brand-green-primary);
            border: 1.5px solid var(--brand-green-primary);
        }
        .nav-portal-btn-solid:hover {
            background-color: var(--brand-green-deep);
            border-color: var(--brand-green-deep);
            color: #ffffff;
        }

        /* Main */
        .portal-main {
            flex: 1;
            display: flex;
            align-items: center;
            padding-block: clamp(1.75rem, 4.5vw, 3.75rem);
        }
        .portal-header {
            text-align: center;
            margin-bottom: clamp(1.5rem, 3.5vw, 2.75rem);
        }
        .portal-title {
            font-size: clamp(1.65rem, 4vw, 2.65rem);
            font-weight: 800;
            line-height: 1.15;
            color: var(--text-heading);
            margin-bottom: 0.6rem;
        }
        .portal-subtitle {
            font-size: clamp(0.95rem, 1.5vw, 1.08rem);
            color: var(--text-muted);
            max-width: 540px;
            margin-inline: auto;
            margin-bottom: 0;
        }

        /* Swipe Track (Mobile) -> Grid (Tablet & Desktop) */
        .unit-track {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.5rem;
            align-items: stretch;
        }
        .unit-slide {
            min-width: 0;
            display: flex;
        }

        /* Unit Card */
        .unit-card {
            width: 100%;
            background-color: var(--surface-white);
            border-radius: var(--radius-lg);
            border: 1.5px solid var(--border-subtle);
            padding: 1.75rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: border-color 0.15s ease;
        }
        .unit-card-taud {
            border-top: 5px solid var(--brand-orange-primary);
        }
        .unit-card-taud:hover {
            border-color: var(--brand-orange-primary);
        }
        .unit-card-ra {
            border-top: 5px solid var(--brand-green-primary);
        }
        .unit-card-ra:hover {
            border-color: var(--brand-green-primary);
        }
        .unit-card-academy {
            border-top: 5px solid var(--brand-academy-primary);
        }
        .unit-card-academy:hover {
            border-color: var(--brand-academy-primary);
        }

        .unit-top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }
        .unit-icon {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            overflow: hidden;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 7px;
            flex-shrink: 0;
        }
        .unit-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }
        .unit-icon-taud {
            border: 2px solid var(--brand-orange-border);
        }
        .unit-icon-ra {
            border: 2px solid var(--brand-green-border);
        }
        .unit-icon-academy {
            border: 2px solid var(--brand-academy-border);
            padding: 3px;
        }

        .unit-tag {
            display: inline-flex;
            align-items: center;
            font-size: 0.74rem;
            font-weight: 700;
            padding: 0.28rem 0.65rem;
            border-radius: 0.375rem;
            line-height: 1.2;
            text-align: right;
        }
        .unit-tag-taud {
            background-color: var(--brand-orange-subtle);
            color: var(--brand-orange-deep);
            border: 1px solid var(--brand-orange-border);
        }
        .unit-tag-ra {
            background-color: var(--brand-green-subtle);
            color: var(--brand-green-deep);
            border: 1px solid var(--brand-green-border);
        }
        .unit-tag-academy {
            background-color: var(--brand-academy-subtle);
            color: var(--brand-academy-deep);
            border: 1px solid var(--brand-academy-border);
        }

        .unit-name {
            font-size: 1.45rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 0.2rem;
        }
        .unit-sub {
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 0.9rem;
        }
        .unit-desc {
            font-size: 0.92rem;
            color: var(--text-muted);
            margin-bottom: 1.15rem;
        }
        .unit-list {
            list-style: none;
            padding: 0;
            margin: 0 0 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            font-size: 0.88rem;
            color: var(--text-body);
        }
        .unit-list li {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            line-height: 1.45;
        }
        .unit-list li i {
            margin-top: 0.15rem;
            flex-shrink: 0;
        }

        .unit-btn {
            width: 100%;
            min-height: 46px;
            padding: 0.7rem 1.25rem;
            border-radius: var(--radius-sm);
            font-weight: 700;
            font-size: 0.94rem;
            border: none;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }
        .btn-taud {
            background-color: var(--brand-orange-primary);
        }
        .btn-taud:hover, .btn-taud:active {
            background-color: var(--brand-orange-deep);
            color: #ffffff;
        }
        .btn-ra {
            background-color: var(--brand-green-primary);
        }
        .btn-ra:hover, .btn-ra:active {
            background-color: var(--brand-green-deep);
            color: #ffffff;
        }
        .btn-academy {
            background-color: var(--brand-academy-primary);
        }
        .btn-academy:hover, .btn-academy:active {
            background-color: var(--brand-academy-deep);
            color: #ffffff;
        }

        /* Mobile swipe hint & dots */
        .swipe-controls {
            display: none;
        }

        /* Footer */
        .portal-footer {
            background-color: #0b1329;
            color: #cbd5e1;
            padding-block: 1.35rem;
            font-size: 0.85rem;
            border-top: 3px solid var(--brand-green-primary);
        }
        .portal-footer a {
            color: #e2e8f0;
            text-decoration: none;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-weight: 500;
        }
        .portal-footer a:hover {
            color: #fdba74;
            text-decoration: underline;
        }

        /* Tablet: 2 columns */
        @media (min-width: 768px) and (max-width: 991.98px) {
            .unit-track {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 1.25rem;
            }
            .unit-slide:last-child {
                grid-column: 1 / -1;
                max-width: 460px;
                width: 100%;
                justify-self: center;
            }
        }

        /* Mobile: horizontal scroll-snap carousel */
        @media (max-width: 767.98px) {
            .portal-navbar {
                padding-block: 0.6rem;
            }
            .brand-logo {
                width: 38px;
                height: 38px;
            }
            .nav-portal-btn {
                padding: 0.45rem 0.8rem;
                font-size: 0.82rem;
            }
            .portal-main {
                align-items: flex-start;
                padding-block: 1.65rem 2.25rem;
            }
            .portal-header {
                margin-bottom: 1.35rem;
            }
            .unit-track-wrap {
                margin-inline: -1rem;
            }
            .unit-track {
                display: flex;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                scroll-padding-inline: 1rem;
                padding-inline: 1rem;
                padding-bottom: 0.35rem;
                gap: 0.9rem;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
            }
            .unit-track::-webkit-scrollbar {
                display: none;
            }
            .unit-slide {
                flex: 0 0 84%;
                max-width: 330px;
                scroll-snap-align: start;
                scroll-snap-stop: always;
            }
            .unit-card {
                padding: 1.35rem;
                border-radius: var(--radius-md);
            }
            .unit-top-row {
                margin-bottom: 1rem;
            }
            .unit-icon {
                width: 58px;
                height: 58px;
                padding: 5px;
            }
            .unit-name {
                font-size: 1.28rem;
            }
            .unit-desc {
                font-size: 0.88rem;
                margin-bottom: 0.95rem;
            }
            .unit-list {
                font-size: 0.85rem;
                margin-bottom: 1.25rem;
            }
            .swipe-controls {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.55rem;
                margin-top: 1.1rem;
            }
            .swipe-dots {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }
            .swipe-dot {
                width: 44px;
                height: 44px;
                padding: 0;
                border: none;
                background: transparent;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .swipe-dot::before {
                content: '';
                width: 9px;
                height: 9px;
                border-radius: 50%;
                background-color: var(--border-strong);
                transition: width 0.2s ease, background-color 0.2s ease, border-radius 0.2s ease;
            }
            .swipe-dot[aria-current="true"]::before {
                width: 24px;
                border-radius: 999px;
                background-color: var(--brand-green-primary);
            }
            .swipe-hint {
                font-size: 0.78rem;
                color: var(--text-muted);
                font-weight: 500;
            }
            .portal-footer {
                padding-block: 1rem;
                text-align: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
    </style>
</head>
<body>

    <header class="portal-navbar">
        <div class="portal-container d-flex align-items-center justify-content-between gap-2">
            <a class="brand-wrap" href="{{ route('home') }}">
                <img src="{{ asset('img/logo.png') }}" alt="Logo Sekolah Islam Al Futuh" width="42" height="42" fetchpriority="high" class="brand-logo">
                <span class="brand-text">
                    <span class="brand-title">Sekolah Islam Al Futuh</span>
                    <span class="brand-subtitle">Semin, Gunungkidul</span>
                </span>
            </a>

            @auth
                @php
                    $navDashboardUrl = route('admin.portal');
                    if (!Auth::user()->hasAnyRole(['Super Admin', 'Admin', 'Kepala Sekolah', 'Guru', 'Bendahara', 'Tata Usaha'])) {
                        if (Auth::user()->hasRole('Orang Tua')) {
                            $navDashboardUrl = route('wali.dashboard');
                        } elseif (Auth::user()->hasRole('Komite')) {
                            $navDashboardUrl = Auth::user()->email === 'komitetaud@alfutuh.com'
                                ? route('taud.admin.keuangan-komite.index')
                                : route('keuangan-komite.index');
                        }
                    }
                @endphp
                <a href="{{ $navDashboardUrl }}" class="nav-portal-btn nav-portal-btn-solid">
                    <i class="bi-speedometer2" aria-hidden="true"></i>
                    <span>Dashboard</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="nav-portal-btn nav-portal-btn-outline">
                    <i class="bi-person" aria-hidden="true"></i>
                    <span>Masuk</span>
                </a>
            @endauth
        </div>
    </header>

    <main class="portal-main">
        <div class="portal-container">
            <div class="portal-header">
                <h1 class="portal-title">Pilih Jenjang Pendidikan</h1>
                <p class="portal-subtitle">
                    Pilih unit di bawah untuk melihat profil, program belajar, dan informasi pendaftaran.
                </p>
            </div>

            <div class="unit-track-wrap">
                <div class="unit-track" id="unitTrack" role="region" aria-label="Daftar pilihan jenjang Sekolah Islam Al Futuh">
                    <!-- TAUD Al Futuh -->
                    <div class="unit-slide" data-slide-index="0">
                        <article class="unit-card unit-card-taud">
                            <div>
                                <div class="unit-top-row">
                                    <div class="unit-icon unit-icon-taud">
                                        <img src="{{ asset('img/logo_taud.png') }}" alt="Logo TAUD Al Futuh" width="54" height="54">
                                    </div>
                                    <span class="unit-tag unit-tag-taud">Tahfidz Dini</span>
                                </div>

                                <h2 class="unit-name" style="color: var(--brand-orange-deep);">TAUD Al Futuh</h2>
                                <p class="unit-sub" style="color: var(--brand-green-primary);">Tahfidz Anak Usia Dini</p>

                                <p class="unit-desc">
                                    Pendidikan anak usia dini yang fokus pada hafalan Al-Qur'an, aqidah, dan adab islami.
                                </p>

                                <ul class="unit-list">
                                    <li>
                                        <i class="bi-check-circle-fill" style="color: var(--brand-orange-primary);" aria-hidden="true"></i>
                                        <span>Talaqqi &amp; muraja'ah harian</span>
                                    </li>
                                    <li>
                                        <i class="bi-check-circle-fill" style="color: var(--brand-green-primary);" aria-hidden="true"></i>
                                        <span>Adab nabawi &amp; doa sehari-hari</span>
                                    </li>
                                    <li>
                                        <i class="bi-check-circle-fill" style="color: var(--brand-orange-primary);" aria-hidden="true"></i>
                                        <span>Belajar aktif &amp; ramah anak</span>
                                    </li>
                                </ul>
                            </div>

                            <a href="{{ route('taud.home') }}" class="unit-btn btn-taud">
                                <span>Buka TAUD Al Futuh</span>
                            </a>
                        </article>
                    </div>

                    <!-- RA Al Futuh -->
                    <div class="unit-slide" data-slide-index="1">
                        <article class="unit-card unit-card-ra">
                            <div>
                                <div class="unit-top-row">
                                    <div class="unit-icon unit-icon-ra">
                                        <img src="{{ asset('img/logo_ra.png') }}" alt="Logo RA Al Futuh" width="54" height="54">
                                    </div>
                                    <span class="unit-tag unit-tag-ra">Izin Kemenag</span>
                                </div>

                                <h2 class="unit-name" style="color: var(--brand-green-deep);">RA Al Futuh</h2>
                                <p class="unit-sub" style="color: var(--brand-academy-gold-text);">Raudhatul Athfal</p>

                                <p class="unit-desc">
                                    Jenjang PAUD formal yang memadukan Kurikulum Merdeka, Al-Qur'an, dan rapor digital.
                                </p>

                                <ul class="unit-list">
                                    <li>
                                        <i class="bi-check-circle-fill" style="color: var(--brand-green-primary);" aria-hidden="true"></i>
                                        <span>Kurikulum Merdeka &amp; STEAM</span>
                                    </li>
                                    <li>
                                        <i class="bi-check-circle-fill" style="color: var(--brand-academy-gold-text);" aria-hidden="true"></i>
                                        <span>Dawaamul Qur'an &amp; ibadah</span>
                                    </li>
                                    <li>
                                        <i class="bi-check-circle-fill" style="color: var(--brand-green-primary);" aria-hidden="true"></i>
                                        <span>Portal wali &amp; e-Rapor digital</span>
                                    </li>
                                </ul>
                            </div>

                            <a href="{{ route('ra.home') }}" class="unit-btn btn-ra">
                                <span>Buka RA Al Futuh</span>
                            </a>
                        </article>
                    </div>

                    <!-- Al Futuh Online Academy -->
                    <div class="unit-slide" data-slide-index="2">
                        <article class="unit-card unit-card-academy">
                            <div>
                                <div class="unit-top-row">
                                    <div class="unit-icon unit-icon-academy">
                                        <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Logo Al Futuh Online Academy" width="58" height="58">
                                    </div>
                                    <span class="unit-tag unit-tag-academy">Kelas Daring</span>
                                </div>

                                <h2 class="unit-name" style="color: var(--brand-academy-deep);">Online Academy</h2>
                                <p class="unit-sub" style="color: var(--brand-academy-gold-text);">Al Futuh Online Academy</p>

                                <p class="unit-desc">
                                    Kelas daring terstruktur melalui website dan sesi teleconference bersama pengajar.
                                </p>

                                <ul class="unit-list">
                                    <li>
                                        <i class="bi-check-circle-fill" style="color: var(--brand-academy-primary);" aria-hidden="true"></i>
                                        <span>Video materi &amp; modul PDF</span>
                                    </li>
                                    <li>
                                        <i class="bi-check-circle-fill" style="color: var(--brand-academy-gold-text);" aria-hidden="true"></i>
                                        <span>Quiz &amp; ujian bersertifikat</span>
                                    </li>
                                    <li>
                                        <i class="bi-check-circle-fill" style="color: var(--brand-academy-primary);" aria-hidden="true"></i>
                                        <span>Sesi live teleconference</span>
                                    </li>
                                </ul>
                            </div>

                            <a href="{{ route('academy.home') }}" class="unit-btn btn-academy">
                                <span>Buka Online Academy</span>
                            </a>
                        </article>
                    </div>
                </div>
            </div>

            <!-- Kontrol Geser Khusus Mobile -->
            <div class="swipe-controls" aria-label="Navigasi geser pilihan jenjang">
                <div class="swipe-dots" id="swipeDots">
                    <button type="button" class="swipe-dot" data-target="0" aria-label="Lihat TAUD Al Futuh" aria-current="true"></button>
                    <button type="button" class="swipe-dot" data-target="1" aria-label="Lihat RA Al Futuh" aria-current="false"></button>
                    <button type="button" class="swipe-dot" data-target="2" aria-label="Lihat Online Academy" aria-current="false"></button>
                </div>
                <span class="swipe-hint">Geser kiri atau kanan untuk melihat unit lain</span>
            </div>
        </div>
    </main>

    <footer class="portal-footer">
        <div class="portal-container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div>
                &copy; {{ date('Y') }} <strong>Sekolah Islam Al Futuh</strong>, Semin, Gunungkidul.
            </div>
            <div class="d-flex align-items-center gap-4">
                <a href="https://wa.me/6285864480331" target="_blank" rel="noopener noreferrer">
                    <i class="bi-whatsapp" aria-hidden="true"></i>
                    <span>Hubungi Kami</span>
                </a>
                <a href="{{ route('login') }}">Portal Masuk</a>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var track = document.getElementById('unitTrack');
            var dots = document.querySelectorAll('.swipe-dot');
            if (!track || !dots.length) return;

            var slides = track.querySelectorAll('.unit-slide');

            function setActiveDot(index) {
                dots.forEach(function (dot, i) {
                    dot.setAttribute('aria-current', i === index ? 'true' : 'false');
                });
            }

            dots.forEach(function (dot) {
                dot.addEventListener('click', function () {
                    var idx = parseInt(dot.getAttribute('data-target'), 10);
                    if (slides[idx]) {
                        slides[idx].scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'start' });
                        setActiveDot(idx);
                    }
                });
            });

            var scrollTimer;
            track.addEventListener('scroll', function () {
                clearTimeout(scrollTimer);
                scrollTimer = setTimeout(function () {
                    var trackRect = track.getBoundingClientRect();
                    var closestIdx = 0;
                    var minDiff = Infinity;
                    slides.forEach(function (slide, i) {
                        var diff = Math.abs(slide.getBoundingClientRect().left - trackRect.left);
                        if (diff < minDiff) {
                            minDiff = diff;
                            closestIdx = i;
                        }
                    });
                    setActiveDot(closestIdx);
                }, 60);
            }, { passive: true });
        });
    </script>
</body>
</html>
