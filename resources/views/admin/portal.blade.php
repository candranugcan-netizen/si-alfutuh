<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pilih Dashboard Admin - Sekolah Islam Al Futuh</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #334155;
        }
        h1, h2, h3, h4, h5, .font-heading {
            font-family: 'Outfit', sans-serif;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .topbar-portal {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0;
        }
        .portal-card {
            background: #ffffff;
            border-radius: 1.5rem;
            border: 2px solid #e2e8f0;
            padding: 2.25rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.25s ease;
            box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.08);
        }
        .portal-card-taud {
            border-top: 6px solid #ea580c;
        }
        .portal-card-taud:hover {
            transform: translateY(-5px);
            border-color: #ea580c;
            box-shadow: 0 20px 40px -12px rgba(234, 88, 12, 0.22);
        }
        .portal-card-ra {
            border-top: 6px solid #15803d;
        }
        .portal-card-ra:hover {
            transform: translateY(-5px);
            border-color: #15803d;
            box-shadow: 0 20px 40px -12px rgba(21, 128, 61, 0.22);
        }
        .portal-card-academy {
            border-top: 6px solid #0f3b5c;
        }
        .portal-card-academy:hover {
            transform: translateY(-5px);
            border-color: #0f3b5c;
            box-shadow: 0 20px 40px -12px rgba(15, 59, 92, 0.22);
        }
        .logo-box {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            overflow: hidden;
            background-color: #ffffff;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }
        .btn-taud {
            background-color: #d96b1f;
            color: #ffffff;
            border: none;
            border-radius: 9999px;
            padding: 0.85rem 1.5rem;
            font-weight: 700;
            transition: all 0.2s ease;
        }
        .btn-taud:hover {
            background-color: #9e4710;
            color: #ffffff;
        }
        .btn-ra {
            background-color: #1b6e42;
            color: #ffffff;
            border: none;
            border-radius: 9999px;
            padding: 0.85rem 1.5rem;
            font-weight: 700;
            transition: all 0.2s ease;
        }
        .btn-ra:hover {
            background-color: #14532d;
            color: #ffffff;
        }
        .btn-academy {
            background-color: #0f3b5c;
            color: #ffffff;
            border: none;
            border-radius: 9999px;
            padding: 0.85rem 1.5rem;
            font-weight: 700;
            transition: all 0.2s ease;
        }
        .btn-academy:hover {
            background-color: #0b2438;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <nav class="navbar topbar-portal py-3">
        <div class="container px-4">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('home') }}">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" width="42" height="42" class="rounded-circle border p-1 bg-white" style="object-fit: contain;">
                <div>
                    <span class="font-heading fw-bold text-dark d-block lh-1">SEKOLAH ISLAM AL FUTUH</span>
                    <small class="text-muted">Portal Administrator Terpadu</small>
                </div>
            </a>

            <div class="d-flex align-items-center gap-2">
                <span class="small text-muted d-none d-md-inline me-2">
                    Masuk sebagai <strong class="text-dark">{{ Auth::user()->name ?? 'Admin' }}</strong>
                </span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold">
                        <i class="bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 d-flex align-items-center py-5">
        <div class="container px-4">
            <div class="text-center mb-5">
                <span class="badge bg-white text-success border border-success-subtle rounded-pill px-3 py-2 fw-bold mb-3 shadow-sm">
                    <i class="bi-person-check-fill me-1"></i> Akses Satu Akun Terintegrasi
                </span>
                <h1 class="fw-bold mb-2">Pilih Dashboard Pengelolaan</h1>
                <p class="text-muted mx-auto mb-0" style="max-width: 600px;">
                    Silakan pilih unit sekolah yang ingin Anda kelola saat ini. Anda dapat berpindah antara dashboard TAUD, RA, dan Online Academy kapan saja.
                </p>
            </div>

            <div class="row g-4 justify-content-center align-items-stretch">
                <!-- TAUD Al Futuh -->
                <div class="col-lg-4 col-md-6">
                    <div class="portal-card portal-card-taud">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="logo-box" style="background-color: #ffffff; border: 2px solid #fed7aa;">
                                    <img src="{{ asset('img/logo_taud.png') }}" alt="Logo TAUD Al Futuh">
                                </div>
                                <span class="badge rounded-pill px-3 py-2 fw-bold" style="background: #fff7ed; color: #9a3412; border: 1px solid #fed7aa;">
                                    <i class="bi-book-half me-1"></i> Admin TAUD
                                </span>
                            </div>

                            <h3 class="fw-bold mb-1" style="color: #9a3412;">Dashboard TAUD Al Futuh</h3>
                            <p class="small fw-semibold text-success mb-3">Tahfidz Anak Usia Dini</p>
                            <p class="text-muted small mb-4">
                                Kelola data santri TAUD, halaqah tahfidz, absensi, buku kas, inventaris, e-rapor, kabar sekolah, dan PPDB TAUD Al Futuh.
                            </p>
                        </div>

                        <a href="{{ route('taud.admin.dashboard') }}" class="btn btn-taud w-100 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm">
                            <span>Masuk ke Dashboard TAUD</span>
                            <i class="bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- RA Al Futuh -->
                <div class="col-lg-4 col-md-6">
                    <div class="portal-card portal-card-ra">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="logo-box" style="background-color: #ffffff; border: 2px solid #bbf7d0;">
                                    <img src="{{ asset('img/logo_ra.png') }}" alt="Logo RA Al Futuh">
                                </div>
                                <span class="badge rounded-pill px-3 py-2 fw-bold" style="background: #f0fdf4; color: #0d4a2b; border: 1px solid #bbf7d0;">
                                    <i class="bi-mortarboard me-1"></i> Admin RA
                                </span>
                            </div>

                            <h3 class="fw-bold mb-1" style="color: #0d4a2b;">Dashboard RA Al Futuh</h3>
                            <p class="small fw-semibold mb-3" style="color: #d97706;">Raudhatul Athfal</p>
                            <p class="text-muted small mb-4">
                                Kelola data siswa RA, akademik, absensi, keuangan SPP, inventaris, e-rapor Kurikulum Merdeka, konten, dan PPDB RA Al Futuh.
                            </p>
                        </div>

                        <a href="{{ route('dashboard') }}" class="btn btn-ra w-100 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm">
                            <span>Masuk ke Dashboard RA</span>
                            <i class="bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Al Futuh Online Academy -->
                <div class="col-lg-4 col-md-6">
                    <div class="portal-card portal-card-academy">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="logo-box" style="background-color: #ffffff; border: 2px solid #bfdbfe; padding: 4px;">
                                    <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Logo Al Futuh Online Academy">
                                </div>
                                <span class="badge rounded-pill px-3 py-2 fw-bold" style="background: #eff6ff; color: #0f3b5c; border: 1px solid #bfdbfe;">
                                    <i class="bi-laptop me-1"></i> Admin Academy
                                </span>
                            </div>

                            <h3 class="fw-bold mb-1" style="color: #0b2438;">Dashboard Online Academy</h3>
                            <p class="small fw-semibold mb-3" style="color: #c98a1c;">Al Futuh Online Academy</p>
                            <p class="text-muted small mb-4">
                                Panel pengelolaan awal (MVP) untuk program kelas daring, daftar peminatan peserta, dan informasi Al Futuh Online Academy.
                            </p>
                        </div>

                        <a href="{{ route('academy.admin.dashboard') }}" class="btn btn-academy w-100 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm">
                            <span>Masuk ke Dashboard Academy</span>
                            <i class="bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="py-3 text-center small text-muted">
        &copy; {{ date('Y') }} <strong>Sekolah Islam Al Futuh</strong> &bull; Semin, Gunungkidul
    </footer>
</body>
</html>
