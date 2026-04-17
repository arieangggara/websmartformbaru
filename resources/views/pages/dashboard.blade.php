@extends('layouts.app')

@section('content')
    <style>
        /* ================= SIDEBAR ================= */
        .db-sidebar {
            position: fixed;
            top: 60px;
            left: 0;
            width: 240px;
            height: 100vh;
            background: #fff;
            border-right: 1px solid #eee;
            z-index: 9999;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        /* COLLAPSE */
        .db-sidebar.collapsed {
            width: 70px;
        }

        .db-sidebar.collapsed .menu-title,
        .db-sidebar.collapsed .menu-link span,
        .db-sidebar.collapsed .sidebar-logo a {
            display: none;
        }

        .db-sidebar.collapsed .menu-header,
        .db-sidebar.collapsed .menu-link {
            justify-content: center;
        }

        .db-sidebar.collapsed:hover {
            width: 240px;
        }

        .db-sidebar.collapsed:hover .menu-title,
        .db-sidebar.collapsed:hover .menu-link span,
        .db-sidebar.collapsed:hover .sidebar-logo a {
            display: inline;
        }

        /* ================= MENU ================= */
        .sidebar-logo {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .sidebar-menu {
            flex: 1;
            overflow-y: auto;
            padding: 8px;
        }

        /* SECTION */
        .menu-section {
            margin-bottom: 6px;
        }

        /* HEADER */
        /* ===== FIX HEADER HEIGHT ===== */

        .menu-header {
            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 2px 6px !important;
            min-height: 24px !important;
            height: auto !important;

            line-height: 1 !important;
        }

        /* hilangkan efek kotak besar */
        .menu-header:hover {
            background: #f5f8fa;
            border-radius: 6px;
        }

        .menu-header:hover {
            background: #f5f8fa;
        }

        .menu-title {
            font-size: 13px;
            font-weight: 600;
        }

        /* ICON */
        .menu-icon {
            width: 20px;
            display: flex;
            justify-content: center;
        }

        .menu-icon-sm {
            width: 20px;
            min-width: 20px;
            display: flex;
            justify-content: center;
        }

        /* ================= SUBMENU ================= */

        /* default hidden */
        .menu-section .menu-content {
            display: none;
            padding-left: 14px;
            margin-top: 2px;
        }

        /* active */
        .menu-section.active .menu-content {
            display: block;
        }

        /* nested */
        .menu-content .menu-content {
            padding-left: 20px;
        }

        .menu-content .menu-content .menu-content {
            padding-left: 28px;
        }

        /* ================= LINK ================= */

        /* 🔥 pakai GRID biar rata */
        .menu-link {
            display: grid;
            grid-template-columns: 20px 1fr;
            align-items: center;

            padding: 2px 6px;
            margin-bottom: 1px;

            font-size: 13px;
            line-height: 1.1;

            border-radius: 5px;
            text-decoration: none;
            color: #5e6278;
            gap: 6px;
        }

        .menu-link:hover {
            background: #f1faff;
            color: #3E97FF;
        }

        /* ================= ARROW ================= */
        .arrow {
            font-size: 10px;
            transition: 0.2s;
            pointer-events: none;
            /* klik tembus */
        }

        .menu-section.active .arrow {
            transform: rotate(180deg);
        }

        .db-sidebar.collapsed .arrow {
            display: none;
        }

        .db-sidebar.collapsed:hover .arrow {
            display: inline-block;
        }

        /* ================= CONTENT ================= */
        .dashboard-main {
            margin-left: 70px;
            transition: margin-left 0.3s ease;
            margin-top: -40px;
        }

        .db-sidebar:hover~.dashboard-main {
            margin-left: 240px;
        }

        /* ================= RESET KACAU ================= */
        .menu-header,
        .menu-link,
        .menu-content {
            all: unset;
        }

        /* ================= HEADER ================= */
        .menu-header {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;

            padding: 2px 6px !important;
            min-height: 24px !important;

            cursor: pointer;
            border-radius: 6px;
        }

        .menu-header:hover {
            background: #f5f8fa;
        }

        /* ================= TITLE ================= */
        .menu-title {
            font-size: 12px !important;
            font-weight: 600;
        }

        /* ================= ICON ================= */
        .menu-icon {
            width: 20px;
            display: flex;
            justify-content: center;
        }

        .menu-icon-sm {
            width: 20px;
            min-width: 20px;
            display: flex;
            justify-content: center;
        }

        /* ================= SUBMENU ================= */
        .menu-section .menu-content {
            display: none;
            padding-left: 14px !important;
            margin-top: 2px !important;
        }

        .menu-section.active .menu-content {
            display: block;
        }

        /* ================= LINK ================= */
        .menu-link {
            display: grid !important;
            grid-template-columns: 20px 1fr;

            align-items: center;

            height: 20px !important;
            padding: 0 6px !important;
            margin: 0 !important;

            font-size: 12px;
            line-height: 1;

            color: #5e6278;
            text-decoration: none;

            gap: 4px;
        }

        .menu-link:hover {
            background: #f1faff;
            color: #3E97FF;
        }

        /* ================= ARROW ================= */
        .arrow {
            font-size: 10px;
            transition: 0.2s;
            pointer-events: none;
        }

        .menu-section.active .arrow {
            transform: rotate(180deg);
        }

        /* ================= SPACING ================= */
        .menu-section {
            margin-bottom: 4px !important;
        }

        /* ===== FORCE COMPACT FINAL ===== */

        .db-sidebar .menu-section .menu-header {
            height: 22px !important;
            min-height: 22px !important;
            padding: 0 6px !important;
        }

        .db-sidebar .menu-section .menu-link {
            height: 18px !important;
            min-height: 18px !important;
            padding: 0 6px !important;
            margin: 0 !important;
            line-height: 1 !important;

            display: grid !important;
            grid-template-columns: 20px 1fr;
            align-items: center;
            gap: 4px;
        }

        .db-sidebar .menu-section .menu-content {
            padding-top: 6px !important;
            /* 🔥 ini yang pasti kelihatan */
            margin-top: 0 !important;
        }

        .db-sidebar .menu-section {
            margin-bottom: 3px !important;
        }

        .menu-section .menu-content {
            margin-top: 8px !important;
            /* 🔥 kasih jarak dari header */
        }

        .menu-section>.menu-content {
            transform: translateY(3px);
            /* 🔥 turun dikit */
        }

        .menu-section>.menu-content>.menu-link:first-child {
            margin-top: 4px !important;
            /* 🔥 ini pasti turun */
        }

        /* kasih jarak antar header dari dalam */
        .db-sidebar .menu-section+.menu-section .menu-header {
            margin-top: 8px !important;
            /* 🔥 ini yang bikin turun */
        }
    </style>
    <!-- SIDEBAR -->
    <div id="sidebarTrigger"></div>
    <div class="db-sidebar collapsed">

        <!-- 🔥 HEADER (FIXED) -->
        <div class="sidebar-logo d-flex align-items-center gap-2">

            <i data-lucide="layout-dashboard" class="w-20px h-20px text-primary"></i>
            <a href="{{ route('dashboard') }}" class="fw-bold text-decoration-none text-dark" style="cursor:pointer">
                SMARTFORM Enterprise
            </a>
        </div>

        <!-- 🔥 SCROLL AREA -->
        <div class="sidebar-menu">

            {{-- ICON MAPPING --}}
            @php
                function getMenuIcon($name)
                {
                    $name = strtolower($name);

                    if (str_contains($name, 'produksi')) {
                        return 'grid';
                    }
                    if (str_contains($name, 'quality')) {
                        return 'check-circle';
                    }
                    if (str_contains($name, 'warehouse')) {
                        return 'box';
                    }
                    if (str_contains($name, 'lain')) {
                        return 'layers';
                    }

                    return 'circle';
                }

                function getChildIcon($name)
                {
                    $name = strtolower($name);

                    if (str_contains($name, 'oee')) {
                        return 'activity';
                    }
                    if (str_contains($name, 'downtime')) {
                        return 'clock';
                    }
                    if (str_contains($name, 'variance')) {
                        return 'trending-up';
                    }
                    if (str_contains($name, 'quality')) {
                        return 'check';
                    }
                    if (str_contains($name, 'stock')) {
                        return 'archive';
                    }
                    if (str_contains($name, 'safety')) {
                        return 'alert-triangle';
                    }

                    return 'dot';
                }
            @endphp

            @foreach ($grouped as $menu)
                @if (isset($menu['header']))
                    @php $icon = getMenuIcon($menu['header']->deskripsi_menu); @endphp

                    <div class="menu-section">

                        <!-- HEADER -->
                        <div class="menu-header d-flex justify-content-between align-items-center">

                            <div class="d-flex align-items-center gap-2">
                                <i data-lucide="{{ $icon }}" class="menu-icon me-2"></i>
                                <span class="menu-title fw-bold text-dark">
                                    {{ strtoupper($menu['header']->deskripsi_menu) }}
                                </span>
                            </div>

                            <span class="arrow">▼</span>
                        </div>

                        <!-- CHILD -->
                        <div class="menu-content">
                            @if (!empty($menu['children']))
                                @foreach ($menu['children'] as $child)
                                    @php
                                        $cicon = getChildIcon($child->deskripsi_menu);

                                        // 🔥 default
                                        $url = '#';

                                        // 🔥 FIX: pakai strtolower dua-duanya
                                        if (str_contains(strtolower($child->deskripsi_menu), 'oee')) {
                                            $url = route('oee.index', ['refresh' => 1]);
                                        }
                                    @endphp

                                    <a href="{{ $url }}"
                                        class="menu-link d-flex align-items-center gap-2 menu-click">

                                        <i data-lucide="{{ $cicon }}" class="menu-icon-sm"></i>

                                        <span>{{ $child->deskripsi_menu }}</span>
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endif
            @endforeach

        </div>
    </div>
    <!-- CONTENT -->
    <div class="dashboard-main">

        <div class="dashboard-content">

            <div class="container-fluid">

                <div class="row g-5">

                    <!-- LEFT -->
                    <div class="col-xl-9">

                        <div class="row g-5">

                            <!-- CARD INFO -->
                            <div class="col-xl-8">
                                <div class="card p-5 same-height d-flex flex-column justify-content-between">

                                    <div>
                                        <div class="title fs-5">SMARTFORM Enterprise</div>
                                        <div class="subtitle mb-4">Pencapaian SMARTFORM</div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-box bg-user me-4">👤</div>
                                            <div>
                                                <div class="main-text">Jumlah Pengguna</div>
                                                <div class="sub-text">User HRIS terdaftar</div>
                                            </div>
                                        </div>
                                        <span class="badge badge-blue">115 User</span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-box bg-issue me-4">💬</div>
                                            <div>
                                                <div class="main-text">Komplain Issue</div>
                                                <div class="sub-text">Based on Tiket IT</div>
                                            </div>
                                        </div>
                                        <span class="badge badge-red">125</span>
                                    </div>

                                </div>
                            </div>

                            <!-- QR -->
                            <div class="col-xl-4">
                                <div
                                    class="card p-5 same-height d-flex flex-column justify-content-center align-items-center text-center">
                                    <div class="title mb-3">Android Mobile APK</div>
                                    <img src="{{ asset('assets/media/logos/apk.png') }}" style="width:110px;">
                                    <div class="mt-3 text-danger fw-semibold">
                                        Klik Link One Drive
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- ACHIEVEMENT -->
                        <div class="card p-6 mt-5">

                            <div class="d-flex justify-content-between mb-5">
                                <div>
                                    <div class="title fs-5">Achievement Platforms</div>
                                    <div class="po fw-bold">DEPARTEMEN PRODUKSI</div>
                                </div>

                                <div>
                                    <button class="btn btn-light btn-sm">Month</button>
                                    <button class="btn btn-light btn-sm">Week</button>
                                    <button class="btn btn-dark btn-sm">Day</button>
                                </div>
                            </div>

                            @for ($i = 0; $i < 10; $i++)
                                <div class="d-flex align-items-center row-item">

                                    <div class="d-flex align-items-center flex-grow-1">
                                        <div class="icon-box bg-play me-4">▶</div>
                                        <div>
                                            <div class="main-text">Penggunaan Platforms</div>
                                            <div class="po">Konfirmasi PO</div>
                                        </div>
                                    </div>

                                    <div class="sub-text" style="width:260px;">
                                        SAP - CO01 Confirmation<br>
                                        Username SAP
                                    </div>

                                    <div class="value text-center" style="width:100px;">
                                        80.25
                                    </div>

                                </div>
                            @endfor

                        </div>

                    </div>

                    <!-- RIGHT -->
                    <div class="col-xl-3">
                        <div class="card p-5 h-100 card-recent">

                            <div class="title mb-4">Recent Activities</div>

                            @for ($i = 0; $i < 8; $i++)
                                <div class="d-flex align-items-center mb-4">
                                    <div style="width:70px;font-size:14px;" class="me-3">08:42</div>

                                    <div style="width:10px;height:10px;background:#3E97FF;border-radius:50%;"
                                        class="me-3">
                                    </div>

                                    <div style="font-size:12px;">
                                        User Test Login Website
                                    </div>
                                </div>
                            @endfor

                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection


<script>
    document.addEventListener("click", function(e) {

        const header = e.target.closest('.menu-header');
        if (!header) return;

        const section = header.closest('.menu-section');

        section.classList.toggle('active');

    });

    document.addEventListener("DOMContentLoaded", function() {

        const sidebar = document.querySelector('.db-sidebar');
        const trigger = document.getElementById('sidebarTrigger');

        // 🔥 mouse masuk kiri → show
        trigger.addEventListener('mouseenter', function() {
            sidebar.classList.add('show');
        });

        // 🔥 mouse masuk sidebar → tetap show
        sidebar.addEventListener('mouseenter', function() {
            sidebar.classList.add('show');
        });

        // 🔥 mouse keluar sidebar → hide lagi
        sidebar.addEventListener('mouseleave', function() {
            sidebar.classList.remove('show');
        });

    });
</script>
