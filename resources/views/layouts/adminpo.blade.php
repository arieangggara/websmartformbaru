@php
    $user = session('user');
@endphp

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>ADMIN PO</title>

    ```
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" />
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body,
        html {
            margin: 0;
            background: #E2E2FF !important;
        }

        /* ================= HEADER ================= */
        .app-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background: #1E2A5A;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            color: #fff;
            z-index: 9999;
        }

        /* ================= SIDEBAR ================= */
        .db-sidebar {
            position: fixed;
            top: 75px;
            left: 15px;
            width: 230px;
            bottom: 15px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;

            transition: all 0.3s ease;
        }

        /* 🔥 hidden */
        .db-sidebar.hide {
            transform: translateX(-260px);
        }

        .sidebar-logo {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .sidebar-menu {
            overflow-y: auto;
            padding: 8px;
        }

        .menu-header {
            cursor: pointer;
            padding: 6px 8px;
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
        }

        .menu-header:hover {
            background: #f5f8fa;
        }

        .menu-content {
            display: none;
            margin-left: 22px;
        }

        .menu-section.active .menu-content {
            display: block;
        }

        .menu-link {
            display: flex;
            gap: 6px;
            padding: 4px 6px;
            border-radius: 5px;
            color: #5e6278;
            text-decoration: none;
        }

        .menu-link:hover {
            background: #f1faff;
            color: #3E97FF;
        }

        .menu-icon {
            width: 20px;
            display: flex;
            justify-content: center;
        }

        .menu-icon-sm {
            width: 14px;
        }

        /* ================= MAIN ================= */
        .dashboard-main {
            margin-left: 245px;
            margin-top: 30px;
            padding: 20px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* 🔥 full saat sidebar hide */
        .dashboard-main.full {
            margin-left: 20px !important;
        }
    </style>
    ```


</head>

<body>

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

                <div class="user-avatar cursor-pointer" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    {{ strtoupper(substr($user['nama'] ?? 'U', 0, 1)) }}
                </div>

                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold py-2 fs-6 w-200px"
                    data-kt-menu="true">

                    <div class="menu-item px-3">
                        <form action="{{ route('logout') }}" method="GET">
                            <button type="submit" class="menu-link px-3 text-danger d-flex align-items-center gap-2">
                                <i class="ki-outline ki-exit-right fs-5"></i>
                                Logout
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- SIDEBAR -->

    <div class="db-sidebar collapsed">

        ```
        <div class="sidebar-logo d-flex align-items-center gap-2">

            <i data-lucide="layout-dashboard" class="w-20px h-20px text-primary"></i>
            <a href="{{ route('dashboard') }}" class="fw-bold text-decoration-none text-dark" style="cursor:pointer">
                SMARTFORM Enterprise
            </a>
        </div>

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
        ```

    </div>

    <!-- MAIN -->

    <div class="dashboard-main">
        @yield('main')
    </div>

    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>

    <script>
        lucide.createIcons();

        // menu toggle
        document.querySelectorAll('.menu-header').forEach(header => {
            header.addEventListener('click', function() {
                this.closest('.menu-section').classList.toggle('active');
            });
        });

        // ================= AUTO HIDE =================
        const sidebar = document.querySelector('.db-sidebar');
        const main = document.querySelector('.dashboard-main');

        // default hide
        sidebar.classList.add('hide');
        main.classList.add('full');

        // mouse kiri layar
        document.addEventListener('mousemove', function(e) {
            if (e.clientX < 30) {
                sidebar.classList.remove('hide');
                main.classList.remove('full');
            }
        });

        // keluar sidebar
        sidebar.addEventListener('mouseleave', function() {
            sidebar.classList.add('hide');
            main.classList.add('full');
        });
    </script>

    <script>
        function toggleUserMenu() {
            document.getElementById('userDropdown').classList.toggle('d-none');
        }

        // 🔥 SIDEBAR DIMATIKAN TOTAL
        document.addEventListener("DOMContentLoaded", function() {
            // kosongkan (tidak ada hover sidebar)
        });
    </script>

</body>

</html>
