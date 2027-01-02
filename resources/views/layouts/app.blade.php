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
    <link href="{{ asset('css/modern-select.css') }}" rel="stylesheet">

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

            --ms-accent: #1b6e42;
            --ms-accent-deep: #14532d;
            --ms-accent-soft: #eef7f1;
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
            width: 4.75rem;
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
        body.sidebar-toggled .ra-sidebar .nav-item .nav-link span,
        body.sidebar-toggled .ra-sidebar .nav-item .nav-link[data-toggle="collapse"]::after {
            display: none !important;
        }

        body.sidebar-toggled .ra-sidebar .sidebar-brand {
            justify-content: center !important;
            padding: 1rem 0 !important;
            width: 100%;
        }

        body.sidebar-toggled .ra-sidebar .sidebar-divider {
            margin: 0.5rem 0.85rem;
        }

        body.sidebar-toggled .ra-sidebar .nav-item {
            margin: 0.2rem 0 !important;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        body.sidebar-toggled .ra-sidebar .nav-item .nav-link {
            width: 44px !important;
            height: 44px !important;
            min-height: 44px !important;
            padding: 0 !important;
            margin: 0 auto !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-radius: 10px;
        }

        body.sidebar-toggled .ra-sidebar .nav-item .nav-link i {
            margin: 0 !important;
            padding: 0 !important;
            width: auto !important;
            font-size: 1.08rem !important;
            line-height: 1 !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        body.sidebar-toggled .ra-sidebar .nav-item .collapse {
            display: none !important;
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
            margin-left: 4.75rem;
            width: calc(100% - 4.75rem);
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
            padding: 0;
        }

        .ra-sidebar.toggled .nav-item .nav-link i {
            margin-right: 0;
            font-size: 1.08rem;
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
            left: 4.75rem !important;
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

        /* Global Flat Polish Layer for All RA Admin Pages */
        main .card {
            background-color: var(--ra-surface);
            border: 1px solid var(--ra-border) !important;
            border-radius: var(--ra-radius-md) !important;
            box-shadow: none !important;
        }
        main .card-header {
            background-color: var(--ra-surface) !important;
            border-bottom: 1px solid var(--ra-border) !important;
            padding: 0.95rem 1.25rem;
            border-radius: var(--ra-radius-md) var(--ra-radius-md) 0 0 !important;
        }
        main .card-header h6,
        main .card-header .h6 {
            font-family: 'Outfit', sans-serif;
            font-weight: 700 !important;
            color: var(--ra-heading) !important;
            font-size: 0.98rem;
        }
        main .card-body {
            padding: 1.25rem;
        }
        main .card.border-left-primary,
        main .card.border-left-success,
        main .card.border-left-info,
        main .card.border-left-warning,
        main .card.border-left-danger {
            border-left-width: 1px !important;
            border-left-color: var(--ra-border) !important;
        }
        main .table {
            color: var(--ra-body);
            font-size: 0.875rem;
        }
        main .table thead th {
            background-color: #f8fafc;
            color: var(--ra-muted);
            border-top: none;
            border-bottom: 1px solid var(--ra-border) !important;
            font-weight: 700;
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            vertical-align: middle;
        }
        main .table td,
        main .table th {
            border-color: var(--ra-border);
            vertical-align: middle;
        }
        main .table-bordered {
            border: 1px solid var(--ra-border);
        }
        main .btn {
            border-radius: var(--ra-radius-sm);
            font-weight: 600;
            box-shadow: none !important;
        }
        main .btn-success {
            background-color: var(--ra-green);
            border-color: var(--ra-green);
        }
        main .btn-success:hover {
            background-color: var(--ra-green-deep);
            border-color: var(--ra-green-deep);
        }
        main .btn-outline-success {
            color: var(--ra-green-deep);
            border-color: var(--ra-green-border);
        }
        main .btn-outline-success:hover {
            background-color: var(--ra-green);
            border-color: var(--ra-green);
            color: #ffffff;
        }
        main .form-control,
        main .custom-select {
            border-radius: var(--ra-radius-sm);
            border-color: var(--ra-border-strong);
            color: var(--ra-heading);
        }
        main .form-control:focus,
        main .custom-select:focus {
            border-color: var(--ra-green);
            box-shadow: 0 0 0 3px rgba(27, 110, 66, 0.12);
        }
        /* Modern Custom Select & Dropdown Menus */
        select.form-control,
        select.custom-select,
        select.form-select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-color: #ffffff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2.25' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 15px 15px;
            padding-right: 2.35rem !important;
            border: 1px solid var(--ra-border-strong);
            border-radius: var(--ra-radius-sm);
            color: var(--ra-heading);
            font-weight: 500;
            cursor: pointer;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }
        select.form-control:hover,
        select.custom-select:hover,
        select.form-select:hover {
            border-color: var(--ra-green);
            background-color: #fafcfb;
        }
        select.form-control:focus,
        select.custom-select:focus,
        select.form-select:focus {
            border-color: var(--ra-green);
            box-shadow: 0 0 0 3px rgba(27, 110, 66, 0.14);
            outline: none;
        }
        select.form-control:disabled,
        select.custom-select:disabled {
            background-color: #f1f5f9;
            color: #94a3b8;
            cursor: not-allowed;
        }
        .dropdown-menu {
            border: 1px solid var(--ra-border) !important;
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
            color: var(--ra-body);
            transition: background-color 0.12s ease, color 0.12s ease;
        }
        .dropdown-item:hover,
        .dropdown-item:focus {
            background-color: var(--ra-green-soft);
            color: var(--ra-green-deep);
        }
        .dropdown-item.active,
        .dropdown-item:active {
            background-color: var(--ra-green);
            color: #ffffff;
        }
        .dropdown-divider {
            border-top-color: var(--ra-border);
            margin: 0.35rem 0;
        }
        /* Modern File Upload Dropzone / Button */
        .ra-file-upload {
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.85rem;
            border: 1.5px dashed var(--ra-border-strong);
            border-radius: var(--ra-radius-sm);
            background-color: #f8fafc;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
            min-height: 54px;
            margin: 0;
        }
        .ra-file-upload:hover {
            border-color: var(--ra-green);
            background-color: var(--ra-green-soft);
        }
        .ra-file-upload input[type="file"] {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        .ra-file-upload-btn {
            background-color: var(--ra-green);
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.42rem 0.85rem;
            border-radius: 6px;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            flex-shrink: 0;
        }
        .ra-file-upload:hover .ra-file-upload-btn {
            background-color: var(--ra-green-deep);
        }
        .ra-file-upload-meta {
            min-width: 0;
            flex: 1 1 auto;
        }
        .ra-file-upload-name {
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--ra-heading);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .ra-file-upload-hint {
            font-size: 0.74rem;
            color: var(--ra-muted);
        }
        main .badge {
            border-radius: 6px;
            font-weight: 600;
            padding: 0.35em 0.65em;
        }
        main .alert {
            border-radius: var(--ra-radius-sm);
            font-size: 0.88rem;
        }
        .modal-content {
            border: 1px solid var(--ra-border);
            border-radius: var(--ra-radius-md) !important;
            box-shadow: 0 16px 40px -12px rgba(15, 23, 42, 0.18) !important;
        }
        .modal-header {
            border-bottom: 1px solid var(--ra-border);
        }
        .modal-footer {
            border-top: 1px solid var(--ra-border);
        }
        main .pagination {
            flex-wrap: wrap;
            gap: 0.25rem;
        }
        main .page-item.active .page-link {
            background-color: var(--ra-green);
            border-color: var(--ra-green);
        }
        main .page-link {
            color: var(--ra-green-deep);
            border-radius: 6px;
            border-color: var(--ra-border);
        }
        main .table-responsive {
            -webkit-overflow-scrolling: touch;
        }

        @media (max-width: 767.98px) {
            .ra-sidebar-nav {
                width: min(82vw, 280px);
                border-right: 1px solid var(--ra-border);
                transform: translateX(-100%);
                box-shadow: none;
                overscroll-behavior: contain;
                -webkit-overflow-scrolling: touch;
            }
            body.sidebar-toggled .ra-sidebar-nav {
                width: min(82vw, 280px);
                border-right: 1px solid var(--ra-border);
                transform: translateX(0);
                box-shadow: 0 12px 32px rgba(15, 23, 42, 0.16);
            }
            .ra-sidebar,
            .ra-sidebar.toggled {
                width: 100% !important;
                overflow: visible;
                padding-bottom: 1.5rem;
            }
            .ra-sidebar .sidebar-brand,
            body.sidebar-toggled .ra-sidebar .sidebar-brand {
                justify-content: space-between !important;
                padding: 0.9rem 1rem !important;
                min-height: 4rem;
            }
            .ra-sidebar .sidebar-brand-text,
            body.sidebar-toggled .ra-sidebar .sidebar-brand-text {
                display: block !important;
                margin-left: 0.65rem;
            }
            .ra-sidebar .sidebar-heading,
            body.sidebar-toggled .ra-sidebar .sidebar-heading {
                display: block !important;
                padding: 0.65rem 1rem 0.3rem;
                text-align: left !important;
                font-size: 0.68rem;
            }
            .ra-sidebar .sidebar-divider,
            body.sidebar-toggled .ra-sidebar .sidebar-divider {
                margin: 0.5rem 1rem;
            }
            .ra-sidebar .nav-item,
            body.sidebar-toggled .ra-sidebar .nav-item {
                margin: 0.12rem 0.65rem !important;
                width: auto !important;
                display: block !important;
            }
            .ra-sidebar .nav-item .nav-link,
            body.sidebar-toggled .ra-sidebar .nav-item .nav-link {
                width: 100% !important;
                height: auto !important;
                min-height: 46px !important;
                padding: 0.65rem 0.85rem !important;
                margin: 0 !important;
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                justify-content: flex-start !important;
                text-align: left !important;
                border-radius: var(--ra-radius-sm);
            }
            .ra-sidebar .nav-item .nav-link i,
            body.sidebar-toggled .ra-sidebar .nav-item .nav-link i {
                margin: 0 0.65rem 0 0 !important;
                width: 1.35rem !important;
                font-size: 1rem !important;
                text-align: center !important;
                flex-shrink: 0;
            }
            .ra-sidebar .nav-item .nav-link span,
            body.sidebar-toggled .ra-sidebar .nav-item .nav-link span {
                display: inline !important;
                font-size: 0.9rem !important;
                line-height: 1.25 !important;
                margin-top: 0 !important;
            }
            .ra-sidebar .nav-item .nav-link[data-toggle="collapse"]::after,
            body.sidebar-toggled .ra-sidebar .nav-item .nav-link[data-toggle="collapse"]::after {
                display: inline-block !important;
                margin-left: auto !important;
                float: none !important;
                width: auto !important;
                line-height: 1 !important;
                font-size: 0.8rem;
            }
            .ra-sidebar .nav-item .collapse,
            body.sidebar-toggled .ra-sidebar .nav-item .collapse {
                position: static !important;
                left: auto !important;
                top: auto !important;
                width: 100% !important;
                margin: 0 !important;
                animation: none !important;
            }
            .ra-sidebar .nav-item .collapse:not(.show),
            body.sidebar-toggled .ra-sidebar .nav-item .collapse:not(.show) {
                display: none !important;
            }
            .ra-sidebar .nav-item .collapse.show,
            body.sidebar-toggled .ra-sidebar .nav-item .collapse.show {
                display: block !important;
            }
            .ra-sidebar .nav-item .collapse .collapse-inner,
            .ra-sidebar .nav-item .collapsing .collapse-inner {
                margin: 0.25rem 0 0.35rem 0.5rem !important;
                padding: 0.35rem !important;
                min-width: 0 !important;
            }
            .ra-sidebar .nav-item .collapse .collapse-inner .collapse-item,
            .ra-sidebar .nav-item .collapsing .collapse-inner .collapse-item {
                padding: 0.6rem 0.8rem !important;
                min-height: 42px;
                display: flex;
                align-items: center;
                font-size: 0.88rem !important;
            }
            #wrapper #content-wrapper,
            body.sidebar-toggled #wrapper #content-wrapper {
                margin-left: 0;
                width: 100%;
                padding-top: 4rem;
            }
            #content > main {
                padding: 1rem 0.875rem 1.75rem !important;
            }
            .ra-sidebar-backdrop {
                display: none;
                position: fixed;
                inset: 0;
                background-color: rgba(15, 23, 42, 0.45);
                z-index: 1035;
            }
            body.sidebar-toggled .ra-sidebar-backdrop {
                display: block;
            }
            .ra-topbar,
            body.sidebar-toggled .ra-topbar {
                left: 0 !important;
                height: 4rem;
                padding: 0 0.875rem !important;
            }
            .ra-user-btn {
                padding: 0.3rem;
                min-width: 42px;
                min-height: 42px;
                justify-content: center;
            }
            .ra-user-btn.dropdown-toggle::after {
                display: none;
            }
            .scroll-to-top {
                right: 1rem;
                bottom: 1rem;
                width: 44px;
                height: 44px;
                line-height: 44px;
            }
            .ra-footer {
                padding: 0.9rem 0.5rem;
                font-size: 0.78rem;
                text-align: center;
            }
            /* Global Mobile Ergonomics for All RA Admin Subpages */
            main > .container-fluid {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            main h1.h3,
            main .h3 {
                font-size: 1.25rem;
                line-height: 1.25;
            }
            main .card-header {
                padding: 0.85rem 1rem;
            }
            main .card-body {
                padding: 1rem;
            }
            main .table {
                font-size: 0.82rem;
            }
            main .table thead th,
            main .table td {
                padding: 0.65rem 0.75rem;
                white-space: nowrap;
            }
            main .table td.text-wrap,
            main .table td .text-wrap {
                white-space: normal;
            }
            main .form-control,
            main .custom-select {
                min-height: 42px;
                font-size: 16px;
            }
            main .form-control-sm,
            main .custom-select-sm {
                min-height: 38px;
                font-size: 14px;
            }
            main .btn-sm {
                min-height: 36px;
                padding: 0.35rem 0.7rem;
            }
            main .d-sm-flex.justify-content-between {
                display: flex !important;
                flex-direction: column;
                align-items: flex-start !important;
                gap: 0.65rem;
            }
            main .d-sm-flex.justify-content-between > .btn,
            main .d-sm-flex.justify-content-between > a.btn {
                width: 100%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-height: 42px;
            }
            .modal-dialog {
                margin: 0.65rem;
            }
            .modal-header,
            .modal-body,
            .modal-footer {
                padding: 0.9rem 1rem;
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
        // Nonaktifkan handler resize bawaan SB Admin 2 yang otomatis menambahkan
        // class `sidebar-toggled` saat lebar layar < 480px (penyebab sidebar
        // muncul sendiri ketika keyboard virtual HP terbuka saat mengisi form).
        if (typeof $ !== 'undefined') {
            $(window).off('resize');
            if (window.innerWidth < 768) {
                $('body').removeClass('sidebar-toggled');
                $('.sidebar').removeClass('toggled');
            }
        }
    </script>
    <script src="{{ asset('js/modern-select.js') }}?v=2" defer></script>
    <script>
        if (typeof $ !== 'undefined') {
            $(document).ajaxError(function(event, jqXHR, ajaxSettings, thrownError) {
                if (jqXHR.status === 419 || jqXHR.status === 401) {
                    window.location.href = "{{ route('login') }}?expired=1";
                }
            });

            // Mobile backdrop & close button close sidebar drawer when tapped or Escape pressed
            $('#raSidebarBackdrop, #raSidebarCloseMobile').on('click', function() {
                $('body').removeClass('sidebar-toggled');
                $('.sidebar').removeClass('toggled');
            });
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && window.innerWidth < 768 && $('body').hasClass('sidebar-toggled')) {
                    $('body').removeClass('sidebar-toggled');
                    $('.sidebar').removeClass('toggled');
                }
            });

            // Auto tooltip labels when sidebar is minimized + expand when clicking a parent menu
            $('.ra-sidebar .nav-item .nav-link').each(function() {
                var label = $.trim($(this).find('span').first().text());
                if (label && !$(this).attr('title')) {
                    $(this).attr('title', label);
                }
            });
            $('.ra-sidebar .nav-item .nav-link[data-toggle="collapse"]').on('click', function() {
                if (window.innerWidth >= 768 && $('body').hasClass('sidebar-toggled')) {
                    $('body').removeClass('sidebar-toggled');
                    $('.sidebar').removeClass('toggled');
                }
            });

            // Live filename & size preview for .ra-file-upload inputs
            $(document).on('change', '.ra-file-upload input[type="file"]', function() {
                var $wrap = $(this).closest('.ra-file-upload');
                var file = this.files && this.files[0];
                if (file) {
                    var sizeText = file.size >= 1048576
                        ? (file.size / 1048576).toFixed(2) + ' MB'
                        : Math.max(1, Math.round(file.size / 1024)) + ' KB';
                    $wrap.find('.ra-file-upload-name').text(file.name);
                    $wrap.find('.ra-file-upload-hint').text('Ukuran: ' + sizeText + ' • Siap diunggah');
                    $wrap.css({ 'border-color': '#1b6e42', 'background-color': '#eef7f1' });
                } else {
                    var defaultName = $wrap.data('default-name') || 'Belum ada file dipilih';
                    var defaultHint = $wrap.data('default-hint') || 'Format: JPG, PNG, WEBP, atau PDF (maks. 10 MB)';
                    $wrap.find('.ra-file-upload-name').text(defaultName);
                    $wrap.find('.ra-file-upload-hint').text(defaultHint);
                    $wrap.css({ 'border-color': '', 'background-color': '' });
                }
            });
        }
    </script>
    @include('partials.modal-dokumen-siswa')
    @stack('scripts')
</body>
</html>
