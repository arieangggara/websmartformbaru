@extends('layouts.adminpo')

@section('main')
    <style>
        /* ================= HEADER TAB ================= */
        .top-tabs-wrapper {
            background: #E2E2FF;
            padding: 10px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 10px;
            margin-left: -15px;

        }

        /* MENU */
        .top-tabs a {
            font-size: 13px;
            font-weight: 600;
            color: #3F4254;
            text-decoration: none;
            cursor: pointer;
        }

        /* ACTIVE */
        .top-tabs a.active {
            background: #D6D3F5;
            padding: 6px 12px;
            border-radius: 6px;
        }

        /* SEARCH */
        .search-box {
            margin-left: auto;
            display: flex;
            gap: 5px;
        }

        .search-box input {
            background: #EDEDED;
            border: none;
            height: 32px;
            padding: 0 10px;
            border-radius: 6px;
        }

        .search-btn {
            width: 32px;
            height: 32px;
            background: #1E2A5A;
            border: none;
            border-radius: 6px;
            color: #fff;
        }

        /* ================= DASHBOARD ================= */
        .dashboard-wrapper {
            background: #ffffff;
            padding: 18px;
            border-radius: 12px;
            margin-top: -20px
        }

        /* INFO */
        .info-list {
            font-size: 13px;
            line-height: 1.3;
        }

        .info-list div {
            display: flex;
            margin-bottom: 2px;
        }

        .info-list label {
            width: 130px;
            color: #7E8299;
        }

        /* SHIFT */
        .shift-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 10px;
            justify-content: flex-end;
        }

        .shift-btn {
            padding: 5px 12px;
            border-radius: 6px;
            background: #E4E6EF;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .shift-btn.active {
            background: #6C5DD3;
            color: #fff;
        }

        /* CARD */
        .stat-container {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .stat-box {
            background: #E9E8F8;
            border-radius: 10px;
            padding: 12px 8px;
            width: 130px;
            text-align: center;
        }

        .stat-title {
            font-size: 12px;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .stat-value {
            font-size: 15px;
            font-weight: 700;
        }

        /* AJAX */
        #tab-content-area {
            margin-top: 15px;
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
            max-width: 1180px !important;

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
    </style>

    <input type="hidden" id="filterShift" name="shift" value="Shift 1">

    <!-- 🔥 WRAPPER IKUT LAYOUT -->
    <div class="container-fluid">

        <!-- 🔥 HEADER TAB -->
        <div class="top-tabs-wrapper">

            <div class="top-tabs d-flex gap-4">
                <a class="active" onclick="loadTab('konfirmasi', this)">KONFIRMASI PO</a>
                <a onclick="loadTab('clearance', this)">CLEARANCE</a>
                <a onclick="loadTab('pemakaian', this)">PEMAKAIAN</a>
                <a onclick="loadTab('downtime', this)">DOWNTIME</a>
                <a onclick="loadTab('reject', this)">REJECT/WASTE</a>
                <a onclick="loadTab('mpp', this)">MPP</a>
                <a onclick="loadTab('gr', this)">GR PARTIALS</a>
            </div>

            <div class="search-box">
                <input type="text" placeholder="SELECTED ANOTHER PO HERE" id="txtcaripo">
                <button class="search-btn">🔍</button>
            </div>

        </div>

        <!-- 🔥 DASHBOARD -->
        <div class="dashboard-wrapper">

            <div class="row">

                <div class="col-md-6">

                    <div class="info-title">INFORMASI PO</div>
                    <input type="hidden" id="txtaufnr" name="txtaufnr" value="{{ request('aufnr') }}">

                    <div class="info-sub">
                        {{ $info->AUFNR ?? '-' }} | {{ $info->CHARG ?? '-' }}
                    </div>

                    <div class="info-sub">
                        {{ $info->PLNBEZ ?? '-' }} - {{ $info->MAKTX ?? '-' }}
                    </div>

                    <div class="info-list mt-2">
                        <div><label>PLANT</label>: {{ $info->WERKS_NAME ?? '-' }}</div>
                        <div><label>SLOC</label>: {{ $info->LGORT }} - {{ $info->LGORT_NAME }}</div>
                        <div><label>OPERATION</label>: {{ $info->DAUAT }} - {{ $info->DAUAT_NAME }}</div>
                        <div><label>WORK CENTER</label>: {{ $info->ARBPL }} - {{ $info->ARBPL_NAME }}</div>
                        <div><label>TANGGAL PO</label>: {{ $info->GSTRP }}</div>
                        <div><label>WAKTU PO</label>: {{ $info->GSUZS }} SD {{ $info->GLUZS }}</div>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="shift-tabs">
                        <div class="shift-btn active" data-shift="Shift 1">SHIFT 1</div>
                        <div class="shift-btn" data-shift="Shift 2">SHIFT 2</div>
                        <div class="shift-btn" data-shift="Shift 3">SHIFT 3</div>
                    </div>

                    <div class="stat-container">

                        <div class="stat-box">
                            <div class="stat-title">TARGET PO</div>
                            <div class="stat-value" id="stat-target">
                                {{ round($info?->GAMNG ?? 0, 0) }} {{ $info->GMEIN ?? '' }}
                            </div>
                        </div>

                        <div class="stat-box">
                            <div class="stat-title">ACTUAL OUTPUT</div>
                            <div class="stat-value" id="stat-actual">
                                {{ round($info?->targetpo ?? 0, 0) }} {{ $info->GMEIN ?? '' }}
                            </div>
                        </div>

                        <div class="stat-box">
                            <div class="stat-title">ACHIEVEMENT</div>
                            <div class="stat-value" id="stat-achiv">
                                {{ round($info?->achiv ?? 0, 0) }} %
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- 🔥 AJAX -->
        <div id="tab-content-area"></div>

    </div>

    <link href="{{ asset('assets/tabulator/tabulator.min.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/tabulator/tabulator.min.js') }}"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script>
        let tablekonfirmasi = null;
        let tablekonfirmasilog = null;

        document.querySelectorAll('.shift-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {

                const shift = e.currentTarget.dataset.shift;

                // set hidden input
                document.getElementById('filterShift').value = shift;

                // active UI
                document.querySelectorAll('.shift-btn')
                    .forEach(b => b.classList.remove('active'));

                this.classList.add('active');

                // 🔥 AMBIL TAB AKTIF SEKARANG
                const activeTab = document.querySelector(".top-tabs a.active");

                const type = activeTab ?
                    activeTab.getAttribute('onclick')?.match(/'([^']+)'/)?.[1] :
                    'konfirmasi';

                let caufnr = document.getElementById('txtaufnr').value;

                // 🔥 LOAD TAB DENGAN SHIFT
                loadTab(type, activeTab, shift, caufnr);

            });
        });
    </script>

    <script>
        function loadTab(type, el, shift = '', caufnr) {

            fetch(`/dashboardadminpo/${type}?aufnr=${caufnr}&shift=${shift}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => {
                    if (!res.ok) throw new Error('Network error');
                    return res.json();
                })
                .then(res => {

                    // ================= HTML =================
                    const tab = document.getElementById("tab-content-area");
                    if (tab) tab.innerHTML = res.html;

                    // ================= INFO =================
                    document.getElementById("stat-actual").innerText =
                        `${res.info.targetpo} ${res.info.gmein}`;

                    document.getElementById("stat-achiv").innerText =
                        `${res.info.achiv} %`;

                    const elMpp = document.getElementById("val-mpp");
                    const elFtime = document.getElementById("val-ftime");

                    if (elMpp) elMpp.innerText = res.info.mpp ?? 0;
                    if (elFtime) elFtime.innerText = res.info.ftime ?? '-';

                    // ================= TABULATOR =================
                    setTimeout(() => {

                        const tableEl = document.getElementById("table-konfirmasi");

                        if (!tableEl) {
                            console.error("Table tidak ditemukan!");
                            return;
                        }

                        // 🔥 destroy lama
                        if (tablekonfirmasi) {
                            tablekonfirmasi.destroy();
                            tablekonfirmasi = null;
                        }

                        // 🔥 init baru
                        setTimeout(() => {
                            initTableKonfirmasi(res.infogrid);
                        }, 50);

                        // ================= SEARCH =================
                        const searchInput = document.getElementById("search-table-konfirmasi");

                        if (searchInput) {

                            searchInput.oninput = null; // 🔥 reset event

                            searchInput.addEventListener("input", function() {

                                let value = this.value.toLowerCase();

                                if (!value) {
                                    tablekonfirmasi.clearFilter();
                                    return;
                                }

                                tablekonfirmasi.setFilter(data =>
                                    Object.values(data).some(val =>
                                        String(val).toLowerCase().includes(value)
                                    )
                                );


                            });
                        }

                    }, 50); // 🔥 tunggu DOM siap

                })
                .catch(err => {
                    console.error('LOAD TAB ERROR:', err);
                });
        }
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const defaultTab = document.querySelector(".top-tabs a.active");

            const shift = document.getElementById('filterShift')?.value || '';

            // 🔥 ambil type dari onclick
            const type = defaultTab ?
                defaultTab.getAttribute('onclick')?.match(/'([^']+)'/)?.[1] :
                'konfirmasi';

            let caufnr = document.getElementById('txtaufnr')?.value || '';


            loadTab(type, defaultTab, shift, caufnr);

        });
    </script>

    <script>
        document.querySelector('.search-btn').addEventListener('click', function() {

            let caufnr = document.getElementById('txtcaripo')?.value || '';
            if (!caufnr) {
                Swal.fire({
                    icon: 'warning',
                    title: 'PO kosong',
                    text: 'Silakan isi nomor PO terlebih dahulu',
                    confirmButtonColor: '#1E2A5A'
                });
                return; // ⛔ stop proses
            }
            document.getElementById('txtaufnr').value = caufnr;

            const defaultTab = document.querySelector(".top-tabs a.active");
            const shift = document.getElementById('filterShift')?.value || '';

            const type = defaultTab ?
                defaultTab.getAttribute('onclick')?.match(/'([^']+)'/)?.[1] :
                'konfirmasi';

            Promise.all([
                    fetch(`{{ route('dashboardadminpo.changepo') }}?aufnr=${caufnr}`).then(r => r.json()),
                    fetch(`/dashboardadminpo/${type}?aufnr=${caufnr}&shift=${shift}`).then(r => r.json())
                ])
                .then(([resInfo, resTab]) => {

                    let info = resInfo.info;

                    if (!info) {
                        alert('PO tidak ditemukan');
                        return;
                    }

                    // 🔥 UPDATE INFO
                    document.querySelector('.info-sub').innerText =
                        `${info.AUFNR ?? '-'} | ${info.CHARG ?? '-'}`;

                    document.querySelectorAll('.info-sub')[1].innerText =
                        `${info.PLNBEZ ?? '-'} - ${info.MAKTX ?? '-'}`;

                    document.querySelector('.info-list').innerHTML = `
            <div><label>PLANT</label>: ${info.WERKS_NAME ?? '-'}</div>
            <div><label>SLOC</label>: ${info.LGORT ?? '-'} - ${info.LGORT_NAME ?? '-'}</div>
            <div><label>OPERATION</label>: ${info.DAUAT ?? '-'} - ${info.DAUAT_NAME ?? '-'}</div>
            <div><label>WORK CENTER</label>: ${info.ARBPL ?? '-'} - ${info.ARBPL_NAME ?? '-'}</div>
            <div><label>TANGGAL PO</label>: ${info.GSTRP ?? '-'}</div>
            <div><label>WAKTU PO</label>: ${info.GSUZS ?? '-'} SD ${info.GLUZS ?? '-'}</div>
        `;


                    document.getElementById('stat-target').innerText =
                        `${Math.round(resTab.info.GAMNG ?? 0)} ${resTab.info.GMEIN ?? ''}`;

                    document.getElementById('stat-actual').innerText =
                        `${Math.round(resTab.info.targetpo ?? 0)} ${resTab.info.GMEIN ?? ''}`;

                    document.getElementById('stat-achiv').innerText =
                        `${Math.round(resTab.info.achiv ?? 0)} %`;

                    // 🔥 UPDATE TAB
                    document.getElementById("tab-content-area").innerHTML = resTab.html;

                    setTimeout(() => {

                        // destroy lama kalau ada
                        if (tablekonfirmasi) {
                            tablekonfirmasi.destroy();
                            tablekonfirmasi = null;
                        }

                        initTableKonfirmasi(resTab.infogrid);


                    }, 50);

                })
                .catch(err => console.error(err));
        });

        function initTableKonfirmasi(data = []) {

            // 🔥 destroy kalau sudah ada
            if (window.tablekonfirmasi) {
                window.tablekonfirmasi.destroy();
            }

            // 🔥 init baru
            window.tablekonfirmasi = new Tabulator("#table-konfirmasi", {
                layout: "fitDataColumns",
                data: data,
                placeholder: "Tidak ada data",

                columns: [{
                        title: "Source",
                        field: "SOURCE",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Posting By",
                        field: "POSTINGBY",
                        headerHozAlign: "center"
                    },
                    {
                        title: "MPP",
                        field: "conf_mpp",
                        hozAlign: "center",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Work Center",
                        field: "conf_arbpl_name",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Start PO",
                        field: "start_time",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Finish PO",
                        field: "finish_time",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Yield",
                        field: "Yield",
                        hozAlign: "right",
                        headerHozAlign: "center",
                        formatter: function(cell) {
                            let val = cell.getValue();
                            return val ? Math.round(val) : 0;
                        }
                    },
                    {
                        title: "Time (SFORM)",
                        field: "timesform",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Time (SAP)",
                        field: "timepostsap",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Message",
                        field: "message"
                    },
                    {
                        title: "Approval",
                        field: "approval",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Update SAP",
                        field: "updatesap",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Action",
                        hozAlign: "center",
                        formatter: () => `
        <button class="btn btn-sm btn-primary">
            <i class="fa fa-pen"></i>
        </button>
    `,
                        cellClick: function(e, cell) {
                            comingSoon();
                        }
                    }
                ]
            });
        }

        function initTableKonfirmasiLog(data = []) {

            // 🔥 destroy kalau sudah ada
            if (window.tablekonfirmasi) {
                window.tablekonfirmasi.destroy();
            }

            // 🔥 init baru
            window.tablekonfirmasi = new Tabulator("#table-konfirmasi-log", {
                layout: "fitDataColumns",
                data: data,
                placeholder: "Tidak ada data",

                columns: [{
                        title: "Source",
                        field: "SOURCE",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Posting By",
                        field: "POSTINGBY",
                        headerHozAlign: "center"
                    },
                    {
                        title: "MPP",
                        field: "conf_mpp",
                        hozAlign: "center",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Work Center",
                        field: "conf_arbpl_name",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Start PO",
                        field: "start_time",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Finish PO",
                        field: "finish_time",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Yield",
                        field: "Yield",
                        hozAlign: "right",
                        headerHozAlign: "center",
                        formatter: function(cell) {
                            let val = cell.getValue();
                            return val ? Math.round(val) : 0;
                        }
                    },
                    {
                        title: "Time (SFORM)",
                        field: "timesform",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Time (SAP)",
                        field: "timepostsap",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Message",
                        field: "message"
                    },
                    {
                        title: "Approval",
                        field: "approval",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Update SAP",
                        field: "updatesap",
                        headerHozAlign: "center"
                    },
                    {
                        title: "Action",
                        hozAlign: "center",
                        formatter: () => `
        <button class="btn btn-sm btn-primary">
            <i class="fa fa-pen"></i>
        </button>
    `,
                        cellClick: function(e, cell) {
                            comingSoon();
                        }
                    }
                ]
            });
        }
    </script>

    <script>
        window.comingSoon = function() {
            Swal.fire({
                icon: 'info',
                title: 'Feature belum tersedia',
                text: 'Fitur Tambah masih dalam pengembangan',
                confirmButtonColor: '#1E2A5A'
            });
        }
    </script>
@endsection
