@extends('layouts.app')

@section('title', 'Dashboard CCV - APDMONITOR')
@section('page-heading', 'CCV Monitoring')

@section('content')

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
        border: none;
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
        color: #ffffff;
        font-size: 29px;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .18);
    }

    .ccv-banner-text h2 {
        margin: 0 0 7px;
        color: #ffffff;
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
        color: #ffffff;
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
        grid-template-columns: repeat(5, minmax(0, 1fr));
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
    }

    /* =========================
       RINGKASAN JAWABAN
    ========================= */

    .answer-summary {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .answer-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
        font-size: 11px;
        font-weight: 700;
    }

    .answer-bar {
        width: 100%;
        height: 10px;
        overflow: hidden;
        background: #edf1f7;
        border-radius: 20px;
    }

    .answer-fill {
        height: 100%;
        border-radius: 20px;
        transition: width .4s ease;
    }

    .answer-yes {
        background: linear-gradient(90deg, #10b981, #34d399);
    }

    .answer-no {
        background: linear-gradient(90deg, #ef4444, #fb7185);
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

    /* =========================
       RESPONSIVE
    ========================= */

    @media(max-width: 1200px) {
        .ccv-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media(max-width: 850px) {
        .ccv-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ccv-banner {
            align-items: flex-start;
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

        .ccv-panel {
            padding: 15px;
        }

        .answer-summary {
            grid-template-columns: 1fr;
            gap: 18px;
        }
    }

    @media(max-width: 360px) {
        .ccv-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

@php
    $totalJawaban = $totalYa + $totalTidak;

    $persenYa = $totalJawaban > 0
        ? round(($totalYa / $totalJawaban) * 100)
        : 0;

    $persenTidak = $totalJawaban > 0
        ? round(($totalTidak / $totalJawaban) * 100)
        : 0;
@endphp

<div class="ccv-page">

    {{-- BANNER UTAMA --}}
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

    {{-- STATISTIK --}}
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
                <small>Laporan Risiko RC3</small>
                <div class="ccv-stat-icon teal-bg">⚡</div>
            </div>
            <h3>{{ $totalRC3 }}</h3>
        </div>

        <div class="ccv-stat">
            <div class="ccv-stat-top">
                <small>Total Jawaban</small>
                <div class="ccv-stat-icon purple-bg">✓</div>
            </div>
            <h3>{{ $totalJawaban }}</h3>
        </div>

    </div>

    {{-- RINGKASAN JAWABAN --}}
    <div class="ccv-panel">

        <div class="ccv-panel-heading">
            <div>
                <h3>Ringkasan Hasil Verifikasi</h3>
                <p>Persentase jawaban dari seluruh laporan CCV.</p>
            </div>

            <span>Seluruh laporan CCV</span>
        </div>

        <div class="answer-summary">

            <div>
                <div class="answer-info">
                    <span style="color:#059669">Jawaban Ya</span>
                    <span>{{ $totalYa }} ({{ $persenYa }}%)</span>
                </div>

                <div class="answer-bar">
                    <div class="answer-fill answer-yes"
                         style="width: {{ $persenYa }}%">
                    </div>
                </div>
            </div>

            <div>
                <div class="answer-info">
                    <span style="color:#ef4444">Jawaban Tidak</span>
                    <span>{{ $totalTidak }} ({{ $persenTidak }}%)</span>
                </div>

                <div class="answer-bar">
                    <div class="answer-fill answer-no"
                         style="width: {{ $persenTidak }}%">
                    </div>
                </div>
            </div>

        </div>

    </div>

    {{-- TABEL LAPORAN --}}
    <div class="ccv-panel">

        <div class="ccv-panel-heading">

            <div>
                <h3>Data Laporan CCV</h3>
                <p>Kelola dan pantau hasil verifikasi pengendalian risiko.</p>
            </div>

            <span class="ccv-total-label">
                {{ $observations->total() }} Total Laporan
            </span>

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
                                    {{ $riskCode === 'RC1' ? 'risk-rc1' : ($riskCode === 'RC3' ? 'risk-rc3' : 'risk-other') }}">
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