@extends('layouts.app')

@section('title', 'Monitoring Kelengkapan APD - APDMONITOR')

@push('styles')
<style>

/* ==========================================
   APDMONITOR - RESPONSIVE MONITORING
========================================== */

.monitoring-page {
    width: 100%;
    max-width: 1800px;
    margin: 0 auto;
    padding: 0 0 30px;
    color: #263b50;
}

.monitoring-page *,
.monitoring-page *::before,
.monitoring-page *::after {
    box-sizing: border-box;
}

/* HEADER */
.monitoring-heading {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 165px;
    padding: 30px 38px;
    margin-bottom: 22px;
    border-radius: 18px;
            background: linear-gradient(120deg, #1747bd, #3678ee);

    box-shadow: 0 8px 24px rgba(15, 61, 96, .12);
}

.monitoring-heading::before,
.monitoring-heading::after {
    content: "";
    position: absolute;
    z-index: -1;
    border: 28px solid rgba(255,255,255,.07);
    border-radius: 50%;
    pointer-events: none;
}

.monitoring-heading::before {
    width: 260px;
    height: 260px;
    right: -60px;
    top: -130px;
}

.monitoring-heading::after {
    width: 150px;
    height: 150px;
    right: 170px;
    bottom: -115px;
    border-width: 20px;
}

.monitoring-heading > div {
    position: relative;
    z-index: 1;
    max-width: 850px;
}

.heading-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 12px;
    margin-bottom: 12px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 30px;
    background: rgba(255,255,255,.13);
    color: #e0f2fe;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .8px;
}

.heading-badge::before {
    content: "";
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #67e8a5;
}

.monitoring-heading h1 {
    margin: 0 0 8px;
    color: #fff;
    font-size: clamp(23px, 2.5vw, 30px);
    font-weight: 800;
    letter-spacing: -.5px;
}

.monitoring-heading p {
    max-width: 760px;
    margin: 0;
    color: #dbeafe;
    font-size: 12px;
    line-height: 1.8;
}

/* MAIN GRID */
.monitoring-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.65fr) minmax(330px, .85fr);
    gap: 20px;
    align-items: stretch;
}

.monitoring-main,
.monitoring-side {
    display: flex;
    flex-direction: column;
    min-width: 0;
    gap: 18px;
}

.monitoring-main > .monitor-card,
.monitoring-side > .monitor-card {
    margin: 0;
}

/* CARD */
.monitor-card {
    min-width: 0;
    padding: 23px;
    border: 1px solid #e5edf4;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 4px 18px rgba(15, 35, 65, .045);
}

.card-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 19px;
}

.card-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 43px;
    height: 43px;
    flex: 0 0 43px;
    border: 1px solid #dcecf7;
    border-radius: 12px;
    background: #eff7fc;
    color: #176b9c;
    font-size: 19px;
}

.card-heading h2 {
    margin: 0 0 4px;
    color: #1747bd;
    font-size: 14px;
    font-weight: 800;
}

.card-heading p {
    margin: 0;
    color: #8191a3;
    font-size: 10px;
    line-height: 1.6;
}

/* CAMERA */
.camera-container {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    min-height: 0;
    aspect-ratio: 16 / 9;
    border: 1px solid #1e293b;
    border-radius: 13px;
    background: radial-gradient(circle, #273b50, #0f172a 75%);
}

#kamera {
    display: block;
    width: 100%;
    height: 100%;
    min-height: 0;
    max-height: 540px;
    object-fit: contain;
    background: transparent;
}

.camera-container::after {
    content: "APDMONITOR LIVE CAMERA";
    position: absolute;
    top: 13px;
    left: 13px;
    padding: 7px 10px;
    border: 1px solid rgba(255,255,255,.14);
    border-radius: 7px;
    background: rgba(15,23,42,.78);
    color: #fff;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .6px;
    pointer-events: none;
}

/* CAMERA BUTTONS */
.camera-actions {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    margin-top: 15px;
}

.monitor-card .tombol {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    width: 100%;
    min-width: 0;
    min-height: 43px;
    padding: 10px 12px;
    border: none;
    border-radius: 9px;
    background: #176b9c;
    color: #fff;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s ease;
}

.monitor-card .tombol:hover:not(:disabled) {
    transform: translateY(-2px);
    filter: brightness(.94);
    box-shadow: 0 4px 10px rgba(23,107,156,.15);
}

.monitor-card .tombol:disabled {
    opacity: .42;
    cursor: not-allowed;
    transform: none;
}

.monitor-card .tombol-merah {
    background: #d93636;
}

.monitor-card .tombol-merah:hover:not(:disabled) {
    background: #b91c1c;
}

.monitor-card .tombol-simpan {
    min-height: 48px;
    background: linear-gradient(135deg, #176b9c, #124f7b);
    font-size: 12px;
    box-shadow: 0 5px 13px #1747bd;
}

/* CAMERA STATUS */
.camera-status {
    display: flex;
    align-items: center;
    gap: 10px;
    min-height: 43px;
    padding: 10px 13px;
    margin-top: 13px;
    border: 1px solid #e2eaf2;
    border-radius: 9px;
    background: #f6f9fc;
    color: #52677d;
    font-size: 10px;
    line-height: 1.6;
}

.camera-status::before {
    content: "";
    width: 8px;
    height: 8px;
    flex: 0 0 8px;
    border-radius: 50%;
    background: #94a3b8;
}

/* UPLOAD */
.upload-box {
    padding: 15px;
    margin-top: 15px;
    border: 1px dashed #b8cede;
    border-radius: 10px;
    background: #f7fafc;
}

.upload-box label {
    display: block;
    margin-bottom: 9px;
    color: #34546d;
    font-size: 11px;
    font-weight: 800;
}

.upload-box input[type="file"] {
    display: block;
    width: 100%;
    max-width: 100%;
    padding: 9px;
    border: 1px solid #dce5ee;
    border-radius: 8px;
    background: #fff;
    color: #64748b;
    font-size: 10px;
}

.upload-box p {
    margin: 8px 0 0;
    color: #8998a8;
    font-size: 10px;
    line-height: 1.6;
}

/* IDENTITY */
.identity-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 13px;
}

.field-group {
    min-width: 0;
}

.field-group label {
    display: block;
    margin-bottom: 7px;
    color: #40566b;
    font-size: 10px;
    font-weight: 800;
}

.field-group input,
.field-group textarea {
    display: block;
    width: 100%;
    min-height: 42px;
    padding: 10px 12px;
    border: 1px solid #dce5ed;
    border-radius: 8px;
    outline: none;
    background: #f8fafc;
    color: #43596e;
    font-family: inherit;
    font-size: 11px;
    transition: .2s ease;
}

.field-group input[readonly] {
    background: #f5f8fb;
    color: #5c7084;
    cursor: default;
}

.field-group input:focus,
.field-group textarea:focus {
    border-color: #3990b7;
    box-shadow: 0 0 0 3px rgba(57,144,183,.09);
}

/* APD CHECKLIST */
.apd-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.baris-apd {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    min-height: 58px;
    padding: 11px !important;
    margin: 0 !important;
    border: 1px solid #e3eaf1 !important;
    border-radius: 10px !important;
    background: #f8fafc;
    cursor: pointer;
    transition: .2s ease;
}

.baris-apd:hover {
    border-color: #9fc7df !important;
    background: #f0f8fc;
    transform: translateY(-1px);
}

.baris-apd input[type="checkbox"] {
    width: 17px;
    height: 17px;
    flex: 0 0 17px;
    accent-color: #16834a;
    cursor: pointer;
}

.baris-apd > span:nth-child(2) {
    flex: 1;
    min-width: 0;
    color: #354b60;
    font-size: 10px;
    font-weight: 800;
    line-height: 1.5;
}

.baris-apd .status {
    flex-shrink: 0;
    padding: 5px 7px;
    border-radius: 20px;
    background: #fff0ee;
    color: #c24136;
    font-size: 8px;
    font-weight: 800;
    white-space: nowrap;
}

.baris-apd .status.merah {
    background: #fff0ee;
    color: #c24136;
}

.baris-apd .status.hijau {
    background: #e7f8ed;
    color: #16834a;
}

/* SUMMARY */
.pesan {
    padding: 12px 14px;
    border: 1px solid #bce6ca;
    border-radius: 9px;
    background: #effaf2;
    color: #16733d;
    font-size: 10px;
    font-weight: 700;
    line-height: 1.7;
}

.pesan-error {
    border-color: #f1c8c8;
    background: #fff3f2;
    color: #b83b36;
}

/* NOTES */
.catatan-box {
    margin-top: 18px;
}

.catatan-box textarea {
    min-height: 95px;
    resize: vertical;
    background: #fff;
    line-height: 1.7;
}

.catatan-box textarea::placeholder {
    color: #9aa8b6;
}

.submit-area {
    padding-top: 17px;
    margin-top: 18px;
    border-top: 1px solid #edf1f5;
}

/* AI PANEL */
.ai-status {
    padding: 13px 14px;
    border: 1px solid #cfe5f5;
    border-radius: 10px;
    background: #f0f8ff;
    color: #22618b;
    font-size: 10px;
    line-height: 1.7;
}

.ai-result {
    padding: 15px;
    margin-top: 12px;
    border: 1px solid #e5ebf2;
    border-radius: 10px;
    background: #f9fbfd;
}

.ai-result h3 {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 12px;
    color: #304b63;
    font-size: 11px;
    font-weight: 800;
}

.ai-result h3::before {
    content: "";
    width: 4px;
    height: 14px;
    border-radius: 4px;
    background: #2784aa;
}

#hasilStatusAI {
    min-width: 0;
}

#statusKeseluruhan {
    display: inline-flex;
    align-items: center;
    max-width: 100%;
    padding: 9px 11px;
    border: 1px solid #dce5ee;
    border-radius: 8px;
    background: #fff;
    color: #64748b;
    font-size: 10px;
    font-weight: 800;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

#detailAI > div {
    padding: 11px !important;
    margin-bottom: 8px !important;
    border: 1px solid #e2eaf1 !important;
    border-radius: 9px !important;
    background: #fff;
    font-size: 10px;
}

#detailAI > div:last-child {
    margin-bottom: 0 !important;
}

#detailAI strong {
    color: #334e68;
    font-size: 10px;
}

#detailAI span {
    font-size: 10px;
    font-weight: 800;
}

#daftarDeteksi p {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 11px;
    margin: 0 0 7px;
    border: 1px solid #e2eaf1;
    border-radius: 8px;
    background: #fff;
    color: #52677d;
    font-size: 10px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

#daftarDeteksi p:last-child {
    margin-bottom: 0;
}

.teks-redup {
    margin: 0;
    color: #8998a8;
    font-size: 10px;
    line-height: 1.7;
}

/* FOCUS ACCESSIBILITY */
.monitor-card button:focus-visible,
.baris-apd:focus-within,
.field-group input:focus-visible,
.field-group textarea:focus-visible {
    outline: 3px solid rgba(23,107,156,.2);
    outline-offset: 2px;
}

/* TABLET / LAPTOP KECIL */
@media (max-width: 1100px) {
    .monitoring-layout {
        grid-template-columns: minmax(0, 1fr) minmax(280px, .8fr);
        gap: 15px;
    }

    .monitor-card {
        padding: 19px;
    }

    .camera-actions {
        grid-template-columns: 1fr;
    }
}

/* TABLET POTRET */
@media (max-width: 850px) {
    .monitoring-layout {
        grid-template-columns: minmax(0, 1fr);
    }

    .monitoring-main,
    .monitoring-side {
        gap: 15px;
    }

    .monitoring-side > .monitor-card {
        width: 100%;
    }

    .camera-actions {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

/* MOBILE */
@media (max-width: 600px) {
    .monitoring-page {
        padding-bottom: 20px;
    }

    .monitoring-heading {
        min-height: auto;
        padding: 23px 19px;
        margin-bottom: 15px;
        border-radius: 14px;
    }

    .monitoring-heading h1 {
        font-size: 22px;
    }

    .monitoring-heading p {
        font-size: 10px;
        line-height: 1.7;
    }

    .monitoring-layout {
        gap: 14px;
    }

    .monitoring-main,
    .monitoring-side {
        gap: 14px;
    }

    .monitor-card {
        padding: 16px 14px;
        border-radius: 13px;
    }

    .card-heading {
        gap: 10px;
        margin-bottom: 15px;
    }

    .card-icon {
        width: 39px;
        height: 39px;
        flex-basis: 39px;
        font-size: 17px;
    }

    .card-heading h2 {
        font-size: 12px;
    }

    .card-heading p {
        font-size: 9px;
    }

    .camera-container {
        aspect-ratio: 4 / 3;
    }

    .camera-actions {
        grid-template-columns: 1fr;
        gap: 8px;
    }

    .monitor-card .tombol {
        min-height: 43px;
        font-size: 10px;
    }

    .identity-grid,
    .apd-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 9px;
    }

    .baris-apd {
        min-height: 54px;
    }

    .ai-result {
        padding: 13px;
    }
}

/* HP SANGAT KECIL */
@media (max-width: 380px) {
    .monitoring-heading {
        padding: 20px 15px;
    }

    .monitoring-heading h1 {
        font-size: 20px;
    }

    .monitor-card {
        padding: 14px 11px;
    }

    .camera-container {
        aspect-ratio: 4 / 3;
    }

    .baris-apd > span:nth-child(2) {
        font-size: 10px;
    }

    .baris-apd .status {
        font-size: 7px;
        padding: 4px 6px;
    }
}

</style>
@endpush

@section('content')
<div class="monitoring-page">

    <div class="monitoring-heading">
        <div>
            <span class="heading-badge">SAFETY MONITORING</span>

            <h1>Monitoring Kelengkapan APD</h1>

            <p>
                Aktifkan webcam untuk merekam proses pemeriksaan.
                Periksa kelengkapan alat pelindung diri melalui bantuan
                AI dan checklist, kemudian simpan hasil pemeriksaan beserta video bukti.
            </p>
        </div>
    </div>

    <form
        method="POST"
        action="{{ route('pekerja.monitoring.store') }}"
        enctype="multipart/form-data"
        id="formPemeriksaan"
    >
        @csrf

        <div class="monitoring-layout">

            <div class="monitoring-main">

                {{-- KAMERA DAN REKAMAN --}}
                <section class="monitor-card">

                    <div class="card-heading">
                        <div class="card-icon">📹</div>

                        <div>
                            <h2>Kamera Laptop / Webcam</h2>
                            <p>Gunakan kamera untuk merekam proses pemeriksaan APD.</p>
                        </div>
                    </div>

                    <div class="camera-container">
                        <video id="kamera" autoplay playsinline muted></video>
                    </div>

                    <div class="camera-actions">

                        <button type="button" class="tombol" id="aktifkanKamera">
                            📷 Aktifkan Kamera
                        </button>

                        <button type="button" class="tombol" id="mulaiRekam" disabled>
                            ● Mulai Rekam
                        </button>

                        <button type="button" class="tombol tombol-merah" id="hentikanRekam" disabled>
                            ■ Hentikan Rekaman
                        </button>

                    </div>

                    <div class="camera-status">
                        <span id="statusKamera">Kamera belum diaktifkan.</span>
                    </div>

                    <div class="upload-box">

                        <label for="videoUpload">
                            📁 Atau pilih video yang sudah ada
                        </label>

                        <input
                            type="file"
                            id="videoUpload"
                            name="video"
                            accept="video/*"
                        >

                        <p>
                            Maksimal 100 MB. Video dikirim ketika tombol
                            Simpan Pemeriksaan ditekan.
                        </p>

                    </div>

                </section>

                {{-- IDENTITAS PEKERJA --}}
                <section class="monitor-card">

                    <div class="card-heading">
                        <div class="card-icon">👤</div>

                        <div>
                            <h2>Identitas Pekerja</h2>
                            <p>Informasi diambil otomatis dari akun yang sedang login.</p>
                        </div>
                    </div>

                    <div class="identity-grid">

                        <div class="field-group">
                            <label>Nama Pekerja</label>
                            <input type="text" value="{{ $worker->name }}" readonly>
                        </div>

                        <div class="field-group">
                            <label>Nomor Identitas</label>
                            <input type="text" value="{{ $worker->worker_code }}" readonly>
                        </div>

                        <div class="field-group">
                            <label>Departemen / Bagian</label>
                            <input type="text" value="{{ $worker->department ?? '-' }}" readonly>
                        </div>

                        <div class="field-group">
                            <label>Jabatan</label>
                            <input type="text" value="{{ $worker->position ?? '-' }}" readonly>
                        </div>

                    </div>

                </section>

                {{-- CHECKLIST APD --}}
                <section class="monitor-card">

                    <div class="card-heading">
                        <div class="card-icon">🛡️</div>

                        <div>
                            <h2>Checklist Kelengkapan APD</h2>
                            <p>Checklist dapat diperbarui berdasarkan hasil deteksi AI.</p>
                        </div>
                    </div>

                    <div id="daftarApd" class="apd-grid">

                        @foreach($items as $apd)

                            <label
                                class="baris-apd"
                                data-id="{{ $apd->id }}"
                                data-apd-name="{{ strtolower($apd->name) }}"
                            >

                                <input
                                    type="checkbox"
                                    name="checked_apd[]"
                                    value="{{ $apd->id }}"
                                >

                                <span>{{ $apd->name }}</span>

                                <span class="status merah labelStatus">
                                    BELUM
                                </span>

                            </label>

                        @endforeach

                    </div>

                    <div id="ringkasan" class="pesan pesan-error" style="margin-top:14px;">
                        0 APD lengkap.
                    </div>

                    <div class="catatan-box field-group">

                        <label for="catatan">Catatan Pemeriksaan</label>

                        <textarea
                            id="catatan"
                            name="notes"
                            rows="4"
                            maxlength="2000"
                            placeholder="Masukkan catatan jika diperlukan..."
                        ></textarea>

                    </div>

                    <div class="submit-area">

                        <button type="submit" class="tombol tombol-simpan">
                            ✓ Simpan Hasil Pemeriksaan
                        </button>

                    </div>

                </section>

            </div>

            <aside class="monitoring-side">

                {{-- HASIL DETEKSI AI --}}
                <section class="monitor-card">

                    <div class="card-heading">
                        <div class="card-icon">🤖</div>

                        <div>
                            <h2>Deteksi AI YOLO</h2>
                            <p>Hasil analisis kelengkapan APD.</p>
                        </div>
                    </div>

                    <div id="statusAI" class="ai-status">
                        Menunggu kamera diaktifkan...
                    </div>

                    <div class="ai-result">

                        <h3>Status Pemeriksaan AI</h3>

                        <div id="hasilStatusAI">
                            <p id="statusKeseluruhan">
                                Belum ada hasil deteksi.
                            </p>
                        </div>

                    </div>

                    <div class="ai-result">

                        <h3>Detail Kelengkapan APD</h3>

                        <div id="detailAI">
                            <p class="teks-redup">Belum ada deteksi.</p>
                        </div>

                    </div>

                    <div class="ai-result">

                        <h3>Objek Terdeteksi</h3>

                        <div id="daftarDeteksi">
                            <p class="teks-redup">
                                Belum ada objek terdeteksi.
                            </p>
                        </div>

                    </div>

                </section>

            </aside>

        </div>

        <canvas id="canvasDeteksi" style="display:none;"></canvas>

    </form>

</div>
@endsection

@push('scripts')
<script>

document.addEventListener('DOMContentLoaded', function () {

    const API_DETEKSI = 'http://127.0.0.1:8000/detect';
    const INTERVAL_DETEKSI = 1500;

    const kamera = document.getElementById('kamera');
    const tombolKamera = document.getElementById('aktifkanKamera');
    const tombolMulai = document.getElementById('mulaiRekam');
    const tombolStop = document.getElementById('hentikanRekam');
    const statusKamera = document.getElementById('statusKamera');
    const inputVideo = document.getElementById('videoUpload');
    const form = document.getElementById('formPemeriksaan');

    const canvas = document.getElementById('canvasDeteksi');
    const statusAI = document.getElementById('statusAI');
    const statusKeseluruhan = document.getElementById('statusKeseluruhan');
    const detailAI = document.getElementById('detailAI');
    const daftarDeteksi = document.getElementById('daftarDeteksi');

    let aliranKamera = null;
    let perekam = null;
    let potonganVideo = [];
    let intervalAI = null;
    let sedangMendeteksi = false;

    const namaAPD = {
        'boots': 'Sepatu keselamatan',
        'gloves': 'Sarung tangan',
        'goggles': 'Kacamata pelindung',
        'helmet': 'Helm keselamatan',
        'vest': 'Rompi reflektif'
    };

    function perbaruiChecklist() {

        const baris = document.querySelectorAll('.baris-apd');
        let jumlahLengkap = 0;

        baris.forEach(function (item) {

            const checkbox = item.querySelector('input');
            const label = item.querySelector('.labelStatus');

            if (checkbox.checked) {

                jumlahLengkap++;

                item.style.background = '#e8f8ee';
                item.style.borderColor = '#b6e7c5';

                label.className = 'status hijau labelStatus';
                label.textContent = 'LENGKAP';

            } else {

                item.style.background = '#feecec';
                item.style.borderColor = '#f3c2c2';

                label.className = 'status merah labelStatus';
                label.textContent = 'BELUM';

            }

        });

        const ringkasan = document.getElementById('ringkasan');

        const semuaLengkap =
            baris.length > 0 && jumlahLengkap === baris.length;

        ringkasan.className = semuaLengkap
            ? 'pesan'
            : 'pesan pesan-error';

        ringkasan.textContent =
            jumlahLengkap + ' dari ' + baris.length +
            ' APD lengkap. ' +
            (semuaLengkap
                ? 'Checklist lengkap.'
                : 'Masih ada APD yang belum dicentang.');

    }

    document.getElementById('daftarApd')
        .addEventListener('change', perbaruiChecklist);

    // Mencocokkan nama APD di database dengan kelas YOLO.
    function cocokkanAPD(nama) {

        const teks = nama.toLowerCase();

        const kataKunci = {
            helmet: ['helm', 'helmet'],
            vest: ['rompi', 'vest'],
            boots: ['sepatu', 'boots'],
            goggles: ['kacamata', 'goggles'],
            gloves: ['sarung tangan', 'gloves']
        };

        for (const [kelas, kata] of Object.entries(kataKunci)) {

            if (kata.some(function (item) {
                return teks.includes(item);
            })) {
                return kelas;
            }

        }

        return null;
    }

    // Memperbarui checklist berdasarkan hasil AI.
    // Status belum_dapat_dinilai tidak mengubah checklist.
    function terapkanHasilChecklist(details) {

        details.forEach(function (hasil) {

            if (
                hasil.status !== 'lengkap' &&
                hasil.status !== 'tidak_lengkap'
            ) {
                return;
            }

            const baris = document.querySelectorAll('.baris-apd');

            baris.forEach(function (item) {

                const nama = item.dataset.apdName || '';
                const kelas = cocokkanAPD(nama);

                if (kelas === hasil.class) {

                    const checkbox = item.querySelector('input');

                    checkbox.checked = hasil.status === 'lengkap';

                }

            });

        });

        perbaruiChecklist();
    }

    function tampilkanHasil(data) {

        const status = data.overall_status;

        const labelStatus = {
            lengkap: 'LENGKAP',
            tidak_lengkap: 'TIDAK LENGKAP',
            belum_dapat_dinilai: 'BELUM DAPAT DINILAI'
        };

        statusKeseluruhan.textContent =
            labelStatus[status] || 'BELUM DAPAT DINILAI';

        statusKeseluruhan.style.fontWeight = 'bold';

        if (status === 'lengkap') {

            statusKeseluruhan.style.color = '#15803d';

        } else if (status === 'tidak_lengkap') {

            statusKeseluruhan.style.color = '#dc2626';

        } else {

            statusKeseluruhan.style.color = '#b45309';

        }

        detailAI.replaceChildren();

        data.details.forEach(function (item) {

            const baris = document.createElement('div');

            baris.style.padding = '10px';
            baris.style.marginBottom = '8px';
            baris.style.border = '1px solid #e0e6ef';
            baris.style.borderRadius = '8px';

            const nama = document.createElement('strong');
            nama.textContent = item.name;

            const statusItem = document.createElement('span');

            statusItem.style.display = 'block';
            statusItem.style.marginTop = '5px';

            const label = {
                lengkap: 'LENGKAP',
                tidak_lengkap: 'TIDAK LENGKAP',
                belum_dapat_dinilai: 'BELUM DAPAT DINILAI'
            };

            statusItem.textContent =
                label[item.status] || item.status;

            statusItem.style.color =
                item.status === 'lengkap'
                    ? '#15803d'
                    : item.status === 'tidak_lengkap'
                        ? '#dc2626'
                        : '#b45309';

            baris.append(nama, statusItem);

            detailAI.appendChild(baris);

        });

        daftarDeteksi.replaceChildren();

        if (!data.detections.length) {

            daftarDeteksi.textContent =
                'Belum ada objek APD yang terdeteksi.';

        } else {

            data.detections.forEach(function (item) {

                const baris = document.createElement('p');

                const persen =
                    (item.confidence * 100).toFixed(1);

                baris.textContent =
                    item.class + ' - Confidence ' + persen + '%';

                daftarDeteksi.appendChild(baris);

            });

        }

        // Checklist hanya diperbarui jika AI memberikan status pasti.
        terapkanHasilChecklist(data.details);

        statusAI.textContent =
            'Deteksi berhasil diperbarui. Threshold: ' +
            data.confidence_threshold;

        statusAI.className = 'pesan';

    }

    // Mengirim satu frame webcam ke FastAPI.
    async function deteksiFrame() {

        if (
            sedangMendeteksi ||
            !aliranKamera ||
            kamera.readyState < 2
        ) {
            return;
        }

        sedangMendeteksi = true;

        try {

            const lebar = kamera.videoWidth;
            const tinggi = kamera.videoHeight;

            if (!lebar || !tinggi) {
                return;
            }

            canvas.width = lebar;
            canvas.height = tinggi;

            const context = canvas.getContext('2d');

            context.drawImage(kamera, 0, 0, lebar, tinggi);

            const gambar = await new Promise(function (resolve) {
                canvas.toBlob(resolve, 'image/jpeg', 0.85);
            });

            if (!gambar) {
                throw new Error('Gagal mengambil gambar webcam.');
            }

            const formData = new FormData();

            formData.append('file', gambar, 'frame-apd.jpg');

            const response = await fetch(API_DETEKSI, {
                method: 'POST',
                body: formData
            });

            if (!response.ok) {

                throw new Error(
                    'API YOLO memberikan status HTTP ' + response.status
                );

            }

            const data = await response.json();

            if (!data.success) {
                throw new Error('Deteksi YOLO gagal.');
            }

            tampilkanHasil(data);

        } catch (error) {

            console.error('Kesalahan deteksi YOLO:', error);

            statusAI.textContent =
                'Gagal menghubungi AI: ' + error.message;

            statusAI.className = 'pesan pesan-error';

        } finally {

            sedangMendeteksi = false;

        }

    }

    function mulaiDeteksiAI() {

        if (intervalAI) {
            clearInterval(intervalAI);
        }

        deteksiFrame();

        intervalAI = setInterval(
            deteksiFrame,
            INTERVAL_DETEKSI
        );

    }

    function hentikanDeteksiAI() {

        if (intervalAI) {
            clearInterval(intervalAI);
            intervalAI = null;
        }

    }

    // Mengaktifkan webcam.
    tombolKamera.addEventListener('click', async function () {

        try {

            aliranKamera =
                await navigator.mediaDevices.getUserMedia({
                    video: true,
                    audio: true
                });

            kamera.srcObject = aliranKamera;

            await kamera.play();

            tombolMulai.disabled = false;
            tombolKamera.disabled = true;

            statusKamera.textContent =
                'Kamera aktif. Deteksi AI sedang dijalankan.';

            statusAI.textContent = 'Menghubungkan ke YOLO...';

            mulaiDeteksiAI();

        } catch (error) {

            console.error(error);

            statusKamera.textContent =
                'Kamera tidak dapat diakses. Periksa izin browser.';

        }

    });

    // Mulai merekam video webcam.
    tombolMulai.addEventListener('click', function () {

        if (!aliranKamera || !window.MediaRecorder) {

            statusKamera.textContent =
                'Perekaman tidak didukung oleh browser ini.';

            return;

        }

        const tipeVideo = [
            'video/webm;codecs=vp9,opus',
            'video/webm;codecs=vp8,opus',
            'video/webm'
        ].find(function (tipe) {
            return MediaRecorder.isTypeSupported(tipe);
        });

        potonganVideo = [];

        perekam = new MediaRecorder(
            aliranKamera,
            tipeVideo ? { mimeType: tipeVideo } : undefined
        );

        perekam.ondataavailable = function (event) {

            if (event.data && event.data.size > 0) {
                potonganVideo.push(event.data);
            }

        };

        perekam.onstop = function () {

            const videoHasil = new Blob(potonganVideo, {
                type: perekam.mimeType || 'video/webm'
            });

            const ekstensi =
                videoHasil.type.includes('mp4') ? 'mp4' : 'webm';

            const fileVideo = new File(
                [videoHasil],
                'pemeriksaan-apd-' + Date.now() + '.' + ekstensi,
                { type: videoHasil.type }
            );

            const transfer = new DataTransfer();

            transfer.items.add(fileVideo);

            inputVideo.files = transfer.files;

            statusKamera.textContent =
                'Video siap dikirim. Klik Simpan Pemeriksaan.';

            tombolMulai.disabled = false;
            tombolStop.disabled = true;

        };

        inputVideo.value = '';

        perekam.start(1000);

        tombolMulai.disabled = true;
        tombolStop.disabled = false;

        statusKamera.textContent = 'Video sedang direkam...';

    });

    tombolStop.addEventListener('click', function () {

        if (perekam && perekam.state !== 'inactive') {
            perekam.stop();
        }

        tombolStop.disabled = true;

    });

    // Pastikan rekaman selesai sebelum form dikirim.
    form.addEventListener('submit', function (event) {

        if (perekam && perekam.state !== 'inactive') {

            event.preventDefault();

            statusKamera.textContent =
                'Hentikan rekaman sebelum menyimpan pemeriksaan.';

            return;

        }

        if (
            inputVideo.files.length > 0 &&
            inputVideo.files[0].size > 100 * 1024 * 1024
        ) {

            event.preventDefault();

            alert('Ukuran video melebihi 100 MB.');

            return;

        }

        const adaYangBelumLengkap = [
            ...document.querySelectorAll(
                '#daftarApd input[type="checkbox"]'
            )
        ].some(function (checkbox) {
            return !checkbox.checked;
        });

        if (
            adaYangBelumLengkap &&
            !confirm(
                'Ada APD yang belum dicentang. Simpan sebagai tidak lengkap?'
            )
        ) {

            event.preventDefault();

        }

    });

    window.addEventListener('beforeunload', function () {

        hentikanDeteksiAI();

        if (aliranKamera) {

            aliranKamera.getTracks().forEach(function (track) {
                track.stop();
            });

        }

    });

    perbaruiChecklist();

});

</script>
@endpush