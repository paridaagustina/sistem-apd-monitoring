
@extends('layouts.app')

@section('title', 'Dashboard CCV - APDMONITOR')
@section('page-heading', 'CCV Monitoring')

@section('content')

@php
<<<<<<< HEAD
    $totalJawaban = $totalYa + $totalTidak;

    // Membuat bagian diagram berdasarkan persentase unit.
=======
>>>>>>> 4230ebf (Update project APDMONITOR diagram)
    $unitGradientParts = [];
    $unitOffset = 0;

    foreach ($unitStats as $unit) {
        if ($totalUnitReports > 0) {
            $unitPercentage = ($unit['total'] / $totalUnitReports) * 100;
            $nextOffset = $unitOffset + $unitPercentage;

<<<<<<< HEAD
            $unitGradientParts[] = $unit['color'] . ' ' .
                $unitOffset . '% ' . $nextOffset . '%';
=======
            $unitGradientParts[] = $unit['color'] . ' '
                . $unitOffset . '% ' . $nextOffset . '%';
>>>>>>> 4230ebf (Update project APDMONITOR diagram)

            $unitOffset = $nextOffset;
        }
    }

    $unitDonutStyle = count($unitGradientParts) > 0
        ? 'conic-gradient(' . implode(', ', $unitGradientParts) . ')'
        : 'conic-gradient(#e2e8f0 0% 100%)';

<<<<<<< HEAD
    // Persentase jawaban keseluruhan.
    $persenYa = $totalJawaban > 0
        ? round(($totalYa / $totalJawaban) * 100, 1)
        : 0;

    $persenTidak = $totalJawaban > 0
        ? round(($totalTidak / $totalJawaban) * 100, 1)
        : 0;
=======
    $totalJawaban = $totalTerkendali + $totalTidakTerkendali;
>>>>>>> 4230ebf (Update project APDMONITOR diagram)
@endphp

<style>
    .ccv-page {
        width: 100%;
        color: #17345c;
    }

    .ccv-page * {
        box-sizing: border-box;
    }

    /* =========================
       BANNER UTAMA
    ========================= */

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
        background: linear-gradient(115deg, #163f73 0%, #1f65b5 55%, #3188e8 100%);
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
        border: 22px solid rgba(255, 255, 255, .07);
        background: rgba(255, 255, 255, .035);
        border-radius: 50%;
    }

    .ccv-banner::after {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        right: 360px;
        bottom: -145px;
        background: rgba(255, 255, 255, .07);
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
        background: rgba(255, 255, 255, .15);
        color: #fff;
        font-size: 29px;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .18);
    }

    .ccv-banner-text h2 {
        margin: 0 0 7px;
        color: #fff;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .ccv-banner-text p {
        margin: 0;
        color: rgba(255, 255, 255, .88);
        font-size: 12px;
        line-height: 1.7;
        max-width: 650px;
    }

    .ccv-banner-label {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 11px 15px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, .25);
        background: rgba(255, 255, 255, .13);
        color: #fff;
        backdrop-filter: blur(5px);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* =========================
       STATISTIK
    ========================= */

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
        box-shadow: 0 4px 15px rgba(30, 64, 110, .035);
        transition: .2s ease;
    }

    .ccv-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(30, 64, 110, .07);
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

    .blue-bg {
        background: #eaf1ff;
        color: #2563eb;
    }

    .green-bg {
        background: #e7f9ef;
        color: #059669;
    }

    .orange-bg {
        background: #fff4e5;
        color: #d97706;
    }

    .purple-bg {
        background: #f2eaff;
        color: #7c3aed;
    }

    .teal-bg {
        background: #e0f7f5;
        color: #0f9488;
    }

    .red-bg {
        background: #fff0f0;
        color: #dc2626;
    }

<<<<<<< HEAD
=======
    /* =====================================
   3 DIAGRAM SEBARAN UNIT
===================================== */

.unit-dashboard-grid {
    display: grid;
    grid-template-columns: 1.15fr 1fr 1fr;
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
    margin: 0 0 5px;
    color: #17345c;
    font-size: 14px;
    font-weight: 800;
}

.unit-dashboard-description {
    margin: 0 0 20px;
    color: #94a3b8;
    font-size: 10px;
    line-height: 1.6;
}

.unit-donut-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
}

.unit-donut-content .donut-chart {
    width: 170px;
    height: 170px;
    flex-basis: 170px;
}

.unit-donut-content .donut-chart::before {
    width: 112px;
    height: 112px;
}

.unit-donut-content .donut-center strong {
    font-size: 25px;
}

.unit-donut-content .donut-legend {
    width: 100%;
    min-width: 0;
    gap: 10px;
}

.unit-bar-list {
    display: flex;
    flex-direction: column;
    gap: 17px;
}

.unit-bar-item {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.unit-bar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
}

.unit-bar-name {
    color: #475569;
    font-size: 10px;
    font-weight: 700;
}

.unit-bar-count {
    color: #17345c;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.unit-bar-track {
    width: 100%;
    height: 11px;
    overflow: hidden;
    background: #edf2f7;
    border-radius: 20px;
}

.unit-bar-fill {
    height: 100%;
    min-width: 0;
    border-radius: 20px;
    transition: width .3s ease;
}

.unit-bar-fill.filled {
    background: linear-gradient(90deg, #059669, #34d399);
}

.unit-bar-fill.unfilled {
    background: linear-gradient(90deg, #dc2626, #f87171);
}

.unit-chart-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    padding-top: 14px;
    margin-top: 18px;
    border-top: 1px solid #edf1f6;
    color: #64748b;
    font-size: 10px;
}

.unit-chart-total strong {
    color: #17345c;
    font-size: 14px;
}

@media(max-width: 1100px) {
    .unit-dashboard-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .unit-dashboard-card:first-child {
        grid-column: 1 / -1;
    }

    .unit-donut-content {
        flex-direction: row;
        justify-content: center;
        align-items: center;
    }

    .unit-donut-content .donut-legend {
        flex: 1;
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
        flex-direction: column;
    }
}
>>>>>>> 4230ebf (Update project APDMONITOR diagram)
    /* =========================
       PANEL
    ========================= */

    .ccv-panel {
        padding: 22px;
        margin-bottom: 22px;
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(30, 64, 110, .035);
    }

    .ccv-panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .ccv-panel-heading h3 {
        margin: 0 0 5px;
        color: #17345c;
        font-size: 16px;
        font-weight: 800;
    }

    .ccv-panel-heading p {
        margin: 0;
        color: #94a3b8;
        font-size: 11px;
    }

    .ccv-panel-heading span {
        color: #2563eb;
        font-size: 10px;
        font-weight: 700;
    }

    .ccv-total-label {
        padding: 8px 12px;
        border-radius: 20px;
        background: #eff6ff;
        color: #2563eb !important;
        font-size: 10px !important;
        font-weight: 800;
        white-space: nowrap;
    }

    /* =========================
       TOMBOL EXPORT EXCEL
    ========================= */

    .ccv-heading-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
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
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(5, 150, 105, .18);
    }

    /* =========================
       DIAGRAM DONUT UNIT
    ========================= */

    .ccv-chart-card {
        padding: 23px;
        margin-bottom: 22px;
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(30, 64, 110, .035);
    }

    .ccv-chart-heading {
        margin-bottom: 22px;
    }

    .ccv-chart-heading h3 {
        margin: 0 0 6px;
        color: #17345c;
        font-size: 16px;
        font-weight: 800;
    }

    .ccv-chart-heading p {
        margin: 0;
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.6;
    }

    .unit-chart-layout {
        display: flex;
        align-items: center;
        gap: 45px;
        flex-wrap: wrap;
    }

    .donut-chart {
        width: 200px;
        height: 200px;
        flex: 0 0 200px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    .donut-chart::before {
        content: "";
        position: absolute;
        width: 132px;
        height: 132px;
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
        font-size: 29px;
        font-weight: 800;
        line-height: 1.2;
    }

    .donut-center span {
        margin-top: 5px;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 600;
    }

    .donut-legend {
        display: flex;
        flex-direction: column;
        gap: 13px;
        flex: 1;
        min-width: 220px;
    }

    .donut-legend-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: #475569;
        font-size: 12px;
        line-height: 1.5;
    }

    .donut-dot {
        width: 11px;
        height: 11px;
        min-width: 11px;
        margin-top: 4px;
        border-radius: 50%;
    }

    .donut-legend-item strong {
        display: block;
        margin-top: 2px;
        color: #17345c;
        font-size: 11px;
        font-weight: 800;
    }

    .chart-empty {
        color: #94a3b8;
        font-size: 12px;
        line-height: 1.6;
    }
<<<<<<< HEAD

    /* =========================
       DIAGRAM DONUT RC
    ========================= */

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
        width: 155px;
        height: 155px;
        flex: 0 0 155px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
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

    .rc-legend-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        color: #64748b;
        font-size: 11px;
    }

    .rc-legend-label {
        display: flex;
        align-items: center;
        gap: 7px;
    }

=======
/* FILTER TANGGAL */
.ccv-filter {
    display: flex;
    align-items: end;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 20px;
    padding: 17px;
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

.ccv-reset-btn {
    background: #e2e8f0;
    color: #475569;
}

/* RINGKASAN UNIT */
.unit-summary-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
    margin-top: 20px;
}

.unit-summary-card {
    padding: 18px;
    border-radius: 12px;
    border: 1px solid #e7edf5;
    background: #fff;
}

.unit-summary-card span {
    display: block;
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
}

.unit-summary-card strong {
    display: block;
    margin-top: 8px;
    font-size: 27px;
    font-weight: 800;
}

.unit-summary-card.done strong {
    color: #059669;
}

.unit-summary-card.pending strong {
    color: #dc2626;
}

/* GRAFIK BATANG PER ULP */
.ulp-bar-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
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
}

.ulp-bar-value {
    color: #17345c;
    font-size: 11px;
    font-weight: 800;
    text-align: right;
}

.status-green {
    background: #16a34a;
}

.status-red {
    background: #ef4444;
}

@media(max-width: 600px) {
    .unit-summary-grid {
        grid-template-columns: 1fr;
    }

    .ulp-bar-row {
        grid-template-columns: 105px minmax(50px, 1fr) 30px;
        gap: 7px;
    }

    .ulp-bar-name,
    .ulp-bar-value {
        font-size: 9px;
    }

    .ccv-filter {
        align-items: stretch;
        flex-direction: column;
    }

    .ccv-filter-group input {
        width: 100%;
    }
}
    /* =========================
       DIAGRAM DONUT RC
    ========================= */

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
        width: 155px;
        height: 155px;
        flex: 0 0 155px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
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

    .rc-legend-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        color: #64748b;
        font-size: 11px;
    }

    .rc-legend-label {
        display: flex;
        align-items: center;
        gap: 7px;
    }

>>>>>>> 4230ebf (Update project APDMONITOR diagram)
    .rc-legend-row strong {
        color: #17345c;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .rc-legend-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
    }

    /* =========================
       TABEL
    ========================= */

    .ccv-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #edf1f6;
        border-radius: 10px;
    }

    .ccv-table {
        width: 100%;
        min-width: 700px;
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

    .risk-rc1 {
        background: #eaf1ff;
        color: #2563eb;
    }

    .risk-rc2 {
        background: #fff4e5;
        color: #d97706;
    }

    .risk-rc3 {
        background: #e0f7f5;
        color: #0f9488;
    }

    .risk-other {
        background: #f1f5f9;
        color: #64748b;
    }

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

    .empty-data {
        padding: 35px !important;
        text-align: center;
        color: #94a3b8 !important;
    }

    .pagination {
        margin-top: 18px;
    }

    /* =====================================
   GRID 3 DIAGRAM DONAT ULP
===================================== */

.unit-dashboard-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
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

.unit-donut .donut-center {
    z-index: 1;
    position: relative;
}

.unit-donut .donut-center strong {
    font-size: 26px;
}

.unit-donut-legend {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.unit-donut-legend .rc-legend-row {
    font-size: 10px;
}

.unit-donut-legend .rc-legend-row strong {
    font-size: 11px;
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

@media(max-width: 1100px) {
    .unit-dashboard-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 650px) {
    .unit-dashboard-grid {
        grid-template-columns: 1fr;
    }
}

    /* =========================
       RESPONSIVE
    ========================= */

    @media(max-width: 1100px) {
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

        .unit-chart-layout {
            justify-content: center;
            gap: 22px;
        }

        .donut-chart {
            width: 175px;
            height: 175px;
            flex-basis: 175px;
        }

        .donut-chart::before {
            width: 115px;
            height: 115px;
        }

        .donut-legend {
            width: 100%;
            min-width: 0;
        }

        .rc-chart-content {
            flex-direction: column;
        }

        .rc-donut-legend {
            max-width: none;
        }

        .ccv-heading-actions {
            width: 100%;
            justify-content: flex-start;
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
    }
</style>

<div class="ccv-page">

    {{-- =========================
         BANNER UTAMA
    ========================== --}}
    <div class="ccv-banner">

        <div class="ccv-banner-content">

            <div class="ccv-banner-icon">
                🛡️
            </div>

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

<<<<<<< HEAD
=======
    <div class="ccv-panel-heading">
        <div>
            <h3>Filter Periode Laporan CCV</h3>
            <p>Pilih rentang tanggal untuk memperbarui seluruh data dashboard.</p>
        </div>
    </div>

    <form action="{{ route('admin.ccv.index') }}" method="GET" class="ccv-filter">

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
            >
        </div>

        <button type="submit" class="ccv-filter-btn">
            Terapkan Filter
        </button>

        <a href="{{ route('admin.ccv.index') }}" class="ccv-reset-btn">
            Reset
        </a>

    </form>

</div>
>>>>>>> 4230ebf (Update project APDMONITOR diagram)
    {{-- =========================
         STATISTIK
    ========================== --}}
    <div class="ccv-stats">

        <div class="ccv-stat">
            <div class="ccv-stat-top">
                <small>Total Laporan CCV</small>
                <div class="ccv-stat-icon blue-bg">▤</div>
            </div>
            <h3>{{ $totalObservations }}</h3>
        </div>

        <div class="ccv-stat">
            <div class="ccv-stat-top">
                <small>Laporan Hari Ini</small>
                <div class="ccv-stat-icon green-bg">▣</div>
            </div>
            <h3>{{ $totalToday }}</h3>
        </div>

        <div class="ccv-stat">
            <div class="ccv-stat-top">
                <small>Laporan Risiko RC1</small>
                <div class="ccv-stat-icon orange-bg">⚠</div>
            </div>
            <h3>{{ $totalRC1 }}</h3>
        </div>

        <div class="ccv-stat">
            <div class="ccv-stat-top">
                <small>Laporan Risiko RC2</small>
                <div class="ccv-stat-icon purple-bg">◆</div>
            </div>
            <h3>{{ $totalRC2 }}</h3>
        </div>

        <div class="ccv-stat">
            <div class="ccv-stat-top">
                <small>Laporan Risiko RC3</small>
                <div class="ccv-stat-icon teal-bg">⚡</div>
            </div>
            <h3>{{ $totalRC3 }}</h3>
        </div>

        <div class="ccv-stat">
            <div class="ccv-stat-top">
                <small>Total Jawaban</small>
                <div class="ccv-stat-icon red-bg">✓</div>
            </div>
            <h3>{{ $totalJawaban }}</h3>
        </div>

    </div>

<<<<<<< HEAD
    {{-- =========================
         DIAGRAM SEBARAN UNIT
    ========================== --}}
    <div class="ccv-chart-card">

        <div class="ccv-chart-heading">
            <h3>Sebaran Laporan Berdasarkan Unit</h3>
            <p>
                Persentase jumlah laporan CCV dari setiap unit pelaksana.
            </p>
        </div>

        <div class="unit-chart-layout">

            <div class="donut-chart"
                 style="background: {{ $unitDonutStyle }};">

                <div class="donut-center">
                    <strong>{{ $totalUnitReports }}</strong>
                    <span>Total Laporan</span>
                </div>

            </div>

            <div class="donut-legend">

                @forelse($unitStats as $unit)

                    <div class="donut-legend-item">

                        <span class="donut-dot"
                              style="background: {{ $unit['color'] }};">
                        </span>

                        <div>
                            {{ $unit['unit'] }}

                            <strong>
                                {{ $unit['total'] }} laporan
                                ({{ $unit['percentage'] }}%)
                            </strong>
                        </div>

                    </div>

                @empty

                    <div class="chart-empty">
                        Belum ada data laporan berdasarkan unit.
                    </div>

                @endforelse

=======
    {{-- ==========================================
     DIAGRAM SEBARAN UNIT
========================================== --}}

@php
    $totalUlp = count($ulpList);

    $persenSudahMengisi = $totalUlp > 0
        ? round(($unitSudahMengisi / $totalUlp) * 100, 1)
        : 0;

    $persenBelumMengisi = $totalUlp > 0
        ? round(($unitBelumMengisi / $totalUlp) * 100, 1)
        : 0;

    $donutSudahMengisi = 'conic-gradient(
        #10b981 0% ' . $persenSudahMengisi . '%,
        #e2e8f0 ' . $persenSudahMengisi . '% 100%
    )';

    $donutBelumMengisi = 'conic-gradient(
        #ef4444 0% ' . $persenBelumMengisi . '%,
        #e2e8f0 ' . $persenBelumMengisi . '% 100%
    )';
@endphp

<div class="ccv-chart-card">

    <div class="ccv-chart-heading">
        <h3>Sebaran Laporan Berdasarkan Unit</h3>
        <p>
            Persentase laporan dan status pengisian CCV setiap ULP.
        </p>
    </div>

    <div class="unit-dashboard-grid">

        {{-- DIAGRAM 1: SEBARAN LAPORAN --}}

        <div class="unit-dashboard-card">

            <h4 class="unit-dashboard-title">
                Sebaran Laporan
            </h4>

            <p class="unit-dashboard-description">
                Persentase jumlah laporan CCV dari setiap ULP.
            </p>

            <div class="unit-donut-content">

                <div class="unit-donut"
                     style="background:{{ $unitDonutStyle }};">

                    <div class="donut-center">
                        <strong>{{ $totalUnitReports }}</strong>
                        <span>Total Laporan</span>
                    </div>

                </div>

                <div class="unit-donut-legend">

                    @forelse($unitStats as $unit)
                        <div class="rc-legend-row">
                            <div class="rc-legend-label">
                                <span class="rc-legend-dot"
                                      style="background:{{ $unit['color'] }};">
                                </span>
                                <span>{{ $unit['unit'] }}</span>
                            </div>

                            <strong>
                                {{ $unit['total'] }}
                                ({{ $unit['percentage'] }}%)
                            </strong>
                        </div>
                    @empty
                        <div class="chart-empty">
                            Belum ada laporan CCV.
                        </div>
                    @endforelse

                </div>

            </div>

        </div>


        {{-- DIAGRAM 2: SUDAH MENGISI --}}

        <div class="unit-dashboard-card">

            <h4 class="unit-dashboard-title">
                <span style="color:#10b981;">●</span>
                Unit Sudah Mengisi
            </h4>

            <p class="unit-dashboard-description">
                Persentase ULP yang sudah mengirim laporan CCV.
            </p>

            <div class="unit-donut-content">

                <div class="unit-donut"
                     style="background:{{ $donutSudahMengisi }};">

                    <div class="donut-center">
                        <strong>{{ $unitSudahMengisi }}</strong>
                        <span>ULP Mengisi</span>
                    </div>

                </div>

                <div class="unit-donut-legend">

                    <div class="rc-legend-row">
                        <div class="rc-legend-label">
                            <span class="rc-legend-dot"
                                  style="background:#10b981;"></span>
                            <span>Sudah Mengisi</span>
                        </div>

                        <strong>
                            {{ $unitSudahMengisi }}
                            ({{ $persenSudahMengisi }}%)
                        </strong>
                    </div>

                    <div class="rc-legend-row">
                        <div class="rc-legend-label">
                            <span class="rc-legend-dot"
                                  style="background:#e2e8f0;"></span>
                            <span>Belum Mengisi</span>
                        </div>

                        <strong>
                            {{ $unitBelumMengisi }}
                        </strong>
                    </div>

                </div>

            </div>

            <div class="unit-chart-total">
                <span>Total ULP</span>
                <strong>{{ $totalUlp }}</strong>
            </div>

        </div>


        {{-- DIAGRAM 3: BELUM MENGISI --}}

        <div class="unit-dashboard-card">

            <h4 class="unit-dashboard-title">
                <span style="color:#ef4444;">●</span>
                Unit Belum Mengisi
            </h4>

            <p class="unit-dashboard-description">
                Persentase ULP yang belum mengirim laporan CCV.
            </p>

            <div class="unit-donut-content">

                <div class="unit-donut"
                     style="background:{{ $donutBelumMengisi }};">

                    <div class="donut-center">
                        <strong>{{ $unitBelumMengisi }}</strong>
                        <span>ULP Belum Mengisi</span>
                    </div>

                </div>

                <div class="unit-donut-legend">

                    <div class="rc-legend-row">
                        <div class="rc-legend-label">
                            <span class="rc-legend-dot"
                                  style="background:#ef4444;"></span>
                            <span>Belum Mengisi</span>
                        </div>

                        <strong>
                            {{ $unitBelumMengisi }}
                            ({{ $persenBelumMengisi }}%)
                        </strong>
                    </div>

                    <div class="rc-legend-row">
                        <div class="rc-legend-label">
                            <span class="rc-legend-dot"
                                  style="background:#e2e8f0;"></span>
                            <span>Sudah Mengisi</span>
                        </div>

                        <strong>
                            {{ $unitSudahMengisi }}
                        </strong>
                    </div>

                </div>

            </div>

            <div class="unit-chart-total">
                <span>Total ULP</span>
                <strong>{{ $totalUlp }}</strong>
>>>>>>> 4230ebf (Update project APDMONITOR diagram)
            </div>

        </div>

    </div>

<<<<<<< HEAD
    {{-- =========================
         DIAGRAM JAWABAN PER RC
    ========================== --}}
    <div class="ccv-chart-card">

        <div class="ccv-chart-heading">
            <h3>Persentase Jawaban Setiap Risk Containment</h3>
            <p>
                Perbandingan persentase jawaban Ya dan Tidak
                pada masing-masing kategori risiko.
            </p>
        </div>

        <div class="rc-chart-grid">

            @foreach(['RC1', 'RC2', 'RC3'] as $rc)

                @php
                    $stats = $rcAnswerStats[$rc] ?? [
                        'ya' => 0,
                        'tidak' => 0,
                        'total' => 0,
                        'persen_ya' => 0,
                        'persen_tidak' => 0,
                    ];

                    $donutStyle = $stats['total'] > 0
                        ? 'conic-gradient(
                            #10b981 0% ' . $stats['persen_ya'] . '%,
                            #ef4444 ' . $stats['persen_ya'] . '% 100%
                        )'
                        : 'conic-gradient(#e2e8f0 0% 100%)';
                @endphp

                <div class="rc-chart-card">

                    <h4 class="rc-chart-title">
                        {{ $rc }}
                    </h4>

                    <div class="rc-chart-content">

                        <div class="rc-donut"
                             style="background: {{ $donutStyle }};">

                            <div class="donut-center">
                                <strong>{{ $stats['total'] }}</strong>
                                <span>Total Jawaban</span>
                            </div>

                        </div>

                        <div class="rc-donut-legend">

                            <div class="rc-legend-row">

                                <div class="rc-legend-label">
                                    <span class="rc-legend-dot"
                                          style="background:#10b981;">
                                    </span>
                                    <span>Jawaban Ya</span>
                                </div>

                                <strong>
                                    {{ $stats['ya'] }}
                                    ({{ $stats['persen_ya'] }}%)
                                </strong>

                            </div>

                            <div class="rc-legend-row">

                                <div class="rc-legend-label">
                                    <span class="rc-legend-dot"
                                          style="background:#ef4444;">
                                    </span>
                                    <span>Jawaban Tidak</span>
                                </div>

                                <strong>
                                    {{ $stats['tidak'] }}
                                    ({{ $stats['persen_tidak'] }}%)
                                </strong>

                            </div>

=======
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
                $stats = $rcAnswerStats[$rc];

                $donutStyle = $stats['total'] > 0
                    ? 'conic-gradient(
                        #16a34a 0% ' . $stats['persen_terkendali'] . '%,
                        #ef4444 ' . $stats['persen_terkendali'] . '% 100%
                    )'
                    : 'conic-gradient(#e2e8f0 0% 100%)';
            @endphp

            <div class="rc-chart-card">

                <h4 class="rc-chart-title">{{ $rc }}</h4>

                <div class="rc-chart-content">

                    <div class="rc-donut" style="background:{{ $donutStyle }};">
                        <div class="donut-center">
                            <strong>{{ $stats['total'] }}</strong>
                            <span>Total Jawaban RC</span>
                        </div>
                    </div>

                    <div class="rc-donut-legend">

                        <div class="rc-legend-row">
                            <div class="rc-legend-label">
                                <span class="rc-legend-dot" style="background:#16a34a"></span>
                                <span>Terkendali</span>
                            </div>
                            <strong>
                                {{ $stats['terkendali'] }}
                                ({{ $stats['persen_terkendali'] }}%)
                            </strong>
                        </div>

                        <div class="rc-legend-row">
                            <div class="rc-legend-label">
                                <span class="rc-legend-dot" style="background:#ef4444"></span>
                                <span>Tidak Terkendali</span>
                            </div>
                            <strong>
                                {{ $stats['tidak_terkendali'] }}
                                ({{ $stats['persen_tidak_terkendali'] }}%)
                            </strong>
>>>>>>> 4230ebf (Update project APDMONITOR diagram)
                        </div>

                    </div>

                </div>
<<<<<<< HEAD

            @endforeach

        </div>

    </div>

=======
            </div>

        @endforeach

    </div>

</div>

{{-- JUMLAH RC BERDASARKAN ULP --}}
<div class="ccv-chart-card">

    <div class="ccv-chart-heading">
        <h3>Jumlah RC Tidak Terkendali Berdasarkan ULP</h3>
        <p>Jumlah jawaban RC dengan status tidak terkendali pada setiap ULP.</p>
    </div>

    @php
        $maxTidakTerkendali = collect($ulpRcStats)->max('tidak_terkendali') ?: 1;
    @endphp

    <div class="ulp-bar-list">

        @foreach($ulpRcStats as $item)
            <div class="ulp-bar-row">

                <div class="ulp-bar-name">{{ $item['unit'] }}</div>

                <div class="ulp-bar-track">
                    <div
                        class="ulp-bar-fill status-red"
                        style="width:{{ ($item['tidak_terkendali'] / $maxTidakTerkendali) * 100 }}%">
                    </div>
                </div>

                <div class="ulp-bar-value">
                    {{ $item['tidak_terkendali'] }}
                </div>

            </div>
        @endforeach

    </div>

</div>

<div class="ccv-chart-card">

    <div class="ccv-chart-heading">
        <h3>Jumlah RC Terkendali Berdasarkan ULP</h3>
        <p>Jumlah jawaban RC dengan status terkendali pada setiap ULP.</p>
    </div>

    @php
        $maxTerkendali = collect($ulpRcStats)->max('terkendali') ?: 1;
    @endphp

    <div class="ulp-bar-list">

        @foreach($ulpRcStats as $item)
            <div class="ulp-bar-row">

                <div class="ulp-bar-name">{{ $item['unit'] }}</div>

                <div class="ulp-bar-track">
                    <div
                        class="ulp-bar-fill status-green"
                        style="width:{{ ($item['terkendali'] / $maxTerkendali) * 100 }}%">
                    </div>
                </div>

                <div class="ulp-bar-value">
                    {{ $item['terkendali'] }}
                </div>

            </div>
        @endforeach

    </div>

</div>

>>>>>>> 4230ebf (Update project APDMONITOR diagram)
    {{-- =========================
         TABEL LAPORAN
    ========================== --}}
    <div class="ccv-panel">

        <div class="ccv-panel-heading">

            <div>
                <h3>Data Laporan CCV</h3>
                <p>
                    Kelola dan pantau hasil verifikasi pengendalian risiko.
                </p>
            </div>

            {{-- TOTAL LAPORAN DAN TOMBOL EXPORT --}}
            <div class="ccv-heading-actions">

                <span class="ccv-total-label">
                    {{ $observations->total() }} Total Laporan
                </span>

<<<<<<< HEAD
                <a href="{{ route('admin.ccv.export') }}"
                   class="ccv-export-btn"
                   title="Unduh seluruh data laporan CCV dalam format Excel">

                    <span>📊</span>
                    <span>Export Excel</span>

                </a>
=======
                <a href="{{ route('admin.ccv.export', request()->query()) }}"
   class="ccv-export-btn"
   title="Unduh laporan CCV sesuai filter tanggal">

    <span>📊</span>
    <span>Export Excel</span>

</a>
>>>>>>> 4230ebf (Update project APDMONITOR diagram)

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
                            $riskCode = strtoupper($observation->risk_code ?? '');
                        @endphp

                        <tr>

                            <td>
                                {{ $loop->iteration + ($observations->currentPage() - 1) * $observations->perPage() }}
                            </td>

                            <td>
                                <span class="worker-name">
                                    {{ $observation->observer_name }}
                                </span>
                            </td>

                            <td>
                                {{ $observation->company }}
                            </td>

                            <td>
                                {{ $observation->work_location }}
                            </td>

                            <td>
                                <span class="risk-badge
                                    {{ $riskCode === 'RC1' ? 'risk-rc1' : ($riskCode === 'RC2' ? 'risk-rc2' : ($riskCode === 'RC3' ? 'risk-rc3' : 'risk-other')) }}">
                                    {{ $riskCode ?: '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $observation->submitted_at
                                    ? $observation->submitted_at->format('d/m/Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                <a href="{{ route('admin.ccv.show', $observation->id) }}"
                                   class="detail-btn">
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
            {{ $observations->links() }}
        </div>

    </div>

</div>

@endsection
