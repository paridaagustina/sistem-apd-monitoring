
@extends('layouts.app')

@section('title', 'Monitoring Kesehatan - APDMONITOR')
@section('page-heading', 'Monitoring Kesehatan Petugas')

@section('content')

<style>
    .health-page {
        width: 100%;
        color: #334155;
    }

    /* =====================================
       BANNER HEALTH CHECK
    ===================================== */

    .health-banner {
        position: relative;
        width: 100%;
        min-height: 205px;
        padding: 34px 35px;
        margin-bottom: 25px;
        border-radius: 19px;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 25px;
        box-sizing: border-box;
        color: #fff;
        background: linear-gradient(
            115deg,
            #173f78 0%,
            #1763b8 58%,
            #3189e8 100%
        );
        box-shadow: 0 12px 28px rgba(37, 99, 235, .15);
    }

    .health-banner::before {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        border: 35px solid rgba(255,255,255,.07);
        border-radius: 50%;
        top: -145px;
        right: 100px;
    }

    .health-banner::after {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: rgba(255,255,255,.06);
        bottom: -105px;
        right: 220px;
    }

    .health-banner-content {
        position: relative;
        z-index: 2;
        max-width: 750px;
    }

    .health-banner-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        margin-bottom: 16px;
        border: 1px solid rgba(255,255,255,.3);
        background: rgba(255,255,255,.14);
        border-radius: 30px;
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .7px;
    }

    .health-banner h2 {
        color: #fff;
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 10px;
        line-height: 1.3;
    }

    .health-banner p {
        color: rgba(255,255,255,.9);
        font-size: 12px;
        line-height: 1.8;
        margin: 0;
        max-width: 700px;
    }

    .health-banner-stat {
        position: relative;
        z-index: 2;
        flex-shrink: 0;
        width: 125px;
        min-height: 95px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 14px;
        backdrop-filter: blur(8px);
    }

    .health-banner-stat span {
        font-size: 10px;
        color: rgba(255,255,255,.85);
        margin-bottom: 9px;
    }

    .health-banner-stat strong {
        color: #fff;
        font-size: 29px;
        font-weight: 800;
    }

    /* =====================================
       STATISTIK UTAMA
    ===================================== */

    .health-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .health-stat {
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(30,64,110,.035);
        min-width: 0;
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
    }

    .stat-top small {
        color: #8492a6;
        font-size: 11px;
        font-weight: 700;
    }

    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: grid;
        place-items: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .health-stat h3 {
        margin: 0;
        color: #17345c;
        font-size: 27px;
        font-weight: 800;
    }

    .blue-bg { background: #eaf1ff; color: #2563eb; }
    .green-bg { background: #e7f9ef; color: #059669; }
    .orange-bg { background: #fff4e5; color: #d97706; }
    .purple-bg { background: #f2eaff; color: #7c3aed; }

    /* =====================================
       PANEL
    ===================================== */

    .health-panel {
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 15px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(30,64,110,.035);
        min-width: 0;
    }

    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 19px;
    }

    .panel-heading h3 {
        color: #17345c;
        font-size: 15px;
        font-weight: 800;
        margin: 0;
    }

    .panel-heading span {
        color: #94a3b8;
        font-size: 11px;
    }

    .two-column {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        align-items: stretch;
    }

    /* =====================================
       DIAGRAM DONAT
    ===================================== */

    .health-chart-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .health-chart-card {
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 15px;
        padding: 22px;
        min-width: 0;
        box-shadow: 0 4px 15px rgba(30,64,110,.035);
    }

    .health-chart-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 22px;
    }

    .health-chart-heading h3 {
        margin: 0 0 5px;
        color: #17345c;
        font-size: 14px;
        font-weight: 800;
    }

    .health-chart-heading p {
        margin: 0;
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.5;
    }

    .health-chart-heading .chart-date {
        color: #94a3b8;
        font-size: 10px;
        white-space: nowrap;
    }

    .health-chart-content {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 25px;
        min-height: 195px;
    }

    .health-donut {
        --percentage: 0%;
        --main-color: #10b981;
        --other-color: #f59e0b;

        position: relative;
        display: grid;
        place-items: center;
        width: 165px;
        height: 165px;
        min-width: 165px;
        border-radius: 50%;
        background: conic-gradient(
            var(--main-color) 0% var(--percentage),
            var(--other-color) var(--percentage) 100%
        );
        flex-shrink: 0;
    }

    .health-donut::before {
        content: "";
        position: absolute;
        width: 118px;
        height: 118px;
        background: #fff;
        border-radius: 50%;
    }

    .health-donut-center {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .health-donut-center strong {
        display: block;
        color: #17345c;
        font-size: 27px;
        font-weight: 800;
        line-height: 1.2;
    }

    .health-donut-center small {
        display: block;
        color: #94a3b8;
        font-size: 10px;
        margin-top: 5px;
    }

    .health-chart-legend {
        display: grid;
        gap: 18px;
        min-width: 0;
    }

    .health-legend-item {
        display: flex;
        align-items: flex-start;
        gap: 9px;
    }

    .health-legend-dot {
        width: 11px;
        height: 11px;
        min-width: 11px;
        border-radius: 50%;
        margin-top: 3px;
    }

    .health-legend-item small {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-bottom: 4px;
        line-height: 1.4;
    }

    .health-legend-item strong {
        display: block;
        color: #17345c;
        font-size: 14px;
        font-weight: 800;
    }

    .health-legend-item .legend-percent {
        color: #94a3b8;
        font-size: 10px;
        font-weight: 600;
        margin-top: 3px;
    }

    .health-chart-footer {
        margin-top: 18px;
        padding-top: 13px;
        border-top: 1px solid #edf1f7;
        display: flex;
        justify-content: space-between;
        gap: 10px;
        color: #94a3b8;
        font-size: 10px;
    }

    .health-chart-footer strong {
        color: #17345c;
        font-weight: 800;
    }

    /* =====================================
       TOP 5 PETUGAS
    ===================================== */

    .person-list {
        display: grid;
        gap: 10px;
    }

    .person-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px;
        border: 1px solid #edf1f7;
        border-radius: 11px;
        text-decoration: none;
        transition: .2s;
        min-width: 0;
    }

    .person-item:hover {
        border-color: #bfdbfe;
        background: #f8fbff;
    }

    .person-photo,
    .person-avatar {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 50%;
    }

    .person-photo {
        object-fit: cover;
    }

    .person-avatar {
        background: #eaf1ff;
        color: #2563eb;
        display: grid;
        place-items: center;
        font-size: 16px;
        font-weight: 800;
    }

    .person-info {
        flex: 1;
        min-width: 0;
    }

    .person-info strong {
        display: block;
        color: #17345c;
        font-size: 12px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .person-info small {
        color: #94a3b8;
        font-size: 10px;
    }

    .rank-number {
        width: 25px;
        height: 25px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .person-count,
    .unit-count {
        background: #eaf1ff;
        color: #2563eb;
        padding: 6px 9px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* =====================================
       TOP UNIT
    ===================================== */

    .unit-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 12px 2px;
        border-bottom: 1px solid #edf1f7;
    }

    .unit-item:last-child {
        border-bottom: none;
    }

    .unit-name {
        color: #17345c;
        font-size: 12px;
        font-weight: 800;
    }

    /* =====================================
       DAFTAR UNIT
    ===================================== */

    .name-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(135px, 1fr));
        gap: 9px;
    }

    .name-chip {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-width: 0;
        min-height: 38px;
        padding: 9px 10px;
        border-radius: 9px;
        font-size: 10px;
        line-height: 1.4;
        font-weight: 700;
        text-align: center;
        overflow-wrap: anywhere;
    }

    .chip-green {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .chip-orange {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
    }

    /* =====================================
       DIREKTORI PETUGAS
    ===================================== */

    .worker-directory {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .worker-directory-search {
        width: 100%;
        box-sizing: border-box;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        outline: none;
        color: #334155;
        font-size: 12px;
        background: #fff;
    }

    .worker-directory-search:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.08);
    }

    .worker-directory-list {
        display: grid;
        gap: 6px;
    }

    .worker-directory-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        min-width: 0;
        min-height: 35px;
        padding: 8px 10px;
        border: 1px solid #edf1f7;
        border-radius: 8px;
        background: #fff;
    }

    .worker-directory-row:hover {
        background: #f8fbff;
        border-color: #bfdbfe;
    }

    .worker-directory-row[hidden] {
        display: none !important;
    }

    .worker-directory-name {
        min-width: 0;
        color: #17345c;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        overflow-wrap: anywhere;
    }

    .worker-directory-name:hover {
        color: #2563eb;
        text-decoration: underline;
    }

    .worker-directory-status {
        flex-shrink: 0;
        padding: 4px 7px;
        border-radius: 7px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .worker-directory-status.is-checked {
        background: #e7f9ef;
        color: #059669;
    }

    .worker-directory-status.is-pending {
        background: #fff4e5;
        color: #c2410c;
    }

    .worker-directory-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 4px;
    }

    .worker-directory-info {
        color: #94a3b8;
        font-size: 11px;
    }

    .worker-directory-pages {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .worker-directory-pages button {
        min-width: 30px;
        height: 30px;
        padding: 0 8px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #fff;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .worker-directory-pages button.active {
        border-color: #2563eb;
        background: #2563eb;
        color: #fff;
    }

    .worker-directory-pages button:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    .worker-directory-empty,
    .empty-message {
        padding: 18px;
        text-align: center;
        color: #94a3b8;
        background: #f8fafc;
        border-radius: 9px;
        font-size: 12px;
    }

    /* =====================================
       TABEL RIWAYAT
    ===================================== */

    .health-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .health-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 900px;
    }

    .health-table th {
        background: #f7f9fc;
        color: #8492a6;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .4px;
        text-align: left;
        padding: 14px;
        white-space: nowrap;
    }

    .health-table td {
        padding: 14px;
        border-bottom: 1px solid #edf1f7;
        color: #475569;
        font-size: 12px;
    }

    .health-table tr:last-child td {
        border-bottom: none;
    }

    .worker-link {
        color: #17345c;
        font-weight: 800;
        text-decoration: none;
    }

    .worker-link:hover {
        color: #2563eb;
        text-decoration: underline;
    }

    .health-badge {
        display: inline-block;
        border-radius: 7px;
        padding: 6px 9px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .badge-ready {
        background: #e7f9ef;
        color: #059669;
    }

    .badge-warning {
        background: #fff1f2;
        color: #dc2626;
    }

    .detail-btn {
        display: inline-block;
        background: #2563eb;
        color: white;
        padding: 8px 11px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .detail-btn:hover {
        background: #1d4ed8;
        color: white;
    }

    .empty-data {
        text-align: center;
        padding: 30px !important;
        color: #94a3b8 !important;
    }

    .pagination {
        margin-top: 18px;
    }

    /* =====================================
       PENCARIAN RIWAYAT
    ===================================== */

    .health-search {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .health-search input {
        flex: 1;
        min-width: 220px;
        padding: 11px 13px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        outline: none;
        color: #334155;
        font-size: 12px;
        background: #fff;
    }

    .health-search input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.08);
    }

    .health-search button {
        border: none;
        background: #2563eb;
        color: white;
        padding: 11px 16px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .health-search .reset-search {
        display: inline-block;
        padding: 11px 14px;
        border-radius: 9px;
        background: #f1f5f9;
        color: #64748b;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    /* =====================================
       RESPONSIVE
    ===================================== */

    @media(max-width:1100px) {
        .health-chart-grid {
            grid-template-columns: 1fr;
        }

        .health-chart-content {
            justify-content: flex-start;
            padding-left: 8%;
        }
    }

    @media(max-width:1000px) {
        .health-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width:750px) {
        .two-column {
            grid-template-columns: 1fr;
        }

        .name-list {
            grid-template-columns: repeat(auto-fit, minmax(125px, 1fr));
        }
    }

    @media(max-width:600px) {
        .health-banner {
            padding: 24px 20px;
            align-items: flex-start;
            flex-direction: column;
            gap: 20px;
        }

        .health-banner h2 {
            font-size: 21px;
        }

        .health-banner-stat {
            width: 100%;
            min-height: 75px;
        }

        .health-stats {
            gap: 10px;
        }

        .health-stat {
            padding: 14px;
        }

        .health-stat h3 {
            font-size: 22px;
        }

        .health-panel {
            padding: 15px;
        }

        .health-chart-card {
            padding: 16px;
        }

        .health-chart-content {
            flex-direction: column;
            padding: 10px 0;
            gap: 22px;
        }

        .health-donut {
            width: 150px;
            height: 150px;
            min-width: 150px;
        }

        .health-donut::before {
            width: 108px;
            height: 108px;
        }

        .health-chart-legend {
            width: 100%;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .health-legend-item strong {
            font-size: 12px;
        }

        .health-search input {
            min-width: 100%;
        }

        .health-search button,
        .health-search .reset-search {
            flex: 1;
            text-align: center;
        }

        .name-list {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .name-chip {
            font-size: 9px;
            padding: 8px 6px;
            min-height: 36px;
        }

        .worker-directory-row {
            align-items: center;
        }

        .worker-directory-status {
            font-size: 9px;
        }
    }

    @media(max-width:380px) {
        .health-chart-legend {
            grid-template-columns: 1fr;
        }

        .health-chart-heading {
            flex-direction: column;
        }

        .person-count,
        .unit-count {
            font-size: 9px;
            padding: 5px 6px;
        }
    }
</style>


<div class="health-page">

    {{-- =====================================
         BANNER UTAMA
    ====================================== --}}

    <div class="health-banner">

        <div class="health-banner-content">

            <div class="health-banner-badge">
                <span>●</span>
                ADMINISTRATOR
            </div>

            <h2>Monitoring Kesehatan Petugas</h2>

            <p>
                Pantau dan kelola pemeriksaan kesehatan seluruh petugas.
                Monitor status pemeriksaan, kesiapan bekerja, serta riwayat
                kesehatan secara terpusat melalui APDMONITOR.
            </p>

        </div>

        <div class="health-banner-stat">
            <span>Total Petugas Aktif</span>
            <strong>{{ $totalPetugas }}</strong>
        </div>

    </div>


    {{-- =====================================
         STATISTIK UTAMA
    ====================================== --}}

    <div class="health-stats">

        <div class="health-stat">
            <div class="stat-top">
                <small>Total Petugas Aktif</small>
                <div class="stat-icon blue-bg">♙</div>
            </div>
            <h3>{{ $totalPetugas }}</h3>
        </div>

        <div class="health-stat">
            <div class="stat-top">
                <small>Sudah Diperiksa Hari Ini</small>
                <div class="stat-icon green-bg">✓</div>
            </div>
            <h3>{{ $totalSudahDiperiksaHariIni }}</h3>
        </div>

        <div class="health-stat">
            <div class="stat-top">
                <small>Belum Diperiksa Hari Ini</small>
                <div class="stat-icon orange-bg">◷</div>
            </div>
            <h3>{{ $totalBelumDiperiksaHariIni }}</h3>
        </div>

        <div class="health-stat">
            <div class="stat-top">
                <small>Total Seluruh Pemeriksaan</small>
                <div class="stat-icon purple-bg">♡</div>
            </div>
            <h3>{{ $totalPemeriksaan }}</h3>
        </div>

    </div>


    {{-- =====================================
         DUA DIAGRAM MONITORING KESEHATAN
    ====================================== --}}

    <div class="health-chart-grid">

        {{-- DIAGRAM PEMERIKSAAN HARI INI --}}

        <div class="health-chart-card">

            <div class="health-chart-heading">
                <div>
                    <h3>Monitoring Pemeriksaan</h3>
                    <p>Persentase pemeriksaan petugas hari ini</p>
                </div>

                <span class="chart-date">
                    {{ now()->format('d M Y') }}
                </span>
            </div>

            <div class="health-chart-content">

                <div
                    class="health-donut"
                    style="
                        --percentage: {{ $persenSudahDiperiksa }}%;
                        --main-color: #10b981;
                        --other-color: #f59e0b;
                    "
                >
                    <div class="health-donut-center">
                        <strong>{{ $persenSudahDiperiksa }}%</strong>
                        <small>Sudah diperiksa</small>
                    </div>
                </div>

                <div class="health-chart-legend">

                    <div class="health-legend-item">

                        <span
                            class="health-legend-dot"
                            style="background:#10b981"
                        ></span>

                        <div>
                            <small>Sudah diperiksa</small>

                            <strong>
                                {{ $totalSudahDiperiksaHariIni }} petugas
                            </strong>

                            <div class="legend-percent">
                                {{ $persenSudahDiperiksa }}%
                            </div>
                        </div>

                    </div>

                    <div class="health-legend-item">

                        <span
                            class="health-legend-dot"
                            style="background:#f59e0b"
                        ></span>

                        <div>
                            <small>Belum diperiksa</small>

                            <strong>
                                {{ $totalBelumDiperiksaHariIni }} petugas
                            </strong>

                            <div class="legend-percent">
                                {{ $persenBelumDiperiksa }}%
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <div class="health-chart-footer">
                <span>Total petugas aktif</span>
                <strong>{{ $totalPetugas }} petugas</strong>
            </div>

        </div>


        {{-- DIAGRAM KESIAPAN BEKERJA --}}

        <div class="health-chart-card">

            <div class="health-chart-heading">
                <div>
                    <h3>Monitoring Kesiapan Bekerja</h3>
                    <p>Berdasarkan hasil pemeriksaan terbaru</p>
                </div>

                <span class="chart-date">
                    {{ now()->format('d M Y') }}
                </span>
            </div>

            <div class="health-chart-content">

                <div
                    class="health-donut"
                    style="
                        --percentage: {{ $persenSiapBekerja }}%;
                        --main-color: #10b981;
                        --other-color: #ef4444;
                    "
                >
                    <div class="health-donut-center">
                        <strong>{{ $persenSiapBekerja }}%</strong>
                        <small>Siap bekerja</small>
                    </div>
                </div>

                <div class="health-chart-legend">

                    <div class="health-legend-item">

                        <span
                            class="health-legend-dot"
                            style="background:#10b981"
                        ></span>

                        <div>
                            <small>Siap bekerja</small>

                            <strong>
                                {{ $totalSiapBekerja }} petugas
                            </strong>

                            <div class="legend-percent">
                                {{ $persenSiapBekerja }}%
                            </div>
                        </div>

                    </div>

                    <div class="health-legend-item">

                        <span
                            class="health-legend-dot"
                            style="background:#ef4444"
                        ></span>

                        <div>
                            <small>Tidak disarankan bekerja</small>

                            <strong>
                                {{ $totalTidakDisarankan }} petugas
                            </strong>

                            <div class="legend-percent">
                                {{ $persenTidakDisarankan }}%
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <div class="health-chart-footer">
                <span>Petugas dengan kesimpulan pemeriksaan</span>

                <strong>
                    {{ $totalPetugasDenganKesimpulan }} petugas
                </strong>
            </div>

        </div>

    </div>


    {{-- =====================================
         TOP 5 PETUGAS DAN TOP 5 UNIT
    ====================================== --}}

    <div class="two-column">

        {{-- TOP 5 PETUGAS --}}

        <div class="health-panel">

            <div class="panel-heading">
                <h3>Top 5 Petugas Paling Rutin Diperiksa</h3>
                <span>Berdasarkan seluruh riwayat</span>
            </div>

            <div class="person-list">

                @forelse($topPetugas as $index => $petugas)

                    @if($petugas->worker_id)
                        <a
                            class="person-item"
                            href="{{ route('admin.health-check.worker-history', $petugas->worker_id) }}"
                        >
                    @else
                        <div class="person-item">
                    @endif

                        <span class="rank-number">
                            {{ $index + 1 }}
                        </span>

                        @if($petugas->photo)

                            <img
                                class="person-photo"
                                src="{{ asset('storage/' . $petugas->photo) }}"
                                alt="Foto {{ $petugas->name }}"
                            >

                        @else

                            <div class="person-avatar">
                                {{ strtoupper(substr($petugas->name, 0, 1)) }}
                            </div>

                        @endif

                        <div class="person-info">
                            <strong>{{ $petugas->name }}</strong>
                            <small>Klik nama untuk melihat riwayat</small>
                        </div>

                        <span class="person-count">
                            {{ $petugas->total_pemeriksaan }} kali
                        </span>

                    @if($petugas->worker_id)
                        </a>
                    @else
                        </div>
                    @endif

                @empty

                    <div class="empty-message">
                        Belum ada data pemeriksaan petugas.
                    </div>

                @endforelse

            </div>

        </div>


        {{-- TOP 5 UNIT --}}

        <div class="health-panel">

            <div class="panel-heading">
                <h3>Top 5 Unit Paling Aktif</h3>
                <span>Berdasarkan seluruh riwayat</span>
            </div>

            @forelse($topUnit as $index => $unit)

                <div class="unit-item">

                    <div style="display:flex;align-items:center;gap:10px">

                        <span class="rank-number">
                            {{ $index + 1 }}
                        </span>

                        <span class="unit-name">
                            {{ $unit->unit }}
                        </span>

                    </div>

                    <span class="unit-count">
                        {{ $unit->total_pemeriksaan }} pemeriksaan
                    </span>

                </div>

            @empty

                <div class="empty-message">
                    Belum ada data pemeriksaan unit.
                </div>

            @endforelse

        </div>

    </div>


    {{-- =====================================
         PETUGAS SUDAH DAN BELUM DIPERIKSA
    ====================================== --}}

    <div class="two-column">

        {{-- SUDAH DIPERIKSA --}}

        <div class="health-panel">

            <div class="panel-heading">
                <h3>Petugas Sudah Diperiksa Hari Ini</h3>
                <span>{{ $totalSudahDiperiksaHariIni }} petugas</span>
            </div>

            <div
                class="worker-directory"
                data-worker-directory
                data-page-size="5"
            >

                <input
                    type="search"
                    class="worker-directory-search"
                    placeholder="Cari nama petugas..."
                    aria-label="Cari petugas yang sudah diperiksa"
                >

                <div class="worker-directory-list">

                    @forelse($todayExaminedWorkers as $worker)

                        <div
                            class="worker-directory-row"
                            data-worker-item
                        >

                            <a
                                class="worker-directory-name"
                                href="{{ route('admin.health-check.worker-history', $worker->id) }}"
                            >
                                {{ $worker->name }}
                            </a>

                            <span class="worker-directory-status is-checked">
                                Sudah diperiksa
                            </span>

                        </div>

                    @empty

                        <div class="worker-directory-empty">
                            Belum ada petugas yang diperiksa hari ini.
                        </div>

                    @endforelse

                </div>

                @if($todayExaminedWorkers->isNotEmpty())

                    <div class="worker-directory-footer">

                        <span
                            class="worker-directory-info"
                            data-directory-info
                        ></span>

                        <div
                            class="worker-directory-pages"
                            data-directory-pages
                        ></div>

                    </div>

                @endif

            </div>

        </div>


        {{-- BELUM DIPERIKSA --}}

        <div class="health-panel">

            <div class="panel-heading">
                <h3>Petugas Belum Diperiksa Hari Ini</h3>
                <span>{{ $totalBelumDiperiksaHariIni }} petugas</span>
            </div>

            <div
                class="worker-directory"
                data-worker-directory
                data-page-size="5"
            >

                <input
                    type="search"
                    class="worker-directory-search"
                    placeholder="Cari nama petugas..."
                    aria-label="Cari petugas yang belum diperiksa"
                >

                <div class="worker-directory-list">

                    @forelse($notExaminedWorkersToday as $worker)

                        <div
                            class="worker-directory-row"
                            data-worker-item
                        >

                            <span class="worker-directory-name">
                                {{ $worker->name }}
                            </span>

                            <span class="worker-directory-status is-pending">
                                Belum diperiksa
                            </span>

                        </div>

                    @empty

                        <div class="worker-directory-empty">
                            Seluruh petugas aktif sudah diperiksa hari ini.
                        </div>

                    @endforelse

                </div>

                @if($notExaminedWorkersToday->isNotEmpty())

                    <div class="worker-directory-footer">

                        <span
                            class="worker-directory-info"
                            data-directory-info
                        ></span>

                        <div
                            class="worker-directory-pages"
                            data-directory-pages
                        ></div>

                    </div>

                @endif

            </div>

        </div>

    </div>


    {{-- =====================================
         STATUS UNIT HARI INI
    ====================================== --}}

    <div class="two-column">

        {{-- UNIT SUDAH MEMERIKSA --}}

        <div class="health-panel">

            <div class="panel-heading">

                <h3>Unit Sudah Melakukan Pemeriksaan</h3>

                <span>
                    {{ $totalUnitSudahMemeriksa }} dari {{ $totalUnit }} unit
                </span>

            </div>

            <div class="name-list">

                @forelse($examinedUnits as $unit)

                    <span class="name-chip chip-green">
                        {{ $unit }}
                    </span>

                @empty

                    <div class="empty-message">
                        Belum ada unit yang melakukan pemeriksaan hari ini.
                    </div>

                @endforelse

            </div>

        </div>


        {{-- UNIT BELUM MEMERIKSA --}}

        <div class="health-panel">

            <div class="panel-heading">

                <h3>Unit Belum Melakukan Pemeriksaan</h3>

                <span>
                    {{ $totalUnitBelumMemeriksa }} dari {{ $totalUnit }} unit
                </span>

            </div>

            <div class="name-list">

                @forelse($notExaminedUnits as $unit)

                    <span class="name-chip chip-orange">
                        {{ $unit }}
                    </span>

                @empty

                    <div class="empty-message">
                        Seluruh unit sudah melakukan pemeriksaan hari ini.
                    </div>

                @endforelse

            </div>

        </div>

    </div>


    {{-- =====================================
         RIWAYAT PEMERIKSAAN KESEHATAN
    ====================================== --}}

    <div class="health-panel">

        <div class="panel-heading">

            <h3>Riwayat Pemeriksaan Kesehatan</h3>

            <span>
                {{ $healthChecks->total() }} pemeriksaan ditemukan
            </span>

        </div>

        {{-- PENCARIAN --}}

        <form
            method="GET"
            action="{{ route('admin.health-check.index') }}"
            class="health-search"
        >

            <input
                type="text"
                name="search"
                value="{{ $search ?? request('search') }}"
                placeholder="Cari berdasarkan nama petugas..."
                autocomplete="off"
            >

            <button type="submit">
                Cari
            </button>

            @if(request('search'))

                <a
                    href="{{ route('admin.health-check.index') }}"
                    class="reset-search"
                >
                    Reset
                </a>

            @endif

        </form>


        {{-- TABEL --}}

        <div class="health-table-wrap">

            <table class="health-table">

                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NAMA PETUGAS</th>
                        <th>UNIT</th>
                        <th>PERUSAHAAN</th>
                        <th>TEKANAN DARAH</th>
                        <th>STATUS TENSI</th>
                        <th>OXIMETER</th>
                        <th>KESIMPULAN</th>
                        <th>TANGGAL</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($healthChecks as $healthCheck)

                        @php
                            $worker = $workers->firstWhere(
                                'name',
                                $healthCheck->nama_petugas
                            );
                        @endphp

                        <tr>

                            <td>
                                {{ $loop->iteration + ($healthChecks->currentPage() - 1) * $healthChecks->perPage() }}
                            </td>

                            <td>

                                @if($worker)

                                    <a
                                        class="worker-link"
                                        href="{{ route('admin.health-check.worker-history', $worker->id) }}"
                                    >
                                        {{ $healthCheck->nama_petugas }}
                                    </a>

                                @else

                                    <strong>
                                        {{ $healthCheck->nama_petugas }}
                                    </strong>

                                @endif

                            </td>

                            <td>
                                {{ $healthCheck->unit }}
                            </td>

                            <td>
                                {{ $healthCheck->perusahaan }}
                            </td>

                            <td>
                                {{ $healthCheck->sistolik }}/{{ $healthCheck->diastolik }} mmHg
                            </td>

                            <td>
                                {{ $healthCheck->status_tensi ?? '-' }}
                            </td>

                            <td>
                                {{ $healthCheck->hasil_oximeter }}%
                                <br>
                                <small>
                                    {{ $healthCheck->status_oximeter }}
                                </small>
                            </td>

                            <td>

                                @if($healthCheck->kesimpulan === 'SIAP BEKERJA')

                                    <span class="health-badge badge-ready">
                                        Siap Bekerja
                                    </span>

                                @else

                                    <span class="health-badge badge-warning">
                                        Tidak Disarankan
                                    </span>

                                @endif

                            </td>

                            <td>
                                {{ $healthCheck->tanggal_periksa
                                    ? $healthCheck->tanggal_periksa->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>

                                <a
                                    href="{{ route('admin.health-check.show', $healthCheck->id) }}"
                                    class="detail-btn"
                                >
                                    Lihat Detail
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="10" class="empty-data">

                                @if(request('search'))

                                    Tidak ditemukan riwayat pemeriksaan untuk nama
                                    "{{ request('search') }}".

                                @else

                                    Belum ada data pemeriksaan kesehatan yang masuk.

                                @endif

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $healthChecks->links() }}
        </div>

    </div>

</div>


{{-- =====================================
     JAVASCRIPT PAGINATION DAN PENCARIAN
====================================== --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('[data-worker-directory]').forEach(function (directory) {

        const searchInput = directory.querySelector('.worker-directory-search');

        const items = Array.from(
            directory.querySelectorAll('[data-worker-item]')
        );

        const info = directory.querySelector('[data-directory-info]');

        const pages = directory.querySelector('[data-directory-pages]');

        const pageSize = Math.max(
            1,
            Number(directory.dataset.pageSize) || 5
        );

        let currentPage = 1;

        if (!searchInput || !pages || !info) {
            return;
        }

        function render() {

            const keyword = searchInput.value
                .trim()
                .toLocaleLowerCase('id');

            const filtered = items.filter(function (item) {

                return item.textContent
                    .toLocaleLowerCase('id')
                    .includes(keyword);

            });

            const totalPages = Math.max(
                1,
                Math.ceil(filtered.length / pageSize)
            );

            currentPage = Math.min(currentPage, totalPages);

            // Sembunyikan seluruh nama terlebih dahulu.
            items.forEach(function (item) {
                item.hidden = true;
            });

            // Tampilkan hanya 5 nama pada halaman aktif.
            const firstIndex = (currentPage - 1) * pageSize;

            filtered
                .slice(firstIndex, firstIndex + pageSize)
                .forEach(function (item) {
                    item.hidden = false;
                });

            // Informasi jumlah data.
            info.textContent = filtered.length
                ? 'Menampilkan ' + (firstIndex + 1) + '–' +
                  Math.min(firstIndex + pageSize, filtered.length) +
                  ' dari ' + filtered.length + ' petugas'
                : 'Tidak ada nama yang cocok dengan pencarian.';

            // Bersihkan tombol pagination.
            pages.innerHTML = '';

            // Tombol sebelumnya.
            const previous = document.createElement('button');

            previous.type = 'button';
            previous.textContent = '‹';
            previous.setAttribute('aria-label', 'Halaman sebelumnya');
            previous.disabled = currentPage <= 1;

            previous.addEventListener('click', function () {
                currentPage--;
                render();
            });

            pages.appendChild(previous);

            // Tombol nomor halaman.
            for (let page = 1; page <= totalPages; page++) {

                const button = document.createElement('button');

                button.type = 'button';
                button.textContent = String(page);

                if (page === currentPage) {
                    button.classList.add('active');
                    button.setAttribute('aria-current', 'page');
                }

                button.addEventListener('click', function () {
                    currentPage = page;
                    render();
                });

                pages.appendChild(button);
            }

            // Tombol berikutnya.
            const next = document.createElement('button');

            next.type = 'button';
            next.textContent = '›';
            next.setAttribute('aria-label', 'Halaman berikutnya');
            next.disabled = currentPage >= totalPages;

            next.addEventListener('click', function () {
                currentPage++;
                render();
            });

            pages.appendChild(next);
        }

        // Pencarian langsung.
        searchInput.addEventListener('input', function () {
            currentPage = 1;
            render();
        });

        // Tampilkan halaman pertama.
        render();

    });

});
</script>

@endsection
