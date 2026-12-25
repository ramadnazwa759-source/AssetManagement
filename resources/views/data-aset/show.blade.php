@extends('layouts.app')

@section('content')

<div class="dash detail-page">

    {{-- HEADER --}}
    <div class="page-header">
        <div class="header-left">
            <a href="{{ route('aset.index') }}" class="back-button">
                <span aria-hidden="true">←</span> Kembali
            </a>

            <span class="page-eyebrow">
                <span class="live-dot"></span>
                DATA ASET
            </span>

            <h1>Detail Unit Aset</h1>

            <p>
                Informasi lengkap unit aset yang telah terdaftar.
            </p>
        </div>

        <div class="header-art" aria-hidden="true">
            <div class="art-circle art-circle-one"></div>
            <div class="art-circle art-circle-two"></div>
            <div class="art-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3 3 7.5 12 12l9-4.5L12 3ZM3 12l9 4.5 9-4.5M3 16.5 12 21l9-4.5"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- DETAIL CARD --}}
    <div class="detail-card">

        {{-- IDENTITAS ASET --}}
        <div class="section-heading">
            <div>
                <h2>Informasi Aset</h2>
                <p>Identitas dan informasi dasar unit aset.</p>
            </div>

            <span class="status-badge
                {{ $aset->status_aset === 'Tersedia' ? 'status-tersedia' : '' }}
                {{ $aset->status_aset === 'Dipinjam' ? 'status-dipinjam' : '' }}
                {{ $aset->status_aset === 'Perlu Perbaikan' ? 'status-perbaikan' : '' }}
                {{ $aset->status_aset === 'Nonaktif' ? 'status-nonaktif' : '' }}">
                {{ $aset->status_aset }}
            </span>
        </div>

        {{-- GAMBAR --}}
        @if ($aset->gambar)
            <div class="asset-image">
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($aset->gambar) }}"
                    alt="Gambar {{ $aset->nama_aset }}"
                >
            </div>
        @else
            <div class="image-placeholder">
                <span>Tidak ada gambar aset</span>
            </div>
        @endif

        {{-- DATA --}}
        <div class="detail-grid">

            <div class="detail-item">
                <span class="detail-label">Kode Aset</span>
                <span class="detail-value">{{ $aset->kode_aset }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Nama Aset</span>
                <span class="detail-value">{{ $aset->nama_aset }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Jenis Aset</span>
                <span class="detail-value">
                    {{ $aset->jenis->nama_jenis ?? '-' }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Kategori</span>
                <span class="detail-value">
                    {{ $aset->jenis?->subKategori?->kategori?->nama_kategori ?? '-' }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Sub Kategori</span>
                <span class="detail-value">
                    {{ $aset->jenis?->subKategori?->nama_sub_kategori ?? '-' }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Lokasi Aset</span>
                <span class="detail-value">
                    {{ $aset->lokasi?->nama_lokasi ?? 'Lokasi Tidak Ditemukan' }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Tanggal Beli</span>
                <span class="detail-value">
                    {{ $aset->tanggal_beli ? $aset->tanggal_beli->format('d/m/Y') : '-' }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Kondisi Aset</span>
                <span class="detail-value">
                    {{ $aset->kondisi_aset }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Status Aset</span>
                <span class="detail-value">
                    {{ $aset->status_aset }}
                </span>
            </div>

        </div>

        {{-- KETERANGAN --}}
        <div class="description-section">
            <span class="detail-label">Keterangan</span>

            <div class="description-content">
                @if ($aset->keterangan)
                    {{ $aset->keterangan }}
                @else
                    <span class="empty-description">
                        Tidak ada keterangan untuk aset ini.
                    </span>
                @endif
            </div>
        </div>

        {{-- CATATAN --}}
        <div class="form-note">
            <strong>Informasi:</strong>

            Halaman ini menampilkan detail satu unit aset. Perubahan informasi
            dapat dilakukan melalui halaman edit sesuai field yang diizinkan.
        </div>

        {{-- BUTTON --}}
        <div class="form-actions">
            <a
                href="{{ route('aset.index') }}"
                class="cancel-button"
            >
                Kembali
            </a>

            <a
                href="{{ route('aset.edit', $aset->kode_aset) }}"
                class="edit-button"
            >
                Edit Aset
            </a>
        </div>

    </div>

</div>

@endsection

@push('styles')
<style>
/* =====================================================
   GLOBAL (SAMA DENGAN DASHBOARD)
===================================================== */

.dash {
    --forest: #245b45;
    --forest-dark: #194532;
    --sage: #e9f2eb;
    --mint: #d8eee1;
    --ink: #23352c;
    --muted: #829087;
    --line: #e8eee9;

    width: min(100% - 56px, 980px);
    margin: 0 auto;
    padding: 30px 0 40px;
    color: var(--ink);
    font-family: 'Poppins', 'Segoe UI', sans-serif;
}

.dash *,
.dash *::before,
.dash *::after {
    box-sizing: border-box;
}

.dash h1,
.dash h2,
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

.page-header,
.detail-card {
    animation: fadeUp .65s ease both;
}

.detail-card { animation-delay: .1s; }

/* =====================================================
   HEADER (BANNER HIJAU)
===================================================== */

.page-header {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    min-height: 190px;
    overflow: hidden;
    padding: 30px 42px;
    margin-bottom: 22px;
    border: 1px solid #d5e8d9;
    border-radius: 23px;
    background:
        radial-gradient(circle at 90% 15%, rgba(255,255,255,.18), transparent 30%),
        linear-gradient(115deg, #194c37 0%, #28674a 58%, #3c805c 100%);
    color: #fff;
    box-shadow: 0 12px 30px rgba(31, 91, 62, .14);
}

.page-header::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 350px;
    top: -70px;
    right: 25%;
    background: rgba(255,255,255,.035);
    transform: rotate(35deg);
}

.header-left {
    position: relative;
    z-index: 2;
    min-width: 0;
}

.back-button {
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

.back-button:hover {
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

.page-header h1 {
    color: #fff;
    font-size: clamp(24px, 3vw, 32px);
    font-weight: 700;
    line-height: 1.3;
    letter-spacing: -.8px;
}

.page-header p {
    max-width: 480px;
    margin-top: 10px;
    color: #d8e9dd;
    font-size: 13px;
    line-height: 1.8;
}

.header-art {
    position: relative;
    z-index: 1;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 160px;
    height: 140px;
    margin-right: 25px;
}

.art-circle {
    position: absolute;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 50%;
}

.art-circle-one { width: 140px; height: 140px; }

.art-circle-two {
    width: 104px;
    height: 104px;
    border-style: dashed;
    animation: spin 30s linear infinite;
}

.art-icon {
    display: grid;
    place-items: center;
    width: 78px;
    height: 78px;
    border: 1px solid rgba(255,255,255,.28);
    border-radius: 23px;
    background: rgba(255,255,255,.13);
    color: #e6f5e9;
    backdrop-filter: blur(8px);
    animation: float 4s ease-in-out infinite;
}

.art-icon svg {
    width: 38px;
    height: 38px;
}

/* =====================================================
   NOTIFIKASI
===================================================== */

.alert {
    margin-bottom: 18px;
    padding: 13px 18px;
    border-radius: 13px;
    font-size: 12px;
    line-height: 1.6;
    animation: fadeUp .5s ease both;
}

.alert-success {
    background: #e9f5ec;
    border: 1px solid #d1e9d7;
    color: #2b6b48;
}

.alert-error {
    background: #fbefed;
    border: 1px solid #f0d8d5;
    color: #9c4a42;
}

/* =====================================================
   KARTU DETAIL
===================================================== */

.detail-card {
    width: 100%;
    padding: 28px;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(32, 67, 44, .04);
}

.section-heading {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 22px;
}

.section-heading h2 {
    color: var(--ink);
    font-size: 18px;
    font-weight: 700;
    letter-spacing: -.3px;
}

.section-heading p {
    margin-top: 5px;
    color: var(--muted);
    font-size: 12px;
    line-height: 1.6;
}

/* STATUS */
.status-badge {
    display: inline-flex;
    align-items: center;
    flex-shrink: 0;
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .3px;
}

.status-tersedia  { background: #e9f5ec; color: #37835a; }
.status-dipinjam  { background: #eaf2fa; color: #477ca9; }
.status-perbaikan { background: #fbf3e4; color: #b27b27; }
.status-nonaktif  { background: #f0f3f1; color: #829087; }

/* GAMBAR */
.asset-image {
    margin-bottom: 24px;
}

.asset-image img {
    display: block;
    width: 100%;
    max-height: 340px;
    object-fit: contain;
    background: #f7fbf8;
    border: 1px solid #e5ede6;
    border-radius: 15px;
}

.image-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 150px;
    margin-bottom: 24px;
    border: 1px dashed #cfe0d3;
    border-radius: 15px;
    background: #f7fbf8;
    color: #929e95;
    font-size: 12px;
}

/* GRID DETAIL */
.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
    padding: 14px 16px;
    border: 1px solid #edf1ed;
    border-radius: 13px;
    background: #fbfdfb;
    transition: .25s ease;
}

.detail-item:hover {
    border-color: #b9d6c0;
    background: #f4faf5;
    transform: translateY(-2px);
}

.detail-label {
    color: #98a49c;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.detail-value {
    color: #34483b;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

/* KETERANGAN */
.description-section {
    margin-top: 22px;
}

.description-content {
    min-height: 58px;
    margin-top: 9px;
    padding: 14px 16px;
    border: 1px solid #e5ede6;
    border-radius: 13px;
    background: #f7fbf8;
    color: #526458;
    font-size: 13px;
    line-height: 1.8;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

.empty-description {
    color: #929e95;
    font-style: italic;
}

/* CATATAN */
.form-note {
    margin: 22px 0;
    padding: 14px 16px;
    border: 1px solid #f0e2c5;
    border-radius: 13px;
    background: #fbf3e4;
    color: #8a5f1c;
    font-size: 12px;
    line-height: 1.7;
}

.form-note strong {
    color: #6d4a12;
}

/* TOMBOL */
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding-top: 20px;
    border-top: 1px solid #edf1ed;
}

.cancel-button,
.edit-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    padding: 0 22px;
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
    color: var(--forest);
}

.cancel-button:hover {
    border-color: #b9d6c0;
    background: var(--sage);
}

.edit-button {
    border: 1px solid var(--forest);
    background: var(--forest);
    color: #fff;
}

.edit-button:hover {
    background: var(--forest-dark);
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(36, 91, 69, .22);
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 720px) {
    .dash {
        width: calc(100% - 30px);
        padding-top: 20px;
    }

    .page-header {
        min-height: 0;
        padding: 24px 22px;
        border-radius: 20px;
    }

    .header-art {
        display: none;
    }

    .page-header p {
        font-size: 12px;
    }

    .detail-card {
        padding: 20px 16px;
    }

    .section-heading {
        flex-direction: column;
        gap: 12px;
    }

    .detail-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 10px;
    }

    .form-actions {
        flex-direction: column-reverse;
    }

    .cancel-button,
    .edit-button {
        width: 100%;
    }
}

@media (max-width: 380px) {
    .dash {
        width: calc(100% - 24px);
    }

    .page-header {
        padding: 20px 18px;
    }

    .page-header h1 {
        font-size: 22px;
    }

    .detail-card {
        padding: 18px 14px;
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