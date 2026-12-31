<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <title>TAUD Al Futuh - Tahfidz Anak Usia Dini</title>
    <meta name="description" content="Portal Resmi TAUD Al Futuh (Tahfidz Anak Usia Dini) Semin, Gunungkidul. Membina generasi hafizh Qur'ani sejak dini, berakhlakul karimah, dan ceria.">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('img/logo_taud.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            /* Skema Warna Dominan Orange dengan Aksen Hijau untuk TAUD Al Futuh */
            --brand-orange-deep: #9a3412;
            --brand-orange-primary: #ea580c;
            --brand-orange-medium: #c2410c;
            --brand-orange-accent: #f97316;
            --brand-orange-light: #fb923c;
            --brand-orange-subtle: #fff7ed;
            --brand-orange-border: #fed7aa;

            --brand-green-deep: #0d4a2b;
            --brand-green-primary: #15803d;
            --brand-green-medium: #166534;
            --brand-green-accent: #22c55e;
            --brand-green-subtle: #f0fdf4;
            --brand-green-border: #bbf7d0;

            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;

            --bg-page: #ffffff;
            --bg-alt: #fffaf5;
            --border-light: #fed7aa;

            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 20px;
            --radius-pill: 9999px;

            --shadow-card: 0 4px 20px -2px rgba(234, 88, 12, 0.07);
            --shadow-hover: 0 16px 36px -4px rgba(234, 88, 12, 0.16);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-body);
            background-color: var(--bg-page);
            line-height: 1.65;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Outfit', sans-serif;
            color: var(--text-heading);
            letter-spacing: -0.02em;
        }

        /* Top Bar Info */
        .top-info-bar {
            background-color: var(--brand-orange-deep);
            color: #ffedd5;
            font-size: 0.85rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }
        .top-info-bar a {
            color: #ffffff;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .top-info-bar a:hover {
            color: #bbf7d0;
        }

        /* Navbar */
        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid #ffedd5;
            transition: all 0.3s ease;
        }
        .navbar-custom.scrolled {
            box-shadow: 0 10px 25px -5px rgba(234, 88, 12, 0.08);
        }
        .nav-link {
            font-weight: 600;
            color: var(--text-body) !important;
            font-size: 0.92rem;
            padding: 0.5rem 0.9rem !important;
            transition: all 0.2s ease;
            position: relative;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--brand-orange-primary) !important;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--brand-orange-primary);
            transition: all 0.2s ease;
            transform: translateX(-50%);
        }
        .nav-link:hover::after {
            width: 24px;
        }

        /* Buttons - Flat Design */
        .btn-brand-primary {
            background-color: var(--brand-orange-primary);
            color: #ffffff;
            font-weight: 700;
            border: none;
            border-radius: var(--radius-pill);
            padding: 0.72rem 1.6rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
            transition: all 0.2s ease;
        }
        .btn-brand-primary:hover {
            background-color: var(--brand-orange-deep);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
        }
        .btn-brand-green {
            background-color: var(--brand-green-primary);
            color: #ffffff;
            font-weight: 700;
            border: none;
            border-radius: var(--radius-pill);
            padding: 0.72rem 1.6rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
            transition: all 0.2s ease;
        }
        .btn-brand-green:hover {
            background-color: var(--brand-green-deep);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
        }
        .btn-brand-outline {
            border: 1.5px solid var(--brand-orange-border);
            color: var(--brand-orange-deep);
            background: #ffffff;
            font-weight: 600;
            border-radius: var(--radius-pill);
            padding: 0.72rem 1.6rem;
            transition: all 0.25s ease;
        }
        .btn-brand-outline:hover {
            border-color: var(--brand-orange-primary);
            color: var(--brand-orange-primary);
            background: var(--brand-orange-subtle);
            transform: translateY(-2px);
        }

        /* Hero / Masthead */
        .hero-section {
            padding-top: 5.5rem;
            padding-bottom: 5rem;
            background-color: #fffaf5;
            position: relative;
        }
        .hero-title {
            font-size: clamp(2.2rem, 4.3vw, 3.5rem);
            font-weight: 800;
            line-height: 1.18;
            margin-bottom: 1.25rem;
            letter-spacing: -0.02em;
            color: #1e293b;
        }
        .hero-title .title-flat-orange { color: #ea580c; }
        .hero-title .title-flat-amber { color: #d97706; }
        .hero-title .title-flat-green { color: #15803d; }
        .hero-title .title-flat-teal { color: #0f766e; }
        .hero-title .title-flat-muted { color: #64748b; font-weight: 600; }

        .hero-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--brand-orange-subtle);
            border: 1px solid var(--brand-orange-border);
            color: var(--brand-orange-deep);
            padding: 0.4rem 1rem;
            border-radius: var(--radius-pill);
            font-size: 0.85rem;
            font-weight: 700;
        }

        /* Hero Card Showcase */
        .hero-showcase-box {
            position: relative;
            padding: 1.5rem;
        }
        .hero-main-card {
            background-color: #ffffff;
            border: 2px solid var(--brand-orange-border);
            border-radius: 2rem;
            box-shadow: 0 10px 25px -5px rgba(234, 88, 12, 0.08);
            padding: 2.5rem;
            text-align: center;
            position: relative;
            z-index: 2;
        }
        .hero-logo-img {
            width: 185px;
            height: 185px;
            object-fit: contain;
            filter: drop-shadow(0 10px 16px rgba(234, 88, 12, 0.12));
            transition: transform 0.4s ease;
        }
        .hero-main-card:hover .hero-logo-img {
            transform: scale(1.04);
        }
        .floating-badge {
            position: absolute;
            background: #ffffff;
            border: 1px solid var(--brand-orange-border);
            border-radius: 1rem;
            padding: 0.7rem 1.2rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 3;
            animation: floatSlow 4s ease-in-out infinite alternate;
        }
        .floating-badge-1 { top: 6%; left: -4%; }
        .floating-badge-2 { bottom: 8%; right: -4%; animation-delay: 2s; }
        @keyframes floatSlow {
            0% { transform: translateY(0px); }
            100% { transform: translateY(-7px); }
        }

        /* Clean Icon Box */
        .clean-icon-box {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        .icon-box-orange {
            background-color: var(--brand-orange-subtle);
            color: var(--brand-orange-primary);
            border: 1px solid var(--brand-orange-border);
        }
        .icon-box-emerald {
            background-color: var(--brand-green-subtle);
            color: var(--brand-green-primary);
            border: 1px solid var(--brand-green-border);
        }
        .icon-box-amber {
            background-color: #fffbeb;
            color: #d97706;
            border: 1px solid #fde68a;
        }
        .icon-box-teal {
            background-color: #f0fdfa;
            color: #0d9488;
            border: 1px solid #99f6e4;
        }

        /* Stats Strip */
        .stats-strip {
            background: #ffffff;
            border-radius: 1.25rem;
            box-shadow: 0 10px 30px -5px rgba(234, 88, 12, 0.07);
            border: 1px solid var(--brand-orange-border);
            padding: 1.5rem 2rem;
            margin-top: -2.5rem;
            position: relative;
            z-index: 10;
        }
        .stat-item {
            border-right: 1px solid #ffedd5;
        }
        .stat-item:last-child {
            border-right: none;
        }
        .stat-number {
            font-family: 'Outfit', sans-serif;
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--brand-orange-primary);
            line-height: 1;
        }

        /* Section Commons */
        .section-padding {
            padding: 5.5rem 0;
        }
        .section-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.8rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--brand-green-deep);
            background: var(--brand-green-subtle);
            border: 1px solid var(--brand-green-border);
            padding: 0.35rem 0.9rem;
            border-radius: var(--radius-pill);
            margin-bottom: 0.75rem;
        }
        .section-title {
            font-size: clamp(1.8rem, 3.2vw, 2.5rem);
            font-weight: 800;
            margin-bottom: 0.75rem;
        }
        .section-subtitle {
            font-size: 1.05rem;
            color: var(--text-muted);
            max-width: 660px;
            margin: 0 auto;
        }

        /* Feature Card Clean */
        .clean-feature-card {
            background: #ffffff;
            border: 1px solid #ffedd5;
            border-radius: 1.25rem;
            padding: 2rem 1.75rem;
            height: 100%;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-card);
        }
        .clean-feature-card:hover {
            transform: translateY(-6px);
            border-color: var(--brand-orange-primary);
            box-shadow: var(--shadow-hover);
        }
        .clean-feature-card:hover .clean-icon-box {
            transform: scale(1.08);
        }

        /* Visi Misi Card */
        .vision-card {
            background-color: var(--brand-orange-deep);
            color: #ffffff;
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: 0 10px 25px -5px rgba(154, 52, 18, 0.22);
        }

        /* News Cards */
        .clean-news-card {
            background: #ffffff;
            border: 1px solid #ffedd5;
            border-radius: 1.25rem;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-card);
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .clean-news-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover);
            border-color: var(--brand-orange-light);
        }
        .news-img-box {
            height: 210px;
            width: 100%;
            overflow: hidden;
            position: relative;
        }
        .news-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .clean-news-card:hover .news-img-box img {
            transform: scale(1.06);
        }
        .news-date-badge {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(8px);
            color: #f8fafc;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.3rem 0.75rem;
            border-radius: var(--radius-pill);
        }

        /* FAQ Accordion Clean */
        .faq-accordion .accordion-item {
            border: 1px solid #ffedd5;
            border-radius: 1rem !important;
            margin-bottom: 0.85rem;
            overflow: hidden;
            box-shadow: var(--shadow-card);
        }
        .faq-accordion .accordion-button {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--text-heading);
            padding: 1.2rem 1.5rem;
            background-color: #ffffff;
            box-shadow: none !important;
        }
        .faq-accordion .accordion-button:not(.collapsed) {
            background-color: var(--brand-orange-subtle);
            color: var(--brand-orange-deep);
        }
        .faq-accordion .accordion-body {
            padding: 1.2rem 1.5rem;
            color: var(--text-body);
            font-size: 0.95rem;
            border-top: 1px solid #ffedd5;
            background: #ffffff;
        }

        /* PPDB Section */
        .ppdb-section {
            background-color: var(--brand-orange-deep);
            color: #ffffff;
            position: relative;
            padding: 6rem 0;
        }
        .ppdb-card {
            background: #ffffff;
            border-radius: 1.75rem;
            box-shadow: 0 20px 45px -10px rgba(0, 0, 0, 0.25);
            border: none;
            overflow: hidden;
        }
        .ppdb-card-header {
            background-color: #fffaf5;
            border-bottom: 1px solid #ffedd5;
            padding: 1.75rem 2.25rem;
        }
        .form-control, .form-select {
            border: 1.5px solid #d1d5db;
            border-radius: 0.65rem;
            padding: 0.7rem 1rem;
            font-size: 0.95rem;
            color: #1e293b;
            transition: all 0.2s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--brand-orange-primary);
            box-shadow: 0 0 0 4px rgba(234, 88, 12, 0.14);
        }
        .form-label-custom {
            font-weight: 700;
            font-size: 0.85rem;
            color: #475569;
            margin-bottom: 0.35rem;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        /* Step Badge */
        .step-badge {
            width: 32px;
            height: 32px;
            min-width: 32px;
            min-height: 32px;
            max-width: 32px;
            max-height: 32px;
            aspect-ratio: 1 / 1;
            background: var(--brand-orange-primary);
            color: #ffffff;
            border-radius: 50% !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 700;
            flex-shrink: 0 !important;
            line-height: 1;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .btn-submit-ppdb {
            padding: 0.85rem 2.5rem;
            font-size: 1.05rem;
            font-weight: 700;
            border-radius: var(--radius-pill);
            transition: all 0.25s ease;
        }

        /* Footer */
        .footer-main {
            background-color: #1c1917;
            color: #d6d3d1;
            padding: 4.5rem 0 2rem;
            border-top: 4px solid var(--brand-orange-primary);
        }
        .footer-main a {
            color: #a8a29e;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .footer-main a:hover {
            color: var(--brand-orange-light);
        }
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            margin-top: 3.5rem;
            padding-top: 2rem;
            font-size: 0.85rem;
        }

        /* Floating WhatsApp Button */
        .floating-wa-btn {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background: var(--brand-green-primary);
            color: #ffffff;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: 0 10px 25px rgba(21, 128, 61, 0.38);
            z-index: 999;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .floating-wa-btn:hover {
            transform: scale(1.1) translateY(-3px);
            color: #ffffff;
            background: var(--brand-green-deep);
        }

        @media (max-width: 991.98px) {
            .hero-section {
                padding-top: 3.5rem;
                padding-bottom: 3.5rem;
                text-align: center;
            }
            .hero-title { font-size: 2.1rem; line-height: 1.25; }
            .hero-section .lead { font-size: 1rem; padding-right: 0 !important; }
            .hero-section .btn { width: 100%; justify-content: center; padding: 0.85rem 1.25rem; }
            .stats-strip { margin-top: 2rem; padding: 1.25rem 1rem; }
            .stat-item { border-right: none; padding: 0.5rem 0.25rem; }
            .stat-number { font-size: 1.75rem; }
            .section-padding { padding: 3.5rem 0; }
            .section-title { font-size: 1.75rem; }
            .section-subtitle { font-size: 0.95rem; }
            .vision-card { padding: 1.75rem 1.25rem; border-radius: 1.25rem; }
            .ppdb-section { padding: 3.5rem 0; }
            .ppdb-card { border-radius: 1.25rem; }
            .ppdb-card-header { padding: 1.25rem; }
            .ppdb-card .card-body { padding: 1.5rem 1.25rem; }
            .btn-submit-ppdb { width: 100% !important; padding: 0.72rem 1.25rem !important; font-size: 0.95rem !important; }
            .floating-wa-btn { bottom: 18px; right: 18px; width: 50px; height: 50px; font-size: 24px; }
        }
    </style>
</head>
<body id="page-top">

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top" id="mainNav">
        <div class="container px-4">
            <a class="navbar-brand d-flex align-items-center" href="#page-top">
                <img src="{{ asset('img/logo_taud.png') }}" alt="Logo TAUD Al Futuh" width="46" height="46" class="me-2 rounded-circle border border-2 shadow-sm" style="object-fit: contain; border-color: var(--brand-orange-border) !important;">
                <div>
                    <span class="font-heading fw-bold d-block lh-1 fs-4" style="color: var(--brand-orange-primary);">TAUD AL FUTUH</span>
                    <span class="text-success text-uppercase fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.08em;">Tahfidz Anak Usia Dini</span>
                </div>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi-list fs-2" style="color: var(--brand-orange-primary);"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto my-3 my-lg-0 align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="#page-top">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#profil">Profil & Visi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#keunggulan">Keunggulan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#berita">Kabar Sekolah</a></li>
                    <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link text-success" href="{{ route('home') }}"><i class="bi-grid me-1"></i>Jenjang</a></li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="btn btn-brand-green py-2 px-3 fs-6 d-inline-flex align-items-center gap-2" href="#ppdb">
                            <i class="bi-pencil-square"></i>
                            <span>Daftar PPDB</span>
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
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
                            <a class="btn btn-brand-primary py-2 px-3 fs-6 d-inline-flex align-items-center gap-2" href="{{ $navDashboardUrl }}">
                                <i class="bi-speedometer2"></i>
                                <span>Dashboard</span>
                            </a>
                        @else
                            <a class="btn btn-brand-outline py-2 px-3 fs-6 d-inline-flex align-items-center gap-2" href="{{ route('login') }}">
                                <i class="bi-person"></i>
                                <span>Portal Masuk</span>
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section" id="hero">
        <div class="container px-4">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7 text-center text-lg-start">
                    <div class="hero-badge-pill mb-3">
                        <i class="bi-stars text-success fs-6"></i>
                        <span>Penerimaan Santri Baru TAUD Al Futuh 2027/2028 Dibuka</span>
                    </div>

                    <h1 class="hero-title">
                        <span class="title-flat-orange">Tahfidz</span>
                        <span class="title-flat-amber">Anak Usia Dini</span> <br>
                        <span class="title-flat-green">Berakhlak Qur'ani</span>
                        <span class="title-flat-muted">&amp;</span>
                        <span class="title-flat-teal">Ceria.</span>
                    </h1>

                    <p class="lead text-secondary mb-4 pe-lg-4 fs-5">
                        TAUD Al Futuh hadir membina kecintaan anak terhadap Al-Qur'an sejak usia dini melalui metode talaqqi yang menyenangkan, pembiasaan adab Nabawi, serta stimulasi tumbuh kembang fitrah anak.
                    </p>

                    <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center justify-content-lg-start gap-3 mb-5">
                        <a class="btn btn-brand-primary btn-lg d-inline-flex align-items-center gap-2" href="#ppdb">
                            <i class="bi-journal-check fs-5"></i>
                            <span>Formulir PPDB Online</span>
                        </a>
                        <a class="btn btn-brand-outline btn-lg d-inline-flex align-items-center gap-2" href="#keunggulan">
                            <i class="bi-compass fs-5 text-success"></i>
                            <span>Jelajahi Program</span>
                        </a>
                    </div>

                    <!-- Highlight Badges Strip -->
                    <div class="pt-3 border-top d-flex flex-wrap gap-4 justify-content-center justify-content-lg-start text-muted small fw-semibold" style="border-color: var(--brand-orange-border) !important;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi-book-half text-success fs-5"></i>
                            <span>Fokus Hafalan Juz 'Amma</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi-heart text-warning fs-5"></i>
                            <span>Pembiasaan Adab & Doa Harian</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi-emoji-smile text-success fs-5"></i>
                            <span>Suasana Belajar Ramah Anak</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 d-none d-lg-block">
                    <div class="hero-showcase-box text-center">
                        <!-- Floating Badge 1 -->
                        <div class="floating-badge floating-badge-1">
                            <div class="clean-icon-box icon-box-orange" style="width: 42px; height: 42px; font-size: 1.2rem;">
                                <i class="bi-book"></i>
                            </div>
                            <div class="text-start">
                                <small class="text-muted d-block" style="font-size: 0.72rem;">Program Inti</small>
                                <strong class="text-dark small">Tahfidz Talaqqi & Muraja'ah</strong>
                            </div>
                        </div>

                        <!-- Main Showcase Card -->
                        <div class="hero-main-card">
                            <div class="p-3 mb-3">
                                <img src="{{ asset('img/logo_taud.png') }}" class="hero-logo-img" alt="Logo TAUD Al Futuh">
                            </div>
                            <h4 class="font-heading fw-bold mb-1" style="color: var(--brand-orange-deep);">TAUD AL FUTUH</h4>
                            <p class="text-muted small mb-3">Mencetak Generasi Hafizh Qur'ani Sejak Usia Dini</p>
                            <div class="d-inline-flex align-items-center gap-2 py-1 px-3 rounded-pill small fw-bold" style="background: var(--brand-green-subtle); border: 1px solid var(--brand-green-border); color: var(--brand-green-primary);">
                                <i class="bi-geo-alt text-danger"></i> Semin, Gunungkidul
                            </div>
                        </div>

                        <!-- Floating Badge 2 -->
                        <div class="floating-badge floating-badge-2">
                            <div class="clean-icon-box icon-box-emerald" style="width: 42px; height: 42px; font-size: 1.2rem;">
                                <i class="bi-award"></i>
                            </div>
                            <div class="text-start">
                                <small class="text-muted d-block" style="font-size: 0.72rem;">Karakter</small>
                                <strong class="text-dark small">Adab, Akhlak & Kemandirian</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Ribbon -->
            <div class="stats-strip mt-5">
                <div class="row g-4 text-center">
                    <div class="col-6 col-md-3 stat-item">
                        <div class="stat-number">Juz 30</div>
                        <div class="text-muted small fw-semibold mt-1">Target Hafalan Bertahap</div>
                    </div>
                    <div class="col-6 col-md-3 stat-item">
                        <div class="stat-number" style="color: var(--brand-green-primary);">100%</div>
                        <div class="text-muted small fw-semibold mt-1">Pembimbing Qur'ani</div>
                    </div>
                    <div class="col-6 col-md-3 stat-item">
                        <div class="stat-number">Talaqqi</div>
                        <div class="text-muted small fw-semibold mt-1">Metode Ramah Anak</div>
                    </div>
                    <div class="col-6 col-md-3 stat-item">
                        <div class="stat-number" style="color: var(--brand-green-primary);">Terpadu</div>
                        <div class="text-muted small fw-semibold mt-1">Sinergi Rumah & Sekolah</div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Profil & Visi Misi Section -->
    <section class="section-padding" style="background-color: #fff7ed;" id="profil">
        <div class="container px-4">
            <div class="text-center mb-5">
                <span class="section-tag"><i class="bi-info-circle"></i> Mengenal Lebih Dekat</span>
                <h2 class="section-title">Profil & Visi Misi TAUD Al Futuh</h2>
                <p class="section-subtitle">Menanamkan benih kecintaan Al-Qur'an dan akhlak mulia pada masa keemasan anak usia dini.</p>
            </div>

            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5">
                    <div class="vision-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="bg-white rounded-circle p-2 d-flex" style="width: 50px; height: 50px; align-items: center; justify-content: center;">
                                    <i class="bi-award fs-3 text-success"></i>
                                </div>
                                <div>
                                    <span class="text-uppercase fw-bold small" style="letter-spacing: 0.05em; color: #bbf7d0;">Cita-Cita Luhur</span>
                                    <h4 class="text-white fw-bold mb-0">Visi TAUD Al Futuh</h4>
                                </div>
                            </div>
                            <blockquote class="fs-5 fw-semibold lh-base mb-4" style="color: #ffedd5;">
                                "Mewujudkan Generasi Usia Dini yang Cinta Al-Qur'an, Berakhlakul Karimah, Cerdas, dan Mandiri."
                            </blockquote>
                        </div>
                        <div class="pt-4 border-top border-white border-opacity-25 small text-white-50">
                            <i class="bi-quote fs-4 me-1" style="color: #86efac;"></i> Pembinaan fitrah anak sesuai tuntunan Al-Qur'an dan Sunnah Rasulullah Shallallahu 'alaihi wa sallam.
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4 p-md-5 bg-white">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="clean-icon-box icon-box-orange" style="width: 48px; height: 48px; font-size: 1.4rem;">
                                <i class="bi-bullseye"></i>
                            </div>
                            <h4 class="fw-bold mb-0">Misi Utama TAUD Al Futuh</h4>
                        </div>

                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex gap-3 align-items-start p-3 rounded-3" style="background-color: #fffaf5; border-left: 4px solid #ea580c;">
                                <span class="step-badge mt-1">1</span>
                                <div>
                                    <strong class="text-dark d-block mb-1">Pembinaan Hafalan Al-Qur'an Sejak Dini</strong>
                                    <span class="text-muted small">Membimbing anak menghafal Al-Qur'an dengan metode talaqqi, muraja'ah rutin, dan tajwid dasar yang menyenangkan tanpa paksaan.</span>
                                </div>
                            </div>
                            <div class="d-flex gap-3 align-items-start p-3 rounded-3" style="background-color: #f0fdf4; border-left: 4px solid #15803d;">
                                <span class="step-badge mt-1" style="background: #15803d;">2</span>
                                <div>
                                    <strong class="text-dark d-block mb-1">Penanaman Aqidah & Adab Nabawi</strong>
                                    <span class="text-muted small">Membiasakan adab kepada orang tua, guru, dan teman, praktik sholat, serta hafalan doa harian dan hadits-hadits pendek.</span>
                                </div>
                            </div>
                            <div class="d-flex gap-3 align-items-start p-3 rounded-3" style="background-color: #fffaf5; border-left: 4px solid #d97706;">
                                <span class="step-badge mt-1" style="background: #d97706;">3</span>
                                <div>
                                    <strong class="text-dark d-block mb-1">Pengembangan Motorik & Kreativitas Anak</strong>
                                    <span class="text-muted small">Menyelenggarakan kegiatan bermain edukatif, seni, dan eksplorasi alam untuk melatih fokus, kemandirian, dan keterampilan motorik.</span>
                                </div>
                            </div>
                            <div class="d-flex gap-3 align-items-start p-3 rounded-3" style="background-color: #f0fdf4; border-left: 4px solid #0d9488;">
                                <span class="step-badge mt-1" style="background: #0d9488;">4</span>
                                <div>
                                    <strong class="text-dark d-block mb-1">Kolaborasi Aktif Bersama Orang Tua</strong>
                                    <span class="text-muted small">Menyelaraskan pembiasaan muraja'ah dan adab di sekolah maupun di rumah melalui komunikasi rutin antara ustadzah dan wali santri.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan Section -->
    <section class="section-padding bg-white" id="keunggulan">
        <div class="container px-4">
            <div class="text-center mb-5">
                <span class="section-tag"><i class="bi-star"></i> Kenapa Memilih Kami?</span>
                <h2 class="section-title">Program Unggulan TAUD Al Futuh</h2>
                <p class="section-subtitle">Pendekatan pendidikan tahfidz terpadu yang menjaga keceriaan anak usia dini sekaligus menguatkan pondasi Al-Qur'an.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="clean-feature-card">
                        <div class="clean-icon-box icon-box-orange mb-4">
                            <i class="bi-book-half"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Tahfidz Metode Talaqqi</h5>
                        <p class="text-muted small mb-0">Bimbingan langsung (talaqqi) ayat demi ayat dengan makhraj yang baik, pengulangan terstruktur, dan suasana hati yang gembira.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="clean-feature-card">
                        <div class="clean-icon-box icon-box-emerald mb-4">
                            <i class="bi-heart"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Adab & Akhlak Islami</h5>
                        <p class="text-muted small mb-0">Pembiasaan adab makan, berbicara santun, mencintai masjid, berbagi dengan teman, serta penghafalan hadits & doa harian.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="clean-feature-card">
                        <div class="clean-icon-box icon-box-amber mb-4">
                            <i class="bi-puzzle"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Belajar Sambil Bermain</h5>
                        <p class="text-muted small mb-0">Stimulasi kognitif, motorik halus dan kasar, serta kreativitas seni yang seimbang agar anak betah dan antusias di kelas.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="clean-feature-card">
                        <div class="clean-icon-box icon-box-teal mb-4">
                            <i class="bi-translate"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Kosakata Arab & Sirah</h5>
                        <p class="text-muted small mb-0">Pengenalan mufradat bahasa Arab dasar serta kisah teladan Nabi dan para sahabat untuk menumbuhkan karakter mulia.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="clean-feature-card">
                        <div class="clean-icon-box icon-box-orange mb-4">
                            <i class="bi-journal-check"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Laporan Capaian Berkala</h5>
                        <p class="text-muted small mb-0">Catatan perkembangan hafalan dan karakter anak dilaporkan secara berkala kepada orang tua untuk muraja'ah di rumah.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="clean-feature-card">
                        <div class="clean-icon-box icon-box-emerald mb-4">
                            <i class="bi-tree"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Lingkungan Nyaman & Aman</h5>
                        <p class="text-muted small mb-0">Ruang belajar kondusif, area bermain ramah anak, dan pendampingan penuh kasih sayang dari para ustadzah.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kabar Sekolah (Berita) Section -->
    <section class="section-padding" style="background-color: #fffaf5;" id="berita">
        <div class="container px-4">
            <div class="text-center mb-5">
                <span class="section-tag"><i class="bi-newspaper"></i> Dokumentasi & Pengumuman</span>
                <h2 class="section-title">Kabar Terbaru Al Futuh</h2>
                <p class="section-subtitle">Ikuti dokumentasi kegiatan santri, agenda parenting, serta pengumuman resmi lembaga.</p>
            </div>

            <div class="row g-4 justify-content-center">
                @forelse($beritaTerbaru as $berita)
                    <div class="col-md-6 col-lg-4">
                        <div class="clean-news-card">
                            <div class="news-img-box">
                                @if($berita->gambar)
                                    <img src="{{ asset('storage/' . ($beritaFolder ?? 'berita') . '/' . $berita->gambar) }}" alt="{{ $berita->judul }}">
                                @else
                                    <img src="https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=700&q=80" alt="Placeholder Berita">
                                @endif
                                <span class="news-date-badge">
                                    <i class="bi-calendar3 me-1 text-warning"></i> {{ \Carbon\Carbon::parse($berita->created_at)->translatedFormat('d F Y') }}
                                </span>
                            </div>
                            <div class="card-body p-4 d-flex flex-column justify-content-between">
                                <div>
                                    <h5 class="fw-bold text-dark mb-2 lh-base">{{ $berita->judul }}</h5>
                                    <p class="text-muted small mb-4">
                                        {{ Str::limit(strip_tags($berita->konten), 95, '...') }}
                                    </p>
                                </div>
                                <button type="button" class="btn btn-outline-success btn-sm rounded-pill fw-semibold py-2 w-100" data-bs-toggle="modal" data-bs-target="#beritaModal{{ $berita->id }}">
                                    Baca Selengkapnya <i class="bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Detail Berita -->
                    <div class="modal fade" id="beritaModal{{ $berita->id }}" tabindex="-1" aria-labelledby="beritaModalLabel{{ $berita->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 1.5rem;">
                                <div class="modal-header border-0 pb-0 pt-4 px-4">
                                    <div>
                                        <span class="badge bg-warning-subtle text-dark mb-2 px-3 py-1 rounded-pill fw-bold">Kabar Sekolah</span>
                                        <h4 class="modal-title fw-bold text-dark" id="beritaModalLabel{{ $berita->id }}">{{ $berita->judul }}</h4>
                                        <div class="small text-muted mt-1">
                                            <i class="bi-clock me-1"></i> {{ \Carbon\Carbon::parse($berita->created_at)->translatedFormat('l, d F Y') }}
                                        </div>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                    @if($berita->gambar)
                                        <img src="{{ asset('storage/' . ($beritaFolder ?? 'berita') . '/' . $berita->gambar) }}" class="w-100 rounded-4 shadow-sm mb-4" style="max-height: 420px; object-fit: cover;" alt="{{ $berita->judul }}">
                                    @endif
                                    <div class="text-secondary lh-lg" style="white-space: pre-line; font-size: 1rem;">
                                        {!! $berita->konten !!}
                                    </div>
                                </div>
                                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="bg-white p-5 rounded-4 border shadow-sm d-inline-block">
                            <i class="bi-journal-x display-4 text-muted opacity-50 mb-3 d-block"></i>
                            <h5 class="fw-bold text-dark">Belum Ada Kabar Terbaru</h5>
                            <p class="text-muted small mb-0">Informasi dan dokumentasi kegiatan terbaru TAUD Al Futuh akan segera dipublikasikan di sini.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($beritaTerbaru->count() >= 3)
                <div class="text-center mt-5">
                    <a href="{{ route('taud.berita.semua') }}" class="btn btn-brand-primary py-3 px-5 fw-bold shadow">
                        Lihat Seluruh Arsip Berita <i class="bi-arrow-right ms-2"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section-padding bg-white" id="faq">
        <div class="container px-4">
            <div class="text-center mb-5">
                <span class="section-tag"><i class="bi-question-circle"></i> Pusat Informasi</span>
                <h2 class="section-title">Pertanyaan Sering Diajukan (FAQ)</h2>
                <p class="section-subtitle">Informasi seputar pendaftaran santri baru, metode belajar tahfidz, dan kegiatan di TAUD Al Futuh.</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion faq-accordion" id="accordionFAQ">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHead1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqCol1" aria-expanded="true" aria-controls="faqCol1">
                                    Berapa usia anak yang dapat mendaftar di TAUD Al Futuh?
                                </button>
                            </h2>
                            <div id="faqCol1" class="accordion-collapse collapse show" aria-labelledby="faqHead1" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    TAUD Al Futuh menerima santri usia dini mulai dari <strong>usia 3 hingga 6 tahun</strong> yang akan dikelompokkan sesuai usia dan kesiapan belajar anak.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHead2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCol2" aria-expanded="false" aria-controls="faqCol2">
                                    Apakah anak harus sudah bisa membaca sebelum masuk TAUD?
                                </button>
                            </h2>
                            <div id="faqCol2" class="accordion-collapse collapse" aria-labelledby="faqHead2" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    Tidak harus. Pembelajaran tahfidz di TAUD Al Futuh menggunakan metode <strong>talaqqi (mendengar dan menirukan langsung)</strong> sehingga sangat ramah bagi anak yang belum bisa membaca maupun menulis.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHead3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCol3" aria-expanded="false" aria-controls="faqCol3">
                                    Apakah ada kegiatan bermain selain menghafal Al-Qur'an?
                                </button>
                            </h2>
                            <div id="faqCol3" class="accordion-collapse collapse" aria-labelledby="faqHead3" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    Tentu. Kegiatan disusun seimbang antara tahfidz, pembiasaan adab, doa harian, permainan edukatif, motorik, serta kreativitas seni agar anak tetap ceria.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHead4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCol4" aria-expanded="false" aria-controls="faqCol4">
                                    Apa saja dokumen yang perlu disiapkan untuk pendaftaran?
                                </button>
                            </h2>
                            <div id="faqCol4" class="accordion-collapse collapse" aria-labelledby="faqHead4" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    Cukup siapkan foto/scan yang jelas dari <strong>Pas Foto Anak</strong>, <strong>Kartu Keluarga (KK)</strong>, dan <strong>Akta Kelahiran</strong> dalam format JPG, PNG, atau PDF.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PPDB Section -->
    <section class="ppdb-section" id="ppdb">
        <div class="container px-4">
            <div class="text-center mb-5">
                <span class="badge bg-success text-white px-3 py-2 rounded-pill fw-bold mb-3">
                    <i class="bi-pencil-square me-1"></i> Pendaftaran Online 2027/2028
                </span>
                <h2 class="display-5 fw-bold text-white mb-2">Formulir PPDB Online TAUD Al Futuh</h2>
                <p class="text-white-50 mx-auto fs-6" style="max-width: 620px;">Silakan lengkapi formulir di bawah ini dengan data yang valid untuk pendaftaran santri baru TAUD Al Futuh.</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    @if(session('error'))
                        <div class="alert alert-danger bg-white text-danger border-0 shadow-lg p-4 mb-4 rounded-4">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bi-exclamation-octagon fs-5"></i>
                                <strong>Pendaftaran Tidak Dapat Diproses</strong>
                            </div>
                            <p class="mb-0 small">{{ session('error') }}</p>
                        </div>
                    @endif

                    @if(session('success'))
                        @php $receipt = session('ppdb_receipt'); @endphp
                        <div class="alert alert-success bg-white text-dark border-0 shadow-lg p-4 mb-4 rounded-4" style="border-top: 5px solid #ea580c !important;">
                            <div class="text-center mb-3">
                                <i class="bi-check-circle-fill display-5 text-success mb-2 d-block"></i>
                                <h4 class="fw-bold text-success mb-1">Pendaftaran PPDB TAUD Berhasil Terkirim</h4>
                                <p class="mb-0 text-muted small">{{ session('success') }}</p>
                            </div>

                            @if($receipt)
                                <div class="p-3 rounded-3 mb-3" style="background-color: #fff7ed; border: 1px solid #fed7aa;">
                                    <div class="row g-2 small">
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block">Nomor Pendaftaran</span>
                                            <strong class="fs-6" style="color: #9a3412;">{{ $receipt['no_pendaftaran'] }}</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block">Status Pendaftaran</span>
                                            <span class="badge bg-warning text-dark">{{ $receipt['status'] }}</span>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block">Jenjang Tujuan</span>
                                            <strong>{{ $receipt['jenjang'] }}</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block">Nama Calon Santri</span>
                                            <strong>{{ $receipt['nama_lengkap'] }}</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block">Nama Orang Tua / Wali</span>
                                            <strong>{{ $receipt['nama_ortu'] }}</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted d-block">Waktu Pendaftaran</span>
                                            <strong>{{ $receipt['tanggal'] }}</strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="small text-muted mb-3">
                                    <strong class="text-dark">Informasi selanjutnya:</strong> Simpan nomor pendaftaran di atas. Tim panitia PPDB TAUD Al Futuh akan memverifikasi berkas Anda dan menghubungi melalui WhatsApp atau email yang didaftarkan.
                                </div>

                                <div class="d-flex flex-wrap justify-content-center gap-2">
                                    <a href="https://wa.me/6285864480331?text={{ urlencode("Assalamu'alaikum Panitia PPDB TAUD Al Futuh. Saya telah mendaftar dengan Nomor: {$receipt['no_pendaftaran']} atas nama {$receipt['nama_lengkap']}. Mohon informasi tahap selanjutnya.") }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="btn btn-success fw-semibold px-4">
                                        <i class="bi-whatsapp me-1"></i> Konfirmasi via WhatsApp
                                    </a>
                                    <a href="{{ route('taud.ppdb.bukti', $receipt['no_pendaftaran']) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success fw-semibold px-4">
                                        <i class="bi-file-earmark-pdf me-1"></i> Cetak Bukti PDF
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if(isset($errors) && $errors->any())
                        <div class="alert alert-danger bg-white text-danger border-0 shadow-lg p-4 mb-4 rounded-4">
                            <div class="d-flex align-items-center gap-2 font-weight-bold mb-2">
                                <i class="bi-exclamation-octagon fs-5"></i>
                                <strong>Mohon periksa kembali isian formulir:</strong>
                            </div>
                            <ul class="mb-0 small ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="ppdb-card">
                        <div class="ppdb-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div>
                                <h4 class="fw-bold text-dark mb-1">Formulir Pendaftaran Santri Baru TAUD</h4>
                                <small class="text-muted">Isi data lengkap sesuai Kartu Keluarga (KK) dan Akta Kelahiran</small>
                            </div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-bold">
                                <i class="bi-shield-lock me-1"></i> Data Terjamin Aman
                            </span>
                        </div>

                        <div class="card-body p-4 p-md-5">
                            <form action="{{ route('taud.ppdb.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <!-- Bagian 1: Data Siswa -->
                                <div class="mb-5">
                                    <div class="d-flex align-items-center gap-2 pb-2 mb-4 border-bottom">
                                        <span class="step-badge">1</span>
                                        <h5 class="fw-bold text-dark mb-0">Data Calon Santri</h5>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label-custom">Nama Lengkap Anak <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" placeholder="Sesuai akta kelahiran" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label-custom">Nama Panggilan <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_panggilan" class="form-control" value="{{ old('nama_panggilan') }}" placeholder="Nama akrab anak" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label-custom">NIK / No. Akta Kelahiran <span class="text-danger">*</span></label>
                                            <input type="text" name="nik_atau_akta" class="form-control" value="{{ old('nik_atau_akta') }}" placeholder="16 digit NIK atau Nomor Registrasi Akta" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label-custom">Jenis Kelamin <span class="text-danger">*</span></label>
                                            <select name="jenis_kelamin" class="form-select" required>
                                                <option value="" disabled selected>-- Pilih Jenis Kelamin --</option>
                                                <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label-custom">Tempat Lahir <span class="text-danger">*</span></label>
                                            <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}" placeholder="Contoh: Gunungkidul" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label-custom">Tanggal Lahir <span class="text-danger">*</span></label>
                                            <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bagian 2: Data Orang Tua -->
                                <div class="mb-5">
                                    <div class="d-flex align-items-center gap-2 pb-2 mb-4 border-bottom">
                                        <span class="step-badge" style="background: var(--brand-green-primary);">2</span>
                                        <h5 class="fw-bold text-dark mb-0">Data Orang Tua / Wali Santri</h5>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label-custom">Nama Lengkap Ayah <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_ayah" class="form-control" value="{{ old('nama_ayah') }}" placeholder="Nama kepala keluarga" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label-custom">Nama Lengkap Ibu <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_ibu" class="form-control" value="{{ old('nama_ibu') }}" placeholder="Nama ibu kandung" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label-custom">Pekerjaan Utama Orang Tua <span class="text-danger">*</span></label>
                                            <input type="text" name="pekerjaan_orang_tua" class="form-control" value="{{ old('pekerjaan_orang_tua') }}" placeholder="Contoh: Wiraswasta, PNS, Petani" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label-custom">Email Aktif (Untuk Akun Portal) <span class="text-danger">*</span></label>
                                            <input type="email" name="email_ortu" class="form-control" value="{{ old('email_ortu') }}" placeholder="contoh@gmail.com" required>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label-custom">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                                            <input type="text" name="no_hp_ortu" class="form-control" value="{{ old('no_hp_ortu') }}" placeholder="Contoh: 081234567890" required>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label-custom">Alamat Domisili Lengkap <span class="text-danger">*</span></label>
                                            <textarea name="alamat_lengkap" class="form-control" rows="3" placeholder="Nama RT/RW, Dusun, Desa/Kalurahan, Kapanewon, Kabupaten" required>{{ old('alamat_lengkap') }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bagian 3: Unggah Dokumen -->
                                <div class="mb-5">
                                    <div class="d-flex align-items-center gap-2 pb-2 mb-4 border-bottom">
                                        <span class="step-badge" style="background: #d97706;">3</span>
                                        <h5 class="fw-bold text-dark mb-0">Unggah Berkas Pendukung</h5>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="p-3 border rounded-3 bg-light text-center h-100">
                                                <div class="clean-icon-box icon-box-orange mx-auto mb-2" style="width: 44px; height: 44px; font-size: 1.25rem;">
                                                    <i class="bi-image"></i>
                                                </div>
                                                <label class="form-label-custom justify-content-center">Pas Foto Anak <span class="text-danger">*</span></label>
                                                <small class="text-muted d-block mb-2" style="font-size: 0.72rem;">Format JPG/PNG, maks 10MB</small>
                                                <input type="file" name="file_foto" class="form-control form-control-sm" accept=".jpg,.jpeg,.png" required>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="p-3 border rounded-3 bg-light text-center h-100">
                                                <div class="clean-icon-box icon-box-emerald mx-auto mb-2" style="width: 44px; height: 44px; font-size: 1.25rem;">
                                                    <i class="bi-file-earmark-person"></i>
                                                </div>
                                                <label class="form-label-custom justify-content-center">Scan / Foto Kartu Keluarga <span class="text-danger">*</span></label>
                                                <small class="text-muted d-block mb-2" style="font-size: 0.72rem;">Format PDF/JPG/PNG, maks 10MB</small>
                                                <input type="file" name="file_kk" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf" required>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="p-3 border rounded-3 bg-light text-center h-100">
                                                <div class="clean-icon-box icon-box-amber mx-auto mb-2" style="width: 44px; height: 44px; font-size: 1.25rem;">
                                                    <i class="bi-file-earmark-text"></i>
                                                </div>
                                                <label class="form-label-custom justify-content-center">Scan / Foto Akta Kelahiran <span class="text-danger">*</span></label>
                                                <small class="text-muted d-block mb-2" style="font-size: 0.72rem;">Format PDF/JPG/PNG, maks 10MB</small>
                                                <input type="file" name="file_akta" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center pt-2">
                                    <button type="submit" class="btn btn-brand-primary btn-submit-ppdb shadow-md d-inline-flex align-items-center justify-content-center gap-2">
                                        <i class="bi-send"></i>
                                        <span>Kirim Pendaftaran Online</span>
                                    </button>
                                    <p class="text-muted small mt-3 mb-0">
                                        <i class="bi-info-circle me-1"></i> Data Anda tersimpan aman pada basis data resmi Lembaga Pendidikan Islam Al Futuh.
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-main">
        <div class="container px-4">
            <div class="row g-4 justify-content-between">
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="{{ asset('img/logo_taud.png') }}" alt="Logo TAUD Al Futuh" width="50" height="50" class="rounded-circle bg-white p-1">
                        <div>
                            <h5 class="text-white fw-bold mb-0 font-heading">TAUD AL FUTUH</h5>
                            <span class="small fw-semibold" style="color: #86efac;">Tahfidz Anak Usia Dini</span>
                        </div>
                    </div>
                    <p class="small text-white-50 mb-3 lh-base">
                        Lembaga Tahfidz Anak Usia Dini yang membina kecintaan Al-Qur'an, adab islami, dan kemandirian anak dengan pendekatan ceria dan ramah anak.
                    </p>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h6 class="text-white fw-bold mb-3 text-uppercase font-heading" style="letter-spacing: 0.05em; font-size: 0.85rem;">Navigasi</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a href="#hero"><i class="bi-chevron-right text-warning me-1"></i> Beranda</a></li>
                        <li><a href="#profil"><i class="bi-chevron-right text-warning me-1"></i> Profil & Visi Misi</a></li>
                        <li><a href="#keunggulan"><i class="bi-chevron-right text-warning me-1"></i> Program Unggulan</a></li>
                        <li><a href="#berita"><i class="bi-chevron-right text-warning me-1"></i> Kabar Sekolah</a></li>
                        <li><a href="#ppdb"><i class="bi-chevron-right text-warning me-1"></i> Pendaftaran Online</a></li>
                        <li><a href="{{ route('home') }}"><i class="bi-chevron-right text-success me-1"></i> Pilih Jenjang</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold mb-3 text-uppercase font-heading" style="letter-spacing: 0.05em; font-size: 0.85rem;">Jam Belajar & Layanan</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0 text-white-50">
                        <li class="d-flex justify-content-between">
                            <span>Senin - Jumat:</span>
                            <strong class="text-white">07.00 - 11.30 WIB</strong>
                        </li>
                        <li class="d-flex justify-content-between text-warning">
                            <span>Sabtu, Ahad & Libur:</span>
                            <strong>Tutup / Libur</strong>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold mb-3 text-uppercase font-heading" style="letter-spacing: 0.05em; font-size: 0.85rem;">Kontak & Lokasi</h6>
                    <div class="small text-white-50 d-flex flex-column gap-2">
                        <div>
                            <i class="bi-geo-alt text-warning me-2"></i>
                            <span>Semin, Kabupaten Gunungkidul, D.I. Yogyakarta 55854</span>
                        </div>
                        <div>
                            <i class="bi-envelope text-warning me-2"></i>
                            <span>admin@sekolahislamalfutuh.com</span>
                        </div>
                        <div>
                            <i class="bi-telephone text-warning me-2"></i>
                            <span>+62 858-6448-0331</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    &copy; {{ date('Y') }} <strong>TAUD Al Futuh</strong>. Seluruh hak cipta dilindungi undang-undang.
                </div>
                <div class="d-flex gap-3 text-white-50">
                    <a href="{{ route('home') }}">Pilih Jenjang</a>
                    <span>&bull;</span>
                    <a href="{{ route('login') }}">Akses Administrator</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6285864480331?text=Halo%20Admin%20TAUD%20Al%20Futuh,%20saya%20ingin%20bertanya%20seputar%20informasi%20dan%20pendaftaran%20TAUD." target="_blank" class="floating-wa-btn" title="Hubungi Panitia via WhatsApp">
        <i class="bi-whatsapp"></i>
    </a>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        window.addEventListener('scroll', function() {
            var navbar = document.getElementById('mainNav');
            if (window.scrollY > 40) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
