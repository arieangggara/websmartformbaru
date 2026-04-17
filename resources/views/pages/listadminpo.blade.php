@extends('layouts.adminpo')

@section('main')
    <style>
        /* ================= TITLE ================= */
        .page-title {
            font-weight: 600;
            font-size: 22px;
            margin-bottom: 5px;
            color: #1e2a5a;
        }

        .breadcrumb {
            font-size: 13px;
            color: #98a2b3;
            margin-bottom: 20px;
        }

        /* ================= CARD ================= */
        .content-wrapper {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        /* ================= FORM ================= */
        .filter-box {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .filter-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .filter-group label {
            min-width: 80px;
            text-align: right;
            font-size: 13px;
            font-weight: 600;
            /* 🔥 ini yang bikin bold */
        }

        .filter-group span {
            width: 6px;
            text-align: center;
        }

        .filter-group input,
        .filter-group select {
            width: 130px;
            height: 32px;
            border-radius: 6px;
            border: 1px solid #ddd;
            padding: 0 8px;
            font-size: 13px;

            font-weight: 600;
            /* 🔥 ini yang bikin bold */
        }

        /* SD lebih dekat */
        .sd label {
            min-width: 15px;
        }

        .sd input {
            width: 120px;
        }

        /* ================= BUTTON ================= */
        .btn-search {
            background: #1E2A5A;
            color: #fff;
        }

        /* ================= TABLE ================= */
        /* ================= TABULATOR CLEAN METRONIC ================= */

        /* container utama */
        .tabulator {
            border: none !important;
            font-size: 13px;
            background: transparent !important;
        }

        /* HEADER */
        .tabulator .tabulator-header {
            background: #F9FAFB !important;
            border-bottom: 1px solid #E4E6EF !important;
        }

        /* HEADER COLUMN */
        .tabulator .tabulator-header .tabulator-col {
            background: transparent !important;
            border-right: 1px solid #F1F1F2;
        }

        /* HEADER TEXT */
        .tabulator .tabulator-col-title {
            font-weight: 600;
            color: #3F4254;
        }

        /* 🔥 CENTER HEADER (FIX FINAL) */
        .tabulator .tabulator-header .tabulator-col-content {
            display: flex;
            align-items: center;
            justify-content: center !important;
        }

        /* BODY HOLDER */
        .tabulator .tabulator-tableHolder {
            background: #ffffff !important;
        }

        /* ROW */
        .tabulator-row {
            background: #ffffff !important;
            border-bottom: 1px solid #F1F1F2;
        }

        /* ZEBRA */
        .tabulator-row:nth-child(even) {
            background: #FCFCFC !important;
        }

        /* HOVER */
        .tabulator-row:hover {
            background: #F1F5FF !important;
        }

        /* SELECTED */
        .tabulator-row.tabulator-selected {
            background: #E1E9FF !important;
        }

        /* CELL */
        .tabulator-cell {
            padding: 10px 8px;
            border-right: 1px solid #F1F1F2;
        }

        /* LAST COLUMN NO BORDER */
        .tabulator-cell:last-child {
            border-right: none;
        }

        /* REMOVE BUG VISUAL */
        .tabulator .tabulator-tableHolder::before,
        .tabulator .tabulator-tableHolder::after {
            display: none !important;
        }

        /* PAGINATION */
        .tabulator-footer {
            background: #ffffff !important;
            border-top: 1px solid #E4E6EF;
        }

        /* SCROLLBAR HALUS */
        .tabulator-tableHolder::-webkit-scrollbar {
            height: 6px;
        }

        .tabulator-tableHolder::-webkit-scrollbar-thumb {
            background: #d6d6e0;
            border-radius: 10px;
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
    </style>

    <div id="loadingOverlay">
        <div class="spinner"></div>
    </div>

    <div class="page-title">List Administrasi PO</div>
    <div class="breadcrumb">Produksi / Administrasi PO / Administrasi PO</div>

    <div class="content-wrapper">

        <div class="filter-box">

            <div class="filter-row">
                <div class="filter-group">
                    <label>Periode</label>
                    <span>:</span>
                    <input type="date" id="filterStart">
                </div>

                <div class="filter-group sd">
                    <label>SD</label>
                    <span>:</span>
                    <input type="date" id="filterEnd">
                </div>
            </div>

            <div class="filter-group">
                <label>Plant</label>
                <span>:</span>
                <select class="form-select w-150px" id="filterFactory" id="filterFactory">
                    <option value="">-- Pilih Factory --</option>

                    @foreach ($werks as $w)
                        <option value="{{ $w->WERKS }}">
                            {{ $w->WERKS }} - {{ $w->WERKS_TXT }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="filter-group">
                <label>Tipe Data</label>
                <span>:</span>
                <select id="filterdata">
                    <option>All</option>
                </select>
            </div>

            <div class="filter-group">
                <label>No PO</label>
                <span>:</span>
                <input type="text" id="filterPO">
            </div>

        </div>

        <div class="d-flex gap-2 mt-3 mb-3">
            <button class="btn btn-search btn-sm" onclick="applyFilter()">🔍</button>
            <button class="btn btn-secondary btn-sm" onclick="resetFilter()">Reset</button>

            <div class="ms-auto">

                <img src="{{ asset('assets/media/logos/excel.png') }}" style="height:20px;">
            </div>
        </div>

        <!-- TABULATOR -->
        <div id="tablelistpo"></div>
    </div>


    <link href="https://unpkg.com/tabulator-tables@5.5.0/dist/css/tabulator.min.css" rel="stylesheet">
    <script src="https://unpkg.com/tabulator-tables@5.5.0/dist/js/tabulator.min.js"></script>

    <script>
        var tabledata = @json($dbpo); // 🔥 dari controller

        var table = new Tabulator("#tablelistpo", {
            layout: "fitColumns",
            data: tabledata,
            pagination: "local", // 🔥 aktifkan paging
            paginationSize: 50, // 🔥 50 row per halaman


            columns: [{
                    title: "PO Date",
                    field: "GSTRP",
                    headerHozAlign: "center",
                    width: 100,
                },
                {
                    title: "Prod Order",
                    field: "AUFNR",
                    width: 110 // 🔥 fix lebar 150px
                        ,
                    headerHozAlign: "center"
                },
                {
                    title: "Matnum",
                    field: "PLNBEZ",
                    formatter: function(cell) {
                        let value = cell.getValue();
                        return value ? value.replace(/^0+/, '') : value;
                    },
                    headerHozAlign: "center",
                    width: 100,
                },
                {
                    title: "Deskripsi",
                    field: "MAKTX",
                    width: 150,
                    headerHozAlign: "center"
                },
                {
                    title: "BN",
                    field: "CHARG",
                    headerHozAlign: "center",
                    width: 100,
                },
                {
                    title: "UoM",
                    field: "GMEIN",
                    headerHozAlign: "center"
                },
                {
                    title: "Target Qty",
                    field: "GAMNG",
                    hozAlign: "right",
                    headerHozAlign: "center",
                    width: 100,
                },

                {
                    title: "Deliv Qty",
                    field: "qtydeliv",
                    hozAlign: "right",
                    headerHozAlign: "center",
                    width: 100,
                },

                {
                    title: "Yield",
                    field: "yield",
                    hozAlign: "right",
                    headerHozAlign: "center"
                },

                {
                    title: "Detail",
                    formatter: function() {
                        return "✏️";
                    },
                    hozAlign: "center",
                    headerHozAlign: "center",
                    width: 80,

                    cellClick: function(e, cell) {

                        let data = cell.getRow().getData();

                        // 🔥 ambil parameter (contoh pakai AUFNR)
                        let aufnr = data.AUFNR;

                        // 🔥 redirect ke halaman
                        let baseUrl = "{{ route('dashboardadminpo') }}";

                        window.location.href = `${baseUrl}?aufnr=${aufnr}`;
                    }
                }
            ],
        });
    </script>


    <script>
        const baseUrl = "{{ route('applyFilter') }}";

        function applyFilter() {

            let start = document.getElementById("filterStart").value;
            let end = document.getElementById("filterEnd").value;
            let plant = document.getElementById("filterFactory").value;
            let po = document.getElementById("filterPO").value;

            let params = new URLSearchParams({
                start,
                end,
                plant,
                po
            });

            showLoading();

            fetch(`${baseUrl}?${params.toString()}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.json())
                .then(res => {
                    table.setData(res);
                })
                .catch(err => {
                    console.error(err);
                })
                .finally(() => { // ✅ FIX DISINI
                    hideLoading();
                });
        }
    </script>
    <script>
        function resetFilter() {
            document.getElementById("filterStart").value = "";
            document.getElementById("filterEnd").value = "";
            document.getElementById("filterFactory").value = "";
            document.getElementById("filterPO").value = "";

            table.clearFilter();
        }
    </script>

    <script>
        function showLoading() {
            document.getElementById('loadingOverlay').style.display = 'flex';
        }

        function hideLoading() {
            document.getElementById('loadingOverlay').style.display = 'none';
        }
    </script>

    <script>
        window.onload = function() {

            resetFilter(); // 🔥 kosongkan semua input


        };
    </script>
@endsection
