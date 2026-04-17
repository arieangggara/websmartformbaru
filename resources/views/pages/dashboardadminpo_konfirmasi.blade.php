<style>
    /* CARD */
    .card-box {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        margin-top: 15px;
    }

    /* HEADER */
    .section-title {
        font-weight: 700;
        color: #3F4254;
        margin-bottom: 10px;
    }

    /* TABLE */
    .table-custom {
        width: 100%;
        font-size: 13px;
    }

    .table-custom th {
        color: #7E8299;
        font-weight: 600;
        border-bottom: 1px solid #eee;
        padding: 8px;
    }

    .table-custom td {
        padding: 8px;
        border-bottom: 1px solid #f1f1f1;
    }

    /* BUTTON */
    .btn-primary {
        background: #3B82F6;
        border: none;
    }

    .btn-modern {
        background: linear-gradient(135deg, #3B82F6, #2563EB);
        border: none;
        border-radius: 10px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 600;
        box-shadow: 0 3px 8px rgba(37, 99, 235, 0.25);
        transition: all 0.25s ease;
    }

    /* hover */
    .btn-modern:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(37, 99, 235, 0.35);
    }

    /* klik */
    .btn-modern:active {
        transform: scale(0.96);
    }

    .btn-modern {
        color: #fff !important;
    }
</style>

<!-- 🔥 WRAPPER WAJIB -->
<div style="width:100%;">

    <!-- 🔥 ADDITIONAL INFO -->
    <div class="card-box">

        <div class="section-title">ADDITIONAL INFO KONFIRMASI PO</div>

        <div class="d-flex gap-4">

            <div id="valmpp">
                STANDAR REKOMENDASI MPP : <b id="val-mpp"></b>
            </div>

            <div id="valftime">
                MAKSIMAL UPLOAD TIME : <b id="val-ftime"></b>
            </div>

        </div>

    </div>

    <!-- 🔥 DATA KONFIRMASI -->
    <div class="card-box">

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="section-title">DATA KONFIRMASI PO</div>

            <div class="d-flex gap-2">
                <input type="text" id='search-table-konfirmasi' placeholder="Search"
                    class="form-control form-control-sm">
                <button class="btn btn-primary btn-sm btn-tambah" style="color :#fff;" onclick="comingSoon()">
                    Tambah
                </button>
            </div>
        </div>

        <div style="overflow-x:auto;">
            </table>
            <div id="table-konfirmasi"></div>
        </div>

    </div>

    <!-- 🔥 LOG HISTORY -->
    <div class="card-box">

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="section-title">LOG HISTORY KONFIRMASI PO</div>

            <div class="d-flex gap-2">
                <input type="text" placeholder="Search" class="form-control form-control-sm">
                <button class="btn btn-primary btn-sm" style="color:#fff !important;">Download</button>
            </div>
        </div>

        <div style="overflow-x:auto;">
            <div style="overflow-x:auto;">
                </table>
                <div id="table-konfirmasi-log"></div>
            </div>
        </div>

    </div>

</div>

<script>
    function comingSoon() {
        Swal.fire({
            icon: 'info',
            title: 'Feature belum tersedia',
            text: 'Fitur Tambah masih dalam pengembangan',
            confirmButtonColor: '#1E2A5A'
        });
    }
</script>
