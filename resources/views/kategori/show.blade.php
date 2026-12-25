
@extends('layouts.app')

@section('content')

<div class="dash">
    <section class="page-section">

        {{-- HEADER --}}
        <div class="page-top">
            <div class="page-heading">
                <a href="{{ route('kategori.index') }}" class="back-link">
                    <span aria-hidden="true">←</span>
                    Kembali ke Kategori
                </a>

                <span class="page-eyebrow">
                    <span class="live-dot"></span>
                    MASTER DATA
                </span>

                <h1>Detail Kategori Aset</h1>
                <p>Informasi kategori dan subkategori aset yang terdaftar dalam sistem.</p>
            </div>

            <div class="page-art" aria-hidden="true">
                <div class="art-circle art-circle-one"></div>
                <div class="art-circle art-circle-two"></div>
                <div class="art-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <path d="M8 9h8M8 13h8M8 17h5"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- RINGKASAN KATEGORI --}}
        <div class="summary-card">
            <div class="summary-main">
                <span class="summary-label">KATEGORI YANG DIPILIH</span>
                <h2>{{ $kategori->nama_kategori }}</h2>
                <div class="summary-meta">
                    <span class="kode-badge">{{ $kategori->id_kategori }}</span>
                    <span class="summary-divider"></span>
                    <span>{{ $subKategori->count() }} subkategori terdaftar</span>
                </div>
            </div>

            <div class="summary-actions">
                <a href="{{ route('kategori.edit', $kategori->id_kategori) }}"
                   class="edit-button">
                    <span aria-hidden="true">✎</span>
                    Ubah
                </a>

                <a href="{{ route('kategori.sub-kategori.index', $kategori->id_kategori) }}"
                   class="manage-button">
                    Kelola Subkategori
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>

        {{-- DESKRIPSI --}}
        <div class="description-card">
            <div class="description-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v18H6.5A2.5 2.5 0 0 1 4 18.5z"/>
                    <path d="M4 18.5A2.5 2.5 0 0 1 6.5 16H20"/>
                    <path d="M8 7h8M8 11h8"/>
                </svg>
            </div>

            <div class="description-content">
                <span class="description-label">DESKRIPSI KATEGORI</span>
                <p>{{ $kategori->deskripsi ?: 'Belum ada deskripsi untuk kategori ini.' }}</p>
            </div>
        </div>

        {{-- DAFTAR SUBKATEGORI --}}
        <div class="table-card">

            <div class="table-header">
                <div>
                    <h3>Daftar Subkategori</h3>
                    <p>Subkategori yang termasuk dalam {{ $kategori->nama_kategori }}.</p>
                </div>

                <span class="total-badge">
                    {{ $subKategori->count() }} Data
                </span>
            </div>

            <div class="table-wrapper">
                <table class="responsive-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Subkategori</th>
                            <th>Nama Subkategori</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($subKategori as $index => $item)
                            <tr>
                                <td data-label="No" class="cell-no">
                                    {{ $index + 1 }}
                                </td>

                                <td data-label="ID Subkategori">
                                    <span class="kode-badge">
                                        {{ $item->id_sub_kategori ?? '-' }}
                                    </span>
                                </td>

                                <td data-label="Nama Subkategori">
                                    <strong class="subcategory-name">
                                        {{ $item->nama_sub_kategori ?? '-' }}
                                    </strong>
                                </td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="3" class="empty-data">
                                    <div class="empty-content">
                                        <span class="empty-icon">⌕</span>
                                        <strong>Belum ada subkategori</strong>
                                        <p>
                                            Tambahkan subkategori melalui tombol
                                            <strong>Kelola Subkategori</strong> di atas.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </section>
</div>

@endsection

@push('styles')
<style>

/* =====================================================
   GLOBAL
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
    padding: 22px 0 30px;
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
.dash h3,
.dash p {
    margin: 0;
}

.dash a {
    -webkit-tap-highlight-color: transparent;
}

footer,
.footer,
.app-footer,
.site-footer {
    display: none !important;
}

/* =====================================================
   ANIMATION
===================================================== */

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes softPulse {
    0%, 100% { opacity: 1; }
    50% { opacity: .55; }
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

.page-top,
.summary-card,
.description-card,
.table-card {
    animation: fadeUp .4s ease both;
}

.summary-card { animation-delay: .05s; }
.description-card { animation-delay: .1s; }
.table-card { animation-delay: .15s; }

/* =====================================================
   HEADER
===================================================== */

.page-top {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    min-height: 145px;
    overflow: hidden;
    padding: 19px 28px;
    margin-bottom: 13px;
    border: 1px solid #d5e8d9;
    border-radius: 17px;
    background:
        radial-gradient(circle at 90% 15%, rgba(255,255,255,.16), transparent 30%),
        linear-gradient(115deg, #194c37 0%, #28674a 58%, #3c805c 100%);
    color: #fff;
    box-shadow: 0 6px 18px rgba(31, 91, 62, .09);
}

.page-top::after {
    content: '';
    position: absolute;
    width: 150px;
    height: 260px;
    top: -60px;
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
    gap: 7px;
    padding: 5px 11px;
    margin-bottom: 10px;
    border: 1px solid rgba(255,255,255,.28);
    border-radius: 999px;
    background: rgba(255,255,255,.13);
    color: #fff;
    text-decoration: none;
    font-size: 10px;
    font-weight: 600;
    transition: .2s ease;
}

.back-link:hover {
    background: #fff;
    color: var(--forest);
}

.page-eyebrow {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 5px;
    color: #d4ead9;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.live-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #a9e8b9;
    animation: softPulse 2s infinite;
}

.page-heading h1 {
    color: #fff;
    font-size: clamp(22px, 2.5vw, 28px);
    font-weight: 700;
    line-height: 1.3;
    letter-spacing: -.5px;
}

.page-heading p {
    margin-top: 5px;
    color: #d8e9dd;
    font-size: 11px;
    line-height: 1.6;
}

/* HEADER ART */

.page-art {
    position: relative;
    z-index: 1;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 112px;
    height: 105px;
    margin-right: 18px;
}

.art-circle {
    position: absolute;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 50%;
}

.art-circle-one {
    width: 105px;
    height: 105px;
}

.art-circle-two {
    width: 78px;
    height: 78px;
    border-style: dashed;
    animation: spin 30s linear infinite;
}

.art-icon {
    display: grid;
    place-items: center;
    width: 59px;
    height: 59px;
    border: 1px solid rgba(255,255,255,.28);
    border-radius: 16px;
    background: rgba(255,255,255,.13);
    color: #e6f5e9;
}

.art-icon svg {
    width: 29px;
    height: 29px;
}

/* =====================================================
   SUMMARY CARD
===================================================== */

.summary-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 15px 19px;
    margin-bottom: 11px;
    border: 1px solid #dcebe0;
    border-radius: 13px;
    background: #f7fbf8;
}

.summary-main {
    min-width: 0;
}

.summary-label {
    display: block;
    margin-bottom: 4px;
    color: #73917b;
    font-size: 8px;
    font-weight: 700;
    letter-spacing: 1.1px;
}

.summary-main h2 {
    color: #34483b;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.summary-meta {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-top: 7px;
    color: #7c8b80;
    font-size: 10px;
}

.kode-badge {
    display: inline-flex;
    align-items: center;
    width: fit-content;
    padding: 4px 8px;
    border-radius: 6px;
    background: #e5f0e7;
    color: var(--forest);
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.summary-divider {
    width: 3px;
    height: 3px;
    border-radius: 50%;
    background: #a9b8ac;
}

.summary-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-shrink: 0;
    gap: 8px;
}

.edit-button,
.manage-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 34px;
    padding: 0 12px;
    border-radius: 8px;
    text-decoration: none;
    font-family: inherit;
    font-size: 10px;
    font-weight: 600;
    transition: .2s ease;
}

.edit-button {
    border: 1px solid #ead8bf;
    background: #fbf0e3;
    color: #ad7539;
}

.edit-button:hover {
    background: #c18445;
    border-color: #c18445;
    color: #fff;
}

.manage-button {
    border: 1px solid var(--forest);
    background: var(--forest);
    color: #fff;
}

.manage-button:hover {
    background: var(--forest-dark);
}

/* =====================================================
   DESCRIPTION
===================================================== */

.description-card {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 13px 17px;
    margin-bottom: 13px;
    border: 1px solid #e5ede6;
    border-radius: 12px;
    background: #fff;
}

.description-icon {
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: #e9f5ec;
    color: var(--forest);
}

.description-icon svg {
    width: 19px;
    height: 19px;
}

.description-content {
    min-width: 0;
}

.description-label {
    display: block;
    margin-bottom: 4px;
    color: #829087;
    font-size: 8px;
    font-weight: 700;
    letter-spacing: .8px;
}

.description-content p {
    color: #526458;
    font-size: 11px;
    line-height: 1.65;
    overflow-wrap: anywhere;
}

/* =====================================================
   TABLE CARD
===================================================== */

.table-card {
    min-width: 0;
    overflow: hidden;
    border: 1px solid #e5ede6;
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 3px 12px rgba(32, 67, 44, .035);
}

.table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 17px;
    border-bottom: 1px solid #edf1ed;
}

.table-header h3 {
    color: #34483b;
    font-size: 13px;
    font-weight: 700;
}

.table-header p {
    margin-top: 3px;
    color: #929e95;
    font-size: 10px;
    line-height: 1.5;
}

.total-badge {
    flex-shrink: 0;
    padding: 5px 9px;
    border-radius: 20px;
    background: #eaf5ed;
    color: #44825a;
    font-size: 9px;
    font-weight: 700;
}

/* =====================================================
   TABLE
===================================================== */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.responsive-table {
    width: 100%;
    border-collapse: collapse;
}

.responsive-table thead {
    background: var(--forest);
}

.responsive-table th {
    padding: 10px 15px;
    color: #fff;
    text-align: left;
    font-size: 10px;
    font-weight: 600;
    white-space: nowrap;
}

.responsive-table td {
    padding: 11px 15px;
    border-top: 1px solid #edf1ed;
    color: #526458;
    font-size: 11px;
    vertical-align: middle;
}

.responsive-table tbody tr {
    transition: background .2s ease;
}

.responsive-table tbody tr:hover {
    background: #f7faf7;
}

.subcategory-name {
    color: #34483b;
    font-size: 11px;
    font-weight: 600;
}

/* EMPTY DATA */

.empty-data {
    padding: 25px 15px !important;
    text-align: center;
}

.empty-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
}

.empty-icon {
    display: grid;
    place-items: center;
    width: 32px;
    height: 32px;
    margin-bottom: 3px;
    border-radius: 50%;
    background: #f0f5f1;
    color: #73917b;
    font-size: 19px;
}

.empty-content > strong {
    color: #526458;
    font-size: 11px;
}

.empty-content p {
    color: #929e95;
    font-size: 10px;
    line-height: 1.6;
}

/* =====================================================
   RESPONSIVE TABLET
===================================================== */

@media (max-width: 900px) {

    .page-art {
        margin-right: 0;
    }

    .summary-card {
        align-items: flex-start;
    }

}

/* =====================================================
   RESPONSIVE MOBILE
===================================================== */

@media (max-width: 720px) {

    .dash {
        width: calc(100% - 30px);
        padding-top: 17px;
    }

    .page-top {
        min-height: 0;
        padding: 17px 19px;
        border-radius: 14px;
    }

    .page-art {
        display: none;
    }

    .page-heading h1 {
        font-size: 22px;
    }

    .page-heading p {
        font-size: 10px;
    }

    .summary-card {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        padding: 13px 15px;
    }

    .summary-main h2 {
        font-size: 15px;
    }

    .summary-actions {
        justify-content: flex-start;
        padding-top: 10px;
        border-top: 1px solid #e5ede6;
    }

    .edit-button,
    .manage-button {
        min-height: 33px;
    }

    .description-card {
        padding: 12px 14px;
    }

    .table-header {
        padding: 12px 14px;
    }

    .table-wrapper {
        overflow: visible;
        padding: 10px;
        background: #f7fbf8;
    }

    .responsive-table,
    .responsive-table tbody {
        display: block;
        width: 100%;
    }

    .responsive-table thead {
        display: none;
    }

    .responsive-table tbody tr {
        display: block;
        margin-bottom: 9px;
        padding: 3px 12px;
        border: 1px solid #e5ede6;
        border-radius: 10px;
        background: #fff;
    }

    .responsive-table tbody tr:last-child {
        margin-bottom: 0;
    }

    .responsive-table tbody tr:hover {
        background: #fff;
    }

    .responsive-table td {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 9px 0;
        border-top: 1px dashed #e5ede6;
        text-align: right;
        font-size: 10px;
    }

    .responsive-table td:first-child {
        border-top: none;
    }

    .responsive-table td::before {
        content: attr(data-label);
        flex-shrink: 0;
        color: #98a49c;
        text-align: left;
        font-size: 8px;
        font-weight: 700;
        letter-spacing: .4px;
        text-transform: uppercase;
    }

    .responsive-table .cell-no {
        display: none;
    }

    .responsive-table .subcategory-name {
        font-size: 11px;
    }

    .responsive-table .empty-row {
        padding: 0;
    }

    .responsive-table .empty-row td {
        display: block;
        text-align: center;
    }

    .responsive-table .empty-row td::before {
        content: none;
    }

}

@media (max-width: 380px) {

    .dash {
        width: calc(100% - 24px);
    }

    .page-top {
        padding: 15px;
    }

    .summary-actions {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
    }

    .edit-button,
    .manage-button {
        padding: 0 7px;
        font-size: 9px;
    }

}

/* =====================================================
   REDUCE MOTION
===================================================== */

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