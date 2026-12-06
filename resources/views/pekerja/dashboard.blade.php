
@extends('layouts.app')

@section('title', 'Dashboard Pekerja - APDMONITOR')
@section('page-heading', 'Dashboard Pekerja')

@php
    /*
    |--------------------------------------------------------------------------
    | NILAI CADANGAN
    |--------------------------------------------------------------------------
    | Mencegah error jika data dari controller belum tersedia.
    */

    $stats = $stats ?? [
        'total' => 0,
        'lengkap' => 0,
        'tidak_lengkap' => 0,
    ];

    $persenSudahDiperiksa = $persenSudahDiperiksa ?? 0;
    $persenBelumDiperiksa = $persenBelumDiperiksa ?? 0;

    $totalSudahDiperiksaHariIni = $totalSudahDiperiksaHariIni ?? 0;
    $totalBelumDiperiksaHariIni = $totalBelumDiperiksaHariIni ?? 0;
    $totalPetugas = $totalPetugas ?? 0;

    $persenSiapBekerja = $persenSiapBekerja ?? 0;
    $persenTidakDisarankan = $persenTidakDisarankan ?? 0;

    $totalSiapBekerja = $totalSiapBekerja ?? 0;
    $totalTidakDisarankan = $totalTidakDisarankan ?? 0;
    $totalPetugasDenganKesimpulan = $totalPetugasDenganKesimpulan ?? 0;

    $topPetugas = $topPetugas ?? collect();
    $topUnit = $topUnit ?? collect();

    $todayExaminedWorkers = $todayExaminedWorkers ?? collect();
    $notExaminedWorkersToday = $notExaminedWorkersToday ?? collect();

    $examinedUnits = $examinedUnits ?? collect();
    $notExaminedUnits = $notExaminedUnits ?? collect();

    $totalUnitSudahMemeriksa = $totalUnitSudahMemeriksa ?? 0;
    $totalUnitBelumMemeriksa = $totalUnitBelumMemeriksa ?? 0;
    $totalUnit = $totalUnit ?? 0;

    $inspections = $inspections ?? collect();

    /*
    |--------------------------------------------------------------------------
    | BATASI PERSENTASE DIAGRAM
    |--------------------------------------------------------------------------
    */

    $persenSudahDiperiksa = max(0, min(100, (float) $persenSudahDiperiksa));
    $persenBelumDiperiksa = max(0, min(100, (float) $persenBelumDiperiksa));

    $persenSiapBekerja = max(0, min(100, (float) $persenSiapBekerja));
    $persenTidakDisarankan = max(0, min(100, (float) $persenTidakDisarankan));
@endphp

@push('styles')
<style>
    .dashboard-pekerja {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        color: #334155;
        box-sizing: border-box;
    }

    .dashboard-pekerja *,
    .dashboard-pekerja *::before,
    .dashboard-pekerja *::after {
        box-sizing: border-box;
    }

    /* HERO */
    .dashboard-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(120deg, #1747bd, #3678ee);
        color: white;
        border-radius: 20px;
        padding: 35px;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 190px;
        width: 100%;
        box-shadow: 0 12px 30px rgba(37, 99, 235, .15);
    }

    .dashboard-header::after {
        content: "";
        position: absolute;
        width: 340px;
        height: 340px;
        border-radius: 50%;
        background: rgba(255,255,255,.09);
        right: 5%;
        top: -170px;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 650px;
        min-width: 0;
    }

    .badge-pekerja {
        display: inline-block;
        background: rgba(255,255,255,.2);
        color: white;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 30px;
        padding: 8px 14px;
        font-size: 11px;
        font-weight: 700;
    }

    .dashboard-header h1 {
        margin: 15px 0 9px;
        font-size: clamp(26px, 4vw, 35px);
        font-weight: 800;
    }

    .dashboard-header p {
        color: #e5edff;
        line-height: 1.8;
        margin: 0;
        font-size: 14px;
        max-width: 620px;
    }

    .hero-button {
        position: relative;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 12px 19px;
        border-radius: 9px;
        background: white;
        color: #2055c9;
        text-decoration: none;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .hero-button:hover {
        background: #edf3ff;
        color: #1747bd;
    }

    .hero-decoration {
        position: absolute;
        right: 17%;
        bottom: 17px;
        font-size: 90px;
        opacity: .15;
        transform: rotate(-12deg);
    }

    /* SECTION */
    .dashboard-section {
        margin-bottom: 22px;
        min-width: 0;
    }

    .section-heading {
        font-size: 17px;
        font-weight: 800;
        color: #172554;
        margin: 0 0 8px;
    }

    .section-description {
        color: #718096;
        font-size: 13px;
        line-height: 1.7;
        margin: 0;
    }

    /* LAPORAN LAPANGAN */
    .field-report-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        border-left: 5px solid #5b91ff;
        padding: 22px;
        width: 100%;
    }

    .field-report-info {
        display: flex;
        align-items: center;
        gap: 17px;
        flex: 1;
        min-width: 0;
    }

    .field-report-info > div:last-child {
        min-width: 0;
    }

    .field-report-icon {
        min-width: 58px;
        height: 58px;
        border-radius: 17px;
        background: #eaf1ff;
        color: #2563eb;
        display: grid;
        place-items: center;
        font-size: 26px;
    }

    .field-report-card > a {
        flex-shrink: 0;
        white-space: nowrap;
    }

    /* STATISTIK APD */
    .statistik-pekerja {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 22px;
        width: 100%;
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 17px;
        min-height: 125px;
        padding: 22px;
        width: 100%;
        min-width: 0;
        transition: .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(34,65,120,.09);
    }

    .stat-card > div:last-child {
        min-width: 0;
    }

    .stat-icon {
        width: 62px;
        height: 62px;
        min-width: 62px;
        border-radius: 18px;
        display: grid;
        place-items: center;
        font-size: 28px;
    }

    .stat-blue .stat-icon {
        background: #e5efff;
        color: #2563eb;
    }

    .stat-green .stat-icon {
        background: #d9f8ee;
        color: #07966e;
    }

    .stat-red .stat-icon {
        background: #f0eaff;
        color: #7950df;
    }

    .stat-label {
        color: #718096;
        font-size: 13px;
        font-weight: 600;
    }

    .stat-number {
        font-size: clamp(23px, 2.2vw, 30px);
        font-weight: 800;
        margin: 7px 0;
        color: #172554;
    }

    .stat-blue .stat-number { color: #2563eb; }
    .stat-green .stat-number { color: #07966e; }
    .stat-red .stat-number { color: #7950df; }

    /* MONITORING APD */
    .monitoring-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        background: linear-gradient(120deg, #ffffff, #f2f7ff);
        padding: 24px;
        width: 100%;
    }

    .monitoring-card > div:first-child {
        flex: 1;
        min-width: 0;
    }

    .monitoring-card > a {
        flex-shrink: 0;
        white-space: nowrap;
    }

    .monitoring-icon {
        font-size: 30px;
        margin-bottom: 10px;
    }

    /* TABEL */
    .table-title {
        font-size: 17px;
        font-weight: 800;
        margin: 0;
    }

    .table-subtitle {
        color: #718096;
        font-size: 13px;
        margin: 7px 0 20px;
    }

    .tabel-dashboard {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .tabel-dashboard th {
        background: #f7f9fd;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
    }

    .tabel-dashboard td,
    .tabel-dashboard th {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #edf1f7;
    }

    .tabel-dashboard tbody tr:hover {
        background: #f8faff;
    }

    .pembungkus-tabel {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .kosong {
        text-align: center;
        padding: 40px 15px;
        color: #718096;
    }

    .kosong-icon {
        font-size: 43px;
        margin-bottom: 12px;
    }

    .kosong strong {
        display: block;
        color: #172554;
        font-size: 15px;
    }

    .kosong p {
        font-size: 13px;
        margin: 8px 0;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 700;
    }

    .status.hijau {
        background: #e7f9ef;
        color: #059669;
    }

    .status.merah {
        background: #fff1f2;
        color: #dc2626;
    }

    /* MONITORING KESEHATAN */
    .health-section {
        margin-bottom: 23px;
        min-width: 0;
    }

    .health-panel {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 4px 15px rgba(30,64,110,.035);
        min-width: 0;
        height: 100%;
        width: 100%;
    }

    .health-panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 17px;
        min-width: 0;
    }

    .health-panel-heading h2 {
        color: #17345c;
        font-size: 15px;
        font-weight: 800;
        margin: 0;
        line-height: 1.5;
    }

    .health-panel-heading span {
        color: #94a3b8;
        font-size: 11px;
        flex-shrink: 0;
    }

    /* GRAFIK KESEHATAN */
    .health-chart-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        width: 100%;
        margin-bottom: 20px;
    }

    .health-chart-card {
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 15px;
        padding: 22px;
        min-width: 0;
        width: 100%;
        box-shadow: 0 4px 15px rgba(30,64,110,.035);
    }

    .health-chart-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 22px;
        min-width: 0;
    }

    .health-chart-heading > div {
        min-width: 0;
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
        width: 100%;
        min-width: 0;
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
        flex: 1;
    }

    .health-legend-item {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        min-width: 0;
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
        flex-wrap: wrap;
        gap: 10px;
        color: #94a3b8;
        font-size: 10px;
    }

    .health-chart-footer strong {
        color: #17345c;
        font-weight: 800;
    }

    /* TOP 5 */
    .health-ranking-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        width: 100%;
        margin-bottom: 20px;
        align-items: stretch;
    }

    .health-ranking-grid > .health-panel {
        min-width: 0;
    }

    .health-ranking-list {
        display: grid;
        gap: 8px;
    }

    .health-ranking-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px;
        border: 1px solid #edf1f7;
        border-radius: 10px;
        min-width: 0;
        width: 100%;
    }

    .health-rank {
        width: 27px;
        height: 27px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: #eaf1ff;
        color: #2563eb;
        font-size: 11px;
        font-weight: 800;
    }

    .health-person-photo,
    .health-person-avatar {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        border-radius: 50%;
        object-fit: cover;
    }

    .health-person-avatar {
        display: grid;
        place-items: center;
        background: #eaf1ff;
        color: #2563eb;
        font-size: 15px;
        font-weight: 800;
    }

    .health-person-info {
        flex: 1;
        min-width: 0;
    }

    .health-person-info strong {
        display: block;
        color: #17345c;
        font-size: 11px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .health-person-info small {
        display: block;
        color: #94a3b8;
        font-size: 10px;
        margin-top: 4px;
    }

    .health-count {
        flex-shrink: 0;
        padding: 6px 8px;
        border-radius: 7px;
        color: #2563eb;
        background: #eaf1ff;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .health-ranking-unit {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 10px;
        border-bottom: 1px solid #edf1f7;
        min-width: 0;
    }

    .health-ranking-unit:last-child {
        border-bottom: none;
    }

    .health-ranking-unit-name {
        flex: 1;
        min-width: 0;
        color: #17345c;
        font-size: 11px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    /* DAFTAR PETUGAS */
    .health-list-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        width: 100%;
        margin-bottom: 20px;
        align-items: stretch;
    }

    .health-list-grid > .health-panel {
        min-width: 0;
    }

    .health-search {
        display: block;
        width: 100%;
        max-width: 100%;
        height: 42px;
        border: 1px solid #dce5f1;
        border-radius: 9px;
        padding: 0 13px;
        margin-bottom: 12px;
        outline: none;
        font-size: 12px;
        color: #334155;
        background: white;
        transition: .2s;
    }

    .health-search:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,.09);
    }

    .health-name-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        width: 100%;
        min-width: 0;
        align-content: start;
    }

    .health-name-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        min-height: 48px;
        min-width: 0;
        padding: 8px 10px;
        background: #fff;
        border: 1px solid #e6edf6;
        border-radius: 9px;
        transition: .2s ease;
    }

    .health-name-row:hover {
        background: #f8faff;
        border-color: #c9dcff;
    }

    .health-name-left {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
        flex: 1;
    }

    .health-name-indicator {
        width: 8px;
        height: 8px;
        flex-shrink: 0;
        border-radius: 50%;
    }

    .health-name-row.green .health-name-indicator {
        background: #10b981;
    }

    .health-name-row.orange .health-name-indicator {
        background: #f59e0b;
    }

    .health-name-text {
        color: #17345c;
        font-size: 10px;
        font-weight: 700;
        line-height: 1.4;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .health-name-status {
        flex-shrink: 0;
        padding: 5px 7px;
        border-radius: 7px;
        font-size: 8px;
        font-weight: 800;
        white-space: nowrap;
    }

    .health-name-row.green .health-name-status {
        color: #047857;
        background: #d1fae5;
    }

    .health-name-row.orange .health-name-status {
        color: #c2410c;
        background: #ffedd5;
    }

    .health-empty {
        width: 100%;
        padding: 17px 12px;
        border-radius: 9px;
        background: #f8fafc;
        color: #94a3b8;
        font-size: 12px;
        text-align: center;
        grid-column: 1 / -1;
    }

    /* TOMBOL LIHAT SEMUA */
    .health-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 15px;
        padding-top: 12px;
        border-top: 1px solid #edf1f7;
    }

    .health-pagination button {
        border: none;
        background: transparent;
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        padding: 8px 14px;
        border-radius: 7px;
        transition: .2s ease;
    }

    .health-pagination button:hover {
        background: #eff6ff;
        color: #1747bd;
    }

    .health-pagination button:focus {
        outline: none;
    }

    /* STATUS UNIT */
    .health-unit-list {
        display: grid;
        grid-template-columns: 1fr;
        gap: 9px;
        width: 100%;
    }

    .health-unit-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 11px 12px;
        background: #fff;
        border: 1px solid #edf1f7;
        border-radius: 9px;
        width: 100%;
        min-width: 0;
        min-height: 46px;
    }

    .health-unit-name {
        color: #17345c;
        font-size: 11px;
        font-weight: 700;
        overflow-wrap: anywhere;
        line-height: 1.5;
        min-width: 0;
    }

    .health-unit-status {
        padding: 6px 9px;
        border-radius: 7px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .health-unit-status.done {
        color: #047857;
        background: #d1fae5;
    }

    .health-unit-status.pending {
        color: #c2410c;
        background: #ffedd5;
    }

    .unit-pending-total {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border-radius: 8px;
        background: #fff7ed;
        color: #c2410c !important;
        font-size: 11px !important;
        font-weight: 800;
        white-space: nowrap;
    }

    .empty-message {
        padding: 30px 15px;
        text-align: center;
        background: #f8fafc;
        border: 1px dashed #dce5f1;
        border-radius: 11px;
    }

    .empty-message strong {
        display: block;
        color: #17345c;
        font-size: 13px;
        font-weight: 800;
    }

    .empty-message p {
        color: #94a3b8;
        font-size: 11px;
        margin: 7px 0 0;
    }

    /* RESPONSIVE */
    @media(max-width: 1100px) {
        .health-chart-grid {
            grid-template-columns: 1fr;
        }

        .health-chart-card {
            padding: 18px;
        }

        .health-chart-content {
            gap: 15px;
        }

        .health-donut {
            width: 145px;
            height: 145px;
            min-width: 145px;
        }

        .health-donut::before {
            width: 105px;
            height: 105px;
        }
    }

    @media(max-width: 950px) {
        .statistik-pekerja {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 850px) {
        .dashboard-header {
            padding: 25px;
        }

        .health-ranking-grid,
        .health-list-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .health-panel {
            padding: 17px;
        }

        .health-name-list {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 650px) {
        .dashboard-header {
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            padding: 25px 22px;
            min-height: 0;
            gap: 18px;
        }

        .dashboard-header h1 {
            font-size: 27px;
        }

        .dashboard-header p {
            font-size: 13px;
        }

        .hero-button {
            width: 100%;
        }

        .hero-decoration {
            right: 5%;
            bottom: 10px;
            font-size: 65px;
        }

        .field-report-card,
        .monitoring-card {
            flex-direction: column;
            align-items: stretch;
            padding: 19px;
        }

        .field-report-info {
            align-items: flex-start;
        }

        .field-report-card > a,
        .monitoring-card > a {
            width: 100%;
            text-align: center;
            white-space: normal;
        }

        .statistik-pekerja {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .stat-card {
            min-height: 110px;
            padding: 15px;
            gap: 11px;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            min-width: 45px;
            border-radius: 12px;
            font-size: 21px;
        }

        .stat-label {
            font-size: 11px;
        }

        .stat-number {
            font-size: 24px;
        }

        .health-ranking-grid,
        .health-list-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .health-panel {
            padding: 19px;
            height: auto;
        }

        .health-name-list {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .health-chart-content {
            gap: 25px;
        }
    }

    @media(max-width: 480px) {
        .dashboard-header {
            border-radius: 15px;
            padding: 22px 18px;
            margin-bottom: 17px;
        }

        .dashboard-header h1 {
            font-size: 24px;
            margin-top: 12px;
        }

        .badge-pekerja {
            font-size: 10px;
            padding: 7px 11px;
        }

        .dashboard-header p {
            font-size: 12px;
            line-height: 1.7;
        }

        .dashboard-section {
            margin-bottom: 17px;
        }

        .section-heading {
            font-size: 15px;
        }

        .section-description {
            font-size: 12px;
        }

        .field-report-icon {
            width: 48px;
            min-width: 48px;
            height: 48px;
            font-size: 22px;
        }

        .statistik-pekerja {
            gap: 10px;
            margin-bottom: 17px;
        }

        .stat-card {
            flex-direction: column;
            align-items: flex-start;
            min-height: 0;
            padding: 14px;
        }

        .stat-number {
            font-size: 23px;
            margin: 5px 0;
        }

        .stat-card .status {
            font-size: 9px;
            white-space: normal;
            line-height: 1.5;
        }

        .monitoring-card {
            padding: 18px;
        }

        .health-chart-card {
            padding: 16px;
            border-radius: 13px;
        }

        .health-chart-heading {
            flex-direction: column;
            gap: 7px;
            margin-bottom: 17px;
        }

        .health-chart-heading h3 {
            font-size: 13px;
        }

        .health-chart-heading p {
            font-size: 10px;
        }

        .health-chart-content {
            flex-direction: column;
            min-height: 0;
            padding: 10px 0;
            gap: 20px;
        }

        .health-donut {
            width: 145px;
            height: 145px;
            min-width: 145px;
        }

        .health-donut::before {
            width: 105px;
            height: 105px;
        }

        .health-donut-center strong {
            font-size: 24px;
        }

        .health-chart-legend {
            width: 100%;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .health-legend-item small {
            font-size: 10px;
        }

        .health-legend-item strong {
            font-size: 12px;
        }

        .health-chart-footer {
            font-size: 9px;
        }

        .health-panel {
            padding: 15px;
            border-radius: 13px;
        }

        .health-panel-heading {
            gap: 8px;
        }

        .health-panel-heading h2 {
            font-size: 13px;
        }

        .health-panel-heading > span {
            font-size: 10px;
        }

        .health-ranking-item {
            padding: 9px;
            gap: 8px;
        }

        .health-person-photo,
        .health-person-avatar {
            width: 32px;
            height: 32px;
        }

        .health-person-info strong {
            font-size: 10px;
        }

        .health-count {
            font-size: 8px;
            padding: 5px 6px;
        }

        .health-name-list {
            grid-template-columns: 1fr;
        }

        .health-name-row {
            min-height: 42px;
        }

        .health-search {
            height: 40px;
            font-size: 11px;
        }

        .health-pagination {
            align-items: center;
        }

        .health-unit-item {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
        }

        .health-unit-name {
            font-size: 11px;
        }

        .health-unit-status {
            font-size: 9px;
        }

        .unit-pending-total {
            font-size: 9px !important;
            padding: 6px 8px;
        }

        .table-title {
            font-size: 15px;
        }

        .table-subtitle {
            font-size: 11px;
            line-height: 1.6;
        }
    }

    @media(max-width: 380px) {
        .statistik-pekerja {
            grid-template-columns: 1fr;
        }

        .stat-card {
            flex-direction: row;
            align-items: center;
        }

        .health-chart-legend {
            grid-template-columns: 1fr;
        }

        .health-panel-heading {
            flex-direction: column;
            align-items: flex-start;
        }

        .health-ranking-item {
            flex-wrap: wrap;
        }
    }
</style>
@endpush

@section('content')

<div class="dashboard-pekerja">

    {{-- HERO --}}
    <div class="dashboard-header">
        <div class="hero-content">
            <span class="badge-pekerja">🛡 PEKERJA LAPANGAN</span>

            <h1>Dashboard Pekerja</h1>

            <p>
                Selamat datang, <strong>{{ auth()->user()->name }}</strong>.
                Pantau hasil pemeriksaan kelengkapan APD dan lakukan
                monitoring keselamatan kerja melalui halaman monitoring.
            </p>
        </div>

        <a href="{{ route('pekerja.monitoring') }}"
           class="tombol hero-button">
            Mulai Monitoring APD →
        </a>

        <div class="hero-decoration">🦺</div>
    </div>

    {{-- LAPORAN LAPANGAN --}}
    <div class="kartu dashboard-section field-report-card">
        <div class="field-report-info">
            <div class="field-report-icon">📈</div>

            <div>
                <h2 class="section-heading">Laporan Lapangan</h2>
                <p class="section-description">
                    Rekam kondisi lapangan, lalu kirim video beserta
                    informasi waktu kepada admin. Fitur ini terpisah
                    dari pemeriksaan APD.
                </p>
            </div>
        </div>

        <a href="{{ route('pekerja.field-reports.index') }}"
           class="tombol">
            📷 Buka Laporan Lapangan →
        </a>
    </div>

    {{-- STATISTIK APD --}}
    <div class="statistik-pekerja">

        <div class="kartu stat-card stat-blue">
            <div class="stat-icon">📋</div>
            <div>
                <div class="stat-label">Total Pemeriksaan</div>
                <div class="stat-number">{{ $stats['total'] ?? 0 }}</div>
                <span class="status"
                      style="background:#e5efff;color:#2563eb;">
                    Seluruh riwayat saya
                </span>
            </div>
        </div>

        <div class="kartu stat-card stat-green">
            <div class="stat-icon">🛡️</div>
            <div>
                <div class="stat-label">APD Lengkap</div>
                <div class="stat-number">{{ $stats['lengkap'] ?? 0 }}</div>
                <span class="status hijau">Memenuhi persyaratan</span>
            </div>
        </div>

        <div class="kartu stat-card stat-red">
            <div class="stat-icon">⚠️</div>
            <div>
                <div class="stat-label">APD Tidak Lengkap</div>
                <div class="stat-number">{{ $stats['tidak_lengkap'] ?? 0 }}</div>
                <span class="status merah">Perlu tindak lanjut</span>
            </div>
        </div>

    </div>

    {{-- MONITORING APD --}}
    <div class="kartu dashboard-section monitoring-card">
        <div>
            <div class="monitoring-icon">🔍</div>

            <h2 class="section-heading">
                Monitoring Kelengkapan APD
            </h2>

            <p class="section-description">
                Pastikan penggunaan helm, rompi, sepatu keselamatan,
                kacamata pelindung, sarung tangan, serta masker
                sesuai standar keselamatan kerja.
            </p>
        </div>

        <a href="{{ route('pekerja.monitoring') }}" class="tombol">
            Buka Monitoring →
        </a>
    </div>

    {{-- MONITORING KESEHATAN --}}
    <div class="health-section">

        {{-- DUA DIAGRAM MONITORING KESEHATAN --}}
        <div class="health-chart-grid">

            {{-- DIAGRAM KIRI: PEMERIKSAAN HARI INI --}}
            <div class="health-chart-card">

                <div class="health-chart-heading">
                    <div>
                        <h3>Monitoring Pemeriksaan</h3>
                        <p>Persentase pemeriksaan seluruh petugas hari ini</p>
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

            {{-- DIAGRAM KANAN: KESIAPAN BEKERJA --}}
            <div class="health-chart-card">

                <div class="health-chart-heading">
                    <div>
                        <h3>Monitoring Kesiapan Bekerja</h3>
                        <p>Berdasarkan hasil pemeriksaan terbaru hari ini</p>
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
                                <strong>{{ $persenSiapBekerja }}%</strong>
                            </div>
                        </div>

                        <div class="health-legend-item">
                            <span
                                class="health-legend-dot"
                                style="background:#ef4444"
                            ></span>

                            <div>
                                <small>Tidak disarankan bekerja</small>
                                <strong>{{ $persenTidakDisarankan }}%</strong>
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

        {{-- TOP 5 --}}
        <div class="health-ranking-grid">

            {{-- TOP 5 PETUGAS --}}
            <div class="health-panel">

                <div class="health-panel-heading">
                    <h2>Top 5 Petugas Paling Rutin Diperiksa</h2>
                    <span>Seluruh riwayat</span>
                </div>

                <div class="health-ranking-list">

                    @forelse($topPetugas as $index => $petugas)
                        <div class="health-ranking-item">

                            <span class="health-rank">
                                {{ $index + 1 }}
                            </span>

                            @if($petugas->photo)
                                <img
                                    src="{{ asset('storage/' . $petugas->photo) }}"
                                    alt="Foto {{ $petugas->name }}"
                                    class="health-person-photo"
                                >
                            @else
                                <div class="health-person-avatar">
                                    {{ strtoupper(substr($petugas->name, 0, 1)) }}
                                </div>
                            @endif

                            <div class="health-person-info">
                                <strong>{{ $petugas->name }}</strong>
                                <small>Jumlah pemeriksaan kesehatan</small>
                            </div>

                            <span class="health-count">
                                {{ $petugas->total_pemeriksaan }} kali
                            </span>

                        </div>
                    @empty
                        <div class="health-empty">
                            Belum ada data pemeriksaan petugas.
                        </div>
                    @endforelse

                </div>
            </div>

            {{-- TOP 5 UNIT --}}
            <div class="health-panel">

                <div class="health-panel-heading">
                    <h2>Top 5 Unit Paling Rutin Diperiksa</h2>
                    <span>Seluruh riwayat</span>
                </div>

                @forelse($topUnit as $index => $unit)
                    <div class="health-ranking-unit">

                        <span class="health-rank">
                            {{ $index + 1 }}
                        </span>

                        <span class="health-ranking-unit-name">
                            {{ $unit->unit }}
                        </span>

                        <span class="health-count">
                            {{ $unit->total_pemeriksaan }} kali
                        </span>

                    </div>
                @empty
                    <div class="health-empty">
                        Belum ada data pemeriksaan unit.
                    </div>
                @endforelse

            </div>

        </div>

        {{-- DAFTAR PETUGAS SUDAH DAN BELUM DIPERIKSA --}}
        <div class="health-list-grid">

            {{-- SUDAH DIPERIKSA --}}
            <div class="health-panel">

                <div class="health-panel-heading">
                    <h2>Petugas Sudah Diperiksa Hari Ini</h2>
                    <span>{{ $totalSudahDiperiksaHariIni }} petugas</span>
                </div>

                <input
                    type="text"
                    class="health-search"
                    placeholder="Cari nama petugas..."
                    data-search="examined"
                    autocomplete="off"
                >

                <div class="health-name-list" id="examined-list">

                    @forelse($todayExaminedWorkers as $worker)
                        <div
                            class="health-name-row green"
                            data-name="{{ strtolower($worker->name) }}"
                        >

                            <div class="health-name-left">
                                <span class="health-name-indicator"></span>

                                <span class="health-name-text">
                                    {{ $worker->name }}
                                </span>
                            </div>

                            <span class="health-name-status">
                                Sudah
                            </span>

                        </div>
                    @empty
                        <div class="health-empty">
                            Belum ada petugas yang diperiksa hari ini.
                        </div>
                    @endforelse

                </div>

                <div
                    class="health-pagination"
                    id="examined-pagination"
                ></div>

            </div>

            {{-- BELUM DIPERIKSA --}}
            <div class="health-panel">

                <div class="health-panel-heading">
                    <h2>Petugas Belum Diperiksa Hari Ini</h2>
                    <span>{{ $totalBelumDiperiksaHariIni }} petugas</span>
                </div>

                <input
                    type="text"
                    class="health-search"
                    placeholder="Cari nama petugas..."
                    data-search="not-examined"
                    autocomplete="off"
                >

                <div class="health-name-list" id="not-examined-list">

                    @forelse($notExaminedWorkersToday as $worker)
                        <div
                            class="health-name-row orange"
                            data-name="{{ strtolower($worker->name) }}"
                        >

                            <div class="health-name-left">
                                <span class="health-name-indicator"></span>

                                <span class="health-name-text">
                                    {{ $worker->name }}
                                </span>
                            </div>

                            <span class="health-name-status">
                                Belum
                            </span>

                        </div>
                    @empty
                        <div class="health-empty">
                            Seluruh petugas sudah diperiksa hari ini.
                        </div>
                    @endforelse

                </div>

                <div
                    class="health-pagination"
                    id="not-examined-pagination"
                ></div>

            </div>

        </div>

        {{-- STATUS UNIT --}}
        <div class="health-list-grid">

            {{-- UNIT SUDAH DIPERIKSA --}}
            <div class="health-panel">

                <div class="health-panel-heading">
                    <h2>Unit Sudah Melakukan Pemeriksaan</h2>

                    <span>
                        {{ $totalUnitSudahMemeriksa }} dari {{ $totalUnit }} unit
                    </span>
                </div>

                <div class="health-unit-list">

                    @forelse($examinedUnits as $unit)
                        <div class="health-unit-item">

                            <span class="health-unit-name">
                                {{ $unit }}
                            </span>

                            <span class="health-unit-status done">
                                Sudah memeriksa
                            </span>

                        </div>
                    @empty
                        <div class="health-empty">
                            Belum ada unit yang melakukan pemeriksaan hari ini.
                        </div>
                    @endforelse

                </div>

            </div>

            {{-- UNIT BELUM DIPERIKSA --}}
            <div class="health-panel">

                <div class="health-panel-heading">
                    <h2>Unit Belum Melakukan Pemeriksaan</h2>

                    <span class="unit-pending-total">
                        {{ $totalUnitBelumMemeriksa }} dari {{ $totalUnit }} unit
                    </span>
                </div>

                <div class="health-unit-list">

                    @forelse($notExaminedUnits as $unit)
                        <div class="health-unit-item">

                            <span class="health-unit-name">
                                {{ $unit }}
                            </span>

                            <span class="health-unit-status pending">
                                Belum memeriksa
                            </span>

                        </div>
                    @empty
                        <div class="health-empty">
                            <strong>✓ Seluruh unit sudah diperiksa</strong>
                            <p>Tidak ada unit yang tertinggal hari ini.</p>
                        </div>
                    @endforelse

                </div>

            </div>

        </div>

    </div>

    {{-- RIWAYAT PEMERIKSAAN APD --}}
    <div class="kartu dashboard-section">

        <h2 class="table-title">Riwayat Pemeriksaan Saya</h2>

        <p class="table-subtitle">
            Daftar pemeriksaan APD yang telah kamu lakukan.
        </p>

        @if($inspections->isEmpty())

            <div class="kosong">

                <div class="kosong-icon">📋</div>

                <strong>Belum Ada Riwayat Pemeriksaan</strong>

                <p>
                    Kamu belum melakukan pemeriksaan APD.
                    Klik tombol di bawah untuk memulai.
                </p>

                <a
                    href="{{ route('pekerja.monitoring') }}"
                    class="tombol"
                    style="margin-top:15px;"
                >
                    Mulai Pemeriksaan →
                </a>

            </div>

        @else

            <div class="pembungkus-tabel">

                <table class="tabel-dashboard">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Waktu Pemeriksaan</th>
                            <th>Nama Pekerja</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($inspections as $inspection)
                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $inspection->started_at
                                        ? $inspection->started_at->format('d/m/Y H:i')
                                        : ($inspection->created_at
                                            ? $inspection->created_at->format('d/m/Y H:i')
                                            : '-') }}
                                </td>

                                <td>
                                    {{ $inspection->worker?->name
                                        ?? $inspection->worker?->nama
                                        ?? '-' }}
                                </td>

                                <td>

                                    {{-- STATUS DATABASE: complete / incomplete --}}
                                    @if($inspection->status === 'complete')

                                        <span class="status hijau">
                                            ✓ Lengkap
                                        </span>

                                    @elseif($inspection->status === 'incomplete')

                                        <span class="status merah">
                                            ✕ Tidak Lengkap
                                        </span>

                                    @else

                                        <span
                                            class="status"
                                            style="background:#edf2f7;color:#64748b;"
                                        >
                                            {{ ucfirst(str_replace('_', ' ', $inspection->status ?? 'Belum diketahui')) }}
                                        </span>

                                    @endif

                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | DAFTAR PETUGAS
    |--------------------------------------------------------------------------
    | Awalnya menampilkan maksimal 6 nama.
    | Tombol Lihat Semua menampilkan seluruh nama.
    | Pencarian tetap menampilkan seluruh hasil yang cocok.
    |--------------------------------------------------------------------------
    */

    function setupHealthList(listId, paginationId, searchSelector) {

        const list = document.getElementById(listId);
        const pagination = document.getElementById(paginationId);
        const searchInput = document.querySelector(searchSelector);

        if (!list || !pagination) {
            return;
        }

        const allItems = Array.from(
            list.querySelectorAll('.health-name-row')
        );

        const initialLimit = 6;

        let showAll = false;
        let filteredItems = [...allItems];

        function render() {

            const total = filteredItems.length;

            const isSearching = searchInput &&
                searchInput.value.trim() !== '';

            // Saat mencari, semua hasil pencarian ditampilkan.
            const shouldShowAll = showAll || isSearching;

            const visibleItems = shouldShowAll
                ? filteredItems
                : filteredItems.slice(0, initialLimit);

            // Sembunyikan semua nama terlebih dahulu.
            allItems.forEach(function (item) {
                item.style.display = 'none';
            });

            // Tampilkan nama sesuai kondisi.
            visibleItems.forEach(function (item) {
                item.style.display = 'flex';
            });

            // Tidak perlu tombol jika jumlah nama sedikit.
            if (total <= initialLimit) {
                pagination.innerHTML = '';
                return;
            }

            // Saat pencarian aktif, tombol tidak ditampilkan.
            if (isSearching) {
                pagination.innerHTML = '';
                return;
            }

            if (shouldShowAll) {

                pagination.innerHTML = `
                    <button type="button" class="health-toggle-button">
                        Tampilkan lebih sedikit ↑
                    </button>
                `;

            } else {

                pagination.innerHTML = `
                    <button type="button" class="health-toggle-button">
                        Lihat semua (${total} petugas) →
                    </button>
                `;

            }

            const toggleButton = pagination.querySelector(
                '.health-toggle-button'
            );

            if (toggleButton) {

                toggleButton.addEventListener('click', function () {

                    showAll = !showAll;

                    render();

                });

            }

        }

        // Fitur pencarian nama petugas.
        if (searchInput) {

            searchInput.addEventListener('input', function () {

                const keyword = this.value.trim().toLowerCase();

                filteredItems = allItems.filter(function (item) {

                    const name = item.dataset.name || '';

                    return name.includes(keyword);

                });

                showAll = false;

                render();

            });

        }

        render();

    }

    // Daftar petugas yang sudah diperiksa.
    setupHealthList(
        'examined-list',
        'examined-pagination',
        '[data-search="examined"]'
    );

    // Daftar petugas yang belum diperiksa.
    setupHealthList(
        'not-examined-list',
        'not-examined-pagination',
        '[data-search="not-examined"]'
    );

});
</script>
@endpush
