
<style>
    /* ==============================
       FORM PEKERJA APDMONITOR
    ============================== */

    .form-pekerja-wrapper {
        width: 100%;
        max-width: 850px;
        margin: 25px auto;
        padding: 0 15px 30px;
        color: #1e293b;
        box-sizing: border-box;
    }

    .form-pekerja-wrapper * {
        box-sizing: border-box;
    }

    .form-pekerja-card {
        background: #ffffff;
        border: 1px solid #e8edf5;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(15, 23, 42, .055);
    }

    /* HEADER */

    .form-pekerja-header {
        padding: 27px 30px;
        background: linear-gradient(135deg, #eff6ff, #f8fbff);
        border-bottom: 1px solid #e8edf5;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .form-header-icon {
        width: 52px;
        height: 52px;
        min-width: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 25px;
    }

    .form-header-text h2 {
        margin: 0 0 6px;
        font-size: 20px;
        font-weight: 800;
        color: #172b4d;
    }

    .form-header-text p {
        margin: 0;
        color: #718096;
        font-size: 12px;
        line-height: 1.6;
    }

    /* BODY */

    .form-pekerja-body {
        padding: 30px;
    }

    .form-section-title {
        margin: 0 0 22px;
        padding-bottom: 12px;
        border-bottom: 1px solid #edf1f6;
        color: #334155;
        font-size: 13px;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .form-section-title span {
        width: 25px;
        height: 25px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        font-size: 13px;
    }

    /* FIELD */

    .form-pekerja .form-grup {
        margin-bottom: 22px;
    }

    .form-pekerja .form-label {
        display: block;
        margin-bottom: 9px;
        color: #334155;
        font-size: 12px;
        font-weight: 800;
    }

    .form-pekerja .wajib {
        color: #ef4444;
    }

    .form-pekerja .form-control {
        width: 100%;
        height: 47px;
        padding: 0 14px;
        border: 1px solid #dce4ee;
        border-radius: 10px;
        outline: none;
        background: #ffffff;
        color: #334155;
        font-family: inherit;
        font-size: 12px;
        transition: all .2s ease;
    }

    .form-pekerja .form-control::placeholder {
        color: #a0aec0;
    }

    .form-pekerja .form-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, .10);
    }

    .form-pekerja select.form-control {
        cursor: pointer;
    }

    /* FOTO */

    .upload-foto-area {
        padding: 18px;
        border: 1px dashed #bfcee0;
        border-radius: 12px;
        background: #f8fbff;
        transition: .2s;
    }

    .upload-foto-area:hover {
        border-color: #3b82f6;
        background: #f3f8ff;
    }

    .foto-preview-container {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 14px;
    }

    .foto-preview {
        width: 78px;
        height: 78px;
        min-width: 78px;
        border-radius: 13px;
        object-fit: cover;
        border: 2px solid #e2e8f0;
        background: #ffffff;
    }

    .foto-placeholder {
        width: 78px;
        height: 78px;
        min-width: 78px;
        border-radius: 13px;
        background: #eaf1fb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 29px;
        color: #7c9ac5;
    }

    .foto-preview-info strong {
        display: block;
        margin-bottom: 5px;
        color: #334155;
        font-size: 12px;
    }

    .foto-preview-info small {
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.5;
    }

    .form-pekerja input[type="file"] {
        width: 100%;
        padding: 9px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #ffffff;
        color: #64748b;
        font-family: inherit;
        font-size: 11px;
    }

    .form-pekerja input[type="file"]::file-selector-button {
        margin-right: 12px;
        padding: 8px 12px;
        border: none;
        border-radius: 7px;
        background: #eaf2ff;
        color: #2563eb;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .form-petunjuk {
        margin-top: 8px;
        color: #94a3b8;
        font-size: 10px;
        line-height: 1.5;
    }

    /* ERROR */

    .form-error {
        margin-top: 7px;
        color: #dc2626;
        font-size: 11px;
        font-weight: 600;
    }

    .form-control.is-invalid {
        border-color: #ef4444;
    }

    /* INFORMASI ULP */

    .ulp-info {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-top: 9px;
        padding: 10px 12px;
        border-radius: 8px;
        background: #eff6ff;
        color: #52709b;
        font-size: 10px;
        line-height: 1.6;
    }

    /* BUTTON */

    .form-pekerja-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #edf1f6;
    }

    .form-actions-info {
        color: #94a3b8;
        font-size: 10px;
    }

    .form-actions-buttons {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
    }

    .btn-form {
        min-height: 42px;
        padding: 0 19px;
        border: none;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: all .2s ease;
    }

    .btn-simpan {
        background: #2563eb;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(37, 99, 235, .16);
    }

    .btn-simpan:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    .btn-kembali {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-kembali:hover {
        background: #e2e8f0;
    }

    /* RESPONSIVE */

    @media(max-width: 600px) {
        .form-pekerja-wrapper {
            margin-top: 12px;
            padding: 0 10px 20px;
        }

        .form-pekerja-header {
            padding: 20px;
            gap: 12px;
        }

        .form-header-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            font-size: 21px;
        }

        .form-header-text h2 {
            font-size: 17px;
        }

        .form-pekerja-body {
            padding: 20px;
        }

        .form-pekerja-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .form-actions-buttons {
            width: 100%;
        }

        .form-actions-buttons .btn-form {
            flex: 1;
        }

        .form-actions-info {
            text-align: center;
        }
    }
</style>

<div class="form-pekerja-wrapper">

    <div class="form-pekerja form-pekerja-card">

        {{-- HEADER --}}
        <div class="form-pekerja-header">

            <div class="form-header-icon">
                👷
            </div>

            <div class="form-header-text">
                <h2>
                    {{ $worker->exists ? 'Edit Data Petugas' : 'Tambah Petugas' }}
                </h2>

                <p>
                    {{ $worker->exists
                        ? 'Perbarui informasi pekerja lapangan APDMONITOR.'
                        : 'Lengkapi informasi pekerja baru untuk dimasukkan ke sistem APDMONITOR.' }}
                </p>
            </div>

        </div>

        {{-- BODY --}}
        <div class="form-pekerja-body">

            <div class="form-section-title">
                <span>✎</span>
                Informasi Data Petugas
            </div>

            <form
                method="POST"
                enctype="multipart/form-data"
                action="{{ $worker->exists
                    ? route('admin.workers.update', $worker)
                    : route('admin.workers.store') }}"
            >

                @csrf

                @if($worker->exists)
                    @method('PUT')
                @endif

                {{-- NAMA --}}
                <div class="form-grup">

                    <label for="name" class="form-label">
                        Nama Lengkap <span class="wajib">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $worker->name) }}"
                        placeholder="Contoh: Muhammad Paisal Alparisi"
                        maxlength="100"
                        required
                    >

                    @error('name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- FOTO --}}
                <div class="form-grup">

                    <label for="photo" class="form-label">
                        Foto Petugas
                    </label>

                    <div class="upload-foto-area">

                        <div class="foto-preview-container">

                            @if($worker->photo)
                                <img
                                    id="previewFoto"
                                    src="{{ asset('storage/' . $worker->photo) }}"
                                    class="foto-preview"
                                    alt="Foto petugas"
                                >

                                <div id="placeholderFoto"
                                     class="foto-placeholder"
                                     style="display:none;">
                                    👤
                                </div>
                            @else
                                <img
                                    id="previewFoto"
                                    src=""
                                    class="foto-preview"
                                    alt="Pratinjau foto"
                                    style="display:none;"
                                >

                                <div id="placeholderFoto"
                                     class="foto-placeholder">
                                    👤
                                </div>
                            @endif

                            <div class="foto-preview-info">
                                <strong>Foto Profil Petugas</strong>
                                <small>
                                    Gunakan foto yang jelas agar identitas
                                    petugas mudah dikenali.
                                </small>
                            </div>

                        </div>

                        <input
                            type="file"
                            id="photo"
                            name="photo"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        <div class="form-petunjuk">
                            Format JPG, JPEG, PNG, atau WEBP.
                            Ukuran maksimal 2 MB.
                        </div>

                    </div>

                    @error('photo')
                        <div class="form-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- JABATAN --}}
                <div class="form-grup">

                    <label for="position" class="form-label">
                        Jabatan <span class="wajib">*</span>
                    </label>

                    <input
                        type="text"
                        id="position"
                        name="position"
                        class="form-control @error('position') is-invalid @enderror"
                        value="{{ old('position', $worker->position) }}"
                        placeholder="Contoh: Petugas Lapangan"
                        maxlength="100"
                        required
                    >

                    @error('position')
                        <div class="form-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- UNIT / ULP --}}
                <div class="form-grup">

                    <label for="department" class="form-label">
                        Unit / ULP <span class="wajib">*</span>
                    </label>

                    <select
                        id="department"
                        name="department"
                        class="form-control @error('department') is-invalid @enderror"
                        required
                    >

                        <option value="">-- Pilih Unit / ULP --</option>

                        @foreach($units as $unit)
                            <option
                                value="{{ $unit }}"
                                {{ old('department', $worker->department) == $unit ? 'selected' : '' }}
                            >
                                {{ $unit }}
                            </option>
                        @endforeach

                    </select>

                    <div class="ulp-info">
                        <span>ⓘ</span>
                        <span>
                            Pilih Unit / ULP sesuai lokasi kerja petugas.
                            Data ini akan digunakan untuk mengelompokkan
                            pekerja berdasarkan unit kerja.
                        </span>
                    </div>

                    @error('department')
                        <div class="form-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- TOMBOL --}}
                <div class="form-pekerja-actions">

                    <div class="form-actions-info">
                        <span class="wajib">*</span>
                        Wajib diisi
                    </div>

                    <div class="form-actions-buttons">

                        <button type="submit" class="btn-form btn-simpan">
                            ✓
                            {{ $worker->exists
                                ? 'Simpan Perubahan'
                                : 'Simpan Petugas' }}
                        </button>

                        <a
                            href="{{ route('admin.workers.index') }}"
                            class="btn-form btn-kembali"
                        >
                            ← Kembali
                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const inputFoto = document.getElementById('photo');
        const previewFoto = document.getElementById('previewFoto');
        const placeholderFoto = document.getElementById('placeholderFoto');

        if (!inputFoto || !previewFoto) {
            return;
        }

        let fotoSebelumnya = null;

        inputFoto.addEventListener('change', function (event) {

            const file = event.target.files[0];

            if (!file) {
                return;
            }

            const formatDiizinkan = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!formatDiizinkan.includes(file.type)) {
                alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
                inputFoto.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                inputFoto.value = '';
                return;
            }

            if (fotoSebelumnya) {
                URL.revokeObjectURL(fotoSebelumnya);
            }

            fotoSebelumnya = URL.createObjectURL(file);

            previewFoto.src = fotoSebelumnya;
            previewFoto.style.display = 'block';

            if (placeholderFoto) {
                placeholderFoto.style.display = 'none';
            }

        });

    });
</script>
