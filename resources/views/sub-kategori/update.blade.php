@extends('layouts.app')

@section('content')

<div class="dash update-page">

    {{-- HEADER --}}
    <div class="page-top">
        <div class="page-heading">
            <a
                href="{{ route(
                    'kategori.sub-kategori.index',
                    $kategori->id_kategori
                ) }}"
                class="back-link"
                title="Kembali ke Sub Kategori"
            >
                <span aria-hidden="true">←</span> Kembali ke Sub Kategori
            </a>

            <span class="page-eyebrow">
                <span class="live-dot"></span>
                MASTER DATA · {{ $kategori->nama_kategori }}
            </span>

            <h1>Ubah Sub Kategori</h1>

            <p>
                Ubah data sub kategori
                <strong>{{ $subKategori->nama_sub_kategori }}</strong>.
            </p>
        </div>

        <div class="page-art" aria-hidden="true">
            <div class="art-circle art-circle-one"></div>
            <div class="art-circle art-circle-two"></div>
            <div class="art-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 20h9"/>
                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- FORM --}}
    <div class="form-card">
        <div class="form-card-header">
            <h3>Form Ubah Sub Kategori</h3>
            <p>Perbarui data sub kategori untuk {{ $kategori->nama_kategori }} ({{ $kategori->id_kategori }}).</p>
        </div>

        <form
            action="{{ route(
                'kategori.sub-kategori.update',
                [
                    'id_kategori' => $kategori->id_kategori,
                    'id' => $subKategori->id_sub_kategori
                ]
            ) }}"
            method="POST"
            enctype="multipart/form-data"
            class="sub-kategori-form"
        >

            @csrf
            @method('PUT')

            {{-- ID SUB KATEGORI --}}
            <div class="form-group">
                <label for="id_sub_kategori">
                    ID Sub Kategori
                </label>

                <input
                    type="text"
                    id="id_sub_kategori"
                    value="{{ $subKategori->id_sub_kategori }}"
                    readonly
                >
            </div>

            {{-- KATEGORI --}}
            <div class="form-group">
                <label for="kategori">
                    Kategori
                </label>

                <input
                    type="text"
                    id="kategori"
                    value="{{ $kategori->nama_kategori }}"
                    readonly
                >
            </div>

            {{-- NAMA SUB KATEGORI --}}
            <div class="form-group">
                <label for="nama_sub_kategori">
                    Nama Sub Kategori
                    <span>*</span>
                </label>

                <input
                    type="text"
                    id="nama_sub_kategori"
                    name="nama_sub_kategori"
                    value="{{ old(
                        'nama_sub_kategori',
                        $subKategori->nama_sub_kategori
                    ) }}"
                    required
                >

                @error('nama_sub_kategori')
                    <small class="input-error">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            {{-- GAMBAR --}}
            <div class="form-group">
                <label for="gambar">
                    Gambar
                </label>

                @if ($subKategori->gambar)
                    <div class="current-image">
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($subKategori->gambar) }}"
                            alt="Gambar {{ $subKategori->nama_sub_kategori }}"
                        >

                        <div class="current-image-info">
                            <strong>
                                Gambar saat ini
                            </strong>

                            <span>
                                Pilih file baru jika ingin mengganti gambar.
                            </span>
                        </div>
                    </div>
                @endif

                <input
                    type="file"
                    id="gambar"
                    name="gambar"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                @error('gambar')
                    <small class="input-error">
                        {{ $message }}
                    </small>
                @enderror

                <small class="form-help">
                    Kosongkan jika tidak ingin mengganti gambar.
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>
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
                    placeholder="Masukkan deskripsi sub kategori"
                >{{ old(
                    'deskripsi',
                    $subKategori->deskripsi
                ) }}</textarea>

                @error('deskripsi')
                    <small class="input-error">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            {{-- CATATAN --}}
            <div class="form-note">
                <strong>Catatan:</strong>

                ID sub kategori dan kategori induk tidak dapat diubah.
                Perubahan hanya dilakukan pada nama, gambar, dan deskripsi.
            </div>

            {{-- BUTTON --}}
            <div class="form-actions">
                <a
                    href="{{ route(
                        'kategori.sub-kategori.index',
                        $kategori->id_kategori
                    ) }}"
                    class="cancel-button"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="save-button"
                >
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

</div>

@endsection

@push('styles')
<style>
/* =====================================================
   GLOBAL (SAMA DENGAN INDEX DATA ASET)
===================================================== */

.dash {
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

.dash *,
.dash *::before,
.dash *::after {
    box-sizing: border-box;
}

.dash h1,
.dash h3,
.dash p {
    margin: 0;
}

.dash a {
    -webkit-tap-highlight-color: transparent;
}

/* Hilangkan footer */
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

.page-top,
.form-card {
    animation: fadeUp .65s ease both;
}

.form-card { animation-delay: .12s; }

/* =====================================================
   HEADER (BANNER HIJAU)
===================================================== */

.page-top {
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

.page-top::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 350px;
    top: -70px;
    right: 25%;
    background: rgba(255,255,255,.035);
    transform: rotate(35deg);
}

.page-heading {
    position: relative;
    z-index: 2;
    flex: 1;
    min-width: 0;
}

.back-link {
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

.back-link:hover {
    background: #fff;
    color: var(--forest);
    transform: translateX(-3px);
}

.page-eyebrow {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 8px;
    color: #d4ead9;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
}

.live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #a9e8b9;
    animation: softPulse 2s infinite;
}

.page-heading h1 {
    color: #fff;
    font-size: clamp(24px, 3vw, 34px);
    font-weight: 700;
    line-height: 1.3;
    letter-spacing: -.8px;
}

.page-heading p {
    max-width: 520px;
    margin-top: 10px;
    color: #d8e9dd;
    font-size: 13px;
    line-height: 1.8;
}

.page-heading p strong {
    color: #fff;
    font-weight: 700;
}

.page-art {
    position: relative;
    z-index: 1;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 170px;
    height: 150px;
    margin-right: 30px;
}

.art-circle {
    position: absolute;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 50%;
}

.art-circle-one { width: 150px; height: 150px; }

.art-circle-two {
    width: 110px;
    height: 110px;
    border-style: dashed;
    animation: spin 30s linear infinite;
}

.art-icon {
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

.art-icon svg {
    width: 40px;
    height: 40px;
}

/* =====================================================
   FORM CARD
===================================================== */

.form-card {
    width: 100%;
    max-width: 920px;
    margin: 0 auto;
    overflow: hidden;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(32, 67, 44, .04);
}

.form-card-header {
    padding: 18px 24px;
    border-bottom: 1px solid #edf1ed;
    background: #fbfdfb;
}

.form-card-header h3 {
    color: #34483b;
    font-size: 15px;
    font-weight: 700;
}

.form-card-header p {
    margin-top: 4px;
    color: #929e95;
    font-size: 11px;
    line-height: 1.6;
}

.sub-kategori-form {
    padding: 24px;
}

/* =====================================================
   FORM GROUP
===================================================== */

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #34483b;
    font-size: 12px;
    font-weight: 600;
}

.form-group label span {
    color: #bd6259;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 11px 14px;
    border: 1px solid #dce9df;
    border-radius: 11px;
    outline: none;
    background: #fbfdfb;
    color: var(--ink);
    font-family: inherit;
    font-size: 12px;
    line-height: 1.6;
    transition: .25s ease;
}

.form-group input[type="file"] {
    padding: 9px 12px;
    background: #fff;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #6aa583;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(56, 128, 88, .12);
}

.form-group input[readonly] {
    background: #f3f7f4;
    color: #829087;
    cursor: not-allowed;
}

.form-group textarea {
    min-height: 120px;
    resize: vertical;
}

/* =====================================================
   CURRENT IMAGE
===================================================== */

.current-image {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
    padding: 12px;
    background: #f7fbf8;
    border: 1px solid #dce9df;
    border-radius: 12px;
}

.current-image img {
    width: 72px;
    height: 72px;
    flex-shrink: 0;
    object-fit: cover;
    border-radius: 9px;
    border: 1px solid #dce9df;
}

.current-image-info {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.current-image-info strong {
    color: #34483b;
    font-size: 12px;
    font-weight: 700;
}

.current-image-info span {
    color: #829087;
    font-size: 11px;
}

/* =====================================================
   HELP, ERROR & NOTE
===================================================== */

.form-help {
    display: block;
    margin-top: 6px;
    color: #929e95;
    font-size: 11px;
    line-height: 1.5;
}

.input-error {
    display: block;
    margin-top: 6px;
    color: #bd6259;
    font-size: 11px;
    font-weight: 500;
}

.form-note {
    margin-bottom: 22px;
    padding: 14px 16px;
    border: 1px solid #e6d7b7;
    border-radius: 13px;
    background: #fbf6ea;
    color: #8d6828;
    font-size: 12px;
    line-height: 1.65;
}

/* =====================================================
   BUTTON
===================================================== */

.form-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    padding-top: 20px;
    border-top: 1px solid #edf1ed;
}

.cancel-button,
.save-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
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

.cancel-button {
    border: 1px solid #dce9df;
    background: #fff;
    color: #526458;
}

.cancel-button:hover {
    background: var(--sage);
    border-color: #b9d6c0;
    color: var(--forest);
}

.save-button {
    border: none;
    background: var(--forest);
    color: #fff;
}

.save-button:hover {
    background: var(--forest-dark);
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(36, 91, 69, .22);
}

/* =====================================================
   RESPONSIVE — TABLET & HP
===================================================== */

@media (max-width: 720px) {
    .dash {
        width: calc(100% - 30px);
        padding-top: 20px;
    }

    .page-top {
        min-height: 0;
        padding: 24px 22px;
        border-radius: 20px;
    }

    .page-art {
        display: none;
    }

    .page-heading h1 {
        font-size: 25px;
    }

    .page-heading p {
        font-size: 12px;
    }

    .form-card-header,
    .sub-kategori-form {
        padding: 18px 16px;
    }

    .form-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .cancel-button,
    .save-button {
        width: 100%;
    }
}

@media (max-width: 380px) {
    .dash {
        width: calc(100% - 24px);
    }

    .page-top {
        padding: 20px 18px;
    }

    .page-heading h1 {
        font-size: 22px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .dash *,
    .dash *::before,
    .dash *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>
@endpush