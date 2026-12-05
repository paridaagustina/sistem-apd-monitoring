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

    .ccv-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(120deg, #1747bd, #3678ee);
        color: #fff;
        padding: 30px 32px;
        border-radius: 18px;
        margin-bottom: 24px;
        box-shadow: 0 12px 30px rgba(37, 99, 235, .15);
    }

    .ccv-header::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
        right: -45px;
        top: -80px;
    }

    .ccv-header h2 {
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 9px;
        position: relative;
        z-index: 1;
    }

    .ccv-header p {
        font-size: 14px;
        margin: 0 0 13px;
        opacity: .95;
        position: relative;
        z-index: 1;
    }

    .ccv-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255,255,255,.17);
        border: 1px solid rgba(255,255,255,.25);
        color: #fff;
        padding: 8px 13px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        position: relative;
        z-index: 1;
    }

    .ccv-alert {
        padding: 15px 18px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .ccv-alert ul {
        padding-left: 20px;
        margin-top: 8px;
    }

    .ccv-card {
        background: #fff;
        padding: 27px;
        border-radius: 17px;
        margin-bottom: 22px;
        border: 1px solid #e7edf5;
        box-shadow: 0 5px 20px rgba(15, 23, 42, .035);
    }

    .ccv-card h5 {
        display: flex;
        align-items: center;
        gap: 11px;
        color: #164e63;
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid #edf1f7;
    }

    .section-number {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #e8f5f9;
        color: #0e7490;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 800;
    }

    .ccv-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 21px 24px;
    }

    .ccv-field {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .ccv-field.full-width {
        grid-column: 1 / -1;
    }

    .ccv-label {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.5;
    }

    .required-mark {
        color: #ef4444;
        margin-left: 2px;
    }

    .ccv-input,
    .ccv-select {
        display: block;
        width: 100%;
        min-width: 0;
        height: 46px;
        padding: 11px 14px;
        border: 1px solid #dce4ef;
        border-radius: 10px;
        background: #fff;
        color: #26364d;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: .2s ease;
    }

    .ccv-input:focus,
    .ccv-select:focus {
        border-color: #0e7490;
        box-shadow: 0 0 0 3px rgba(14, 116, 144, .10);
    }

    .ccv-input:disabled,
    .ccv-select:disabled {
        background: #f1f5f9;
        color: #64748b;
        cursor: not-allowed;
    }

    .ccv-input::placeholder {
        color: #a0aec0;
    }

    .question {
        padding: 21px 0;
        border-bottom: 1px solid #edf1f7;
    }

    .question:first-of-type {
        padding-top: 0;
    }

    .question:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .question-title {
        color: #26364d;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.7;
        margin-bottom: 15px;
    }

    .question-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 25px;
        height: 25px;
        background: #e8f5f9;
        color: #0e7490;
        border-radius: 7px;
        margin-right: 7px;
        font-size: 12px;
        font-weight: 800;
    }

    .answer-options {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 5px;
    }

    .answer-options.vertical {
        flex-direction: column;
        align-items: stretch;
    }

    .answer-option {
        display: inline-flex;
        align-items: center;
        justify-content: flex-start;
        gap: 9px;
        min-width: 105px;
        padding: 11px 17px;
        border: 1px solid #dce4ef;
        border-radius: 10px;
        background: #fff;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all .2s ease;
    }

    .answer-option:hover {
        border-color: #0e7490;
        background: #f0fdfa;
    }

    .answer-option input {
        width: 16px;
        height: 16px;
        margin: 0;
        accent-color: #0e7490;
        cursor: pointer;
        flex-shrink: 0;
    }

    .answer-option:has(input:checked) {
        background: #e8f5f9;
        border-color: #0e7490;
        color: #0e7490;
    }

    .evidence-box {
        margin-top: 18px;
        padding: 17px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
    }

    .evidence-label {
        display: block;
        color: #334155;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .ccv-file {
        display: block;
        width: 100%;
        padding: 11px;
        background: #fff;
        border: 1px solid #dce4ef;
        border-radius: 9px;
        color: #475569;
        font-size: 12px;
        cursor: pointer;
    }

    .ccv-file:focus {
        outline: 2px solid rgba(14,116,144,.2);
        border-color: #0e7490;
    }

    .evidence-help {
        display: block;
        margin-top: 8px;
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.5;
    }

    .documentation-question {
        background: #f0fdfa;
        border: 1px solid #ccece8;
        border-radius: 13px;
        padding: 20px;
        margin-top: 20px;
    }

    .documentation-question .question-title {
        color: #115e59;
    }

    .risk-description {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 19px;
        color: #334155;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .risk-description p {
        margin: 0 0 15px;
    }

    .risk-description p:last-child {
        margin-bottom: 0;
    }

    .rc-section {
        display: none;
        animation: rcFadeIn .3s ease;
    }

    .rc-section fieldset {
        min-width: 0;
    }

    @keyframes rcFadeIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .ccv-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        margin: 27px 0 40px;
    }

    .btn-submit {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        min-height: 48px;
        padding: 13px 25px;
        background: linear-gradient(135deg, #0e7490, #164e63);
        color: #fff;
        border: none;
        border-radius: 11px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 5px 14px rgba(14, 116, 144, .17);
        transition: all .2s ease;
    }

    .btn-submit:hover {
        background: linear-gradient(135deg, #164e63, #0c4a6e);
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(14, 116, 144, .23);
    }

    .btn-submit:disabled {
        opacity: .65;
        cursor: not-allowed;
        transform: none;
    }

    @media (max-width: 700px) {
        .ccv-wrapper {
            margin-top: 5px;
        }

        .ccv-header {
            padding: 23px 20px;
        }

        .ccv-header h2 {
            font-size: 21px;
        }

        .ccv-card {
            padding: 20px 17px;
        }

        .ccv-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .ccv-field.full-width {
            grid-column: auto;
        }

        .ccv-card h5 {
            font-size: 14px;
            margin-bottom: 20px;
        }

        .answer-options {
            gap: 9px;
        }

        .answer-option {
            flex: 1;
            min-width: 90px;
        }

        .answer-options.vertical {
            flex-direction: column;
            align-items: stretch;
        }

        .answer-options.vertical .answer-option {
            justify-content: flex-start;
            width: 100%;
        }

        .ccv-actions {
            justify-content: stretch;
        }

        .btn-submit {
            width: 100%;
        }

        .rc-section {
            width: 100%;
        }
    }

    @media (max-width: 400px) {
        .ccv-header .ccv-badge {
            font-size: 10px;
        }

        .question-title {
            font-size: 13px;
        }
    }
</style>

<div class="ccv-wrapper">

    {{-- HEADER --}}
    <div class="ccv-header">
        <h2>Formulir CCV</h2>
        <p>Critical Control Verification</p>

        <span class="ccv-badge">
            🛡️ Critical Control Verification - UID KALSELTENG
        </span>
    </div>

    {{-- NOTIFIKASI SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success ccv-alert">
            ✓ {{ session('success') }}
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if(session('error'))
        <div class="alert alert-danger ccv-alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- VALIDASI ERROR --}}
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

        {{-- =========================================
             1. IDENTITAS OBSERVER
        ========================================== --}}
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
                           class="ccv-input"
                           value="UID KALSELTENG"
                           disabled>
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

        {{-- =========================================
             2. INFORMASI PEKERJAAN
        ========================================== --}}
        <div class="ccv-card">

            <h5>
                <span class="section-number">02</span>
                Informasi Pekerjaan
            </h5>

            <div class="ccv-grid">

                <div class="ccv-field">
                    <label class="ccv-label">
                        Lokasi Pekerjaan
                        <span class="required-mark">*</span>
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

                        <option value="">Pilih UP3 terlebih dahulu</option>

                    </select>
                </div>

            </div>
        </div>

        {{-- =========================================
             3. RISK CONTAINMENT
        ========================================== --}}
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
                    yang terjadi di lapangan/area pekerjaan. Data yang Anda
                    masukkan akan sangat berguna dalam tujuan kita
                    <strong>mengendalikan risiko pekerjaan dan mencegah
                    terjadinya kecelakaan kerja.</strong>
                </p>

                <p>
                    <strong>Catatan Pengisian:</strong><br>
                    <strong>Ya</strong>, apabila pada aktual pekerjaan sesuai
                    dengan list observasi yang ditanyakan.<br>

                    <strong>Tidak</strong>, apabila pada aktual pekerjaan
                    tidak sesuai dengan list observasi yang ditanyakan.
                </p>

            </div>

            {{-- PERTANYAAN PENGAWAS --}}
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

                    <label class="answer-option">
                        <input type="radio"
                               name="selected_rc"
                               value="RC1"
                               {{ old('selected_rc') == 'RC1' ? 'checked' : '' }}
                               required>
                        <span>RC1 - Bekerja Pada Jaringan Tidak Bertegangan</span>
                    </label>

                    <label class="answer-option">
                        <input type="radio"
                               name="selected_rc"
                               value="RC2"
                               {{ old('selected_rc') == 'RC2' ? 'checked' : '' }}
                               required>
                        <span>RC2 - Bekerja Pada Ketinggian</span>
                    </label>

                    <label class="answer-option">
                        <input type="radio"
                               name="selected_rc"
                               value="RC3"
                               {{ old('selected_rc') == 'RC3' ? 'checked' : '' }}
                               required>
                        <span>RC3 - Bekerja Pada Jaringan Bertegangan</span>
                    </label>

                </div>
            </div>

        </div>

        {{-- =========================================
             4. RC1
        ========================================== --}}
        <div class="ccv-card rc-section" id="sectionRC1">

            <h5>
                <span class="section-number">04</span>
                RC1 - Bekerja Pada Jaringan Tidak Bertegangan
            </h5>

            <fieldset id="fieldsetRC1" style="border:0;padding:0;margin:0;">

                @foreach($questions as $index => $question)

                    <div class="question">

                        <div class="question-title">
                            <span class="question-number">{{ $index + 1 }}</span>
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

                        @if($question['evidence'])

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

                <div class="documentation-question">

                    <div class="question-title">
                        📸 Dokumentasi Pelaksanaan Pekerjaan RC1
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

                {{-- PERTANYAAN TERAKHIR RC1 --}}
                <div class="question" style="margin-top:22px;">

                    <div class="question-title">
                        <span class="question-number">{{ count($questions) + 1 }}</span>
                        Apakah Masih Ada Aktivitas Observasi Risiko Lainnya Pada Pekerjaan Ini Selain Bekerja Pada Jaringan Tidak Bertegangan?
                        <span class="required-mark">*</span>
                    </div>

                    <div class="answer-options vertical">

                        <label class="answer-option">
                            <input type="radio"
                                   name="rc1_other_risk"
                                   value="Ada, Bekerja Pada Ketinggian"
                                   {{ old('rc1_other_risk') == 'Ada, Bekerja Pada Ketinggian' ? 'checked' : '' }}
                                   required>
                            <span>Ada, Bekerja Pada Ketinggian</span>
                        </label>

                        <label class="answer-option">
                            <input type="radio"
                                   name="rc1_other_risk"
                                   value="Ada, Bekerja Pada Jaringan Bertegangan"
                                   {{ old('rc1_other_risk') == 'Ada, Bekerja Pada Jaringan Bertegangan' ? 'checked' : '' }}
                                   required>
                            <span>Ada, Bekerja Pada Jaringan Bertegangan</span>
                        </label>

                        <label class="answer-option">
                            <input type="radio"
                                   name="rc1_other_risk"
                                   value="Tidak ada"
                                   {{ old('rc1_other_risk') == 'Tidak ada' ? 'checked' : '' }}
                                   required>
                            <span>Tidak ada</span>
                        </label>

                    </div>
                </div>

            </fieldset>
        </div>

        {{-- =========================================
             5. RC2
        ========================================== --}}
        <div class="ccv-card rc-section" id="sectionRC2">

            <h5>
                <span class="section-number">05</span>
                RC2 - Bekerja Pada Ketinggian
            </h5>

            <p style="font-size:13px;color:#475569;margin-bottom:20px;">
                Observasi CCV: Bekerja Pada Ketinggian
            </p>

            <fieldset id="fieldsetRC2" style="border:0;padding:0;margin:0;">

                @foreach($questionsRC2 as $index => $question)

                    <div class="question">

                        <div class="question-title">
                            <span class="question-number">{{ $index + 1 }}</span>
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

                        @if($question['evidence'])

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
                                    Unggah foto sebagai bukti observasi
                                    {{ $question['text'] }}.
                                    Maksimal 10 MB.
                                </small>

                            </div>

                        @endif

                    </div>

                @endforeach

                <div class="documentation-question">

                    <div class="question-title">
                        📸 Dokumentasi Pelaksanaan Pekerjaan RC2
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

        {{-- =========================================
             6. RC3
        ========================================== --}}
        <div class="ccv-card rc-section" id="sectionRC3">

            <h5>
                <span class="section-number">06</span>
                RC3 - Bekerja Pada Jaringan Bertegangan
            </h5>

            <p style="font-size:13px;color:#475569;margin-bottom:20px;">
                Observasi CCV: Bekerja Pada Jaringan Bertegangan
            </p>

            <fieldset id="fieldsetRC3" style="border:0;padding:0;margin:0;">

                {{-- PERTANYAAN 1 --}}
                <div class="question">

                    <div class="question-title">
                        <span class="question-number">1</span>
                        Metode Pekerjaan dalam Keadaan Bertegangan
                        <span class="required-mark">*</span>
                    </div>

                    <p style="font-size:13px;color:#475569;line-height:1.7;margin-bottom:15px;">
                        Memastikan memiliki metode pekerjaan dalam keadaan
                        bertegangan pada (SR / JTR / JTM).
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

                {{-- PERTANYAAN 2 --}}
                <div class="question">

                    <div class="question-title">
                        <span class="question-number">2</span>
                        Foto Penggunaan APD
                        <span class="required-mark">*</span>
                    </div>

                    <p style="font-size:13px;color:#475569;line-height:1.7;margin-bottom:15px;">
                        Foto penggunaan APD (Sarung Tangan Berisolasi,
                        Sepatu Safety, Helm) pada saat pekerjaan.
                    </p>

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
                            sepatu safety, dan helm.
                            Maksimal 10 MB.
                        </small>

                    </div>

                </div>

                {{-- PERTANYAAN 3 --}}
                <div class="question">

                    <div class="question-title">
                        <span class="question-number">3</span>
                        Penggunaan Alat Kerja Berisolasi
                        <span class="required-mark">*</span>
                    </div>

                    <p style="font-size:13px;color:#475569;line-height:1.7;margin-bottom:15px;">
                        Menggunakan alat kerja berisolasi.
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

                {{-- PERTANYAAN 4 --}}
                <div class="question">

                    <div class="question-title">
                        <span class="question-number">4</span>
                        Foto Pelaksanaan Pekerjaan RC3
                        <span class="required-mark">*</span>
                    </div>

                    <div class="evidence-box">

                        <label class="evidence-label">
                            📷 Upload Foto Pelaksanaan Pekerjaan
                            <span class="required-mark">*</span>
                        </label>

                        <input type="file"
                               name="evidence[rc3_pelaksanaan]"
                               class="ccv-file"
                               accept="image/jpeg,image/png,image/webp"
                               required>

                        <small class="evidence-help">
                            Upload foto dokumentasi pelaksanaan pekerjaan RC3.
                            Maksimal 10 MB.
                        </small>

                    </div>

                </div>

            </fieldset>
        </div>

        {{-- =========================================
             TOMBOL BERIKUTNYA / KIRIM
        ========================================== --}}
        <div class="ccv-actions">

            <button type="button"
                    class="btn-submit"
                    id="nextButton">

                <span>→</span>
                Berikutnya

            </button>

        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('ccvForm');
    const nextButton = document.getElementById('nextButton');

    const executingUnit = document.getElementById('executingUnit');
    const customerServiceUnit = document.getElementById('customerServiceUnit');

    /*
     * DAFTAR ULP BERDASARKAN UP3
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
     * MENGUBAH PILIHAN ULP SESUAI UP3
     */
    function updateULP(selectedValue = '') {

        const selectedUP3 = executingUnit.value;

        customerServiceUnit.innerHTML = '';

        const ulpList = ulpByUp3[selectedUP3];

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

    // Pulihkan pilihan lama jika validasi sebelumnya gagal.
    updateULP(@json(old('customer_service_unit')));

    /*
     * PENGATURAN RC
     */
    const sections = {
        RC1: {
            section: document.getElementById('sectionRC1'),
            fieldset: document.getElementById('fieldsetRC1')
        },
        RC2: {
            section: document.getElementById('sectionRC2'),
            fieldset: document.getElementById('fieldsetRC2')
        },
        RC3: {
            section: document.getElementById('sectionRC3'),
            fieldset: document.getElementById('fieldsetRC3')
        }
    };

    // Tahap 1 = identitas dan pilihan RC.
    // Tahap 2 = pertanyaan RC yang dipilih.
    // Tahap 3 = tombol kirim sudah ditampilkan.
    let currentStep = 1;

    /*
     * MENAMPILKAN RC YANG DIPILIH
     */
    function updateRiskSection() {

        const selected = document.querySelector(
            'input[name="selected_rc"]:checked'
        );

        const selectedRC = selected ? selected.value : '';

        Object.keys(sections).forEach(function (rc) {

            const isActive = currentStep >= 2 && selectedRC === rc;

            const section = sections[rc].section;
            const fieldset = sections[rc].fieldset;

            if (!section || !fieldset) {
                return;
            }

            section.style.display = isActive ? 'block' : 'none';

            // Pertanyaan RC lain dinonaktifkan agar tidak ikut divalidasi.
            fieldset.disabled = !isActive;

        });
    }

    /*
     * TOMBOL BERIKUTNYA DAN TAHAP KIRIM
     */
    nextButton.addEventListener('click', function () {

        const selectedRC = document.querySelector(
            'input[name="selected_rc"]:checked'
        );

        if (!selectedRC) {
            alert('Silakan pilih salah satu Risk Containment (RC).');
            return;
        }

        // TAHAP 1: tampilkan pertanyaan RC yang dipilih.
        if (currentStep === 1) {

            // Validasi identitas, informasi pekerjaan, dan pilihan RC.
            if (!form.reportValidity()) {
                return;
            }

            currentStep = 2;
            updateRiskSection();

            const activeSection = sections[selectedRC.value].section;

            if (activeSection) {
                setTimeout(function () {
                    activeSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }, 100);
            }

            return;
        }

        // TAHAP 2: validasi seluruh pertanyaan RC aktif terlebih dahulu.
        // Untuk RC1, pertanyaan terakhir wajib dijawab sebelum tombol kirim muncul.
        if (currentStep === 2) {

            if (!form.reportValidity()) {
                return;
            }

            const activeFieldset = sections[selectedRC.value].fieldset;
            const fileInputs = activeFieldset.querySelectorAll(
                'input[type="file"]'
            );

            for (const input of fileInputs) {

                if (
                    input.files.length > 0 &&
                    input.files[0].size > 10 * 1024 * 1024
                ) {
                    alert(
                        'Ukuran file "' + input.files[0].name +
                        '" melebihi batas maksimal 10 MB.'
                    );

                    input.focus();
                    return;
                }
            }

            // Tombol baru berubah menjadi Kirim setelah semua pertanyaan RC terisi.
            currentStep = 3;
            nextButton.type = 'submit';
            nextButton.innerHTML = '<span>✓</span> Kirim Laporan CCV';
        }

    });

    /*
     * VALIDASI SEBELUM LAPORAN DIKIRIM
     */
    form.addEventListener('submit', function (event) {

        if (currentStep !== 3) {
            event.preventDefault();
            return;
        }

        const selectedRC = document.querySelector(
            'input[name="selected_rc"]:checked'
        );

        if (!selectedRC) {
            event.preventDefault();
            alert('Silakan pilih Risk Containment terlebih dahulu.');
            return;
        }

        const activeFieldset = sections[selectedRC.value].fieldset;

        // Validasi seluruh jawaban dan foto pada RC aktif.
        if (!form.reportValidity()) {
            event.preventDefault();
            return;
        }

        // Validasi ukuran foto maksimal 10 MB.
        const fileInputs = activeFieldset.querySelectorAll(
            'input[type="file"]'
        );

        for (const input of fileInputs) {

            if (input.files.length > 0) {

                const file = input.files[0];

                if (file.size > 10 * 1024 * 1024) {

                    event.preventDefault();

                    alert(
                        'Ukuran file "' + file.name +
                        '" melebihi batas maksimal 10 MB.'
                    );

                    input.focus();
                    return;
                }
            }
        }

        // Cegah pengiriman laporan berulang kali.
        nextButton.disabled = true;
        nextButton.innerHTML = 'Mengirim Laporan...';

    });

    /*
     * KONDISI AWAL
     * Pertanyaan RC belum ditampilkan.
     */
    updateRiskSection();

});
</script>

@endsection