
@extends('layouts.app')

@section('title', 'Live Laporan Lapangan - APDMONITOR')

@section('content')

<style>
   
/* ==========================================
   APDMONITOR - LIVE LAPORAN LAPANGAN
   MODERN PROFESSIONAL DASHBOARD
========================================== */

.laporan-wrapper {
    width: 100%;
    max-width: 1450px;
    margin: 0 auto;
    padding: 8px 0 35px;
    color: #1e293b;
    font-family: inherit;
}

.laporan-wrapper *,
.laporan-wrapper *::before,
.laporan-wrapper *::after {
    box-sizing: border-box;
}

.laporan-wrapper button,
.laporan-wrapper input {
    font-family: inherit;
}

/* ==========================================
   HEADER
========================================== */

.laporan-header {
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
        box-shadow: 0 12px 30px rgba(37, 99, 235, .15);
}

.laporan-header::before,
.laporan-header::after {
    content: "";
    position: absolute;
    z-index: -1;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 50%;
    pointer-events: none;
}

.laporan-header::before {
    width: 310px;
    height: 310px;
    right: -75px;
    top: -155px;
}

.laporan-header::after {
    width: 220px;
    height: 220px;
    right: 75px;
    bottom: -155px;
}

.header-content {
    position: relative;
    z-index: 1;
    max-width: 720px;
}

.header-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 13px;
    margin-bottom: 17px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 30px;
    background: rgba(255,255,255,.12);
    color: #e0f2fe;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}

.laporan-header h1 {
    margin: 0;
    color: #fff;
    font-size: clamp(24px, 3vw, 31px);
    font-weight: 800;
    letter-spacing: -.6px;
}

.laporan-header p {
    max-width: 650px;
    margin: 11px 0 0;
    color: #dbeafe;
    font-size: 13px;
    line-height: 1.8;
}

/* ==========================================
   NOTIFICATION
========================================== */

.pesan-sukses,
.pesan-error {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 15px 18px;
    margin-bottom: 20px;
    border-radius: 12px;
    font-size: 13px;
    line-height: 1.7;
}

.pesan-sukses {
    color: #047857;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
}

.pesan-error {
    display: block;
    color: #b91c1c;
    background: #fef2f2;
    border: 1px solid #fecaca;
}

.pesan-error ul {
    margin: 8px 0 0;
    padding-left: 20px;
}

/* ==========================================
   MAIN GRID
========================================== */

.laporan-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(320px, .85fr);
    gap: 23px;
    align-items: start;
}

.kartu {
    min-width: 0;
    padding: 25px;
    border: 1px solid #e8eef5;
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 4px 18px rgba(15,23,42,.045);
}

.kartu h2 {
    display: flex;
    align-items: center;
    gap: 11px;
    margin: 0 0 22px;
    color: #1747bd;
    font-size: 16px;
    font-weight: 800;
}

.kartu h2::before {
    content: "";
    width: 4px;
    height: 21px;
    border-radius: 5px;
    background: #1684a5;
}

/* ==========================================
   GPS VERIFICATION
========================================== */

.panel-lokasi {
    padding: 19px;
    margin-bottom: 19px;
    border: 1px solid #cfe5f5;
    border-radius: 15px;
    background: linear-gradient(135deg, #f0f8ff, #f5fbff);
}

.lokasi-heading {
    display: flex;
    align-items: center;
    gap: 13px;
}

.lokasi-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    flex-shrink: 0;
    border-radius: 13px;
    background: #dceeff;
    color: #1769a6;
    font-size: 21px;
}

.lokasi-heading h3 {
    margin: 0;
    color: #16456b;
    font-size: 14px;
    font-weight: 800;
}

.lokasi-heading small {
    display: block;
    margin-top: 5px;
    color: #71869b;
    font-size: 11px;
}

#statusLokasi {
    margin: 14px 0;
    color: #52677d;
    font-size: 12px;
    line-height: 1.7;
}

/* ==========================================
   CAMERA
========================================== */

.kamera-container {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 320px;
    margin-bottom: 17px;
    border: 1px solid #1e293b;
    border-radius: 16px;
    background:
        radial-gradient(circle at center, #263b51 0%, #0f172a 75%);
}

.kamera-preview {
    display: block;
    width: 100%;
    height: auto;
    min-height: 320px;
    max-height: 480px;
    object-fit: contain;
    background: transparent;
}

.kamera-label {
    position: absolute;
    top: 15px;
    left: 15px;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 12px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 8px;
    background: rgba(15,23,42,.78);
    color: #fff;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .6px;
    pointer-events: none;
}

/* ==========================================
   RECORDING STATUS
========================================== */

.status-rekaman {
    display: flex;
    align-items: center;
    gap: 11px;
    min-height: 49px;
    padding: 13px 15px;
    margin: 14px 0;
    border: 1px solid #e2e8f0;
    border-radius: 11px;
    background: #f8fafc;
    color: #475569;
    font-size: 12px;
    line-height: 1.6;
}

.status-dot {
    width: 10px;
    height: 10px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #94a3b8;
}

/* ==========================================
   DURATION
========================================== */

.durasi-panel {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 16px 18px;
    margin-bottom: 17px;
    border: 1px solid #dceaf4;
    border-radius: 12px;
    background: #f4f9fd;
}

.durasi-label {
    color: #526b82;
    font-size: 12px;
    font-weight: 700;
}

#durasi {
    color: #1747bd;
    font-size: 23px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
    letter-spacing: 1px;
}

/* ==========================================
   GPS INFORMATION
========================================== */

.gps-info {
    padding: 18px;
    margin-bottom: 17px;
    border: 1px solid #e7edf3;
    border-radius: 13px;
    background: #fff;
}

.gps-info-title {
    padding-bottom: 12px;
    border-bottom: 1px solid #edf2f7;
    color: #334e68;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .5px;
}

.gps-info-item {
    padding: 12px 0;
    border-bottom: 1px solid #edf2f7;
}

.gps-info-item:last-child {
    border-bottom: none;
}

.gps-info-item small {
    display: block;
    margin-bottom: 6px;
    color: #8293a5;
    font-size: 11px;
    font-weight: 600;
}

.gps-info-item p {
    margin: 0;
    color: #263d52;
    font-size: 12px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

#linkPeta {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 5px;
    color: #087ba5;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
}

#linkPeta:hover {
    text-decoration: underline;
}

/* ==========================================
   BUTTONS
========================================== */

.tombol-laporan {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    width: 100%;
    min-height: 47px;
    padding: 13px 17px;
    margin-top: 10px;
    border: none;
    border-radius: 11px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 800;
    transition: background .2s, transform .2s, box-shadow .2s;
}

.tombol-laporan:hover:not(:disabled) {
    transform: translateY(-2px);
}

.tombol-laporan:disabled {
    opacity: .45;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.btn-mulai {
    color: #fff;
    background: linear-gradient(135deg, #1747bd);
    box-shadow: 0 4px 10px rgba(22,131,74,.14);
}

.btn-mulai:hover:not(:disabled) {
    box-shadow: 0 7px 16px rgba(22,131,74,.2);
}

.btn-stop {
    color: #fff;
    background: linear-gradient(135deg, #e04444, #c62828);
    box-shadow: 0 4px 10px rgba(220,38,38,.12);
}

.btn-kirim {
    min-height: 51px;
    margin-top: 22px;
    color: #fff;
    background: linear-gradient(135deg, #176ca2, #125482);
    box-shadow: 0 5px 14px rgba(23,108,162,.18);
}

.btn-kirim:hover:not(:disabled) {
    box-shadow: 0 8px 18px rgba(23,108,162,.24);
}

/* ==========================================
   FORM
========================================== */

.form-laporan label {
    display: block;
    margin: 18px 0 8px;
    color: #344c63;
    font-size: 12px;
    font-weight: 800;
}

.form-laporan input:not([type="hidden"]):not([type="file"]) {
    display: block;
    width: 100%;
    min-height: 46px;
    padding: 12px 14px;
    border: 1px solid #dce5ee;
    border-radius: 10px;
    outline: none;
    background: #fff;
    color: #25394d;
    font-size: 12px;
    transition: border-color .2s, box-shadow .2s;
}

.form-laporan input:focus {
    border-color: #2384b5;
    box-shadow: 0 0 0 3px rgba(35,132,181,.1);
}

.form-laporan input[readonly] {
    background: #f7f9fb;
    color: #718096;
    cursor: default;
}

.form-laporan input::placeholder {
    color: #a0adba;
}

.form-petunjuk {
    padding: 15px;
    margin-top: 20px;
    border: 1px solid #cfe5f5;
    border-radius: 11px;
    background: #f0f8ff;
    color: #315b7c;
    font-size: 11px;
    line-height: 1.8;
}

.form-petunjuk strong {
    display: inline-block;
    margin-bottom: 4px;
    color: #164e75;
    font-size: 12px;
}

.teks-redup {
    color: #8291a1;
    font-size: 11px;
    line-height: 1.8;
}

    /* HISTORY */

    .riwayat-card {
        margin-top: 23px;
    }

    .riwayat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }

    .riwayat-header h2 {
        margin-bottom: 0;
    }

    .riwayat-label {
        background: #eff6ff;
        color: #2563eb;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .pembungkus-tabel {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e5edf6;
        border-radius: 12px;
    }

    .tabel-laporan {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
        background: white;
    }

    .tabel-laporan th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        padding: 15px;
        text-align: left;
        white-space: nowrap;
    }

    .tabel-laporan td {
        padding: 15px;
        color: #334155;
        font-size: 12px;
        border-top: 1px solid #edf2f7;
    }

    .tabel-laporan tbody tr:hover {
        background: #f8fbff;
    }

    .status {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 20px;
        background: #fff7ed;
        color: #c2410c;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status.hijau {
        background: #dcfce7;
        color: #15803d;
    }

    /* RESPONSIVE */

    @media(max-width: 900px) {

    .laporan-grid {
        grid-template-columns: 1fr;
    }

    .kamera-container,
    .kamera-preview {
        min-height: 300px;
    }

}

/* ==========================================
   RESPONSIVE MOBILE
========================================== */

@media (max-width: 600px) {
    .laporan-wrapper {
        padding: 4px 0 22px;
    }

    .laporan-header {
        min-height: auto;
        padding: 25px 21px;
        margin-bottom: 17px;
        border-radius: 15px;
    }

    .laporan-header h1 {
        font-size: 23px;
    }

    .laporan-header p {
        font-size: 12px;
    }

    .kartu {
        padding: 18px 15px;
        border-radius: 14px;
    }

    .kartu h2 {
        margin-bottom: 18px;
        font-size: 15px;
    }

    .panel-lokasi {
        padding: 15px;
    }

        .kamera-container,
        .kamera-preview {
            min-height: 220px;
        }

        .riwayat-header {
            align-items: flex-start;
        }
    }
</style>

<div class="laporan-wrapper">

    {{-- HEADER --}}
    <div class="laporan-header">
        <div class="header-content">

            <div class="header-label">
                🛡️ WORKPLACE SAFETY SYSTEM
            </div>

            <h1>Live Laporan Lapangan</h1>

            <p>
                Dokumentasikan kondisi lokasi kerja melalui video
                dan koordinat GPS. Kirimkan laporan lapangan kepada
                admin untuk proses pemeriksaan.
            </p>

        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="pesan-sukses">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="pesan-error">
            <strong>Laporan belum berhasil dikirim:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="laporan-grid">

        {{-- KOLOM KAMERA --}}
        <div class="kartu">

            <h2>Kamera Lapangan</h2>

            {{-- GPS VERIFICATION --}}
            <div class="panel-lokasi" id="panelLokasi">

                <div class="lokasi-heading">
                    <div class="lokasi-icon">📍</div>

                    <div>
                        <h3>Verifikasi Lokasi GPS</h3>
                        <small>Langkah pertama sebelum merekam video</small>
                    </div>
                </div>

                <p id="statusLokasi">
                    Izinkan akses lokasi untuk mengaktifkan kamera.
                </p>

                <button
                    type="button"
                    id="btnAktifkan"
                    class="tombol-laporan btn-mulai"
                >
                    📍 Izinkan Lokasi & Aktifkan Kamera
                </button>

            </div>

            {{-- CAMERA PREVIEW --}}
            <div class="kamera-container">

                <div class="kamera-label">
                    ● CAMERA PREVIEW
                </div>

                <video
                    id="kamera"
                    class="kamera-preview"
                    autoplay
                    muted
                    playsinline
                ></video>

            </div>

            {{-- RECORDING STATUS --}}
            <div class="status-rekaman" id="statusRekaman">
                <span class="status-dot"></span>
                Kamera terkunci. Verifikasi lokasi terlebih dahulu.
            </div>

            {{-- DURATION --}}
            <div class="durasi-panel">
                <span class="durasi-label">
                    ⏱ Durasi Perekaman
                </span>

                <span id="durasi">00:00:00</span>
            </div>

            {{-- GPS DETAIL --}}
            <div class="gps-info">

                <div class="gps-info-title">
                    INFORMASI KOORDINAT LOKASI
                </div>

                <div class="gps-info-item">
                    <small>Koordinat GPS</small>
                    <p id="koordinatGPS">Belum tersedia</p>
                </div>

                <div class="gps-info-item">
                    <small>Akurasi GPS</small>
                    <p id="akurasiGPS">Belum tersedia</p>
                </div>

                <a
                    id="linkPeta"
                    href="#"
                    target="_blank"
                    rel="noopener noreferrer"
                    hidden
                >
                    ↗ Lihat lokasi di Google Maps
                </a>

            </div>

            {{-- RECORDING BUTTONS --}}
            <button
                type="button"
                id="btnMulai"
                class="tombol-laporan btn-mulai"
                disabled
            >
                🔴 Mulai Merekam
            </button>

            <button
                type="button"
                id="btnStop"
                class="tombol-laporan btn-stop"
                disabled
            >
                ■ Hentikan Rekaman
            </button>

            <p class="teks-redup" style="margin-top:15px;">
                Pastikan lokasi sudah terverifikasi dan kondisi
                lapangan terlihat jelas. Setelah rekaman dihentikan,
                periksa video sebelum mengirim laporan.
            </p>

        </div>

        
{{-- KOLOM FORM --}}
<div class="kartu">

    <h2>Informasi Laporan</h2>

    <form
        id="formLaporan"
        class="form-laporan"
        action="{{ route('pekerja.field-reports.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        {{-- NAMA PEKERJAAN --}}
        <label for="job_name">
            Nama Pekerjaan
        </label>

        <input
            type="text"
            id="job_name"
            name="job_name"
            maxlength="255"
            placeholder="Contoh: Pemasangan Instalasi CCTV"
            value="{{ old('job_name') }}"
            required
        >

        {{-- PERUSAHAAN --}}
        <label for="company_name">
            Perusahaan
        </label>

        <input
            type="text"
            id="company_name"
            name="company_name"
            maxlength="255"
            placeholder="Masukkan nama perusahaan"
            value="{{ old('company_name') }}"
            required
        >

        {{-- NOMOR WP --}}
        <label for="wp_number">
            Nomor WP
        </label>

        <input
            type="text"
            id="wp_number"
            name="wp_number"
            maxlength="100"
            placeholder="Masukkan nomor WP"
            value="{{ old('wp_number') }}"
            required
        >

        {{-- LOKASI PEKERJAAN --}}
        <label for="location_name">
            Lokasi Pekerjaan
        </label>

        <input
            type="text"
            id="location_name"
            name="location_name"
            maxlength="255"
            placeholder="Contoh: Area Produksi / Workshop"
            value="{{ old('location_name') }}"
            required
        >

        {{-- DATA GPS OTOMATIS --}}
        <input
            type="hidden"
            id="latitude"
            name="latitude"
        >

        <input
            type="hidden"
            id="longitude"
            name="longitude"
        >

        <input
            type="hidden"
            id="location_accuracy"
            name="location_accuracy"
        >

        {{-- WAKTU REKAMAN --}}
        <input
            type="hidden"
            id="started_at"
            name="started_at"
        >

        <input
            type="hidden"
            id="ended_at"
            name="ended_at"
        >

        <input
            type="hidden"
            id="video_duration"
            name="video_duration"
        >

        {{-- VIDEO --}}
        <input
            type="file"
            id="videoFile"
            name="video"
            accept="video/webm,video/mp4,video/quicktime"
            hidden
            required
        >

        {{-- PETUNJUK --}}
        <div class="form-petunjuk">
            <strong>Informasi Pengiriman</strong><br>
            Pastikan nama pekerjaan, perusahaan, nomor WP,
            dan lokasi pekerjaan telah diisi. Sistem juga
            akan menyertakan koordinat GPS serta video
            dokumentasi lapangan secara otomatis.
        </div>

        <button
            type="submit"
            id="btnKirim"
            class="tombol-laporan btn-kirim"
            disabled
        >
            ↑ Kirim Laporan
        </button>

        <p
            id="statusUpload"
            class="teks-redup"
            style="margin-top:12px;"
        ></p>

    </form>

</div>


    {{-- =====================================
         RIWAYAT LAPORAN - PREMIUM TABLE
    ====================================== --}}

    <div class="kartu riwayat-card">

        <div class="riwayat-header">

            <h2>Riwayat Laporan Saya</h2>

            <span class="riwayat-label">
                📋 RIWAYAT LAPORAN
            </span>

        </div>

        <div class="pembungkus-tabel">

            <table class="tabel-laporan">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Lokasi Lapangan</th>
                        <th>Waktu Pengiriman</th>
                        <th>Durasi Video</th>
                        <th>Status Pemeriksaan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($reports as $report)

                        <tr>

                            {{-- NOMOR --}}
                            <td>
                                <span class="nomor-laporan">
                                    {{ $reports->firstItem() + $loop->index }}
                                </span>
                            </td>

                            {{-- LOKASI --}}
                            <td>
                                <div class="lokasi-tabel">

                                    <div class="lokasi-tabel-icon">
                                        📍
                                    </div>

                                    <div class="lokasi-tabel-info">
                                        <strong>
                                            {{ $report->location_name }}
                                        </strong>

                                        <small>
                                            Lokasi laporan lapangan
                                        </small>
                                    </div>

                                </div>
                            </td>

                            {{-- WAKTU --}}
                            <td>
                                <div class="waktu-tabel">

                                    <strong>
                                        {{ $report->submitted_at->timezone('Asia/Makassar')->format('d M Y') }}
                                    </strong>

                                    <small>
                                        {{ $report->submitted_at->timezone('Asia/Makassar')->format('H:i:s') }} WITA
                                    </small>

                                </div>
                            </td>

                            {{-- DURASI --}}
                            <td>
                                <span class="durasi-tabel">
                                    ⏱
                                    {{ gmdate('H:i:s', $report->video_duration) }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td>

                                @if($report->status === 'diperiksa')

                                    <span class="status hijau">
                                        <span class="status-dot-tabel"></span>
                                        Sudah Diperiksa
                                    </span>

                                @else

                                    <span class="status">
                                        <span class="status-dot-tabel"></span>
                                        Menunggu Pemeriksaan
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        {{-- EMPTY STATE --}}
                        <tr>

                            <td colspan="5" class="tabel-kosong">

                                <div class="kosong-icon">
                                    📂
                                </div>

                                <strong>Belum Ada Laporan</strong>

                                <p>
                                    Laporan lapangan yang kamu kirim
                                    akan ditampilkan di bagian ini.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($reports->hasPages())

            <div class="riwayat-pagination">

                <div class="riwayat-pagination-info">
                    Menampilkan
                    {{ $reports->firstItem() ?? 0 }}
                    –
                    {{ $reports->lastItem() ?? 0 }}
                    dari
                    {{ $reports->total() }}
                    laporan
                </div>

                <div>
                    {{ $reports->links() }}
                </div>

            </div>

        @endif

    </div>

</div>

<script>


document.addEventListener('DOMContentLoaded', function () {

    const kamera = document.getElementById('kamera');

    const btnAktifkan = document.getElementById('btnAktifkan');
    const btnMulai = document.getElementById('btnMulai');
    const btnStop = document.getElementById('btnStop');
    const btnKirim = document.getElementById('btnKirim');

    const form = document.getElementById('formLaporan');
    const videoFile = document.getElementById('videoFile');

    const statusLokasi = document.getElementById('statusLokasi');
    const statusRekaman = document.getElementById('statusRekaman');
    const statusUpload = document.getElementById('statusUpload');

    const durasiElement = document.getElementById('durasi');

    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    const akurasiInput = document.getElementById('location_accuracy');

    const koordinatGPS = document.getElementById('koordinatGPS');
    const akurasiGPS = document.getElementById('akurasiGPS');
    const linkPeta = document.getElementById('linkPeta');

    const startedAtInput = document.getElementById('started_at');
    const endedAtInput = document.getElementById('ended_at');
    const videoDurationInput = document.getElementById('video_duration');

    let stream = null;
    let recorder = null;
    let chunks = [];
    let timer = null;

    let mulaiMs = null;
    let selesaiMs = null;
    let durasiDetik = 0;

    let lokasiTerverifikasi = false;
    let sedangMerekam = false;
    let sedangMemproses = false;
    let sedangAktivasi = false;

    let rekamanBlobUrl = null;

    // =====================================
    // FORMAT WAKTU
    // =====================================

    function formatISO(ms) {
        return new Date(ms).toISOString();
    }

    function formatDurasi(total) {

        const jam = Math.floor(total / 3600);
        const menit = Math.floor((total % 3600) / 60);
        const detik = total % 60;

        return [
            String(jam).padStart(2, '0'),
            String(menit).padStart(2, '0'),
            String(detik).padStart(2, '0')
        ].join(':');
    }

    // =====================================
    // STATUS
    // =====================================

    function ubahStatusRekaman(pesan, warna = '#475569') {

        statusRekaman.textContent = pesan;
        statusRekaman.style.color = warna;
    }

    // =====================================
    // MATIKAN STREAM
    // =====================================

    function hentikanStream() {

        if (stream) {

            stream.getTracks().forEach(track => {
                track.stop();
            });

            stream = null;
        }

        kamera.pause();
        kamera.srcObject = null;
    }

    // =====================================
    // RESET GPS
    // =====================================

    function resetLokasi() {

        lokasiTerverifikasi = false;

        latitudeInput.value = '';
        longitudeInput.value = '';
        akurasiInput.value = '';

        koordinatGPS.textContent = 'Belum tersedia';
        akurasiGPS.textContent = 'Belum tersedia';

        linkPeta.hidden = true;
        linkPeta.removeAttribute('href');

        btnMulai.disabled = true;
    }

    // =====================================
    // VALIDASI SECURE CONTEXT
    // =====================================

    function periksaKeamananBrowser() {

        if (!window.isSecureContext) {

            throw new Error(
                'Website belum menggunakan koneksi aman HTTPS. ' +
                'GPS dan kamera hanya dapat digunakan melalui HTTPS ' +
                'atau localhost.'
            );
        }

        if (!navigator.geolocation) {

            throw new Error(
                'Browser tidak mendukung fitur GPS.'
            );
        }

        if (
            !navigator.mediaDevices ||
            !navigator.mediaDevices.getUserMedia
        ) {

            throw new Error(
                'Browser tidak mendukung akses kamera. ' +
                'Pastikan website menggunakan HTTPS.'
            );
        }
    }

    // =====================================
    // AMBIL GPS
    // =====================================

    function ambilLokasi() {

        return new Promise((resolve, reject) => {

            navigator.geolocation.getCurrentPosition(

                resolve,

                reject,

                {
                    enableHighAccuracy: true,
                    timeout: 60000,
                    maximumAge: 0
                }

            );

        });
    }

    // =====================================
    // PESAN ERROR GPS
    // =====================================

    function pesanErrorGPS(error) {

        switch (error.code) {

            case 1:
                return 'Izin lokasi ditolak. Aktifkan izin lokasi untuk website ini melalui pengaturan browser.';

            case 2:
                return 'GPS tidak dapat menentukan posisi. Aktifkan layanan lokasi dan coba di area terbuka.';

            case 3:
                return 'Pengambilan lokasi terlalu lama. Periksa GPS dan coba kembali.';

            default:
                return error.message || 'Gagal mendapatkan lokasi GPS.';
        }
    }

    // =====================================
    // PESAN ERROR KAMERA
    // =====================================

    function pesanErrorKamera(error) {

        switch (error.name) {

            case 'NotAllowedError':
            case 'PermissionDeniedError':
                return 'Izin kamera ditolak. Izinkan penggunaan kamera pada pengaturan browser.';

            case 'NotFoundError':
            case 'DevicesNotFoundError':
                return 'Kamera tidak ditemukan pada perangkat.';

            case 'NotReadableError':
            case 'TrackStartError':
                return 'Kamera sedang digunakan aplikasi lain. Tutup aplikasi tersebut dan coba kembali.';

            case 'OverconstrainedError':
                return 'Kamera tidak mendukung konfigurasi yang diminta.';

            case 'SecurityError':
                return 'Akses kamera diblokir karena pengaturan keamanan browser. Gunakan HTTPS.';

            default:
                return 'Gagal mengaktifkan kamera: ' + error.message;
        }
    }

    // =====================================
    // AKTIFKAN GPS DAN KAMERA
    // =====================================

    btnAktifkan.addEventListener('click', async function () {

        if (
            sedangMerekam ||
            sedangMemproses ||
            sedangAktivasi
        ) {
            return;
        }

        sedangAktivasi = true;

        btnAktifkan.disabled = true;
        btnMulai.disabled = true;
        btnKirim.disabled = true;

        resetLokasi();
        hentikanStream();

        statusLokasi.textContent =
            'Memeriksa izin GPS dan kamera...';

        ubahStatusRekaman(
            'Sedang mengaktifkan perangkat...',
            '#2563eb'
        );

        try {

            // 1. PERIKSA BROWSER

            periksaKeamananBrowser();

            // 2. MINTA GPS DAN KAMERA SECARA BERSAMAAN

            statusLokasi.textContent =
                'Silakan izinkan akses lokasi dan kamera pada browser.';

            const permintaanKamera =
                navigator.mediaDevices.getUserMedia({

                    video: {
                        facingMode: {
                            ideal: 'environment'
                        },
                        width: {
                            ideal: 1280
                        },
                        height: {
                            ideal: 720
                        }
                    },

                    audio: false

                }).then(function (hasilStream) {

                    stream = hasilStream;
                    return hasilStream;

                });

            const [posisi] = await Promise.all([
                ambilLokasi(),
                permintaanKamera
            ]);

            // 3. AMBIL KOORDINAT

            const latitude = posisi.coords.latitude;
            const longitude = posisi.coords.longitude;
            const akurasi = posisi.coords.accuracy;

            if (akurasi > 100) {

                throw new Error(
                    'Akurasi GPS masih rendah, yaitu ' +
                    Math.round(akurasi) +
                    ' meter. Coba kembali di area terbuka.'
                );
            }

            // 4. SIMPAN GPS

            latitudeInput.value = latitude;
            longitudeInput.value = longitude;
            akurasiInput.value = akurasi;

            koordinatGPS.textContent =
                latitude.toFixed(7) + ', ' +
                longitude.toFixed(7);

            akurasiGPS.textContent =
                '±' + Math.round(akurasi) + ' meter';

            linkPeta.href =
                'https://www.google.com/maps?q=' +
                latitude + ',' + longitude;

            linkPeta.hidden = false;

            lokasiTerverifikasi = true;

            // 5. TAMPILKAN KAMERA

            kamera.pause();

            kamera.removeAttribute('src');
            kamera.srcObject = stream;

            kamera.muted = true;
            kamera.autoplay = true;
            kamera.playsInline = true;

            await kamera.play();

            // 6. PASTIKAN VIDEO SIAP

            if (
                !kamera.videoWidth ||
                !kamera.videoHeight
            ) {
                await new Promise((resolve, reject) => {

                    const timeout = setTimeout(() => {
                        reject(new Error(
                            'Kamera tidak memberikan tampilan video. Coba aktifkan kembali.'
                        ));
                    }, 10000);

                    kamera.addEventListener('loadedmetadata', function () {
                        clearTimeout(timeout);
                        resolve();
                    }, { once: true });

                });
            }

            statusLokasi.textContent =
                'GPS dan kamera berhasil diaktifkan.';

            ubahStatusRekaman(
                'Perangkat siap. Kamu sudah bisa mulai merekam.',
                '#15803d'
            );

            btnMulai.disabled = false;

        } catch (error) {

            console.error('Kesalahan aktivasi:', error);

            hentikanStream();
            resetLokasi();

            if (error.code !== undefined) {

                statusLokasi.textContent =
                    pesanErrorGPS(error);

            } else if (
                error.name === 'NotAllowedError' ||
                error.name === 'NotFoundError' ||
                error.name === 'NotReadableError' ||
                error.name === 'OverconstrainedError' ||
                error.name === 'SecurityError'
            ) {

                statusLokasi.textContent =
                    pesanErrorKamera(error);

            } else {

                statusLokasi.textContent =
                    error.message || 'Aktivasi GPS dan kamera gagal.';
            }

            ubahStatusRekaman(
                'Aktivasi gagal. Periksa izin perangkat kemudian coba kembali.',
                '#b91c1c'
            );

        } finally {

            sedangAktivasi = false;
            btnAktifkan.disabled = false;

        }

    });

    // =====================================
    // MULAI MEREKAM
    // =====================================

    btnMulai.addEventListener('click', function () {

        if (!lokasiTerverifikasi || !stream) {

            alert('Aktifkan GPS dan kamera terlebih dahulu.');
            return;
        }

        if (sedangMerekam || sedangMemproses) {
            return;
        }

        if (!window.MediaRecorder) {

            alert('Browser tidak mendukung perekaman video.');
            return;
        }

        if (stream.getVideoTracks().every(track => track.readyState !== 'live')) {

            alert('Kamera sudah tidak aktif. Aktifkan kembali kamera.');
            return;
        }

        try {

            const tipe = [
                'video/webm;codecs=vp8',
                'video/webm',
                'video/mp4'
            ].find(type => MediaRecorder.isTypeSupported(type));

            chunks = [];

            recorder = tipe
                ? new MediaRecorder(stream, { mimeType: tipe })
                : new MediaRecorder(stream);

            mulaiMs = Date.now();
            selesaiMs = null;
            durasiDetik = 0;

            startedAtInput.value = formatISO(mulaiMs);
            endedAtInput.value = '';
            videoDurationInput.value = '';

            videoFile.value = '';
            btnKirim.disabled = true;

            statusUpload.textContent = '';

            recorder.ondataavailable = function (event) {

                if (event.data && event.data.size > 0) {
                    chunks.push(event.data);
                }
            };

            recorder.onerror = function (event) {

                console.error('Recorder error:', event);

                sedangMerekam = false;

                if (timer) {
                    clearInterval(timer);
                    timer = null;
                }

                btnStop.disabled = true;

                ubahStatusRekaman(
                    'Terjadi kesalahan saat merekam video.',
                    '#b91c1c'
                );
            };

            recorder.onstop = function () {

                selesaiMs = Date.now();

                durasiDetik = Math.max(
                    1,
                    Math.ceil((selesaiMs - mulaiMs) / 1000)
                );

                durasiElement.textContent =
                    formatDurasi(durasiDetik);

                const mimeType =
                    recorder.mimeType || 'video/webm';

                const blob = new Blob(chunks, {
                    type: mimeType
                });

                if (blob.size === 0) {

                    ubahStatusRekaman(
                        'Video kosong. Silakan lakukan perekaman ulang.',
                        '#b91c1c'
                    );

                    return;
                }

                const ekstensi = mimeType.includes('mp4')
                    ? 'mp4'
                    : 'webm';

                const file = new File(
                    [blob],
                    'laporan-lapangan-' + Date.now() + '.' + ekstensi,
                    { type: mimeType }
                );

                const transfer = new DataTransfer();
                transfer.items.add(file);

                videoFile.files = transfer.files;

                endedAtInput.value = formatISO(selesaiMs);
                videoDurationInput.value = durasiDetik;

                if (rekamanBlobUrl) {
                    URL.revokeObjectURL(rekamanBlobUrl);
                }

                rekamanBlobUrl = URL.createObjectURL(blob);

                hentikanStream();

                kamera.srcObject = null;
                kamera.src = rekamanBlobUrl;
                kamera.controls = true;
                kamera.muted = false;

                kamera.play().catch(error => {
                    console.warn('Preview video:', error);
                });

                sedangMerekam = false;

                ubahStatusRekaman(
                    'Rekaman selesai. Periksa video sebelum mengirim laporan.',
                    '#15803d'
                );

                btnKirim.disabled = false;
                btnMulai.disabled = true;
                btnStop.disabled = true;
                btnAktifkan.disabled = false;
            };

            recorder.start(1000);

            sedangMerekam = true;

            btnMulai.disabled = true;
            btnStop.disabled = false;
            btnAktifkan.disabled = true;

            ubahStatusRekaman(
                'Sedang merekam video lokasi lapangan...',
                '#dc2626'
            );

            timer = setInterval(function () {

                durasiDetik = Math.floor(
                    (Date.now() - mulaiMs) / 1000
                );

                durasiElement.textContent =
                    formatDurasi(durasiDetik);

                if (durasiDetik >= 3600) {
                    hentikanRekaman();
                }

            }, 1000);

        } catch (error) {

            console.error(error);

            ubahStatusRekaman(
                error.message || 'Gagal memulai rekaman.',
                '#b91c1c'
            );
        }

    });

    // =====================================
    // HENTIKAN REKAMAN
    // =====================================

    function hentikanRekaman() {

        if (!recorder || recorder.state === 'inactive') {
            return;
        }

        sedangMerekam = false;
        btnStop.disabled = true;

        if (timer) {
            clearInterval(timer);
            timer = null;
        }

        recorder.stop();
    }

    btnStop.addEventListener('click', hentikanRekaman);

    // =====================================
    // KIRIM LAPORAN
    // =====================================

    form.addEventListener('submit', function (event) {

        if (sedangMerekam || sedangMemproses) {

            event.preventDefault();
            return;
        }

        if (
            !lokasiTerverifikasi ||
            !latitudeInput.value ||
            !longitudeInput.value
        ) {

            event.preventDefault();

            alert('Lokasi GPS wajib diaktifkan sebelum mengirim laporan.');
            return;
        }

        if (!videoFile.files.length) {

            event.preventDefault();

            alert('Rekam video terlebih dahulu.');
            return;
        }

        if (!form.checkValidity()) {

            event.preventDefault();
            form.reportValidity();
            return;
        }

        sedangMemproses = true;

        btnKirim.disabled = true;
        btnMulai.disabled = true;
        btnAktifkan.disabled = true;

        statusUpload.textContent =
            'Mengunggah video dan data GPS. Jangan tutup halaman...';

    });

    // =====================================
    // BERSIHKAN KAMERA
    // =====================================

    window.addEventListener('pagehide', function () {

        if (timer) {
            clearInterval(timer);
        }

        hentikanStream();

        if (rekamanBlobUrl) {
            URL.revokeObjectURL(rekamanBlobUrl);
        }

    });

});


</script>

@endsection