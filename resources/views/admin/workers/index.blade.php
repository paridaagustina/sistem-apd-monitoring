
@extends('layouts.app')

@section('title', 'Data Pekerja - APDMONITOR')

@section('content')

<style>
    /* =========================================
       MANAJEMEN DATA PEKERJA
    ========================================= */

    .halaman-pekerja {
        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
        color: #172b4d;
    }

    .halaman-pekerja * {
        box-sizing: border-box;
    }

    /* =========================================
       BANNER UTAMA
    ========================================= */

    .pekerja-banner {
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 25px;
        padding: 30px 32px;
        margin-bottom: 23px;
        border-radius: 19px;
        color: white;
        background: linear-gradient(
            115deg,
            #123c75 0%,
            #1761bd 55%,
            #3188e8 100%
        );
        box-shadow: 0 10px 25px rgba(37, 99, 235, .14);
    }

    .pekerja-banner::before {
        content: "";
        position: absolute;
        width: 270px;
        height: 270px;
        border: 38px solid rgba(255,255,255,.07);
        border-radius: 50%;
        right: 100px;
        top: -165px;
        pointer-events: none;
    }

    .pekerja-banner::after {
        content: "";
        position: absolute;
        width: 170px;
        height: 170px;
        border-radius: 50%;
        background: rgba(255,255,255,.055);
        right: -50px;
        bottom: -100px;
        pointer-events: none;
    }

    .pekerja-banner-content {
        position: relative;
        z-index: 1;
        max-width: 700px;
    }

    .pekerja-banner-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        margin-bottom: 13px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 30px;
        background: rgba(255,255,255,.14);
        color: white;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .8px;
    }

    .pekerja-banner-label span {
        width: 7px;
        height: 7px;
        background: #86efac;
        border-radius: 50%;
        box-shadow: 0 0 8px #86efac;
    }

    .pekerja-banner h1 {
        margin: 0 0 9px;
        color: white;
        font-size: 27px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .pekerja-banner p {
        max-width: 600px;
        margin: 0;
        color: rgba(255,255,255,.83);
        font-size: 12px;
        line-height: 1.8;
    }

    .pekerja-banner-action {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 13px;
        flex-shrink: 0;
    }

    .banner-total {
        padding: 12px 16px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 12px;
        background: rgba(255,255,255,.13);
        text-align: center;
        min-width: 105px;
    }

    .banner-total strong {
        display: block;
        color: white;
        font-size: 23px;
        font-weight: 800;
    }

    .banner-total small {
        display: block;
        margin-top: 3px;
        color: rgba(255,255,255,.8);
        font-size: 10px;
    }

    .btn-tambah-pekerja {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px 18px;
        border-radius: 10px;
        background: white;
        color: #1755a6;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
        transition: .2s ease;
    }

    .btn-tambah-pekerja:hover {
        background: #eaf3ff;
        color: #123c75;
        transform: translateY(-2px);
    }

    /* =========================================
       NOTIFIKASI
    ========================================= */

    .pekerja-alert {
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 17px;
        font-size: 12px;
        font-weight: 600;
    }

    .alert-success {
        background: #e5f8ef;
        color: #047857;
        border: 1px solid #bbf7d0;
    }

    .alert-error {
        background: #fff1f2;
        color: #be123c;
        border: 1px solid #fecdd3;
    }

    /* =========================================
       KARTU DAFTAR PEKERJA
    ========================================= */

    .pekerja-card {
        padding: 23px;
        background: white;
        border: 1px solid #e9eef5;
        border-radius: 17px;
        box-shadow: 0 5px 20px rgba(37,56,88,.035);
    }

    .pekerja-card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 19px;
    }

    .pekerja-card-heading h2 {
        margin: 0 0 6px;
        color: #172b4d;
        font-size: 17px;
        font-weight: 800;
    }

    .pekerja-card-heading p {
        margin: 0;
        color: #94a3b8;
        font-size: 11px;
    }

    .jumlah-pekerja {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 20px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* =========================================
       PENCARIAN DAN FILTER
    ========================================= */

    .pekerja-search {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid #edf1f6;
        border-radius: 12px;
        background: #f8fafc;
    }

    .pekerja-search-input,
    .pekerja-filter-select {
        height: 42px;
        padding: 0 13px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        outline: none;
        background: white;
        color: #334155;
        font-family: inherit;
        font-size: 11px;
        transition: .2s;
    }

    .pekerja-search-input {
        flex: 1;
        min-width: 200px;
    }

    .pekerja-filter-select {
        width: 205px;
        cursor: pointer;
    }

    .pekerja-search-input:focus,
    .pekerja-filter-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,.10);
    }

    .btn-cari-pekerja,
    .btn-reset-pekerja {
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 16px;
        border: none;
        border-radius: 9px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-cari-pekerja {
        background: #2563eb;
        color: white;
    }

    .btn-cari-pekerja:hover {
        background: #1d4ed8;
    }

    .btn-reset-pekerja {
        background: #e2e8f0;
        color: #475569;
    }

    .btn-reset-pekerja:hover {
        background: #cbd5e1;
    }

    /* =========================================
       TABEL PEKERJA
    ========================================= */

    .pekerja-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #edf1f6;
        border-radius: 11px;
    }

    .pekerja-table {
        width: 100%;
        min-width: 720px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .pekerja-table th {
        padding: 15px 13px;
        background: #f5f8fd;
        color: #64748b;
        font-size: 10px;
        font-weight: 800;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .4px;
        white-space: nowrap;
        border-bottom: 1px solid #e9eef5;
    }

    .pekerja-table td {
        padding: 12px 13px;
        color: #475569;
        font-size: 11px;
        border-bottom: 1px solid #f0f3f8;
        vertical-align: middle;
    }

    .pekerja-table tbody tr:last-child td {
        border-bottom: none;
    }

    .pekerja-table tbody tr {
        transition: background .2s;
    }

    .pekerja-table tbody tr:hover {
        background: #f8fbff;
    }

    /* IDENTITAS PEKERJA */

    .identitas-pekerja {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 220px;
    }

    .foto-pekerja,
    .foto-default {
        width: 43px;
        height: 43px;
        min-width: 43px;
        border-radius: 11px;
        object-fit: cover;
        border: 1px solid #e2e8f0;
        background: #f1f5f9;
    }

    .foto-default {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 20px;
    }

    .identitas-info {
        min-width: 0;
    }

    .nama-pekerja {
        display: block;
        color: #172b4d;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        line-height: 1.5;
    }

    .identitas-caption {
        display: block;
        margin-top: 3px;
        color: #94a3b8;
        font-size: 10px;
    }

    .jabatan-pekerja {
        color: #64748b;
        font-size: 11px;
    }

    /* BADGE ULP */

    .ulp-badge {
        display: inline-flex;
        align-items: center;
        padding: 7px 10px;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .ulp-kosong {
        color: #94a3b8;
        font-size: 11px;
    }

    /* =========================================
       TOMBOL AKSI
    ========================================= */

    .pekerja-actions {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: nowrap;
    }

    .pekerja-actions form {
        margin: 0;
    }

    .btn-edit-pekerja,
    .btn-hapus-pekerja {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 8px 11px;
        border: none;
        border-radius: 8px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: .2s;
    }

    .btn-edit-pekerja {
        background: #fff4dc;
        color: #a16207;
    }

    .btn-edit-pekerja:hover {
        background: #ffebbd;
        color: #854d0e;
    }

    .btn-hapus-pekerja {
        background: #fee2e2;
        color: #dc2626;
    }

    .btn-hapus-pekerja:hover {
        background: #fecaca;
    }

    /* =========================================
       DATA KOSONG
    ========================================= */

    .pekerja-empty {
        padding: 55px 20px !important;
        text-align: center;
    }

    .pekerja-empty-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        border-radius: 18px;
        background: #eff6ff;
        font-size: 28px;
    }

    .pekerja-empty strong {
        display: block;
        margin-bottom: 7px;
        color: #334155;
        font-size: 13px;
    }

    .pekerja-empty p {
        margin: 0;
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.7;
    }

    /* PAGINATION */

    .pekerja-pagination {
        margin-top: 20px;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media(max-width: 1000px) {
        .pekerja-banner {
            padding: 25px;
        }

        .pekerja-banner-action {
            flex-wrap: wrap;
            justify-content: flex-end;
        }
    }

    @media(max-width: 700px) {
        .pekerja-banner {
            flex-direction: column;
            align-items: flex-start;
            padding: 23px;
        }

        .pekerja-banner h1 {
            font-size: 23px;
        }

        .pekerja-banner-action {
            width: 100%;
            justify-content: space-between;
        }

        .btn-tambah-pekerja {
            flex: 1;
        }

        .pekerja-search {
            flex-direction: column;
            align-items: stretch;
        }

        .pekerja-search-input,
        .pekerja-filter-select {
            width: 100%;
            min-width: 100%;
        }

        .btn-cari-pekerja,
        .btn-reset-pekerja {
            width: 100%;
        }

        .pekerja-card {
            padding: 15px;
        }
    }

    @media(max-width: 420px) {
        .pekerja-banner-action {
            align-items: stretch;
            flex-direction: column;
        }

        .banner-total {
            text-align: left;
        }

        .banner-total strong,
        .banner-total small {
            display: inline;
        }

        .pekerja-card-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>


@php
    $totalPekerja = method_exists($workers, 'total')
        ? $workers->total()
        : $workers->count();
@endphp


<div class="halaman-pekerja">

    {{-- =====================================
         BANNER MANAJEMEN PEKERJA
    ====================================== --}}

    <div class="pekerja-banner">

        <div class="pekerja-banner-content">

            <div class="pekerja-banner-label">
                <span></span>
                ADMINISTRATOR
            </div>

            <h1>Manajemen Data Pekerja</h1>

            <p>
                Kelola informasi pekerja lapangan APDMONITOR,
                mulai dari identitas, jabatan, hingga unit kerja
                atau ULP. Pastikan seluruh data pekerja tercatat
                dengan baik dan terorganisasi.
            </p>

        </div>


        <div class="pekerja-banner-action">

            <div class="banner-total">
                <strong>{{ number_format($totalPekerja, 0, ',', '.') }}</strong>
                <small>Total Pekerja</small>
            </div>

            <a href="{{ route('admin.workers.create') }}"
               class="btn-tambah-pekerja">
                <span>＋</span>
                Tambah Pekerja
            </a>

        </div>

    </div>


    {{-- =====================================
         NOTIFIKASI
    ====================================== --}}

    @if(session('success'))
        <div class="pekerja-alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="pekerja-alert alert-error">
            ⚠ {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="pekerja-alert alert-error">
            ⚠ Terdapat kesalahan. Silakan periksa kembali data Anda.
        </div>
    @endif


    {{-- =====================================
         DAFTAR PEKERJA
    ====================================== --}}

    <div class="pekerja-card">

        <div class="pekerja-card-heading">

            <div>
                <h2>Daftar Pekerja</h2>

                <p>
                    Informasi foto, nama, jabatan, dan unit kerja pekerja lapangan.
                </p>
            </div>

            <span class="jumlah-pekerja">
                <span>👥</span>
                {{ number_format($totalPekerja, 0, ',', '.') }} Data Pekerja
            </span>

        </div>


        {{-- =====================================
             PENCARIAN DAN FILTER ULP
        ====================================== --}}

        <form method="GET"
              action="{{ route('admin.workers.index') }}"
              class="pekerja-search">

            <input
                type="text"
                name="search"
                class="pekerja-search-input"
                value="{{ $search ?? request('search') }}"
                placeholder="🔍 Cari nama atau jabatan pekerja..."
                autocomplete="off"
            >


            <select
                name="department"
                class="pekerja-filter-select"
            >

                <option value="">Semua ULP</option>

                @foreach($units as $unit)

                    <option
                        value="{{ $unit }}"
                        {{ ($department ?? request('department')) == $unit ? 'selected' : '' }}
                    >
                        {{ $unit }}
                    </option>

                @endforeach

            </select>


            <button type="submit" class="btn-cari-pekerja">
                🔍 Cari / Filter
            </button>


            @if(request('search') || request('department'))

                <a href="{{ route('admin.workers.index') }}"
                   class="btn-reset-pekerja">
                    ↻ Reset
                </a>

            @endif

        </form>


        {{-- =====================================
             TABEL DATA PEKERJA
        ====================================== --}}

        <div class="pekerja-table-wrap">

            <table class="pekerja-table">

                <thead>
                    <tr>
                        <th>Nama Pekerja</th>
                        <th>Jabatan</th>
                        <th>Unit / ULP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse($workers as $worker)

                        <tr>

                            {{-- FOTO DAN IDENTITAS --}}

                            <td>

                                <div class="identitas-pekerja">

                                    @if($worker->photo && Storage::disk('public')->exists($worker->photo))

                                        <img
                                            src="{{ asset('storage/' . $worker->photo) }}"
                                            alt="Foto {{ $worker->name }}"
                                            class="foto-pekerja"
                                        >

                                    @else

                                        <div class="foto-default">
                                            👤
                                        </div>

                                    @endif


                                    <div class="identitas-info">

                                        <span class="nama-pekerja">
                                            {{ $worker->name }}
                                        </span>

                                        <span class="identitas-caption">
                                            Pekerja Lapangan
                                        </span>

                                    </div>

                                </div>

                            </td>


                            {{-- JABATAN --}}

                            <td>
                                <span class="jabatan-pekerja">
                                    {{ $worker->position ?: '-' }}
                                </span>
                            </td>


                            {{-- UNIT / ULP --}}

                            <td>

                                @if($worker->department)

                                    <span class="ulp-badge">
                                        {{ $worker->department }}
                                    </span>

                                @else

                                    <span class="ulp-kosong">
                                        Belum ditentukan
                                    </span>

                                @endif

                            </td>


                            {{-- AKSI --}}

                            <td>

                                <div class="pekerja-actions">

                                    <a
                                        href="{{ route('admin.workers.edit', $worker) }}"
                                        class="btn-edit-pekerja"
                                    >
                                        ✏️ Edit
                                    </a>


                                    <form
                                        action="{{ route('admin.workers.destroy', $worker) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data pekerja {{ addslashes($worker->name) }}? Data yang dihapus tidak dapat dikembalikan.');"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-hapus-pekerja"
                                        >
                                            🗑 Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td colspan="4" class="pekerja-empty">

                                <div class="pekerja-empty-icon">
                                    👥
                                </div>

                                <strong>

                                    @if(request('search') || request('department'))
                                        Data Pekerja Tidak Ditemukan
                                    @else
                                        Belum Ada Data Pekerja
                                    @endif

                                </strong>


                                <p>

                                    @if(request('search') && request('department'))

                                        Tidak ditemukan pekerja dengan kata kunci
                                        "{{ request('search') }}" pada
                                        {{ request('department') }}.

                                    @elseif(request('search'))

                                        Tidak ditemukan pekerja dengan nama atau jabatan
                                        "{{ request('search') }}".

                                    @elseif(request('department'))

                                        Belum ada pekerja terdaftar pada
                                        {{ request('department') }}.

                                    @else

                                        Silakan tambahkan data pekerja terlebih dahulu.

                                    @endif

                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =====================================
             PAGINATION
        ====================================== --}}

        @if(method_exists($workers, 'hasPages') && $workers->hasPages())

            <div class="pekerja-pagination">
                {{ $workers->withQueryString()->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
