<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KARDUS - Kelola Arsip, Dokumen, dan Urusan Surat') | BKK Tarakan</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kardus-icon.png') }}?v=2">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <!-- Tom Select Live Search CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">

    <style>
        :root {
            --app-font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --code-font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;

            /* Clean & Colorful SaaS Design System (Reference Exact Match) */
            --navy-950: #111827;
            --navy-900: #22c55e;
            --navy-800: #16a34a;
            --navy-700: #15803d;
            --navy-600: #2563eb;
            --navy-500: #38bdf8;
            --navy-400: #4ade80;
            --navy-200: #bbf7d0;
            --navy-100: #dcfce7;
            --navy-50: #f0fdf4;

            --royal-navy: #162a68;
            --royal-navy-mid: #1e3a8a;
            --royal-navy-soft: #eff6ff;
            --royal-navy-border: #dbeafe;

            /* Token aliases */
            --srikandi-cyan: #22c55e;
            --srikandi-cyan-hover: #16a34a;
            --srikandi-red: #162a68;

            --sidebar-bg: #ffffff;
            --sidebar-border: #eef1f6;
            --sidebar-text: #374151;
            --body-bg: #f6f8fc;
            --topbar-bg: #f6f8fc;
            --topbar-border: transparent;
            --card-border: #eceff5;
            --text-primary: #111827;
            --text-secondary: #4b5563;
            --text-muted: #6b7280;
            --sidebar-width: 248px;
            --sidebar-collapsed-width: 78px;
        }

        html, body {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: var(--app-font);
            background-color: var(--body-bg);
            color: var(--text-primary);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            font-variant-numeric: tabular-nums;
        }

        a {
            color: var(--royal-navy-mid);
        }

        a:hover {
            color: var(--navy-800);
        }

        /* Unified Fresh Green & Royal Ink Utility Classes */
        .text-navy,
        .text-slate-800,
        .text-slate-900 {
            color: #111827 !important;
        }

        .text-emerald {
            color: #16a34a !important;
        }

        .text-slate-700 {
            color: var(--text-secondary) !important;
        }

        .bg-navy {
            background-color: var(--royal-navy) !important;
        }

        .bg-emerald {
            background-color: var(--navy-900) !important;
        }

        .btn-navy,
        .btn-emerald {
            background: linear-gradient(135deg, #22c55e 0%, #27d36c 100%) !important;
            border-color: #22c55e !important;
            color: #ffffff !important;
            font-weight: 600;
            border-radius: 10px;
            box-shadow: 0 6px 16px -6px rgba(34, 197, 94, 0.55);
            transition: background 0.16s ease, box-shadow 0.16s ease, transform 0.12s ease;
        }

        .btn-navy:hover,
        .btn-emerald:hover,
        .btn-navy:focus,
        .btn-emerald:focus {
            background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%) !important;
            border-color: #16a34a !important;
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 10px 20px -6px rgba(34, 197, 94, 0.6);
        }

        .btn-navy-outline {
            background-color: #ffffff;
            border: 1px solid var(--royal-navy-border);
            color: var(--royal-navy);
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.15s ease;
        }

        .btn-navy-outline:hover {
            background-color: var(--navy-100);
            border-color: var(--navy-900);
            color: var(--navy-700);
        }

        .btn-light {
            background-color: #ffffff;
            border-color: var(--card-border);
            color: var(--text-secondary);
            border-radius: 10px;
        }

        .btn-light:hover {
            background-color: var(--royal-navy-soft);
            border-color: var(--royal-navy-border);
            color: var(--royal-navy);
        }

        .badge-navy {
            background-color: var(--royal-navy);
            color: #ffffff;
            font-weight: 600;
            border-radius: 6px;
        }

        .badge-navy-soft {
            background-color: var(--navy-100);
            color: var(--navy-700);
            border: 1px solid var(--navy-200);
            font-weight: 600;
            border-radius: 6px;
        }

        .badge-steel-soft {
            background-color: var(--royal-navy-soft);
            color: var(--royal-navy);
            border: 1px solid var(--royal-navy-border);
            font-weight: 600;
            border-radius: 6px;
        }

        .badge-muted-soft {
            background-color: #f8fafc;
            color: var(--text-muted);
            border: 1px solid var(--card-border);
            font-weight: 600;
            border-radius: 6px;
        }

        /* Soft Floating White Cards matching reference */
        .card {
            background-color: #ffffff;
            border: 1px solid var(--card-border) !important;
            border-radius: 16px;
            box-shadow: 0 10px 30px -14px rgba(26, 46, 102, 0.09), 0 1px 3px rgba(26, 46, 102, 0.03) !important;
        }

        .card-accent-green {
            position: relative;
            overflow: hidden;
        }

        .card-accent-green::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 3.5px;
            background: linear-gradient(90deg, #1ec967 0%, #4ade80 100%);
        }

        .card-header,
        .card-footer {
            border-color: var(--card-border) !important;
        }

        .form-control,
        .form-select {
            border-color: #d9e2ef;
            border-radius: 10px;
            color: var(--royal-navy);
            font-size: 0.875rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--navy-900);
            box-shadow: 0 0 0 3px rgba(30, 201, 103, 0.16);
        }

        /* Tom Select Clean & Colorful Styling */
        .ts-wrapper.single .ts-control {
            border-color: #d9e2ef;
            border-radius: 10px;
            padding: 0.42rem 0.75rem;
            min-height: 38px;
            font-size: 0.875rem;
            color: var(--royal-navy);
            box-shadow: none;
        }

        .ts-wrapper.focus .ts-control {
            border-color: var(--navy-900);
            box-shadow: 0 0 0 3px rgba(30, 201, 103, 0.16);
        }

        .ts-dropdown {
            border-color: #d9e2ef;
            border-radius: 10px;
            box-shadow: 0 12px 28px -10px rgba(26, 46, 102, 0.16);
            font-size: 0.85rem;
            overflow: hidden;
        }

        .ts-dropdown .active {
            background-color: #e9fbf0 !important;
            color: #128a45 !important;
            font-weight: 600;
        }

        .form-check-input:checked {
            background-color: var(--navy-900);
            border-color: var(--navy-900);
        }

        .form-check-input:focus {
            border-color: var(--navy-900);
            box-shadow: 0 0 0 3px rgba(30, 201, 103, 0.16);
        }

        /* Pagination Fresh Green Theme */
        .pagination {
            margin-bottom: 0;
            gap: 4px;
        }

        .page-link {
            color: var(--royal-navy);
            border-color: var(--card-border);
            border-radius: 8px !important;
            font-size: 0.8rem;
            padding: 0.35rem 0.7rem;
        }

        .page-link:hover {
            background-color: var(--navy-100);
            border-color: var(--navy-200);
            color: var(--navy-700);
        }

        .page-item.active .page-link {
            background-color: var(--navy-900);
            border-color: var(--navy-900);
            color: #ffffff;
        }

        .page-item.disabled .page-link {
            color: var(--text-muted);
            background-color: #ffffff;
            border-color: var(--card-border);
        }

        /* Layout Structure */
        .app-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
            position: relative;
        }

        /* Clean White Minimalist Sidebar */
        .app-sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            transition: width 0.22s cubic-bezier(0.4, 0, 0.2, 1), transform 0.22s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1040;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            border-right: 1px solid var(--sidebar-border);
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-brand-box {
            margin: 12px 14px 8px;
            padding: 10px 12px;
            border-radius: 13px;
            background: #ffffff;
            border: 1px solid #eef1f6;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 3px 12px -6px rgba(22, 42, 104, 0.08);
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }

        .sidebar-brand-box:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px -8px rgba(22, 42, 104, 0.14);
        }

        .sidebar-logo-full {
            width: 100%;
            max-width: 205px;
            height: auto;
            display: block;
        }

        .sidebar-logo-icon {
            width: 36px;
            height: 36px;
            display: none;
            object-fit: contain;
        }

        body.sidebar-collapsed .sidebar-brand-box {
            margin: 14px 10px 18px;
            padding: 10px;
        }

        body.sidebar-collapsed .sidebar-logo-full {
            display: none !important;
        }

        body.sidebar-collapsed .sidebar-logo-icon {
            display: block !important;
        }

        /* Sidebar Section Headings */
        .sidebar-section-label {
            font-size: 0.64rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            padding: 14px 22px 6px;
            user-select: none;
        }

        .sidebar-section-label:first-child {
            padding-top: 8px;
        }

        /* Sidebar Navigation Links (Modern Sleek Pill Style) */
        .nav-sidebar {
            list-style: none;
            padding: 0 12px;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .nav-sidebar .nav-item {
            width: 100%;
        }

        .nav-sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6.5px 12px 6.5px 8px;
            color: #475569;
            font-size: 0.835rem;
            font-weight: 500;
            border-radius: 11px;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease, transform 0.15s ease;
        }

        .nav-sidebar .nav-link:hover {
            background-color: #f3f6fb;
            color: #0f172a;
        }

        /* Active Fresh Green Pill */
        .nav-sidebar .nav-link.active-cyan {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: 0 6px 16px -6px rgba(22, 163, 74, 0.55);
        }

        .nav-sidebar .nav-link.active-cyan .nav-icon-box {
            background: rgba(255, 255, 255, 0.22) !important;
            box-shadow: none;
        }

        .nav-sidebar .nav-link.active-cyan .nav-icon-box i {
            color: #ffffff !important;
        }

        .sidebar-divider {
            height: 1px;
            background: #f1f5f9;
            margin: 10px 18px 2px;
        }

        /* Submenu Items */
        .nav-submenu {
            list-style: none;
            padding: 3px 0 4px 1.15rem;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 1px;
        }

        .nav-submenu-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 0.75rem;
            color: var(--text-secondary);
            font-size: 0.79rem;
            font-weight: 500;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.12s ease;
        }

        .nav-submenu-link:hover {
            color: var(--navy-900);
            background-color: var(--navy-50);
        }

        .nav-submenu-link.active {
            color: var(--navy-900);
            font-weight: 700;
            background-color: var(--navy-100);
        }

        .submenu-bullet {
            font-size: 0.85rem;
            line-height: 1;
            color: var(--navy-200);
        }

        .nav-submenu-link.active .submenu-bullet {
            color: var(--navy-900);
        }

        /* Main Content Wrapper */
        .app-main {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            max-width: calc(100% - var(--sidebar-width));
            transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
            background-color: var(--body-bg);
        }

        /* Topbar Header (Seamless Airy Canvas Matching Reference) */
        .app-topbar {
            height: 68px;
            background: rgba(246, 248, 252, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.75rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .topbar-breadcrumbs {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.94rem;
            color: var(--text-muted);
        }

        .topbar-breadcrumbs a {
            color: var(--text-muted);
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .topbar-breadcrumbs a:hover {
            color: #111827;
        }

        .topbar-breadcrumbs .separator {
            color: #cbd5e1;
        }

        .topbar-breadcrumbs .current-page {
            color: #1f2937;
            font-weight: 600;
        }

        .topbar-user-btn {
            background: #ffffff;
            border: 1px solid #e6ebf2;
            border-radius: 999px;
            padding: 5px 14px 5px 6px;
            display: flex;
            align-items: center;
            gap: 9px;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(17, 24, 39, 0.04);
            transition: all 0.15s ease;
        }

        .topbar-user-btn:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(17, 24, 39, 0.07);
        }

        .topbar-user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, #162a68 0%, #2563eb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 700;
        }

        /* Topbar Notification Bell */
        .topbar-notif-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ffffff;
            border: 1px solid #e6ebf2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #4b5563;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(17, 24, 39, 0.04);
            transition: all 0.15s ease;
        }

        .topbar-notif-btn:hover {
            border-color: #fde68a;
            background: #fffbeb;
            color: #d97706;
        }

        .notif-badge-count {
            position: absolute;
            top: -3px;
            right: -3px;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 999px;
            background: linear-gradient(135deg, #f97316, #ef4444);
            color: #ffffff;
            font-size: 0.65rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #f6f8fc;
            line-height: 1;
        }

        .notif-dropdown-menu {
            width: 350px;
            max-width: 92vw;
            border-radius: 14px !important;
            border: 1px solid #e6ebf2 !important;
            box-shadow: 0 18px 42px -12px rgba(17, 24, 39, 0.18) !important;
            padding: 0 !important;
            overflow: hidden;
        }

        .notif-list {
            max-height: 320px;
            overflow-y: auto;
        }

        .notif-item {
            display: block;
            padding: 11px 14px;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            transition: background 0.12s ease;
        }

        .notif-item:last-child {
            border-bottom: none;
        }

        .notif-item:hover {
            background: #fffbeb;
        }

        .notif-item-reminder {
            background: #fffbeb;
            border-left: 3px solid #f59e0b;
        }

        /* In-table Filter Inputs */
        .table-filter-row th {
            padding: 6px 8px !important;
            background-color: #f8fafd !important;
            border-bottom: 1px solid var(--card-border) !important;
        }

        .table-filter-row input,
        .table-filter-row select {
            font-size: 0.78rem !important;
            padding: 4px 8px !important;
            border-radius: 7px !important;
            border: 1px solid #d9e2ef !important;
            background-color: #ffffff !important;
            color: var(--royal-navy) !important;
            height: 32px !important;
        }

        .table-filter-row input::placeholder {
            color: var(--text-muted);
            font-size: 0.74rem;
        }

        .table-filter-row input:focus,
        .table-filter-row select:focus {
            border-color: var(--navy-900) !important;
            box-shadow: 0 0 0 2px rgba(30, 201, 103, 0.16) !important;
            outline: none !important;
        }

        /* Action icon subtle color-coded buttons */
        .action-icon-btn {
            color: #0284c7;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            border: 1px solid #bae6fd;
            background: #f0f9ff;
            transition: all 0.15s ease;
        }

        .action-icon-btn:hover {
            background-color: #0284c7;
            color: #ffffff;
            border-color: #0284c7;
            transform: translateY(-1px);
        }

        .action-icon-btn.edit {
            background: #fffbeb;
            color: #d97706;
            border-color: #fde68a;
        }

        .action-icon-btn.edit:hover {
            background: #f59e0b;
            color: #ffffff;
            border-color: #f59e0b;
        }

        .action-icon-btn.view {
            background: #f0f9ff;
            color: #0284c7;
            border-color: #bae6fd;
        }

        .action-icon-btn.view:hover {
            background: #0284c7;
            color: #ffffff;
            border-color: #0284c7;
        }

        .action-icon-btn.folder {
            background: #f5f3ff;
            color: #7c3aed;
            border-color: #ddd6fe;
        }

        .action-icon-btn.folder:hover {
            background: #7c3aed;
            color: #ffffff;
            border-color: #7c3aed;
        }

        .action-icon-btn.danger {
            background: #fef2f2;
            color: #dc2626;
            border-color: #fecaca;
        }

        .action-icon-btn.danger:hover {
            background-color: #ef4444;
            color: #ffffff;
            border-color: #ef4444;
        }

        /* Unified Modern Clean Table Header & Surface Shell */
        .kardus-surface-card {
            border-radius: 16px !important;
            border: 1px solid #e6ecf5 !important;
            box-shadow: 0 6px 24px -10px rgba(15, 23, 42, 0.07) !important;
            background: #ffffff;
        }

        .kardus-table-shell {
            border: 1px solid #e6ecf5;
            border-radius: 13px;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
            background: #ffffff;
        }

        @media (min-width: 992px) {
            .kardus-table-fixed {
                table-layout: fixed;
                width: 100%;
            }

            .kardus-table-fixed th,
            .kardus-table-fixed td {
                overflow-wrap: break-word;
                word-wrap: break-word;
            }
        }

        @media (min-width: 992px) and (max-width: 1279.98px) {
            .kardus-table-shell .table thead th,
            .kardus-table-shell .table tbody td {
                padding-left: 0.62rem;
                padding-right: 0.62rem;
            }
        }

        .kardus-filter-bar {
            background: #f8fafd;
            border: 1px solid #e8eef6;
            border-radius: 12px;
            padding: 10px 14px;
        }

        .table-header-fresh thead tr:first-child th {
            background: #f8fafd !important;
            border-bottom: 1.5px solid #e6ecf5 !important;
            color: #64748b !important;
        }

        .nomor-surat-pill {
            display: inline-block;
            background: #eef2ff;
            color: #3730a3;
            border: 1px solid #c7d2fe;
            border-radius: 7px;
            padding: 3px 9px;
            font-family: var(--code-font);
            font-size: 0.77rem;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        .card-accent-colorful {
            position: relative;
            overflow: hidden;
        }

        .card-accent-colorful::before {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 3.5px;
            background: linear-gradient(90deg, #1ec967 0%, #38bdf8 40%, #8b5cf6 75%, #fbbf24 100%);
        }

        /* Responsive Sidebar Styles */
        @media (max-width: 991.98px) {
            .app-sidebar {
                transform: translateX(-100%);
            }
            .app-sidebar.show {
                transform: translateX(0);
            }
            .app-main {
                margin-left: 0;
                width: 100%;
                max-width: 100%;
            }
            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(10, 25, 47, 0.35);
                backdrop-filter: blur(2px);
                z-index: 1030;
                display: none;
            }
            .sidebar-backdrop.show {
                display: block;
            }
        }

        /* Desktop Collapse Mode */
        @media (min-width: 992px) {
            body.sidebar-collapsed .app-sidebar {
                width: var(--sidebar-collapsed-width);
            }
            body.sidebar-collapsed .app-main {
                margin-left: var(--sidebar-collapsed-width);
                width: calc(100% - var(--sidebar-collapsed-width));
                max-width: calc(100% - var(--sidebar-collapsed-width));
            }
            body.sidebar-collapsed .srikandi-logo-title,
            body.sidebar-collapsed .srikandi-logo-sub,
            body.sidebar-collapsed .sidebar-org-card,
            body.sidebar-collapsed .sidebar-heading,
            body.sidebar-collapsed .sidebar-section-label,
            body.sidebar-collapsed .nav-sidebar .nav-link span,
            body.sidebar-collapsed .nav-submenu {
                display: none !important;
            }
            body.sidebar-collapsed .nav-sidebar .nav-link {
                justify-content: center;
                padding: 0.72rem 0.5rem;
            }
        }

        /* Global Unified Table Styling (Matches Modern Clean Theme) */
        .table {
            border-color: #e6ecf5;
            color: var(--text-primary);
        }

        .table thead th {
            font-size: 0.7rem;
            font-weight: 700;
            color: #64748b;
            background-color: #f8fafd;
            border-bottom: 1.5px solid #e6ecf5;
            vertical-align: middle;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            white-space: nowrap;
            padding: 0.8rem 0.85rem;
        }

        .table tbody td {
            font-size: 0.83rem;
            vertical-align: middle;
            border-color: #f1f5f9;
            padding: 0.82rem 0.85rem;
            transition: background-color 0.14s ease;
        }

        .table tbody tr:last-child td {
            border-bottom-color: transparent;
        }

        .table-hover > tbody > tr:hover > * {
            --bs-table-bg-state: #f7fef9;
            background-color: #f7fef9 !important;
        }

        /* ========================================== */
        /* CLEAN & COLORFUL SYSTEM UTILITIES          */
        /* ========================================== */

        /* Pastel Sidebar Icon Boxes */
        .nav-icon-box {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.15s ease;
        }

        .nav-icon-box i {
            font-size: 0.9rem !important;
            line-height: 1;
        }

        .nav-icon-sky { background: #e0f2fe; }
        .nav-icon-sky i { color: #0284c7 !important; }

        .nav-icon-green { background: #dcfce7; }
        .nav-icon-green i { color: #16a34a !important; }

        .nav-icon-purple { background: #f3e8ff; }
        .nav-icon-purple i { color: #9333ea !important; }

        .nav-icon-orange { background: #ffedd5; }
        .nav-icon-orange i { color: #ea580c !important; }

        .nav-icon-indigo { background: #e0e7ff; }
        .nav-icon-indigo i { color: #4f46e5 !important; }

        .nav-icon-rose { background: #ffe4e6; }
        .nav-icon-rose i { color: #e11d48 !important; }

        .nav-icon-amber { background: #fef3c7; }
        .nav-icon-amber i { color: #d97706 !important; }

        body.sidebar-collapsed .nav-sidebar .nav-link .nav-icon-box {
            margin: 0;
        }

        /* Color-coded Masuk / Keluar & Sifat Pills */
        .badge-masuk {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
            font-weight: 700;
            border-radius: 999px;
        }

        .badge-keluar {
            background-color: #dbeafe;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            font-weight: 700;
            border-radius: 999px;
        }

        .badge-sifat-biasa { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-weight: 600; border-radius: 6px; }
        .badge-sifat-terbatas { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; font-weight: 600; border-radius: 6px; }
        .badge-sifat-rahasia { background: #f3e8ff; color: #7e22ce; border: 1px solid #e9d5ff; font-weight: 600; border-radius: 6px; }
        .badge-sifat-sangat-rahasia { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; font-weight: 600; border-radius: 6px; }

        /* Pastel Circular Initial Avatars */
        .avatar-pastel {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            font-size: 0.72rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            letter-spacing: 0.02em;
        }

        .av-0 { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
        .av-1 { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .av-2 { background: #f3e8ff; color: #7e22ce; border: 1px solid #e9d5ff; }
        .av-3 { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
        .av-4 { background: #ffe4e6; color: #be123c; border: 1px solid #fecdd3; }

        /* KPI Cards with Matching Bottom Accents & Subtle Hover Lift */
        .kpi-card {
            position: relative;
            overflow: hidden;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px -12px rgba(26, 46, 102, 0.14) !important;
        }

        .kpi-card::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 3px;
            opacity: 0.85;
            transition: height 0.18s ease, opacity 0.18s ease;
        }

        .kpi-card:hover::after {
            height: 4px;
            opacity: 1;
        }

        .kpi-accent-amber::after { background: linear-gradient(90deg, #fbbf24, #f97316); }
        .kpi-accent-blue::after { background: linear-gradient(90deg, #38bdf8, #2563eb); }
        .kpi-accent-purple::after { background: linear-gradient(90deg, #d946ef, #9333ea); }
        .kpi-accent-green::after { background: linear-gradient(90deg, #22c55e, #16a34a); }

        /* Topbar Quick Search Pill (Exact Reference Match) */
        .quick-search-wrap {
            position: relative;
            width: 100%;
            max-width: 380px;
        }

        .quick-search-input {
            width: 100%;
            height: 40px;
            padding: 0 18px 0 42px;
            background: #e9edf4;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 0.82rem;
            color: #111827;
            outline: none;
            transition: all 0.18s ease;
        }

        .quick-search-input::placeholder {
            color: #6b7280;
        }

        .quick-search-input:focus {
            background: #ffffff;
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.14);
        }

        .quick-search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.85rem;
            pointer-events: none;
        }

        .quick-search-results {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: 14px;
            box-shadow: 0 18px 40px -12px rgba(26, 46, 102, 0.18);
            z-index: 1050;
            display: none;
            overflow: hidden;
        }

        .quick-search-results.show {
            display: block;
        }

        .quick-search-item {
            display: block;
            padding: 10px 14px;
            text-decoration: none;
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.12s ease;
        }

        .quick-search-item:last-child {
            border-bottom: none;
        }

        .quick-search-item:hover {
            background: #f3fdf7;
        }

        /* Form Numbered Badges & Jenis Naskah Toggle Cards */
        .form-step-badge {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .step-blue { background: #dbeafe; color: #1d4ed8; }
        .step-green { background: #dcfce7; color: #15803d; }
        .step-purple { background: #f3e8ff; color: #7e22ce; }

        .jenis-toggle-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .jenis-radio-input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .jenis-toggle-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 11px;
            border: 1.5px solid #e2e8f0;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.16s ease;
            user-select: none;
            position: relative;
        }

        .jenis-toggle-card:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        .jenis-toggle-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .jenis-toggle-check {
            margin-left: auto;
            opacity: 0;
            transform: scale(0.7);
            transition: all 0.16s ease;
            font-size: 1rem;
        }

        .jenis-radio-input:checked + .jenis-toggle-card.is-masuk {
            border-color: #1ec967;
            background: #f0fdf4;
            box-shadow: 0 0 0 3px rgba(30, 201, 103, 0.14);
        }

        .jenis-radio-input:checked + .jenis-toggle-card.is-masuk .jenis-toggle-check {
            opacity: 1;
            transform: scale(1);
            color: #16a34a;
        }

        .jenis-radio-input:checked + .jenis-toggle-card.is-keluar {
            border-color: #2563eb;
            background: #eff6ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .jenis-radio-input:checked + .jenis-toggle-card.is-keluar .jenis-toggle-check {
            opacity: 1;
            transform: scale(1);
            color: #2563eb;
        }

        /* ========================================== */
        /* VUE 3 PROGRESSIVE UI COMPONENTS & MOTION   */
        /* ========================================== */
        .kardus-search-suffix {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            display: inline-flex;
            align-items: center;
        }

        .kardus-kbd {
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-bottom-width: 2px;
            border-radius: 6px;
            padding: 1px 6px;
            font-size: 0.67rem;
            font-weight: 600;
            color: #6b7280;
            font-family: var(--app-font);
            line-height: 1.4;
        }

        .kardus-kbd-sm {
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            padding: 0 4px;
            font-size: 0.64rem;
            font-weight: 600;
            color: #4b5563;
            font-family: var(--app-font);
        }

        .kardus-search-clear {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 0;
            background: #d1d5db;
            color: #374151;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .kardus-search-clear:hover {
            background: #9ca3af;
            color: #ffffff;
        }

        .quick-search-item.is-active {
            background: #f0fdf4 !important;
        }

        /* Floating Toast Stack */
        .kardus-toast-stack {
            position: fixed;
            bottom: 22px;
            right: 22px;
            z-index: 2050;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 360px;
            width: calc(100vw - 32px);
            pointer-events: none;
        }

        .kardus-toast {
            pointer-events: auto;
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border: 1px solid #e2e8f0;
            border-left: 4px solid #22c55e;
            border-radius: 12px;
            padding: 12px 14px;
            box-shadow: 0 16px 36px -10px rgba(15, 23, 42, 0.22);
            color: #111827;
        }

        .kardus-toast.is-error {
            border-left-color: #ef4444;
        }

        .kardus-toast-icon {
            font-size: 1.1rem;
            color: #16a34a;
            flex-shrink: 0;
            line-height: 1;
        }

        .kardus-toast.is-error .kardus-toast-icon {
            color: #dc2626;
        }

        .kardus-toast-msg {
            font-size: 0.81rem;
            font-weight: 500;
            line-height: 1.38;
            flex: 1;
        }

        .kardus-toast-close {
            border: 0;
            background: transparent;
            color: #9ca3af;
            padding: 2px;
            cursor: pointer;
            font-size: 0.78rem;
            line-height: 1;
        }

        .kardus-toast-close:hover {
            color: #374151;
        }

        /* Vue 3 Glassmorphic Modals */
        .kardus-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 2000;
            background: rgba(15, 23, 42, 0.42);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .kardus-modal-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 24px;
            width: 100%;
            max-width: 410px;
            text-align: center;
            box-shadow: 0 24px 60px -15px rgba(15, 23, 42, 0.3);
            border: 1px solid #eef1f6;
            animation: kardusScaleIn 0.18s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .kardus-modal-icon {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .kardus-modal-icon.is-danger {
            background: #fee2e2;
            color: #dc2626;
        }

        .kardus-modal-icon-sm {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .kardus-modal-icon-sm.is-violet {
            background: #f3e8ff;
            color: #7c3aed;
        }

        .kardus-modal-pill {
            display: inline-block;
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 5px 12px;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .kardus-chip-btn {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #4b5563;
            font-size: 0.72rem;
            padding: 5px 10px;
            border-radius: 8px;
            text-align: left;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .kardus-chip-btn:hover {
            border-color: #c4b5fd;
            background: #f5f3ff;
            color: #5b21b6;
        }

        .kardus-chip-btn.active {
            border-color: #7c3aed;
            background: #f3e8ff;
            color: #5b21b6;
            font-weight: 600;
        }

        /* Quick Preview Slide-Over Drawer */
        .kardus-drawer-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1990;
            background: rgba(15, 23, 42, 0.36);
            backdrop-filter: blur(3px);
            display: flex;
            justify-content: flex-end;
        }

        .kardus-drawer-panel {
            width: 100%;
            max-width: 440px;
            height: 100%;
            background: #ffffff;
            box-shadow: -16px 0 42px -12px rgba(15, 23, 42, 0.22);
            display: flex;
            flex-direction: column;
            animation: kardusSlideInRight 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .kardus-drawer-header {
            padding: 18px 22px;
            border-bottom: 1px solid #eef1f6;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            background: linear-gradient(90deg, #f0fdf4 0%, #eff6ff 60%, #f5f3ff 100%);
        }

        .kardus-drawer-body {
            padding: 20px 22px;
            overflow-y: auto;
            flex: 1;
        }

        .kardus-drawer-footer {
            padding: 14px 22px;
            border-top: 1px solid #eef1f6;
            display: flex;
            gap: 10px;
            background: #fafbfd;
        }

        .kardus-meta-label {
            font-size: 0.69rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #6b7280;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .kardus-info-tile {
            background: #f8fafd;
            border: 1px solid #eef1f6;
            border-radius: 10px;
            padding: 10px 12px;
            height: 100%;
        }

        /* Drag-and-Drop Lampiran Dropzone */
        .kardus-dropzone {
            border: 1.5px dashed #cbd5e1;
            background: #f8fafd;
            border-radius: 14px;
            padding: 20px 18px;
            text-align: center;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .kardus-dropzone:hover,
        .kardus-dropzone.is-dragging {
            border-color: #22c55e;
            background: #f0fdf4;
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
        }

        .kardus-dropzone.has-file {
            border-style: solid;
            border-color: #bbf7d0;
            background: #f0fdf4;
            padding: 12px 16px;
            cursor: default;
        }

        .kardus-dropzone-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #dcfce7;
            color: #16a34a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 8px;
        }

        /* Live Nomor Surat Preview Box */
        .kardus-live-nomor {
            display: flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 12px;
            border-radius: 10px;
            border: 1px solid #d9e2ef;
            background: #f8fafd;
            color: #6b7280;
            font-size: 0.82rem;
            transition: all 0.2s ease;
        }

        .kardus-live-nomor.is-ready {
            background: #eef2ff;
            border-color: #c7d2fe;
            color: #3730a3;
        }

        .kardus-live-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #9ca3af;
            flex-shrink: 0;
        }

        .kardus-live-nomor.is-ready .kardus-live-dot {
            background: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.22);
        }

        /* Interactive Copyable Nomor Pill */
        .nomor-surat-copyable {
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
        }

        .nomor-surat-copyable:hover {
            background: #e0e7ff;
            border-color: #a5b4fc;
            transform: translateY(-1px);
        }

        .nomor-surat-copyable .copy-hint-icon {
            opacity: 0.45;
            font-size: 0.72rem;
            transition: opacity 0.15s ease;
        }

        .nomor-surat-copyable:hover .copy-hint-icon {
            opacity: 1;
        }

        /* Vue Transitions */
        .k-toast-enter-active,
        .k-toast-leave-active {
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .k-toast-enter-from {
            opacity: 0;
            transform: translateY(14px) scale(0.96);
        }
        .k-toast-leave-to {
            opacity: 0;
            transform: translateX(24px);
        }

        .k-fade-enter-active,
        .k-fade-leave-active {
            transition: opacity 0.18s ease;
        }
        .k-fade-enter-from,
        .k-fade-leave-to {
            opacity: 0;
        }

        .k-drawer-enter-active,
        .k-drawer-leave-active {
            transition: opacity 0.2s ease;
        }
        .k-drawer-enter-from,
        .k-drawer-leave-to {
            opacity: 0;
        }

        .k-pop-enter-active,
        .k-pop-leave-active {
            transition: all 0.16s ease;
        }
        .k-pop-enter-from,
        .k-pop-leave-to {
            opacity: 0;
            transform: translateY(-6px);
        }

        @keyframes kardusScaleIn {
            from { opacity: 0; transform: scale(0.94) translateY(6px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        @keyframes kardusSlideInRight {
            from { transform: translateX(100%); }
            to { transform: translateX(0); }
        }

        @keyframes kardusSlideUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }

        /* ========================================== */
        /* COMPREHENSIVE MOBILE RESPONSIVE SYSTEM     */
        /* ========================================== */
        .mobile-search-bar {
            display: none;
            background: #ffffff;
            border-bottom: 1px solid #e6ecf5;
            padding: 10px 14px;
            position: sticky;
            top: 60px;
            z-index: 1015;
            box-shadow: 0 8px 20px -12px rgba(15, 23, 42, 0.12);
        }

        .mobile-search-bar.show {
            display: block;
        }

        .mobile-topbar-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #1e293b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            padding: 0;
            transition: background 0.15s ease;
        }

        .mobile-topbar-icon-btn:active {
            background: #f1f5f9;
        }

        /* Native-Style Bottom Navigation Bar (< 992px) */
        .mobile-bottom-nav {
            display: none;
        }

        @media (max-width: 991.98px) {
            .app-sidebar {
                width: min(276px, 82vw);
                box-shadow: 12px 0 36px -8px rgba(15, 23, 42, 0.25);
            }

            .app-topbar {
                position: sticky;
                top: 0;
                z-index: 1020;
                height: 60px;
                padding: 0 14px;
                background: rgba(255, 255, 255, 0.94);
                border-bottom: 1px solid #e8eef6;
            }

            .topbar-breadcrumbs .current-page {
                font-size: 0.98rem;
                max-width: 44vw;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                display: block;
            }

            .app-main {
                padding-bottom: calc(74px + env(safe-area-inset-bottom, 0px));
            }

            .mobile-bottom-nav {
                display: grid;
                grid-template-columns: repeat(5, 1fr);
                align-items: center;
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 1025;
                height: calc(64px + env(safe-area-inset-bottom, 0px));
                padding: 4px 6px calc(4px + env(safe-area-inset-bottom, 0px));
                background: rgba(255, 255, 255, 0.96);
                backdrop-filter: blur(12px);
                border-top: 1px solid #e6ecf5;
                box-shadow: 0 -6px 24px -10px rgba(15, 23, 42, 0.12);
            }

            .mobile-bottom-link {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 2px;
                text-decoration: none;
                color: #64748b;
                font-size: 0.66rem;
                font-weight: 600;
                padding: 4px 2px;
                border: 0;
                background: transparent;
                border-radius: 10px;
                transition: color 0.15s ease;
            }

            .mobile-bottom-link i {
                font-size: 1.18rem;
                line-height: 1.1;
            }

            .mobile-bottom-link.active {
                color: #16a34a;
            }

            .mobile-bottom-fab {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                text-decoration: none;
                margin-top: -22px;
            }

            .mobile-bottom-fab-circle {
                width: 48px;
                height: 48px;
                border-radius: 16px;
                background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
                color: #ffffff;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.35rem;
                box-shadow: 0 8px 20px -4px rgba(22, 163, 74, 0.55);
                border: 3px solid #ffffff;
            }

            .mobile-bottom-fab span {
                font-size: 0.65rem;
                font-weight: 700;
                color: #15803d;
                margin-top: 2px;
            }

            .kardus-toast-stack {
                bottom: calc(78px + env(safe-area-inset-bottom, 0px));
                right: 12px;
                left: 12px;
                max-width: none;
                width: auto;
            }
        }

        @media (max-width: 767.98px) {
            .table-responsive {
                -webkit-overflow-scrolling: touch;
            }

            .kardus-drawer-backdrop {
                align-items: flex-end;
            }

            .kardus-drawer-panel {
                max-width: 100%;
                height: auto;
                max-height: 88vh;
                border-radius: 20px 20px 0 0;
                animation: kardusSlideUp 0.22s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .kardus-drawer-header {
                border-radius: 20px 20px 0 0;
                padding: 16px 18px;
            }

            .kardus-drawer-body {
                padding: 16px 18px;
            }

            .kardus-drawer-footer {
                padding: 12px 18px calc(12px + env(safe-area-inset-bottom, 0px));
            }

            .pagination {
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        /* Generic Mobile & Tablet Table-to-Card utility (< 992px) */
        @media (max-width: 991.98px) {
            .table-responsive {
                -webkit-overflow-scrolling: touch;
            }

            .mobile-card-table-wrap {
                overflow: visible !important;
                border: 0 !important;
                background: transparent !important;
            }

            .mobile-card-table {
                display: block !important;
                min-width: 0 !important;
                width: 100% !important;
            }

            .mobile-card-table colgroup,
            .mobile-card-table thead {
                display: none !important;
            }

            .mobile-card-table tbody {
                display: flex;
                flex-direction: column;
                gap: 10px;
                padding: 4px 0;
                background: transparent;
            }

            .mobile-card-table tbody tr {
                display: block;
                background: #ffffff;
                border: 1px solid #e6ecf5;
                border-radius: 13px;
                padding: 12px 14px;
                box-shadow: 0 2px 8px -4px rgba(15, 23, 42, 0.06);
            }

            .mobile-card-table tbody td {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                padding: 6px 0 !important;
                border: 0 !important;
                border-bottom: 1px dashed #f1f5f9 !important;
                text-align: right !important;
                width: 100% !important;
            }

            .mobile-card-table tbody td:last-child {
                border-bottom: 0 !important;
                padding-top: 10px !important;
                padding-bottom: 2px !important;
            }

            .mobile-card-table tbody td[data-label]::before {
                content: attr(data-label);
                font-size: 0.7rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.04em;
                color: #94a3b8;
                text-align: left;
                flex-shrink: 0;
            }

            .mobile-card-table tbody td.cell-hide-mobile {
                display: none !important;
            }

            .mobile-card-table tbody td.cell-primary-mobile {
                display: block !important;
                text-align: left !important;
                padding-top: 2px !important;
                padding-bottom: 8px !important;
                border-bottom: 1px solid #f1f5f9 !important;
            }

            .mobile-card-table tbody td.cell-primary-mobile::before {
                display: none !important;
            }

            .mobile-card-table tbody td.cell-empty-mobile {
                display: block !important;
                text-align: center !important;
                padding: 24px 12px !important;
            }
        }

        /* Responsive key-value metadata table on narrow phones (< 576px) */
        @media (max-width: 575.98px) {
            .meta-kv-table,
            .meta-kv-table tbody,
            .meta-kv-table tr,
            .meta-kv-table th,
            .meta-kv-table td {
                display: block !important;
                width: 100% !important;
            }

            .meta-kv-table tr {
                border-bottom: 1px solid #e6ecf5;
            }

            .meta-kv-table th {
                border: 0 !important;
                padding: 8px 12px 2px !important;
                font-size: 0.72rem;
                text-transform: uppercase;
                letter-spacing: 0.04em;
            }

            .meta-kv-table td {
                border: 0 !important;
                padding: 2px 12px 10px !important;
            }
        }

        @media (max-width: 420px) {
            .jenis-toggle-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="app-wrapper">
        <!-- ========================================== -->
        <!-- CLEAN & COLORFUL SIDEBAR (REFERENCE MATCH) -->
        <!-- ========================================== -->
        <aside class="app-sidebar" id="appSidebar">
            <div class="d-flex align-items-center justify-content-between d-lg-none px-3 pt-3 pb-1">
                <span class="small fw-bold text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.08em; color: #94a3b8;">Menu Navigasi</span>
                <button type="button" class="btn btn-sm btn-light border rounded-circle d-inline-flex align-items-center justify-content-center" id="sidebarCloseBtn" style="width: 30px; height: 30px;" aria-label="Tutup Menu">
                    <i class="bi bi-x-lg" style="font-size: 0.75rem;"></i>
                </button>
            </div>
            <a href="{{ route('dashboard') }}" class="sidebar-brand-box" title="KARDUS — Kelola Arsip, Dokumen, dan Urusan Surat">
                <img src="{{ asset('images/logo-kardus.png') }}?v=2" alt="KARDUS - Kelola Arsip, Dokumen, dan Urusan Surat" class="sidebar-logo-full">
                <img src="{{ asset('images/logo-kardus-icon.png') }}?v=2" alt="KARDUS" class="sidebar-logo-icon">
            </a>

            <div class="flex-grow-1 pb-4">
                <div class="sidebar-section-label">Utama</div>
                <ul class="nav-sidebar">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active-cyan' : '' }}" href="{{ route('dashboard') }}" title="Beranda">
                            <span class="nav-icon-box nav-icon-sky"><i class="bi bi-house-door-fill"></i></span>
                            <span>Beranda</span>
                        </a>
                    </li>

                    @php
                        $isAgendaActive = request()->routeIs('surats.index', 'surats.create', 'surats.show', 'surats.edit');
                    @endphp
                    <li class="nav-item">
                        <a class="nav-link {{ $isAgendaActive ? 'active-cyan' : '' }}" href="{{ route('surats.index') }}" title="Agenda Surat">
                            <span class="nav-icon-box nav-icon-green"><i class="bi bi-file-earmark-text-fill"></i></span>
                            <span>Agenda Surat</span>
                        </a>
                    </li>
                </ul>

                <div class="sidebar-divider"></div>
                <div class="sidebar-section-label">Arsip &amp; Laporan</div>
                <ul class="nav-sidebar">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('surats.rekap-klasifikasi*') ? 'active-cyan' : '' }}" href="{{ route('surats.rekap-klasifikasi') }}" title="Rekap Klasifikasi">
                            <span class="nav-icon-box nav-icon-purple"><i class="bi bi-pie-chart-fill"></i></span>
                            <span>Rekap Klasifikasi</span>
                        </a>
                    </li>

                    @if(auth()->check() && auth()->user()->canViewAllSurats())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('surats.cetak*') ? 'active-cyan' : '' }}" href="{{ route('surats.cetak') }}" target="_blank" title="Cetak Buku Agenda">
                            <span class="nav-icon-box nav-icon-orange"><i class="bi bi-printer-fill"></i></span>
                            <span>Cetak Buku Agenda</span>
                        </a>
                    </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kode-klasifikasi.*') ? 'active-cyan' : '' }}" href="{{ route('kode-klasifikasi.index') }}" title="Klasifikasi Arsip">
                            <span class="nav-icon-box nav-icon-indigo"><i class="bi bi-folder-fill"></i></span>
                            <span>Klasifikasi Arsip</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('panduan') ? 'active-cyan' : '' }}" href="{{ route('panduan') }}" title="Petunjuk & JRA">
                            <span class="nav-icon-box nav-icon-amber"><i class="bi bi-book-fill"></i></span>
                            <span>Petunjuk &amp; JRA</span>
                        </a>
                    </li>
                </ul>

                @if(auth()->check() && (auth()->user()->canManageFormatNomorSurat() || auth()->user()->isAdmin()))
                    <div class="sidebar-divider"></div>
                    <div class="sidebar-section-label">Pengaturan</div>
                    <ul class="nav-sidebar">
                        @if(auth()->user()->canManageFormatNomorSurat())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('format-nomor.*') ? 'active-cyan' : '' }}" href="{{ route('format-nomor.edit') }}" title="Format Nomor Surat">
                                <span class="nav-icon-box nav-icon-rose"><i class="bi bi-hash"></i></span>
                                <span>Format Nomor Surat</span>
                            </a>
                        </li>
                        @endif

                        @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('users.*', 'pegawai.*') ? 'active-cyan' : '' }}" href="{{ route('users.index') }}" title="Pegawai & Pengguna">
                                <span class="nav-icon-box nav-icon-indigo"><i class="bi bi-people-fill"></i></span>
                                <span>Pegawai &amp; Pengguna</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('wilayah-kerja.*') ? 'active-cyan' : '' }}" href="{{ route('wilayah-kerja.index') }}" title="Wilayah Kerja">
                                <span class="nav-icon-box nav-icon-rose"><i class="bi bi-geo-alt-fill"></i></span>
                                <span>Wilayah Kerja</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                @endif
            </div>
        </aside>

        <!-- ========================================== -->
        <!-- MAIN CONTENT AREA -->
        <!-- ========================================== -->
        <div class="app-main">
            <header class="app-topbar gap-2 gap-md-3">
                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <button class="mobile-topbar-icon-btn d-lg-none" id="sidebarToggle" type="button" aria-label="Toggle Sidebar" title="Buka Menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>

                    <div class="topbar-breadcrumbs">
                        <span class="current-page">@yield('page_title', 'Beranda')</span>
                    </div>
                </div>

                @auth
                <div
                    id="vueQuickSearch"
                    class="flex-grow-1 d-none d-md-flex justify-content-center"
                    data-search-url="{{ route('api.live-search') }}"
                    data-index-url="{{ route('surats.index') }}"
                    data-initial-query="{{ request('search') }}"
                >
                    <form action="{{ route('surats.index') }}" method="GET" class="quick-search-wrap" autocomplete="off">
                        <i class="bi bi-search quick-search-icon"></i>
                        <input type="text" name="search" id="globalQuickSearch" class="quick-search-input" placeholder="Cari nomor surat, perihal, atau pengirim..." value="{{ request('search') }}">
                    </form>
                </div>
                @endauth

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    @auth
                    <button class="mobile-topbar-icon-btn d-md-none" id="mobileSearchToggle" type="button" aria-label="Cari Surat" title="Cari Surat">
                        <i class="bi bi-search"></i>
                    </button>
                    <div class="dropdown">
                        <button class="topbar-user-btn" type="button" id="userMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="topbar-user-avatar">
                                {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="fw-semibold text-navy d-none d-sm-inline" style="font-size: 0.82rem; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ Auth::user()->name }}
                            </span>
                            <i class="bi bi-chevron-down" style="font-size: 0.72rem; color: #6b7280;"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2 p-2" aria-labelledby="userMenuDropdown" style="min-width: 240px; border-radius: 10px; border-color: var(--card-border) !important;">
                            <li class="px-3 py-2 border-bottom mb-1 rounded-top" style="background: var(--navy-50);">
                                <div class="fw-bold small text-navy text-truncate">{{ Auth::user()->name }}</div>
                                <div style="font-size: 0.72rem; color: var(--text-muted);">{{ Auth::user()->email ?? Auth::user()->username }}</div>
                                <span class="badge badge-navy mt-1" style="font-size: 0.65rem;">{{ Auth::user()->role_label }}</span>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 small rounded" href="{{ route('password.edit') }}">
                                    <i class="bi bi-shield-lock me-2 text-emerald"></i>Ganti Password
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 small rounded" href="{{ route('panduan') }}">
                                    <i class="bi bi-journal-text me-2 text-navy"></i>Petunjuk Kearsipan
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider my-1">
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger py-2 small fw-medium rounded">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar (Logout)
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    @else
                    <div>
                        <a href="{{ route('login') }}" class="btn btn-sm btn-navy px-3">Masuk</a>
                    </div>
                    @endauth
                </div>
            </header>

            @auth
            <!-- Mobile Slide-Down Search Bar -->
            <div class="mobile-search-bar d-md-none" id="mobileSearchBar">
                <form action="{{ route('surats.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    <div class="position-relative flex-grow-1">
                        <i class="bi bi-search position-absolute top-50 translate-middle-y text-muted" style="left: 12px; font-size: 0.85rem;"></i>
                        <input type="text" name="search" id="mobileSearchInput" class="form-control form-control-sm" style="height: 38px; padding-left: 34px; border-radius: 10px; font-size: 0.88rem;" placeholder="Cari nomor, tanggal, kode, hal..." value="{{ request('search') }}">
                    </div>
                    <button type="submit" class="btn btn-sm btn-navy px-3" style="height: 38px; border-radius: 10px;">Cari</button>
                </form>
            </div>
            @endauth

            <main class="p-3 p-md-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-dismissible fade show border d-flex align-items-center gap-2 mb-3 py-2.5 px-3" role="alert" style="background-color: #ffffff; border-color: var(--navy-200) !important; border-left: 4px solid var(--navy-900) !important; border-radius: 10px;">
                        <i class="bi bi-check-circle-fill text-navy fs-5"></i>
                        <div class="small fw-medium text-navy">{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 0.85rem;"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-dismissible fade show border d-flex align-items-center gap-2 mb-3 py-2.5 px-3" role="alert" style="background-color: #fef2f2; border-color: #fecaca !important; border-left: 4px solid #b91c1c !important; border-radius: 10px;">
                        <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                        <div class="small fw-medium" style="color: #991b1b;">{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 0.85rem;"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-dismissible fade show border d-flex align-items-start gap-2 mb-3 py-2.5 px-3" role="alert" style="background-color: #fef2f2; border-color: #fecaca !important; border-left: 4px solid #dc2626 !important; border-radius: 10px;">
                        <i class="bi bi-exclamation-circle-fill text-danger fs-5 mt-1 flex-shrink-0"></i>
                        <div class="small" style="color: #991b1b;">
                            <div class="fw-bold mb-1">Mohon periksa kembali isian formulir:</div>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 0.85rem;"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="bg-white border-top py-2.5 px-4 small d-flex justify-content-center justify-content-sm-start align-items-center" style="font-size: 0.74rem; color: var(--text-muted); border-color: var(--card-border) !important;">
                <div>
                    &copy; {{ date('Y') }} <strong class="text-navy">KARDUS</strong> &bull; Balai Kekarantinaan Kesehatan Kelas I Tarakan
                </div>
            </footer>
        </div>
    </div>

    @auth
    <!-- Mobile Bottom Navigation Bar -->
    <nav class="mobile-bottom-nav d-lg-none" aria-label="Navigasi Utama Mobile">
        <a href="{{ route('dashboard') }}" class="mobile-bottom-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door{{ request()->routeIs('dashboard') ? '-fill' : '' }}"></i>
            <span>Beranda</span>
        </a>
        <a href="{{ route('surats.index') }}" class="mobile-bottom-link {{ request()->routeIs('surats.index', 'surats.show', 'surats.edit') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text{{ request()->routeIs('surats.index', 'surats.show', 'surats.edit') ? '-fill' : '' }}"></i>
            <span>Agenda</span>
        </a>
        <a href="{{ route('surats.create') }}" class="mobile-bottom-fab" aria-label="Input Agenda Surat">
            <div class="mobile-bottom-fab-circle">
                <i class="bi bi-plus-lg"></i>
            </div>
            <span>Catat</span>
        </a>
        <a href="{{ route('kode-klasifikasi.index') }}" class="mobile-bottom-link {{ request()->routeIs('kode-klasifikasi.*') ? 'active' : '' }}">
            <i class="bi bi-folder{{ request()->routeIs('kode-klasifikasi.*') ? '-fill' : '' }}"></i>
            <span>Klasifikasi</span>
        </a>
        <button type="button" class="mobile-bottom-link" id="mobileBottomMenuBtn" aria-label="Buka Menu Lainnya">
            <i class="bi bi-grid"></i>
            <span>Menu</span>
        </button>
    </nav>
    @endauth

    <!-- Dialog Alert Nomor Surat Otomatis setelah Simpan -->
    @if (session('created_nomor_surat'))
    <div class="modal fade" id="nomorSuratAlertModal" tabindex="-1" aria-labelledby="nomorSuratAlertLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 card-accent-green" style="border-radius: 18px; box-shadow: 0 22px 50px -15px rgba(26, 46, 102, 0.25);">
                <div class="modal-body p-4 text-center">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center text-white rounded-4" style="width: 58px; height: 58px; background: linear-gradient(135deg, #1ec967 0%, #27d974 100%); box-shadow: 0 10px 22px -6px rgba(30, 201, 103, 0.5);">
                        <i class="bi bi-check-lg fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-navy mb-1" id="nomorSuratAlertLabel">Agenda Surat Berhasil Disimpan</h5>
                    <p class="small mb-3" style="color: var(--text-muted);">Berikut nomor surat otomatis yang telah diterbitkan sistem:</p>

                    <div class="p-3 rounded-3 mb-3" style="background: var(--navy-100); border: 1px solid var(--navy-200);">
                        <div class="small fw-semibold mb-1" style="color: var(--navy-700); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Nomor Surat :</div>
                        <div id="createdNomorSuratText" class="fw-bold text-navy" style="font-family: var(--code-font); font-size: 1.2rem; letter-spacing: 0.02em; word-break: break-all;">
                            {{ session('created_nomor_surat') }}
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light border px-3 py-2 small fw-semibold" id="copyNomorSuratBtn" onclick="copyNomorSurat()">
                            <i class="bi bi-clipboard me-1"></i> Salin Nomor
                        </button>
                        <button type="button" class="btn btn-navy px-4 py-2 small" data-bs-dismiss="modal">
                            OK, Mengerti
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Vue 3 Global Interactive UI Container (Toasts, Confirm Modal, Remind Modal, Quick Preview Drawer) -->
    <div
        id="kardusGlobalUi"
        data-flash-success="{{ session('success') }}"
        data-flash-error="{{ session('error') }}"
    ></div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Tom Select JS -->
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.1/dist/js/tom-select.complete.min.js"></script>

    <!-- Vue 3 (Production CDN) & KARDUS Vue UI Engine -->
    <script src="https://unpkg.com/vue@3.5.13/dist/vue.global.prod.js"></script>
    <script src="{{ asset('js/kardus-vue.js') }}?v=3"></script>

    <script>
        function updateLiveClock() {
            const options = {
                timeZone: 'Asia/Makassar',
                weekday: 'short',
                day: 'numeric',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            const formatter = new Intl.DateTimeFormat('id-ID', options);
            const now = new Date();
            const clockEl = document.getElementById('liveClockDisplay');
            if (clockEl) {
                clockEl.textContent = formatter.format(now) + ' WITA';
            }
        }
        setInterval(updateLiveClock, 1000);
        updateLiveClock();

        const sidebar = document.getElementById('appSidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const backdrop = document.getElementById('sidebarBackdrop');

        if (window.innerWidth >= 992 && localStorage.getItem('sidebar_collapsed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }

        if (sidebarToggle && sidebar && backdrop) {
            sidebarToggle.addEventListener('click', () => {
                if (window.innerWidth >= 992) {
                    document.body.classList.toggle('sidebar-collapsed');
                    localStorage.setItem('sidebar_collapsed', document.body.classList.contains('sidebar-collapsed'));
                } else {
                    sidebar.classList.toggle('show');
                    backdrop.classList.toggle('show');
                }
            });

            backdrop.addEventListener('click', () => {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
            });

            const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
            if (sidebarCloseBtn) {
                sidebarCloseBtn.addEventListener('click', () => {
                    sidebar.classList.remove('show');
                    backdrop.classList.remove('show');
                });
            }

            const mobileBottomMenuBtn = document.getElementById('mobileBottomMenuBtn');
            if (mobileBottomMenuBtn) {
                mobileBottomMenuBtn.addEventListener('click', () => {
                    sidebar.classList.add('show');
                    backdrop.classList.add('show');
                });
            }
        }

        const mobileSearchToggle = document.getElementById('mobileSearchToggle');
        const mobileSearchBar = document.getElementById('mobileSearchBar');
        const mobileSearchInput = document.getElementById('mobileSearchInput');
        if (mobileSearchToggle && mobileSearchBar) {
            mobileSearchToggle.addEventListener('click', () => {
                mobileSearchBar.classList.toggle('show');
                if (mobileSearchBar.classList.contains('show') && mobileSearchInput) {
                    setTimeout(() => mobileSearchInput.focus(), 60);
                }
            });
        }

        // Auto-show Nomor Surat Alert Dialog & Initialize Tom Select searchable dropdowns
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('nomorSuratAlertModal');
            if (modalEl && typeof bootstrap !== 'undefined') {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }

            if (typeof TomSelect !== 'undefined') {
                document.querySelectorAll('select.select-wilker, select.select-pegawai, select.select-klasifikasi').forEach(function (el) {
                    if (el.tomselect) return;
                    new TomSelect(el, {
                        create: false,
                        allowEmptyOption: true,
                        placeholder: el.dataset.placeholder || '-- Pilih --',
                        maxOptions: 500,
                        sortField: { field: '$order' }
                    });
                });
            }
        });

        function copyNomorSurat() {
            const el = document.getElementById('createdNomorSuratText');
            const btn = document.getElementById('copyNomorSuratBtn');
            if (!el) return;
            const text = el.textContent.trim();
            if (window.KardusUI && typeof window.KardusUI.copy === 'function') {
                window.KardusUI.copy(text, 'Nomor surat');
            } else if (navigator.clipboard) {
                navigator.clipboard.writeText(text);
            }
            if (btn) {
                btn.innerHTML = '<i class="bi bi-check2 me-1 text-emerald"></i> Tersalin';
                setTimeout(() => {
                    btn.innerHTML = '<i class="bi bi-clipboard me-1"></i> Salin Nomor';
                }, 2000);
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
