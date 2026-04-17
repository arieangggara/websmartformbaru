@php
    $user = session('user');
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>SMARTFORM</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" />

    <style>
        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
            background: #F1F2F7;
        }

        .app-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background: #1E2A5A;
            z-index: 1000;
        }

        .app-wrapper {
            display: flex;
            margin-top: 60px;
            min-height: calc(100vh - 60px);
        }

        /* 🔥 SIDEBAR DIHILANGKAN TOTAL */


        /* MAIN */
        .app-main {
            flex: 1;
            margin: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        /* CONTENT */
        .app-content {
            padding-left: 0px !important;
            width: 100%;
            /* 🔥 geser dikit aja */
        }

        /* MENU */
        .menu-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #F5F8FA;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 20px;
            cursor: pointer;
        }

        .menu-icon i {
            font-size: 20px;
            color: #A1A5B7;
        }

        /* USER */
        .user-avatar {
            width: 38px;
            height: 38px;
            background: #E4E6EF;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            cursor: pointer;
        }

        /* DROPDOWN */
        .user-dropdown {
            position: absolute;
            top: 60px;
            right: 20px;
            /* 🔥 ini kunci */
            min-width: 200px;
            z-index: 999;
        }

        /* 🔥 TRIGGER DIMATIKAN */
        #sidebarTrigger {
            display: none !important;
        }

        .container,
        .container-fluid {
            padding-left: 0 !important;
        }

        .row {
            margin-left: 0 !important;
        }

        .app-content {
            padding-left: 0 !important;
        }

        .user-dropdown {
            position: absolute;
            top: 60px;
            /* sesuaikan dengan header */
            right: 20px;
            min-width: 200px;
            z-index: 999;
        }

        .dropdown-item {
            padding: 8px 16px;
            font-size: 14px;
        }

        .dropdown-item:hover {
            background-color: #f5f5f5;
        }

        /* MATIKAN SIDEBAR METRONIC */
        .app-sidebar {
            display: none !important;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #e5e7eb;
            border-top: 4px solid #3E97FF;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>



<body>

    <div id="menuLoading"
        style="
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%;
    height:100%;
    background:rgba(255,255,255,0.6);
    z-index:9999;
    align-items:center;
    justify-content:center;
">
        <div class="spinner"></div>
    </div>

    <div class="app-root">

        <!-- HEADER -->
        <div class="app-header d-flex align-items-center">
            <div class="w-100 d-flex justify-content-between align-items-center px-5">

                <div class="d-flex align-items-center gap-2">
                    <img src="{{ asset('assets/media/logos/kobe-boga-utama-logo1.png') }}"
                        style="width:38px;height:38px;border-radius:50%;background:white;padding:3px;">
                    <div class="d-flex flex-column lh-1">
                        <span class="text-white fw-bold fs-4">SMARTFORM Enterprise</span>
                        <span class="text-white-50 fs-7">Platform Digital Manufacture</span>
                    </div>
                </div>

                <div class="position-relative d-flex align-items-center gap-3 text-white">
                    <div class="text-end">
                        <div class="fw-semibold">{{ $user['nama'] ?? 'Guest' }}</div>
                        <div style="font-size:12px; opacity:0.8;">
                            {{ explode('[', $user['struktur'] ?? '-')[0] }}
                        </div>
                    </div>

                    <div onclick="toggleUserMenu(event)" class="user-avatar">
                        {{ strtoupper(substr($user['nama'] ?? 'U', 0, 1)) }}
                    </div>

                    <div id="userDropdown" class="user-dropdown d-none shadow rounded bg-white">

                        <!-- MENU -->
                        <div class="py-1">
                            <form action="{{ route('logout') }}" method="GET">
                                <button type="submit"
                                    class="dropdown-item text-danger d-flex align-items-center gap-2">
                                    <i class="ki-outline ki-exit-right fs-5"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <!-- 🔥 TRIGGER (DIMATIKAN) -->
        <div id="sidebarTrigger"></div>

        <!-- WRAPPER -->
        <div class="app-wrapper">

            <!-- SIDEBAR (TETAP ADA TAPI TIDAK MUNCUL) -->
            <div class="app-sidebar">
                <div class="menu-icon"><i class="ki-outline ki-element-11"></i></div>
                <div class="menu-icon"><i class="ki-outline ki-abstract-26"></i></div>
                <div class="menu-icon"><i class="ki-outline ki-profile-user"></i></div>
                <div class="menu-icon"><i class="ki-outline ki-chart-line"></i></div>
                <div class="menu-icon"><i class="ki-outline ki-shield-tick"></i></div>
                <div class="menu-icon"><i class="ki-outline ki-plus"></i></div>
            </div>

            <!-- MAIN -->
            <div class="app-main">
                <div class="app-content">
                    @yield('content')
                </div>
            </div>

        </div>

    </div>

    <!-- JS -->
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>

    <script>
        function toggleUserMenu(e) {
            e.stopPropagation(); // 🔥 biar gak langsung ketutup

            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('d-none');
        }

        // 🔥 klik di luar → tutup dropdown
        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('userDropdown');
            const avatar = document.querySelector('.user-avatar');

            if (!dropdown.contains(e.target) && !avatar.contains(e.target)) {
                dropdown.classList.add('d-none');
            }
        });
    </script>

    <script>
        document.querySelectorAll('.menu-click').forEach(el => {
            el.addEventListener('click', function() {

                let href = this.getAttribute('href');

                if (href && href !== '#' && !href.startsWith('javascript')) {
                    document.getElementById('menuLoading').style.display = 'flex';
                }
            });
        });
    </script>

    <script>
        window.addEventListener('pageshow', function() {
            document.getElementById('menuLoading').style.display = 'none';
        });
    </script>

    <script>
        window.onload = function() {
            document.getElementById('menuLoading').style.display = 'none';
        };
    </script>



</body>

</html>
