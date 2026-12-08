<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <title>Sekolah Islam Al Futuh - TAUD, RA & Online Academy</title>
    <meta name="description" content="Portal Resmi Sekolah Islam Al Futuh Semin, Gunungkidul. Pilih unit pendidikan: TAUD Al Futuh, RA Al Futuh, dan Al Futuh Online Academy.">

    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --brand-green-deep: #0d4a2b;
            --brand-green-primary: #15803d;
            --brand-green-subtle: #f0fdf4;
            --brand-green-border: #bbf7d0;

            --brand-orange-deep: #9a3412;
            --brand-orange-primary: #ea580c;
            --brand-orange-accent: #f97316;
            --brand-orange-subtle: #fff7ed;
            --brand-orange-border: #fed7aa;

            --brand-gold-primary: #d97706;
            --brand-academy-deep: #0b2d48;
            --brand-academy-primary: #0f3b5c;
            --brand-academy-gold: #c98a1c;
            --brand-academy-subtle: #eff6ff;
            --brand-academy-border: #bfdbfe;
            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
            --border-light: #e2e8f0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-body);
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Outfit', sans-serif;
            color: var(--text-heading);
            letter-spacing: -0.02em;
        }

        .top-info-bar {
            background-color: var(--brand-green-deep);
            color: #e2e8f0;
            font-size: 0.85rem;
        }
        .top-info-bar a {
            color: #f8fafc;
            text-decoration: none;
        }
        .top-info-bar a:hover {
            color: #fb923c;
        }

        .portal-navbar {
            background-color: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-light);
        }

        .portal-main {
            flex: 1;
            padding: 3.5rem 0 4.5rem;
        }

        .portal-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #ffffff;
            border: 1px solid var(--border-light);
            color: var(--brand-green-deep);
            padding: 0.45rem 1.1rem;
            border-radius: 9999px;
            font-size: 0.85rem;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }

        .unit-card {
            background: #ffffff;
            border-radius: 1.5rem;
            border: 2px solid var(--border-light);
            padding: 2.25rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 25px -5px rgba(15, 23, 42, 0.06);
            position: relative;
            overflow: hidden;
        }

        .unit-card-taud {
            border-top: 6px solid var(--brand-orange-primary);
        }
        .unit-card-taud:hover {
            transform: translateY(-6px);
            border-color: var(--brand-orange-primary);
            box-shadow: 0 20px 40px -10px rgba(234, 88, 12, 0.18);
        }

        .unit-card-ra {
            border-top: 6px solid var(--brand-green-primary);
        }
        .unit-card-ra:hover {
            transform: translateY(-6px);
            border-color: var(--brand-green-primary);
            box-shadow: 0 20px 40px -10px rgba(21, 128, 61, 0.18);
        }

        .unit-card-academy {
            border-top: 6px solid var(--brand-academy-primary);
        }
        .unit-card-academy:hover {
            transform: translateY(-6px);
            border-color: var(--brand-academy-primary);
            box-shadow: 0 20px 40px -10px rgba(15, 59, 92, 0.2);
        }

        .unit-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            overflow: hidden;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            flex-shrink: 0;
        }
        .unit-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }
        .unit-icon-taud {
            background-color: #ffffff;
            color: var(--brand-orange-primary);
            border: 2px solid var(--brand-orange-border);
        }
        .unit-icon-ra {
            background-color: #ffffff;
            color: var(--brand-green-primary);
            border: 2px solid var(--brand-green-border);
        }
        .unit-icon-academy {
            background-color: #ffffff;
            color: var(--brand-academy-primary);
            border: 2px solid var(--brand-academy-border);
            padding: 4px;
        }

        .unit-tag {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 0.3rem 0.85rem;
            border-radius: 9999px;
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

        .btn-taud {
            background-color: var(--brand-orange-primary);
            color: #ffffff;
            font-weight: 700;
            border: none;
            border-radius: 9999px;
            padding: 0.9rem 1.75rem;
            transition: all 0.25s ease;
        }
        .btn-taud:hover {
            background-color: var(--brand-orange-deep);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-ra {
            background-color: var(--brand-green-primary);
            color: #ffffff;
            font-weight: 700;
            border: none;
            border-radius: 9999px;
            padding: 0.9rem 1.75rem;
            transition: all 0.25s ease;
        }
        .btn-ra:hover {
            background-color: var(--brand-green-deep);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-academy {
            background-color: var(--brand-academy-primary);
            color: #ffffff;
            font-weight: 700;
            border: none;
            border-radius: 9999px;
            padding: 0.9rem 1.75rem;
            transition: all 0.25s ease;
        }
        .btn-academy:hover {
            background-color: var(--brand-academy-deep);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .portal-footer {
            background-color: #0b1329;
            color: #cbd5e1;
            padding: 1.5rem 0;
            font-size: 0.85rem;
            border-top: 4px solid var(--brand-green-primary);
        }
        .portal-footer a {
            color: #94a3b8;
            text-decoration: none;
        }
        .portal-footer a:hover {
            color: #fb923c;
        }

        @media (max-width: 767.98px) {
            .portal-main {
                padding: 2.25rem 0 3rem;
            }
            .unit-card {
                padding: 1.65rem;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg portal-navbar py-3">
        <div class="container px-4">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('img/logo.png') }}" alt="Logo Sekolah Islam Al Futuh" width="46" height="46" class="me-2 rounded-circle border border-2 border-success-subtle shadow-sm" style="object-fit: contain;">
                <div>
                    <span class="font-heading fw-bold text-success d-block lh-1 fs-4">SEKOLAH ISLAM AL FUTUH</span>
                    <span class="text-muted text-uppercase fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.08em;">Semin, Gunungkidul</span>
                </div>
            </a>
            <div class="ms-auto">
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
                    <a href="{{ $navDashboardUrl }}" class="btn btn-success rounded-pill px-4 fw-semibold btn-sm">
                        <i class="bi-speedometer2 me-1"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-success rounded-pill px-4 fw-semibold btn-sm">
                        <i class="bi-person me-1"></i> Portal Masuk
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="portal-main d-flex align-items-center">
        <div class="container px-4">
            <div class="text-center mb-5">
                <div class="portal-badge mb-3">
                    <i class="bi-stars text-warning"></i>
                    <span>Selamat Datang di Portal Resmi Sekolah Islam Al Futuh</span>
                </div>
                <h1 class="display-5 fw-bold mb-3">Pilih Jenjang Pendidikan</h1>
                <p class="text-muted fs-5 mx-auto" style="max-width: 680px;">
                    Silakan pilih unit pendidikan di bawah ini untuk melihat informasi profil, program unggulan, kabar terbaru, serta pendaftaran peserta didik baru (PPDB).
                </p>
            </div>

            <div class="row g-4 justify-content-center align-items-stretch">
                <!-- Pilihan 1: TAUD Al Futuh -->
                <div class="col-lg-4 col-md-6">
                    <div class="unit-card unit-card-taud">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="unit-icon unit-icon-taud">
                                    <img src="{{ asset('img/logo_taud.png') }}" alt="Logo TAUD Al Futuh">
                                </div>
                                <span class="unit-tag unit-tag-taud">
                                    <i class="bi-moon-stars me-1"></i> Jenjang Tahfidz Dini
                                </span>
                            </div>

                            <h2 class="fw-bold mb-1" style="color: var(--brand-orange-deep);">TAUD Al Futuh</h2>
                            <p class="fw-semibold small mb-3" style="color: var(--brand-green-primary);">Tahfidz Anak Usia Dini</p>

                            <p class="text-muted mb-4">
                                Program pendidikan anak usia dini yang berfokus pada pembinaan hafalan Al-Qur'an sejak dini, penanaman aqidah shahihah, adab islami, dan stimulasi tumbuh kembang yang menyenangkan.
                            </p>

                            <ul class="list-unstyled small text-body d-flex flex-column gap-2 mb-4">
                                <li><i class="bi-check-circle-fill me-2" style="color: var(--brand-orange-primary);"></i> Tahfidz Al-Qur'an Metode Talaqqi & Muraja'ah</li>
                                <li><i class="bi-check-circle-fill me-2" style="color: var(--brand-green-primary);"></i> Pembiasaan Adab Nabawi & Doa Harian</li>
                                <li><i class="bi-check-circle-fill me-2" style="color: var(--brand-orange-primary);"></i> Pembelajaran Aktif, Ceria & Ramah Anak</li>
                            </ul>
                        </div>

                        <a href="{{ route('taud.home') }}" class="btn btn-taud w-100 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm">
                            <span>Masuk ke Halaman TAUD Al Futuh</span>
                            <i class="bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Pilihan 2: RA Al Futuh -->
                <div class="col-lg-4 col-md-6">
                    <div class="unit-card unit-card-ra">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="unit-icon unit-icon-ra">
                                    <img src="{{ asset('img/logo_ra.png') }}" alt="Logo RA Al Futuh">
                                </div>
                                <span class="unit-tag unit-tag-ra">
                                    <i class="bi-shield-check me-1"></i> Izin Resmi Kemenag
                                </span>
                            </div>

                            <h2 class="fw-bold mb-1" style="color: var(--brand-green-deep);">RA Al Futuh</h2>
                            <p class="fw-semibold small mb-3" style="color: var(--brand-gold-primary);">Raudhatul Athfal</p>

                            <p class="text-muted mb-4">
                                Pendidikan anak usia dini formal yang memadukan Kurikulum Merdeka PAUD, Dawaamul Qur'an & Hadits, stimulasi STEAM, serta pantauan digital orang tua melalui sistem SI-Alfutuh.
                            </p>

                            <ul class="list-unstyled small text-body d-flex flex-column gap-2 mb-4">
                                <li><i class="bi-check-circle-fill me-2" style="color: var(--brand-green-primary);"></i> Kurikulum Merdeka PAUD, P5-PPRA & STEAM</li>
                                <li><i class="bi-check-circle-fill me-2" style="color: var(--brand-gold-primary);"></i> Dawaamul Qur'an, Hadits & Ibadah Praktis</li>
                                <li><i class="bi-check-circle-fill me-2" style="color: var(--brand-green-primary);"></i> Portal Orang Tua & e-Rapor Digital SI-Alfutuh</li>
                            </ul>
                        </div>

                        <a href="{{ route('ra.home') }}" class="btn btn-ra w-100 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm">
                            <span>Masuk ke Halaman RA Al Futuh</span>
                            <i class="bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Pilihan 3: Al Futuh Online Academy -->
                <div class="col-lg-4 col-md-6">
                    <div class="unit-card unit-card-academy">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="unit-icon unit-icon-academy">
                                    <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Logo Al Futuh Online Academy">
                                </div>
                                <span class="unit-tag unit-tag-academy">
                                    <i class="bi-laptop me-1"></i> Kelas Daring Terbimbing
                                </span>
                            </div>

                            <h2 class="fw-bold mb-1" style="color: var(--brand-academy-deep);">Al Futuh Online Academy</h2>
                            <p class="fw-semibold small mb-3" style="color: var(--brand-academy-gold);">Pembelajaran Daring Islami</p>

                            <p class="text-muted mb-4">
                                Program pembelajaran daring terstruktur untuk tahsin Al-Qur'an, kajian adab dan parenting islami, serta penguatan literasi dasar anak bersama pengajar Sekolah Islam Al Futuh.
                            </p>

                            <ul class="list-unstyled small text-body d-flex flex-column gap-2 mb-4">
                                <li><i class="bi-check-circle-fill me-2" style="color: var(--brand-academy-primary);"></i> Bimbingan Tahsin & Tahfidz Interaktif Daring</li>
                                <li><i class="bi-check-circle-fill me-2" style="color: var(--brand-academy-gold);"></i> Kelas Parenting & Adab Keluarga Muslim</li>
                                <li><i class="bi-check-circle-fill me-2" style="color: var(--brand-academy-primary);"></i> Jadwal Fleksibel dengan Pendampingan Langsung</li>
                            </ul>
                        </div>

                        <a href="{{ route('academy.home') }}" class="btn btn-academy w-100 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm">
                            <span>Masuk ke Online Academy</span>
                            <i class="bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="portal-footer">
        <div class="container px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                &copy; {{ date('Y') }} <strong>Sekolah Islam Al Futuh</strong> &bull; Semin, Gunungkidul.
            </div>
            <div class="d-flex gap-3">
                <a href="https://wa.me/6285864480331" target="_blank"><i class="bi-whatsapp me-1"></i> Hubungi Kami</a>
                <span>&bull;</span>
                <a href="{{ route('login') }}">Portal Masuk</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
