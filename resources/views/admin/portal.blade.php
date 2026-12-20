<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pilih Dashboard Admin - Sekolah Islam Al Futuh</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --brand-green-deep: #0d4a2b;
            --brand-green-primary: #1b6e42;
            --brand-green-subtle: #f0fdf4;
            --brand-green-border: #bbf7d0;

            --brand-orange-deep: #9a3412;
            --brand-orange-primary: #d96b1f;
            --brand-orange-subtle: #fff7ed;
            --brand-orange-border: #fed7aa;

            --brand-academy-deep: #0b2438;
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
            background-color: var(--surface-canvas);
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            color: var(--text-body);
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

        /* Topbar */
        .topbar-portal {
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
            border: 2px solid var(--border-subtle);
            padding: 2px;
            flex-shrink: 0;
        }
        .brand-text {
            min-width: 0;
        }
        .brand-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: clamp(0.92rem, 2.5vw, 1.18rem);
            line-height: 1.15;
            color: var(--text-heading);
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
        .btn-logout {
            min-height: 44px;
            padding: 0.45rem 0.9rem;
            border-radius: var(--radius-sm);
            border: 1.5px solid #fecaca;
            background-color: #ffffff;
            color: #b91c1c;
            font-size: 0.85rem;
            font-weight: 600;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .btn-logout:hover {
            background-color: #fef2f2;
            border-color: #dc2626;
            color: #991b1b;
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
        .portal-user-note {
            font-size: 0.84rem;
            color: var(--text-muted);
            margin-bottom: 0.4rem;
        }
        .portal-title {
            font-size: clamp(1.65rem, 4vw, 2.5rem);
            font-weight: 800;
            line-height: 1.15;
            color: var(--text-heading);
            margin-bottom: 0.5rem;
        }
        .portal-subtitle {
            font-size: clamp(0.94rem, 1.4vw, 1.05rem);
            color: var(--text-muted);
            max-width: 520px;
            margin-inline: auto;
            margin-bottom: 0;
        }

        /* Track: Grid on desktop, swipe carousel on mobile */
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

        /* Card */
        .portal-card {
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
        .portal-card-taud {
            border-top: 5px solid var(--brand-orange-primary);
        }
        .portal-card-taud:hover {
            border-color: var(--brand-orange-primary);
        }
        .portal-card-ra {
            border-top: 5px solid var(--brand-green-primary);
        }
        .portal-card-ra:hover {
            border-color: var(--brand-green-primary);
        }
        .portal-card-academy {
            border-top: 5px solid var(--brand-academy-primary);
        }
        .portal-card-academy:hover {
            border-color: var(--brand-academy-primary);
        }

        .card-top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }
        .logo-box {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            overflow: hidden;
            background-color: #ffffff;
            padding: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }
        .logo-box-taud {
            border: 2px solid var(--brand-orange-border);
        }
        .logo-box-ra {
            border: 2px solid var(--brand-green-border);
        }
        .logo-box-academy {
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

        .card-title {
            font-size: 1.38rem;
            font-weight: 700;
            line-height: 1.22;
            margin-bottom: 0.2rem;
        }
        .card-sub {
            font-size: 0.84rem;
            font-weight: 600;
            margin-bottom: 0.85rem;
        }
        .card-desc {
            font-size: 0.92rem;
            color: var(--text-muted);
            margin-bottom: 1.5rem;
        }

        .btn-unit {
            width: 100%;
            min-height: 46px;
            padding: 0.7rem 1.25rem;
            border-radius: var(--radius-sm);
            border: none;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.93rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }
        .btn-taud {
            background-color: var(--brand-orange-primary);
        }
        .btn-taud:hover, .btn-taud:active {
            background-color: #9e4710;
            color: #ffffff;
        }
        .btn-ra {
            background-color: var(--brand-green-primary);
        }
        .btn-ra:hover, .btn-ra:active {
            background-color: #14532d;
            color: #ffffff;
        }
        .btn-academy {
            background-color: var(--brand-academy-primary);
        }
        .btn-academy:hover, .btn-academy:active {
            background-color: var(--brand-academy-deep);
            color: #ffffff;
        }

        .swipe-controls {
            display: none;
        }

        .portal-footer {
            padding-block: 1.15rem;
            text-align: center;
            font-size: 0.84rem;
            color: var(--text-muted);
            border-top: 1px solid var(--border-subtle);
            background-color: var(--surface-white);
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
            .topbar-portal {
                padding-block: 0.6rem;
            }
            .brand-logo {
                width: 38px;
                height: 38px;
            }
            .btn-logout {
                padding: 0.4rem 0.75rem;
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
            .portal-card {
                padding: 1.35rem;
                border-radius: var(--radius-md);
            }
            .card-top-row {
                margin-bottom: 1rem;
            }
            .logo-box {
                width: 58px;
                height: 58px;
                padding: 5px;
            }
            .card-title {
                font-size: 1.24rem;
            }
            .card-desc {
                font-size: 0.88rem;
                margin-bottom: 1.25rem;
            }
            .swipe-controls {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.45rem;
                margin-top: 1.1rem;
            }
            .swipe-dots {
                display: flex;
                align-items: center;
                gap: 0.4rem;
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
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
    </style>
</head>
<body>
    <header class="topbar-portal">
        <div class="portal-container d-flex align-items-center justify-content-between gap-2">
            <a class="brand-wrap" href="{{ route('home') }}">
                <img src="{{ asset('img/logo.png') }}" alt="Logo Sekolah Islam Al Futuh" width="42" height="42" fetchpriority="high" class="brand-logo">
                <span class="brand-text">
                    <span class="brand-title">Sekolah Islam Al Futuh</span>
                    <span class="brand-subtitle">Portal Admin</span>
                </span>
            </a>

            <div class="d-flex align-items-center gap-3 flex-shrink-0">
                <span class="small text-muted d-none d-md-inline">
                    Masuk sebagai <strong class="text-dark">{{ Auth::user()->name ?? 'Admin' }}</strong>
                </span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="bi-box-arrow-right" aria-hidden="true"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="portal-main">
        <div class="portal-container">
            <div class="portal-header">
                <p class="portal-user-note d-md-none">
                    Masuk sebagai <strong class="text-dark">{{ Auth::user()->name ?? 'Admin' }}</strong>
                </p>
                <h1 class="portal-title">Pilih Dashboard</h1>
                <p class="portal-subtitle">
                    Pilih unit sekolah yang ingin dikelola. Anda bisa berpindah dashboard kapan saja.
                </p>
            </div>

            <div class="unit-track-wrap">
                <div class="unit-track" id="adminUnitTrack" role="region" aria-label="Pilihan dashboard admin Sekolah Islam Al Futuh">
                    <!-- TAUD Al Futuh -->
                    <div class="unit-slide" data-slide-index="0">
                        <article class="portal-card portal-card-taud">
                            <div>
                                <div class="card-top-row">
                                    <div class="logo-box logo-box-taud">
                                        <img src="{{ asset('img/logo_taud.png') }}" alt="Logo TAUD Al Futuh" width="54" height="54">
                                    </div>
                                    <span class="unit-tag unit-tag-taud">Admin TAUD</span>
                                </div>

                                <h2 class="card-title" style="color: var(--brand-orange-deep);">TAUD Al Futuh</h2>
                                <p class="card-sub" style="color: var(--brand-green-primary);">Tahfidz Anak Usia Dini</p>
                                <p class="card-desc">
                                    Kelola santri, kelas, absensi, keuangan, PPDB, dan berita TAUD.
                                </p>
                            </div>

                            <a href="{{ route('taud.admin.dashboard') }}" class="btn-unit btn-taud">
                                <span>Buka Admin TAUD</span>
                            </a>
                        </article>
                    </div>

                    <!-- RA Al Futuh -->
                    <div class="unit-slide" data-slide-index="1">
                        <article class="portal-card portal-card-ra">
                            <div>
                                <div class="card-top-row">
                                    <div class="logo-box logo-box-ra">
                                        <img src="{{ asset('img/logo_ra.png') }}" alt="Logo RA Al Futuh" width="54" height="54">
                                    </div>
                                    <span class="unit-tag unit-tag-ra">Admin RA</span>
                                </div>

                                <h2 class="card-title" style="color: var(--brand-green-deep);">RA Al Futuh</h2>
                                <p class="card-sub" style="color: var(--brand-academy-gold-text);">Raudhatul Athfal</p>
                                <p class="card-desc">
                                    Kelola siswa, akademik, e-Rapor, keuangan SPP, inventaris, dan PPDB RA.
                                </p>
                            </div>

                            <a href="{{ route('dashboard') }}" class="btn-unit btn-ra">
                                <span>Buka Admin RA</span>
                            </a>
                        </article>
                    </div>

                    <!-- Al Futuh Online Academy -->
                    <div class="unit-slide" data-slide-index="2">
                        <article class="portal-card portal-card-academy">
                            <div>
                                <div class="card-top-row">
                                    <div class="logo-box logo-box-academy">
                                        <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Logo Al Futuh Online Academy" width="58" height="58">
                                    </div>
                                    <span class="unit-tag unit-tag-academy">Admin Academy</span>
                                </div>

                                <h2 class="card-title" style="color: var(--brand-academy-deep);">Online Academy</h2>
                                <p class="card-sub" style="color: var(--brand-academy-gold-text);">Al Futuh Online Academy</p>
                                <p class="card-desc">
                                    Kelola jenjang, materi, teleconference, bank soal, peserta, dan sertifikat.
                                </p>
                            </div>

                            <a href="{{ route('academy.admin.dashboard') }}" class="btn-unit btn-academy">
                                <span>Buka Admin Academy</span>
                            </a>
                        </article>
                    </div>
                </div>
            </div>

            <!-- Kontrol Geser Khusus Mobile -->
            <div class="swipe-controls" aria-label="Navigasi geser pilihan dashboard">
                <div class="swipe-dots" id="adminSwipeDots">
                    <button type="button" class="swipe-dot" data-target="0" aria-label="Lihat Admin TAUD" aria-current="true"></button>
                    <button type="button" class="swipe-dot" data-target="1" aria-label="Lihat Admin RA" aria-current="false"></button>
                    <button type="button" class="swipe-dot" data-target="2" aria-label="Lihat Admin Academy" aria-current="false"></button>
                </div>
                <span class="swipe-hint">Geser kiri atau kanan untuk melihat dashboard lain</span>
            </div>
        </div>
    </main>

    <footer class="portal-footer">
        <div class="portal-container">
            &copy; {{ date('Y') }} <strong>Sekolah Islam Al Futuh</strong>, Semin, Gunungkidul.
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var track = document.getElementById('adminUnitTrack');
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
