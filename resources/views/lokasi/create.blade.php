@extends('layouts.app')

@section('content')

<div class="dash lok-create-page">

    <section class="page-section">

        {{-- HEADER --}}
        <div class="page-top">
            <div class="page-heading">
                <a href="{{ route('lokasi.index') }}" class="back-link">
                    <span aria-hidden="true">←</span> Kembali ke Daftar Lokasi Aset
                </a>

                <span class="page-eyebrow">
                    <span class="live-dot"></span>
                    MASTER DATA
                </span>

                <h1>Tambah Lokasi Aset</h1>

                <p>Tambahkan lokasi baru untuk penyimpanan aset.</p>
            </div>

            <div class="page-art" aria-hidden="true">
                <div class="art-circle art-circle-one"></div>
                <div class="art-circle art-circle-two"></div>
                <div class="art-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- FORM --}}
        <div class="lok-card">
            <div class="lok-card-heading">
                <div>
                    <h3>Form Lokasi Aset</h3>
                    <p>Lengkapi nama dan deskripsi lokasi penyimpanan aset.</p>
                </div>
            </div>

            <div class="lok-card-body">
                <form
                    action="{{ route('lokasi.store') }}"
                    method="POST"
                >
                    @csrf

                    {{-- ID LOKASI --}}
                    <div class="form-group">
                        <label for="id_lokasi">
                            ID Lokasi
                        </label>

                        <input
                            type="text"
                            id="id_lokasi"
                            name="id_lokasi"
                            class="lok-input"
                            value="{{ $idLokasiBaru ?? old('id_lokasi') }}"
                            readonly
                        >

                        <small class="form-hint">
                            ID lokasi dibuat otomatis oleh sistem dan tidak dapat diubah.
                        </small>
                    </div>

                    {{-- NAMA LOKASI --}}
                    <div class="form-group">
                        <label for="nama_lokasi">
                            Nama Lokasi <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="nama_lokasi"
                            name="nama_lokasi"
                            class="lok-input @error('nama_lokasi') is-invalid @enderror"
                            value="{{ old('nama_lokasi') }}"
                            placeholder="Masukkan nama lokasi"
                            minlength="3"
                            maxlength="100"
                            required
                        >

                        @error('nama_lokasi')
                            <small class="input-error">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="form-group">
                        <label for="deskripsi">
                            Deskripsi
                        </label>

                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="5"
                            class="lok-input @error('deskripsi') is-invalid @enderror"
                            placeholder="Masukkan deskripsi lokasi..."
                        >{{ old('deskripsi') }}</textarea>

                        @error('deskripsi')
                            <small class="input-error">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    {{-- CATATAN --}}
                    <div class="form-note">
                        <span>ⓘ</span>
                        <div>
                            <strong>Catatan:</strong>
                            <span>
                                ID lokasi dibuat otomatis oleh sistem dan tidak dapat
                                diubah. Pastikan nama lokasi yang dimasukkan sudah sesuai
                                sebelum menyimpan data.
                            </span>
                        </div>
                    </div>

                    {{-- BUTTON --}}
                    <div class="form-actions">
                        <a
                            href="{{ route('lokasi.index') }}"
                            class="cancel-button"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="save-button"
                        >
                            Simpan Lokasi
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </section>

</div>

@endsection

@push('styles')
<style>
/* =====================================================
   GLOBAL (SAMA DENGAN INDEX DATA ASET)
===================================================== */

.dash.lok-create-page {
    --forest: #245b45;
    --forest-dark: #194532;
    --sage: #e9f2eb;
    --mint: #d8eee1;
    --ink: #23352c;
    --muted: #829087;
    --line: #e8eee9;

    width: min(100% - 56px, 1380px);
    margin: 0 auto;
    padding: 30px 0 35px;
    color: var(--ink);
    font-family: 'Poppins', 'Segoe UI', sans-serif;
}

.dash.lok-create-page *,
.dash.lok-create-page *::before,
.dash.lok-create-page *::after {
    box-sizing: border-box;
}

.dash.lok-create-page h1,
.dash.lok-create-page h3,
.dash.lok-create-page p {
    margin: 0;
}

.dash.lok-create-page a {
    -webkit-tap-highlight-color: transparent;
}

footer,
.footer,
.app-footer,
.site-footer {
    display: none !important;
}

/* =====================================================
   ANIMASI
===================================================== */

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50%      { transform: translateY(-10px); }
}

@keyframes softPulse {
    0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(83, 177, 122, .35); }
    50%      { opacity: .75; box-shadow: 0 0 0 7px rgba(83, 177, 122, 0); }
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

.dash.lok-create-page .page-top,
.dash.lok-create-page .lok-card {
    animation: fadeUp .65s ease both;
}

.dash.lok-create-page .lok-card { animation-delay: .08s; }

/* =====================================================
   HEADER (BANNER HIJAU)
===================================================== */

.dash.lok-create-page .page-section {
    width: 100%;
}

.dash.lok-create-page .page-top {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    min-height: 205px;
    overflow: hidden;
    padding: 30px 46px;
    margin-bottom: 22px;
    border: 1px solid #d5e8d9;
    border-radius: 23px;
    background:
        radial-gradient(circle at 90% 15%, rgba(255,255,255,.18), transparent 30%),
        linear-gradient(115deg, #194c37 0%, #28674a 58%, #3c805c 100%);
    color: #fff;
    box-shadow: 0 12px 30px rgba(31, 91, 62, .14);
}

.dash.lok-create-page .page-top::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 350px;
    top: -70px;
    right: 25%;
    background: rgba(255,255,255,.035);
    transform: rotate(35deg);
}

.dash.lok-create-page .page-heading {
    position: relative;
    z-index: 2;
    flex: 1;
    min-width: 0;
}

.dash.lok-create-page .back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 15px;
    margin-bottom: 18px;
    border: 1px solid rgba(255,255,255,.28);
    border-radius: 999px;
    background: rgba(255,255,255,.13);
    color: #fff;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    backdrop-filter: blur(6px);
    transition: .25s ease;
}

.dash.lok-create-page .back-link:hover {
    background: #fff;
    color: var(--forest);
    transform: translateX(-3px);
}

.dash.lok-create-page .page-eyebrow {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 8px;
    color: #d4ead9;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
}

.dash.lok-create-page .live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #a9e8b9;
    animation: softPulse 2s infinite;
}

.dash.lok-create-page .page-heading h1 {
    color: #fff;
    font-size: clamp(24px, 3vw, 34px);
    font-weight: 700;
    line-height: 1.3;
    letter-spacing: -.8px;
}

.dash.lok-create-page .page-heading p {
    max-width: 520px;
    margin-top: 10px;
    color: #d8e9dd;
    font-size: 13px;
    line-height: 1.8;
}

.dash.lok-create-page .page-art {
    position: relative;
    z-index: 1;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 170px;
    height: 150px;
    margin-right: 30px;
}

.dash.lok-create-page .art-circle {
    position: absolute;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 50%;
}

.dash.lok-create-page .art-circle-one { width: 150px; height: 150px; }

.dash.lok-create-page .art-circle-two {
    width: 110px;
    height: 110px;
    border-style: dashed;
    animation: spin 30s linear infinite;
}

.dash.lok-create-page .art-icon {
    display: grid;
    place-items: center;
    width: 82px;
    height: 82px;
    border: 1px solid rgba(255,255,255,.28);
    border-radius: 24px;
    background: rgba(255,255,255,.13);
    color: #e6f5e9;
    backdrop-filter: blur(8px);
    animation: float 4s ease-in-out infinite;
}

.dash.lok-create-page .art-icon svg {
    width: 40px;
    height: 40px;
}

/* =====================================================
   KARTU & FORM
===================================================== */

.dash.lok-create-page .lok-card {
    max-width: 920px;
    margin: 0 auto 20px;
    overflow: hidden;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(32, 67, 44, .04);
}

.dash.lok-create-page .lok-card-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 18px 22px;
    border-bottom: 1px solid #edf1ed;
    background: #fbfdfb;
}

.dash.lok-create-page .lok-card-heading h3 {
    color: #34483b;
    font-size: 15px;
    font-weight: 700;
}

.dash.lok-create-page .lok-card-heading p {
    margin-top: 4px;
    color: #929e95;
    font-size: 11px;
    line-height: 1.6;
}

.dash.lok-create-page .lok-card-body {
    padding: 24px;
}

.dash.lok-create-page .form-group {
    margin-bottom: 20px;
}

.dash.lok-create-page .form-group label {
    display: block;
    margin-bottom: 7px;
    color: #34483b;
    font-size: 12px;
    font-weight: 600;
}

.dash.lok-create-page .required {
    color: #bd6259;
}

.dash.lok-create-page .lok-input {
    display: block;
    width: 100%;
    min-width: 0;
    padding: 0 13px;
    border: 1px solid #dce9df;
    border-radius: 11px;
    background: #fbfdfb;
    color: var(--ink);
    font-family: inherit;
    font-size: 12px;
    outline: none;
    transition: .25s ease;
}

.dash.lok-create-page input.lok-input {
    height: 42px;
}

.dash.lok-create-page textarea.lok-input {
    min-height: 110px;
    padding: 11px 13px;
    resize: vertical;
    line-height: 1.6;
}

.dash.lok-create-page .lok-input:focus {
    border-color: #6aa583;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(56, 128, 88, .12);
}

.dash.lok-create-page .lok-input::placeholder {
    color: #9aa79f;
}

.dash.lok-create-page .lok-input[readonly] {
    background: #f2f5f3;
    color: #68776d;
    cursor: not-allowed;
}

.dash.lok-create-page .form-hint {
    display: block;
    margin-top: 6px;
    color: #929e95;
    font-size: 11px;
    line-height: 1.5;
}

.dash.lok-create-page .input-error {
    display: block;
    margin-top: 6px;
    color: #bd6259;
    font-size: 11px;
    font-weight: 500;
}

/* =====================================================
   CATATAN & BUTTON AKSI
===================================================== */

.dash.lok-create-page .form-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 22px;
    padding: 14px 16px;
    border: 1px solid #d2e9d7;
    border-radius: 13px;
    background: linear-gradient(145deg, #fff 25%, #e9f5ec);
    color: #526458;
    font-size: 12px;
    line-height: 1.65;
}

.dash.lok-create-page .form-note > span {
    color: #37835a;
    font-size: 14px;
    line-height: 1.4;
}

.dash.lok-create-page .form-note strong {
    color: var(--forest-dark);
}

.dash.lok-create-page .form-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    padding-top: 20px;
    border-top: 1px solid #edf1ed;
}

.dash.lok-create-page .cancel-button,
.dash.lok-create-page .save-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 130px;
    min-height: 42px;
    padding: 0 20px;
    border-radius: 11px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: .25s ease;
}

.dash.lok-create-page .cancel-button {
    border: 1px solid #dce9df;
    background: #fff;
    color: #526458;
}

.dash.lok-create-page .cancel-button:hover {
    background: var(--sage);
    border-color: #b9d6c0;
    color: var(--forest);
}

.dash.lok-create-page .save-button {
    border: none;
    background: var(--forest);
    color: #fff;
}

.dash.lok-create-page .save-button:hover {
    background: var(--forest-dark);
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(36, 91, 69, .22);
}

/* =====================================================
   RESPONSIVE — TABLET & HP
===================================================== */

@media (max-width: 900px) {
    .dash.lok-create-page .page-art {
        display: none;
    }
}

@media (max-width: 720px) {
    .dash.lok-create-page {
        width: calc(100% - 30px);
        padding-top: 20px;
    }

    .dash.lok-create-page .page-top {
        min-height: 0;
        padding: 24px 22px;
        border-radius: 20px;
    }

    .dash.lok-create-page .page-heading h1 {
        font-size: 25px;
    }

    .dash.lok-create-page .page-heading p {
        font-size: 12px;
    }

    .dash.lok-create-page .lok-card-heading,
    .dash.lok-create-page .lok-card-body {
        padding: 18px 16px;
    }

    .dash.lok-create-page .form-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .dash.lok-create-page .cancel-button,
    .dash.lok-create-page .save-button {
        width: 100%;
    }
}

@media (max-width: 380px) {
    .dash.lok-create-page {
        width: calc(100% - 24px);
    }

    .dash.lok-create-page .page-top {
        padding: 20px 18px;
    }

    .dash.lok-create-page .page-heading h1 {
        font-size: 22px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .dash.lok-create-page *,
    .dash.lok-create-page *::before,
    .dash.lok-create-page *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>
@endpush