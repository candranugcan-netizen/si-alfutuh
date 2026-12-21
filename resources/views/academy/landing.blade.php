<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Al Futuh Online Academy - Sekolah Islam Al Futuh</title>
    <meta name="description" content="Al Futuh Online Academy: kelas daring terstruktur melalui website (video, modul PDF, quiz, ujian akhir bersertifikat) dan sesi teleconference terjadwal bersama Sekolah Islam Al Futuh.">

    <link rel="icon" type="image/jpeg" href="{{ asset('img/logo_academy.jpeg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --academy-navy: #0f3b5c;
            --academy-navy-deep: #0b2438;
            --academy-navy-mid: #164b73;
            --academy-navy-soft: #eef4f9;
            --academy-navy-border: #c5d7e8;

            --academy-gold: #c98a1c;
            --academy-gold-text: #855606;
            --academy-gold-soft: #fdf6e7;
            --academy-gold-border: #ebd19a;

            --status-open-bg: #e8f5ee;
            --status-open-text: #145c36;
            --status-wait-bg: #fdf3e1;
            --status-wait-text: #855606;

            --surface-white: #ffffff;
            --surface-canvas: #f5f7fa;
            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #475569;
            --border-subtle: #e2e8f0;
            --border-strong: #cbd5e1;

            --radius-sm: 0.5rem;
            --radius-md: 0.75rem;
            --radius-lg: 1rem;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 84px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-body);
            background-color: var(--surface-canvas);
            line-height: 1.65;
            font-size: 1rem;
            overflow-x: clip;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, .font-heading {
            font-family: 'Outfit', sans-serif;
            color: var(--text-heading);
            letter-spacing: -0.02em;
        }

        a[href], button, select, label[for] {
            cursor: pointer;
        }
        input[type="text"], input[type="tel"], input[type="search"], textarea {
            cursor: text;
        }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 3px solid var(--academy-gold);
            outline-offset: 2px;
        }
        button:disabled {
            cursor: not-allowed;
            opacity: 0.72;
        }

        .skip-link {
            position: absolute;
            top: -100%;
            left: 1rem;
            z-index: 2000;
            background-color: var(--academy-navy-deep);
            color: #ffffff;
            padding: 0.65rem 1rem;
            border-radius: var(--radius-sm);
            font-weight: 700;
            text-decoration: none;
        }
        .skip-link:focus {
            top: 0.75rem;
            color: #ffffff;
        }

        .academy-container {
            width: 100%;
            max-width: 1200px;
            margin-inline: auto;
            padding-inline: clamp(1rem, 3vw, 2rem);
        }

        /* Navbar */
        .academy-navbar {
            background-color: var(--surface-white);
            border-bottom: 1px solid var(--border-subtle);
            padding-block: 0.65rem;
        }
        .brand-logo {
            width: 42px;
            height: 42px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid var(--border-subtle);
            background-color: var(--surface-white);
            flex-shrink: 0;
        }
        .brand-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.08rem;
            line-height: 1.15;
            color: var(--academy-navy-deep);
        }
        .brand-subtitle {
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--text-muted);
            line-height: 1.2;
        }
        .academy-navbar .nav-link {
            color: var(--text-body);
            font-weight: 600;
            font-size: 0.93rem;
            padding: 0.55rem 0.9rem;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            border-radius: var(--radius-sm);
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .academy-navbar .nav-link:hover,
        .academy-navbar .nav-link:active {
            color: var(--academy-navy);
            background-color: var(--academy-navy-soft);
        }
        .navbar-toggler-custom {
            min-height: 44px;
            min-width: 44px;
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-sm);
            padding: 0.45rem 0.85rem;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--academy-navy-deep);
            background-color: var(--surface-white);
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .navbar-toggler-custom:hover {
            background-color: var(--academy-navy-soft);
            border-color: var(--academy-navy);
        }

        /* Buttons */
        .btn-academy-primary {
            background-color: var(--academy-navy);
            color: #ffffff;
            border: 1.5px solid var(--academy-navy);
            font-weight: 600;
            font-size: 0.95rem;
            border-radius: var(--radius-sm);
            padding: 0.65rem 1.3rem;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .btn-academy-primary:hover,
        .btn-academy-primary:active {
            background-color: var(--academy-navy-deep);
            border-color: var(--academy-navy-deep);
            color: #ffffff;
        }

        .btn-academy-outline {
            background-color: var(--surface-white);
            color: var(--academy-navy);
            border: 1.5px solid var(--academy-navy-border);
            font-weight: 600;
            font-size: 0.95rem;
            border-radius: var(--radius-sm);
            padding: 0.65rem 1.3rem;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }
        .btn-academy-outline:hover,
        .btn-academy-outline:active {
            background-color: var(--academy-navy-soft);
            border-color: var(--academy-navy);
            color: var(--academy-navy-deep);
        }

        /* Hero */
        .academy-hero {
            background-color: var(--surface-white);
            border-bottom: 1px solid var(--border-subtle);
            padding-block: clamp(2.25rem, 5vw, 4.5rem);
        }
        .hero-title {
            font-size: clamp(1.9rem, 4vw, 3rem);
            font-weight: 800;
            line-height: 1.15;
            color: var(--academy-navy-deep);
            margin-bottom: 1rem;
        }
        .hero-lead {
            font-size: clamp(1rem, 1.4vw, 1.125rem);
            color: var(--text-muted);
            max-width: 560px;
            margin-bottom: 1.75rem;
        }
        .hero-meta-strip {
            display: flex;
            flex-wrap: wrap;
            gap: 1.25rem 2rem;
            padding-top: 1.5rem;
            margin-top: 2rem;
            border-top: 1px solid var(--border-subtle);
        }
        .hero-meta-item {
            min-width: 0;
        }
        .hero-meta-value {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.35rem;
            line-height: 1.2;
            color: var(--academy-navy-deep);
        }
        .hero-meta-label {
            font-size: 0.82rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* Hero LMS Overview Panel */
        .lms-overview-panel {
            background-color: var(--academy-navy-deep);
            color: #f1f5f9;
            border-radius: var(--radius-lg);
            border-top: 4px solid var(--academy-gold);
            padding: clamp(1.25rem, 2.5vw, 1.75rem);
        }
        .lms-panel-head {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            padding-bottom: 1.15rem;
            margin-bottom: 1.15rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        }
        .lms-panel-logo {
            width: 56px;
            height: 56px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #ffffff;
            background-color: #ffffff;
            flex-shrink: 0;
        }
        .lms-track-card {
            display: block;
            background-color: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: var(--radius-md);
            padding: 1rem 1.1rem;
            text-decoration: none;
            color: #f1f5f9;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .lms-track-card:hover {
            background-color: rgba(255, 255, 255, 0.12);
            border-color: var(--academy-gold);
            color: #ffffff;
        }
        .lms-track-icon {
            width: 38px;
            height: 38px;
            border-radius: var(--radius-sm);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.1rem;
        }
        .lms-track-icon-web {
            background-color: var(--academy-navy-mid);
            color: #ffffff;
        }
        .lms-track-icon-tele {
            background-color: var(--academy-gold);
            color: #0b2438;
        }
        .lms-next-session {
            margin-top: 1.15rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            font-size: 0.84rem;
            color: #cbd5e1;
        }

        /* Catalog Section */
        .section-kelas {
            padding-block: clamp(2.5rem, 5vw, 4.5rem);
            background-color: var(--surface-canvas);
        }
        .section-heading {
            font-size: clamp(1.5rem, 2.8vw, 2.1rem);
            font-weight: 700;
            color: var(--academy-navy-deep);
            line-height: 1.22;
            margin-bottom: 0.45rem;
        }
        .catalog-toolbar {
            background-color: var(--surface-white);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-md);
            padding: 1rem;
            margin-bottom: 2rem;
        }
        .catalog-search-wrap {
            position: relative;
        }
        .catalog-search-wrap .bi-search {
            position: absolute;
            left: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
        }
        .catalog-search-input {
            min-height: 44px;
            padding-left: 2.5rem;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-strong);
            font-size: 0.93rem;
        }
        .catalog-search-input:focus {
            border-color: var(--academy-navy);
            box-shadow: 0 0 0 3px rgba(15, 59, 92, 0.12);
        }
        .catalog-select {
            min-height: 44px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-strong);
            font-size: 0.93rem;
            font-weight: 500;
        }
        .catalog-select:focus {
            border-color: var(--academy-navy);
            box-shadow: 0 0 0 3px rgba(15, 59, 92, 0.12);
        }
        .filter-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
        }
        .filter-btn {
            background-color: var(--surface-canvas);
            color: var(--text-body);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-sm);
            padding: 0.5rem 0.95rem;
            min-height: 44px;
            font-weight: 600;
            font-size: 0.88rem;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }
        .filter-btn:hover {
            border-color: var(--academy-navy);
            color: var(--academy-navy);
            background-color: var(--academy-navy-soft);
        }
        .filter-btn.active {
            background-color: var(--academy-navy);
            border-color: var(--academy-navy);
            color: #ffffff;
        }
        .catalog-result-bar {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 500;
            margin-bottom: 1.5rem;
        }

        /* Course Cards */
        .jenjang-group + .jenjang-group {
            margin-top: 2.75rem;
        }
        .jenjang-header {
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            justify-content: space-between;
            gap: 0.5rem 1rem;
            padding-bottom: 0.75rem;
            margin-bottom: 1.25rem;
            border-bottom: 2px solid var(--border-subtle);
        }
        .jenjang-title {
            font-size: clamp(1.2rem, 2vw, 1.4rem);
            font-weight: 700;
            color: var(--academy-navy-deep);
            margin: 0;
        }
        .materi-card {
            background-color: var(--surface-white);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-md);
            height: 100%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: border-color 0.15s ease;
        }
        .materi-card:hover {
            border-color: var(--academy-navy);
        }
        .materi-card-band {
            padding: 0.75rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            border-bottom: 1px solid var(--border-subtle);
        }
        .materi-card-band-web {
            background-color: var(--academy-navy-soft);
            color: var(--academy-navy-deep);
        }
        .materi-card-band-tele {
            background-color: var(--academy-gold-soft);
            color: var(--academy-gold-text);
            border-bottom-color: var(--academy-gold-border);
        }
        .materi-type-label {
            font-size: 0.8rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .materi-status {
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.22rem 0.6rem;
            border-radius: 0.35rem;
            white-space: nowrap;
        }
        .materi-status-open {
            background-color: var(--status-open-bg);
            color: var(--status-open-text);
        }
        .materi-status-wait {
            background-color: var(--status-wait-bg);
            color: var(--status-wait-text);
        }
        .materi-card-body {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
        }
        .materi-title {
            font-size: 1.12rem;
            font-weight: 700;
            line-height: 1.35;
            color: var(--text-heading);
            margin-bottom: 0.5rem;
        }
        .materi-desc {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .materi-meta {
            margin-top: auto;
            padding-top: 0.85rem;
            border-top: 1px solid var(--border-subtle);
            font-size: 0.84rem;
            color: var(--text-muted);
            margin-bottom: 1rem;
        }
        .materi-card-footer {
            padding: 0 1.25rem 1.25rem;
        }

        /* Empty state */
        .empty-state-box {
            background-color: var(--surface-white);
            border: 1px dashed var(--border-strong);
            border-radius: var(--radius-md);
            padding: clamp(2rem, 5vw, 3.5rem) 1.5rem;
            text-align: center;
        }

        /* Learning Flow */
        .section-alur {
            padding-block: clamp(2.5rem, 5vw, 4.5rem);
            background-color: var(--surface-white);
            border-top: 1px solid var(--border-subtle);
            border-bottom: 1px solid var(--border-subtle);
        }
        .alur-rail {
            position: relative;
        }
        .alur-step {
            display: flex;
            gap: 1.15rem;
            align-items: flex-start;
            position: relative;
            padding-bottom: 1.6rem;
        }
        .alur-step:last-child {
            padding-bottom: 0;
        }
        .alur-step:not(:last-child)::before {
            content: '';
            position: absolute;
            left: 19px;
            top: 44px;
            bottom: 4px;
            width: 2px;
            background-color: var(--border-subtle);
        }
        .alur-num {
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: var(--radius-sm);
            background-color: var(--academy-navy);
            color: #ffffff;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
        }
        .alur-step-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 0.25rem;
        }
        .alur-note-box {
            margin-top: 1.5rem;
            padding: 1rem 1.15rem;
            background-color: var(--academy-navy-soft);
            border: 1px solid var(--academy-navy-border);
            border-radius: var(--radius-sm);
            font-size: 0.88rem;
            color: var(--academy-navy-deep);
        }

        /* Consultation */
        .section-daftar {
            padding-block: clamp(2.5rem, 5vw, 4.5rem);
            background-color: var(--academy-navy-deep);
            color: #e2e8f0;
        }
        .section-daftar h2 {
            color: #ffffff;
        }
        .contact-info-box {
            background-color: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: var(--radius-md);
            padding: 1.15rem 1.25rem;
        }
        .contact-info-row {
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            font-size: 0.9rem;
            color: #e2e8f0;
        }
        .contact-info-row + .contact-info-row {
            margin-top: 0.6rem;
        }
        .form-card {
            background-color: var(--surface-white);
            color: var(--text-body);
            border-radius: var(--radius-lg);
            padding: clamp(1.35rem, 3vw, 2rem);
            border-top: 4px solid var(--academy-gold);
        }
        .form-card .form-control {
            min-height: 44px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-strong);
            font-size: 0.95rem;
        }
        .form-card .form-control:focus {
            border-color: var(--academy-navy);
            box-shadow: 0 0 0 3px rgba(15, 59, 92, 0.12);
        }

        /* Footer */
        .academy-footer {
            background-color: #071928;
            color: #cbd5e1;
            padding-block: 2rem;
            font-size: 0.88rem;
            border-top: 3px solid var(--academy-gold);
        }
        .academy-footer a {
            color: #e2e8f0;
            text-decoration: none;
            font-weight: 500;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
        }
        .academy-footer a:hover {
            color: #fcd34d;
            text-decoration: underline;
        }

        /* Mobile Bottom Bar (sama seperti halaman Kelas Saya) */
        .mobile-bottom-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            background-color: #ffffff;
            border-top: 1px solid var(--border-subtle);
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            padding-top: 0.35rem;
            padding-bottom: max(0.35rem, env(safe-area-inset-bottom));
        }
        .mobile-bottom-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.15rem;
            min-height: 52px;
            font-size: 0.72rem;
            font-weight: 600;
            color: #64748b;
            text-decoration: none;
            background: transparent;
            border: none;
            width: 100%;
            padding: 0.2rem;
        }
        .mobile-bottom-item i {
            font-size: 1.2rem;
            line-height: 1;
        }
        .mobile-bottom-item.active {
            color: var(--academy-navy);
            font-weight: 700;
        }
        .mobile-bottom-item:active {
            background-color: var(--academy-navy-soft);
        }

        /* Mobile refinements */
        @media (max-width: 991.98px) {
            .academy-navbar .navbar-collapse {
                margin-top: 0.75rem;
                padding-top: 0.75rem;
                border-top: 1px solid var(--border-subtle);
            }
            .academy-navbar .nav-link {
                width: 100%;
                padding: 0.65rem 0.75rem;
            }
            .academy-navbar .nav-cta-btn {
                width: 100%;
            }
        }

        @media (max-width: 767.98px) {
            html, body {
                scrollbar-width: none;
                -ms-overflow-style: none;
            }
            html::-webkit-scrollbar,
            body::-webkit-scrollbar {
                display: none;
            }
            .materi-swipe-row {
                display: flex !important;
                flex-wrap: nowrap !important;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                scroll-padding-inline: 1rem;
                margin-inline: -1rem;
                padding-inline: 1rem;
                padding-bottom: 0.25rem;
                gap: 0.85rem;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                -ms-overflow-style: none;
            }
            .materi-swipe-row::-webkit-scrollbar {
                display: none;
            }
            .materi-swipe-row > .materi-card-col {
                flex: 0 0 84%;
                max-width: 320px;
                width: auto;
                padding-inline: 0;
                scroll-snap-align: start;
                scroll-snap-stop: always;
            }
            .academy-hero {
                padding-block: 1.75rem 2rem;
            }
            .section-kelas, .section-alur, .section-daftar {
                padding-block: 2rem;
            }
            .academy-footer {
                padding-bottom: calc(82px + env(safe-area-inset-bottom));
            }
        }

        @media (max-width: 575.98px) {
            .hero-actions .btn-academy-primary,
            .hero-actions .btn-academy-outline {
                width: 100%;
            }
            .catalog-toolbar {
                padding: 0.85rem;
            }
            .filter-group {
                flex-wrap: nowrap;
                overflow-x: auto;
                padding-bottom: 0.15rem;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                -ms-overflow-style: none;
            }
            .filter-group::-webkit-scrollbar {
                display: none;
            }
            .filter-btn {
                flex: 0 0 auto;
            }
            .footer-links {
                gap: 0.25rem 1rem !important;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
    </style>
</head>
<body>
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    @php
        $totalJenjangAktif = $jenjangList->filter(fn ($j) => $j->materi->isNotEmpty())->count();
        $totalMateriWeb = $materiWebsite->count();
        $totalMateriTele = $materiTeleconference->count();
        $totalMateriSemua = $totalMateriWeb + $totalMateriTele;
        $jadwalTeleBerikutnya = $materiTeleconference
            ->filter(fn ($m) => $m->jadwal_teleconference && $m->jadwal_teleconference->isFuture())
            ->sortBy('jadwal_teleconference')
            ->first();
    @endphp

    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg academy-navbar" aria-label="Navigasi Al Futuh Online Academy">
            <div class="academy-container d-flex flex-wrap align-items-center justify-content-between">
                <a class="navbar-brand d-flex align-items-center gap-2 me-2 py-0" href="{{ route('academy.home') }}">
                    <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Logo Al Futuh Online Academy" width="42" height="42" class="brand-logo">
                    <span>
                        <span class="brand-title d-block">Al Futuh Academy</span>
                        <span class="brand-subtitle d-block">Sekolah Islam Al Futuh</span>
                    </span>
                </a>

                <button class="navbar-toggler navbar-toggler-custom d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#academyNavMenu" aria-controls="academyNavMenu" aria-expanded="false" aria-label="Buka menu navigasi">
                    <i class="bi-list fs-5" aria-hidden="true"></i>
                    <span>Menu</span>
                </button>

                <div class="collapse navbar-collapse" id="academyNavMenu">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-1 gap-lg-1">
                        <li class="nav-item"><a class="nav-link" href="#kelas-online">Katalog Kelas</a></li>
                        <li class="nav-item"><a class="nav-link" href="#alur-belajar">Alur Belajar</a></li>
                        <li class="nav-item"><a class="nav-link" href="#daftar-minat">Konsultasi</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">
                                <i class="bi-grid me-1" aria-hidden="true"></i>Pilih Jenjang
                            </a>
                        </li>
                        <li class="nav-item ms-lg-2 mt-2 mt-lg-0 d-flex flex-column flex-lg-row gap-2">
                            @if(!empty($peserta))
                                <a class="btn btn-academy-primary nav-cta-btn" href="{{ route('academy.kelas-saya') }}">
                                    <i class="bi-journal-check" aria-hidden="true"></i>
                                    <span>Kelas Saya</span>
                                </a>
                            @else
                                <a class="btn btn-academy-outline nav-cta-btn" href="{{ route('academy.login') }}">
                                    <span>Masuk Peserta</span>
                                </a>
                                <a class="btn btn-academy-primary nav-cta-btn" href="{{ route('academy.register') }}">
                                    <span>Daftar Academy</span>
                                </a>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main id="main-content">
        <!-- Hero -->
        <section class="academy-hero">
            <div class="academy-container">
                <div class="row align-items-center gy-4 gx-lg-5">
                    <div class="col-lg-7">
                        <h1 class="hero-title">
                            Belajar Daring Terstruktur di Al Futuh Online Academy
                        </h1>
                        <p class="hero-lead d-none d-md-block">
                            Platform pembelajaran Sekolah Islam Al Futuh dengan dua format belajar: kelas mandiri melalui website (video, modul PDF, quiz, ujian akhir bersertifikat) dan kelas teleconference terjadwal bersama pengajar.
                        </p>
                        <div class="hero-actions d-flex flex-wrap gap-2 gap-sm-3 mt-3 mt-md-0">
                            <a href="#kelas-online" class="btn btn-academy-primary">
                                <i class="bi-journal-bookmark" aria-hidden="true"></i>
                                <span>Lihat Katalog Kelas</span>
                            </a>
                            <a href="#alur-belajar" class="btn btn-academy-outline">
                                <span>Cara Mengikuti Kelas</span>
                            </a>
                        </div>

                        @if($totalMateriSemua > 0)
                            <div class="hero-meta-strip d-none d-lg-flex" aria-label="Ringkasan materi yang tersedia">
                                <div class="hero-meta-item">
                                    <div class="hero-meta-value">{{ $totalJenjangAktif }}</div>
                                    <div class="hero-meta-label">Jenjang Aktif</div>
                                </div>
                                <div class="hero-meta-item">
                                    <div class="hero-meta-value">{{ $totalMateriWeb }}</div>
                                    <div class="hero-meta-label">Kelas Website</div>
                                </div>
                                <div class="hero-meta-item">
                                    <div class="hero-meta-value">{{ $totalMateriTele }}</div>
                                    <div class="hero-meta-label">Sesi Teleconference</div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="lms-overview-panel">
                            <div class="lms-panel-head">
                                <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Lambang resmi Al Futuh Online Academy" width="56" height="56" fetchpriority="high" class="lms-panel-logo">
                                <div>
                                    <div class="font-heading fw-bold text-white fs-5 lh-sm">Al Futuh Online Academy</div>
                                    <div class="small" style="color: #cbd5e1;">Jalur Pembelajaran Daring</div>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <a href="#kelas-online" class="lms-track-card js-jump-filter" data-target-filter="website">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="lms-track-icon lms-track-icon-web" aria-hidden="true">
                                            <i class="bi-laptop"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <div class="fw-bold text-white small">Kelas Website Mandiri</div>
                                            <div class="small" style="color: #cbd5e1;">Video, modul PDF, quiz bab &amp; sertifikat kelulusan.</div>
                                            <div class="small fw-semibold mt-1" style="color: #fcd34d;">
                                                {{ $totalMateriWeb > 0 ? $totalMateriWeb . ' materi tersedia' : 'Menunggu jadwal rilis' }}
                                            </div>
                                        </div>
                                    </div>
                                </a>

                                <a href="#kelas-online" class="lms-track-card js-jump-filter" data-target-filter="teleconference">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="lms-track-icon lms-track-icon-tele" aria-hidden="true">
                                            <i class="bi-camera-video"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <div class="fw-bold text-white small">Kelas Teleconference</div>
                                            <div class="small" style="color: #cbd5e1;">Pertemuan daring langsung sesuai jadwal pengajar.</div>
                                            <div class="small fw-semibold mt-1" style="color: #fcd34d;">
                                                {{ $totalMateriTele > 0 ? $totalMateriTele . ' sesi terjadwal' : 'Belum ada sesi terjadwal' }}
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="lms-next-session">
                                @if($jadwalTeleBerikutnya)
                                    <div class="fw-semibold text-white mb-1">Sesi Live Terdekat</div>
                                    <div>{{ $jadwalTeleBerikutnya->judul }}</div>
                                    <div style="color: #fcd34d;">{{ $jadwalTeleBerikutnya->jadwal_teleconference->translatedFormat('d M Y, H:i') }} WIB</div>
                                @else
                                    <i class="bi-calendar-check me-1" style="color: #fcd34d;" aria-hidden="true"></i>
                                    Akses materi dibuka otomatis sesuai jadwal resmi pengajar.
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Katalog Kelas & Materi -->
        <section class="section-kelas" id="kelas-online">
            <div class="academy-container">
                <div class="mb-3 mb-md-4">
                    <h2 class="section-heading">Katalog Kelas &amp; Materi</h2>
                </div>

                @if($totalMateriSemua === 0)
                    <div class="empty-state-box">
                        <i class="bi-journal-bookmark fs-1 text-muted d-block mb-2" aria-hidden="true"></i>
                        <h3 class="h5 fw-bold mb-2">Materi Pembelajaran Belum Dipublikasikan</h3>
                        <p class="text-muted small mb-3 mx-auto" style="max-width: 480px;">
                            Admin sedang menyiapkan jenjang kelas dan jadwal pembukaan materi. Hubungi admin melalui formulir konsultasi di bawah untuk mendapatkan informasi terbaru.
                        </p>
                        <a href="#daftar-minat" class="btn btn-academy-outline">Hubungi Admin Academy</a>
                    </div>
                @else
                    <!-- Toolbar Pencarian & Filter -->
                    <div class="catalog-toolbar">
                        <div class="row g-2 g-md-3 align-items-center">
                            <div class="col-12 col-md-6 col-lg-4">
                                <label for="catalogSearch" class="visually-hidden">Cari judul materi</label>
                                <div class="catalog-search-wrap">
                                    <i class="bi-search" aria-hidden="true"></i>
                                    <input type="search" id="catalogSearch" class="form-control catalog-search-input" placeholder="Cari judul atau topik materi...">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <label for="catalogJenjang" class="visually-hidden">Filter berdasarkan jenjang</label>
                                <select id="catalogJenjang" class="form-select catalog-select">
                                    <option value="all">Semua Jenjang</option>
                                    @foreach($jenjangList as $jenjangOption)
                                        @if($jenjangOption->materi->isNotEmpty())
                                            <option value="jenjang-{{ $jenjangOption->id }}">{{ $jenjangOption->nama_jenjang }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-lg-5">
                                <div class="filter-group justify-content-lg-end" role="group" aria-label="Filter tipe kelas">
                                    <button type="button" class="filter-btn active" data-filter="all" aria-pressed="true">Semua</button>
                                    <button type="button" class="filter-btn" data-filter="website" aria-pressed="false">Website</button>
                                    <button type="button" class="filter-btn" data-filter="teleconference" aria-pressed="false">Teleconference</button>
                                    <button type="button" class="filter-btn" data-filter="quiz" aria-pressed="false">Hanya Quiz</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="catalogResultCount" class="catalog-result-bar" aria-live="polite">
                        Menampilkan {{ $totalMateriSemua }} materi dari {{ $totalJenjangAktif }} jenjang.
                    </div>

                    <div id="filterEmptyState" class="empty-state-box d-none" role="status">
                        <i class="bi-search fs-2 text-muted d-block mb-2" aria-hidden="true"></i>
                        <h3 class="h5 fw-bold mb-1">Tidak Ada Materi yang Cocok</h3>
                        <p class="text-muted small mb-3">Coba ubah kata kunci pencarian atau reset filter untuk melihat semua kelas.</p>
                        <button type="button" class="btn btn-academy-outline" id="btnResetTipeFilter">Reset Semua Filter</button>
                    </div>

                    @foreach($jenjangList as $jenjang)
                        @if($jenjang->materi->isNotEmpty())
                            <div class="jenjang-group" data-jenjang-id="jenjang-{{ $jenjang->id }}">
                                <div class="jenjang-header">
                                    <div>
                                        <h3 class="jenjang-title">{{ $jenjang->nama_jenjang }}</h3>
                                    </div>
                                    <span class="small fw-semibold text-muted jenjang-count">{{ $jenjang->materi->count() }} Materi</span>
                                </div>

                                <div class="row g-3 g-md-4 materi-swipe-row">
                                    @foreach($jenjang->materi as $m)
                                        @php $terbuka = $m->isTerbukaPublik(); @endphp
                                        <div class="col-12 col-sm-6 col-lg-4 materi-card-col"
                                             data-tipe="{{ $m->tipe_kelas }}"
                                             data-jenjang="jenjang-{{ $jenjang->id }}"
                                             data-search="{{ mb_strtolower($m->judul . ' ' . ($m->deskripsi ?? '') . ' ' . $jenjang->nama_jenjang) }}">
                                            <article class="materi-card">
                                                <div class="materi-card-band {{ $m->tipe_kelas === 'teleconference' ? 'materi-card-band-tele' : 'materi-card-band-web' }}">
                                                    <span class="materi-type-label">
                                                        @if($m->tipe_kelas === 'teleconference')
                                                            <i class="bi-camera-video" aria-hidden="true"></i>Teleconference
                                                        @elseif($m->tipe_kelas === 'quiz')
                                                            <i class="bi-key" aria-hidden="true"></i>Hanya Quiz
                                                        @else
                                                            <i class="bi-laptop" aria-hidden="true"></i>Kelas Website
                                                        @endif
                                                    </span>

                                                    @if($m->is_berbayar && (int) $m->harga > 0)
                                                        <span class="materi-status materi-status-wait">{{ $m->harga_formatted }}</span>
                                                    @else
                                                        <span class="materi-status materi-status-open">Gratis</span>
                                                    @endif
                                                </div>

                                                <div class="materi-card-body">
                                                    <h4 class="materi-title">{{ $m->judul }}</h4>
                                                    <p class="materi-desc">
                                                        {{ $m->deskripsi ? $m->deskripsi : 'Materi pembelajaran terstruktur Al Futuh Online Academy.' }}
                                                    </p>

                                                    <div class="materi-meta">
                                                        @if($m->tipe_kelas === 'website')
                                                            <div>
                                                                <i class="bi-book me-1" aria-hidden="true"></i>
                                                                {{ $m->bab_count }} Bab Pelajaran, Quiz &amp; Sertifikat
                                                            </div>
                                                        @elseif($m->tipe_kelas === 'quiz')
                                                            <div>
                                                                <i class="bi-patch-question me-1" aria-hidden="true"></i>
                                                                {{ $m->soal_ujian_akhir_count ?? 0 }} Soal Quiz &bull; Akses dengan Token
                                                            </div>
                                                        @else
                                                            <div>
                                                                <i class="bi-calendar-event me-1" aria-hidden="true"></i>
                                                                {{ $m->jadwal_teleconference ? $m->jadwal_teleconference->translatedFormat('d M Y, H:i') . ' WIB' : 'Jadwal menyusul' }}
                                                            </div>
                                                        @endif

                                                        @if(!$terbuka && $m->jadwal_buka_at)
                                                            <div class="fw-semibold mt-1" style="color: var(--academy-gold-text);">
                                                                <i class="bi-clock me-1" aria-hidden="true"></i>
                                                                Dibuka {{ $m->jadwal_buka_at->translatedFormat('d M Y, H:i') }} WIB
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="materi-card-footer">
                                                    @if($terbuka)
                                                        @php $pd = isset($pendaftaranMap) ? ($pendaftaranMap[$m->id] ?? null) : null; @endphp
                                                        <a href="{{ route('academy.belajar', $m->id) }}" class="btn btn-academy-primary w-100">
                                                            @if($pd && $pd->status === 'aktif')
                                                                <i class="bi-play-circle" aria-hidden="true"></i>
                                                                <span>{{ $m->tipe_kelas === 'quiz' ? 'Kerjakan Quiz' : 'Buka Materi' }}</span>
                                                            @elseif($pd && $pd->status === 'pending')
                                                                <i class="bi-clock-history" aria-hidden="true"></i>
                                                                <span>Menunggu Konfirmasi</span>
                                                            @elseif($m->tipe_kelas === 'quiz')
                                                                <i class="bi-key" aria-hidden="true"></i>
                                                                <span>Masuk dengan Token</span>
                                                            @else
                                                                <i class="bi-journal-check" aria-hidden="true"></i>
                                                                <span>{{ ($m->is_berbayar && (int) $m->harga > 0) ? 'Daftar & Bayar' : 'Daftar Gratis' }}</span>
                                                            @endif
                                                        </a>
                                                    @else
                                                        <button type="button" class="btn btn-light border w-100" style="min-height: 44px; border-radius: var(--radius-sm);" disabled>
                                                            <i class="bi-lock me-1" aria-hidden="true"></i>Belum Dibuka
                                                        </button>
                                                    @endif
                                                </div>
                                            </article>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>
        </section>

        <!-- Alur Belajar -->
        <section class="section-alur" id="alur-belajar">
            <div class="academy-container">
                <div class="row gy-4 gx-lg-5 align-items-start">
                    <div class="col-lg-5">
                        <h2 class="section-heading mb-3">Alur Belajar Hingga Sertifikat PDF</h2>
                        <div class="alur-note-box mt-0">
                            <div class="fw-bold mb-1">Untuk Kelas Teleconference</div>
                            Sesi tatap muka daring dapat langsung diikuti melalui tautan rapat pada kartu materi saat jadwal sudah berstatus Terbuka.
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="alur-rail">
                            <div class="alur-step">
                                <div class="alur-num" aria-hidden="true">1</div>
                                <div>
                                    <h3 class="alur-step-title">Pilih Jenjang &amp; Materi Utama</h3>
                                    <p class="text-muted small mb-0">Gunakan pencarian atau filter di katalog untuk membuka materi yang sudah berstatus Terbuka.</p>
                                </div>
                            </div>
                            <div class="alur-step">
                                <div class="alur-num" aria-hidden="true">2</div>
                                <div>
                                    <h3 class="alur-step-title">Pelajari Bab-Bab Materi</h3>
                                    <p class="text-muted small mb-0">Simak video penjelasan, baca ringkasan materi, dan unduh modul PDF yang tersedia di setiap bab.</p>
                                </div>
                            </div>
                            <div class="alur-step">
                                <div class="alur-num" aria-hidden="true">3</div>
                                <div>
                                    <h3 class="alur-step-title">Kerjakan Quiz &amp; Ujian Akhir</h3>
                                    <p class="text-muted small mb-0">Evaluasi pemahaman lewat quiz pilihan ganda tiap bab lalu selesaikan Ujian Akhir setelah bab terakhir.</p>
                                </div>
                            </div>
                            <div class="alur-step">
                                <div class="alur-num" aria-hidden="true">4</div>
                                <div>
                                    <h3 class="alur-step-title">Unduh Sertifikat PDF</h3>
                                    <p class="text-muted small mb-0">Peserta yang lulus Ujian Akhir dapat langsung mencetak dan mengunduh Sertifikat PDF resmi Al Futuh Online Academy.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Konsultasi WhatsApp -->
        <section class="section-daftar" id="daftar-minat">
            <div class="academy-container">
                <div class="row gy-4 gx-lg-5 align-items-center">
                    <div class="col-lg-5">
                        <h2 class="section-heading mb-3">Konsultasi &amp; Informasi Kelas</h2>
                        <div class="contact-info-box">
                            <div class="fw-bold text-white small mb-2">Kontak Resmi Sekolah Islam Al Futuh</div>
                            <div class="contact-info-row">
                                <i class="bi-whatsapp mt-1" style="color: #fcd34d;" aria-hidden="true"></i>
                                <span>WhatsApp Admin: 0858-6448-0331</span>
                            </div>
                            <div class="contact-info-row">
                                <i class="bi-geo-alt mt-1" style="color: #fcd34d;" aria-hidden="true"></i>
                                <span>Semin, Gunungkidul, D.I. Yogyakarta</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="form-card">
                            <h3 class="h5 fw-bold mb-1" style="color: var(--academy-navy-deep);">Kirim Pertanyaan ke Admin</h3>
                            <p class="text-muted small mb-3">Pesan Anda akan disiapkan otomatis untuk dikirim melalui WhatsApp.</p>
                            <div id="formAlert" class="alert d-none py-2 px-3 small" role="alert" aria-live="polite"></div>
                            <form id="academyForm" novalidate>
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label for="inputNama" class="form-label fw-semibold small mb-1">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="inputNama" placeholder="Nama Anda" autocomplete="name" required>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label for="inputWa" class="form-label fw-semibold small mb-1">Nomor WhatsApp <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control" id="inputWa" placeholder="081234567890" autocomplete="tel" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="inputCatatan" class="form-label fw-semibold small mb-1">Pesan / Kelas yang Ditanyakan <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="inputCatatan" rows="3" placeholder="Tuliskan pertanyaan atau judul kelas yang ingin Anda ikuti..." required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-academy-primary w-100" id="btnKirimMinat">
                                            <i class="bi-whatsapp" aria-hidden="true"></i>
                                            <span>Kirim via WhatsApp Admin</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="academy-footer">
        <div class="academy-container d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="fw-semibold text-white">Al Futuh Online Academy</div>
                <div class="small" style="color: #94a3b8;">&copy; {{ date('Y') }} Sekolah Islam Al Futuh, Semin, Gunungkidul.</div>
            </div>
        </div>
    </footer>

    <!-- Bottom Navigation Khusus Mobile -->
    <nav class="mobile-bottom-bar d-md-none" aria-label="Navigasi bawah mobile">
        <a href="#kelas-online" class="mobile-bottom-item active">
            <i class="bi-grid" aria-hidden="true"></i>
            <span>Katalog</span>
        </a>
        @if(!empty($peserta))
            <a href="{{ route('academy.kelas-saya') }}" class="mobile-bottom-item">
                <i class="bi-journal-check" aria-hidden="true"></i>
                <span>Kelas Saya</span>
            </a>
            <a href="{{ route('academy.sertifikat-saya') }}" class="mobile-bottom-item">
                <i class="bi-award" aria-hidden="true"></i>
                <span>Sertifikat</span>
            </a>
            <a href="#alur-belajar" class="mobile-bottom-item">
                <i class="bi-signpost-split" aria-hidden="true"></i>
                <span>Alur</span>
            </a>
        @else
            <a href="#alur-belajar" class="mobile-bottom-item">
                <i class="bi-signpost-split" aria-hidden="true"></i>
                <span>Alur</span>
            </a>
            <a href="{{ route('academy.login') }}" class="mobile-bottom-item">
                <i class="bi-box-arrow-in-right" aria-hidden="true"></i>
                <span>Masuk</span>
            </a>
            <a href="{{ route('academy.register') }}" class="mobile-bottom-item">
                <i class="bi-person-plus" aria-hidden="true"></i>
                <span>Daftar</span>
            </a>
        @endif
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var filterBtns = document.querySelectorAll('.filter-btn');
            var jumpBtns = document.querySelectorAll('.js-jump-filter');
            var searchInput = document.getElementById('catalogSearch');
            var jenjangSelect = document.getElementById('catalogJenjang');
            var cardCols = document.querySelectorAll('.materi-card-col');
            var groups = document.querySelectorAll('.jenjang-group');
            var emptyState = document.getElementById('filterEmptyState');
            var resultCount = document.getElementById('catalogResultCount');
            var resetBtn = document.getElementById('btnResetTipeFilter');

            var currentTipe = 'all';

            function applyCatalogFilter() {
                var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
                var selectedJenjang = jenjangSelect ? jenjangSelect.value : 'all';
                var totalVisible = 0;
                var visibleGroups = 0;

                filterBtns.forEach(function (btn) {
                    var active = btn.getAttribute('data-filter') === currentTipe;
                    btn.classList.toggle('active', active);
                    btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                });

                cardCols.forEach(function (col) {
                    var matchTipe = (currentTipe === 'all' || col.getAttribute('data-tipe') === currentTipe);
                    var matchJenjang = (selectedJenjang === 'all' || col.getAttribute('data-jenjang') === selectedJenjang);
                    var haystack = col.getAttribute('data-search') || '';
                    var matchQuery = (!query || haystack.indexOf(query) !== -1);
                    var show = matchTipe && matchJenjang && matchQuery;

                    col.classList.toggle('d-none', !show);
                    if (show) totalVisible++;
                });

                groups.forEach(function (grp) {
                    var visibleInGroup = grp.querySelectorAll('.materi-card-col:not(.d-none)').length;
                    grp.classList.toggle('d-none', visibleInGroup === 0);
                    if (visibleInGroup > 0) visibleGroups++;
                    var countLabel = grp.querySelector('.jenjang-count');
                    if (countLabel) {
                        countLabel.textContent = visibleInGroup + ' Materi';
                    }
                });

                if (resultCount) {
                    resultCount.classList.toggle('d-none', totalVisible === 0);
                    resultCount.textContent = 'Menampilkan ' + totalVisible + ' materi dari ' + visibleGroups + ' jenjang.';
                }

                if (emptyState) {
                    emptyState.classList.toggle('d-none', totalVisible > 0);
                }
            }

            filterBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    currentTipe = btn.getAttribute('data-filter');
                    applyCatalogFilter();
                });
            });

            jumpBtns.forEach(function (link) {
                link.addEventListener('click', function () {
                    var targetFilter = link.getAttribute('data-target-filter');
                    if (targetFilter && filterBtns.length > 0) {
                        currentTipe = targetFilter;
                        if (jenjangSelect) jenjangSelect.value = 'all';
                        if (searchInput) searchInput.value = '';
                        applyCatalogFilter();
                    }
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyCatalogFilter);
            }
            if (jenjangSelect) {
                jenjangSelect.addEventListener('change', applyCatalogFilter);
            }
            if (resetBtn) {
                resetBtn.addEventListener('click', function () {
                    currentTipe = 'all';
                    if (searchInput) searchInput.value = '';
                    if (jenjangSelect) jenjangSelect.value = 'all';
                    applyCatalogFilter();
                });
            }

            // Close mobile nav on link click or Escape
            var navMenu = document.getElementById('academyNavMenu');
            var navToggler = document.querySelector('.navbar-toggler-custom');
            if (navMenu) {
                navMenu.querySelectorAll('a.nav-link, a.nav-cta-btn').forEach(function (el) {
                    el.addEventListener('click', function () {
                        if (window.innerWidth < 992 && navMenu.classList.contains('show') && window.bootstrap) {
                            bootstrap.Collapse.getOrCreateInstance(navMenu).hide();
                        }
                    });
                });
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && navMenu.classList.contains('show') && window.bootstrap) {
                        bootstrap.Collapse.getOrCreateInstance(navMenu).hide();
                        if (navToggler) navToggler.focus();
                    }
                });
            }

            // Consultation form -> WhatsApp
            var form = document.getElementById('academyForm');
            var alertBox = document.getElementById('formAlert');
            var btn = document.getElementById('btnKirimMinat');
            if (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    var nama = (document.getElementById('inputNama').value || '').trim();
                    var wa = (document.getElementById('inputWa').value || '').trim();
                    var catatan = (document.getElementById('inputCatatan').value || '').trim();
                    var waDigits = wa.replace(/\D/g, '');

                    if (!nama || !wa || !catatan) {
                        alertBox.className = 'alert alert-danger py-2 px-3 small';
                        alertBox.textContent = 'Mohon lengkapi Nama Lengkap, Nomor WhatsApp, dan Pesan Anda.';
                        alertBox.classList.remove('d-none');
                        return;
                    }
                    if (waDigits.length < 9) {
                        alertBox.className = 'alert alert-danger py-2 px-3 small';
                        alertBox.textContent = 'Nomor WhatsApp tidak valid. Masukkan minimal 9 digit angka.';
                        alertBox.classList.remove('d-none');
                        document.getElementById('inputWa').focus();
                        return;
                    }

                    var originalHtml = btn.innerHTML;
                    btn.disabled = true;
                    btn.innerHTML = '<span>Menyiapkan WhatsApp...</span>';

                    var pesan = "Assalamu'alaikum Admin Al Futuh Online Academy.%0A%0ANama: " + encodeURIComponent(nama) +
                        "%0ANo. WhatsApp: " + encodeURIComponent(wa) +
                        "%0APesan: " + encodeURIComponent(catatan);
                    var waUrl = "https://wa.me/6285864480331?text=" + pesan;

                    setTimeout(function () {
                        btn.disabled = false;
                        btn.innerHTML = originalHtml;
                        alertBox.className = 'alert alert-success py-2 px-3 small';
                        alertBox.textContent = 'Membuka WhatsApp untuk terhubung dengan Admin Academy.';
                        alertBox.classList.remove('d-none');
                        window.open(waUrl, '_blank', 'noopener,noreferrer');
                    }, 300);
                });
            }
        });
    </script>
</body>
</html>
