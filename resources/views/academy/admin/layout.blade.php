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
    <link href="{{ asset('css/modern-select.css') }}" rel="stylesheet">

    <style>
        :root {
            --academy-navy: #0f3b5c;
            --academy-navy-deep: #0b2438;
            --academy-navy-soft: #eef5fa;
            --academy-navy-border: #cbdcf0;
            --academy-gold: #c98a1c;
            --academy-gold-text: #8a5a08;
            --academy-gold-soft: #fef8eb;
            --academy-gold-border: #f3dfb3;

            --bg-canvas: #f8fafc;
            --text-dark: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
            --border-subtle: #e2e8f0;
            --sidebar-width: 272px;

            --ms-accent: #0f3b5c;
            --ms-accent-deep: #0b2438;
            --ms-accent-soft: #eef5fa;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-canvas);
            color: var(--text-body);
            margin: 0;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Outfit', sans-serif;
            color: var(--text-dark);
            letter-spacing: -0.02em;
        }

        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 2px solid var(--academy-gold);
            outline-offset: 2px;
        }

        .admin-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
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
            padding: 1.15rem 1.25rem;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background-color: #ffffff;
        }

        .academy-sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 0.85rem;
        }

        .sidebar-section-label {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            padding: 0.75rem 0.75rem 0.35rem;
        }

        .academy-nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            padding: 0.62rem 0.85rem;
            border-radius: 0.7rem;
            color: #475569;
            font-weight: 600;
            font-size: 0.89rem;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
            margin-bottom: 0.2rem;
            cursor: pointer;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
        }

        .academy-nav-link:hover {
            background-color: var(--academy-navy-soft);
            color: var(--academy-navy);
        }

        .academy-nav-link.active {
            background-color: var(--academy-navy);
            color: #ffffff !important;
        }

        .academy-nav-link.active i {
            color: #ffffff !important;
        }

        .academy-nav-left {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .academy-nav-left i {
            font-size: 1.05rem;
            color: var(--academy-navy);
            width: 20px;
            text-align: center;
        }

        .academy-submenu {
            padding-left: 1.5rem;
            margin-bottom: 0.35rem;
        }

        .academy-submenu-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 0.75rem;
            border-radius: 0.55rem;
            font-size: 0.84rem;
            font-weight: 500;
            color: #64748b;
            text-decoration: none;
            transition: all 0.15s ease;
            margin-bottom: 0.12rem;
        }

        .academy-submenu-link::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #cbd5e1;
            flex-shrink: 0;
        }

        .academy-submenu-link:hover {
            color: var(--academy-navy);
            background-color: #f8fafc;
        }

        .academy-submenu-link.active {
            color: var(--academy-gold-text);
            background-color: var(--academy-gold-soft);
            font-weight: 700;
        }

        .academy-submenu-link.active::before {
            background-color: var(--academy-gold);
        }

        /* Consistent Action Buttons in Tables & Lists */
        .action-group {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.4rem;
            flex-wrap: nowrap;
        }
        .action-group form {
            margin: 0;
            display: inline-flex;
        }
        .btn-action {
            height: 34px;
            min-width: 34px;
            padding: 0 0.65rem;
            border-radius: 0.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            font-size: 0.82rem;
            font-weight: 600;
            line-height: 1;
            white-space: nowrap;
            vertical-align: middle;
        }
        .btn-action-icon {
            width: 34px;
            height: 34px;
            padding: 0;
        }

        .academy-sidebar-footer {
            padding: 0.85rem;
            border-top: 1px solid var(--border-subtle);
            background-color: #f8fafc;
        }

        /* Main Area */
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
            padding: 0.85rem 1.75rem;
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
            padding: 1.75rem;
        }

        .admin-footer {
            padding: 1rem 1.75rem;
            background-color: #ffffff;
            border-top: 1px solid var(--border-subtle);
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        /* Flat Cards & Badges */
        .academy-card {
            background-color: #ffffff;
            border: 1px solid var(--border-subtle);
            border-radius: 1rem;
            box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.04);
        }

        .badge-academy-navy {
            background-color: var(--academy-navy-soft);
            color: var(--academy-navy);
            border: 1px solid var(--academy-navy-border);
            font-weight: 600;
            padding: 0.35em 0.7em;
            border-radius: 9999px;
        }

        .badge-academy-gold {
            background-color: var(--academy-gold-soft);
            color: var(--academy-gold-text);
            border: 1px solid var(--academy-gold-border);
            font-weight: 600;
            padding: 0.35em 0.7em;
            border-radius: 9999px;
        }

        .badge-academy-green {
            background-color: #f2f8f4;
            color: #14532d;
            border: 1px solid #cce3d4;
            font-weight: 600;
            padding: 0.35em 0.7em;
            border-radius: 9999px;
        }

        .badge-academy-muted {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            font-weight: 600;
            padding: 0.35em 0.7em;
            border-radius: 9999px;
        }

        .btn-academy {
            background-color: var(--academy-navy);
            color: #ffffff;
            border: none;
            border-radius: 0.65rem;
            font-weight: 600;
            padding: 0.5rem 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: background-color 0.15s ease;
        }
        .btn-academy:hover {
            background-color: var(--academy-navy-deep);
            color: #ffffff;
        }

        .btn-academy-gold {
            background-color: var(--academy-gold);
            color: #ffffff;
            border: none;
            border-radius: 0.65rem;
            font-weight: 600;
            padding: 0.5rem 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: background-color 0.15s ease;
        }
        .btn-academy-gold:hover {
            background-color: var(--academy-gold-text);
            color: #ffffff;
        }

        .btn-academy-outline {
            background-color: #ffffff;
            color: var(--academy-navy);
            border: 1px solid var(--academy-navy-border);
            border-radius: 0.65rem;
            font-weight: 600;
            padding: 0.5rem 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: background-color 0.15s ease;
        }
        .btn-academy-outline:hover {
            background-color: var(--academy-navy-soft);
            color: var(--academy-navy-deep);
        }

        /* Desktop Sidebar Minimize (Icon-only Rail) */
        .academy-sidebar-toggle-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .academy-sidebar-toggle-btn:hover {
            background-color: var(--academy-navy-soft);
            color: var(--academy-navy);
            border-color: var(--academy-navy-border);
        }

        @media (min-width: 992px) {
            body.academy-sidebar-mini .academy-sidebar {
                width: 76px;
            }
            body.academy-sidebar-mini .admin-main {
                margin-left: 76px;
            }
            body.academy-sidebar-mini .academy-sidebar-header {
                justify-content: center;
                padding: 1rem 0.5rem;
            }
            body.academy-sidebar-mini .academy-sidebar-header > div,
            body.academy-sidebar-mini .sidebar-section-label,
            body.academy-sidebar-mini .academy-nav-link span span,
            body.academy-sidebar-mini .academy-nav-link > i.bi-chevron-down,
            body.academy-sidebar-mini .academy-nav-link .badge,
            body.academy-sidebar-mini .academy-submenu,
            body.academy-sidebar-mini .academy-sidebar-scroll .collapse,
            body.academy-sidebar-mini .academy-sidebar-footer .btn span {
                display: none !important;
            }
            body.academy-sidebar-mini .academy-sidebar-scroll {
                padding: 0.75rem 0;
            }
            body.academy-sidebar-mini .academy-nav-link {
                width: 44px;
                height: 44px;
                padding: 0;
                margin: 0.2rem auto;
                justify-content: center;
                border-radius: 10px;
            }
            body.academy-sidebar-mini .academy-nav-left {
                gap: 0;
                justify-content: center;
            }
            body.academy-sidebar-mini .academy-nav-left i {
                width: auto;
                font-size: 1.15rem;
                margin: 0;
            }
            body.academy-sidebar-mini .academy-sidebar-footer {
                padding: 0.75rem 0.5rem;
                align-items: center;
            }
            body.academy-sidebar-mini .academy-sidebar-footer .btn {
                width: 44px !important;
                height: 44px;
                padding: 0;
                justify-content: center;
            }
            body.academy-sidebar-mini .academy-sidebar-toggle-btn i {
                transform: rotate(180deg);
            }
        }

        /* Scroll-to-top button (seperti RA) */
        .scroll-to-top {
            position: fixed;
            right: 1.25rem;
            bottom: 1.25rem;
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background-color: var(--academy-navy);
            color: #ffffff;
            display: none;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            z-index: 1030;
            border: 1px solid rgba(255, 255, 255, 0.25);
            transition: background-color 0.15s ease;
        }
        .scroll-to-top:hover {
            background-color: var(--academy-navy-deep);
            color: #ffffff;
        }
        .scroll-to-top.show {
            display: inline-flex;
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
                width: min(82vw, 280px);
                transform: translateX(-100%);
                overscroll-behavior: contain;
                -webkit-overflow-scrolling: touch;
            }
            .academy-sidebar.open {
                transform: translateX(0);
                box-shadow: 0 12px 32px rgba(15, 23, 42, 0.18);
            }
            .sidebar-backdrop.show {
                display: block;
            }
            .admin-main {
                margin-left: 0;
            }
            .academy-topbar {
                padding: 0.65rem 0.875rem;
            }
            .academy-topbar .btn.d-lg-none {
                min-width: 42px;
                min-height: 42px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .admin-content {
                padding: 1rem 0.875rem 1.75rem;
            }
            .academy-nav-link {
                min-height: 46px;
                padding: 0.65rem 0.85rem;
            }
            .academy-submenu-link {
                min-height: 40px;
                padding: 0.5rem 0.75rem;
            }
            .admin-content .table-responsive {
                -webkit-overflow-scrolling: touch;
            }
            .admin-content .table th,
            .admin-content .table td {
                white-space: nowrap;
                padding: 0.65rem 0.75rem;
            }
            .admin-content .table {
                font-size: 0.84rem;
            }
            .admin-content .form-control,
            .admin-content .form-select {
                min-height: 42px;
                font-size: 16px;
            }
            .admin-content .form-control-sm,
            .admin-content .form-select-sm {
                min-height: 38px;
                font-size: 14px;
            }
            .admin-content .pagination {
                flex-wrap: wrap;
                gap: 0.25rem;
            }
            .modal-dialog {
                margin: 0.65rem;
            }
            .modal-header,
            .modal-body,
            .modal-footer {
                padding: 0.9rem 1rem;
            }
            .admin-footer {
                padding: 0.9rem 1rem;
                text-align: center;
                justify-content: center !important;
            }
            .scroll-to-top {
                right: 1rem;
                bottom: 1rem;
            }
        }

        @media (max-width: 575.98px) {
            .admin-content > .d-flex.flex-wrap.justify-content-between {
                flex-direction: column;
                align-items: stretch !important;
            }
            .admin-content > .d-flex.flex-wrap.justify-content-between > .btn,
            .admin-content > .d-flex.flex-wrap.justify-content-between > a.btn {
                width: 100%;
                justify-content: center;
                min-height: 42px;
            }
            .admin-content .academy-card.p-4 {
                padding: 1rem !important;
            }
        }
        /* Modern Custom Select & Dropdown Menus */
        select.form-select,
        select.form-control {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-color: #ffffff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2.25' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 15px 15px;
            padding-right: 2.35rem !important;
            border: 1px solid #cbd5e1;
            border-radius: 0.55rem;
            color: var(--text-dark);
            font-weight: 500;
            cursor: pointer;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }
        select.form-select:hover,
        select.form-control:hover {
            border-color: var(--academy-navy);
            background-color: #f8fbfe;
        }
        select.form-select:focus,
        select.form-control:focus {
            border-color: var(--academy-navy);
            box-shadow: 0 0 0 3px rgba(15, 59, 92, 0.14);
            outline: none;
        }
        .dropdown-menu {
            border: 1px solid #e2e8f0 !important;
            border-radius: 10px !important;
            padding: 0.4rem !important;
            box-shadow: 0 10px 28px -8px rgba(15, 23, 42, 0.14) !important;
            background-color: #ffffff;
        }
        .dropdown-item {
            border-radius: 7px;
            padding: 0.5rem 0.8rem;
            font-size: 0.86rem;
            font-weight: 500;
            color: var(--text-body);
            transition: background-color 0.12s ease, color 0.12s ease;
        }
        .dropdown-item:hover,
        .dropdown-item:focus {
            background-color: var(--academy-navy-soft);
            color: var(--academy-navy-deep);
        }
        .dropdown-item.active,
        .dropdown-item:active {
            background-color: var(--academy-navy);
            color: #ffffff;
        }
    </style>
    @stack('css')
</head>
<body id="page-top">
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="admin-shell">
        <!-- Sidebar -->
        <aside class="academy-sidebar" id="academySidebar" aria-label="Menu Admin Academy">
            <a href="{{ route('academy.admin.dashboard') }}" class="academy-sidebar-header text-decoration-none">
                <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Logo Al Futuh Online Academy" width="42" height="42" class="rounded-circle border" style="object-fit: cover;">
                <div>
                    <div class="font-heading fw-bold lh-1" style="color: var(--academy-navy-deep); font-size: 0.98rem;">AL FUTUH ACADEMY</div>
                    <span class="badge mt-1" style="background-color: var(--academy-gold-soft); color: var(--academy-gold-text); border: 1px solid var(--academy-gold-border); font-size: 0.65rem;">
                        Admin Panel
                    </span>
                </div>
            </a>

            <nav class="academy-sidebar-scroll" aria-label="Navigasi Dashboard Academy">
                <a href="{{ route('academy.admin.dashboard') }}" class="academy-nav-link {{ request()->routeIs('academy.admin.dashboard') ? 'active' : '' }}">
                    <span class="academy-nav-left">
                        <i class="bi-speedometer2" aria-hidden="true"></i>
                        <span>Dashboard</span>
                    </span>
                </a>

                <div class="sidebar-section-label">Navigasi Menu</div>

                @php
                    $isKurikulumActive = request()->routeIs('academy.admin.jenjang.*', 'academy.admin.materi.*', 'academy.admin.bab.*', 'academy.admin.teleconference.*');
                    $isEvaluasiActive = request()->routeIs('academy.admin.evaluasi.*', 'academy.admin.soal.*', 'academy.admin.peserta.*', 'academy.admin.sertifikat.*');
                    $pendingPembayaranCount = 0;
                    if (\Illuminate\Support\Facades\Schema::hasTable('academy_pendaftaran')) {
                        $pendingPembayaranCount = \App\Models\AcademyPendaftaran::where('status', 'pending')->count();
                    }
                    $pendingSertifikatCount = 0;
                    if (\Illuminate\Support\Facades\Schema::hasColumn('academy_progress', 'sertifikat_status')) {
                        $pendingSertifikatCount = \App\Models\AcademyProgress::where('lulus_ujian', true)
                            ->where('sertifikat_status', 'menunggu')
                            ->count();
                    }
                @endphp

                <!-- Kurikulum & Kelas -->
                <button class="academy-nav-link {{ $isKurikulumActive ? 'text-dark fw-bold' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuKurikulum" aria-expanded="{{ $isKurikulumActive ? 'true' : 'false' }}">
                    <span class="academy-nav-left">
                        <i class="bi-layers" aria-hidden="true"></i>
                        <span>Kurikulum &amp; Kelas</span>
                    </span>
                    <i class="bi-chevron-down small text-muted" aria-hidden="true"></i>
                </button>
                <div class="collapse {{ $isKurikulumActive ? 'show' : '' }}" id="menuKurikulum">
                    <div class="academy-submenu">
                        <a href="{{ route('academy.admin.jenjang.index') }}" class="academy-submenu-link {{ request()->routeIs('academy.admin.jenjang.*') ? 'active' : '' }}">Jenjang Kelas</a>
                        <a href="{{ route('academy.admin.materi.index') }}" class="academy-submenu-link {{ request()->routeIs('academy.admin.materi.*') ? 'active' : '' }}">Materi Utama</a>
                        <a href="{{ route('academy.admin.bab.index') }}" class="academy-submenu-link {{ request()->routeIs('academy.admin.bab.*') ? 'active' : '' }}">Bab Pelajaran</a>
                        <a href="{{ route('academy.admin.teleconference.index') }}" class="academy-submenu-link {{ request()->routeIs('academy.admin.teleconference.*') ? 'active' : '' }}">Kelas Teleconference</a>
                    </div>
                </div>

                <!-- Bank Soal & Evaluasi -->
                <button class="academy-nav-link {{ $isEvaluasiActive ? 'text-dark fw-bold' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuEvaluasi" aria-expanded="{{ $isEvaluasiActive ? 'true' : 'false' }}">
                    <span class="academy-nav-left">
                        <i class="bi-clipboard-check" aria-hidden="true"></i>
                        <span>Quiz &amp; Evaluasi</span>
                    </span>
                    <i class="bi-chevron-down small text-muted" aria-hidden="true"></i>
                </button>
                <div class="collapse {{ $isEvaluasiActive ? 'show' : '' }}" id="menuEvaluasi">
                    <div class="academy-submenu">
                        <a href="{{ route('academy.admin.evaluasi.index') }}" class="academy-submenu-link {{ request()->routeIs('academy.admin.evaluasi.*') ? 'active' : '' }}">Quiz &amp; Evaluasi Akhir</a>
                        <a href="{{ route('academy.admin.soal.index') }}" class="academy-submenu-link {{ request()->routeIs('academy.admin.soal.*') ? 'active' : '' }}">Semua Bank Soal</a>
                        <a href="{{ route('academy.admin.peserta.index') }}" class="academy-submenu-link {{ request()->routeIs('academy.admin.peserta.*') ? 'active' : '' }}">Progres Peserta</a>
                        <a href="{{ route('academy.admin.sertifikat.index') }}" class="academy-submenu-link {{ request()->routeIs('academy.admin.sertifikat.*') ? 'active' : '' }}">
                            <span class="flex-grow-1">Sertifikat Kelulusan</span>
                            @if($pendingSertifikatCount > 0)
                                <span class="badge rounded-pill bg-warning text-dark ms-auto" style="font-size: 0.65rem;">{{ $pendingSertifikatCount }}</span>
                            @endif
                        </a>
                    </div>
                </div>

                <a href="{{ route('academy.admin.pendaftaran.index') }}" class="academy-nav-link {{ request()->routeIs('academy.admin.pendaftaran.*') ? 'active' : '' }}">
                    <span class="academy-nav-left">
                        <i class="bi-credit-card" aria-hidden="true"></i>
                        <span>Pendaftaran &amp; Bayar</span>
                    </span>
                    @if($pendingPembayaranCount > 0)
                        <span class="badge rounded-pill bg-warning text-dark" style="font-size: 0.7rem;">{{ $pendingPembayaranCount }}</span>
                    @endif
                </a>

                <div class="sidebar-section-label mt-2">Utilitas</div>
                <a href="{{ route('academy.admin.soal.template') }}" class="academy-nav-link">
                    <span class="academy-nav-left">
                        <i class="bi-file-earmark-excel" aria-hidden="true"></i>
                        <span>Template Soal Excel</span>
                    </span>
                </a>
            </nav>

            <div class="academy-sidebar-footer d-flex flex-column gap-2">
                <a href="{{ route('academy.home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-academy-outline justify-content-center w-100">
                    <i class="bi-globe" aria-hidden="true"></i>
                    <span>Lihat Landing Academy</span>
                </a>
                <a href="{{ route('admin.portal') }}" class="btn btn-sm btn-light border rounded-3 fw-semibold text-muted d-flex align-items-center justify-content-center gap-2">
                    <i class="bi-arrow-left-right" aria-hidden="true"></i>
                    <span>Pilih Jenjang (RA/TAUD)</span>
                </a>
                <div class="text-center d-none d-lg-block pt-1">
                    <button type="button" class="academy-sidebar-toggle-btn" id="btnMiniAcademySidebar" aria-label="Ciutkan atau perluas sidebar" title="Ciutkan / Perluas Menu">
                        <i class="bi-chevron-left" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="admin-main">
            <header class="academy-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn btn-light border d-lg-none" id="btnToggleSidebar" aria-controls="academySidebar" aria-expanded="false" aria-label="Buka menu navigasi">
                        <i class="bi-list fs-5" aria-hidden="true"></i>
                    </button>
                    <div>
                        <div class="fw-bold font-heading text-dark lh-1">@yield('page_title', 'Dashboard Al Futuh Academy')</div>
                        <small class="text-muted d-none d-sm-block">@yield('page_subtitle', 'Sistem Informasi Pembelajaran Online &amp; Sertifikasi')</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="badge-academy-navy d-none d-md-inline-flex align-items-center gap-1 small">
                        <i class="bi-mortarboard-fill" aria-hidden="true"></i> Academy LMS
                    </span>

                    <div class="dropdown">
                        <button class="btn btn-light border rounded-pill px-3 py-1 d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold" style="width: 28px; height: 28px; background-color: var(--academy-navy); font-size: 0.8rem;">
                                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                            </span>
                            <span class="small fw-semibold d-none d-sm-inline">{{ Auth::user()->name ?? 'Administrator' }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 p-2">
                            <li><a class="dropdown-item rounded-3 small" href="{{ route('admin.portal') }}"><i class="bi-arrow-left-right me-2 text-primary"></i>Pilih Jenjang (RA/TAUD/Academy)</a></li>
                            <li><a class="dropdown-item rounded-3 small" href="{{ route('home') }}"><i class="bi-grid me-2 text-success"></i>Portal Publik</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item rounded-3 small text-danger">
                                        <i class="bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="admin-content">
                @if(session('success'))
                    <div class="alert border-0 rounded-4 d-flex align-items-center justify-content-between gap-3 mb-4 shadow-sm" role="alert" style="background-color: #f2f8f4; border-left: 4px solid #1b6e42 !important;">
                        <div class="d-flex align-items-center gap-2 small text-dark fw-semibold">
                            <i class="bi-check-circle-fill fs-5" style="color: #1b6e42;" aria-hidden="true"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert border-0 rounded-4 d-flex align-items-center justify-content-between gap-3 mb-4 shadow-sm" role="alert" style="background-color: #fef2f2; border-left: 4px solid #dc2626 !important;">
                        <div class="d-flex align-items-center gap-2 small text-dark fw-semibold">
                            <i class="bi-exclamation-triangle-fill fs-5 text-danger" aria-hidden="true"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if(isset($errors) && $errors->any())
                    <div class="alert border-0 rounded-4 mb-4 shadow-sm" role="alert" style="background-color: #fef2f2; border-left: 4px solid #dc2626 !important;">
                        <div class="fw-bold small text-danger mb-1">Periksa kembali input Anda:</div>
                        <ul class="mb-0 small text-dark ps-3">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="admin-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>&copy; {{ date('Y') }} <strong>Al Futuh Online Academy</strong> &bull; Sekolah Islam Al Futuh Semin</div>
                <div class="text-muted">Semin, Gunungkidul</div>
            </footer>
        </div>
    </div>

    <a class="scroll-to-top" href="#page-top" id="btnScrollTop" aria-label="Kembali ke atas" title="Kembali ke atas">
        <i class="bi-chevron-up fs-5" aria-hidden="true"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/modern-select.js') }}?v=2" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var sidebar = document.getElementById('academySidebar');
            var backdrop = document.getElementById('sidebarBackdrop');
            var toggleBtn = document.getElementById('btnToggleSidebar');
            var miniBtn = document.getElementById('btnMiniAcademySidebar');
            var topBtn = document.getElementById('btnScrollTop');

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

            // Auto tooltip labels for minimized sidebar icons
            document.querySelectorAll('.academy-nav-link').forEach(function (el) {
                var span = el.querySelector('.academy-nav-left span');
                if (span && !el.getAttribute('title')) {
                    el.setAttribute('title', span.textContent.trim());
                }
            });

            if (localStorage.getItem('academy_sidebar_mini') === '1' && window.innerWidth >= 992) {
                document.body.classList.add('academy-sidebar-mini');
            }

            if (miniBtn) {
                miniBtn.addEventListener('click', function () {
                    var isMini = document.body.classList.toggle('academy-sidebar-mini');
                    localStorage.setItem('academy_sidebar_mini', isMini ? '1' : '0');
                });
            }

            // Expand sidebar when clicking a parent collapse button in mini mode
            document.querySelectorAll('.academy-nav-link[data-bs-toggle="collapse"]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (window.innerWidth >= 992 && document.body.classList.contains('academy-sidebar-mini')) {
                        document.body.classList.remove('academy-sidebar-mini');
                        localStorage.setItem('academy_sidebar_mini', '0');
                    }
                });
            });

            // Scroll to top visibility
            if (topBtn) {
                window.addEventListener('scroll', function () {
                    topBtn.classList.toggle('show', window.scrollY > 200);
                }, { passive: true });
                topBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
