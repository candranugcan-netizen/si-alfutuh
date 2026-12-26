<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>RA Al Futuh - @yield('title', 'Dashboard')</title>

    <link rel="icon" type="image/png" href="{{ asset('img/logo_ra.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('sbadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('sbadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        :root {
            --ra-green: #1b6e42;
            --ra-green-deep: #14532d;
            --ra-green-soft: #eef7f1;
            --ra-green-border: #c6e1d0;

            --ra-orange: #d96b1f;
            --ra-orange-deep: #9e4710;
            --ra-orange-soft: #fdf4ec;
            --ra-orange-border: #edd2ba;

            --ra-surface: #ffffff;
            --ra-canvas: #f5f7fa;
            --ra-heading: #0f172a;
            --ra-body: #334155;
            --ra-muted: #475569;
            --ra-border: #e2e8f0;
            --ra-border-strong: #cbd5e1;

            --ra-radius-sm: 8px;
            --ra-radius-md: 12px;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--ra-canvas);
            color: var(--ra-body);
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Outfit', sans-serif;
            color: var(--ra-heading);
            letter-spacing: -0.02em;
        }

        a[href], button, select, label[for] {
            cursor: pointer;
        }

        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 2px solid var(--ra-orange);
            outline-offset: 2px;
        }

        /* Sidebar Flat Light Theme (Fixed like TAUD & Academy) */
        .ra-sidebar-nav {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            height: 100dvh;
            width: 16.5rem;
            background-color: var(--ra-surface);
            border-right: 1px solid var(--ra-border);
            overflow-y: auto;
            overflow-x: hidden;
            transition: width 0.2s ease, transform 0.2s ease;
        }

        body.sidebar-toggled .ra-sidebar-nav {
            width: 6.25rem;
        }

        .ra-sidebar {
            background-color: var(--ra-surface) !important;
            background-image: none !important;
            border-right: none;
            width: 100% !important;
            min-height: 100% !important;
            transition: none;
        }

        .ra-sidebar.toggled {
            width: 100% !important;
        }

        body.sidebar-toggled .ra-sidebar .sidebar-brand-text,
        body.sidebar-toggled .ra-sidebar .sidebar-heading,
        body.sidebar-toggled .ra-sidebar .nav-item .nav-link[data-toggle="collapse"]::after {
            display: none !important;
        }

        body.sidebar-toggled .ra-sidebar .sidebar-brand {
            justify-content: center !important;
            padding: 1rem 0.5rem;
        }

        body.sidebar-toggled .ra-sidebar .nav-item .nav-link {
            flex-direction: column;
            justify-content: center;
            text-align: center;
            padding: 0.65rem 0.35rem;
        }

        body.sidebar-toggled .ra-sidebar .nav-item .nav-link i {
            margin-right: 0;
            font-size: 1.05rem;
        }

        body.sidebar-toggled .ra-sidebar .nav-item .nav-link span {
            font-size: 0.64rem;
            line-height: 1.15;
            margin-top: 0.2rem;
        }

        #wrapper #content-wrapper {
            background-color: var(--ra-canvas);
            margin-left: 16.5rem;
            min-height: 100dvh;
            min-width: 0;
            width: calc(100% - 16.5rem);
            padding-top: 4.5rem;
            overflow-x: clip;
            transition: margin-left 0.2s ease, width 0.2s ease;
        }

        body.sidebar-toggled #wrapper #content-wrapper {
            margin-left: 6.25rem;
            width: calc(100% - 6.25rem);
        }

        .ra-sidebar .sidebar-brand {
            height: auto;
            min-height: 4.5rem;
            padding: 1rem 1.1rem;
            border-bottom: 1px solid var(--ra-border);
            justify-content: flex-start !important;
            text-decoration: none;
        }

        .ra-sidebar.toggled .sidebar-brand {
            justify-content: center !important;
            padding: 1rem 0.5rem;
        }

        .ra-sidebar .sidebar-brand-logo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: contain;
            background-color: #ffffff;
            border: 1.5px solid var(--ra-green-border);
            padding: 3px;
            flex-shrink: 0;
        }

        .ra-sidebar .sidebar-brand-text {
            margin-left: 0.65rem;
            margin-right: 0;
            text-align: left;
            text-transform: none;
            letter-spacing: -0.01em;
            line-height: 1.15;
        }

        .ra-sidebar .brand-name {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            color: var(--ra-green-deep);
            display: block;
        }

        .ra-sidebar .brand-role {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--ra-orange-deep);
            display: block;
            margin-top: 2px;
        }

        .ra-sidebar .sidebar-divider {
            border-top: 1px solid var(--ra-border);
            margin: 0.65rem 1rem;
        }

        .ra-sidebar .sidebar-heading {
            color: #64748b;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 0.45rem 1rem 0.25rem;
        }

        .ra-sidebar .nav-item {
            margin: 0.1rem 0.65rem;
        }

        .ra-sidebar .nav-item .nav-link {
            width: 100%;
            padding: 0.65rem 0.85rem;
            min-height: 44px;
            display: flex;
            align-items: center;
            border-radius: var(--ra-radius-sm);
            color: #334155 !important;
            font-weight: 600;
            font-size: 0.88rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .ra-sidebar .nav-item .nav-link i {
            color: var(--ra-green);
            font-size: 0.95rem;
            width: 1.35rem;
            text-align: center;
            margin-right: 0.55rem;
            flex-shrink: 0;
        }

        .ra-sidebar .nav-item .nav-link:hover {
            background-color: var(--ra-green-soft);
            color: var(--ra-green-deep) !important;
        }

        .ra-sidebar .nav-item.active > .nav-link {
            background-color: var(--ra-green);
            color: #ffffff !important;
            font-weight: 700;
        }

        .ra-sidebar .nav-item.active > .nav-link i {
            color: #ffffff !important;
        }

        .ra-sidebar .nav-item .nav-link[data-toggle="collapse"]::after {
            color: #64748b;
            margin-left: auto;
            float: none;
        }

        .ra-sidebar .nav-item.active .nav-link[data-toggle="collapse"]::after {
            color: #ffffff;
        }

        .ra-sidebar .nav-item .collapse .collapse-inner,
        .ra-sidebar .nav-item .collapsing .collapse-inner {
            margin: 0.2rem 0 0.35rem 0.5rem;
            padding: 0.35rem;
            background-color: #f8fafc !important;
            border: 1px solid var(--ra-border);
            border-radius: var(--ra-radius-sm);
            box-shadow: none !important;
        }

        .ra-sidebar .nav-item .collapse .collapse-inner .collapse-item,
        .ra-sidebar .nav-item .collapsing .collapse-inner .collapse-item {
            padding: 0.48rem 0.75rem;
            margin: 0.1rem 0;
            border-radius: 6px;
            font-size: 0.84rem;
            font-weight: 500;
            color: #475569;
        }

        .ra-sidebar .nav-item .collapse .collapse-inner .collapse-item:hover,
        .ra-sidebar .nav-item .collapsing .collapse-inner .collapse-item:hover {
            background-color: var(--ra-green-soft);
            color: var(--ra-green-deep);
        }

        .ra-sidebar .nav-item .collapse .collapse-inner .collapse-item.active,
        .ra-sidebar .nav-item .collapsing .collapse-inner .collapse-item.active {
            background-color: var(--ra-orange-soft);
            color: var(--ra-orange-deep) !important;
            font-weight: 700;
        }

        .ra-sidebar.toggled .nav-item .nav-link {
            justify-content: center;
            padding: 0.65rem 0.4rem;
        }

        .ra-sidebar.toggled .nav-item .nav-link i {
            margin-right: 0;
            font-size: 1.05rem;
        }

        .ra-sidebar.toggled .nav-item .nav-link span {
            font-size: 0.65rem;
            margin-top: 0.15rem;
        }

        .ra-sidebar #sidebarToggle {
            background-color: #f1f5f9;
            border: 1px solid var(--ra-border) !important;
            color: var(--ra-muted);
            width: 2.25rem;
            height: 2.25rem;
        }

        .ra-sidebar #sidebarToggle:hover {
            background-color: var(--ra-green-soft);
            color: var(--ra-green-deep);
        }

        .ra-sidebar #sidebarToggle::after {
            color: inherit;
        }

        /* Topbar Fixed */
        .ra-topbar {
            background-color: var(--ra-surface);
            border-bottom: 1px solid var(--ra-border);
            height: 4.5rem;
            position: fixed !important;
            top: 0 !important;
            right: 0 !important;
            left: 16.5rem !important;
            z-index: 1020 !important;
            margin-bottom: 0 !important;
            box-shadow: none !important;
            transition: left 0.2s ease;
        }

        body.sidebar-toggled .ra-topbar {
            left: 6.25rem !important;
        }

        #content > main {
            padding-top: 1.5rem;
        }

        .ra-topbar .ra-topbar-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            color: var(--ra-heading);
            line-height: 1.2;
        }

        .ra-topbar .ra-topbar-sub {
            font-size: 0.76rem;
            color: var(--ra-muted);
        }

        .ra-avatar-initial {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background-color: var(--ra-green);
            color: #ffffff;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ra-user-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.35rem 0.75rem 0.35rem 0.4rem;
            min-height: 44px;
            border: 1px solid var(--ra-border);
            border-radius: var(--ra-radius-sm);
            background-color: #ffffff;
            color: var(--ra-heading);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .ra-user-btn:hover {
            background-color: #f8fafc;
            border-color: var(--ra-border-strong);
            color: var(--ra-heading);
            text-decoration: none;
        }

        /* Shared Flat Card & Button Helpers for Dashboard */
        .ra-card {
            background-color: var(--ra-surface);
            border: 1px solid var(--ra-border);
            border-radius: var(--ra-radius-md);
            box-shadow: none;
        }

        .btn-ra-primary {
            background-color: var(--ra-green);
            color: #ffffff;
            border: 1px solid var(--ra-green);
            border-radius: var(--ra-radius-sm);
            font-weight: 600;
            min-height: 40px;
        }

        .btn-ra-primary:hover {
            background-color: var(--ra-green-deep);
            border-color: var(--ra-green-deep);
            color: #ffffff;
        }

        .btn-ra-outline {
            background-color: #ffffff;
            color: var(--ra-green-deep);
            border: 1px solid var(--ra-green-border);
            border-radius: var(--ra-radius-sm);
            font-weight: 600;
            min-height: 40px;
        }

        .btn-ra-outline:hover {
            background-color: var(--ra-green-soft);
            border-color: var(--ra-green);
            color: var(--ra-green-deep);
        }

        .ra-footer {
            background-color: var(--ra-surface);
            border-top: 1px solid var(--ra-border);
            padding: 1rem 0;
            font-size: 0.82rem;
            color: var(--ra-muted);
        }

        .scroll-to-top {
            background-color: var(--ra-green);
        }

        .scroll-to-top:hover {
            background-color: var(--ra-green-deep);
        }

        @media (max-width: 767.98px) {
            .ra-sidebar-nav {
                width: 0;
                border-right: none;
                transform: translateX(-100%);
            }
            body.sidebar-toggled .ra-sidebar-nav {
                width: 16.5rem;
                border-right: 1px solid var(--ra-border);
                transform: translateX(0);
            }
            body.sidebar-toggled .ra-sidebar .sidebar-brand-text,
            body.sidebar-toggled .ra-sidebar .sidebar-heading,
            body.sidebar-toggled .ra-sidebar .nav-item .nav-link[data-toggle="collapse"]::after {
                display: block !important;
            }
            body.sidebar-toggled .ra-sidebar .sidebar-brand {
                justify-content: flex-start !important;
                padding: 1rem 1.1rem;
            }
            body.sidebar-toggled .ra-sidebar .nav-item .nav-link {
                flex-direction: row;
                justify-content: flex-start;
                text-align: left;
                padding: 0.65rem 0.85rem;
            }
            body.sidebar-toggled .ra-sidebar .nav-item .nav-link i {
                margin-right: 0.55rem;
                font-size: 0.95rem;
            }
            body.sidebar-toggled .ra-sidebar .nav-item .nav-link span {
                font-size: 0.88rem;
                margin-top: 0;
            }
            .ra-sidebar.toggled {
                width: 100% !important;
                overflow: visible;
            }
            #wrapper #content-wrapper,
            body.sidebar-toggled #wrapper #content-wrapper {
                margin-left: 0;
                width: 100%;
                padding-top: 4rem;
            }
            .ra-sidebar-backdrop {
                display: none;
                position: fixed;
                inset: 0;
                background-color: rgba(15, 23, 42, 0.4);
                z-index: 1035;
            }
            body.sidebar-toggled .ra-sidebar-backdrop {
                display: block;
            }
            .ra-topbar,
            body.sidebar-toggled .ra-topbar {
                left: 0 !important;
                height: 4rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
    </style>
    @stack('css')
</head>

<body id="page-top">
    <div class="ra-sidebar-backdrop" id="raSidebarBackdrop"></div>
    <div id="wrapper">
        @include('layouts.sidebar')

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                @include('layouts.topbar')

                <main class="container-fluid px-3 px-md-4 pb-4">
                    @yield('content')
                </main>
            </div>

            @include('layouts.footer')
        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top" aria-label="Kembali ke atas">
        <i class="fas fa-angle-up" aria-hidden="true"></i>
    </a>

    <script src="{{ asset('sbadmin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbadmin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('sbadmin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('sbadmin/js/sb-admin-2.min.js') }}"></script>
    <script>
        if (typeof $ !== 'undefined') {
            $(document).ajaxError(function(event, jqXHR, ajaxSettings, thrownError) {
                if (jqXHR.status === 419 || jqXHR.status === 401) {
                    window.location.href = "{{ route('login') }}?expired=1";
                }
            });

            // Mobile backdrop closes sidebar drawer when tapped or Escape pressed
            $('#raSidebarBackdrop').on('click', function() {
                $('body').removeClass('sidebar-toggled');
                $('.sidebar').removeClass('toggled');
            });
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && window.innerWidth < 768 && $('body').hasClass('sidebar-toggled')) {
                    $('body').removeClass('sidebar-toggled');
                    $('.sidebar').removeClass('toggled');
                }
            });
        }
    </script>
    @include('partials.modal-dokumen-siswa')
    @stack('scripts')
</body>
</html>
