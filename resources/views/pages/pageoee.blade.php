@extends('layouts.app')
@section('content')
    <style>
        .oee-page {
            padding: 0px;
        }



        /* JANGAN BIARKAN PARENT IKUT MELEBAR */
        .card,
        .container-fluid {
            max-width: 100%;
            overflow: hidden;
            min-width: 0 !important;
            /* 🔥 INI KUNCI PALING PENTING */
        }

        .table-wrapper {
            width: 100%;
            overflow: hidden;
        }

        /* parent jangan ikut melebar (Metronic fix) */
        .card {
            min-width: 0 !important;
        }

        /* MOBILE */
        @media (max-width: 500px)
        /* hilangkan overlay per column */
        .tabulator-col,
        .tabulator-col-content {
            background-color: #f1f1f1 !important;
        }

        /* 🔥 MATIKAN OVERLAY SCROLL */
        .tabulator .tabulator-tableHolder::before,
        .tabulator .tabulator-tableHolder::after {
            display: none !important;
            background: none !important;
            content: none !important;
        }

        /* 🔥 matikan rendering layer GPU (penyebab hitam saat scroll) */
        .tabulator .tabulator-tableHolder,
        .tabulator .tabulator-table {
            transform: none !important;
            will-change: auto !important;
        }

        /* 🔥 paksa repaint normal */
        .tabulator-row,
        .tabulator-cell {
            transform: none !important;
        }

        .tabulator .tabulator-tableHolder::before,
        .tabulator .tabulator-tableHolder::after {
            display: none !important;
        }

        .tabulator {
            backface-visibility: hidden;
        }

        .tabulator-cell {
            background-color: #ffffff !important;
        }

        /* zebra tetap */
        .tabulator-row:nth-child(even) .tabulator-cell {
            background-color: #f8f9fa !important;
        }

        /* 🔥 hilangkan semua shadow */
        .tabulator .tabulator-tableHolder {
            box-shadow: none !important;
            background: #fff !important;
        }

        .tabulator-table,
        .tabulator-row,
        .tabulator-cell {
            background: inherit !important;
        }

        /* 🔥 matikan virtual transform */
        .tabulator-table {
            transform: none !important;
        }

        /* 🔥 matikan virtual transform */
        .tabulator-table {
            transform: none !important;
        }

        /* 🔥 force semua layer transparan */
        .tabulator .tabulator-tableHolder * {
            background-image: none !important;
        }


        /* 🔥 container scroll harus bersih */
        .tabulator .tabulator-tableHolder {
            background: transparent !important;
        }

        /* 🔥 semua layer dalam scroll transparan */
        .tabulator .tabulator-tableHolder * {
            background: transparent !important;
        }

        /* 🔥 warna dikontrol oleh row */
        .tabulator-row {
            background-color: #ffffff !important;
        }

        /* zebra */
        .tabulator-row:nth-child(even) {
            background-color: #f8f9fa !important;
        }

        /* hover */
        .tabulator-row:hover {
            background-color: #e8f0fe !important;
        }

        /* selected */
        .tabulator-row.tabulator-selected {
            background-color: #d0e2ff !important;
        }

        /* wrapper scroll */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        /* 🔥 tabulator ikut layar + limit */
        .tabulator {
            width: calc(100vw - 40px) !important;
            max-width: 100% !important;

            /* 🔥 FIX syntax */
        }

        /* 🔥 hilangkan background gelap di scroll area */
        .tabulator .tabulator-tableHolder {
            background: #fff !important;
        }

        /* 🔥 isi tabel */
        .tabulator .tabulator-table {
            background: transparent !important;
        }

        /* 🔥 row normal */
        .tabulator-row {
            background-color: #fff !important;
        }

        /* zebra */
        .tabulator-row:nth-child(even) {
            background-color: #f8f9fa !important;
        }

        /* hover */
        .tabulator-row:hover {
            background-color: #e8f0fe !important;
        }

        /* selected */
        .tabulator-row.tabulator-selected {
            background-color: #d0e2ff !important;
        }



        /* 🔥 WAJIB - ini kunci utama */
        .row>[class*="col"] {
            min-width: 0 !important;
        }


        /* 🔥 HEADER TABULATOR PUTIH */
        .tabulator .tabulator-header {
            background: #ffffff !important;
            border-bottom: 1px solid #E4E6EF !important;
        }

        /* 🔥 KOLOM HEADER */
        .tabulator .tabulator-col {
            background: #ffffff !important;
        }

        /* 🔥 TEXT HEADER */
        .tabulator .tabulator-col-title {
            color: #181C32 !important;
            font-weight: 600;
        }

        /* garis antar header */
        .tabulator .tabulator-col {
            border-right: 1px solid #E4E6EF;
        }

        /* hover header */
        .tabulator .tabulator-col:hover {
            background: #F9F9F9 !important;
        }

        /* tambahan biar aman */
        .card {
            min-width: 0 !important;
        }

        /* isi tabel boleh panjang → scroll */
        .tabulator-table {
            table-layout: fixed !important;
            width: 100% !important;
        }

        /* text panjang tidak dorong kolom */
        .tabulator-cell {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .apexcharts-legend-marker {
            border-radius: 0 !important;
            /* 🔥 paksa jadi kotak */
        }

        .apexcharts-legend {
            display: flex !important;
        }

        .card {
            border-radius: 16px;
            border: 1px solid #E4E6EF;
            background: #fff;
        }

        .title {
            font-weight: 600;
            color: #181C32;
        }

        .sub {
            font-size: 13px;
            color: #A1A5B7;
        }

        .big {
            font-size: 22px;
            font-weight: 700;
        }

        .export-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .export-btn img {
            width: 18px;
        }

        .toggle-group {
            justify-content: flex-start !important;
            gap: 8px;
            margin-left: -20px;
            /* 🔥 geser kiri */
        }

        .toggle-btn {
            border: 1px solid #D1D5DB;
            background: #fff;
            padding: 6px 16px;
            border-radius: 8px;
        }

        .toggle-btn.active {
            background: #1E2A5A;
            color: #fff;
        }

        .box {
            padding: 20px;
            text-align: center;
        }

        .w-150px {
            width: 150px;
        }

        /* ===== TABULATOR STYLE METRONIC ===== */

        /* HEADER CENTER + METRONIC STYLE */
        .tabulator .tabulator-header .tabulator-col {
            text-align: center !important;
            justify-content: center;
        }

        /* TITLE HEADER */
        .tabulator .tabulator-col-title {
            width: 100%;
            text-align: center;
        }

        /* SORT ICON POSITION */
        .tabulator .tabulator-col .tabulator-arrow {
            float: none;
            margin-left: 6px;
        }

        /* HEADER FONT */
        .tabulator .tabulator-col {
            font-weight: 600;
            font-size: 12px;
            color: #7E8299;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* HEADER HEIGHT */
        .tabulator .tabulator-header {
            height: 45px;
            display: flex;
            align-items: center;
        }

        .tabulator .tabulator-header {
            background: #F9F9F9;
            border-bottom: 1px solid #E4E6EF;
        }

        #loadingOverlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;

            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(2px);

            display: none;
            align-items: center;
            justify-content: center;

            z-index: 99999;
            /* 🔥 lebih tinggi dari Metronic */
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 6px solid #E4E6EF;
            border-top: 6px solid #1E2A5A;
            border-radius: 50%;

            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        #dropdownLine {
            position: absolute !important;
            z-index: 9999 !important;
        }

        .card,
        .app-wrapper,
        .content {
            overflow: visible !important;
        }

        /* ===== SIDEBAR FIX KIRI ===== */
        /* 🔥 SIDEBAR PAKSA KELUAR DARI METRONIC */
        .app-sidebar {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;

            width: 70px;
            height: 100vh;

            background: #1E2A5A;

            z-index: 9999999 !important;

            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 20px;

            /* 🔥 INI PENTING BANGET */
            pointer-events: auto;
        }

        /* icon */
        .menu-icon {
            width: 40px;
            height: 40px;
            margin: 10px 0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #A1A5B7;
            cursor: pointer;
        }

        .menu-icon:hover {
            background: #fff;
            color: #1E2A5A;
        }

        /* 🔥 PAKSA SEMUA WRAPPER TIDAK NUTUP */
        .app-wrapper,
        .app-main,
        .content,

        .container-fluid {
            overflow: visible !important;
        }

        /* 🔥 geser content supaya tidak ketutup sidebar */
        .oee-page {
            margin-top: -80px !important;
        }

        /* 🔥 SIDEBAR PAKSA MUNCUL */
        /* 🔥 WRAPPER SIDEBAR (TRANSPARAN) */
        /* 🔥 SIDEBAR PUTIH */
        /* FIX MY SIDEBAR (OEE) */




        /* 🔥 ICON */
        .menu-icon {
            width: 44px;
            height: 44px;

            border-radius: 12px;
            background: #F1F5F9;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #7E8299;
            cursor: pointer;

            transition: all 0.2s ease;
        }

        /* hover */
        .menu-icon:hover {
            background: #E2E8F0;
            transform: translateY(-2px);
        }

        /* active */
        .menu-icon.active {
            background: #1E2A5A;
            color: #ffffff;
        }

        /* 🔥 ICON SIZE */
        .menu-icon i {
            font-size: 18px;
        }

        /* 🔥 GESER CONTENT */
        .oee-page {
            margin-left: 0px !important;
        }

        /* 🔥 FORM JADI LANGSING */
        .form-select,
        .form-control {
            height: 36px !important;
            padding: 4px 10px !important;
            font-size: 13px !important;
        }

        /* 🔥 BUTTON IKUT LANGSING */
        .btn {
            height: 36px !important;
            padding: 4px 14px !important;
            font-size: 13px !important;
        }

        /* 🔥 ICON DALAM BUTTON BIAR PAS */
        .btn i {
            font-size: 14px !important;
        }

        /* 🔥 WRAPPER FILTER BIAR RAPAT */
        .d-flex.flex-wrap.gap-3 {
            gap: 8px !important;
        }

        /* 🔥 CARD FILTER BIAR TIPIS */

        .card .title,
        .card .sub {
            float: left;
        }

        .colchart {
            height: 120px !important;
        }

        .oee-wrapper .my-sidebar {
            background: #fff;
        }

        .arrow {
            display: inline-block;
            transition: transform 0.3s ease;
            font-size: 11px;
            color: #7E8299;
            font-size: 10px;
            transition: 0.2s;
        }

        /* default = bawah */
        .menu-section .arrow {
            transform: rotate(0deg);
        }

        /* saat aktif = atas */
        .menu-section.active .arrow {
            transform: rotate(180deg);
        }

        .menu-icon {
            width: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #A1A5B7;
        }

        /* ICON KECIL SUBMENU */
        .menu-icon-sm {
            width: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-link {
            padding: 6px 10px;
            /* tadinya 8px atau lebih */
            font-size: 14px;
            line-height: 1.2;
            /* 👈 ini penting */
        }

        /* paksa semua section sama */
        .menu-section .menu-header {
            padding: 2px 0 !important;
        }

        .menu-section .menu-content {
            margin-top: 0 !important;
        }

        .menu-section .menu-link {
            padding: 4px 8px !important;
            line-height: 1.1 !important;
        }

        /* FORCE RAPAT SEMUA MENU */
        .db-sidebar .menu-link {
            padding: 3px 8px !important;
            line-height: 1.1 !important;
        }

        .db-sidebar .menu-header {
            height: 28px !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .db-sidebar .menu-content {
            margin-top: 0 !important;
        }

        .db-sidebar {
            height: 100vh;
            display: flex;
            flex-direction: column;
            left: 0;
            /* 🔥 jangan 20px */
        }

        /* HEADER FIX */
        .sidebar-logo {
            padding: 10px;
            flex-shrink: 0;
        }

        /* 🔥 SCROLL AREA */
        .sidebar-menu {
            flex: 1;
            overflow-y: auto;
            padding-bottom: 30px;
            /* biar gak mentok bawah */
        }

        .db-sidebar {
            position: fixed !important;
            top: 80px;
            /* 🔥 SESUAI TINGGI HEADER ATAS */
            left: 0px;
            bottom: 0;
            width: 230px;
            display: flex;
            flex-direction: column;
            background: #fff;
            z-index: 999;
            transition: transform 0.3s ease;
        }

        /* HEADER */
        .sidebar-logo {
            flex-shrink: 0;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        /* 🔥 SCROLL AREA */
        .sidebar-menu {
            flex: 1;
            overflow-y: scroll;
            /* 🔥 paksa scroll */
            padding: 8px;
            padding-bottom: 80px;
            /* 🔥 tambah ruang bawah */
        }

        /* ================= SIDEBAR ================= */
        .db-sidebar {
            width: 240px;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        /* 🔥 COLLAPSED */
        .db-sidebar.collapsed {
            width: 70px;
        }

        /* 🔥 HIDE TEXT */
        .db-sidebar.collapsed .menu-title,
        .db-sidebar.collapsed .menu-link span,
        .db-sidebar.collapsed .sidebar-logo a {
            display: none;
        }

        /* 🔥 CENTER ICON */
        .db-sidebar.collapsed .menu-header,
        .db-sidebar.collapsed .menu-link {
            justify-content: center;
        }

        /* 🔥 HOVER EXPAND */
        .db-sidebar.collapsed:hover {
            width: 240px;
        }

        /* 🔥 SHOW TEXT ON HOVER */
        .db-sidebar.collapsed:hover .menu-title,
        .db-sidebar.collapsed:hover .menu-link span,
        .db-sidebar.collapsed:hover .sidebar-logo a {
            display: inline;
        }



        /* MENU */
        .menu-section {
            margin-bottom: 8px;
        }

        .menu-header {
            cursor: pointer;
            padding: 6px 8px;
            border-radius: 6px;
        }

        .menu-header:hover {
            background: #f5f8fa;
        }

        /* ICON */
        .menu-icon {
            width: 18px;
            height: 18px;
            stroke-width: 2.2;
        }

        .menu-icon-sm {
            width: 14px;
            height: 14px;
            stroke-width: 2;
            opacity: 0.8;
        }

        /* CHILD */
        .menu-content {
            margin-left: 22px;
            margin-top: 4px;
        }

        .menu-link {
            padding: 4px 6px;
            border-radius: 5px;
            text-decoration: none;
            color: #5e6278;
        }

        .menu-link:hover {
            background: #f1faff;
            color: #3E97FF;
        }

        .menu-link:hover i {
            transform: scale(1.15);
        }

        .menu-title {
            font-size: 14px;
            /* 🔥 dari default (biasanya 12-13px) */
            font-weight: 600;
            /* biar lebih tegas */
        }

        .menu-link span {
            font-size: 14px;
            /* child sedikit lebih kecil */
        }



        /* ================= CONTENT ================= */


        /* ================= PAGE ================= */
        .oee-page {
            width: 100%;
            max-width: 100%;
            /* 🔥 FULL LEBAR */
        }



        /* ================= COLLAPSE ================= */
        .db-sidebar.collapsed~.main-content {
            margin-left: 0;
            /* 🔥 FULL SCREEN */
        }

        /* SIDEBAR */
        .db-sidebar {
            position: fixed;
            top: 80px;
            left: 0 !important;
            /* 🔥 INI KUNCI */
            width: 240px;
        }

        .content,
        .container-fluid {
            padding-left: 0 !important;
        }

        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
        }

        .app-wrapper,
        .app-main,
        .content,
        .container,
        .container-fluid {
            margin-left: 0 !important;
            padding-left: 0 !important;
        }

        .db-sidebar.collapsed {
            width: 70px;
        }

        /* CONTENT */


        /* COLLAPSE MODE */
        .db-sidebar.collapsed~.main-content {
            margin-left: 0;
            /* 🔥 FULL WIDTH */
        }



        /* collapse → FULL */
        .db-sidebar.collapsed~.main-content {
            margin-left: 70px;
            width: 100%;
        }

        /* 🔥 paksa semua wrapper full */
        .oee-page,
        .row,
        .card {
            width: 100%;
            max-width: 100%;
        }

        .main-content {
            flex: 1;
            padding: 10px;

            margin-left: 240px;
            /* 🔥 ikut sidebar */
            width: calc(100% - 440px) !important;
            /* 🔥 tidak ketimpa */

            transition: all 0.3s ease;
        }


        /* 🔥 GESER CONTENT TANPA SENTUH LAYOUT */
    </style>



    <div id="loadingOverlay">
        <div class="spinner"></div>
    </div>

    <div class="app-wrapper d-flex">
        <div class="db-sidebar collapsed" id="sidebar">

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
                            <div class="menu-header d-flex justify-content-between align-items-center"
                                onclick="toggleMenu(this)">

                                <div class="d-flex align-items-center gap-2">
                                    <i data-lucide="{{ $icon }}" class="menu-icon"></i>
                                    <span class="menu-title">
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
                                                $url = route('oee.index');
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

        <div class="main-content"
            style="
                                                                                                flex:1;
                                                                                                display:flex;
                                                                                               
                                                                                                align-items:flex-start;
                                                                                            ">
            <div class="oee-page"
                style="
                                                                                                    width:100%;
                                                                                                  
                                                                                                  
                                                                                                ">

                <h3 class="mb-4">OEE Factory</h3>

                <!-- FILTER -->
                <div class="card p-4 mb-4">
                    <div class="row">

                        <div class="col-md-9">
                            <div class="d-flex flex-wrap gap-3 mb-3">
                                <select class="form-select w-150px" id="filterFactory">
                                    <option value="">-- Pilih Factory --</option>

                                    @foreach ($werks as $w)
                                        <option value="{{ $w->WERKS }}">
                                            {{ $w->WERKS }} - {{ $w->WERKS_TXT }}
                                        </option>
                                    @endforeach

                                </select>

                                <!-- 🔥 REVISI DI SINI (DATE RANGE) -->
                                <input type="text" id="filterDateRange" class="form-control w-200px"
                                    placeholder="Pilih Periode">

                                <select class="form-select w-100px">
                                    <option>Gedung</option>
                                </select>

                                <div class="position-relative" style="width: 200px;">

                                    <!-- BUTTON -->
                                    <button type="button" id="filterLine" class="form-select text-start">
                                        -- Line --
                                    </button>

                                    <!-- DROPDOWN -->
                                    <div id="dropdownLine" class="border rounded bg-white p-2 shadow"
                                        style="
            display:none;
            position:absolute;
            z-index:1000;
            width:100%;
            max-height:250px;
            overflow:auto;
            font-size:10px;
        ">

                                        <!-- 🔍 SEARCH -->
                                        <input type="text" id="searchLine" placeholder="Cari line..."
                                            style="width:100%; padding:5px; margin-bottom:6px; border:1px solid #ddd; border-radius:4px;">

                                        <!-- 🔥 ALL LINE -->
                                        <div style="padding:4px 0; border-bottom:1px solid #eee; margin-bottom:6px;">
                                            <label style="cursor:pointer; display:flex; align-items:center; gap:5px;">
                                                <input type="checkbox" id="checkAllLine">
                                                <b>All Line</b>
                                            </label>
                                        </div>

                                        <!-- LIST -->
                                        <div id="listLine">
                                            <small class="text-muted">Pilih Plant dulu</small>
                                        </div>

                                    </div>
                                </div>

                            </div>

                            <div class="d-flex gap-3">
                                <select class="form-select w-150px" id="filterShift">
                                    <option value="" selected>All Shift</option>

                                    @foreach ($shift as $w)
                                        <option value="{{ $w->shift }}">
                                            {{ $w->shift }}
                                        </option>
                                    @endforeach
                                </select>

                                <button class="btn btn-primary" onclick="searchData()">
                                    <i class="ki-outline ki-magnifier"></i> Cari
                                </button>

                                <button class="btn btn-secondary" onclick="resetFilter()">
                                    <i class="ki-outline ki-cross"></i> Reset
                                </button>
                            </div>
                        </div>

                        <div class="col-md-3 d-flex flex-column align-items-end gap-2">
                            <div class="d-flex gap-2">
                                <div class="export-btn bg-light-primary"><img
                                        src="{{ asset('assets/media/logos/word.png') }}">
                                </div>
                                <div class="export-btn bg-light-warning"><img
                                        src="{{ asset('assets/media/logos/image.png') }}">
                                </div>
                                <div class="export-btn bg-light-danger"><img
                                        src="{{ asset('assets/media/logos/pdf.png') }}">
                                </div>
                                <div class="export-btn bg-light-success"><img
                                        src="{{ asset('assets/media/logos/excel.png') }}">
                                </div>
                            </div>

                            <div class="toggle-group">
                                <button class="toggle-btn">CAR</button>
                                <button class="toggle-btn active">PCS</button>
                                <button class="toggle-btn">TON</button>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ================= TOP SUMMARY ================= -->
                <div class="row g-5 mb-5">



                    <div class="col-md-3">
                        <div class="card p-4 colchart">

                            <table style="width:100%;">
                                <tr>

                                    <!-- 🔥 LABEL -->
                                    <td style="vertical-align: middle;">
                                        <div class="title">OEE</div>
                                        <div class="sub">(Overall Equipment Effectiveness)</div>
                                    </td>

                                    <!-- 🔥 CHART -->
                                    <td style="width:100px; text-align:right;">
                                        <div id="oeeChart" style="width:90px; height:90px;"></div>
                                    </td>

                                </tr>
                            </table>

                        </div>
                    </div>



                    <div class="col-md-3">
                        <div class="card box colchart">
                            <div class="title">Transaksi</div>
                            <div class="sub">(Jumlah PO & Shift)</div>
                            <div id="total_row" class="big mt-2" style="font-size:16px;">{{ $total_row ?? 0 }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card box  colchart">
                            <div class="title">Target Output</div>
                            <div class="sub">(Waktu x Speed Mesin)</div>
                            <div id="total_target" class="big mt-2" style="font-size:16px;">{{ $total_target_fmt ?? 0 }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card box  colchart">
                            <div class="title">Actual Output</div>
                            <div class="sub">(Approved GR Parsial)</div>
                            <div id="total_output" class="big mt-2" style="font-size:16px;">{{ $total_output_fmt ?? 0 }}
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ================= CHART OEE ================= -->
                <div class="card p-5 mb-5">
                    <div id="chartOEE" style="width:100%; height:350px;"></div>
                </div>

                <!-- ================= BOTTOM SUMMARY ================= -->
                <div class="row g-5 mb-5">

                    <div class="col-md-3">
                        <div class="card p-4 colchart">

                            <table style="width:100%;">
                                <tr>

                                    <!-- 🔥 LABEL -->
                                    <td style="vertical-align: middle;">
                                        <div class="title">Achievement</div>
                                        <div class="sub">(Volume)</div>
                                    </td>

                                    <!-- 🔥 CHART -->
                                    <td style="width:100px; text-align:right;">
                                        <div id="achievementChart" style="width:90px; height:90px;"></div>
                                    </td>

                                </tr>
                            </table>

                        </div>
                    </div>



                    <div class="col-md-3">
                        <div class="card box  colchart">
                            <div class="title">Transaksi</div>
                            <div class="sub">(Jumlah PO & Shift)</div>
                            <div id="total_row_2" class="big mt-2" style="font-size:16px;">
                                {{ $dbdatapo->total_row ?? 0 }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card box  colchart">
                            <div class="title">Target Output</div>
                            <div class="sub">(Target PO)</div>
                            <div id="total_tgpo_2" class="big mt-2" style="font-size:16px;">{{ $total_tgpo_fmt ?? 0 }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card box  colchart">
                            <div class="title">Actual Output</div>
                            <div class="sub">(Approved GR Parsial)</div>
                            <div id="total_output_2" class="big mt-2" style="font-size:16px;">
                                {{ $total_output_fmt ?? 0 }}
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ================= CHART VOLUME ================= -->
                <div class="card p-5">
                    <div id="chartVolume" style="width:100%; height:350px;"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <!-- SEARCH -->
                    <div class="position-relative w-300px">
                        <i class="ki-outline ki-magnifier position-absolute top-50 translate-middle-y ms-3"></i>
                        <input type="text" id="searchTable" class="form-control ps-10"
                            placeholder="Cari Production Order">
                    </div>

                    <!-- ACTION BUTTON -->
                    <div class="d-flex gap-2" style="margin-top: 30px">

                        <!-- 🔥 FETCH GRID -->
                        <button id="fetchGrid" class="btn btn-primary d-flex align-items-center gap-2">
                            <i class="ki-outline ki-arrows-circle"></i>
                            <span>Fetch Data</span>
                        </button>

                        <!-- EXPORT -->
                        <button id="exportExcel" class="btn btn-light-success d-flex align-items-center gap-2">
                            <img src="{{ asset('assets/media/logos/excel.png') }}" style="height:20px;">
                            <span>Export</span>
                        </button>

                    </div>

                </div>

                <div id="tabulatorGrid" style="margin-top: 10px;"></div>

            </div>
        </div>
    </div>



    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


    <link href="{{ asset('assets/tabulator/tabulator.min.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/tabulator/tabulator.min.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.jsdelivr.net/npm/echarts/dist/echarts.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
    <script src="https://cdn.jsdelivr.net/npm/moment/min/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>


    <script>
        function toggleMenu(el) {

            const parent = el.parentElement;
            const content = parent.querySelector('.menu-content');
            const arrow = el.querySelector('.arrow');

            parent.classList.toggle("active");

            if (!content) return;

            if (content.style.display === "block") {
                content.style.display = "none";
                if (arrow) arrow.style.transform = "rotate(0deg)";
            } else {
                content.style.display = "block";
                if (arrow) arrow.style.transform = "rotate(180deg)";
            }
        }
    </script>

    <script>
        let resizeTimer;





        let oeeChart; // 🔥 global

        let achivChart; // 🔥 global

        let oeeChartline; // 🔥 global
        let achivChartline; // 🔥 global
        let table;

        let selectedLines = [];

        let indexload = 1; // default: index

        window.addEventListener('load', function() {

            // 🔥 reset factory
            document.getElementById('filterFactory').value = '';

            // 🔥 reset date range
            document.getElementById('filterDateRange').value = '';

            // 🔥 reset line (custom dropdown)
            selectedLines = [];
            document.getElementById('filterLine').innerText = '-- Line --';

            // 🔥 reset shift (kalau ada)
            const shift = document.getElementById('filterShift');
            if (shift) shift.value = '';

        });

        document.querySelectorAll('.toggle-btn').forEach(btn => {
            btn.addEventListener('click', function() {

                // ambil type dari text button
                const type = this.innerText.trim();

                // active button
                document.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                // 🔥 panggil function kamu
                loadOee(type);
            });
        });



        function showLoading() {
            document.getElementById('loadingOverlay').style.display = 'flex';
        }

        function hideLoading() {
            document.getElementById('loadingOverlay').style.display = 'none';
        }

        /* DONUT OEE */
        document.addEventListener("DOMContentLoaded", function() {
            var chart = echarts.init(document.getElementById('oeeChart'));

            chart.setOption({
                tooltip: {
                    show: false
                },

                series: [{
                    type: 'pie',
                    radius: ['65%', '85%'],
                    silent: true,

                    label: {
                        show: false // ❌ tidak ada label putih
                    },

                    data: [{
                            value: {{ $oee }},
                            itemStyle: {
                                color: '#1E2A5A'
                            }
                        },
                        {
                            value: {{ 100 - $oee }},
                            itemStyle: {
                                color: '#E4E6EF'
                            }
                        }
                    ]
                }],

                // 🔥 ANGKA TENGAH (INI PENGGANTI TOTAL APEX)
                graphic: {
                    type: 'text',
                    left: 'center',
                    top: 'center',
                    style: {
                        text: '{{ number_format($oee, 2) }}%',
                        textAlign: 'center',
                        fill: '#000',
                        fontSize: 16,
                        fontWeight: 'bold'
                    }
                }
            });
        });
        /* DONUT ACHIEVEMENT */

        document.addEventListener("DOMContentLoaded", function() {

            var achivChart = echarts.init(document.getElementById('achievementChart'));

            achivChart.setOption({
                tooltip: {
                    show: false
                },

                series: [{
                    type: 'pie',
                    radius: ['65%', '85%'],
                    silent: true,

                    label: {
                        show: false // ❌ hilangkan label putih
                    },

                    data: [{
                            value: {{ $achiv }},
                            itemStyle: {
                                color: '#1E2A5A'
                            }
                        },
                        {
                            value: {{ 100 - $achiv }},
                            itemStyle: {
                                color: '#E4E6EF'
                            }
                        }
                    ]
                }],

                // 🔥 ANGKA TENGAH
                graphic: [{
                        type: 'text',
                        left: 'center',
                        top: '45%',
                        style: {
                            text: '{{ number_format($achiv, 2) }}%',
                            fill: '#000',
                            fontSize: 16,
                            fontWeight: 'bold',
                            textAlign: 'center'
                        }
                    },
                    {
                        type: 'text',
                        left: 'center',
                        top: '60%',
                        style: {
                            text: 'ACH',
                            fill: '#666',
                            fontSize: 10,
                            textAlign: 'center'
                        }
                    }
                ]
            });
        });


        /* OEE COMBO */
        const weeks = @json($weeks);
        const oeeData = @json($oeearray);
        const std = Number(@json($std)) || 0;

        // garis lurus
        const stdLine = Array(weeks.length).fill(std);

        console.log("ECHART START"); // 🔥 WAJIB muncul

        const el = document.getElementById('chartOEE');



        /* VOLUME */





        document.querySelectorAll('.toggle-btn').forEach(btn => {
            btn.onclick = () => {
                document.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {


            const shiftSelect = document.getElementById("filterShift");

            if (shiftSelect) {
                shiftSelect.selectedIndex = 0; // 🔥 pilih option pertama
            }


            let oee = @json($oeearray ?? []);

            console.log("oee:", oee);



            let wrapper = document.querySelector(".table-wrapper");
            let grid = document.querySelector("#tabulatorGrid");




            // SEMBUNYIKAN TABLE ASLI


            // INIT TABULATOR
            table = new Tabulator("#tabulatorGrid", {
                data: [],
                layout: "fitDataStretch",
                pagination: "local",
                paginationSize: 10,
                responsiveLayout: false,

                // 🔥 INI YANG BIKIN SCROLL
                movableColumns: true,

                columns: [


                    {
                        title: "Plant",
                        field: "WERKS"
                    },

                    {
                        title: "WorkCenter",
                        field: "ARBPL"
                    },
                    {
                        title: "WorkCenter Name",
                        field: "ARBPL_NAME"
                    },

                    {
                        title: "PO",
                        field: "AUFNR"
                    },
                    {
                        title: "PO Date",
                        field: "GSTRP"
                    },

                    {
                        title: "Material",
                        field: "PLNBEZ",
                        formatter: function(cell) {
                            let value = cell.getValue();
                            return value ? value.replace(/^0+/, '') : value;
                        }
                    },

                    {
                        title: "Material Desc",
                        field: "MAKTX"
                    },
                    {
                        title: "Shift",
                        field: "Shift"
                    },
                    {
                        title: "Start Date",
                        field: "Datestart"
                    },
                    {
                        title: "Start Time",
                        field: "Timestart"
                    },
                    {
                        title: "Finish Date",
                        field: "Datefinish"
                    },
                    {
                        title: "Finish Time",
                        field: "Timefinish"
                    },


                    {
                        title: "Target(Car)",
                        field: "Targetkar",
                        hozAlign: "right"
                    },
                    {
                        title: "Target(Pcs)",
                        field: "Targetpcs",
                        hozAlign: "right"
                    },
                    {
                        title: "Target(Ton)",
                        field: "Targetton",
                        hozAlign: "right"
                    },

                    {
                        title: "Output Actual (CAR) ",
                        field: "output_kar",
                        hozAlign: "right"
                    },
                    {
                        title: "Output (Pcs)",
                        field: "output_pcs",
                        hozAlign: "right"
                    },
                    {
                        title: "Output (Ton)",
                        field: "output_ton",
                        hozAlign: "right"
                    },

                    {
                        title: "Availability Time",
                        field: "availtime",
                        hozAlign: "right"
                    },
                    {
                        title: "Downtime (Menit)",
                        field: "dtime",
                        hozAlign: "right"
                    },
                    {
                        title: "Durasi PO",
                        field: "totaltime",
                        hozAlign: "right"
                    },
                    {
                        title: "% OEE(Car)",
                        field: "oee_kar",
                        hozAlign: "center"
                    },
                    {
                        title: "% OEE(pcs)",
                        field: "oee_pcs",
                        hozAlign: "center"
                    },
                    {
                        title: "% OEE(ton)",
                        field: "oee_ton",
                        hozAlign: "center"
                    },
                    {
                        title: "% Downtime",
                        field: "persendowntime",
                        hozAlign: "center"
                    },
                    {
                        title: "% Unaccountable Loss(Car)",
                        field: "UnaccountableLoss_kar",
                        hozAlign: "center"
                    },
                    {
                        title: "% Unaccountable Loss(pcs)",
                        field: "UnaccountableLoss_pcs",
                        hozAlign: "center"
                    },
                    {
                        title: "% Unaccountable Loss(ton)",
                        field: "UnaccountableLoss_ton",
                        hozAlign: "center"
                    },

                    {
                        title: "Target PO(CAR)",
                        field: "tgpo_kar",
                        hozAlign: "right"
                    },
                    {
                        title: "Target PO(Pcs)",
                        field: "tgpo_pcs",
                        hozAlign: "right"
                    },
                    {
                        title: "Target PO(Ton)",
                        field: "tgpo_ton",
                        hozAlign: "right"
                    },

                    {
                        title: "Achievement(Car)",
                        field: "Achievement_kar",
                        hozAlign: "right"
                    },
                    {
                        title: "Achievement(Pcs)",
                        field: "Achievement_pcs",
                        hozAlign: "right"
                    },
                    {
                        title: "Achievement(Ton)",
                        field: "Achievement_ton",
                        hozAlign: "right"
                    }

                ]
            });

            // SEARCH
            document.getElementById("searchTable").addEventListener("keyup", function() {
                let val = this.value.toLowerCase();

                table.setFilter(data =>
                    Object.values(data).some(v =>
                        String(v).toLowerCase().includes(val)
                    )
                );
            });

            // EXPORT
            document.getElementById("exportExcel").addEventListener("click", function() {
                table.download("xlsx", "OEE_Data.xlsx", {
                    sheetName: "OEE"
                });
            });

        });


        document.getElementById("filterFactory").addEventListener("change", function() {

            let werks = this.value;

            // reset pilihan sebelumnya
            selectedLines = [];
            document.getElementById("filterLine").innerText = "-- Line --";

            let list = document.getElementById("listLine");

            if (!werks) {
                list.innerHTML = '<small class="text-muted">Pilih factory dulu</small>';
                return;
            }

            fetch(`{{ url('/get-line') }}?werks=${werks}`)
                .then(res => res.json())
                .then(data => {

                    let html = '';

                    data.forEach(line => {
                        html += `
                                                                                                                <label class="line-item" style="display:block; cursor:pointer;">
                                                                                                                    <input type="checkbox" class="line-checkbox" value="${line}">
                                                                                                                    ${line}
                                                                                                                </label>
                                                                                                            `;
                    });

                    list.innerHTML = html;

                });

        });
    </script>

    <script>
        function loadOeelama(type) {

            showLoading();

            fetch(`{{ url('/get-oee') }}?type=${type}`)
                .then(res => res.json())
                .then(data => {

                    // ================= TEXT =================
                    document.getElementById('total_target').innerText = data.total_target;
                    document.getElementById('total_output').innerText = data.total_output;
                    document.getElementById('total_output_2').innerText = data.total_output;
                    document.getElementById('total_row').innerText = data.total_row;
                    document.getElementById('total_row_2').innerText = data.total_row;
                    document.getElementById('total_tgpo_2').innerText = data.total_tgpo;

                    // ================= DONUT =================
                    oeeChart.updateSeries([data.oee, 100 - data.oee]);
                    achivChart.updateSeries([data.achiv, 100 - data.achiv]);

                    // ================= OEE CHART =================
                    if (oeeChartLine) oeeChartLine.destroy();

                    oeeChartLine = new ApexCharts(document.querySelector("#chartOEE"), {
                        chart: {
                            height: 350,
                            type: 'line',
                            redrawOnWindowResize: true,
                            redrawOnParentResize: true
                        },

                        series: [{
                                name: 'Actual Overall Equipment Effectiveness (% OEE)',
                                type: 'column',
                                data: oeeData
                            },
                            {
                                name: 'Target Overall Equipment Effectiveness (% OEE)',
                                type: 'line',
                                data: stdLine
                            }
                        ],

                        colors: ['#1E2A5A', '#8ECAD1'],

                        legend: {
                            show: true,
                            position: 'top',
                            horizontalAlign: 'left',
                            markers: {
                                width: 12,
                                height: 12,
                                radius: 0
                            }
                        },

                        stroke: {
                            width: [0, 3],
                            curve: 'straight'
                        },

                        markers: {
                            size: [0, 5],
                            colors: ['#8ECAD1'],
                            strokeColors: '#8ECAD1'
                        },

                        plotOptions: {
                            bar: {
                                dataLabels: {
                                    position: 'center'
                                }
                            }
                        },

                        xaxis: {
                            categories: weeks,
                            tickPlacement: 'on'
                        },

                        yaxis: {
                            max: 100
                        },

                        dataLabels: {
                            enabled: true,
                            enabledOnSeries: [0, 1],

                            formatter: function(val, opts) {

                                if (opts.seriesIndex === 0) {
                                    return val.toFixed(2) + '%';
                                }

                                if (opts.seriesIndex === 1 && opts.dataPointIndex === 0) {
                                    return val.toFixed(2) + '%';
                                }

                                return '';
                            },

                            style: {
                                colors: ['#FFFFFF', '#000000'],
                                fontWeight: 'bold'
                            },

                            background: {
                                enabled: false
                            }
                        }

                    });

                    oeeChartLine.render();

                    // ================= ACHIV =================
                    if (achivChartLine) achivChartLine.destroy();

                    achivChartLine = new ApexCharts(document.querySelector("#chartVolume"), {
                        chart: {
                            height: 350,
                            type: 'bar',
                            redrawOnWindowResize: true,
                            redrawOnParentResize: true
                        },

                        series: [{
                            name: 'Actual Volume (%)',
                            data: achivData
                        }],

                        colors: ['#1E2A5A'],

                        legend: {
                            show: true,
                            showForSingleSeries: true,
                            position: 'top',
                            horizontalAlign: 'left',
                            markers: {
                                width: 12,
                                height: 12,
                                radius: 0
                            }
                        },

                        xaxis: {
                            categories: weeks2
                        },

                        yaxis: {
                            max: 100
                        },

                        dataLabels: {
                            enabled: true,
                            formatter: function(val) {
                                return val.toFixed(2);
                            }
                        }
                    });

                    achivChartLine.render();

                })
                .finally(() => {
                    hideLoading();
                });
        }
    </script>

    <script>
        function loadOee(type) {

            showLoading();

            const factory = document.getElementById('filterFactory').value;

            // 🔥 DATE RANGE
            const val = document.getElementById('filterDateRange').value;

            let start = '';
            let end = '';

            if (val && val.includes(' - ')) {
                const range = val.split(' - ');
                start = range[0];
                end = range[1];
            }

            // 🔥 MULTI LINE
            const line = (typeof selectedLines !== 'undefined' && selectedLines.length) ?
                selectedLines.join(',') :
                '';

            const shift = document.getElementById('filterShift').value;

            // 🔥 TAMBAHAN MODE (INI SAJA)
            const params = new URLSearchParams({
                type: type,
                factory: factory,
                start: start,
                end: end,
                line: line,
                shift: shift,
                mode: indexload // 🔥 penting
            });

            fetch(`{{ url('/get-oee') }}?${params.toString()}`)
                .then(res => res.json())
                .then(data => {

                    document.getElementById('total_target').innerText = data.total_target;
                    document.getElementById('total_output').innerText = data.total_output;
                    document.getElementById('total_output_2').innerText = data.total_output;
                    document.getElementById('total_row').innerText = data.total_row;
                    document.getElementById('total_row_2').innerText = data.total_row;
                    document.getElementById('total_tgpo_2').innerText = data.total_tgpo;

                    // ================= DONUT =================
                    echarts.dispose(document.getElementById('oeeChart'));

                    var oeeChart = echarts.init(document.getElementById('oeeChart'));

                    oeeChart.setOption({
                        series: [{
                            type: 'pie',
                            radius: ['65%', '85%'],
                            data: [{
                                    value: data.oee,
                                    itemStyle: {
                                        color: '#1E2A5A'
                                    }
                                },
                                {
                                    value: 100 - data.oee,
                                    itemStyle: {
                                        color: '#E4E6EF'
                                    }
                                }
                            ],
                            label: {
                                show: false
                            }
                        }],
                        graphic: {
                            type: 'text',
                            left: 'center',
                            top: 'center',
                            style: {
                                text: data.oee.toFixed(2) + '%',
                                fill: '#000',
                                fontSize: 16,
                                fontWeight: 'bold'
                            }
                        }
                    });


                    echarts.dispose(document.getElementById('achievementChart'));

                    var achivChart = echarts.init(document.getElementById('achievementChart'));

                    achivChart.setOption({
                        series: [{
                            type: 'pie',
                            radius: ['65%', '85%'],
                            data: [{
                                    value: data.achiv,
                                    itemStyle: {
                                        color: '#1E2A5A'
                                    }
                                },
                                {
                                    value: 100 - data.achiv,
                                    itemStyle: {
                                        color: '#E4E6EF'
                                    }
                                }
                            ],
                            label: {
                                show: false
                            }
                        }],
                        graphic: {
                            type: 'text',
                            left: 'center',
                            top: 'center',
                            style: {
                                text: data.achiv.toFixed(2) + '%',
                                fill: '#000',
                                fontSize: 16,
                                fontWeight: 'bold'
                            }
                        }
                    });
                    // ================= DATA =================
                    const weeks = data.weeks;
                    const oeeData = data.oeearray;
                    const stdLine = Array(weeks.length).fill(data.std);

                    const weeks2 = data.weeksachiv;
                    const achivData = data.achivarray;

                    // ================= OEE =================
                    const el = document.getElementById('chartOEE');
                    let chart = echarts.getInstanceByDom(el);

                    if (!chart) {
                        chart = echarts.init(el);
                    }

                    chart.setOption({

                        tooltip: {
                            trigger: 'axis'
                        },

                        legend: {
                            top: 0,
                            left: 0
                        },

                        grid: {
                            left: 0,
                            right: 0,
                            top: 40,
                            bottom: 70, // tambah sedikit biar aman untuk slider + label
                            containLabel: true
                        },

                        // 🔥 ZOOM / SCROLL
                        dataZoom: [{
                                type: 'slider',
                                show: true,
                                xAxisIndex: 0,
                                filterMode: 'none',
                                height: 20,
                                bottom: 10,
                                startValue: 0,
                                endValue: 6 // 🔥 lebih sedikit data → bar jadi lebih lebar
                            },
                            {
                                type: 'inside',
                                xAxisIndex: 0,
                                filterMode: 'none',
                                startValue: 0,
                                endValue: 6
                            }
                        ],

                        xAxis: {
                            type: 'category',
                            data: weeks,
                            axisLabel: {
                                rotate: 45,
                                fontSize: 10
                            }
                        },

                        yAxis: {
                            type: 'value',
                            max: 100
                        },

                        series: [{
                                name: 'Actual Overall Equipment Effectiveness (% OEE)',
                                type: 'bar',
                                data: oeeData,

                                itemStyle: {
                                    color: '#1E2A5A'
                                },

                                // 🔥 KUNCI UTAMA BESARIN BAR
                                barWidth: 35,
                                barMaxWidth: 45,
                                barMinHeight: 2,
                                barCategoryGap: '10%', // jarak antar kategori diperkecil
                                barGap: '5%', // jarak antar series (kalau nanti ada multi bar)

                                label: {
                                    show: true,
                                    position: 'inside',
                                    color: '#fff',
                                    fontSize: 9,
                                    formatter: function(p) {
                                        return p.value != null ?
                                            p.value.toFixed(1) :
                                            '';
                                    }
                                }
                            },
                            {
                                name: 'Target Overall Equipment Effectiveness (% OEE)',
                                type: 'line',
                                data: stdLine,

                                lineStyle: {
                                    color: '#8ECAD1',
                                    width: 2
                                },

                                symbol: 'circle',
                                symbolSize: 6,
                                smooth: true
                            }
                        ]

                    }, true); // ================= ACHIV =================
                    // ================= ACHIV =================
                    const elVol = document.getElementById('chartVolume');
                    let chartVol = echarts.getInstanceByDom(elVol);

                    if (!chartVol) {
                        chartVol = echarts.init(elVol);
                    }

                    chart.setOption({

                        tooltip: {
                            trigger: 'axis'
                        },

                        legend: {
                            top: 0,
                            left: 0
                        },

                        grid: {
                            left: 0,
                            right: 0,
                            top: 40,
                            bottom: 70, // tambah sedikit biar aman untuk slider + label
                            containLabel: true
                        },

                        // 🔥 ZOOM / SCROLL
                        dataZoom: [{
                                type: 'slider',
                                show: true,
                                xAxisIndex: 0,
                                filterMode: 'none',
                                height: 20,
                                bottom: 10,
                                startValue: 0,
                                endValue: 6 // 🔥 lebih sedikit data → bar jadi lebih lebar
                            },
                            {
                                type: 'inside',
                                xAxisIndex: 0,
                                filterMode: 'none',
                                startValue: 0,
                                endValue: 6
                            }
                        ],

                        xAxis: {
                            type: 'category',
                            data: weeks,
                            axisLabel: {
                                rotate: 45,
                                fontSize: 10
                            }
                        },

                        yAxis: {
                            type: 'value',
                            max: 100
                        },

                        series: [{
                                name: 'Actual Overall Equipment Effectiveness (% OEE)',
                                type: 'bar',
                                data: oeeData,

                                itemStyle: {
                                    color: '#1E2A5A'
                                },

                                // 🔥 KUNCI UTAMA BESARIN BAR
                                barWidth: 35,
                                barMaxWidth: 45,
                                barMinHeight: 2,
                                barCategoryGap: '10%', // jarak antar kategori diperkecil
                                barGap: '5%', // jarak antar series (kalau nanti ada multi bar)

                                label: {
                                    show: true,
                                    position: 'inside',
                                    color: '#fff',
                                    fontSize: 9,
                                    formatter: function(p) {
                                        return p.value != null ?
                                            p.value.toFixed(1) :
                                            '';
                                    }
                                }
                            },
                            {
                                name: 'Target Overall Equipment Effectiveness (% OEE)',
                                type: 'line',
                                data: stdLine,

                                lineStyle: {
                                    color: '#8ECAD1',
                                    width: 2
                                },

                                symbol: 'circle',
                                symbolSize: 6,
                                smooth: true
                            }
                        ]

                    }, true); // ================= ACHIV =================
                })
                .finally(() => {
                    hideLoading();
                });
        }
    </script>

    <script>
        // 🔥 GLOBAL MODE (WAJIB DI ATAS)

        function resetFilter() {

            // 🔥 reset mode ke index
            indexload = 1;

            // 🔥 reset factory
            document.getElementById('filterFactory').value = '';

            // 🔥 reset date range
            document.getElementById('filterDateRange').value = '';

            // 🔥 reset shift
            const shift = document.getElementById('filterShift');
            if (shift) shift.value = '';

            // 🔥 reset line
            selectedLines = [];
            document.getElementById('filterLine').innerText = '-- Line --';

            // 🔥 optional: kosongkan dropdown checkbox
            document.querySelectorAll('#dropdownLine input[type=checkbox]').forEach(el => el.checked = false);

        }


        // 🔥 CACHE ARRAY (BIAR GAK CREATE TERUS)
        const stdCache = {};

        function getStdLine(len, val) {
            if (!stdCache[len]) {
                stdCache[len] = new Array(len).fill(val);
            }
            return stdCache[len];
        }

        function searchData() {


            table.setData([]);
            
            const t0 = performance.now(); // 🔥 start time

            indexload = 2;

            document.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.toggle-btn')[1].classList.add('active');

            const factory = document.getElementById('filterFactory').value;
            const val = document.getElementById('filterDateRange').value;

            let start = '';
            let end = '';

            if (val && val.includes(' - ')) {
                const range = val.split(' - ');
                start = range[0];
                end = range[1];
            }

            const allLineChecked = document.getElementById('checkAllLine').checked;

            let line = '';

            if (allLineChecked) {
                // 🔥 ambil semua value line
                line = [...document.querySelectorAll('.line-checkbox')]
                    .map(el => el.value)
                    .join(',');
            } else {
                line = (typeof selectedLines !== 'undefined' && selectedLines.length) ?
                    selectedLines.join(',') :
                    '';
            }
            const shift = document.getElementById('filterShift').value;

            if (!factory && !start && !end && !line && !shift) {
                Swal.fire({
                    icon: 'info',
                    title: 'Pilih Filter',
                    text: 'Minimal 1 filter terpilih.'
                });
                return;
            }



            const params = `factory=${factory}&start=${start}&end=${end}&line=${line}&shift=${shift}&mode=${indexload}`;


            fetch(`{{ url('/search-oee') }}?${params}`)
                .then(res => {

                    const t1 = performance.now();
                    console.log('⏱️ WAIT RESPONSE:', (t1 - t0).toFixed(2), 'ms');

                    return res.text(); // 🔥 WAJIB RETURN
                })
                .then(text => {

                    const t2 = performance.now();
                    console.log('⏱️ DOWNLOAD TEXT:', (t2 - t0).toFixed(2), 'ms');

                    // 🔥 non blocking parse
                    setTimeout(() => {

                        const data = JSON.parse(text);

                        const t3 = performance.now();
                        console.log('⏱️ PARSE JSON:', (t3 - t0).toFixed(2), 'ms');

                        // ================= SUMMARY =================
                        document.getElementById('total_target').innerText = data.total_target;
                        document.getElementById('total_output').innerText = data.total_output;
                        document.getElementById('total_output_2').innerText = data.total_output;
                        document.getElementById('total_row').innerText = data.total_row;
                        document.getElementById('total_row_2').innerText = data.total_row;
                        document.getElementById('total_tgpo_2').innerText = data.total_tgpo;

                        // ================= DONUT =================
                        setTimeout(() => {

                            let oeeChart = echarts.getInstanceByDom(document.getElementById(
                                'oeeChart'));
                            if (!oeeChart) oeeChart = echarts.init(document.getElementById('oeeChart'));

                            oeeChart.setOption({
                                animation: false,
                                series: [{
                                    type: 'pie',
                                    radius: ['65%', '85%'],
                                    data: [{
                                            value: data.oee,
                                            itemStyle: {
                                                color: '#1E2A5A'
                                            }
                                        },
                                        {
                                            value: 100 - data.oee,
                                            itemStyle: {
                                                color: '#E4E6EF'
                                            }
                                        }
                                    ]
                                }],
                                graphic: {
                                    type: 'text',
                                    left: 'center',
                                    top: 'center',
                                    style: {
                                        text: data.oee.toFixed(2) + '%'
                                    }
                                }
                            }, false);

                            let achivChart = echarts.getInstanceByDom(document.getElementById(
                                'achievementChart'));
                            if (!achivChart) achivChart = echarts.init(document.getElementById(
                                'achievementChart'));

                            achivChart.setOption({
                                animation: false,
                                series: [{
                                    type: 'pie',
                                    radius: ['65%', '85%'],
                                    data: [{
                                            value: data.achiv,
                                            itemStyle: {
                                                color: '#1E2A5A'
                                            }
                                        },
                                        {
                                            value: 100 - data.achiv,
                                            itemStyle: {
                                                color: '#E4E6EF'
                                            }
                                        }
                                    ]
                                }],
                                graphic: {
                                    type: 'text',
                                    left: 'center',
                                    top: 'center',
                                    style: {
                                        text: data.achiv.toFixed(2) + '%'
                                    }
                                }
                            }, false);

                        }, 0);

                        // ================= CHART BESAR =================
                        requestAnimationFrame(() => {

                            let chart = echarts.getInstanceByDom(document.getElementById('chartOEE'));
                            if (!chart) chart = echarts.init(document.getElementById('chartOEE'));

                            chart.setOption({
                                animation: false,
                                xAxis: {
                                    data: data.weeks
                                },
                                series: [{
                                        data: data.oeearray
                                    },
                                    {
                                        data: getStdLine(data.weeks.length, data.std)
                                    }
                                ]
                            }, false);

                            let chartVol = echarts.getInstanceByDom(document.getElementById(
                                'chartVolume'));
                            if (!chartVol) chartVol = echarts.init(document.getElementById(
                                'chartVolume'));

                            chartVol.setOption({
                                animation: false,
                                xAxis: {
                                    data: data.weeks
                                },
                                series: [{
                                    data: data.achivarray
                                }]
                            }, false);

                        });

                    }, 0);

                })
                .catch(err => console.error(err))
                .finally(() => {

                    if (table) {
                        table.setData(data.dbdatagrid);
                    }

                    const tEnd = performance.now();
                    console.log('⏱️ TOTAL:', (tEnd - t0).toFixed(2), 'ms');

                });

        }
        // ================= TABLE ASYNC =================
        function loadTableAsync(params) {

            fetch(`{{ url('/search-oee-table') }}?${params}`)
                .then(res => res.text())
                .then(text => {

                    // 🔥 NON BLOCKING TABLE
                    setTimeout(() => {

                        const data = JSON.parse(text);

                        if (table) {
                            table.setData(data.dbdatagrid);
                        }

                    }, 0);

                });

        }
    </script>

    <script>
        window.addEventListener('load', function() {

            console.log("ECHART FIX RUN");

            const el = document.getElementById('chartOEE');

            if (!el) {
                console.error('chartOEE tidak ada');
                return;
            }

            // 🔥 DATA AMAN
            const weeks = @json($weeks ?? []);
            const oeeData = @json($oeearray ?? []);
            const std = Number(@json($std ?? 0)) || 0;
            const stdLine = Array(weeks.length).fill(std);

            const weeks2 = @json($weeksachiv);
            const achivData = @json($achivarray);


            // 🔥 DESTROY JIKA ADA (ANTI DOUBLE RENDER)
            if (window.oeeChartEchart) {
                window.oeeChartEchart.dispose();
            }

            // 🔥 INIT
            const chart = echarts.init(el);
            window.oeeChartEchart = chart;

            chart.setOption({

                tooltip: {
                    trigger: 'axis'
                },

                legend: {
                    top: 0,
                    left: 0
                },

                // 🔥 FIX GRID (kasih ruang label)
                grid: {
                    left: 0,
                    right: 0,
                    top: 40,
                    bottom: 40, // 🔥 jangan 0 biar label bawah aman
                    containLabel: true
                },

                xAxis: {
                    type: 'category',
                    data: weeks,
                    boundaryGap: true,
                    axisLabel: {
                        rotate: 45,
                        fontSize: 10
                    }
                },

                yAxis: {
                    type: 'value',
                    max: 100
                },

                series: [{
                        name: 'Actual Overall Equipment Effectiveness (% OEE)',
                        type: 'bar',
                        data: oeeData,

                        itemStyle: {
                            color: '#1E2A5A'
                        },

                        // 🔥 BESARIN BAR
                        barWidth: 35,
                        barMaxWidth: 45,
                        barCategoryGap: '10%',

                        // 🔥 SEMUA LABEL MUNCUL
                        label: {
                            show: true,
                            position: 'inside',
                            align: 'center',
                            verticalAlign: 'middle',
                            color: '#FFFFFF',
                            fontWeight: 'bold',
                            fontSize: 9,
                            formatter: function(p) {
                                return p.value != null ?
                                    p.value.toFixed(2) + '%' :
                                    '';
                            }
                        }
                    },
                    {
                        name: 'Target Overall Equipment Effectiveness (% OEE)',
                        type: 'line',
                        data: stdLine,

                        lineStyle: {
                            color: '#8ECAD1',
                            width: 2
                        },

                        symbol: 'circle',
                        symbolSize: 8,
                        smooth: true,

                        // 🔥 SEMUA LABEL LINE MUNCUL
                        label: {
                            show: true,
                            position: 'top',
                            color: '#000',
                            fontSize: 9,
                            formatter: function(p) {
                                return p.value != null ?
                                    p.value.toFixed(2) + '%' :
                                    '';
                            }
                        }
                    }
                ]

            });
            // 🔥 RESIZE STABIL
            window.addEventListener('resize', function() {
                if (window.oeeChartEchart) {
                    window.oeeChartEchart.resize();
                }
            });


            // 🔥 destroy kalau sudah ada
            if (window.achivChartEchart) {
                window.achivChartEchart.dispose();
            }

            const elVol = document.getElementById('chartVolume');

            if (!elVol) {
                console.error('chartVolume tidak ada');
            } else {

                const chartVol = echarts.init(elVol);
                window.achivChartEchart = chartVol;

                chartVol.setOption({

                    tooltip: {
                        trigger: 'axis'
                    },

                    legend: {
                        top: 0,
                        left: 0
                    },

                    // 🔥 FIX GRID (jangan 0, biar label aman)
                    grid: {
                        left: 0,
                        right: 0,
                        top: 40,
                        bottom: 40,
                        containLabel: true
                    },

                    xAxis: {
                        type: 'category',
                        data: weeks2,
                        axisLabel: {
                            rotate: 45,
                            fontSize: 10
                        }
                    },

                    yAxis: {
                        type: 'value',
                        max: 100
                    },

                    series: [{
                        name: 'Actual Volume (%)',
                        type: 'bar',
                        data: achivData,

                        itemStyle: {
                            color: '#1E2A5A'
                        },

                        // 🔥 BESARIN BAR
                        barWidth: 35,
                        barMaxWidth: 45,
                        barCategoryGap: '10%',

                        // 🔥 SEMUA LABEL MUNCUL
                        label: {
                            show: true,
                            position: 'inside',
                            align: 'center',
                            verticalAlign: 'middle',
                            color: '#FFFFFF',
                            fontWeight: 'bold',
                            fontSize: 9,
                            formatter: function(p) {
                                return p.value != null ?
                                    p.value.toFixed(2) :
                                    '';
                            }
                        }
                    }]

                });

                // 🔥 resize aman
                window.addEventListener('resize', function() {
                    if (window.achivChartEchart) {
                        window.achivChartEchart.resize();
                    }
                });
            }

        });
    </script>

    <script id="fixdrp">
        $(document).ready(function() {



            // toggle dropdown
            $('#filterLine').on('click', function() {
                $('#dropdownLine').toggle();
            });

            // klik luar → close
            $(document).on('click', function(e) {
                if (!$(e.target).closest('#filterLine, #dropdownLine').length) {
                    $('#dropdownLine').hide();
                }
            });

            // pilih checkbox
            $(document).on('change', '#dropdownLine input[type="checkbox"]', function() {

                const val = $(this).val();

                console.log("CHECK:", val); // debug

                if (this.checked) {
                    if (!selectedLines.includes(val)) {
                        selectedLines.push(val);
                    }
                } else {
                    selectedLines = selectedLines.filter(x => x !== val);
                }

                console.log("SELECTED:", selectedLines); // debug

                updateText();
            });
            // update text
            function updateText() {

                const checkAll = $('#checkAllLine').prop('checked');

                // 🔥 PRIORITAS ALL LINE
                if (checkAll) {
                    $('#filterLine').text('All Line');
                    return;
                }

                $('#filterLine').text(
                    selectedLines.length ?
                    selectedLines.length + " Line" :
                    "-- Line --"
                );
            }

            $('#filterDateRange').daterangepicker({
                locale: {
                    format: 'YYYY-MM-DD',
                    separator: ' - '
                },
                startDate: moment().subtract(6, 'days'),
                endDate: moment()
            });

        });
    </script>

    <script>
        document.addEventListener('input', function(e) {

            if (e.target.id === 'searchLine') {

                const keyword = e.target.value.toLowerCase();

                document.querySelectorAll('#listLine .line-item').forEach(item => {

                    const text = item.innerText.toLowerCase();

                    item.style.display = text.includes(keyword) ? 'block' : 'none';

                });
            }

        });
    </script>

    <script id="fixfetchgrid">
        document.getElementById('fetchGrid').addEventListener('click', function() {

            const mode = typeof indexload !== 'undefined' ? indexload : 1;

            const factory = document.getElementById('filterFactory').value;

            const val = document.getElementById('filterDateRange').value;

            let dstart = '';
            let dend = '';

            if (val && val.includes(' - ')) {
                const range = val.split(' - ');
                dstart = range[0];
                dend = range[1];
            }

            const allLineChecked = document.getElementById('checkAllLine').checked;

            let dline = '';

            if (allLineChecked) {
                // 🔥 ambil semua value line
                dline = [...document.querySelectorAll('.line-checkbox')]
                    .map(el => el.value)
                    .join(',');
            } else {
                dline = (typeof selectedLines !== 'undefined' && selectedLines.length) ?
                    selectedLines.join(',') :
                    '';
            }

            const dshift = document.getElementById('filterShift').value;

            const params = new URLSearchParams({
                mode: mode,
                factory: factory,
                start: dstart,
                end: dend,
                line: dline,
                shift: dshift
            });

            showLoading();

            const url = "{{ route('grid.data') }}";

            // ✅ FIX DI SINI
            fetch(`${url}?${params.toString()}`)
                .then(res => {
                    if (!res.ok) throw new Error('Network error');
                    return res.json();
                })
                .then(res => {

                    console.log('GRID:', res);

                    if (res.data) {
                        table.setData(res.data);
                    } else {
                        console.warn('Data kosong');
                    }

                })
                .catch(err => {
                    console.error('ERROR:', err);
                })
                .finally(() => {
                    hideLoading();
                });

        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const sidebar = document.getElementById('sidebar');

            if (!sidebar) return; // 🔥 safety

            // auto collapse saat load
            sidebar.classList.add('collapsed');

            // 🔥 mouse masuk → expand
            sidebar.addEventListener('mouseenter', () => {
                sidebar.classList.remove('collapsed');
            });

            // 🔥 mouse keluar → collapse
            sidebar.addEventListener('mouseleave', () => {
                sidebar.classList.add('collapsed');
            });

        });
    </script>

    <script>
        document.addEventListener("change", function(e) {

            // 🔥 KLIK ALL LINE
            if (e.target.id === "checkAllLine") {


                const btn = document.getElementById('filterLine');
                const items = document.querySelectorAll('.line-checkbox');

                // centang semua
                items.forEach(item => item.checked = e.target.checked);

                // 🔥 PAKSA SET TEXT (INI YANG SELAMA INI GAGAL)
                if (btn) {
                    btn.innerHTML = e.target.checked ? 'All Line' : '-- Line --';
                }

                console.log('🔥 CLICK ALL:', e.target.checked);
                return;
            }

        });
    </script>

@endsection
