
@extends('layouts.app')

@section('title', 'Laporan Monitoring APD - SIGAP')
@section('page-heading', 'Laporan Monitoring APD')

@section('content')

<style>
    .apd-report-page {
        width: 100%;
        color: #17345c;
    }

    /* BANNER */
    .apd-report-banner {
        position: relative;
        overflow: hidden;
        padding: 30px;
        margin-bottom: 23px;
        border-radius: 18px;
        color: #fff;
        background: linear-gradient(115deg, #164e80, #087e9c);
        box-shadow: 0 8px 22px rgba(22, 78, 128, .13);
    }

    .apd-report-banner::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        right: -55px;
        top: -100px;
        border: 35px solid rgba(255,255,255,.08);
        border-radius: 50%;
    }

    .apd-report-label {
        display: inline-block;
        padding: 6px 11px;
        margin-bottom: 12px;
        border-radius: 20px;
        background: rgba(255,255,255,.15);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .apd-report-banner h2 {
        margin: 0;
        font-size: 25px;
        font-weight: 800;
        color: #fff;
    }

    .apd-report-banner p {
        max-width: 650px;
        margin: 9px 0 0;
        color: rgba(255,255,255,.85);
        font-size: 13px;
        line-height: 1.7;
    }

    /* STATISTIK */
    .apd-report-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 23px;
    }

    .apd-stat-card {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 19px 17px;
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
    }

    .apd-stat-icon {
        width: 45px;
        height: 45px;
        min-width: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 20px;
        font-weight: 800;
    }

    .apd-stat-icon.blue {
        color: #2563eb;
        background: #eaf1ff;
    }

    .apd-stat-icon.green {
        color: #059669;
        background: #e6f8f0;
    }

    .apd-stat-icon.orange {
        color: #d97706;
        background: #fff5df;
    }

    .apd-stat-icon.purple {
        color: #7c3aed;
        background: #f2eaff;
    }

    .apd-stat-info small {
        display: block;
        color: #8291a8;
        font-size: 11px;
        font-weight: 600;
    }

    .apd-stat-info strong {
        display: block;
        margin-top: 5px;
        color: #17345c;
        font-size: 23px;
        font-weight: 800;
    }

    /* CARD TABEL */
    .apd-report-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .035);
    }

    .apd-report-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 21px 23px;
        border-bottom: 1px solid #edf1f7;
    }

    .apd-report-card-header h3 {
        margin: 0;
        color: #17345c;
        font-size: 16px;
        font-weight: 800;
    }

    .apd-report-card-header p {
        margin: 5px 0 0;
        color: #94a3b8;
        font-size: 11px;
    }

    .apd-report-total {
        padding: 7px 12px;
        border-radius: 20px;
        color: #2563eb;
        background: #eaf1ff;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* FILTER */
    .apd-report-filter {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 17px 23px;
        border-bottom: 1px solid #edf1f7;
    }

    .apd-report-filter input,
    .apd-report-filter select {
        height: 42px;
        padding: 0 13px;
        border: 1px solid #dce4ef;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: #334155;
        font-family: inherit;
        font-size: 12px;
    }

    .apd-report-filter input {
        flex: 1;
        min-width: 150px;
    }

    .apd-report-filter select {
        min-width: 160px;
    }

    .apd-report-filter input:focus,
    .apd-report-filter select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,.09);
    }

    .apd-filter-button {
        height: 42px;
        padding: 0 17px;
        border: none;
        border-radius: 9px;
        color: #fff;
        background: #2563eb;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .apd-filter-button:hover {
        background: #1d4ed8;
    }

    .apd-reset-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 42px;
        padding: 0 14px;
        border: 1px solid #dce4ef;
        border-radius: 9px;
        color: #64748b;
        background: #fff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .apd-reset-button:hover {
        background: #f8fafc;
    }

    /* TABEL */
    .apd-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .apd-report-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .apd-report-table thead th {
        padding: 14px 15px;
        color: #64748b;
        background: #f8fafd;
        border-bottom: 1px solid #e9eef5;
        text-align: left;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
        white-space: nowrap;
    }

    .apd-report-table tbody td {
        padding: 15px;
        border-bottom: 1px solid #f0f3f8;
        color: #475569;
        font-size: 12px;
        vertical-align: middle;
    }

    .apd-report-table tbody tr {
        transition: background .15s;
    }

    .apd-report-table tbody tr:hover {
        background: #f8fbff;
    }

    .apd-report-table tbody tr:last-child td {
        border-bottom: none;
    }

    .apd-number {
        color: #94a3b8;
        font-weight: 700;
    }

    .apd-worker-name {
        display: block;
        color: #17345c;
        font-size: 12px;
        font-weight: 800;
    }

    .apd-worker-code {
        display: block;
        margin-top: 4px;
        color: #94a3b8;
        font-size: 10px;
    }

    .apd-department {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 7px;
        color: #475569;
        background: #f1f5f9;
        font-size: 10px;
        font-weight: 700;
    }

    .apd-date {
        display: block;
        color: #334155;
        font-weight: 700;
    }

    .apd-time {
        display: block;
        margin-top: 4px;
        color: #94a3b8;
        font-size: 10px;
    }

    /* STATUS */
    .apd-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .apd-status.complete {
        color: #047857;
        background: #dcfce7;
    }

    .apd-status.incomplete {
        color: #b45309;
        background: #fef3c7;
    }

    .apd-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    /* TOMBOL AKSI */
    .apd-action-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .apd-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 32px;
        padding: 0 10px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        transition: .2s;
    }

    .apd-action.detail {
        color: #2563eb;
        background: #eaf1ff;
    }

    .apd-action.detail:hover {
        background: #dbeafe;
    }

    .apd-action.video {
        color: #047857;
        background: #dcfce7;
    }

    .apd-action.video:hover {
        background: #bbf7d0;
    }

    .apd-no-video {
        color: #cbd5e1;
        font-size: 11px;
    }

    /* EMPTY STATE */
    .apd-empty {
        padding: 55px 20px !important;
        text-align: center !important;
    }

    .apd-empty-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 13px;
        border-radius: 15px;
        color: #94a3b8;
        background: #f1f5f9;
        font-size: 24px;
    }

    .apd-empty strong {
        display: block;
        color: #334155;
        font-size: 13px;
    }

    .apd-empty span {
        display: block;
        margin-top: 6px;
        color: #94a3b8;
        font-size: 11px;
    }

    /* PAGINATION */
    .apd-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 17px 23px;
        border-top: 1px solid #edf1f7;
        color: #94a3b8;
        font-size: 11px;
    }

    .apd-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .apd-pagination nav p {
        margin: 0;
    }

    .apd-pagination nav svg {
        width: 15px;
        height: 15px;
    }

    .apd-pagination nav a,
    .apd-pagination nav span {
        font-size: 11px;
    }

    /* RESPONSIVE */
    @media (max-width: 1050px) {
        .apd-report-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .apd-report-banner {
            padding: 23px 19px;
        }

        .apd-report-banner h2 {
            font-size: 20px;
        }

        .apd-report-banner p {
            font-size: 11px;
        }

        .apd-report-stats {
            gap: 10px;
        }

        .apd-stat-card {
            padding: 13px 11px;
            gap: 9px;
        }

        .apd-stat-icon {
            width: 36px;
            height: 36px;
            min-width: 36px;
            font-size: 16px;
        }

        .apd-stat-info small {
            font-size: 9px;
        }

        .apd-stat-info strong {
            font-size: 19px;
        }

        .apd-report-card-header {
            padding: 17px;
        }

        .apd-report-filter {
            flex-wrap: wrap;
            padding: 15px;
        }

        .apd-report-filter input {
            flex-basis: 100%;
        }

        .apd-report-filter select {
            flex: 1;
            min-width: 0;
        }

        .apd-pagination {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="apd-report-page">

    {{-- BANNER --}}
    <section class="apd-report-banner">
        <div class="apd-report-label">
            SISTEM MONITORING KESELAMATAN
        </div>

        <h2>Laporan Monitoring APD</h2>

        <p>
            Halaman ini digunakan untuk memantau seluruh hasil pemeriksaan
            Alat Pelindung Diri (APD) yang dikirim oleh pekerja lapangan.
            Admin dapat melihat status kelengkapan APD, detail pemeriksaan,
            serta video bukti monitoring.
        </p>
    </section>

    {{-- STATISTIK --}}
    <section class="apd-report-stats">

        <div class="apd-stat-card">
            <div class="apd-stat-icon blue">▣</div>
            <div class="apd-stat-info">
                <small>Total Pemeriksaan</small>
                <strong>{{ number_format($totalInspections) }}</strong>
            </div>
        </div>

        <div class="apd-stat-card">
            <div class="apd-stat-icon green">✓</div>
            <div class="apd-stat-info">
                <small>Pemeriksaan Lengkap</small>
                <strong>{{ number_format($totalComplete) }}</strong>
            </div>
        </div>

        <div class="apd-stat-card">
            <div class="apd-stat-icon orange">!</div>
            <div class="apd-stat-info">
                <small>Belum Lengkap</small>
                <strong>{{ number_format($totalIncomplete) }}</strong>
            </div>
        </div>

        <div class="apd-stat-card">
            <div class="apd-stat-icon purple">◷</div>
            <div class="apd-stat-info">
                <small>Pemeriksaan Hari Ini</small>
                <strong>{{ number_format($totalToday) }}</strong>
            </div>
        </div>

    </section>

    {{-- TABEL LAPORAN --}}
    <section class="apd-report-card">

        <div class="apd-report-card-header">
            <div>
                <h3>Riwayat Pemeriksaan APD</h3>
                <p>Daftar laporan monitoring APD dari pekerja lapangan</p>
            </div>

            <div class="apd-report-total">
                {{ $inspections->total() }} Laporan
            </div>
        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <form action="{{ route('admin.apd-monitoring.index') }}"
              method="GET"
              class="apd-report-filter">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama atau kode pekerja..."
            >

            <select name="status">
                <option value="">Semua Status</option>
                <option value="complete" {{ $status === 'complete' ? 'selected' : '' }}>
                    Lengkap
                </option>
                <option value="incomplete" {{ $status === 'incomplete' ? 'selected' : '' }}>
                    Belum Lengkap
                </option>
            </select>

            <button type="submit" class="apd-filter-button">
                Cari Data
            </button>

            <a href="{{ route('admin.apd-monitoring.index') }}"
               class="apd-reset-button">
                Reset
            </a>

        </form>

        {{-- TABEL --}}
        <div class="apd-table-wrapper">

            <table class="apd-report-table">

                <thead>
                    <tr>
                        <th width="55">NO</th>
                        <th>PEKERJA</th>
                        <th>UNIT / DEPARTEMEN</th>
                        <th>WAKTU PEMERIKSAAN</th>
                        <th>JUMLAH APD</th>
                        <th>STATUS</th>
                        <th>VIDEO BUKTI</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($inspections as $inspection)

                        @php
                            $worker = $inspection->worker;
                            $inspectionDate = $inspection->started_at ?? $inspection->created_at;
                            $totalApd = $inspection->details->count();
                        @endphp

                        <tr>

                            <td class="apd-number">
                                {{ $inspections->firstItem() + $loop->index }}
                            </td>

                            {{-- IDENTITAS PEKERJA --}}
                            <td>
                                <span class="apd-worker-name">
                                    {{ $worker->name ?? $inspection->user->name ?? 'Pekerja tidak diketahui' }}
                                </span>

                                <span class="apd-worker-code">
                                    {{ $worker->worker_code ?? 'Kode tidak tersedia' }}
                                </span>
                            </td>

                            {{-- UNIT / DEPARTEMEN --}}
                            <td>
                                <span class="apd-department">
                                    {{ $worker->department ?? '-' }}
                                </span>
                            </td>

                            {{-- WAKTU --}}
                            <td>
                                @if($inspectionDate)
                                    <span class="apd-date">
                                        {{ $inspectionDate->format('d/m/Y') }}
                                    </span>

                                    <span class="apd-time">
                                        {{ $inspectionDate->format('H:i') }} WIB
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                            {{-- JUMLAH APD --}}
                            <td>
                                <strong style="color:#17345c;">
                                    {{ $totalApd }}
                                </strong>
                                <span style="color:#94a3b8;"> item</span>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @if($inspection->status === 'complete')
                                    <span class="apd-status complete">
                                        Lengkap
                                    </span>
                                @else
                                    <span class="apd-status incomplete">
                                        Belum Lengkap
                                    </span>
                                @endif
                            </td>

                            {{-- VIDEO --}}
                            <td>
                                @if($inspection->evidence_path)
                                    <a href="{{ route('admin.apd-monitoring.video', $inspection->id) }}"
                                       target="_blank"
                                       class="apd-action video">
                                        ▶ Lihat Video
                                    </a>
                                @else
                                    <span class="apd-no-video">
                                        Tidak tersedia
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="apd-action-group">

                                    <a href="{{ route('admin.apd-monitoring.show', $inspection->id) }}"
                                       class="apd-action detail">
                                        Detail
                                    </a>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="apd-empty">

                                <div class="apd-empty-icon">▣</div>

                                <strong>Belum Ada Laporan Monitoring APD</strong>

                                <span>
                                    Laporan pemeriksaan dari pekerja akan muncul di halaman ini.
                                </span>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($inspections->hasPages() || $inspections->total() > 0)

            <div class="apd-pagination">

                <div>
                    Menampilkan
                    <strong>{{ $inspections->firstItem() ?? 0 }}</strong>
                    sampai
                    <strong>{{ $inspections->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ $inspections->total() }}</strong>
                    laporan
                </div>

                <div>
                    {{ $inspections->links() }}
                </div>

            </div>

        @endif

    </section>

</div>

@endsection
