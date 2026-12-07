
@extends('layouts.app')

@section('title', 'Formulir CCV')

@section('content')

<style>
    .ccv-wrapper {
        width: 100%;
        max-width: 1050px;
        margin: 10px auto 35px;
        padding: 0;
        color: #172b4d;
    }

    .ccv-wrapper * {
        box-sizing: border-box;
    }

    /* =====================================================
       BANNER HEADER CCV
    ====================================================== */

    .ccv-header {
        position: relative;
        overflow: hidden;
        padding: 30px 32px;
        margin-bottom: 25px;
        border-radius: 15px;
        background: linear-gradient(120deg, #123b78 0%, #1d5ca8 55%, #3183d8 100%);
        box-shadow: 0 5px 18px rgba(30, 91, 160, .16);
        color: #ffffff;
    }

    .ccv-header::before {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        right: -65px;
        top: -145px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .09);
    }

    .ccv-header::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        right: 110px;
        bottom: -135px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .07);
    }

    .ccv-header-content {
        position: relative;
        z-index: 2;
    }

    .ccv-header h2 {
        font-size: 26px;
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 7px;
        letter-spacing: .2px;
    }

    .ccv-header p {
        color: rgba(255, 255, 255, .85);
        font-size: 14px;
        margin: 0 0 18px;
    }

    .ccv-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, .15);
        color: #ffffff;
        padding: 9px 15px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid rgba(255, 255, 255, .35);
        backdrop-filter: blur(5px);
    }

    .ccv-alert {
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .ccv-alert ul {
        margin: 8px 0 0 18px;
        padding: 0;
    }

    .ccv-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.035);
    }

    .ccv-card h5 {
        display: flex;
        align-items: center;
        gap: 11px;
        font-size: 16px;
        font-weight: 750;
        color: #172b4d;
        margin: 0 0 23px;
    }

    .section-number {
        width: 30px;
        height: 30px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        border-radius: 8px;
        background: #eaf2ff;
        color: #2563eb;
        font-size: 13px;
        font-weight: 800;
    }

    .ccv-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 19px;
    }

    .ccv-field {
        min-width: 0;
    }

    .ccv-field.full-width {
        grid-column: 1 / -1;
    }

    .ccv-label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 13px;
        font-weight: 650;
    }

    .required-mark {
        color: #dc2626;
        font-weight: 800;
    }

    .ccv-input,
    .ccv-select {
        display: block;
        width: 100%;
        min-height: 43px;
        padding: 10px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        color: #172b4d;
        font-size: 13px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .ccv-input:focus,
    .ccv-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    .ccv-input[readonly] {
        background: #f1f5f9;
        color: #475569;
        cursor: not-allowed;
    }

    .risk-description {
        padding: 17px 19px;
        border-radius: 9px;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        color: #334155;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 22px;
    }

    .risk-description p {
        margin: 0 0 12px;
    }

    .risk-description p:last-child {
        margin-bottom: 0;
    }

    .question {
        padding: 20px 0;
        border-bottom: 1px solid #e9eef5;
    }

    .question:first-child {
        padding-top: 0;
    }

    .question:last-child {
        border-bottom: 0;
    }

    .question-title {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: #26374f;
        font-size: 13px;
        line-height: 1.7;
        font-weight: 650;
        margin-bottom: 15px;
    }

    .question-number {
        width: 25px;
        height: 25px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 7px;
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
        padding: 10px 15px;
        min-width: 110px;
        border: 1px solid #dbe3ed;
        background: #ffffff;
        border-radius: 8px;
        cursor: pointer;
        color: #334155;
        font-size: 13px;
        transition: all .2s;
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
        accent-color: #2563eb;
        width: 15px;
        height: 15px;
        margin: 0;
        flex-shrink: 0;
    }

    .evidence-box {
        margin: 17px 0 0 34px;
        padding: 15px;
        border: 1px dashed #93a4bb;
        background: #f8fafc;
        border-radius: 9px;
    }

    .evidence-label {
        display: block;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .ccv-file {
        display: block;
        width: 100%;
        font-size: 12px;
        color: #475569;
    }

    .ccv-file::file-selector-button {
        border: 0;
        background: #eaf2ff;
        color: #1d4ed8;
        padding: 9px 13px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        margin-right: 10px;
        cursor: pointer;
    }

    .evidence-help {
        display: block;
        color: #64748b;
        font-size: 11px;
        line-height: 1.6;
        margin-top: 9px;
    }

    .documentation-question {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 18px;
        margin-top: 20px;
    }

    .documentation-question .question-title {
        margin-bottom: 0;
        font-weight: 750;
    }

    .documentation-question .evidence-box {
        margin-left: 0;
        background: #ffffff;
    }

    .closing-info {
        padding: 15px 17px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 9px;
        font-size: 12px;
        line-height: 1.8;
        color: #166534;
        margin-bottom: 20px;
    }

    .ccv-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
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
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s, transform .2s;
    }

    .btn-submit:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    .btn-submit:disabled {
        opacity: .65;
        cursor: not-allowed;
        transform: none;
    }

    .btn-back {
        background: #64748b;
    }

    .btn-back:hover {
        background: #475569;
    }

    .rc-section,
    .closing-section {
        display: none;
    }

    fieldset:disabled {
        opacity: .65;
    }

    @media (max-width: 700px) {
        .ccv-wrapper {
            margin-top: 5px;
            padding: 0 2px;
        }

        .ccv-header {
            padding: 24px 20px;
            border-radius: 12px;
        }

        .ccv-header h2 {
            font-size: 21px;
        }

        .ccv-header p {
            font-size: 13px;
        }

        .ccv-badge {
            font-size: 11px;
            padding: 8px 11px;
        }

        .ccv-card {
            padding: 18px 15px;
        }

        .ccv-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .ccv-field.full-width {
            grid-column: auto;
        }

        .answer-options {
            margin-left: 0;
        }

        .evidence-box {
            margin-left: 0;
        }

        .question-title {
            font-size: 12px;
        }

        .answer-option {
            min-width: 100px;
        }

        .ccv-actions {
            position: sticky;
            bottom: 10px;
            z-index: 20;
            padding: 10px;
            background: rgba(255,255,255,.96);
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(15,23,42,.1);
        }

        .btn-submit {
            flex: 1;
        }
    }
</style>

<div class="ccv-wrapper">

    {{-- HEADER BANNER --}}
    <div class="ccv-header">
        <div class="ccv-header-content">

            <h2>Formulir CCV</h2>

            <p>Critical Control Verification</p>

            <span class="ccv-badge">
                🛡️ Critical Control Verification - UID KALSELTENG
            </span>

        </div>
    </div>

    {{-- NOTIFIKASI --}}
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

        {{-- =====================================================
             01. IDENTITAS OBSERVER
        ====================================================== --}}

        <div class="ccv-card">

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
                            'PLN NUSA DAYA',
                            'PT GRAHA ARTHA',
                            'PT TUBP',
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
                        Jabatan/Posisi Observer
                        <span class="required-mark">*</span>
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
                    <label class="ccv-label">
                        Pekerjaan pada Bagian
                    </label>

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

        {{-- =====================================================
             02. INFORMASI PEKERJAAN
        ====================================================== --}}

        <div class="ccv-card">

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
                    <label class="ccv-label">
                        Nomor Work Order (WO/PO/WP)
                    </label>

                    <input type="text"
                           name="work_order_number"
                           class="ccv-input"
                           placeholder="Masukkan nomor WO/PO/WP"
                           value="{{ old('work_order_number') }}">
                </div>

                <div class="ccv-field">
                    <label class="ccv-label">
                        Nama Unit Pelaksana
                        <span class="required-mark">*</span>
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
                    <label class="ccv-label">
                        Nama Unit Layanan Pelanggan
                    </label>

                    <select name="customer_service_unit"
                            id="customerServiceUnit"
                            class="ccv-select"
                            disabled>

                        <option value="">
                            Pilih UP3 terlebih dahulu
                        </option>

                    </select>
                </div>

            </div>
        </div>

        {{-- =====================================================
             03. RISK CONTAINMENT
        ====================================================== --}}

        <div class="ccv-card">

            <h5>
                <span class="section-number">03</span>
                RC - Risk Containment
            </h5>

            <div class="risk-description">

                <p>
                    Mohon pengisian berdasarkan
                    <strong>kondisi aktual di lapangan</strong>.
                    Observasi ini dilakukan untuk mendapatkan data risiko
                    yang terjadi di lapangan/area pekerjaan.
                    Data yang Anda masukkan akan sangat berguna dalam tujuan
                    kita <strong>mengendalikan risiko pekerjaan dan mencegah
                    terjadinya kecelakaan kerja.</strong>
                </p>

                <p>
                    <strong>Catatan Pengisian:</strong><br>

                    <strong>Ya</strong>, apabila pada aktual pekerjaan
                    sesuai dengan list observasi yang ditanyakan.<br>

                    <strong>Tidak</strong>, apabila pada aktual pekerjaan
                    tidak sesuai dengan list observasi yang ditanyakan.
                </p>

            </div>

            {{-- PENGAWAS --}}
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

            {{-- PILIH RC --}}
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

        {{-- =====================================================
             04. RC1
        ====================================================== --}}

        <div class="ccv-card rc-section" id="sectionRC1">

            <h5>
                <span class="section-number">04</span>
                RC1 - Bekerja Pada Jaringan Tidak Bertegangan
            </h5>

            <fieldset id="fieldsetRC1"
                      style="border:0;padding:0;margin:0;">

                @foreach($questions as $index => $question)

                    <div class="question">

                        <div class="question-title">

                            <span class="question-number">
                                {{ $index + 1 }}
                            </span>

                            {{ $question['text'] }}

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

                        @if(!empty($question['evidence']))

                            <div class="evidence-box">

                                <label class="evidence-label">
                                    📷 Upload Foto Bukti
                                    <span class="required-mark">*</span>
                                </label>

                                <input type="file"
                                       name="evidence[{{ $question['evidence'] }}]"
                                       class="ccv-file"
                                       accept="image/jpeg,image/png,image/webp"
                                       required>

                                <small class="evidence-help">
                                    Unggah foto sebagai bukti pelaksanaan.
                                    Format JPG, JPEG, PNG, atau WEBP.
                                    Maksimal 10 MB.
                                </small>

                            </div>

                        @endif

                    </div>

                @endforeach

                {{-- FOTO DOKUMENTASI RC1 --}}
                <div class="documentation-question">

                    <div class="question-title">
                        📸 Dokumentasi Pelaksanaan Pekerjaan RC1
                        <span class="required-mark">*</span>
                    </div>

                    <div class="evidence-box">

                        <label class="evidence-label">
                            Upload Foto Pelaksanaan
                            <span class="required-mark">*</span>
                        </label>

                        <input type="file"
                               name="evidence[rc1_pelaksanaan]"
                               class="ccv-file"
                               accept="image/jpeg,image/png,image/webp"
                               required>

                        <small class="evidence-help">
                            Unggah foto dokumentasi pelaksanaan pekerjaan RC1.
                            Maksimal 10 MB.
                        </small>

                    </div>
                </div>

            </fieldset>
        </div>

        {{-- =====================================================
             05. RC2
        ====================================================== --}}

        <div class="ccv-card rc-section" id="sectionRC2">

            <h5>
                <span class="section-number">05</span>
                RC2 - Bekerja Pada Ketinggian
            </h5>

            <p style="font-size:13px;color:#475569;margin-bottom:20px;">
                Observasi CCV: Bekerja Pada Ketinggian
            </p>

            <fieldset id="fieldsetRC2"
                      style="border:0;padding:0;margin:0;">

                @foreach($questionsRC2 as $index => $question)

                    <div class="question">

                        <div class="question-title">

                            <span class="question-number">
                                {{ $index + 1 }}
                            </span>

                            {{ $question['text'] }}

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

                        @if(!empty($question['evidence']))

                            <div class="evidence-box">

                                <label class="evidence-label">
                                    📷 Upload Foto Bukti
                                    <span class="required-mark">*</span>
                                </label>

                                <input type="file"
                                       name="evidence[{{ $question['evidence'] }}]"
                                       class="ccv-file"
                                       accept="image/jpeg,image/png,image/webp"
                                       required>

                                <small class="evidence-help">
                                    Unggah foto sebagai bukti observasi.
                                    Format JPG, JPEG, PNG, atau WEBP.
                                    Maksimal 10 MB.
                                </small>

                            </div>

                        @endif

                    </div>

                @endforeach

                {{-- FOTO DOKUMENTASI RC2 --}}
                <div class="documentation-question">

                    <div class="question-title">
                        📸 Dokumentasi Pelaksanaan Pekerjaan RC2
                        <span class="required-mark">*</span>
                    </div>

                    <div class="evidence-box">

                        <label class="evidence-label">
                            Upload Foto Pelaksanaan
                            <span class="required-mark">*</span>
                        </label>

                        <input type="file"
                               name="evidence[rc2_pelaksanaan]"
                               class="ccv-file"
                               accept="image/jpeg,image/png,image/webp"
                               required>

                        <small class="evidence-help">
                            Unggah foto dokumentasi pelaksanaan pekerjaan RC2.
                            Maksimal 10 MB.
                        </small>

                    </div>
                </div>

            </fieldset>
        </div>

        {{-- =====================================================
             06. RC3
        ====================================================== --}}

        <div class="ccv-card rc-section" id="sectionRC3">

            <h5>
                <span class="section-number">06</span>
                RC3 - Bekerja Pada Jaringan Bertegangan
            </h5>

            <p style="font-size:13px;color:#475569;margin-bottom:20px;">
                Observasi CCV: Bekerja Pada Jaringan Bertegangan
            </p>

            <fieldset id="fieldsetRC3"
                      style="border:0;padding:0;margin:0;">

                {{-- PERTANYAAN 1 --}}
                <div class="question">

                    <div class="question-title">

                        <span class="question-number">1</span>

                        Metode Pekerjaan dalam Keadaan Bertegangan

                        <span class="required-mark">*</span>

                    </div>

                    <p style="font-size:13px;color:#475569;line-height:1.7;margin-bottom:15px;">
                        Memastikan memiliki metode pekerjaan yang sesuai
                        dengan jenis pekerjaan SR/JTR/JTM.
                    </p>

                    <div class="answer-options">

                        <label class="answer-option">

                            <input type="radio"
                                   name="rc3_answers[work_method]"
                                   value="ya"
                                   {{ old('rc3_answers.work_method') == 'ya' ? 'checked' : '' }}
                                   required>

                            <span>Ya</span>

                        </label>

                        <label class="answer-option">

                            <input type="radio"
                                   name="rc3_answers[work_method]"
                                   value="tidak"
                                   {{ old('rc3_answers.work_method') == 'tidak' ? 'checked' : '' }}
                                   required>

                            <span>Tidak</span>

                        </label>

                    </div>
                </div>

                {{-- PERTANYAAN 2 / APD --}}
                <div class="question">

                    <div class="question-title">

                        <span class="question-number">2</span>

                        Menggunakan APD sesuai standar keselamatan kerja.

                        <span class="required-mark">*</span>

                    </div>

                    <p style="font-size:13px;color:#475569;line-height:1.7;margin-bottom:15px;">
                        Pastikan pekerja menggunakan sarung tangan berisolasi,
                        sepatu safety, dan helm sesuai standar keselamatan kerja.
                    </p>

                    <div class="answer-options">

                        <label class="answer-option">

                            <input type="radio"
                                   name="rc3_answers[apd]"
                                   value="ya"
                                   {{ old('rc3_answers.apd') == 'ya' ? 'checked' : '' }}
                                   required>

                            <span>Ya</span>

                        </label>

                        <label class="answer-option">

                            <input type="radio"
                                   name="rc3_answers[apd]"
                                   value="tidak"
                                   {{ old('rc3_answers.apd') == 'tidak' ? 'checked' : '' }}
                                   required>

                            <span>Tidak</span>

                        </label>

                    </div>

                    <div class="evidence-box">

                        <label class="evidence-label">
                            📷 Upload Foto Penggunaan APD
                            <span class="required-mark">*</span>
                        </label>

                        <input type="file"
                               name="evidence[rc3_apd]"
                               class="ccv-file"
                               accept="image/jpeg,image/png,image/webp"
                               required>

                        <small class="evidence-help">
                            Upload foto penggunaan sarung tangan berisolasi,
                            sepatu safety, dan helm. Maksimal 10 MB.
                        </small>

                    </div>
                </div>

                {{-- PERTANYAAN 3 --}}
                <div class="question">

                    <div class="question-title">

                        <span class="question-number">3</span>

                        Menggunakan peralatan kerja berisolasi sesuai standar.

                        <span class="required-mark">*</span>

                    </div>

                    <p style="font-size:13px;color:#475569;line-height:1.7;margin-bottom:15px;">
                        Pastikan seluruh peralatan kerja yang digunakan
                        memenuhi standar isolasi.
                    </p>

                    <div class="answer-options">

                        <label class="answer-option">

                            <input type="radio"
                                   name="rc3_answers[insulated_tools]"
                                   value="ya"
                                   {{ old('rc3_answers.insulated_tools') == 'ya' ? 'checked' : '' }}
                                   required>

                            <span>Ya</span>

                        </label>

                        <label class="answer-option">

                            <input type="radio"
                                   name="rc3_answers[insulated_tools]"
                                   value="tidak"
                                   {{ old('rc3_answers.insulated_tools') == 'tidak' ? 'checked' : '' }}
                                   required>

                            <span>Tidak</span>

                        </label>

                    </div>
                </div>

                {{-- FOTO DOKUMENTASI RC3 --}}
                <div class="documentation-question">

                    <div class="question-title">
                        📸 Dokumentasi Pelaksanaan Pekerjaan RC3
                        <span class="required-mark">*</span>
                    </div>

                    <div class="evidence-box">

                        <label class="evidence-label">
                            Upload Foto Pelaksanaan
                            <span class="required-mark">*</span>
                        </label>

                        <input type="file"
                               name="evidence[rc3_pelaksanaan]"
                               class="ccv-file"
                               accept="image/jpeg,image/png,image/webp"
                               required>

                        <small class="evidence-help">
                            Unggah foto dokumentasi pelaksanaan pekerjaan RC3.
                            Maksimal 10 MB.
                        </small>

                    </div>
                </div>

            </fieldset>
        </div>

        {{-- =====================================================
             07. SELESAI PEKERJAAN
        ====================================================== --}}

        <div class="ccv-card closing-section"
             id="sectionClosing">

            <h5>
                <span class="section-number">07</span>
                Selesai Pekerjaan
            </h5>

            <div class="closing-info">

                <strong>Konfirmasi penyelesaian pekerjaan</strong><br>

                Jawab pertanyaan berikut berdasarkan kondisi aktual
                setelah pekerjaan selesai dilakukan.

            </div>

            @foreach(['RC1', 'RC2', 'RC3'] as $rc)

                <fieldset
                    id="closingFieldset{{ $rc }}"
                    class="closing-fieldset"
                    style="border:0;padding:0;margin:0;display:none;"
                    disabled
                >

                    @if(isset($closingQuestions[$rc]))

                        @foreach($closingQuestions[$rc] as $index => $closingQuestion)

                            <div class="question">

                                <div class="question-title">

                                    <span class="question-number">
                                        {{ $index + 1 }}
                                    </span>

                                    {{ $closingQuestion['text'] }}

                                    <span class="required-mark">*</span>

                                </div>

                                <div class="answer-options vertical">

                                    @foreach($closingQuestion['options'] as $option)

                                        <label class="answer-option">

                                            <input
                                                type="radio"
                                                name="closing_answers[{{ $closingQuestion['key'] }}]"
                                                value="{{ $option }}"
                                                {{ old('closing_answers.'.$closingQuestion['key']) == $option ? 'checked' : '' }}
                                                required
                                            >

                                            <span>{{ $option }}</span>

                                        </label>

                                    @endforeach

                                </div>

                            </div>

                        @endforeach

                    @endif

                </fieldset>

            @endforeach

<<<<<<< HEAD
=======
        @endif

    </fieldset>

@endforeach


{{-- =====================================================
     PERTANYAAN OBSERVASI RISIKO TAMBAHAN
====================================================== --}}

<div id="followupSection" style="display:none;">

    <div class="closing-info">
        <strong>Observasi Risiko Tambahan</strong><br>
        Silakan lengkapi pertanyaan berikut berdasarkan jenis
        risiko tambahan yang masih terdapat pada pekerjaan.
    </div>

    @foreach([
        'RC1' => $questions,
        'RC2' => $questionsRC2,
        'RC3' => $questionsRC3
    ] as $followRC => $followQuestions)

        <fieldset
            id="followupFieldset{{ $followRC }}"
            class="followup-fieldset"
            style="display:none;border:0;padding:0;margin:0;"
            disabled
        >

            <h5 style="margin:20px 0;">
                Observasi Tambahan - {{ $followRC }}
            </h5>

            @foreach($followQuestions as $index => $question)

                <div class="question">

                    <div class="question-title">
                        <span class="question-number">
                            {{ $index + 1 }}
                        </span>

                        {{ $question['text'] }}

                        <span class="required-mark">*</span>
                    </div>

                    <div class="answer-options">

                        <label class="answer-option">
                            <input
                                type="radio"
                                name="followup_answers[{{ $followRC }}][{{ $question['key'] }}]"
                                value="ya"
                                {{ old('followup_answers.'.$followRC.'.'.$question['key']) == 'ya' ? 'checked' : '' }}
                                required
                            >
                            <span>Ya</span>
                        </label>

                        <label class="answer-option">
                            <input
                                type="radio"
                                name="followup_answers[{{ $followRC }}][{{ $question['key'] }}]"
                                value="tidak"
                                {{ old('followup_answers.'.$followRC.'.'.$question['key']) == 'tidak' ? 'checked' : '' }}
                                required
                            >
                            <span>Tidak</span>
                        </label>

                    </div>

                    @if(!empty($question['evidence']))

                        <div class="evidence-box">

                            <label class="evidence-label">
                                📷 Upload Foto Bukti
                                <span class="required-mark">*</span>
                            </label>

                            <input
                                type="file"
                                name="evidence[{{ $question['evidence'] }}]"
                                class="ccv-file"
                                accept="image/jpeg,image/png,image/webp"
                                required
                            >

                            <small class="evidence-help">
                                Unggah foto bukti observasi.
                                Maksimal 10 MB.
                            </small>

                        </div>

                    @endif

                </div>

            @endforeach

        </fieldset>

    @endforeach

</div>


>>>>>>> 4230ebf (Update project APDMONITOR diagram)
        </div>

        {{-- =====================================================
             NAVIGASI FORMULIR
        ====================================================== --}}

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

{{-- =============================================================
     JAVASCRIPT
============================================================= --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('ccvForm');

    const nextButton = document.getElementById('nextButton');

    const backButton = document.getElementById('backButton');

    const executingUnit = document.getElementById('executingUnit');

    const customerServiceUnit = document.getElementById('customerServiceUnit');

    /*
    |--------------------------------------------------------------------------
    | DATA UNIT PELAKSANA DAN ULP
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | UPDATE UNIT LAYANAN PELANGGAN
    |--------------------------------------------------------------------------
    */

    function updateULP(selectedValue = '') {

        const selectedUP3 = executingUnit.value;

        const ulpList = ulpByUp3[selectedUP3];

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

            if (selectedValue === ulp) {
                option.selected = true;
            }

            customerServiceUnit.appendChild(option);

        });
    }

    executingUnit.addEventListener('change', function () {
        updateULP();
    });

    updateULP(@json(old('customer_service_unit')));

    /*
    |--------------------------------------------------------------------------
    | REFERENSI SECTION RC
    |--------------------------------------------------------------------------
    */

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

    const closingSection = document.getElementById('sectionClosing');

    let currentStep = 1;

    /*
    |--------------------------------------------------------------------------
    | MENDAPATKAN RC YANG DIPILIH
    |--------------------------------------------------------------------------
    */

    function getSelectedRC() {

        const selected = document.querySelector(
            'input[name="selected_rc"]:checked'
        );

        return selected ? selected.value : null;
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE TAMPILAN FORMULIR
    |--------------------------------------------------------------------------
    */

    
const followupSection = document.getElementById('followupSection');

function getOtherRiskValue() {

    const selectedRC = getSelectedRC();

    if (!selectedRC) return null;

    const keys = {
        RC1: 'rc1_other_risk',
        RC2: 'rc2_other_risk',
        RC3: 'rc3_other_risk'
    };

    const input = document.querySelector(
        'input[name="closing_answers[' + keys[selectedRC] + ']"]:checked'
    );

<<<<<<< HEAD
            // Pertanyaan penutup hanya ditampilkan untuk RC yang dipilih.
            sections[rc].closing.disabled =
                !(currentStep === 3 && active);

            sections[rc].closing.style.display =
                (currentStep === 3 && active) ? 'block' : 'none';
=======
    return input ? input.value : null;
}

function getFollowupRC() {
>>>>>>> 4230ebf (Update project APDMONITOR diagram)

    const selectedRC = getSelectedRC();
    const otherRisk = getOtherRiskValue();

    if (!otherRisk) return null;

    if (otherRisk.toLowerCase() === 'tidak ada') {
        return null;
    }

    const mappings = {
        RC1: {
            'Ada, Bekerja Pada Ketinggian': 'RC2',
            'Ada, Bekerja Pada Jaringan Bertegangan': 'RC3'
        },

        RC2: {
            'Ada, Bekerja Pada Jaringan Tidak Bertegangan': 'RC1',
            'Ada, Bekerja Pada Jaringan Bertegangan': 'RC3'
        },

        RC3: {
            'Ada, Bekerja Pada Jaringan Tidak Bertegangan': 'RC1',
            'Ada, Bekerja Pada Ketinggian': 'RC2'
        }
    };

    return mappings[selectedRC]?.[otherRisk] ?? null;
}

function updateSections() {

    const selectedRC = getSelectedRC();

    const followupRC = getFollowupRC();

    Object.keys(sections).forEach(function (rc) {

        const active = selectedRC === rc;

        // Pertanyaan RC utama.
        sections[rc].section.style.display =
            (currentStep === 2 && active) ? 'block' : 'none';

        sections[rc].fieldset.disabled =
            !(currentStep >= 2 && active);

        // Pertanyaan penutup.
        sections[rc].closing.style.display =
    (currentStep >= 3 && active) ? 'block' : 'none';

        sections[rc].closing.disabled =
            !(currentStep >= 3 && active);

    });

    // Pertanyaan tambahan.
    Object.keys(sections).forEach(function (rc) {

        const fieldset = document.getElementById(
            'followupFieldset' + rc
        );

        const activeFollowup =
            currentStep === 4 && followupRC === rc;

        fieldset.style.display =
            activeFollowup ? 'block' : 'none';

        fieldset.disabled = !activeFollowup;

    });

    followupSection.style.display =
        currentStep === 4 ? 'block' : 'none';

    // Bagian penutup.
    closingSection.style.display =
    currentStep >= 3 ? 'block' : 'none';

    // Pengaturan tombol.
    if (currentStep === 4) {

        nextButton.innerHTML = '✓ Kirim Laporan CCV';
        nextButton.type = 'submit';

    } else if (currentStep === 3 && followupRC) {

        nextButton.innerHTML = 'Berikutnya →';
        nextButton.type = 'button';

    } else if (currentStep === 3) {

        nextButton.innerHTML = '✓ Kirim Laporan CCV';
        nextButton.type = 'submit';

    } else {

        nextButton.innerHTML = 'Berikutnya →';
        nextButton.type = 'button';

    }

    backButton.style.display =
        currentStep > 1 ? 'inline-flex' : 'none';
}


form.addEventListener('change', function(event) {

    if (
        event.target.matches(
            'input[name^="closing_answers"]'
        )
    ) {
        updateSections();
    }

});

    /*
    |--------------------------------------------------------------------------
    | SCROLL KE BAGIAN AKTIF
    |--------------------------------------------------------------------------
    */

    function scrollToActiveSection() {

        let target = null;

        if (currentStep === 2) {

            const rc = getSelectedRC();

            target = rc ? sections[rc].section : null;

        } else if (currentStep === 3) {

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

    /*
    |--------------------------------------------------------------------------
    | VALIDASI UKURAN FOTO
    |--------------------------------------------------------------------------
    */

    function validateFileSize(fieldset) {

        const fileInputs = fieldset.querySelectorAll(
            'input[type="file"]'
        );

        for (const input of fileInputs) {

            if (input.files.length > 0) {

                const file = input.files[0];

                if (file.size > 10 * 1024 * 1024) {

                    alert(
                        'Ukuran file "' + file.name +
                        '" melebihi batas maksimal 10 MB.'
                    );

                    input.focus();

                    return false;
                }

            }

        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI FORMAT FOTO
    |--------------------------------------------------------------------------
    */

    function validateFileType(fieldset) {

        const fileInputs = fieldset.querySelectorAll(
            'input[type="file"]'
        );

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        for (const input of fileInputs) {

            if (input.files.length > 0) {

                const file = input.files[0];

                if (!allowedTypes.includes(file.type)) {

                    alert(
                        'Format foto "' + file.name +
                        '" tidak didukung. Gunakan JPG, PNG, atau WEBP.'
                    );

                    input.focus();

                    return false;
                }

            }

        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | TOMBOL BERIKUTNYA
    |--------------------------------------------------------------------------
    */

    
nextButton.addEventListener('click', function () {

    // TAHAP 1: IDENTITAS DAN INFORMASI PEKERJAAN.
    if (currentStep === 1) {

        if (!getSelectedRC()) {
            alert('Silakan pilih salah satu Risk Containment.');
            return;
        }

        if (!form.reportValidity()) return;

        currentStep = 2;

        updateSections();
        scrollToActiveSection();

        return;
    }

    // TAHAP 2: OBSERVASI RC UTAMA.
    if (currentStep === 2) {

        const selectedRC = getSelectedRC();

        if (!selectedRC) return;

        const activeFieldset = sections[selectedRC].fieldset;

        if (!form.reportValidity()) return;

        if (!validateFileSize(activeFieldset)) return;

        if (!validateFileType(activeFieldset)) return;

        currentStep = 3;

        updateSections();
        scrollToActiveSection();

        return;
    }

    // TAHAP 3: SELESAI PEKERJAAN.
    if (currentStep === 3) {

        if (!form.reportValidity()) return;

        const followupRC = getFollowupRC();

        // Jika ada risiko tambahan, tampilkan pertanyaan lanjutan.
        if (followupRC) {

            currentStep = 4;

            updateSections();
            scrollToActiveSection();

        }

        // Jika tidak ada, tombol akan melakukan submit langsung.
        return;
    }

    // TAHAP 4: OBSERVASI TAMBAHAN.
    if (currentStep === 4) {

        const followupRC = getFollowupRC();

        if (!followupRC) {
            alert('Pilihan risiko tambahan tidak valid.');
            return;
        }

        const fieldset = document.getElementById(
            'followupFieldset' + followupRC
        );

        if (!form.reportValidity()) return;

        if (!validateFileSize(fieldset)) return;

        if (!validateFileType(fieldset)) return;

    }

});


    /*
    |--------------------------------------------------------------------------
    | TOMBOL KEMBALI
    |--------------------------------------------------------------------------
    */

   
backButton.addEventListener('click', function () {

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


    /*
    |--------------------------------------------------------------------------
    | SUBMIT FORMULIR
    |--------------------------------------------------------------------------
    */

    
form.addEventListener('submit', function (event) {

    const selectedRC = getSelectedRC();

    if (!selectedRC || currentStep < 3) {

        event.preventDefault();
        return;

    }

    const activeFieldset = sections[selectedRC].fieldset;
    const activeClosing = sections[selectedRC].closing;

    if (!form.reportValidity()) {

        event.preventDefault();
        return;

    }

    if (!validateFileSize(activeFieldset)) {

        event.preventDefault();
        return;

    }

    if (!validateFileType(activeFieldset)) {

        event.preventDefault();
        return;

    }

    if (activeClosing.disabled) {

        event.preventDefault();

        alert('Pertanyaan penyelesaian pekerjaan belum lengkap.');

        return;

    }

    // Jika ada risiko tambahan, wajib sudah masuk tahap 4.
    const followupRC = getFollowupRC();

    if (followupRC) {

        if (currentStep !== 4) {

            event.preventDefault();
            return;

        }

        const followupFieldset = document.getElementById(
            'followupFieldset' + followupRC
        );

        if (followupFieldset.disabled) {

            event.preventDefault();
            return;

        }

        if (!validateFileSize(followupFieldset)) {

            event.preventDefault();
            return;

        }

        if (!validateFileType(followupFieldset)) {

            event.preventDefault();
            return;

        }

    } else if (currentStep !== 3) {

        event.preventDefault();
        return;

    }

    nextButton.disabled = true;
    backButton.disabled = true;

    nextButton.innerHTML = 'Mengirim Laporan...';

});


    /*
    |--------------------------------------------------------------------------
    | KONDISI AWAL
    |--------------------------------------------------------------------------
    */

    updateSections();

});
</script>

@endsection
