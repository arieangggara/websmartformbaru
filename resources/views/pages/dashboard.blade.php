@extends('layouts.app')

@section('content')
    <style>
        /* ================= BASE ================= */
        .dashboard-content {
            padding: 20px;
        }

        .card {
            border-radius: 16px;
            border: 1px solid #E4E6EF;
            background: #fff;
        }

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
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* MINI MODE */
        .db-sidebar.collapsed {
            width: 70px;
        }

        /* HIDE TEXT */
        .db-sidebar.collapsed .menu-title,
        .db-sidebar.collapsed .menu-link span,
        .db-sidebar.collapsed .sidebar-logo a {
            display: none;
        }

        /* CENTER ICON */
        .db-sidebar.collapsed .menu-header,
        .db-sidebar.collapsed .menu-link {
            justify-content: center;
        }

        /* HOVER EXPAND */
        .db-sidebar.collapsed:hover {
            width: 240px;
        }

        /* SHOW TEXT */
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

        .menu-section {
            margin-bottom: 8px;
        }

        .menu-header {
            cursor: pointer;
            padding: 4px 6px;
            /* 🔥 lebih kecil */
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 30px;
            /* 🔥 fix tinggi */
        }

        .menu-header:hover {
            background: #f5f8fa;
        }

        .menu-title {
            font-size: 13px;
            font-weight: 600;
        }

        .menu-icon {
            width: 20px;
            display: flex;
            justify-content: center;
        }

        /* ================= SUBMENU (FIX UTAMA) ================= */

        /* default: hidden */
        .menu-section .menu-content {
            display: none;
            margin-left: -15px;
            margin-top: 1px;
        }

        /* saat aktif: tampil */
        .menu-section.active .menu-content {
            display: block;
        }

        /* MINI MODE tetap bisa toggle */
        .db-sidebar.collapsed .menu-section.active .menu-content {
            display: block;
        }

        /* ================= LINK ================= */
        .menu-link {
            margin-bottom: 1px;
            /* jarak antar anak */
            font-size: 12px;
            line-height: 0.6;
            padding: 2px 6px;
            border-radius: 5px;
            text-decoration: none;
            color: #5e6278;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .menu-link:hover {
            background: #f1faff;
            color: #3E97FF;
        }

        /* ================= ARROW ================= */
        .arrow {
            display: inline-block;
            transition: transform 0.2s ease;
            font-size: 10px;
        }

        /* rotate */
        .menu-section.active .arrow {
            transform: rotate(180deg);
        }

        /* hide saat mini */
        .db-sidebar.collapsed .arrow {
            display: none;
        }

        /* muncul saat hover */
        .db-sidebar.collapsed:hover .arrow {
            display: inline-block;
        }

        /* ================= CONTENT ================= */
        .dashboard-main {
            margin-left: 70px;
            transition: margin-left 0.3s ease;
            margin-top: -40px;
        }

        /* expand ikut geser */
        .db-sidebar:hover~.dashboard-main {
            margin-left: 240px;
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
