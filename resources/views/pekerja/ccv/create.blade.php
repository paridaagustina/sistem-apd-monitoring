@extends('layouts.app')

@section('title', 'Formulir CCV')

@section('content')

<style>
    .ccv-wrapper {
        width: 100%;
        max-width: 1100px;
        margin: 10px auto 35px;
        padding: 0;
        color: #172b4d;
    }

    .ccv-wrapper * { box-sizing: border-box; }

    /* HEADER */
    .ccv-hero {
        position: relative;
        overflow: hidden;
        padding: 30px 35px;
        margin-bottom: 25px;
        border-radius: 17px;
        color: #fff;
        background: linear-gradient(115deg, #1746bd 0%, #2563d9 58%, #347df1 100%);
        box-shadow: 0 10px 25px rgba(37, 99, 235, .14);
    }

    .ccv-hero::before,
    .ccv-hero::after {
        content: "";
        position: absolute;
        border: 25px solid rgba(255,255,255,.07);
        border-radius: 50%;
        pointer-events: none;
    }

    .ccv-hero::before {
        width: 210px;
        height: 210px;
        right: -35px;
        top: -105px;
    }

    .ccv-hero::after {
        width: 130px;
        height: 130px;
        right: 190px;
        bottom: -100px;
    }

    .ccv-hero-content { position: relative; z-index: 1; }

    .ccv-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 13px;
        margin-bottom: 17px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.13);
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .ccv-hero-badge span {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #4ade80;
    }

    .ccv-hero h2 {
        margin: 0 0 9px;
        color: #fff;
        font-size: 27px;
        font-weight: 800;
    }

    .ccv-hero p {
        max-width: 750px;
        margin: 0;
        color: rgba(255,255,255,.91);
        font-size: 13px;
        line-height: 1.8;
    }

    .ccv-badge {
        display: inline-block;
        margin-top: 15px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 7px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
    }

    .ccv-alert {
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .ccv-alert ul { margin: 8px 0 0 18px; padding: 0; }

    /* CARD */
    .ccv-card {
        padding: 25px;
        margin-bottom: 22px;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(15,23,42,.035);
    }

    .ccv-card h5 {
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 0 0 23px;
        color: #172b4d;
        font-size: 16px;
        font-weight: 750;
    }

    .section-number {
        display: inline-flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: #eaf2ff;
        color: #2563eb;
        font-size: 13px;
        font-weight: 800;
    }

    /* FORM */
    .ccv-grid {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 19px;
    }

    .ccv-field { min-width: 0; }
    .ccv-field.full-width { grid-column: 1/-1; }

    .ccv-label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 13px;
        font-weight: 650;
    }

    .required-mark { color: #dc2626; font-weight: 800; }

    .ccv-input,
    .ccv-select {
        display: block;
        width: 100%;
        min-height: 43px;
        padding: 10px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #172b4d;
        font-size: 13px;
    }

    .ccv-input:focus,
    .ccv-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,.12);
    }

    .ccv-input[readonly] {
        background: #f1f5f9;
        color: #475569;
        cursor: not-allowed;
    }

    /* PETUNJUK */
    .risk-description {
        padding: 17px 19px;
        margin-bottom: 22px;
        border: 1px solid #dbeafe;
        border-radius: 9px;
        background: #eff6ff;
        color: #334155;
        font-size: 13px;
        line-height: 1.8;
    }

    .risk-description p { margin: 0 0 12px; }
    .risk-description p:last-child { margin-bottom: 0; }

    /* PERTANYAAN */
    .question {
        padding: 20px 0;
        border-bottom: 1px solid #e9eef5;
    }

    .question:first-child { padding-top: 0; }
    .question:last-child { border-bottom: 0; }

    .question-title {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-bottom: 15px;
        color: #26374f;
        font-size: 13px;
        line-height: 1.7;
        font-weight: 650;
    }

    .question-number {
        display: inline-flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 25px;
        height: 25px;
        border-radius: 7px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 11px;
        font-weight: 800;
    }

    .answer-options {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-left: 34px;
    }

    .answer-options.vertical {
        flex-direction: column;
        gap: 9px;
    }

    .answer-option {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        min-width: 110px;
        padding: 10px 15px;
        border: 1px solid #dbe3ed;
        border-radius: 8px;
        background: #fff;
        color: #334155;
        font-size: 13px;
        cursor: pointer;
        transition: .2s;
    }

    .answer-option:hover {
        border-color: #93c5fd;
        background: #f8fbff;
    }

    .answer-option:has(input:checked) {
        border-color: #3b82f6;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .answer-option input {
        width: 15px;
        height: 15px;
        margin: 0;
        flex-shrink: 0;
        accent-color: #2563eb;
    }

    /* BUKTI FOTO */
    .evidence-box {
        padding: 15px;
        margin: 17px 0 0 34px;
        border: 1px dashed #93a4bb;
        border-radius: 9px;
        background: #f8fafc;
    }

    .evidence-label {
        display: block;
        margin-bottom: 10px;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
    }

    .ccv-file {
        display: block;
        width: 100%;
        color: #475569;
        font-size: 12px;
    }

    .ccv-file::file-selector-button {
        padding: 9px 13px;
        margin-right: 10px;
        border: 0;
        border-radius: 7px;
        background: #eaf2ff;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .evidence-help {
        display: block;
        margin-top: 9px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.6;
    }

    /* KAMERA */
    .camera-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 12px;
    }

    .camera-button,
    .remove-photo-button {
        padding: 10px 14px;
        border: 0;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .camera-button { background: #2563eb; color: #fff; }
    .camera-button:hover { background: #1d4ed8; }
    .remove-photo-button { background: #fee2e2; color: #b91c1c; }

    .photo-preview { display: none; margin-top: 13px; }

    .photo-preview img {
        display: block;
        width: 260px;
        max-width: 100%;
        max-height: 220px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #fff;
        object-fit: contain;
    }

    .photo-preview small {
        display: block;
        margin-top: 6px;
        color: #64748b;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    /* MODAL KAMERA */
    .camera-modal {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 15px;
        background: rgba(15,23,42,.82);
    }

    .camera-modal.show { display: flex; }

    .camera-dialog {
        width: 100%;
        max-width: 600px;
        padding: 18px;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 15px 50px rgba(0,0,0,.3);
    }

    .camera-dialog-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }

    .camera-dialog-header h4 {
        margin: 0;
        color: #172b4d;
        font-size: 16px;
    }

    .camera-close {
        width: 34px;
        height: 34px;
        border: 0;
        border-radius: 8px;
        background: #fee2e2;
        color: #b91c1c;
        font-size: 20px;
        cursor: pointer;
    }

    #cameraVideo {
        display: block;
        width: 100%;
        min-height: 220px;
        max-height: 65vh;
        border-radius: 10px;
        background: #0f172a;
        object-fit: contain;
    }

    .camera-status {
        margin: 10px 0;
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
    }

    .camera-modal-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 9px;
        margin-top: 12px;
    }

    .camera-capture,
    .camera-cancel {
        padding: 11px 18px;
        border: 0;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .camera-capture { background: #16a34a; color: #fff; }
    .camera-cancel { background: #e2e8f0; color: #334155; }

    /* PENYELESAIAN */
    .closing-info {
        padding: 15px 17px;
        margin-bottom: 20px;
        border: 1px solid #bbf7d0;
        border-radius: 9px;
        background: #f0fdf4;
        color: #166534;
        font-size: 12px;
        line-height: 1.8;
    }

    /* NAVIGASI */
    .ccv-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        margin: 25px 0 40px;
    }

    .btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 11px 22px;
        border: 0;
        border-radius: 8px;
        background: #2563eb;
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-submit:hover { background: #1d4ed8; }
    .btn-submit:disabled { opacity: .65; cursor: not-allowed; }
    .btn-back { background: #64748b; }
    .btn-back:hover { background: #475569; }

    .rc-section,
    .closing-section { display: none; }

    fieldset:disabled { opacity: .65; }

    @media(max-width:700px) {
        .ccv-wrapper { margin-top: 5px; padding: 0 2px; }
        .ccv-hero { padding: 24px 20px; border-radius: 13px; }
        .ccv-hero h2 { font-size: 21px; }
        .ccv-hero p { font-size: 12px; }
        .ccv-card { padding: 18px 15px; }
        .ccv-grid { grid-template-columns: 1fr; gap: 16px; }
        .ccv-field.full-width { grid-column: auto; }
        .answer-options,
        .evidence-box { margin-left: 0; }
        .question-title { font-size: 12px; }
        .answer-option { min-width: 100px; }

        .ccv-actions {
            position: sticky;
            bottom: 10px;
            z-index: 20;
            padding: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: rgba(255,255,255,.96);
            box-shadow: 0 3px 15px rgba(15,23,42,.1);
        }

        .btn-submit { flex: 1; }
        .camera-dialog { padding: 13px; }
    }
</style>

<div class="ccv-wrapper">

    {{-- HEADER --}}
    <div class="ccv-hero">
        <div class="ccv-hero-content">
            <div class="ccv-hero-badge">
                <span></span>
                SAFETY MONITORING
            </div>

            <h2>Critical Control Verification</h2>

            <p>
                Lengkapi observasi keselamatan pekerjaan berdasarkan kondisi aktual
                di lapangan. Pilih Risk Containment, jawab seluruh pertanyaan,
                dan sertakan foto bukti untuk mendukung hasil pemeriksaan.
            </p>

            <span class="ccv-badge">🛡️ UID KALSELTENG</span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success ccv-alert">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger ccv-alert">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger ccv-alert">
            <strong>Periksa kembali formulir:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pekerja.ccv.store') }}"
          method="POST"
          enctype="multipart/form-data"
          id="ccvForm">

        @csrf

        {{-- 01. IDENTITAS OBSERVER --}}
        <div class="ccv-card" id="identitySection">
            <h5>
                <span class="section-number">01</span>
                Identitas Observer
            </h5>

            <div class="ccv-grid">
                <div class="ccv-field">
                    <label class="ccv-label">
                        Unit Induk <span class="required-mark">*</span>
                    </label>

                    <input type="text"
                           name="unit_induk"
                           class="ccv-input"
                           value="{{ old('unit_induk', 'UID KALSELTENG') }}"
                           readonly>
                </div>

                <div class="ccv-field">
                    <label class="ccv-label">
                        Nama Observer <span class="required-mark">*</span>
                    </label>

                    <input type="text"
                           name="observer_name"
                           class="ccv-input"
                           placeholder="Masukkan nama observer"
                           value="{{ old('observer_name', auth()->user()->name) }}"
                           required>
                </div>

                <div class="ccv-field">
                    <label class="ccv-label">
                        Perusahaan <span class="required-mark">*</span>
                    </label>

                    <select name="company" class="ccv-select" required>
                        <option value="">Pilih Perusahaan</option>

                        @foreach([
                            'PLN',
                            'PLN Electricity Service',
                            'PT GRAHA ARTHA',
                            'PT TUBP',
                            'PT Banua Jaya Mandiri',
                            'PT BUJB',
                            'PT Ichlas Energi Teknik',
                            'PT Bintang Perkasa Teknik',
                            'PT CTP',
                            'PT SSE',
                            'PT TBL',
                            'PT TEC',
                            'PT RSM',
                            'Other'
                        ] as $company)
                            <option value="{{ $company }}"
                                {{ old('company') == $company ? 'selected' : '' }}>
                                {{ $company }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="ccv-field">
                    <label class="ccv-label">
                        Jabatan/Posisi Observer <span class="required-mark">*</span>
                    </label>

                    <select name="position" class="ccv-select" required>
                        <option value="">Pilih Jabatan</option>

                        @foreach([
                            'Pengawas/Koordinator Pekerjaan',
                            'Pelaksana Pekerjaan',
                            'K3L',
                            'Management (Asisten Manager Keatas)',
                            'Other'
                        ] as $position)
                            <option value="{{ $position }}"
                                {{ old('position') == $position ? 'selected' : '' }}>
                                {{ $position }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="ccv-field full-width">
                    <label class="ccv-label">Pekerjaan pada Bagian</label>

                    <select name="department" class="ccv-select">
                        <option value="">Pilih Bagian Pekerjaan</option>

                        @foreach([
                            'Bagian Jaringan',
                            'Bagian Transaksi Energi',
                            'Bagian Konstruksi',
                            'Bagian Pemasaran & Pelayanan Pelanggan',
                            'Bagian Pemeliharaan',
                            'Bagian Opsdis',
                            'Bagian Pemeliharaan GI 20 kV',
                            'Bagian Fasilitas operasi'
                        ] as $department)
                            <option value="{{ $department }}"
                                {{ old('department') == $department ? 'selected' : '' }}>
                                {{ $department }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- 02. INFORMASI PEKERJAAN --}}
        <div class="ccv-card" id="workInformationSection">
            <h5>
                <span class="section-number">02</span>
                Informasi Pekerjaan
            </h5>

            <div class="ccv-grid">
                <div class="ccv-field">
                    <label class="ccv-label">
                        Lokasi Pekerjaan <span class="required-mark">*</span>
                    </label>

                    <input type="text"
                           name="work_location"
                           class="ccv-input"
                           placeholder="Masukkan lokasi pekerjaan"
                           value="{{ old('work_location') }}"
                           required>
                </div>

                <div class="ccv-field">
                    <label class="ccv-label">Nomor Work Order (WO/PO/WP)</label>

                    <input type="text"
                           name="work_order_number"
                           class="ccv-input"
                           placeholder="Masukkan nomor WO/PO/WP"
                           value="{{ old('work_order_number') }}">
                </div>

                <div class="ccv-field">
                    <label class="ccv-label">
                        Nama Unit Pelaksana <span class="required-mark">*</span>
                    </label>

                    <select name="executing_unit"
                            id="executingUnit"
                            class="ccv-select"
                            required>
                        <option value="">Pilih Unit Pelaksana</option>

                        @foreach([
                            'UP3 BANJARMASIN',
                            'UP3 PALANGKARAYA',
                            'UP3 BARABAI',
                            'UP3 KUALA KAPUAS',
                            'UP3 TANAH BUMBU',
                            'UP3 PANGKALAN BUN',
                            'UP2D KALSELTENG',
                            'UP2K KALSEL',
                            'UP2K KALTENG',
                            'KANTOR UID KALSELTENG'
                        ] as $unit)
                            <option value="{{ $unit }}"
                                {{ old('executing_unit') == $unit ? 'selected' : '' }}>
                                {{ $unit }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="ccv-field">
                    <label class="ccv-label">Nama Unit Layanan Pelanggan</label>

                    <select name="customer_service_unit"
                            id="customerServiceUnit"
                            class="ccv-select"
                            disabled>
                        <option value="">Pilih UP3 terlebih dahulu</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- 03. PILIH RC --}}
        <div class="ccv-card" id="riskSelectionSection">
            <h5>
                <span class="section-number">03</span>
                RC - Risk Containment
            </h5>

            <div class="risk-description">
                <p>
                    Mohon pengisian berdasarkan
                    <strong>kondisi aktual di lapangan</strong>.
                    Observasi ini dilakukan untuk mendapatkan data risiko yang terjadi
                    di lapangan/area pekerjaan. Data yang Anda masukkan akan sangat
                    berguna untuk mengendalikan risiko pekerjaan dan mencegah
                    terjadinya kecelakaan kerja.
                </p>

                <p>
                    <strong>Catatan Pengisian:</strong><br>
                    <strong>Ya</strong>, apabila kondisi aktual pekerjaan sesuai
                    dengan daftar observasi yang ditanyakan.<br>
                    <strong>Tidak</strong>, apabila kondisi aktual pekerjaan tidak
                    sesuai dengan daftar observasi yang ditanyakan.
                </p>
            </div>

            <div class="question">
                <div class="question-title">
                    Terdapat personil yang berperan sebagai fungsi pengawas
                    pada pekerjaan
                    <span class="required-mark">*</span>
                </div>

                <div class="answer-options vertical">
                    <label class="answer-option">
                        <input type="radio"
                               name="supervisor_present"
                               value="ya"
                               {{ old('supervisor_present') == 'ya' ? 'checked' : '' }}
                               required>
                        <span>YA</span>
                    </label>

                    <label class="answer-option">
                        <input type="radio"
                               name="supervisor_present"
                               value="tidak"
                               {{ old('supervisor_present') == 'tidak' ? 'checked' : '' }}
                               required>
                        <span>TIDAK</span>
                    </label>
                </div>
            </div>

            <div class="question">
                <div class="question-title">
                    Pilih salah satu dari Top 3 Risk Containment (RC)
                    yang akan Anda observasi.
                    <span class="required-mark">*</span>
                </div>

                <div class="answer-options vertical">
                    @foreach([
                        'RC1' => 'RC1 - Bekerja Pada Jaringan Tidak Bertegangan',
                        'RC2' => 'RC2 - Bekerja Pada Ketinggian',
                        'RC3' => 'RC3 - Bekerja Pada Jaringan Bertegangan'
                    ] as $value => $label)
                        <label class="answer-option">
                            <input type="radio"
                                   name="selected_rc"
                                   value="{{ $value }}"
                                   {{ old('selected_rc') == $value ? 'checked' : '' }}
                                   required>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        
{{-- 04. RC1 --}}
<div class="ccv-card rc-section" id="sectionRC1">
    <h5>
        <span class="section-number">04</span>
        RC1 - Bekerja Pada Jaringan Tidak Bertegangan
    </h5>

    <fieldset id="fieldsetRC1"
              style="border:0;padding:0;margin:0;"
              disabled>

        @foreach($questions as $index => $question)
            @if($index < 4)

                <div class="question">
                    <div class="question-title">
                        <span class="question-number">
                            {{ $index < 3 ? $index + 1 : 5 }}
                        </span>

                        <span>{{ $question['text'] }}</span>
                        <span class="required-mark">*</span>
                    </div>

                    <div class="answer-options">
                        <label class="answer-option">
                            <input type="radio"
                                   name="answers[{{ $question['key'] }}]"
                                   value="ya"
                                   {{ old('answers.'.$question['key']) == 'ya' ? 'checked' : '' }}
                                   required>
                            <span>Ya</span>
                        </label>

                        <label class="answer-option">
                            <input type="radio"
                                   name="answers[{{ $question['key'] }}]"
                                   value="tidak"
                                   {{ old('answers.'.$question['key']) == 'tidak' ? 'checked' : '' }}
                                   required>
                            <span>Tidak</span>
                        </label>
                    </div>

                    {{-- FOTO BUKTI UNTUK APD DAN GROUNDING --}}
                    @if(!empty($question['evidence']) && $question['evidence'] !== 'rc1_pelaksanaan')
                        <div class="evidence-box">
                            <label class="evidence-label">
                                📷
                                @if($question['key'] === 'rc1_grounding')
                                    Foto Memasang Grounding pada jaringan (lokasi pekerjaan)
                                @else
                                    Foto Bukti Penggunaan APD
                                @endif

                                <span class="required-mark">*</span>
                            </label>

                            <input type="file"
                                   name="evidence[{{ $question['evidence'] }}]"
                                   class="ccv-file"
                                   accept="image/jpeg,image/png,image/webp"
                                   required>

                            <small class="evidence-help">
                                Ambil foto menggunakan kamera atau upload foto.
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.
                            </small>
                        </div>
                    @endif
                </div>

                {{-- FOTO CEK TEGANGAN: HANYA SATU KALI --}}
                @if($question['key'] === 'rc1_cek_tegangan')
                    <div class="question">
                        <div class="question-title">
                            <span class="question-number">4</span>
                            <span>Foto Cek Tegangan</span>
                            <span class="required-mark">*</span>
                        </div>

                        <div class="evidence-box">
                            <label class="evidence-label">
                                📷 Foto Cek Tegangan
                                <span class="required-mark">*</span>
                            </label>

                            <input type="file"
                                   name="evidence[rc1_cek_tegangan]"
                                   class="ccv-file"
                                   accept="image/jpeg,image/png,image/webp"
                                   required>

                            <small class="evidence-help">
                                Upload 1 foto hasil pengecekan tegangan menggunakan
                                alat ukur atau detector tegangan.
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.
                            </small>
                        </div>
                    </div>
                @endif

            @endif
        @endforeach

        {{-- FOTO PELAKSANAAN PEKERJAAN RC1 --}}
        <div class="question">
            <div class="question-title">
                <span class="question-number">📷</span>
                <span>Foto Pelaksanaan Pekerjaan (RC 1)</span>
                <span class="required-mark">*</span>
            </div>

            <div class="evidence-box" style="margin-left:0;">
                <label class="evidence-label">
                    📷 Foto Pelaksanaan Pekerjaan (RC 1)
                    <span class="required-mark">*</span>
                </label>

                <input type="file"
                       name="evidence[rc1_pelaksanaan]"
                       class="ccv-file"
                       accept="image/jpeg,image/png,image/webp"
                       required>

                <small class="evidence-help">
                    Upload 1 foto pelaksanaan pekerjaan RC1.
                    Ambil foto menggunakan kamera atau upload foto.
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.
                </small>
            </div>
        </div>

    </fieldset>
</div>


        
{{-- 05. RC2 --}}
<div class="ccv-card rc-section" id="sectionRC2">
    <h5>
        <span class="section-number">05</span>
        RC2 - Bekerja Pada Ketinggian
    </h5>

    <p style="font-size:13px;color:#475569;margin-bottom:20px;">
        Observasi CCV: Bekerja Pada Ketinggian
    </p>

    <fieldset id="fieldsetRC2"
              style="border:0;padding:0;margin:0;"
              disabled>

        @foreach($questionsRC2 as $index => $question)
    <div class="question">

        @if(($question['type'] ?? null) === 'evidence')

            <div class="question-title">
                <span class="question-number">📷</span>
                <span>{{ $question['text'] }}</span>
                <span class="required-mark">*</span>
            </div>

            <div class="evidence-box" style="margin-left:0;">
                <label class="evidence-label">
                    📷 {{ $question['text'] }}
                    <span class="required-mark">*</span>
                </label>

                <input type="file"
                       name="evidence[{{ $question['evidence'] }}]"
                       class="ccv-file"
                       accept="image/jpeg,image/png,image/webp"
                       required>

                <small class="evidence-help">
                    Ambil foto menggunakan kamera atau upload foto.
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.
                </small>
            </div>

        @else

            <div class="question-title">
                <span class="question-number">{{ $index + 1 }}</span>
                <span>{{ $question['text'] }}</span>
                <span class="required-mark">*</span>
            </div>

            <div class="answer-options">
                <label class="answer-option">
                    <input type="radio"
                           name="rc2_answers[{{ $question['key'] }}]"
                           value="ya"
                           {{ old('rc2_answers.'.$question['key']) == 'ya' ? 'checked' : '' }}
                           required>
                    <span>Ya</span>
                </label>

                <label class="answer-option">
                    <input type="radio"
                           name="rc2_answers[{{ $question['key'] }}]"
                           value="tidak"
                           {{ old('rc2_answers.'.$question['key']) == 'tidak' ? 'checked' : '' }}
                           required>
                    <span>Tidak</span>
                </label>
            </div>

            @if(!empty($question['evidence']) && $question['evidence'] !== 'rc2_pelaksanaan')
    <div class="evidence-box">
        <label class="evidence-label">
            📷 Foto Bukti
            @if(!empty($question['evidence_required']))
                <span class="required-mark">*</span>
            @endif
        </label>

        <input type="file"
               name="evidence[{{ $question['evidence'] }}]"
               class="ccv-file"
               accept="image/jpeg,image/png,image/webp"
               {{ !empty($question['evidence_required']) ? 'required' : '' }}>

        <small class="evidence-help">
            Ambil foto menggunakan kamera atau upload foto.
            JPG, JPEG, PNG, WEBP. Maksimal 10 MB.
        </small>
    </div>
@endif

        @endif
    </div>
@endforeach

        {{-- FOTO PELAKSANAAN PEKERJAAN RC2 --}}
        <div class="question">
            <div class="question-title">
                <span class="question-number">📷</span>
                <span>Foto Pelaksanaan Pekerjaan (RC2)</span>
                <span class="required-mark">*</span>
            </div>

            <div class="evidence-box" style="margin-left:0;">
                <label class="evidence-label">
                    📷 Foto Pelaksanaan Pekerjaan (RC2)
                    <span class="required-mark">*</span>
                </label>

                <input type="file"
                       name="evidence[rc2_pelaksanaan]"
                       class="ccv-file"
                       accept="image/jpeg,image/png,image/webp"
                       required>

                <small class="evidence-help">
                    Upload foto dokumentasi pelaksanaan pekerjaan RC2.
                    Foto dapat diambil langsung menggunakan kamera
                    atau diunggah dari perangkat.
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.
                </small>
            </div>
        </div>

    </fieldset>
</div>


        {{-- 06. RC3 --}}
        <div class="ccv-card rc-section" id="sectionRC3">
            <h5>
                <span class="section-number">06</span>
                RC3 - Bekerja Pada Jaringan Bertegangan
            </h5>

            <p style="font-size:13px;color:#475569;margin-bottom:20px;">
                Observasi CCV: Bekerja Pada Jaringan Bertegangan
            </p>

            <fieldset id="fieldsetRC3"
                      style="border:0;padding:0;margin:0;"
                      disabled>

                @foreach($questionsRC3 as $index => $question)
    <div class="question">

        @if(($question['type'] ?? null) === 'evidence')

            <div class="question-title">
                <span class="question-number">📷</span>
                <span>{{ $question['text'] }}</span>
                <span class="required-mark">*</span>
            </div>

            <div class="evidence-box" style="margin-left:0;">
                <label class="evidence-label">
                    📷 {{ $question['text'] }}
                    <span class="required-mark">*</span>
                </label>

                <input type="file"
                       name="evidence[{{ $question['evidence'] }}]"
                       class="ccv-file"
                       accept="image/jpeg,image/png,image/webp"
                       required>

                <small class="evidence-help">
                    Ambil foto menggunakan kamera atau upload foto.
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.
                </small>
            </div>

        @else

            <div class="question-title">
                <span class="question-number">{{ $index + 1 }}</span>
                <span>{{ $question['text'] }}</span>
                <span class="required-mark">*</span>
            </div>

            <div class="answer-options">
                <label class="answer-option">
                    <input type="radio"
                           name="rc3_answers[{{ $question['key'] }}]"
                           value="ya"
                           {{ old('rc3_answers.'.$question['key']) == 'ya' ? 'checked' : '' }}
                           required>
                    <span>Ya</span>
                </label>

                <label class="answer-option">
                    <input type="radio"
                           name="rc3_answers[{{ $question['key'] }}]"
                           value="tidak"
                           {{ old('rc3_answers.'.$question['key']) == 'tidak' ? 'checked' : '' }}
                           required>
                    <span>Tidak</span>
                </label>
            </div>

            @if(!empty($question['evidence']) && $question['evidence'] !== 'rc3_pelaksanaan')
                <div class="evidence-box">
                    <label class="evidence-label">📷 Foto Bukti</label>

                    <input type="file"
                           name="evidence[{{ $question['evidence'] }}]"
                           class="ccv-file"
                           accept="image/jpeg,image/png,image/webp">

                    <small class="evidence-help">
                        Ambil foto menggunakan kamera atau upload foto.
                        JPG, JPEG, PNG, WEBP. Maksimal 10 MB.
                    </small>
                </div>
            @endif

        @endif
    </div>
@endforeach

                <div class="question">
                    <div class="question-title">
                        <span class="question-number">📸</span>
                        Dokumentasi Pelaksanaan Pekerjaan RC3
                    </div>

                    <div class="evidence-box" style="margin-left:0;">
                        <label class="evidence-label">Foto Pelaksanaan</label>

                        <input type="file"
                               name="evidence[rc3_pelaksanaan]"
                               class="ccv-file"
                               accept="image/jpeg,image/png,image/webp">

                        <small class="evidence-help">
                            Ambil foto menggunakan kamera atau upload foto.
                            JPG, JPEG, PNG, WEBP. Maksimal 10 MB.
                        </small>
                    </div>
                </div>

            </fieldset>
        </div>

        {{-- 07. SELESAI PEKERJAAN --}}
        <div class="ccv-card closing-section" id="sectionClosing">
            <h5>
                <span class="section-number">07</span>
                Selesai Pekerjaan
            </h5>

            <div class="closing-info">
                <strong>Konfirmasi penyelesaian pekerjaan</strong><br>
                Jawab pertanyaan berikut berdasarkan kondisi aktual setelah
                pekerjaan selesai dilakukan.
            </div>

            @foreach(['RC1','RC2','RC3'] as $rc)
                <fieldset id="closingFieldset{{ $rc }}"
                          class="closing-fieldset"
                          style="border:0;padding:0;margin:0;display:none;"
                          disabled>

                    @if(isset($closingQuestions[$rc]))
                        @foreach($closingQuestions[$rc] as $index => $closingQuestion)
    <div class="question">
        <div class="question-title">
            <span class="question-number">{{ $index + 1 }}</span>
            <span>{{ $closingQuestion['text'] }}</span>
            <span class="required-mark">*</span>
        </div>

        <div class="answer-options vertical">

            @if(str_ends_with($closingQuestion['key'], '_other_risk'))

                @foreach($closingQuestion['options'] as $option)
                    <label class="answer-option">
                        <input type="checkbox"
                               class="other-risk-option"
                               name="closing_answers[{{ $closingQuestion['key'] }}][]"
                               value="{{ $option }}"
                               {{ in_array($option, (array) old('closing_answers.'.$closingQuestion['key'], [])) ? 'checked' : '' }}>

                        <span>{{ $option }}</span>
                    </label>
                @endforeach

            @else

                @foreach($closingQuestion['options'] as $option)
                    <label class="answer-option">
                        <input type="radio"
                               name="closing_answers[{{ $closingQuestion['key'] }}]"
                               value="{{ $option }}"
                               {{ old('closing_answers.'.$closingQuestion['key']) == $option ? 'checked' : '' }}
                               required>

                        <span>{{ $option }}</span>
                    </label>
                @endforeach

            @endif

        </div>
    </div>
@endforeach
                    @endif

                </fieldset>
            @endforeach

            {{-- OBSERVASI RISIKO TAMBAHAN --}}
            <div id="followupSection" style="display:none;">

                <div class="closing-info">
                    <strong>Observasi Risiko Tambahan</strong><br>
                    Lengkapi pertanyaan berikut berdasarkan jenis risiko tambahan
                    yang masih terdapat pada pekerjaan.
                </div>

                @foreach([
                    'RC1' => $questions,
                    'RC2' => $questionsRC2,
                    'RC3' => $questionsRC3
                ] as $followRC => $followQuestions)

                    <fieldset id="followupFieldset{{ $followRC }}"
                              class="followup-fieldset"
                              style="display:none;border:0;padding:0;margin:0;"
                              disabled>

                        <h5 style="margin:20px 0;">
                            Observasi Tambahan - {{ $followRC }}
                        </h5>

                        @foreach($followQuestions as $index => $question)
    <div class="question">

        @if(($question['type'] ?? null) === 'evidence')

            <div class="question-title">
                <span class="question-number">📷</span>
                <span>{{ $question['text'] }}</span>
                <span class="required-mark">*</span>
            </div>

            <div class="evidence-box" style="margin-left:0;">
                <label class="evidence-label">
                    📷 {{ $question['text'] }}
                    <span class="required-mark">*</span>
                </label>

                <input type="file"
                       name="evidence[{{ $question['evidence'] }}]"
                       class="ccv-file"
                       accept="image/jpeg,image/png,image/webp"
                       {{ !empty($question['evidence_required']) ? 'required' : '' }}>

                <small class="evidence-help">
                    Ambil foto menggunakan kamera atau upload foto.
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.
                </small>
            </div>

        @else

            <div class="question-title">
                <span class="question-number">{{ $index + 1 }}</span>
                <span>{{ $question['text'] }}</span>
                <span class="required-mark">*</span>
            </div>

            <div class="answer-options">
                <label class="answer-option">
                    <input type="radio"
                           name="followup_answers[{{ $followRC }}][{{ $question['key'] }}]"
                           value="ya"
                           {{ old('followup_answers.'.$followRC.'.'.$question['key']) == 'ya' ? 'checked' : '' }}
                           required>
                    <span>Ya</span>
                </label>

                <label class="answer-option">
                    <input type="radio"
                           name="followup_answers[{{ $followRC }}][{{ $question['key'] }}]"
                           value="tidak"
                           {{ old('followup_answers.'.$followRC.'.'.$question['key']) == 'tidak' ? 'checked' : '' }}
                           required>
                    <span>Tidak</span>
                </label>
            </div>

            @if(!empty($question['evidence']))
                <div class="evidence-box">
                    <label class="evidence-label">
                        📷 Foto Bukti
                        @if(!empty($question['evidence_required']))
                            <span class="required-mark">*</span>
                        @endif
                    </label>

                    <input type="file"
                           name="evidence[{{ $question['evidence'] }}]"
                           class="ccv-file"
                           accept="image/jpeg,image/png,image/webp"
                           {{ !empty($question['evidence_required']) ? 'required' : '' }}>

                    <small class="evidence-help">
                        Ambil foto menggunakan kamera atau upload foto.
                        JPG, JPEG, PNG, WEBP. Maksimal 10 MB.
                    </small>
                </div>
            @endif

        @endif

    </div>
@endforeach

                    </fieldset>
                @endforeach
            </div>
        </div>

        {{-- NAVIGASI FORM --}}
        <div class="ccv-actions">
            <button type="button"
                    class="btn-submit btn-back"
                    id="backButton"
                    style="display:none;">
                ← Kembali
            </button>

            <button type="button"
                    class="btn-submit"
                    id="nextButton">
                Berikutnya →
            </button>
        </div>

    </form>
</div>

{{-- MODAL KAMERA --}}
<div class="camera-modal" id="cameraModal" aria-hidden="true">
    <div class="camera-dialog">

        <div class="camera-dialog-header">
            <h4>📷 Ambil Foto Bukti</h4>

            <button type="button"
                    class="camera-close"
                    id="closeCameraButton">
                &times;
            </button>
        </div>

        <video id="cameraVideo"
               autoplay
               playsinline
               muted></video>

        <div class="camera-status" id="cameraStatus">
            Menghubungkan kamera...
        </div>

        <div class="camera-modal-actions">
            <button type="button"
                    class="camera-cancel"
                    id="cancelCameraButton">
                Batal
            </button>

            <button type="button"
                    class="camera-capture"
                    id="capturePhotoButton"
                    disabled>
                Ambil Foto
            </button>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('ccvForm');
    const nextButton = document.getElementById('nextButton');
    const backButton = document.getElementById('backButton');

    const executingUnit = document.getElementById('executingUnit');
    const customerServiceUnit = document.getElementById('customerServiceUnit');

    const closingSection = document.getElementById('sectionClosing');
    const followupSection = document.getElementById('followupSection');

    const cameraModal = document.getElementById('cameraModal');
    const cameraVideo = document.getElementById('cameraVideo');
    const cameraStatus = document.getElementById('cameraStatus');
    const capturePhotoButton = document.getElementById('capturePhotoButton');

    let activeFileInput = null;
    let cameraStream = null;
    let currentStep = 1;
    let isSubmitting = false;

    const sections = {
        RC1: {
            section: document.getElementById('sectionRC1'),
            fieldset: document.getElementById('fieldsetRC1'),
            closing: document.getElementById('closingFieldsetRC1')
        },
        RC2: {
            section: document.getElementById('sectionRC2'),
            fieldset: document.getElementById('fieldsetRC2'),
            closing: document.getElementById('closingFieldsetRC2')
        },
        RC3: {
            section: document.getElementById('sectionRC3'),
            fieldset: document.getElementById('fieldsetRC3'),
            closing: document.getElementById('closingFieldsetRC3')
        }
    };

    /*
     * Jika validasi Laravel gagal, kembalikan pengguna
     * ke tahapan yang memiliki kesalahan.
     */
    const errorKeys = @json($errors->keys());
    const oldSelectedRC = @json(old('selected_rc'));

    if (errorKeys.length > 0 && oldSelectedRC) {
        const hasFollowupError = errorKeys.some(function (key) {
            return key.startsWith('followup_answers.');
        });

        const hasClosingError = errorKeys.some(function (key) {
            return key.startsWith('closing_answers.');
        });

        if (hasFollowupError) {
            currentStep = 4;
        } else if (hasClosingError) {
            currentStep = 3;
        } else {
            currentStep = 2;
        }
    }

    // =====================================================
    // KAMERA DAN PREVIEW FOTO
    // =====================================================

    function showPhotoPreview(input, file) {
        const preview = input.parentElement.querySelector('.photo-preview');

        if (!preview) return;

        const image = preview.querySelector('img');
        const fileName = preview.querySelector('small');

        if (preview.dataset.objectUrl) {
            URL.revokeObjectURL(preview.dataset.objectUrl);
            delete preview.dataset.objectUrl;
        }

        if (!file) {
            preview.style.display = 'none';
            image.removeAttribute('src');
            fileName.textContent = '';
            return;
        }

        const objectUrl = URL.createObjectURL(file);
        preview.dataset.objectUrl = objectUrl;

        image.src = objectUrl;
        fileName.textContent = 'Foto dipilih: ' + file.name;
        preview.style.display = 'block';
    }

    function prepareCameraInputs() {
        const fileInputs = form.querySelectorAll('input[type="file"].ccv-file');

        fileInputs.forEach(function (input) {

            if (input.dataset.cameraReady === 'true') return;

            input.dataset.cameraReady = 'true';

            const actions = document.createElement('div');
            actions.className = 'camera-actions';

            const cameraButton = document.createElement('button');
            cameraButton.type = 'button';
            cameraButton.className = 'camera-button';
            cameraButton.textContent = '📷 Ambil Foto';

            const preview = document.createElement('div');
            preview.className = 'photo-preview';
            preview.innerHTML = '<img alt="Pratinjau foto bukti"><small></small>';

            actions.appendChild(cameraButton);

            input.insertAdjacentElement('afterend', actions);
            actions.insertAdjacentElement('afterend', preview);

            cameraButton.addEventListener('click', function () {
                openCamera(input);
            });

            input.addEventListener('change', function () {
                const file = input.files && input.files[0];

                if (!file) {
                    showPhotoPreview(input, null);
                    return;
                }

                if (!validateImageFile(file)) {
                    input.value = '';
                    showPhotoPreview(input, null);
                    return;
                }

                showPhotoPreview(input, file);
            });
        });
    }

    function validateImageFile(file) {
        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format foto tidak didukung. Gunakan JPG, JPEG, PNG, atau WEBP.');
            return false;
        }

        if (file.size > 10 * 1024 * 1024) {
            alert('Ukuran foto maksimal 10 MB.');
            return false;
        }

        return true;
    }

    async function openCamera(input) {
        activeFileInput = input;

        cameraModal.classList.add('show');
        cameraModal.setAttribute('aria-hidden', 'false');

        cameraStatus.textContent = 'Meminta izin akses kamera...';
        capturePhotoButton.disabled = true;

        try {
            stopCamera();

            if (!navigator.mediaDevices ||
                !navigator.mediaDevices.getUserMedia) {
                throw new Error(
                    'Browser tidak mendukung akses kamera. Gunakan HTTPS atau localhost.'
                );
            }

            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: { ideal: 'environment' },
                        width: { ideal: 1280 },
                        height: { ideal: 720 }
                    },
                    audio: false
                });
            } catch (firstError) {
                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: true,
                    audio: false
                });
            }

            cameraVideo.srcObject = cameraStream;
            await cameraVideo.play();

            cameraStatus.textContent =
                'Kamera aktif. Posisikan objek, kemudian tekan Ambil Foto.';

            capturePhotoButton.disabled = false;

        } catch (error) {

            cameraStatus.textContent = error.message ||
                'Kamera tidak dapat diakses. Periksa izin kamera pada browser.';

            alert(
                'Kamera tidak dapat dibuka.\n\n' +
                (error.message || 'Periksa izin kamera pada browser.') +
                '\n\nPastikan browser mendapat izin menggunakan kamera.'
            );

            closeCamera();
        }
    }

    function stopCamera() {
        if (cameraStream) {
            cameraStream.getTracks().forEach(function (track) {
                track.stop();
            });

            cameraStream = null;
        }

        cameraVideo.srcObject = null;
    }

    function closeCamera() {
        stopCamera();

        cameraModal.classList.remove('show');
        cameraModal.setAttribute('aria-hidden', 'true');

        capturePhotoButton.disabled = true;
        activeFileInput = null;
    }

    function capturePhoto() {
        if (!cameraVideo.videoWidth ||
            !cameraVideo.videoHeight ||
            !activeFileInput) {
            alert('Kamera belum siap. Silakan coba kembali.');
            return;
        }

        const canvas = document.createElement('canvas');

        canvas.width = cameraVideo.videoWidth;
        canvas.height = cameraVideo.videoHeight;

        const context = canvas.getContext('2d');

        context.drawImage(
            cameraVideo,
            0,
            0,
            canvas.width,
            canvas.height
        );

        canvas.toBlob(function (blob) {

            if (!blob) {
                alert('Gagal mengambil foto. Silakan coba kembali.');
                return;
            }

            const file = new File(
                [blob],
                'ccv_' + Date.now() + '.jpg',
                {
                    type: 'image/jpeg',
                    lastModified: Date.now()
                }
            );

            if (!validateImageFile(file)) return;

            const dataTransfer = new DataTransfer();

            dataTransfer.items.add(file);

            activeFileInput.files = dataTransfer.files;

            activeFileInput.dispatchEvent(
                new Event('change', { bubbles: true })
            );

            closeCamera();

        }, 'image/jpeg', 0.88);
    }

    document.getElementById('closeCameraButton')
        .addEventListener('click', closeCamera);

    document.getElementById('cancelCameraButton')
        .addEventListener('click', closeCamera);

    capturePhotoButton.addEventListener('click', capturePhoto);

    cameraModal.addEventListener('click', function (event) {
        if (event.target === cameraModal) {
            closeCamera();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' &&
            cameraModal.classList.contains('show')) {
            closeCamera();
        }
    });

    // =====================================================
    // PILIHAN UNIT UP3 DAN ULP
    // =====================================================

    const ulpByUp3 = {
        'UP3 BARABAI': [
            'ULP Tanjung',
            'ULP Rantau',
            'ULP Amuntai',
            'ULP Barabai Kota',
            'ULP Kandangan',
            'ULP Binuang',
            'ULP Paringin',
            'ULP Daha'
        ],

        'UP3 PALANGKARAYA': [
            'ULP Palangka Raya Timur',
            'ULP Palangka Raya Barat',
            'ULP Kasongan',
            'ULP Kuala Kurun'
        ],

        'UP3 KUALA KAPUAS': [
            'ULP Kapuas Kota',
            'ULP Pulang Pisau',
            'ULP Muara Teweh',
            'ULP Buntok',
            'ULP Puruk Cahu',
            'ULP Tamiang Layang'
        ],

        'UP3 TANAH BUMBU': [
            'ULP Batulicin',
            'ULP Satui',
            'ULP Kotabaru Kota'
        ],

        'UP3 PANGKALAN BUN': [
            'ULP Sampit',
            'ULP Pangkalan Bun',
            'ULP Nanga Bulik',
            'ULP Sukamara',
            'ULP Kuala Pembuang'
        ],

        'UP3 BANJARMASIN': [
            'ULP Gambut',
            'ULP Ahmad Yani',
            'ULP Lambung Mangkurat',
            'ULP Banjarbaru',
            'ULP Marabahan',
            'ULP Pelaihari',
            'ULP Martapura'
        ]
    };

    function updateULP(selectedValue = '') {
        const ulpList = ulpByUp3[executingUnit.value];

        customerServiceUnit.innerHTML = '';

        if (!ulpList) {
            customerServiceUnit.disabled = true;

            customerServiceUnit.innerHTML =
                '<option value="">Tidak ada daftar ULP untuk unit ini</option>';

            return;
        }

        customerServiceUnit.disabled = false;

        customerServiceUnit.innerHTML =
            '<option value="">Pilih Unit Layanan Pelanggan</option>';

        ulpList.forEach(function (ulp) {

            const option = document.createElement('option');

            option.value = ulp;
            option.textContent = ulp;
            option.selected = selectedValue === ulp;

            customerServiceUnit.appendChild(option);
        });
    }

    executingUnit.addEventListener('change', function () {
        updateULP();
    });

    updateULP(@json(old('customer_service_unit')));

    // =====================================================
    // PEMILIHAN RC
    // =====================================================

    function getSelectedRC() {
        const selected = document.querySelector(
            'input[name="selected_rc"]:checked'
        );

        return selected ? selected.value : null;
    }

    function getOtherRiskValue() {
    const selectedRC = getSelectedRC();

    if (!selectedRC) return [];

    const keys = {
        RC1: 'rc1_other_risk',
        RC2: 'rc2_other_risk',
        RC3: 'rc3_other_risk'
    };

    return Array.from(
        document.querySelectorAll(
            'input[name="closing_answers[' +
            keys[selectedRC] +
            '][]"]:checked'
        )
    ).map(input => input.value);
}

function setupOtherRiskCheckboxes() {
    document.querySelectorAll('.other-risk-option').forEach(input => {

        input.addEventListener('change', function () {
            const group = this.name;

            const checkboxes = Array.from(
                document.querySelectorAll(
                    'input[name="' + group + '"]'
                )
            );

            const noneOption = checkboxes.find(item =>
                item.value.trim().toLowerCase() === 'tidak ada'
            );

            if (this.checked &&
                this.value.trim().toLowerCase() === 'tidak ada') {

                checkboxes.forEach(item => {
                    if (item !== this) item.checked = false;
                });

            } else if (this.checked && noneOption) {
                noneOption.checked = false;
            }

            updateSections();
        });

    });

    // Memastikan pilihan lama juga mengikuti aturan eksklusif.
    document.querySelectorAll('.closing-fieldset').forEach(fieldset => {
        const checked = Array.from(
            fieldset.querySelectorAll('.other-risk-option:checked')
        );

        const noneSelected = checked.some(item =>
            item.value.trim().toLowerCase() === 'tidak ada'
        );

        if (noneSelected) {
            fieldset.querySelectorAll('.other-risk-option').forEach(item => {
                if (item.value.trim().toLowerCase() !== 'tidak ada') {
                    item.checked = false;
                }
            });
        }
    });
}

    function getFollowupRCs() {
    const selectedRC = getSelectedRC();
    const otherRisk = getOtherRiskValue();

    if (!selectedRC || !otherRisk) {
        return [];
    }

    const normalize = value =>
        value.trim().replace(/\s+/g, ' ').toLowerCase();

    const mappings = {
        RC1: {
            'ada, bekerja pada ketinggian': 'RC2',
            'ada, bekerja pada jaringan bertegangan': 'RC3'
        },

        RC2: {
            'ada, bekerja pada jaringan tidak bertegangan': 'RC1',
            'ada, bekerja pada jaringan bertegangan': 'RC3'
        },

        RC3: {
            'ada, bekerja pada jaringan tidak bertegangan': 'RC1',
            'ada, bekerja pada ketinggian': 'RC2'
        }
    };

    return [...new Set(
        otherRisk
            .map(value => mappings[selectedRC]?.[normalize(value)])
            .filter(Boolean)
    )];
}

    // =====================================================
    // TAMPILAN BERDASARKAN TAHAP FORM
    // =====================================================

    function updateSections() {
    const selectedRC = getSelectedRC();
    const followupRCs = getFollowupRCs();

    Object.keys(sections).forEach(function (rc) {

        const active = selectedRC === rc;
        const showMain = currentStep === 2 && active;

        sections[rc].section.style.display =
            showMain ? 'block' : 'none';

        sections[rc].fieldset.disabled = !showMain;

        const showClosing = currentStep >= 3 && active;

        sections[rc].closing.style.display =
            showClosing ? 'block' : 'none';

        sections[rc].closing.disabled = !showClosing;

        const followupFieldset = document.getElementById(
            'followupFieldset' + rc
        );

        const showFollowup =
            currentStep === 4 && followupRCs.includes(rc);

        followupFieldset.style.display =
            showFollowup ? 'block' : 'none';

        followupFieldset.disabled = !showFollowup;
    });

    closingSection.style.display =
        currentStep >= 3 ? 'block' : 'none';

    followupSection.style.display =
        currentStep === 4 && followupRCs.length > 0
            ? 'block'
            : 'none';

    nextButton.type = 'button';

    if (currentStep === 3 && followupRCs.length === 0) {
        nextButton.innerHTML = '✓ Kirim Laporan CCV';

    } else if (currentStep === 4) {
        nextButton.innerHTML = '✓ Kirim Laporan CCV';

    } else {
        nextButton.innerHTML = 'Berikutnya →';
    }

    backButton.style.display =
        currentStep > 1 ? 'inline-flex' : 'none';
}

    function scrollToActiveSection() {
        let target = null;

        if (currentStep === 2) {
            const rc = getSelectedRC();

            target = rc ? sections[rc].section : null;

        } else if (currentStep >= 3) {
            target = closingSection;
        }

        if (target) {
            setTimeout(function () {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 100);
        }
    }

    // =====================================================
    // VALIDASI
    // =====================================================

    function validateFileInputs(container) {
        if (!container) return true;

        const fileInputs = container.querySelectorAll(
            'input[type="file"]'
        );

        for (const input of fileInputs) {

            if (!input.files || !input.files.length) {
                continue;
            }

            if (!validateImageFile(input.files[0])) {
                input.focus();
                return false;
            }
        }

        return true;
    }

    function validateCurrentStep() {

        if (!form.reportValidity()) {
            return false;
        }

        const selectedRC = getSelectedRC();

        if (currentStep === 2 && selectedRC) {
            return validateFileInputs(
                sections[selectedRC].fieldset
            );
        }

        if (currentStep === 4) {
    const followupRCs = getFollowupRCs();

    for (const rc of followupRCs) {
        const fieldset = document.getElementById(
            'followupFieldset' + rc
        );

        if (!fieldset || !validateFileInputs(fieldset)) {
            return false;
        }
    }
}

        return true;
    }

    // =====================================================
    // PROSES SUBMIT FORM
    // =====================================================

    function submitForm() {
        if (isSubmitting) return;

        if (!validateCurrentStep()) {
            return;
        }

        form.requestSubmit();
    }

    // =====================================================
    // TOMBOL BERIKUTNYA
    // =====================================================

    nextButton.addEventListener('click', function (event) {

        event.preventDefault();

        if (isSubmitting) return;

        // TAHAP 1: IDENTITAS DAN PILIH RC
        if (currentStep === 1) {

            if (!getSelectedRC()) {
                alert('Silakan pilih salah satu Risk Containment.');
                return;
            }

            if (!validateCurrentStep()) {
                return;
            }

            currentStep = 2;

            updateSections();
            scrollToActiveSection();

            return;
        }

        // TAHAP 2: PERTANYAAN RC
        if (currentStep === 2) {

            if (!getSelectedRC()) {
                alert('Silakan pilih Risk Containment terlebih dahulu.');
                return;
            }

            if (!validateCurrentStep()) {
                return;
            }

            currentStep = 3;

            updateSections();
            scrollToActiveSection();

            return;
        }

        // TAHAP 3: SELESAI PEKERJAAN
if (currentStep === 3) {

    if (!validateCurrentStep()) {
        return;
    }

    const followupRCs = getFollowupRCs();

    if (followupRCs.length > 0) {
        currentStep = 4;

        updateSections();
        scrollToActiveSection();

    } else {
        submitForm();
    }

    return;
}

// TAHAP 4: OBSERVASI RISIKO TAMBAHAN
if (currentStep === 4) {

    const followupRCs = getFollowupRCs();

    if (followupRCs.length === 0) {
        alert('Jenis risiko tambahan tidak ditemukan.');
        return;
    }

    submitForm();
}
    });

    // =====================================================
    // TOMBOL KEMBALI
    // =====================================================

    backButton.addEventListener('click', function () {

        if (isSubmitting) return;

        if (currentStep === 4) {
            currentStep = 3;

        } else if (currentStep === 3) {
            currentStep = 2;

        } else if (currentStep === 2) {
            currentStep = 1;
        }

        updateSections();

        window.scrollTo({
            top: form.offsetTop,
            behavior: 'smooth'
        });
    });

    // =====================================================
    // PERUBAHAN JAWABAN PENYELESAIAN
    // =====================================================

    form.addEventListener('change', function (event) {

        if (event.target.matches(
            'input[name^="closing_answers"]'
        )) {
            updateSections();
        }

        if (event.target.matches(
            'input[name="selected_rc"]'
        )) {
            updateSections();
        }
    });

    // =====================================================
    // VALIDASI SEBELUM SUBMIT
    // =====================================================

    form.addEventListener('submit', function (event) {

        const selectedRC = getSelectedRC();

        if (!selectedRC || currentStep < 3) {
            event.preventDefault();

            alert('Lengkapi tahapan formulir terlebih dahulu.');
            return;
        }

        if (!form.reportValidity()) {
            event.preventDefault();
            return;
        }

        if (!validateFileInputs(
            sections[selectedRC].fieldset
        )) {
            event.preventDefault();
            return;
        }

        const activeClosing = sections[selectedRC].closing;

        if (activeClosing.disabled) {
            event.preventDefault();

            alert('Pertanyaan penyelesaian pekerjaan belum lengkap.');
            return;
        }

        const followupRCs = getFollowupRCs();

if (followupRCs.length > 0) {

    if (currentStep !== 4) {
        event.preventDefault();

        alert('Lengkapi observasi risiko tambahan terlebih dahulu.');
        return;
    }

    for (const rc of followupRCs) {
        const followupFieldset = document.getElementById(
            'followupFieldset' + rc
        );

        if (!followupFieldset || followupFieldset.disabled) {
            event.preventDefault();

            alert('Observasi tambahan ' + rc + ' belum aktif.');
            return;
        }

        if (!validateFileInputs(followupFieldset)) {
            event.preventDefault();
            return;
        }
    }

} else if (currentStep !== 3) {

    event.preventDefault();

    alert('Tahapan formulir tidak sesuai.');
    return;
}

        isSubmitting = true;

        nextButton.disabled = true;
        backButton.disabled = true;

        nextButton.innerHTML = 'Mengirim Laporan...';
    });

    // =====================================================
    // INISIALISASI
    // =====================================================

    prepareCameraInputs();
    setupOtherRiskCheckboxes();
    updateSections();

    if (errorKeys.length > 0 && oldSelectedRC) {
        setTimeout(function () {
            scrollToActiveSection();
        }, 200);
    }

    window.addEventListener('beforeunload', stopCamera);

});
</script>

@endsection