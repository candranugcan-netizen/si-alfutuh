<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TAUD Al Futuh - @yield('title', 'Dashboard Admin')</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo_taud.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/modern-select.css') }}" rel="stylesheet">

    <style>
        :root {
            --taud-orange-deep: #9e4710;
            --taud-orange: #d96b1f;
            --taud-orange-light: #e07d38;
            --taud-orange-soft: #fdf6ef;
            --taud-orange-border: #edd7c3;

            --taud-green-deep: #14532d;
            --taud-green: #1b6e42;
            --taud-green-soft: #f2f8f4;
            --taud-green-border: #cce3d4;

            --text-dark: #1e293b;
            --text-body: #334155;
            --text-muted: #64748b;
            --bg-canvas: #f8fafc;
            --sidebar-width: 272px;

            --ms-accent: #d96b1f;
            --ms-accent-deep: #9e4710;
            --ms-accent-soft: #fdf6ef;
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

        .admin-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .taud-sidebar {
            width: var(--sidebar-width);
            background: #ffffff;
            border-right: 1px solid #ffedd5;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            transition: transform 0.25s ease;
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.03);
        }

        .taud-sidebar-header {
            padding: 1.15rem 1.25rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background-color: #ffffff;
        }

        .taud-sidebar-scroll {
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

        .taud-nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            padding: 0.62rem 0.85rem;
            border-radius: 0.75rem;
            color: #475569;
            font-weight: 600;
            font-size: 0.89rem;
            text-decoration: none;
            transition: all 0.2s ease;
            margin-bottom: 0.2rem;
            cursor: pointer;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
        }

        .taud-nav-link:hover {
            background-color: var(--taud-orange-soft);
            color: var(--taud-orange);
        }

        .taud-nav-link.active {
            background-color: var(--taud-orange);
            color: #ffffff !important;
        }

        .taud-nav-link.active i {
            color: #ffffff !important;
        }

        .taud-nav-left {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .taud-nav-left i {
            font-size: 1.05rem;
            color: var(--taud-orange);
            width: 20px;
            text-align: center;
        }

        .taud-submenu {
            padding-left: 1.5rem;
            margin-bottom: 0.35rem;
        }

        .taud-submenu-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 0.75rem;
            border-radius: 0.6rem;
            font-size: 0.84rem;
            font-weight: 500;
            color: #64748b;
            text-decoration: none;
            transition: all 0.15s ease;
            margin-bottom: 0.12rem;
        }

        .taud-submenu-link::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #cbd5e1;
            flex-shrink: 0;
        }

        .taud-submenu-link:hover {
            color: var(--taud-orange);
            background-color: #fffaf5;
        }

        .taud-submenu-link.active {
            color: var(--taud-green);
            background-color: var(--taud-green-soft);
            font-weight: 700;
        }

        .taud-submenu-link.active::before {
            background-color: var(--taud-green);
        }

        .taud-sidebar-footer {
            padding: 0.85rem;
            border-top: 1px solid #ffedd5;
            background-color: #fffaf5;
        }

        /* Main Area */
        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .taud-topbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0;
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
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            font-size: 0.82rem;
            color: #64748b;
        }

        /* Utility Cards & Badges */
        .taud-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.15rem;
            box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.04);
        }

        .badge-taud-orange {
            background-color: var(--taud-orange-soft);
            color: var(--taud-orange-deep);
            border: 1px solid var(--taud-orange-border);
            font-weight: 600;
            padding: 0.35em 0.7em;
            border-radius: 9999px;
        }

        .badge-taud-green {
            background-color: var(--taud-green-soft);
            color: var(--taud-green-deep);
            border: 1px solid var(--taud-green-border);
            font-weight: 600;
            padding: 0.35em 0.7em;
            border-radius: 9999px;
        }

        .badge-taud-muted {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            font-weight: 600;
            padding: 0.35em 0.7em;
            border-radius: 9999px;
        }

        .btn-taud-orange {
            background-color: var(--taud-orange);
            color: #ffffff;
            border: none;
            font-weight: 600;
            border-radius: 0.75rem;
            padding: 0.55rem 1.15rem;
            transition: all 0.2s ease;
        }
        .btn-taud-orange:hover {
            background-color: var(--taud-orange-deep);
            color: #ffffff;
        }

        .btn-taud-green {
            background-color: var(--taud-green);
            color: #ffffff;
            border: none;
            font-weight: 600;
            border-radius: 0.75rem;
            padding: 0.55rem 1.15rem;
            transition: all 0.2s ease;
        }
        .btn-taud-green:hover {
            background-color: var(--taud-green-deep);
            color: #ffffff;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1035;
        }

        @media (max-width: 991.98px) {
            .taud-sidebar {
                width: min(82vw, 280px);
                transform: translateX(-100%);
                overscroll-behavior: contain;
                -webkit-overflow-scrolling: touch;
            }
            .taud-sidebar.show {
                transform: translateX(0);
                box-shadow: 0 12px 32px rgba(15, 23, 42, 0.18);
            }
            .sidebar-backdrop.show {
                display: block;
            }
            .admin-main {
                margin-left: 0;
            }
            .admin-content {
                padding: 1rem 0.875rem 1.75rem;
            }
            .taud-topbar {
                padding: 0.65rem 0.875rem;
            }
            .taud-topbar .btn.d-lg-none {
                min-width: 42px;
                min-height: 42px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .taud-topbar small.text-muted {
                display: none;
            }
            .taud-nav-link {
                min-height: 46px;
                padding: 0.65rem 0.85rem;
            }
            .taud-submenu-link {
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
            .admin-content .taud-card.p-4 {
                padding: 1rem !important;
            }
        }

        /* Desktop Sidebar Minimize (Icon-only Rail) */
        .taud-sidebar-toggle-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .taud-sidebar-toggle-btn:hover {
            background-color: var(--taud-orange-soft);
            color: var(--taud-orange-deep);
            border-color: var(--taud-orange-border);
        }

        @media (min-width: 992px) {
            body.taud-sidebar-mini .taud-sidebar {
                width: 76px;
            }
            body.taud-sidebar-mini .admin-main {
                margin-left: 76px;
            }
            body.taud-sidebar-mini .taud-sidebar-header {
                justify-content: center;
                padding: 1rem 0.5rem;
            }
            body.taud-sidebar-mini .taud-sidebar-header > div,
            body.taud-sidebar-mini .sidebar-section-label,
            body.taud-sidebar-mini .taud-nav-link span span,
            body.taud-sidebar-mini .taud-nav-link > i.bi-chevron-down,
            body.taud-sidebar-mini .taud-nav-link .badge,
            body.taud-sidebar-mini .taud-submenu,
            body.taud-sidebar-mini .taud-sidebar-scroll .collapse,
            body.taud-sidebar-mini .taud-sidebar-footer .btn span {
                display: none !important;
            }
            body.taud-sidebar-mini .taud-sidebar-scroll {
                padding: 0.75rem 0;
            }
            body.taud-sidebar-mini .taud-nav-link {
                width: 44px;
                height: 44px;
                padding: 0;
                margin: 0.2rem auto;
                justify-content: center;
                border-radius: 10px;
            }
            body.taud-sidebar-mini .taud-nav-left {
                gap: 0;
                justify-content: center;
            }
            body.taud-sidebar-mini .taud-nav-left i {
                width: auto;
                font-size: 1.15rem;
                margin: 0;
            }
            body.taud-sidebar-mini .taud-sidebar-footer {
                padding: 0.75rem 0.5rem;
                align-items: center;
            }
            body.taud-sidebar-mini .taud-sidebar-footer .btn {
                width: 44px !important;
                height: 44px;
                padding: 0;
                justify-content: center;
            }
            body.taud-sidebar-mini .taud-sidebar-toggle-btn i {
                transform: rotate(180deg);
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
            border-color: var(--taud-orange);
            background-color: #fffcfb;
        }
        select.form-select:focus,
        select.form-control:focus {
            border-color: var(--taud-orange);
            box-shadow: 0 0 0 3px rgba(217, 107, 31, 0.14);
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
            background-color: var(--taud-orange-soft);
            color: var(--taud-orange-deep);
        }
        .dropdown-item.active,
        .dropdown-item:active {
            background-color: var(--taud-orange);
            color: #ffffff;
        }

        /* Scroll-to-top button (seperti RA) */
        .scroll-to-top {
            position: fixed;
            right: 1.25rem;
            bottom: 1.25rem;
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background-color: var(--taud-orange);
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
            background-color: var(--taud-orange-deep);
            color: #ffffff;
        }
        .scroll-to-top.show {
            display: inline-flex;
        }
    </style>
    @stack('css')
</head>
<body id="page-top">
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleTaudSidebar()"></div>

    <div class="admin-shell">
        <!-- Sidebar -->
        <aside class="taud-sidebar" id="taudSidebar">
            @php
                $isKomiteOnly = auth()->check()
                    && auth()->user()->hasRole('Komite')
                    && !auth()->user()->hasAnyRole(['Super Admin', 'Kepala Sekolah', 'Guru']);
            @endphp
            <a href="{{ $isKomiteOnly ? route('taud.admin.keuangan-komite.index') : route('taud.admin.dashboard') }}" class="taud-sidebar-header text-decoration-none">
                <img src="{{ asset('img/logo_taud.png') }}" alt="Logo TAUD" width="42" height="42" class="rounded-3 bg-white p-1 border" style="border-color: var(--taud-orange-border) !important; object-fit: contain;">
                <div>
                    <div class="font-heading fw-bold lh-1" style="color: var(--taud-orange-deep); font-size: 1.05rem;">TAUD Al Futuh</div>
                    <span class="badge bg-success-subtle text-success border border-success-subtle mt-1" style="font-size: 0.65rem;">
                        {{ $isKomiteOnly ? 'Komite TAUD' : 'Admin Panel' }}
                    </span>
                </div>
            </a>

            <div class="taud-sidebar-scroll">
                @if(!$isKomiteOnly)
                <a href="{{ route('taud.admin.dashboard') }}" class="taud-nav-link {{ request()->routeIs('taud.admin.dashboard') ? 'active' : '' }}">
                    <span class="taud-nav-left">
                        <i class="bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </span>
                </a>

                <div class="sidebar-section-label">Navigasi Menu</div>

                @php
                    $isMasterActive = request()->is('taud-admin/tahun-ajaran', 'taud-admin/kelas', 'taud-admin/guru', 'taud-admin/siswa', 'taud-admin/alumni');
                    $isAkademikActive = request()->is('taud-admin/akademik', 'taud-admin/absensi', 'taud-admin/kenaikan-kelas');
                    $isKeuanganActive = request()->routeIs('taud.admin.keuangan.*') || request()->is('taud-admin/keuangan-*');
                    $isInventarisActive = request()->is('taud-admin/inventaris-*');
                    $isKontenActive = request()->is('taud-admin/berita', 'taud-admin/parenting');
                @endphp

                <!-- Data Master -->
                <button class="taud-nav-link {{ $isMasterActive ? 'text-dark fw-bold' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuMaster" aria-expanded="{{ $isMasterActive ? 'true' : 'false' }}">
                    <span class="taud-nav-left">
                        <i class="bi-folder2-open"></i>
                        <span>Data Master</span>
                    </span>
                    <i class="bi-chevron-down small text-muted"></i>
                </button>
                <div class="collapse {{ $isMasterActive ? 'show' : '' }}" id="menuMaster">
                    <div class="taud-submenu">
                        <a href="{{ route('taud.admin.tahun-ajaran.index') }}" class="taud-submenu-link {{ request()->routeIs('taud.admin.tahun-ajaran.*') ? 'active' : '' }}">Tahun Ajaran</a>
                        <a href="{{ route('taud.admin.kelas.index') }}" class="taud-submenu-link {{ request()->routeIs('taud.admin.kelas.*') ? 'active' : '' }}">Data Kelas</a>
                        <a href="{{ route('taud.admin.guru.index') }}" class="taud-submenu-link {{ request()->routeIs('taud.admin.guru.*') ? 'active' : '' }}">Data Guru (GTK)</a>
                        <a href="{{ route('taud.admin.siswa.index') }}" class="taud-submenu-link {{ request()->routeIs('taud.admin.siswa.*') ? 'active' : '' }}">Data Siswa</a>
                        <a href="{{ route('taud.admin.alumni.index') }}" class="taud-submenu-link {{ request()->routeIs('taud.admin.alumni.*') ? 'active' : '' }}">Data Alumni</a>
                    </div>
                </div>

                <!-- Akademik -->
                <button class="taud-nav-link {{ $isAkademikActive ? 'text-dark fw-bold' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuAkademik" aria-expanded="{{ $isAkademikActive ? 'true' : 'false' }}">
                    <span class="taud-nav-left">
                        <i class="bi-book-half"></i>
                        <span>Akademik</span>
                    </span>
                    <i class="bi-chevron-down small text-muted"></i>
                </button>
                <div class="collapse {{ $isAkademikActive ? 'show' : '' }}" id="menuAkademik">
                    <div class="taud-submenu">
                        <a href="{{ route('taud.admin.module', 'akademik') }}" class="taud-submenu-link {{ request()->is('taud-admin/akademik') ? 'active' : '' }}">Data Akademik</a>
                        <a href="{{ route('taud.admin.absensi.index') }}" class="taud-submenu-link {{ request()->routeIs('taud.admin.absensi.*') ? 'active' : '' }}">Absensi Siswa</a>
                        <a href="{{ route('taud.admin.kenaikan-kelas.index') }}" class="taud-submenu-link {{ request()->routeIs('taud.admin.kenaikan-kelas.*') ? 'active' : '' }}">Kenaikan Kelas</a>
                    </div>
                </div>

                <!-- Keuangan -->
                <button class="taud-nav-link {{ $isKeuanganActive ? 'text-dark fw-bold' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuKeuangan" aria-expanded="{{ $isKeuanganActive ? 'true' : 'false' }}">
                    <span class="taud-nav-left">
                        <i class="bi-wallet2"></i>
                        <span>Keuangan</span>
                    </span>
                    <i class="bi-chevron-down small text-muted"></i>
                </button>
                <div class="collapse {{ $isKeuanganActive ? 'show' : '' }}" id="menuKeuangan">
                    <div class="taud-submenu">
                        <a href="{{ route('taud.admin.keuangan.kategori.index') }}" class="taud-submenu-link {{ request()->routeIs('taud.admin.keuangan.kategori.*') ? 'active' : '' }}">Kategori Transaksi</a>
                        <a href="{{ route('taud.admin.keuangan.transaksi.index') }}" class="taud-submenu-link {{ request()->routeIs('taud.admin.keuangan.transaksi.*') ? 'active' : '' }}">Buku Kas</a>
                    </div>
                </div>

                <!-- Inventaris -->
                <button class="taud-nav-link {{ $isInventarisActive ? 'text-dark fw-bold' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuInventaris" aria-expanded="{{ $isInventarisActive ? 'true' : 'false' }}">
                    <span class="taud-nav-left">
                        <i class="bi-box-seam"></i>
                        <span>Inventaris</span>
                    </span>
                    <i class="bi-chevron-down small text-muted"></i>
                </button>
                <div class="collapse {{ $isInventarisActive ? 'show' : '' }}" id="menuInventaris">
                    <div class="taud-submenu">
                        <a href="{{ route('taud.admin.module', 'inventaris-kategori') }}" class="taud-submenu-link {{ request()->is('taud-admin/inventaris-kategori') ? 'active' : '' }}">Kategori Barang</a>
                        <a href="{{ route('taud.admin.module', 'inventaris-ruangan') }}" class="taud-submenu-link {{ request()->is('taud-admin/inventaris-ruangan') ? 'active' : '' }}">Ruangan</a>
                        <a href="{{ route('taud.admin.module', 'inventaris-pencatatan') }}" class="taud-submenu-link {{ request()->is('taud-admin/inventaris-pencatatan') ? 'active' : '' }}">Pendataan</a>
                        <a href="{{ route('taud.admin.module', 'inventaris-peminjaman') }}" class="taud-submenu-link {{ request()->is('taud-admin/inventaris-peminjaman') ? 'active' : '' }}">Peminjaman</a>
                    </div>
                </div>

                <!-- E-Rapor -->
                <a href="{{ route('taud.admin.module', 'erapor') }}" class="taud-nav-link {{ request()->is('taud-admin/erapor') ? 'active' : '' }}">
                    <span class="taud-nav-left">
                        <i class="bi-award"></i>
                        <span>E-Rapor</span>
                    </span>
                </a>

                <!-- Kelola Konten -->
                <button class="taud-nav-link {{ $isKontenActive ? 'text-dark fw-bold' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#menuKonten" aria-expanded="{{ $isKontenActive ? 'true' : 'false' }}">
                    <span class="taud-nav-left">
                        <i class="bi-newspaper"></i>
                        <span>Kelola Konten</span>
                    </span>
                    <i class="bi-chevron-down small text-muted"></i>
                </button>
                <div class="collapse {{ $isKontenActive ? 'show' : '' }}" id="menuKonten">
                    <div class="taud-submenu">
                        <a href="{{ route('taud.admin.berita.index') }}" class="taud-submenu-link {{ request()->routeIs('taud.admin.berita.*') ? 'active' : '' }}">Berita Publik</a>
                        <a href="{{ route('taud.admin.parenting.index') }}" class="taud-submenu-link {{ request()->routeIs('taud.admin.parenting.*') ? 'active' : '' }}">Ruang Edukasi Ortu</a>
                    </div>
                </div>

                <!-- Absensi Guru -->
                <a href="{{ route('taud.admin.absensi-guru.index') }}" class="taud-nav-link {{ request()->routeIs('taud.admin.absensi-guru.*') ? 'active' : '' }}">
                    <span class="taud-nav-left">
                        <i class="bi-person-check"></i>
                        <span>Absensi Guru</span>
                    </span>
                </a>

                <!-- PPDB -->
                <a href="{{ route('taud.admin.ppdb.index') }}" class="taud-nav-link {{ request()->routeIs('taud.admin.ppdb.*') ? 'active' : '' }}">
                    <span class="taud-nav-left">
                        <i class="bi-person-plus"></i>
                        <span>PPDB</span>
                    </span>
                </a>
                @endif

                <!-- Keuangan Komite -->
                <a href="{{ route('taud.admin.keuangan-komite.index') }}" class="taud-nav-link {{ request()->routeIs('taud.admin.keuangan-komite.*') ? 'active' : '' }}">
                    <span class="taud-nav-left">
                        <i class="bi-cash-coin"></i>
                        <span>Keuangan Komite</span>
                    </span>
                </a>
            </div>

            <div class="taud-sidebar-footer d-flex flex-column gap-2">
                <a href="{{ route('taud.home') }}" class="btn btn-sm btn-outline-success rounded-3 fw-semibold d-flex align-items-center justify-content-center gap-2">
                    <i class="bi-globe"></i>
                    <span>Lihat Landing TAUD</span>
                </a>
                @if(!$isKomiteOnly)
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light border rounded-3 fw-semibold text-muted d-flex align-items-center justify-content-center gap-2">
                    <i class="bi-arrow-left-right"></i>
                    <span>Beralih ke Admin RA</span>
                </a>
                @endif
                <div class="text-center d-none d-lg-block pt-1">
                    <button type="button" class="taud-sidebar-toggle-btn" id="btnMiniTaudSidebar" aria-label="Ciutkan atau perluas sidebar" title="Ciutkan / Perluas Menu">
                        <i class="bi-chevron-left" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="admin-main">
            <header class="taud-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-light border d-lg-none" type="button" onclick="toggleTaudSidebar()">
                        <i class="bi-list fs-5"></i>
                    </button>
                    <div>
                        <div class="fw-bold font-heading text-dark lh-1">@yield('page_title', 'Dashboard TAUD')</div>
                        <small class="text-muted">@yield('page_subtitle', 'Sistem Informasi Tahfidz Anak Usia Dini Al Futuh')</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    @if(!$isKomiteOnly)
                        @php
                            $activeTaudTA = \App\Models\TaudTahunAkademik::getActive();
                        @endphp
                        <a href="{{ route('taud.admin.tahun-ajaran.index') }}" class="text-decoration-none badge-taud-green d-none d-md-inline-flex align-items-center gap-1 small" title="Kelola Tahun Akademik TAUD">
                            <i class="bi-calendar2-check"></i>
                            @if($activeTaudTA)
                                {{ $activeTaudTA->tahun_ajaran }} &bull; {{ $activeTaudTA->semester }}
                            @else
                                Atur Tahun Akademik
                            @endif
                        </a>
                    @endif

                    <div class="dropdown">
                        <button class="btn btn-light border rounded-pill px-3 py-1 d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold" style="width: 28px; height: 28px; background: var(--taud-orange); font-size: 0.8rem;">
                                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                            </span>
                            <span class="small fw-semibold d-none d-sm-inline">{{ Auth::user()->name ?? 'Administrator' }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 p-2">
                            @if(!$isKomiteOnly)
                                <li><a class="dropdown-item rounded-3 small" href="{{ route('admin.portal') }}"><i class="bi-arrow-left-right me-2 text-warning"></i>Pilih Jenjang (TAUD / RA)</a></li>
                                <li><a class="dropdown-item rounded-3 small" href="{{ route('home') }}"><i class="bi-grid me-2 text-success"></i>Portal Publik</a></li>
                                <li><a class="dropdown-item rounded-3 small" href="{{ route('dashboard') }}"><i class="bi-building me-2 text-primary"></i>Admin RA Al Futuh</a></li>
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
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
                @yield('content')
            </main>

            <footer class="admin-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>&copy; {{ date('Y') }} <strong>TAUD Al Futuh</strong> &bull; Sekolah Islam Al Futuh Semin</div>
                <div class="text-muted">UI Admin TAUD (Mode Preview Antarmuka)</div>
            </footer>
        </div>
    </div>

    <a class="scroll-to-top" href="#page-top" id="btnScrollTop" aria-label="Kembali ke atas" title="Kembali ke atas">
        <i class="bi-chevron-up fs-5" aria-hidden="true"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/modern-select.js') }}?v=2" defer></script>
    <script>
        function toggleTaudSidebar() {
            document.getElementById('taudSidebar').classList.toggle('show');
            document.getElementById('sidebarBackdrop').classList.toggle('show');
        }

        document.addEventListener('DOMContentLoaded', function () {
            var miniBtn = document.getElementById('btnMiniTaudSidebar');
            var topBtn = document.getElementById('btnScrollTop');

            // Auto tooltip labels for minimized sidebar icons
            document.querySelectorAll('.taud-nav-link').forEach(function (el) {
                var span = el.querySelector('.taud-nav-left span');
                if (span && !el.getAttribute('title')) {
                    el.setAttribute('title', span.textContent.trim());
                }
            });

            if (localStorage.getItem('taud_sidebar_mini') === '1' && window.innerWidth >= 992) {
                document.body.classList.add('taud-sidebar-mini');
            }

            if (miniBtn) {
                miniBtn.addEventListener('click', function () {
                    var isMini = document.body.classList.toggle('taud-sidebar-mini');
                    localStorage.setItem('taud_sidebar_mini', isMini ? '1' : '0');
                });
            }

            // Expand sidebar when clicking a parent collapse button in mini mode
            document.querySelectorAll('.taud-nav-link[data-bs-toggle="collapse"]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (window.innerWidth >= 992 && document.body.classList.contains('taud-sidebar-mini')) {
                        document.body.classList.remove('taud-sidebar-mini');
                        localStorage.setItem('taud_sidebar_mini', '0');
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
