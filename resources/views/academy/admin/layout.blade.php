<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin') - Al Futuh Online Academy</title>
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

            --bg-canvas: #f8fafc;
            --text-dark: #0f172a;
            --text-body: #334155;
            --text-muted: #475569;
            --border-subtle: #e2e8f0;
            --sidebar-width: 268px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-canvas);
            color: var(--text-body);
            margin: 0;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, .font-heading {
            font-family: 'Outfit', sans-serif;
            color: var(--text-dark);
            letter-spacing: -0.02em;
        }

        a[href], button, select, input, textarea, label[for] {
            cursor: pointer;
        }
        input[type="search"], input[type="text"], input[type="url"], input[type="number"], input[type="datetime-local"], textarea {
            cursor: text;
        }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 3px solid var(--academy-gold);
            outline-offset: 2px;
        }

        .admin-shell {
            display: flex;
            min-height: 100vh;
        }

        .academy-sidebar {
            width: var(--sidebar-width);
            background: #ffffff;
            border-right: 1px solid var(--border-subtle);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            transition: transform 0.25s ease;
        }
        .academy-sidebar-header {
            padding: 1.1rem 1.25rem;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .academy-sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 0.85rem;
        }
        .sidebar-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            padding: 0.75rem 0.75rem 0.35rem;
        }
        .academy-nav-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.65rem 0.85rem;
            min-height: 44px;
            border-radius: 0.65rem;
            color: var(--text-body);
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            margin-bottom: 0.25rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .academy-nav-link:hover {
            background-color: var(--academy-navy-soft);
            color: var(--academy-navy);
        }
        .academy-nav-link.active {
            background-color: var(--academy-navy);
            color: #ffffff;
        }
        .academy-sidebar-footer {
            padding: 0.9rem;
            border-top: 1px solid var(--border-subtle);
            background-color: #f8fafc;
        }

        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .academy-topbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-subtle);
            padding: 0.85rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .admin-content {
            flex: 1;
            padding: 1.5rem;
        }
        .admin-footer {
            padding: 1rem 1.5rem;
            background-color: #ffffff;
            border-top: 1px solid var(--border-subtle);
            font-size: 0.84rem;
            color: var(--text-muted);
        }

        .academy-card {
            background-color: #ffffff;
            border: 1px solid var(--border-subtle);
            border-radius: 1rem;
        }
        .btn-academy {
            background-color: var(--academy-navy);
            color: #ffffff;
            border: 1px solid var(--academy-navy);
            border-radius: 0.65rem;
            font-weight: 600;
            min-height: 44px;
            padding: 0.55rem 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }
        .btn-academy:hover {
            background-color: var(--academy-navy-deep);
            color: #ffffff;
        }
        .btn-academy-outline {
            background-color: #ffffff;
            color: var(--academy-navy);
            border: 1px solid var(--academy-navy-border);
            border-radius: 0.65rem;
            font-weight: 600;
            min-height: 44px;
            padding: 0.55rem 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }
        .btn-academy-outline:hover {
            background-color: var(--academy-navy-soft);
            color: var(--academy-navy-deep);
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1035;
        }

        @media (max-width: 991.98px) {
            .academy-sidebar {
                transform: translateX(-100%);
            }
            .academy-sidebar.open {
                transform: translateX(0);
            }
            .sidebar-backdrop.show {
                display: block;
            }
            .admin-main {
                margin-left: 0;
            }
            .academy-topbar, .admin-content, .admin-footer {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition: none !important;
            }
        }
    </style>
    @stack('css')
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="admin-shell">
        <aside class="academy-sidebar" id="academySidebar" aria-label="Menu Admin Academy">
            <div class="academy-sidebar-header">
                <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Logo Al Futuh Online Academy" width="42" height="42" class="rounded-circle border" style="object-fit: cover;">
                <div>
                    <div class="font-heading fw-bold lh-1" style="color: var(--academy-navy-deep); font-size: 0.98rem;">AL FUTUH ACADEMY</div>
                    <small class="text-muted fw-semibold" style="font-size: 0.74rem;">Admin Panel</small>
                </div>
            </div>

            <nav class="academy-sidebar-scroll" aria-label="Navigasi Dashboard Academy">
                <div class="sidebar-label">Menu Utama</div>
                <a href="{{ route('academy.admin.dashboard') }}" class="academy-nav-link {{ request()->routeIs('academy.admin.dashboard') ? 'active' : '' }}">
                    <i class="bi-speedometer2" aria-hidden="true"></i>
                    <span>Dashboard &amp; Kelas</span>
                </a>
                @if(request()->routeIs('academy.admin.materi.show'))
                    <a href="#section-bab" class="academy-nav-link">
                        <i class="bi-book" aria-hidden="true"></i>
                        <span>Bab Pelajaran</span>
                    </a>
                    <a href="#section-soal" class="academy-nav-link">
                        <i class="bi-patch-question" aria-hidden="true"></i>
                        <span>Quiz &amp; Ujian Akhir</span>
                    </a>
                @endif

                <div class="sidebar-label mt-3">Tautan Cepat</div>
                <a href="{{ route('academy.home') }}" target="_blank" rel="noopener noreferrer" class="academy-nav-link">
                    <i class="bi-box-arrow-up-right" aria-hidden="true"></i>
                    <span>Halaman Publik Academy</span>
                </a>
                <a href="{{ route('admin.portal') }}" class="academy-nav-link">
                    <i class="bi-arrow-left-right" aria-hidden="true"></i>
                    <span>Pilih Jenjang Dashboard</span>
                </a>
            </nav>

            <div class="academy-sidebar-footer">
                <div class="small fw-semibold text-dark mb-2">{{ Auth::user()->name ?? 'Admin' }}</div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100 d-inline-flex align-items-center justify-content-center gap-2" style="min-height: 40px;">
                        <i class="bi-box-arrow-right" aria-hidden="true"></i>
                        <span>Keluar Akun</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="academy-topbar">
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-academy-outline d-lg-none" id="btnToggleSidebar" aria-controls="academySidebar" aria-expanded="false" aria-label="Buka menu navigasi">
                        <i class="bi-list fs-5" aria-hidden="true"></i>
                        <span>Menu</span>
                    </button>
                    <div>
                        <h1 class="h5 fw-bold mb-0">@yield('page_title', 'Dashboard Al Futuh Online Academy')</h1>
                        <small class="text-muted d-none d-sm-block">@yield('page_subtitle', 'Pengelolaan Jenjang Kelas, Materi, Quiz, Ujian Akhir, dan Sertifikat')</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('academy.home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-academy-outline btn-sm">
                        <i class="bi-globe" aria-hidden="true"></i>
                        <span class="d-none d-md-inline">Lihat Publik</span>
                    </a>
                    <a href="{{ route('admin.portal') }}" class="btn btn-academy-outline btn-sm">
                        <i class="bi-grid" aria-hidden="true"></i>
                        <span class="d-none d-md-inline">Ganti Jenjang</span>
                    </a>
                </div>
            </header>

            <main class="admin-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                        <i class="bi-check-circle-fill me-2" aria-hidden="true"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                        <i class="bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if(isset($errors) && $errors->any())
                    <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
                        <div class="fw-bold mb-1">Periksa kembali input Anda:</div>
                        <ul class="mb-0 small ps-3">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="admin-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>&copy; {{ date('Y') }} <strong>Al Futuh Online Academy</strong> &bull; Sekolah Islam Al Futuh</div>
                <div>Semin, Gunungkidul</div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var sidebar = document.getElementById('academySidebar');
            var backdrop = document.getElementById('sidebarBackdrop');
            var toggleBtn = document.getElementById('btnToggleSidebar');

            function setSidebar(open) {
                if (!sidebar || !backdrop || !toggleBtn) return;
                sidebar.classList.toggle('open', open);
                backdrop.classList.toggle('show', open);
                toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    setSidebar(!sidebar.classList.contains('open'));
                });
            }
            if (backdrop) {
                backdrop.addEventListener('click', function () {
                    setSidebar(false);
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && sidebar && sidebar.classList.contains('open')) {
                    setSidebar(false);
                    if (toggleBtn) toggleBtn.focus();
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
