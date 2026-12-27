
@extends('layouts.app')

@section('content')

@if (session('success'))

    <div class="alert-success">

        ✓ {{ session('success') }}

    </div>

@endif

<section class="page-section">


    <div class="page-top">

        <div class="page-heading">

            <a href="{{ route('dashboard') }}" class="back-link">

                ← Kembali ke Dashboard

            </a>

            <span class="page-eyebrow">

                MASTER DATA

            </span>

            <h1>Kategori Aset</h1>

            <p>

                Kelola kategori aset yang digunakan dalam sistem Asset Management.

            </p>

<div class="dash">


    @if (session('success'))
        <div class="alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    <section class="page-section">

        {{-- =====================================================
            HEADER
        ===================================================== --}}

        <div class="page-top">
            <div class="page-heading">
                <a href="{{ route('dashboard') }}" class="back-link">
                    <span aria-hidden="true">←</span> Kembali ke Dashboard
                </a>

                <span class="page-eyebrow">
                    <span class="live-dot"></span>
                    MASTER DATA
                </span>
                <h1>Kategori Aset</h1>

                <p>
                    Kelola kategori aset yang digunakan dalam sistem Asset Management.
                </p>
            </div>

            <div class="page-action">
                <a
                    href="{{ route('kategori.create') }}"
                    class="add-button"
                >
                    <span>+</span>
                    Tambah Kategori Aset
                </a>
            </div>
        </div>

        {{-- =====================================================
            INFORMASI DATA
        ===================================================== --}}

        <div class="data-info">
            <div class="info-left">
                <strong>
                    {{ $kategori->count() }}
                </strong>
                <span>
                    Kategori aset terdaftar
                </span>
            </div>

            <div class="info-right">
                Data master kategori aset
            </div>
        </div>

        {{-- =====================================================
            TABLE
        ===================================================== --}}

        <div class="table-card">

            {{-- TABLE HEADER + SEARCH --}}

            <div class="table-header">
                <div class="table-heading">
                    <h3>
                        Daftar Kategori Aset
                    </h3>
                    <p>
                        Daftar kategori aset yang tersimpan dalam sistem.
                    </p>
                </div>

                {{-- SEARCH --}}

                <form
                    action="{{ route('kategori.index') }}"
                    method="GET"
                    class="search-form"
                >
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kategori..."
                        aria-label="Cari kategori"
                    >

                    <button
                        type="submit"
                        class="search-button"
                        title="Cari"
                    >
                        🔍
                    </button>
                </form>
            </div>

            {{-- =====================================================
                TABLE DATA
            ===================================================== --}}

            <div class="table-wrapper">
                <table class="responsive-table">
                    <thead>
                        <tr>
                            <th>ID Kategori</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kategori as $item)
                            <tr>
                                {{-- ID KATEGORI --}}
                                <td data-label="ID Kategori" class="cell-id">
                                    <span class="kode-badge">
                                        {{ $item->id_kategori }}
                                    </span>
                                </td>

                                {{-- NAMA KATEGORI --}}
                                <td data-label="Nama Kategori" class="cell-name">
                                    <strong class="kategori-name">
                                        {{ $item->nama_kategori }}
                                    </strong>
                                </td>

                                {{-- DESKRIPSI --}}
                                <td data-label="Deskripsi" class="cell-desc">
                                    <span class="deskripsi-text">
                                        {{ $item->deskripsi ?: '-' }}
                                    </span>
                                </td>

                                {{-- AKSI --}}
                                <td data-label="Aksi" class="cell-action">
                                    <div class="action-buttons">

                                        {{-- DETAIL KATEGORI --}}
                                        <a
                                            href="{{ route('kategori.show', $item->id_kategori) }}"
                                            class="detail-button"
                                            title="Lihat Detail Kategori"
                                        >
                                            ↗
                                        </a>

                                        {{-- SUB KATEGORI --}}
                                        <a
                                            href="{{ route(
                                                'kategori.sub-kategori.index',
                                                $item->id_kategori
                                            ) }}"
                                            class="sub-button"
                                            title="Kelola Sub Kategori"
                                        >
                                            +
                                        </a>

                                        {{-- EDIT KATEGORI --}}
                                        <a
                                            href="{{ route(
                                                'kategori.edit',
                                                $item->id_kategori
                                            ) }}"
                                            class="edit-button"
                                            title="Ubah Kategori"
                                        >
                                            ✎
                                        </a>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td
                                    colspan="4"
                                    class="empty-data"
                                >
                                    @if(request('search'))
                                        Kategori
                                        "{{ request('search') }}"
                                        tidak ditemukan.
                                    @else
                                        Belum ada data kategori aset.
                                    @endif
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

{{-- =====================================================
    CSS
===================================================== --}}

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

@keyframes softPulse {
    0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(83, 177, 122, .35); }
    50%      { opacity: .75; box-shadow: 0 0 0 7px rgba(83, 177, 122, 0); }
}

.page-top,
.data-info,
.table-card {
    animation: fadeUp .65s ease both;
}

.data-info { animation-delay: .08s; }
.table-card { animation-delay: .16s; }

/* =====================================================
   PAGE
===================================================== */

.page-section {
    width: 100%;
}

/* =====================================================
   HEADER (BANNER HIJAU)
===================================================== */

.page-top {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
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

/* =====================================================
   BUTTON TAMBAH
===================================================== */

.page-action {
    position: relative;
    z-index: 2;
    flex-shrink: 0;
}

.add-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 44px;
    padding: 0 20px;
    border: 1px solid rgba(255,255,255,.32);
    border-radius: 12px;
    background: rgba(255,255,255,.16);
    color: #fff;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    backdrop-filter: blur(8px);
    transition: .25s ease;
}

.add-button:hover {
    background: #fff;
    color: var(--forest);
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(15, 45, 31, .22);
}

.add-button span {
    font-size: 18px;
    font-weight: 600;
    line-height: 1;
}

/* =====================================================
   INFORMASI DATA
===================================================== */

.data-info {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    overflow: hidden;
    padding: 18px 22px;
    margin-bottom: 22px;
    border: 1px solid #d2e9d7;
    border-radius: 17px;
    background: linear-gradient(145deg, #fff 25%, #e9f5ec);
    box-shadow: 0 4px 15px rgba(36, 75, 49, .045);
}

.data-info::after {
    content: '';
    position: absolute;
    width: 100px;
    height: 100px;
    top: -45px;
    right: -30px;
    border: 17px solid #d1e9d7;
    border-radius: 50%;
    opacity: .6;
}

.info-left {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 12px;
}

.info-left strong {
    color: #37835a;
    font-size: 32px;
    font-weight: 700;
    line-height: 1;
    letter-spacing: -1px;
}

.info-left span {
    color: #68776d;
    font-size: 12px;
    font-weight: 600;
}

.info-right {
    position: relative;
    z-index: 1;
    padding: 6px 12px;
    margin-right: 40px;
    border-radius: 20px;
    background: #eaf5ed;
    color: #44825a;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .7px;
    white-space: nowrap;
}

/* =====================================================
   TABLE CARD
===================================================== */

.table-card {
    min-width: 0;
    overflow: hidden;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(32, 67, 44, .04);
}

/* =====================================================
   TABLE HEADER
===================================================== */

.table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 18px 22px;
    border-bottom: 1px solid #edf1ed;
}

.table-heading {
    min-width: 0;
}

.table-header h3 {
    color: #34483b;
    font-size: 15px;
    font-weight: 700;
}

.table-header p {
    margin-top: 4px;
    color: #929e95;
    font-size: 11px;
    line-height: 1.6;
}

/* =====================================================
   SEARCH
===================================================== */

.search-form {
    display: flex;
    align-items: center;
    flex-shrink: 0;
    gap: 8px;
}

.search-form input {
    width: 250px;
    min-width: 0;
    height: 42px;
    padding: 0 14px;
    border: 1px solid #dce9df;
    border-radius: 11px;
    outline: none;
    background: #fbfdfb;
    color: var(--ink);
    font-family: inherit;
    font-size: 12px;
    transition: .25s ease;
}

.search-form input:focus {
    border-color: #6aa583;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(56, 128, 88, .12);
}

.search-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 42px;
    height: 42px;
    padding: 0;
    border: none;
    border-radius: 11px;
    background: var(--forest);
    color: #fff;
    font-family: inherit;
    font-size: 15px;
    cursor: pointer;
    transition: .25s ease;
}

.search-button:hover {
    background: var(--forest-dark);
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(36, 91, 69, .22);
}

/* =====================================================
   TABLE (DESKTOP)
===================================================== */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: var(--forest);
}

th {
    padding: 14px 16px;
    color: #fff;
    text-align: left;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .3px;
    white-space: nowrap;
}

td {
    padding: 15px 16px;
    border-top: 1px solid #edf1ed;
    color: #526458;
    font-size: 12px;
    vertical-align: middle;
}

tbody tr {
    transition: background .2s ease;
}

tbody tr:hover {
    background: #f4faf5;
}

/* =====================================================
   ID KATEGORI
===================================================== */

.kode-badge {
    display: inline-block;
    padding: 4px 9px;
    border-radius: 8px;
    background: var(--sage);
    color: var(--forest);
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

/* =====================================================
   NAMA KATEGORI
===================================================== */

.kategori-name {
    color: #34483b;
    font-size: 12px;
    font-weight: 700;
}

/* =====================================================
   DESKRIPSI
===================================================== */

.deskripsi-text {
    display: inline-block;
    color: #526458;
    font-size: 12px;
    line-height: 1.6;
}

/* =====================================================
   AKSI
===================================================== */

.action-buttons {
    display: flex;
    align-items: center;
    gap: 8px;
}

/* =====================================================
   TOMBOL DETAIL
===================================================== */

.detail-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 34px;
    height: 34px;
    border: 1px solid #dce9df;
    border-radius: 10px;
    background: #eaf5ed;
    color: #37835a;
    text-decoration: none;
    font-size: 17px;
    font-weight: 600;
    line-height: 1;
    transition: .25s ease;
}

.detail-button:hover {
    background: var(--forest);
    border-color: var(--forest);
    color: #fff;
    transform: translateY(-1px);
}

/* =====================================================
   TOMBOL SUB KATEGORI (+)
===================================================== */

.sub-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 34px;
    height: 34px;
    border: 1px solid #dce9df;
    border-radius: 10px;
    background: #f5faf6;
    color: var(--forest);
    text-decoration: none;
    font-size: 18px;
    font-weight: 600;
    line-height: 1;
    transition: .25s ease;
}

.sub-button:hover {
    background: var(--forest);
    border-color: var(--forest);
    color: #fff;
    transform: translateY(-1px);
}

/* =====================================================
   TOMBOL EDIT
===================================================== */

.edit-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: #fbf0e3;
    color: #c18445;
    text-decoration: none;
    font-size: 16px;
    transition: .25s ease;
}

.edit-button:hover {
    background: #c18445;
    color: #fff;
    transform: rotate(-7deg) scale(1.08);
}

/* =====================================================
   EMPTY DATA & ALERT
===================================================== */

.empty-data {
    padding: 44px 20px !important;
    color: #929e95;
    text-align: center;
    font-size: 12px;
    line-height: 1.8;
}

.alert-success {
    margin-bottom: 18px;
    padding: 13px 18px;
    border: 1px solid #d1e9d7;
    border-radius: 13px;
    background: #e9f5ec;
    color: #2b6b48;
    font-size: 12px;
    animation: fadeUp .5s ease both;
}

/* =====================================================
   RESPONSIVE — TABLET
===================================================== */

@media (max-width: 1150px) {
    .table-header {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
    }

    .search-form {
        width: 100%;
    }

    .search-form input {
        flex: 1;
        width: auto;
    }
}

@media (max-width: 900px) {
    .page-top {
        flex-direction: column;
        align-items: flex-start;
        gap: 18px;
    }

    .page-action {
        width: 100%;
    }

    .add-button {
        width: 100%;
    }
}

/* =====================================================
   RESPONSIVE — HP (TABEL JADI KARTU)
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

    .page-heading h1 {
        font-size: 25px;
    }

    .page-heading p {
        font-size: 12px;
    }

    .data-info {
        padding: 16px 18px;
    }

    .info-right {
        display: none;
    }

    .table-header {
        padding: 17px 16px;
    }

    .table-wrapper {
        overflow: visible;
        padding: 14px;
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
        margin-bottom: 12px;
        padding: 4px 14px;
        border: 1px solid #e5ede6;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(32, 67, 44, .045);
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
        gap: 14px;
        padding: 11px 0;
        border-top: 1px dashed #e5ede6;
        text-align: right;
        font-size: 12px;
    }

    .responsive-table td:first-child {
        border-top: none;
    }

    .responsive-table td::before {
        content: attr(data-label);
        flex-shrink: 0;
        color: #98a49c;
        text-align: left;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .responsive-table .cell-name {
        padding-top: 13px;
    }

    .responsive-table .kategori-name {
        font-size: 13px;
    }

    .responsive-table .cell-desc {
        align-items: flex-start;
    }

    .responsive-table .deskripsi-text {
        text-align: right;
    }

    .responsive-table .cell-action {
        padding-bottom: 13px;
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
        padding: 20px 18px;
    }

    .page-heading h1 {
        font-size: 22px;
    }

    .table-wrapper {
        padding: 10px;
    }

    .responsive-table tbody tr {
        padding: 3px 12px;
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
