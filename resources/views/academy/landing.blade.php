<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Al Futuh Online Academy - Sekolah Islam Al Futuh</title>
    <meta name="description" content="Al Futuh Online Academy: kelas online melalui website dan kelas teleconference terjadwal bersama Sekolah Islam Al Futuh.">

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
            --academy-navy-soft: #eef5fa;
            --academy-navy-border: #cbdcf0;
            --academy-gold: #c98a1c;
            --academy-gold-text: #8a5a08;
            --academy-gold-soft: #fef8eb;

            --surface-canvas: #f8fafc;
            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #475569;
            --border-subtle: #e2e8f0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-body);
            background-color: var(--surface-canvas);
            line-height: 1.6;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, .font-heading {
            font-family: 'Outfit', sans-serif;
            color: var(--text-heading);
            letter-spacing: -0.02em;
        }

        a[href], button, select, input, textarea, label[for] {
            cursor: pointer;
        }
        input[type="text"], input[type="tel"], textarea {
            cursor: text;
        }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 3px solid var(--academy-gold);
            outline-offset: 2px;
        }
        button:disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }

        .top-info-bar {
            background-color: var(--academy-navy-deep);
            color: #e2e8f0;
            font-size: 0.85rem;
        }
        .top-info-bar a {
            color: #ffffff;
            text-decoration: none;
        }
        .top-info-bar a:hover {
            color: #fcd34d;
            text-decoration: underline;
        }

        .academy-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-subtle);
        }
        .academy-navbar .nav-link {
            color: var(--text-body);
            font-weight: 600;
            padding: 0.6rem 0.9rem;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            border-radius: 0.5rem;
        }
        .academy-navbar .nav-link:hover {
            color: var(--academy-navy);
            background-color: var(--academy-navy-soft);
        }
        .navbar-toggler-custom {
            min-height: 44px;
            min-width: 44px;
            border: 1px solid var(--border-subtle);
            border-radius: 0.6rem;
            padding: 0.45rem 0.85rem;
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--academy-navy);
            background-color: #ffffff;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .btn-academy-primary {
            background-color: var(--academy-navy);
            color: #ffffff;
            border: 2px solid var(--academy-navy);
            font-weight: 700;
            border-radius: 0.75rem;
            padding: 0.7rem 1.35rem;
            min-height: 44px;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }
        .btn-academy-primary:hover {
            background-color: var(--academy-navy-deep);
            border-color: var(--academy-navy-deep);
            color: #ffffff;
        }

        .btn-academy-outline {
            background-color: #ffffff;
            color: var(--academy-navy);
            border: 2px solid var(--academy-navy);
            font-weight: 700;
            border-radius: 0.75rem;
            padding: 0.7rem 1.35rem;
            min-height: 44px;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .btn-academy-outline:hover {
            background-color: var(--academy-navy-soft);
            color: var(--academy-navy-deep);
        }

        .academy-hero {
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-subtle);
            padding: 3.5rem 0 4rem;
        }
        .hero-title {
            font-size: clamp(2rem, 3.8vw, 2.95rem);
            font-weight: 800;
            line-height: 1.15;
            color: var(--academy-navy-deep);
        }
        .hero-emblem-frame {
            background-color: var(--academy-navy-deep);
            border-radius: 1.5rem;
            padding: 2rem;
            color: #ffffff;
            box-shadow: 0 18px 40px -12px rgba(15, 59, 92, 0.28);
            border-bottom: 5px solid var(--academy-gold);
        }
        .hero-emblem-img {
            width: 176px;
            height: 176px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #ffffff;
            background-color: #ffffff;
        }

        .section-kelas {
            padding: 4.25rem 0;
            background-color: var(--surface-canvas);
        }
        .filter-btn {
            background-color: #ffffff;
            color: var(--text-body);
            border: 1px solid var(--border-subtle);
            border-radius: 0.65rem;
            padding: 0.55rem 1.05rem;
            min-height: 44px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        .filter-btn:hover {
            border-color: var(--academy-navy);
            color: var(--academy-navy);
        }
        .filter-btn.active {
            background-color: var(--academy-navy);
            border-color: var(--academy-navy);
            color: #ffffff;
        }

        .materi-card {
            background-color: #ffffff;
            border: 1px solid var(--border-subtle);
            border-radius: 1rem;
            padding: 1.5rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: border-color 0.2s ease;
        }
        .materi-card:hover {
            border-color: var(--academy-navy);
        }
        .materi-card-tele {
            border-top: 4px solid var(--academy-gold);
        }
        .materi-card-web {
            border-top: 4px solid var(--academy-navy);
        }

        .section-alur {
            padding: 4.25rem 0;
            background-color: #ffffff;
            border-top: 1px solid var(--border-subtle);
            border-bottom: 1px solid var(--border-subtle);
        }
        .alur-step {
            display: flex;
            gap: 1.15rem;
            align-items: flex-start;
            padding: 1.15rem 0;
            border-bottom: 1px solid var(--border-subtle);
        }
        .alur-step:last-child {
            border-bottom: none;
        }
        .alur-num {
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 0.65rem;
            background-color: var(--academy-navy);
            color: #ffffff;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .section-daftar {
            padding: 4.25rem 0;
            background-color: var(--academy-navy-deep);
            color: #e2e8f0;
        }
        .section-daftar h2, .section-daftar h3 {
            color: #ffffff;
        }
        .form-card {
            background-color: #ffffff;
            color: var(--text-body);
            border-radius: 1.25rem;
            padding: 2rem;
        }
        .form-card .form-control, .form-card .form-select {
            min-height: 44px;
            border-radius: 0.65rem;
            border-color: #cbd5e1;
        }

        .academy-footer {
            background-color: #071928;
            color: #cbd5e1;
            padding: 2.25rem 0;
            font-size: 0.88rem;
            border-top: 4px solid var(--academy-gold);
        }
        .academy-footer a {
            color: #e2e8f0;
            text-decoration: none;
        }
        .academy-footer a:hover {
            color: #fcd34d;
            text-decoration: underline;
        }

        @media (max-width: 991.98px) {
            .academy-hero {
                padding: 2.5rem 0 3rem;
            }
            .section-kelas, .section-alur, .section-daftar {
                padding: 3rem 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
    </style>
</head>
<body>
    <div class="top-info-bar py-2 d-none d-md-block">
        <div class="container px-4 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi-geo-alt me-1" aria-hidden="true"></i> Semin, Gunungkidul, D.I. Yogyakarta</span>
                <span><i class="bi-mortarboard me-1" aria-hidden="true"></i> Bagian dari Sekolah Islam Al Futuh</span>
            </div>
            <div>
                <a href="https://wa.me/6285864480331" target="_blank" rel="noopener noreferrer">
                    <i class="bi-whatsapp me-1" aria-hidden="true"></i> Hubungi Admin Academy
                </a>
            </div>
        </div>
    </div>

    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg academy-navbar py-2" aria-label="Navigasi Al Futuh Online Academy">
            <div class="container px-4">
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('academy.home') }}">
                    <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Logo Al Futuh Online Academy" width="44" height="44" class="rounded-circle border" style="object-fit: cover;">
                    <div>
                        <span class="font-heading fw-bold d-block lh-1 fs-5" style="color: var(--academy-navy-deep);">AL FUTUH ACADEMY</span>
                        <span class="text-muted fw-semibold d-block" style="font-size: 0.72rem;">Kelas Website &amp; Teleconference</span>
                    </div>
                </a>

                <button class="navbar-toggler navbar-toggler-custom d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#academyNavMenu" aria-controls="academyNavMenu" aria-expanded="false" aria-label="Buka menu navigasi">
                    <i class="bi-list fs-5" aria-hidden="true"></i>
                    <span>Menu</span>
                </button>

                <div class="collapse navbar-collapse" id="academyNavMenu">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 mt-3 mt-lg-0">
                        <li class="nav-item"><a class="nav-link" href="#kelas-online">Kelas &amp; Materi</a></li>
                        <li class="nav-item"><a class="nav-link" href="#alur-belajar">Alur Belajar</a></li>
                        <li class="nav-item"><a class="nav-link" href="#daftar-minat">Konsultasi</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">
                                <i class="bi-grid me-1" aria-hidden="true"></i> Pilih Jenjang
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
                                <a class="btn btn-academy-primary btn-sm d-inline-flex align-items-center gap-2" href="{{ $navDashboardUrl }}">
                                    <i class="bi-speedometer2" aria-hidden="true"></i>
                                    <span>Dashboard</span>
                                </a>
                            @else
                                <a class="btn btn-academy-outline btn-sm d-inline-flex align-items-center gap-2" href="{{ route('login') }}">
                                    <i class="bi-person" aria-hidden="true"></i>
                                    <span>Portal Masuk</span>
                                </a>
                            @endauth
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <!-- Hero -->
        <section class="academy-hero">
            <div class="container px-4">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-7">
                        <h1 class="hero-title mb-3">
                            Kelas Daring Terstruktur Melalui Website &amp; Teleconference
                        </h1>
                        <p class="fs-5 text-muted mb-4" style="max-width: 610px;">
                            Ikuti pelajaran bertahap mulai dari video materi, bacaan PDF, latihan quiz per bab, hingga ujian akhir ber-sertifikat PDF, maupun kelas tatap muka daring secara langsung bersama pengajar Sekolah Islam Al Futuh.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="#kelas-online" class="btn btn-academy-primary d-inline-flex align-items-center gap-2">
                                <span>Lihat Kelas &amp; Materi</span>
                            </a>
                            <a href="#daftar-minat" class="btn btn-academy-outline d-inline-flex align-items-center gap-2">
                                <span>Tanya Admin Academy</span>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="hero-emblem-frame text-center">
                            <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Lambang resmi Al Futuh Online Academy" width="176" height="176" fetchpriority="high" class="hero-emblem-img mb-3 shadow">
                            <h2 class="h4 fw-bold text-white mb-1">Al Futuh Online Academy</h2>
                            <p class="small mb-3" style="color: #cbd5e1;">Sekolah Islam Al Futuh</p>
                            <div class="pt-3 border-top border-secondary text-start small" style="color: #e2e8f0;">
                                <div class="mb-2"><i class="bi-laptop me-2" style="color: #fcd34d;" aria-hidden="true"></i> Kelas Website: Video YouTube, PDF, Quiz &amp; Sertifikat</div>
                                <div class="mb-2"><i class="bi-camera-video me-2" style="color: #fcd34d;" aria-hidden="true"></i> Kelas Teleconference: Sesi Live Terjadwal</div>
                                <div><i class="bi-calendar-check me-2" style="color: #fcd34d;" aria-hidden="true"></i> Materi dibuka sesuai jadwal resmi pengajar</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Daftar Kelas & Materi Publik -->
        <section class="section-kelas" id="kelas-online">
            <div class="container px-4">
                <div class="row align-items-end mb-4 gy-3">
                    <div class="col-lg-7">
                        <h2 class="fw-bold mb-2">Jenjang Kelas &amp; Materi Pembelajaran</h2>
                        <p class="text-muted mb-0">
                            Materi yang sudah melewati jadwal pembukaan dapat langsung dipelajari melalui website atau diikuti via tautan teleconference.
                        </p>
                    </div>
                    <div class="col-lg-5">
                        <div class="d-flex flex-wrap justify-content-lg-end gap-2" role="group" aria-label="Filter tipe kelas">
                            <button type="button" class="filter-btn active" data-filter="all" aria-pressed="true">Semua Kelas</button>
                            <button type="button" class="filter-btn" data-filter="website" aria-pressed="false">Kelas Website</button>
                            <button type="button" class="filter-btn" data-filter="teleconference" aria-pressed="false">Teleconference</button>
                        </div>
                    </div>
                </div>

                @php $adaMateri = $jenjangList->sum(fn($j) => $j->materi->count()) > 0; @endphp

                @if(!$adaMateri)
                    <div class="p-5 bg-white border rounded-4 text-center">
                        <i class="bi-journal-bookmark fs-1 text-muted d-block mb-2" aria-hidden="true"></i>
                        <h3 class="h5 fw-bold mb-1">Materi Pembelajaran Belum Dipublikasikan</h3>
                        <p class="text-muted small mb-0">Admin sedang menyiapkan jenjang kelas dan jadwal materi. Silakan hubungi admin melalui formulir konsultasi di bawah untuk informasi kelas terbaru.</p>
                    </div>
                @else
                    <div id="filterEmptyState" class="alert alert-light border text-center py-4 d-none" role="status">
                        <p class="fw-semibold mb-2">Tidak ada kelas pada tipe yang dipilih.</p>
                        <button type="button" class="btn btn-sm btn-academy-outline" id="btnResetTipeFilter">Tampilkan Semua Kelas</button>
                    </div>

                    @foreach($jenjangList as $jenjang)
                        @if($jenjang->materi->isNotEmpty())
                            <div class="jenjang-group mb-5">
                                <div class="d-flex flex-wrap align-items-baseline justify-content-between border-bottom pb-2 mb-3">
                                    <div>
                                        <h3 class="h4 fw-bold mb-0" style="color: var(--academy-navy-deep);">{{ $jenjang->nama_jenjang }}</h3>
                                        @if($jenjang->deskripsi)
                                            <p class="text-muted small mb-0 mt-1">{{ $jenjang->deskripsi }}</p>
                                        @endif
                                    </div>
                                    <span class="small fw-semibold text-muted">{{ $jenjang->materi->count() }} Materi</span>
                                </div>

                                <div class="row g-4">
                                    @foreach($jenjang->materi as $m)
                                        @php $terbuka = $m->isTerbukaPublik(); @endphp
                                        <div class="col-md-6 col-lg-4 materi-card-col" data-tipe="{{ $m->tipe_kelas }}">
                                            <div class="materi-card {{ $m->tipe_kelas === 'teleconference' ? 'materi-card-tele' : 'materi-card-web' }}">
                                                <div>
                                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                                        @if($m->tipe_kelas === 'teleconference')
                                                            <span class="badge" style="background-color: var(--academy-gold-soft); color: var(--academy-gold-text);">
                                                                <i class="bi-camera-video me-1" aria-hidden="true"></i> Teleconference
                                                            </span>
                                                        @else
                                                            <span class="badge" style="background-color: var(--academy-navy-soft); color: var(--academy-navy);">
                                                                <i class="bi-laptop me-1" aria-hidden="true"></i> Kelas Website
                                                            </span>
                                                        @endif

                                                        @if($terbuka)
                                                            <span class="badge bg-success-subtle text-success">Terbuka</span>
                                                        @else
                                                            <span class="badge bg-warning-subtle text-warning-emphasis">Terjadwal</span>
                                                        @endif
                                                    </div>

                                                    <h4 class="h5 fw-bold mb-2">{{ $m->judul }}</h4>
                                                    <p class="text-muted small mb-3">
                                                        {{ $m->deskripsi ? Str::limit($m->deskripsi, 120) : 'Materi pembelajaran terstruktur Al Futuh Online Academy.' }}
                                                    </p>

                                                    <div class="small text-muted mb-3">
                                                        @if($m->tipe_kelas === 'website')
                                                            <div><i class="bi-book me-1" aria-hidden="true"></i> {{ $m->bab_count }} Bab Pelajaran + Quiz &amp; Sertifikat</div>
                                                        @else
                                                            <div><i class="bi-calendar-event me-1" aria-hidden="true"></i>
                                                                {{ $m->jadwal_teleconference ? $m->jadwal_teleconference->translatedFormat('d M Y, H:i') . ' WIB' : 'Jadwal menyusul' }}
                                                            </div>
                                                        @endif
                                                        @if(!$terbuka && $m->jadwal_buka_at)
                                                            <div class="text-warning-emphasis fw-semibold mt-1">
                                                                <i class="bi-clock me-1" aria-hidden="true"></i> Dibuka: {{ $m->jadwal_buka_at->translatedFormat('d M Y, H:i') }} WIB
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>

                                                @if($terbuka)
                                                    @if($m->tipe_kelas === 'teleconference' && $m->link_teleconference)
                                                        <a href="{{ $m->link_teleconference }}" target="_blank" rel="noopener noreferrer" class="btn btn-academy-primary w-100 d-inline-flex align-items-center justify-content-center gap-2">
                                                            <i class="bi-camera-video" aria-hidden="true"></i>
                                                            <span>Gabung Teleconference</span>
                                                        </a>
                                                    @else
                                                        <a href="{{ route('academy.belajar', $m->id) }}" class="btn btn-academy-primary w-100 d-inline-flex align-items-center justify-content-center gap-2">
                                                            <i class="bi-play-circle" aria-hidden="true"></i>
                                                            <span>Mulai Belajar</span>
                                                        </a>
                                                    @endif
                                                @else
                                                    <button type="button" class="btn btn-light border w-100" disabled>
                                                        <i class="bi-lock me-1" aria-hidden="true"></i> Belum Dibuka
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>
        </section>

        <!-- Alur Pembelajaran -->
        <section class="section-alur" id="alur-belajar">
            <div class="container px-4">
                <div class="row gy-4 align-items-start">
                    <div class="col-lg-5">
                        <h2 class="fw-bold mb-3">Alur Belajar Hingga Sertifikat PDF</h2>
                        <p class="text-muted mb-0">
                            Setiap materi utama di kelas website disusun berurutan agar peserta memahami pelajaran secara utuh sebelum mengikuti ujian akhir.
                        </p>
                    </div>
                    <div class="col-lg-7">
                        <div class="alur-step">
                            <div class="alur-num" aria-hidden="true">1</div>
                            <div>
                                <h3 class="h6 fw-bold mb-1">Pilih Jenjang &amp; Materi Utama</h3>
                                <p class="text-muted small mb-0">Buka materi yang sudah berstatus Terbuka sesuai jadwal yang ditetapkan admin.</p>
                            </div>
                        </div>
                        <div class="alur-step">
                            <div class="alur-num" aria-hidden="true">2</div>
                            <div>
                                <h3 class="h6 fw-bold mb-1">Pelajari Bab-Bab Materi</h3>
                                <p class="text-muted small mb-0">Simak video penjelasan YouTube, baca ringkasan teks, serta unduh modul PDF di setiap bab.</p>
                            </div>
                        </div>
                        <div class="alur-step">
                            <div class="alur-num" aria-hidden="true">3</div>
                            <div>
                                <h3 class="h6 fw-bold mb-1">Kerjakan Quiz &amp; Ujian Akhir</h3>
                                <p class="text-muted small mb-0">Uji pemahaman melalui quiz pilihan ganda di setiap bab dan selesaikan Ujian Akhir setelah bab terakhir.</p>
                            </div>
                        </div>
                        <div class="alur-step">
                            <div class="alur-num" aria-hidden="true">4</div>
                            <div>
                                <h3 class="h6 fw-bold mb-1">Unduh Sertifikat PDF</h3>
                                <p class="text-muted small mb-0">Peserta yang lulus Ujian Akhir dapat langsung mengunduh Sertifikat PDF resmi Al Futuh Online Academy.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Konsultasi WhatsApp -->
        <section class="section-daftar" id="daftar-minat">
            <div class="container px-4">
                <div class="row gy-4 align-items-center">
                    <div class="col-lg-5">
                        <h2 class="fw-bold mb-3">Konsultasi &amp; Informasi Kelas</h2>
                        <p class="mb-4" style="color: #cbd5e1;">
                            Memerlukan informasi jadwal kelas teleconference atau pembukaan materi berikutnya? Kirim pesan ke Admin Sekolah Islam Al Futuh melalui formulir di samping.
                        </p>
                        <div class="p-3 rounded-3" style="background-color: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14);">
                            <div class="small fw-bold text-white mb-1">Kontak Resmi Sekolah Islam Al Futuh</div>
                            <div class="small" style="color: #cbd5e1;">
                                WhatsApp Admin: 0858-6448-0331<br>
                                Alamat: Semin, Gunungkidul, D.I. Yogyakarta
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="form-card shadow">
                            <h3 class="h5 fw-bold mb-3" style="color: var(--academy-navy-deep);">Kirim Pertanyaan ke Admin</h3>
                            <div id="formAlert" class="alert d-none" role="alert" aria-live="polite"></div>
                            <form id="academyForm" novalidate>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="inputNama" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="inputNama" placeholder="Contoh: Ibu Siti / Ahmad" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="inputWa" class="form-label fw-semibold small">Nomor WhatsApp <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control" id="inputWa" placeholder="Contoh: 081234567890" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="inputCatatan" class="form-label fw-semibold small">Pesan / Kelas yang Ditanyakan <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="inputCatatan" rows="3" placeholder="Tuliskan pertanyaan atau kelas yang ingin Anda ikuti..." required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-academy-primary w-100" id="btnKirimMinat">
                                            <i class="bi-whatsapp me-2" aria-hidden="true"></i>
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
        <div class="container px-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                &copy; {{ date('Y') }} <strong>Al Futuh Online Academy</strong> &bull; Sekolah Islam Al Futuh, Semin, Gunungkidul.
            </div>
            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('home') }}">Pilih Jenjang</a>
                <a href="{{ route('taud.home') }}">TAUD Al Futuh</a>
                <a href="{{ route('ra.home') }}">RA Al Futuh</a>
                <a href="{{ route('login') }}">Portal Masuk</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var filterBtns = document.querySelectorAll('.filter-btn');
            var cardCols = document.querySelectorAll('.materi-card-col');
            var groups = document.querySelectorAll('.jenjang-group');
            var emptyState = document.getElementById('filterEmptyState');
            var resetBtn = document.getElementById('btnResetTipeFilter');

            function applyTipeFilter(tipe) {
                var totalVisible = 0;
                filterBtns.forEach(function (btn) {
                    var active = btn.getAttribute('data-filter') === tipe;
                    btn.classList.toggle('active', active);
                    btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                });

                cardCols.forEach(function (col) {
                    var match = (tipe === 'all' || col.getAttribute('data-tipe') === tipe);
                    col.classList.toggle('d-none', !match);
                    if (match) totalVisible++;
                });

                groups.forEach(function (grp) {
                    var visibleInGroup = grp.querySelectorAll('.materi-card-col:not(.d-none)').length;
                    grp.classList.toggle('d-none', visibleInGroup === 0);
                });

                if (emptyState) {
                    emptyState.classList.toggle('d-none', totalVisible > 0);
                }
            }

            filterBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    applyTipeFilter(btn.getAttribute('data-filter'));
                });
            });
            if (resetBtn) {
                resetBtn.addEventListener('click', function () { applyTipeFilter('all'); });
            }

            var form = document.getElementById('academyForm');
            var alertBox = document.getElementById('formAlert');
            var btn = document.getElementById('btnKirimMinat');
            if (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    var nama = (document.getElementById('inputNama').value || '').trim();
                    var wa = (document.getElementById('inputWa').value || '').trim();
                    var catatan = (document.getElementById('inputCatatan').value || '').trim();

                    if (!nama || !wa || !catatan) {
                        alertBox.className = 'alert alert-danger';
                        alertBox.textContent = 'Mohon lengkapi Nama, Nomor WhatsApp, dan Pesan Anda.';
                        alertBox.classList.remove('d-none');
                        return;
                    }

                    btn.disabled = true;
                    var pesan = "Assalamu'alaikum Admin Al Futuh Online Academy.%0A%0ANama: " + encodeURIComponent(nama) +
                        "%0ANo. WhatsApp: " + encodeURIComponent(wa) +
                        "%0APesan: " + encodeURIComponent(catatan);
                    var waUrl = "https://wa.me/6285864480331?text=" + pesan;

                    setTimeout(function () {
                        btn.disabled = false;
                        alertBox.className = 'alert alert-success';
                        alertBox.textContent = 'Tab WhatsApp dibuka untuk terhubung dengan Admin Academy.';
                        alertBox.classList.remove('d-none');
                        window.open(waUrl, '_blank', 'noopener,noreferrer');
                    }, 300);
                });
            }
        });
    </script>
</body>
</html>
