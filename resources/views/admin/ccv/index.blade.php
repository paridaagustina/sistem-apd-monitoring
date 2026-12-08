
@extends('layouts.app')

@section('title', 'Dashboard CCV - APDMONITOR')
@section('page-heading', 'CCV Monitoring')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA DEFAULT
    |--------------------------------------------------------------------------
    */

    $unitStats = $unitStats ?? [];
    $ulpList = $ulpList ?? [];
    $ulpRcStats = $ulpRcStats ?? [];
    $rcAnswerStats = $rcAnswerStats ?? [];
    $companyStats = $companyStats ?? [];
    $departmentStats = $departmentStats ?? [];

    $totalObservations = $totalObservations ?? 0;
    $totalToday = $totalToday ?? 0;
    $totalRC1 = $totalRC1 ?? 0;
    $totalRC2 = $totalRC2 ?? 0;
    $totalRC3 = $totalRC3 ?? 0;
    $totalUnitReports = $totalUnitReports ?? 0;
    $unitSudahMengisi = $unitSudahMengisi ?? 0;
    $unitBelumMengisi = $unitBelumMengisi ?? 0;
    $totalTerkendali = $totalTerkendali ?? 0;
    $totalTidakTerkendali = $totalTidakTerkendali ?? 0;

    $totalJawaban = $totalTerkendali + $totalTidakTerkendali;

    $companyColors = [
        '#2563eb', '#10b981', '#f59e0b',
        '#8b5cf6', '#ef4444', '#0f9488',
    ];

    $departmentColors = [
        '#2563eb', '#10b981', '#f59e0b',
        '#8b5cf6', '#ef4444', '#0f9488',
        '#ec4899', '#64748b', '#a855f7', '#0891b2',
    ];

    /*
    |--------------------------------------------------------------------------
    | DONUT SEBARAN UNIT
    |--------------------------------------------------------------------------
    */

    $unitGradientParts = [];
    $unitOffset = 0;

    foreach ($unitStats as $unit) {
        $unitTotal = (int) ($unit['total'] ?? 0);

        if ($totalUnitReports > 0 && $unitTotal > 0) {
            $percentage = ($unitTotal / $totalUnitReports) * 100;
            $nextOffset = $unitOffset + $percentage;

            $unitGradientParts[] =
                ($unit['color'] ?? '#2563eb') .
                " {$unitOffset}% {$nextOffset}%";

            $unitOffset = $nextOffset;
        }
    }

    $unitDonutStyle = count($unitGradientParts)
        ? 'conic-gradient(' . implode(', ', $unitGradientParts) . ')'
        : 'conic-gradient(#e2e8f0 0% 100%)';

    /*
    |--------------------------------------------------------------------------
    | DONUT PERUSAHAAN
    |--------------------------------------------------------------------------
    */

    $companyTotal = collect($companyStats)->sum('total');
    $companyGradientParts = [];
    $companyOffset = 0;

    foreach ($companyStats as $index => $company) {
        $count = (int) ($company['total'] ?? 0);

        if ($companyTotal > 0 && $count > 0) {
            $percentage = ($count / $companyTotal) * 100;
            $nextOffset = $companyOffset + $percentage;

            $companyGradientParts[] =
                $companyColors[$index % count($companyColors)] .
                " {$companyOffset}% {$nextOffset}%";

            $companyOffset = $nextOffset;
        }
    }

    $companyDonutStyle = count($companyGradientParts)
        ? 'conic-gradient(' . implode(', ', $companyGradientParts) . ')'
        : 'conic-gradient(#e2e8f0 0% 100%)';

    /*
    |--------------------------------------------------------------------------
    | DONUT BAGIAN PEKERJAAN
    |--------------------------------------------------------------------------
    */

    $departmentTotal = collect($departmentStats)->sum('total');
    $departmentGradientParts = [];
    $departmentOffset = 0;

    foreach ($departmentStats as $index => $department) {
        $count = (int) ($department['total'] ?? 0);

        if ($departmentTotal > 0 && $count > 0) {
            $percentage = ($count / $departmentTotal) * 100;
            $nextOffset = $departmentOffset + $percentage;

            $departmentGradientParts[] =
                $departmentColors[$index % count($departmentColors)] .
                " {$departmentOffset}% {$nextOffset}%";

            $departmentOffset = $nextOffset;
        }
    }

    $departmentDonutStyle = count($departmentGradientParts)
        ? 'conic-gradient(' . implode(', ', $departmentGradientParts) . ')'
        : 'conic-gradient(#e2e8f0 0% 100%)';

    /*
    |--------------------------------------------------------------------------
    | STATUS PENGISIAN ULP
    |--------------------------------------------------------------------------
    */

    $totalUlp = count($ulpList);

    $persenSudahMengisi = $totalUlp > 0
        ? round(($unitSudahMengisi / $totalUlp) * 100, 1)
        : 0;

    $persenBelumMengisi = $totalUlp > 0
        ? round(($unitBelumMengisi / $totalUlp) * 100, 1)
        : 0;

    $donutSudahMengisi = "conic-gradient(
        #10b981 0% {$persenSudahMengisi}%,
        #e2e8f0 {$persenSudahMengisi}% 100%
    )";

    $donutBelumMengisi = "conic-gradient(
        #ef4444 0% {$persenBelumMengisi}%,
        #e2e8f0 {$persenBelumMengisi}% 100%
    )";

    /*
    |--------------------------------------------------------------------------
    | NILAI MAKSIMUM GRAFIK ULP
    |--------------------------------------------------------------------------
    */

    $maxTidakTerkendali = collect($ulpRcStats)
        ->max('tidak_terkendali') ?: 1;

    $maxTerkendali = collect($ulpRcStats)
        ->max('terkendali') ?: 1;
@endphp

<style>
    .ccv-page {
        width: 100%;
        color: #17345c;
    }

    .ccv-page * {
        box-sizing: border-box;
    }

    /* BANNER */

    .ccv-banner {
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        min-height: 205px;
        padding: 34px 35px;
        margin-bottom: 23px;
        overflow: hidden;
        background: linear-gradient(115deg, #163f73, #1f65b5 55%, #3188e8);
        border-radius: 18px;
        box-shadow: 0 10px 25px rgba(30, 91, 165, .16);
    }

    .ccv-banner::before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        right: 80px;
        top: -130px;
        border: 22px solid rgba(255,255,255,.07);
        background: rgba(255,255,255,.035);
        border-radius: 50%;
    }

    .ccv-banner::after {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        right: 360px;
        bottom: -145px;
        background: rgba(255,255,255,.07);
        border-radius: 50%;
    }

    .ccv-banner-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
    }

    .ccv-banner-icon {
        width: 58px;
        height: 58px;
        min-width: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: rgba(255,255,255,.15);
        color: #fff;
        font-size: 29px;
    }

    .ccv-banner-text h2 {
        margin: 0 0 7px;
        color: #fff;
        font-size: 23px;
        font-weight: 800;
    }

    .ccv-banner-text p {
        max-width: 650px;
        margin: 0;
        color: rgba(255,255,255,.88);
        font-size: 12px;
        line-height: 1.7;
    }

    .ccv-banner-label {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 11px 15px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 10px;
        background: rgba(255,255,255,.13);
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* PANEL */

    .ccv-panel,
    .ccv-chart-card {
        padding: 22px;
        margin-bottom: 22px;
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(30,64,110,.035);
    }

    .ccv-panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .ccv-panel-heading h3,
    .ccv-chart-heading h3 {
        margin: 0 0 6px;
        color: #17345c;
        font-size: 16px;
        font-weight: 800;
    }

    .ccv-panel-heading p,
    .ccv-chart-heading p {
        margin: 0;
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.6;
    }

    .ccv-chart-heading {
        margin-bottom: 22px;
    }

    /* FILTER */

    .ccv-filter {
        display: flex;
        align-items: end;
        gap: 12px;
        flex-wrap: wrap;
        padding: 17px;
        margin-bottom: 20px;
        background: #f8fafc;
        border: 1px solid #e7edf5;
        border-radius: 12px;
    }

    .ccv-filter-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .ccv-filter-group label {
        color: #475569;
        font-size: 11px;
        font-weight: 800;
    }

    .ccv-filter-group input {
        min-width: 170px;
        padding: 10px 12px;
        border: 1px solid #dbe3ed;
        border-radius: 8px;
        color: #17345c;
        background: #fff;
        font-size: 12px;
    }

    .ccv-filter-btn,
    .ccv-reset-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        padding: 9px 15px;
        border: 0;
        border-radius: 8px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .ccv-filter-btn {
        background: #2563eb;
        color: #fff;
    }

    .ccv-filter-btn:hover {
        background: #1d4ed8;
    }

    .ccv-reset-btn {
        background: #e2e8f0;
        color: #475569;
    }

    .ccv-reset-btn:hover {
        background: #cbd5e1;
    }

    /* STATISTIK */

    .ccv-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 23px;
    }

    .ccv-stat {
        min-width: 0;
        padding: 19px;
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(30,64,110,.035);
        transition: .2s ease;
    }

    .ccv-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(30,64,110,.07);
    }

    .ccv-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
    }

    .ccv-stat small {
        color: #8291a8;
        font-size: 10px;
        font-weight: 700;
        line-height: 1.5;
    }

    .ccv-stat-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 20px;
    }

    .ccv-stat h3 {
        margin: 0;
        color: #17345c;
        font-size: 27px;
        font-weight: 800;
    }

    .blue-bg { background: #eaf1ff; color: #2563eb; }
    .green-bg { background: #e7f9ef; color: #059669; }
    .orange-bg { background: #fff4e5; color: #d97706; }
    .purple-bg { background: #f2eaff; color: #7c3aed; }
    .teal-bg { background: #e0f7f5; color: #0f9488; }
    .red-bg { background: #fff0f0; color: #dc2626; }

    /* GRID UNIT */

    .unit-dashboard-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        align-items: stretch;
    }

    .unit-dashboard-card {
        min-width: 0;
        padding: 20px;
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 14px;
    }

    .unit-dashboard-title {
        margin: 0 0 6px;
        color: #17345c;
        font-size: 14px;
        font-weight: 800;
    }

    .unit-dashboard-description {
        min-height: 32px;
        margin: 0 0 20px;
        color: #94a3b8;
        font-size: 10px;
        line-height: 1.6;
    }

    .unit-donut-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 18px;
    }

    .unit-donut {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 175px;
        height: 175px;
        flex: 0 0 175px;
        border-radius: 50%;
    }

    .unit-donut::before {
        content: "";
        position: absolute;
        width: 115px;
        height: 115px;
        background: #fff;
        border-radius: 50%;
    }

    .donut-center {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .donut-center strong {
        color: #17345c;
        font-size: 26px;
        font-weight: 800;
        line-height: 1.2;
    }

    .donut-center span {
        margin-top: 5px;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 600;
    }

    .unit-donut-legend {
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: 100%;
    }

    .rc-legend-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        color: #64748b;
        font-size: 10px;
    }

    .rc-legend-label {
        display: flex;
        align-items: center;
        gap: 7px;
        min-width: 0;
    }

    .rc-legend-dot {
        width: 9px;
        height: 9px;
        min-width: 9px;
        border-radius: 50%;
    }

    .rc-legend-row strong {
        color: #17345c;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .unit-chart-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding-top: 13px;
        margin-top: 16px;
        border-top: 1px solid #edf1f6;
        color: #64748b;
        font-size: 10px;
    }

    .unit-chart-total strong {
        color: #17345c;
        font-size: 13px;
    }

    /* TOMBOL LIHAT SEMUA - DONUT ULP */

    .ulp-legend-item:nth-child(n+8) {
        display: none;
    }

    .ulp-legend.expanded .ulp-legend-item {
        display: flex;
    }

    /* GRID PERUSAHAAN DAN BAGIAN */

    .category-dashboard-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        align-items: stretch;
    }

    .category-dashboard-card {
        min-width: 0;
        padding: 20px;
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 14px;
    }

    .category-dashboard-title {
        margin: 0 0 6px;
        color: #17345c;
        font-size: 14px;
        font-weight: 800;
    }

    .category-dashboard-description {
        min-height: 32px;
        margin: 0 0 20px;
        color: #94a3b8;
        font-size: 10px;
        line-height: 1.6;
    }

    .category-donut-content {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 22px;
    }

    .category-donut {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 175px;
        height: 175px;
        min-width: 175px;
        flex: 0 0 175px;
        border-radius: 50%;
    }

    .category-donut::before {
        content: "";
        position: absolute;
        width: 115px;
        height: 115px;
        background: #fff;
        border-radius: 50%;
    }

    .category-donut-legend {
        display: flex;
        flex-direction: column;
        gap: 12px;
        width: 100%;
        min-width: 0;
    }

    .category-legend-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        color: #64748b;
        font-size: 10px;
    }

    .category-legend-label {
        display: flex;
        align-items: center;
        gap: 7px;
        min-width: 0;
    }

    .category-legend-label span:last-child {
        overflow-wrap: anywhere;
    }

    .category-legend-dot {
        width: 9px;
        height: 9px;
        min-width: 9px;
        border-radius: 50%;
    }

    .category-legend-row strong {
        color: #17345c;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* DIAGRAM RC */

    .rc-chart-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .rc-chart-card {
        min-width: 0;
        padding: 19px 15px;
        background: #f8fafc;
        border: 1px solid #edf1f7;
        border-radius: 14px;
    }

    .rc-chart-title {
        margin: 0 0 17px;
        color: #17345c;
        font-size: 14px;
        font-weight: 800;
        text-align: center;
    }

    .rc-chart-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 17px;
    }

    .rc-donut {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 155px;
        height: 155px;
        flex: 0 0 155px;
        border-radius: 50%;
    }

    .rc-donut::before {
        content: "";
        position: absolute;
        width: 101px;
        height: 101px;
        background: #f8fafc;
        border-radius: 50%;
    }

    .rc-donut .donut-center strong {
        font-size: 23px;
    }

    .rc-donut-legend {
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: 100%;
    }

    /* GRAFIK BATANG ULP */

    .ulp-bar-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    /*
       Tampilkan hanya 7 baris pertama.
       Baris selanjutnya akan muncul setelah tombol diklik.
    */

    .ulp-bar-list:not(.expanded) .ulp-bar-row:nth-child(n+8) {
        display: none;
    }

    .ulp-bar-row {
        display: grid;
        grid-template-columns: minmax(120px, 190px) minmax(80px, 1fr) 45px;
        align-items: center;
        gap: 12px;
    }

    .ulp-bar-name {
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .ulp-bar-track {
        width: 100%;
        height: 17px;
        overflow: hidden;
        background: #edf2f7;
        border-radius: 5px;
    }

    .ulp-bar-fill {
        height: 100%;
        min-width: 0;
        border-radius: 5px;
        transition: width .3s ease;
    }

    .status-green {
        background: linear-gradient(90deg, #059669, #34d399);
    }

    .status-red {
        background: linear-gradient(90deg, #dc2626, #f87171);
    }

    .ulp-bar-value {
        color: #17345c;
        font-size: 11px;
        font-weight: 800;
        text-align: right;
    }

    /* TOMBOL LIHAT SEMUA */

    .btn-toggle-ulp {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        margin-top: 15px;
        padding: 10px 14px;
        border: 1px solid #dbeafe;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all .2s ease;
    }

    .btn-toggle-ulp:hover {
        background: #dbeafe;
    }

    .btn-toggle-ulp .toggle-icon {
        display: inline-block;
        transition: transform .2s ease;
    }

    .btn-toggle-ulp.expanded .toggle-icon {
        transform: rotate(180deg);
    }

    /* TABEL */

    .ccv-heading-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .ccv-total-label {
        padding: 8px 12px;
        border-radius: 20px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .ccv-export-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 15px;
        border: 1px solid #059669;
        border-radius: 9px;
        background: #059669;
        color: #fff !important;
        text-decoration: none !important;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
        transition: .2s ease;
    }

    .ccv-export-btn:hover {
        background: #047857;
        border-color: #047857;
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(5,150,105,.18);
    }

    .ccv-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #edf1f6;
        border-radius: 10px;
    }

    .ccv-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
    }

    .ccv-table th {
        padding: 13px 14px;
        background: #f8fafc;
        color: #64748b;
        font-size: 10px;
        font-weight: 800;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #edf1f6;
    }

    .ccv-table td {
        padding: 13px 14px;
        color: #475569;
        font-size: 11px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .ccv-table tbody tr:last-child td {
        border-bottom: none;
    }

    .ccv-table tbody tr:hover {
        background: #f8fbff;
    }

    .worker-name {
        color: #17345c;
        font-weight: 800;
    }

    .risk-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .risk-rc1 { background: #eaf1ff; color: #2563eb; }
    .risk-rc2 { background: #fff4e5; color: #d97706; }
    .risk-rc3 { background: #e0f7f5; color: #0f9488; }
    .risk-other { background: #f1f5f9; color: #64748b; }

    .detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 12px;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 8px;
        text-decoration: none;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        transition: .2s ease;
    }

    .detail-btn:hover {
        background: #dbeafe;
        color: #1d4ed8;
        transform: translateY(-1px);
    }

    .empty-data,
    .chart-empty {
        padding: 30px;
        color: #94a3b8 !important;
        font-size: 12px;
        line-height: 1.6;
        text-align: center;
    }

    .pagination {
        margin-top: 18px;
    }

    /* RESPONSIVE */

    @media(max-width: 1100px) {
        .unit-dashboard-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .unit-dashboard-card:first-child {
            grid-column: 1 / -1;
        }

        .category-dashboard-grid {
            grid-template-columns: 1fr;
        }

        .rc-chart-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 850px) {
        .ccv-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ccv-banner {
            align-items: flex-start;
        }

        .rc-chart-grid {
            grid-template-columns: 1fr;
        }

        .rc-chart-content {
            flex-direction: row;
            justify-content: center;
            flex-wrap: wrap;
        }
    }

    @media(max-width: 650px) {
        .unit-dashboard-grid {
            grid-template-columns: 1fr;
        }

        .unit-dashboard-card:first-child {
            grid-column: auto;
        }

        .unit-donut-content {
            flex-direction: row;
            justify-content: center;
            flex-wrap: wrap;
        }

        .unit-donut-legend {
            flex: 1;
            min-width: 150px;
        }
    }

    @media(max-width: 600px) {
        .ccv-banner {
            flex-direction: column;
            padding: 18px;
        }

        .ccv-banner-content {
            align-items: flex-start;
            gap: 12px;
        }

        .ccv-banner-icon {
            width: 46px;
            height: 46px;
            min-width: 46px;
            font-size: 23px;
        }

        .ccv-banner-text h2 {
            font-size: 18px;
        }

        .ccv-banner-text p {
            font-size: 11px;
        }

        .ccv-banner-label {
            margin-left: 58px;
            font-size: 9px;
        }

        .ccv-stats {
            gap: 10px;
        }

        .ccv-stat {
            padding: 14px;
        }

        .ccv-stat h3 {
            font-size: 23px;
        }

        .ccv-stat-icon {
            width: 35px;
            height: 35px;
            min-width: 35px;
            font-size: 17px;
        }

        .ccv-panel,
        .ccv-chart-card {
            padding: 15px;
        }

        .ccv-filter {
            align-items: stretch;
            flex-direction: column;
        }

        .ccv-filter-group input {
            width: 100%;
        }

        .ccv-heading-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .category-donut-content {
            flex-direction: column;
        }

        .category-donut-legend {
            width: 100%;
        }

        .ulp-bar-row {
            grid-template-columns: 105px minmax(50px, 1fr) 30px;
            gap: 7px;
        }

        .ulp-bar-name,
        .ulp-bar-value {
            font-size: 9px;
        }

        .rc-chart-content {
            flex-direction: column;
        }

        .rc-donut-legend {
            max-width: none;
        }
    }

    @media(max-width: 360px) {
        .ccv-stats {
            grid-template-columns: 1fr;
        }

        .ccv-heading-actions {
            align-items: flex-start;
            flex-direction: column;
        }

        .unit-donut-content {
            flex-direction: column;
        }
    }
</style>

<div class="ccv-page">

    {{-- BANNER UTAMA --}}
    <div class="ccv-banner">
        <div class="ccv-banner-content">
            <div class="ccv-banner-icon">🛡️</div>

            <div class="ccv-banner-text">
                <h2>Dashboard Critical Control Verification</h2>
                <p>
                    Monitoring dan ringkasan hasil verifikasi
                    pengendalian risiko pekerjaan lapangan.
                </p>
            </div>
        </div>

        <div class="ccv-banner-label">
            ✓ CRITICAL CONTROL VERIFICATION
        </div>
    </div>

    {{-- FILTER TANGGAL --}}
    <div class="ccv-panel">
        <div class="ccv-panel-heading">
            <div>
                <h3>Filter Periode Laporan CCV</h3>
                <p>
                    Pilih rentang tanggal untuk memperbarui
                    seluruh data dashboard.
                </p>
            </div>
        </div>

        <form
            action="{{ route('admin.ccv.index') }}"
            method="GET"
            class="ccv-filter"
        >
            <div class="ccv-filter-group">
                <label for="tanggal_mulai">Tanggal Mulai</label>
                <input
                    type="date"
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    value="{{ request('tanggal_mulai') }}"
                >
            </div>

            <div class="ccv-filter-group">
                <label for="tanggal_akhir">Tanggal Akhir</label>
                <input
                    type="date"
                    id="tanggal_akhir"
                    name="tanggal_akhir"
                    value="{{ request('tanggal_akhir') }}"
                    min="{{ request('tanggal_mulai') }}"
                >
            </div>

            <button type="submit" class="ccv-filter-btn">
                Terapkan Filter
            </button>

            <a
                href="{{ route('admin.ccv.index') }}"
                class="ccv-reset-btn"
            >
                Reset
            </a>
        </form>
    </div>

    {{-- STATISTIK UTAMA --}}
    <div class="ccv-stats">

        <div class="ccv-stat">
            <div class="ccv-stat-top">
                <small>Total Laporan CCV</small>
                <div class="ccv-stat-icon blue-bg">▤</div>
            </div>
            <h3>{{ number_format($totalObservations) }}</h3>
        </div>

        <div class="ccv-stat">
            <div class="ccv-stat-top">
                <small>Laporan Hari Ini</small>
                <div class="ccv-stat-icon green-bg">▣</div>
            </div>
            <h3>{{ number_format($totalToday) }}</h3>
        </div>

        <div class="ccv-stat">
            <div class="ccv-stat-top">
                <small>Laporan Risiko RC1</small>
                <div class="ccv-stat-icon orange-bg">⚠</div>
            </div>
            <h3>{{ number_format($totalRC1) }}</h3>
        </div>

        <div class="ccv-stat">
            <div class="ccv-stat-top">
                <small>Laporan Risiko RC2</small>
                <div class="ccv-stat-icon purple-bg">◆</div>
            </div>
            <h3>{{ number_format($totalRC2) }}</h3>
        </div>

        <div class="ccv-stat">
            <div class="ccv-stat-top">
                <small>Laporan Risiko RC3</small>
                <div class="ccv-stat-icon teal-bg">⚡</div>
            </div>
            <h3>{{ number_format($totalRC3) }}</h3>
        </div>

        <div class="ccv-stat">
            <div class="ccv-stat-top">
                <small>Total Jawaban</small>
                <div class="ccv-stat-icon red-bg">✓</div>
            </div>
            <h3>{{ number_format($totalJawaban) }}</h3>
        </div>

    </div>

    {{-- DIAGRAM SEBARAN UNIT --}}
    <div class="ccv-chart-card">

        <div class="ccv-chart-heading">
            <h3>Sebaran Laporan Berdasarkan Unit</h3>
            <p>
                Persentase laporan dan status pengisian CCV setiap ULP.
            </p>
        </div>

        <div class="unit-dashboard-grid">

            {{-- SEBARAN LAPORAN --}}
            <div class="unit-dashboard-card">

                <h4 class="unit-dashboard-title">
                    Sebaran Laporan
                </h4>

                <p class="unit-dashboard-description">
                    Persentase jumlah laporan CCV dari setiap ULP.
                </p>

                <div class="unit-donut-content">

                    <div
                        class="unit-donut"
                        style="background: {{ $unitDonutStyle }};"
                    >
                        <div class="donut-center">
                            <strong>{{ number_format($totalUnitReports) }}</strong>
                            <span>Total Laporan</span>
                        </div>
                    </div>

                    <div class="unit-donut-legend ulp-legend" id="ulpLegend">

                        @forelse($unitStats as $unit)
                            <div class="rc-legend-row ulp-legend-item">

                                <div class="rc-legend-label">
                                    <span
                                        class="rc-legend-dot"
                                        style="background: {{ $unit['color'] ?? '#2563eb' }};"
                                    ></span>

                                    <span>{{ $unit['unit'] ?? '-' }}</span>
                                </div>

                                <strong>
                                    {{ number_format($unit['total'] ?? 0) }}
                                    ({{ $unit['percentage'] ?? 0 }}%)
                                </strong>

                            </div>
                        @empty
                            <div class="chart-empty">
                                Belum ada data laporan berdasarkan ULP.
                            </div>
                        @endforelse

                    </div>

                </div>

                @if(count($unitStats) > 7)
                    <button
                        type="button"
                        class="btn-toggle-ulp"
                        id="toggleUlpButton"
                        aria-expanded="false"
                        onclick="toggleUlpList()"
                    >
                        <span id="toggleUlpText">
                            Lihat Semua ({{ count($unitStats) }} ULP)
                        </span>
                        <span class="toggle-icon">▼</span>
                    </button>
                @endif

            </div>

            {{-- UNIT SUDAH MENGISI --}}
            <div class="unit-dashboard-card">

                <h4 class="unit-dashboard-title">
                    <span style="color:#10b981;">●</span>
                    Unit Sudah Mengisi
                </h4>

                <p class="unit-dashboard-description">
                    Persentase ULP yang sudah mengirim laporan CCV.
                </p>

                <div class="unit-donut-content">

                    <div
                        class="unit-donut"
                        style="background: {{ $donutSudahMengisi }};"
                    >
                        <div class="donut-center">
                            <strong>{{ number_format($unitSudahMengisi) }}</strong>
                            <span>ULP Mengisi</span>
                        </div>
                    </div>

                    <div class="unit-donut-legend">

                        <div class="rc-legend-row">
                            <div class="rc-legend-label">
                                <span class="rc-legend-dot" style="background:#10b981;"></span>
                                <span>Sudah Mengisi</span>
                            </div>

                            <strong>
                                {{ $unitSudahMengisi }}
                                ({{ $persenSudahMengisi }}%)
                            </strong>
                        </div>

                        <div class="rc-legend-row">
                            <div class="rc-legend-label">
                                <span class="rc-legend-dot" style="background:#e2e8f0;"></span>
                                <span>Belum Mengisi</span>
                            </div>

                            <strong>
                                {{ number_format($unitBelumMengisi) }}
                                ({{ $persenBelumMengisi }}%)
                            </strong>
                        </div>

                    </div>

                </div>

                <div class="unit-chart-total">
                    <span>Total ULP</span>
                    <strong>{{ number_format($totalUlp) }}</strong>
                </div>

            </div>

            {{-- UNIT BELUM MENGISI --}}
            <div class="unit-dashboard-card">

                <h4 class="unit-dashboard-title">
                    <span style="color:#ef4444;">●</span>
                    Unit Belum Mengisi
                </h4>

                <p class="unit-dashboard-description">
                    Persentase ULP yang belum mengirim laporan CCV.
                </p>

                <div class="unit-donut-content">

                    <div
                        class="unit-donut"
                        style="background: {{ $donutBelumMengisi }};"
                    >
                        <div class="donut-center">
                            <strong>{{ number_format($unitBelumMengisi) }}</strong>
                            <span>ULP Belum Mengisi</span>
                        </div>
                    </div>

                    <div class="unit-donut-legend">

                        <div class="rc-legend-row">
                            <div class="rc-legend-label">
                                <span class="rc-legend-dot" style="background:#ef4444;"></span>
                                <span>Belum Mengisi</span>
                            </div>

                            <strong>
                                {{ $unitBelumMengisi }}
                                ({{ $persenBelumMengisi }}%)
                            </strong>
                        </div>

                        <div class="rc-legend-row">
                            <div class="rc-legend-label">
                                <span class="rc-legend-dot" style="background:#e2e8f0;"></span>
                                <span>Sudah Mengisi</span>
                            </div>

                            <strong>{{ number_format($unitSudahMengisi) }}</strong>
                        </div>

                    </div>

                </div>

                <div class="unit-chart-total">
                    <span>Total ULP</span>
                    <strong>{{ number_format($totalUlp) }}</strong>
                </div>

            </div>

        </div>
    </div>

    {{-- DIAGRAM PERUSAHAAN DAN BAGIAN PEKERJAAN --}}
    <div class="ccv-chart-card">

        <div class="ccv-chart-heading">
            <h3>Statistik Berdasarkan Perusahaan dan Bagian Pekerjaan</h3>
            <p>
                Distribusi laporan CCV berdasarkan perusahaan
                dan bagian pekerjaan petugas.
            </p>
        </div>

        <div class="category-dashboard-grid">

            {{-- PERUSAHAAN --}}
            <div class="category-dashboard-card">

                <h4 class="category-dashboard-title">
                    Sebaran Laporan Berdasarkan Perusahaan
                </h4>

                <p class="category-dashboard-description">
                    Jumlah laporan CCV dari setiap perusahaan.
                </p>

                <div class="category-donut-content">

                    <div
                        class="category-donut"
                        style="background: {{ $companyDonutStyle }};"
                    >
                        <div class="donut-center">
                            <strong>{{ number_format($companyTotal) }}</strong>
                            <span>Total Laporan</span>
                        </div>
                    </div>

                    <div class="category-donut-legend">

                        @forelse($companyStats as $index => $company)

                            @php
                                $color = $companyColors[
                                    $index % count($companyColors)
                                ];

                                $companyCount = (int) ($company['total'] ?? 0);

                                $percentage = $companyTotal > 0
                                    ? round(($companyCount / $companyTotal) * 100, 1)
                                    : 0;
                            @endphp

                            <div class="category-legend-row">

                                <div class="category-legend-label">
                                    <span
                                        class="category-legend-dot"
                                        style="background: {{ $color }};"
                                    ></span>

                                    <span>{{ $company['label'] ?? '-' }}</span>
                                </div>

                                <strong>
                                    {{ number_format($companyCount) }}
                                    ({{ $percentage }}%)
                                </strong>

                            </div>

                        @empty
                            <div class="chart-empty">
                                Belum ada data perusahaan.
                            </div>
                        @endforelse

                    </div>
                </div>

                <div class="unit-chart-total">
                    <span>Total Laporan Perusahaan</span>
                    <strong>{{ number_format($companyTotal) }}</strong>
                </div>

            </div>

            {{-- BAGIAN PEKERJAAN --}}
            <div class="category-dashboard-card">

                <h4 class="category-dashboard-title">
                    Sebaran Laporan Berdasarkan Bagian Pekerjaan
                </h4>

                <p class="category-dashboard-description">
                    Jumlah laporan CCV berdasarkan bagian pekerjaan.
                </p>

                <div class="category-donut-content">

                    <div
                        class="category-donut"
                        style="background: {{ $departmentDonutStyle }};"
                    >
                        <div class="donut-center">
                            <strong>{{ number_format($departmentTotal) }}</strong>
                            <span>Total Laporan</span>
                        </div>
                    </div>

                    <div class="category-donut-legend">

                        @forelse($departmentStats as $index => $department)

                            @php
                                $color = $departmentColors[
                                    $index % count($departmentColors)
                                ];

                                $departmentCount = (int) ($department['total'] ?? 0);

                                $percentage = $departmentTotal > 0
                                    ? round(($departmentCount / $departmentTotal) * 100, 1)
                                    : 0;
                            @endphp

                            <div class="category-legend-row">

                                <div class="category-legend-label">
                                    <span
                                        class="category-legend-dot"
                                        style="background: {{ $color }};"
                                    ></span>

                                    <span>{{ $department['label'] ?? '-' }}</span>
                                </div>

                                <strong>
                                    {{ number_format($departmentCount) }}
                                    ({{ $percentage }}%)
                                </strong>

                            </div>

                        @empty
                            <div class="chart-empty">
                                Belum ada data bagian pekerjaan.
                            </div>
                        @endforelse

                    </div>
                </div>

                <div class="unit-chart-total">
                    <span>Total Laporan Bagian Pekerjaan</span>
                    <strong>{{ number_format($departmentTotal) }}</strong>
                </div>

            </div>

        </div>
    </div>

    {{-- STATUS SETIAP RISK CONTAINMENT --}}
    <div class="ccv-chart-card">

        <div class="ccv-chart-heading">
            <h3>Persentase Status Setiap Risk Containment</h3>
            <p>
                Perbandingan status terkendali dan tidak terkendali
                untuk setiap kategori risiko.
            </p>
        </div>

        <div class="rc-chart-grid">

            @foreach(['RC1', 'RC2', 'RC3'] as $rc)

                @php
                    $stats = $rcAnswerStats[$rc] ?? [
                        'terkendali' => 0,
                        'tidak_terkendali' => 0,
                        'total' => 0,
                        'persen_terkendali' => 0,
                        'persen_tidak_terkendali' => 0,
                    ];

                    $persenTerkendali = (float) ($stats['persen_terkendali'] ?? 0);

                    $donutStyle = ($stats['total'] ?? 0) > 0
                        ? "conic-gradient(
                            #16a34a 0% {$persenTerkendali}%,
                            #ef4444 {$persenTerkendali}% 100%
                        )"
                        : 'conic-gradient(#e2e8f0 0% 100%)';
                @endphp

                <div class="rc-chart-card">

                    <h4 class="rc-chart-title">{{ $rc }}</h4>

                    <div class="rc-chart-content">

                        <div class="rc-donut" style="background: {{ $donutStyle }};">
                            <div class="donut-center">
                                <strong>{{ number_format($stats['total'] ?? 0) }}</strong>
                                <span>Total Jawaban RC</span>
                            </div>
                        </div>

                        <div class="rc-donut-legend">

                            <div class="rc-legend-row">
                                <div class="rc-legend-label">
                                    <span class="rc-legend-dot" style="background:#16a34a;"></span>
                                    <span>Terkendali</span>
                                </div>

                                <strong>
                                    {{ number_format($stats['terkendali'] ?? 0) }}
                                    ({{ $stats['persen_terkendali'] ?? 0 }}%)
                                </strong>
                            </div>

                            <div class="rc-legend-row">
                                <div class="rc-legend-label">
                                    <span class="rc-legend-dot" style="background:#ef4444;"></span>
                                    <span>Tidak Terkendali</span>
                                </div>

                                <strong>
                                    {{ number_format($stats['tidak_terkendali'] ?? 0) }}
                                    ({{ $stats['persen_tidak_terkendali'] ?? 0 }}%)
                                </strong>
                            </div>

                        </div>
                    </div>
                </div>

            @endforeach

        </div>
    </div>

    {{-- RC TIDAK TERKENDALI BERDASARKAN ULP --}}
    <div class="ccv-chart-card">

        <div class="ccv-chart-heading">
            <h3>Jumlah RC Tidak Terkendali Berdasarkan ULP</h3>
            <p>
                Jumlah jawaban RC dengan status tidak terkendali
                pada setiap ULP.
            </p>
        </div>

        <div class="ulp-bar-list" id="ulpTidakTerkendaliList">

            @forelse($ulpRcStats as $item)

                @php
                    $jumlahTidakTerkendali = (int) ($item['tidak_terkendali'] ?? 0);

                    $persenBarTidakTerkendali = $maxTidakTerkendali > 0
                        ? ($jumlahTidakTerkendali / $maxTidakTerkendali) * 100
                        : 0;
                @endphp

                <div class="ulp-bar-row">

                    <div class="ulp-bar-name">
                        {{ $item['unit'] ?? '-' }}
                    </div>

                    <div class="ulp-bar-track">
                        <div
                            class="ulp-bar-fill status-red"
                            style="width: {{ $persenBarTidakTerkendali }}%;"
                        ></div>
                    </div>

                    <div class="ulp-bar-value">
                        {{ number_format($jumlahTidakTerkendali) }}
                    </div>

                </div>

            @empty
                <div class="chart-empty">
                    Belum ada data RC berdasarkan ULP.
                </div>
            @endforelse

        </div>

        @if(count($ulpRcStats) > 7)
            <button
                type="button"
                class="btn-toggle-ulp"
                id="toggleTidakTerkendaliButton"
                aria-expanded="false"
                onclick="toggleBarList(
                    'ulpTidakTerkendaliList',
                    'toggleTidakTerkendaliButton',
                    'toggleTidakTerkendaliText',
                    {{ count($ulpRcStats) }}
                )"
            >
                <span id="toggleTidakTerkendaliText">
                    Lihat Semua ({{ count($ulpRcStats) }} ULP)
                </span>
                <span class="toggle-icon">▼</span>
            </button>
        @endif

    </div>

    {{-- RC TERKENDALI BERDASARKAN ULP --}}
    <div class="ccv-chart-card">

        <div class="ccv-chart-heading">
            <h3>Jumlah RC Terkendali Berdasarkan ULP</h3>
            <p>
                Jumlah jawaban RC dengan status terkendali
                pada setiap ULP.
            </p>
        </div>

        <div class="ulp-bar-list" id="ulpTerkendaliList">

            @forelse($ulpRcStats as $item)

                @php
                    $jumlahTerkendali = (int) ($item['terkendali'] ?? 0);

                    $persenBarTerkendali = $maxTerkendali > 0
                        ? ($jumlahTerkendali / $maxTerkendali) * 100
                        : 0;
                @endphp

                <div class="ulp-bar-row">

                    <div class="ulp-bar-name">
                        {{ $item['unit'] ?? '-' }}
                    </div>

                    <div class="ulp-bar-track">
                        <div
                            class="ulp-bar-fill status-green"
                            style="width: {{ $persenBarTerkendali }}%;"
                        ></div>
                    </div>

                    <div class="ulp-bar-value">
                        {{ number_format($jumlahTerkendali) }}
                    </div>

                </div>

            @empty
                <div class="chart-empty">
                    Belum ada data RC berdasarkan ULP.
                </div>
            @endforelse

        </div>

        @if(count($ulpRcStats) > 7)
            <button
                type="button"
                class="btn-toggle-ulp"
                id="toggleTerkendaliButton"
                aria-expanded="false"
                onclick="toggleBarList(
                    'ulpTerkendaliList',
                    'toggleTerkendaliButton',
                    'toggleTerkendaliText',
                    {{ count($ulpRcStats) }}
                )"
            >
                <span id="toggleTerkendaliText">
                    Lihat Semua ({{ count($ulpRcStats) }} ULP)
                </span>
                <span class="toggle-icon">▼</span>
            </button>
        @endif

    </div>

    {{-- TABEL LAPORAN CCV --}}
    <div class="ccv-panel">

        <div class="ccv-panel-heading">

            <div>
                <h3>Data Laporan CCV</h3>
                <p>
                    Kelola dan pantau hasil verifikasi pengendalian risiko.
                </p>
            </div>

            <div class="ccv-heading-actions">

                <span class="ccv-total-label">
                    {{ number_format($observations->total()) }}
                    Total Laporan
                </span>

                <a
                    href="{{ route('admin.ccv.export', request()->query()) }}"
                    class="ccv-export-btn"
                    title="Unduh laporan CCV sesuai filter tanggal"
                >
                    <span>📊</span>
                    <span>Export Excel</span>
                </a>

            </div>
        </div>

        <div class="ccv-table-wrap">

            <table class="ccv-table">

                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NAMA PENGAMAT</th>
                        <th>PERUSAHAAN</th>
                        <th>LOKASI PEKERJAAN</th>
                        <th>RISIKO</th>
                        <th>TANGGAL</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($observations as $observation)

                        @php
                            $riskCode = strtoupper(
                                trim((string) ($observation->risk_code ?? ''))
                            );

                            $riskClass = match ($riskCode) {
                                'RC1' => 'risk-rc1',
                                'RC2' => 'risk-rc2',
                                'RC3' => 'risk-rc3',
                                default => 'risk-other',
                            };
                        @endphp

                        <tr>

                            <td>
                                {{ $loop->iteration + (($observations->currentPage() - 1) * $observations->perPage()) }}
                            </td>

                            <td>
                                <span class="worker-name">
                                    {{ $observation->observer_name ?: '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $observation->company ?: '-' }}
                            </td>

                            <td>
                                {{ $observation->work_location ?: '-' }}
                            </td>

                            <td>
                                <span class="risk-badge {{ $riskClass }}">
                                    {{ $riskCode ?: '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $observation->submitted_at
                                    ? $observation->submitted_at->format('d/m/Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.ccv.show', $observation->id) }}"
                                    class="detail-btn"
                                >
                                    👁 Lihat Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty-data">
                                Belum ada laporan CCV yang masuk.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <div class="pagination">
            {{ $observations->appends(request()->query())->links() }}
        </div>

    </div>

</div>

<script>
    /*
    |--------------------------------------------------------------------------
    | TOGGLE SEBARAN LAPORAN ULP
    |--------------------------------------------------------------------------
    */

    function toggleUlpList() {
        const legend = document.getElementById('ulpLegend');
        const button = document.getElementById('toggleUlpButton');
        const buttonText = document.getElementById('toggleUlpText');

        if (!legend || !button || !buttonText) {
            return;
        }

        const expanded = legend.classList.toggle('expanded');

        button.classList.toggle('expanded', expanded);
        button.setAttribute('aria-expanded', expanded ? 'true' : 'false');

        buttonText.textContent = expanded
            ? 'Tampilkan Lebih Sedikit'
            : 'Lihat Semua ({{ count($unitStats) }} ULP)';
    }

    /*
    |--------------------------------------------------------------------------
    | TOGGLE GRAFIK BATANG ULP
    |--------------------------------------------------------------------------
    | Fungsi ini digunakan secara terpisah untuk grafik terkendali
    | dan tidak terkendali.
    */

    function toggleBarList(listId, buttonId, textId, total) {
        const list = document.getElementById(listId);
        const button = document.getElementById(buttonId);
        const buttonText = document.getElementById(textId);

        if (!list || !button || !buttonText) {
            return;
        }

        const expanded = list.classList.toggle('expanded');

        button.classList.toggle('expanded', expanded);
        button.setAttribute('aria-expanded', expanded ? 'true' : 'false');

        buttonText.textContent = expanded
            ? 'Tampilkan Lebih Sedikit'
            : 'Lihat Semua (' + total + ' ULP)';
    }
</script>

@endsection
