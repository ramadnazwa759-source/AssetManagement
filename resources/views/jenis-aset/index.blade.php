@extends('layouts.app')

@section('content')

<div class="dash jns-page">

    <section class="page-section">

        {{-- HEADER --}}
        <div class="page-top">
            <div class="page-heading">
                <a href="{{ route('dashboard') }}" class="back-link">
                    <span aria-hidden="true">←</span> Kembali ke Dashboard
                </a>

                <span class="page-eyebrow">
                    <span class="live-dot"></span>
                    MASTER DATA
                </span>

                <h1>Jenis Aset</h1>

                <p>
                    Kelola jenis aset yang digunakan dalam sistem Asset Management.
                </p>
            </div>

            <div class="page-action">
                <a href="{{ route('jenis-aset.create') }}" class="add-button">
                    <span>+</span>
                    Tambah Jenis Aset
                </a>
            </div>
        </div>

        {{-- ALERT --}}
        @if (session('success'))
            <div class="alert-success">
                <span class="alert-icon">✓</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- INFORMASI DATA --}}
        <div class="data-info">
            <div class="info-left">
                <strong>{{ $jenis->count() }}</strong>
                <span>Jenis aset terdaftar</span>
            </div>

            <div class="info-right">
                Data master jenis aset
            </div>
        </div>

        {{-- TABEL --}}
        <div class="jns-card">
            <div class="jns-card-heading">
                <div>
                    <h3>Daftar Jenis Aset</h3>
                    <p>Daftar jenis aset yang tersimpan dalam sistem.</p>
                </div>

                {{-- SEARCH --}}
                <form
                    action="{{ route('jenis-aset.index') }}"
                    method="GET"
                    class="search-form"
                >
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari jenis aset..."
                        maxlength="100"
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

            {{-- DATA JENIS ASET --}}
            <div class="jns-card-body">
                <div class="table-wrapper">
                    <table class="detail-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Jenis Aset</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($jenis as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <span class="kode-badge">
                                            {{ $item->id_jenis }}
                                        </span>
                                    </td>

                                    <td>
                                        <strong class="jenis-name">
                                            {{ $item->nama_jenis }}
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="jumlah">
                                            {{ $item->stok }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($item->status_jenis === 'Aktif')
                                            <span class="status-badge active">
                                                <span class="status-dot"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="status-badge inactive">
                                                <span class="status-dot"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="deskripsi-text">
                                            {{ $item->deskripsi ?: '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="action-buttons">

                                            {{-- TAMBAH STOK --}}
                                            <button
                                                type="button"
                                                class="stock-button"
                                                title="Tambah Stok"
                                                data-id="{{ $item->id_jenis }}"
                                                data-nama="{{ $item->nama_jenis }}"
                                                data-url="{{ route('jenis-aset.stok', $item->id_jenis) }}"
                                                onclick="bukaModalStok(this)"
                                                @disabled($item->status_jenis !== 'Aktif')
                                            >
                                                +
                                            </button>

                                            {{-- EDIT JENIS ASET --}}
                                            <a
                                                href="{{ route('jenis-aset.edit', $item->id_jenis) }}"
                                                class="edit-button"
                                                title="Ubah Jenis Aset"
                                            >
                                                ✎
                                            </a>

                                            {{-- UBAH STATUS --}}
                                            <form
                                                action="{{ route('jenis-aset.status', $item->id_jenis) }}"
                                                method="POST"
                                                class="status-form"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                @if ($item->status_jenis === 'Aktif')
                                                    <button
                                                        type="submit"
                                                        class="status-button deactivate"
                                                        title="Nonaktifkan"
                                                    >
                                                        Nonaktif
                                                    </button>
                                                @else
                                                    <button
                                                        type="submit"
                                                        class="status-button activate"
                                                        title="Aktifkan"
                                                    >
                                                        Aktif
                                                    </button>
                                                @endif
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty-data">
                                        @if (request('search'))
                                            Jenis Aset "{{ request('search') }}"
                                            tidak ditemukan.
                                        @else
                                            Belum ada data jenis aset.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </section>

</div>

{{-- MODAL TAMBAH STOK --}}
<div
    class="modal-overlay"
    id="modalStok"
    aria-hidden="true"
>
    <div
        class="modal-card"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalStokTitle"
    >
        <div class="modal-header">
            <div>
                <h3 id="modalStokTitle">Tambah Stok Aset</h3>
                <p>
                    Masukkan jumlah unit baru yang ingin ditambahkan.
                </p>
            </div>

            <button
                type="button"
                class="modal-close"
                onclick="tutupModalStok()"
                aria-label="Tutup"
            >
                &times;
            </button>
        </div>

        <form id="formTambahStok" method="POST">
            @csrf

            <div class="modal-body">
                <label for="namaJenisStok">Jenis Aset</label>
                <input
                    type="text"
                    id="namaJenisStok"
                    readonly
                >

                {{-- NAMA FIELD HARUS SAMA DENGAN CONTROLLER --}}
                <label for="tambah_stok">Jumlah Stok Tambahan</label>
                <input
                    type="number"
                    id="tambah_stok"
                    name="tambah_stok"
                    min="1"
                    max="9999"
                    step="1"
                    required
                    placeholder="Contoh: 3"
                >

                <div class="modal-note">
                    <span>ⓘ</span>
                    <div>
                        Setiap unit tambahan akan dibuat sebagai data Unit Aset
                        tersendiri dengan kode aset masing-masing.
                    </div>
                </div>
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="cancel-button"
                    onclick="tutupModalStok()"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="confirm-button"
                    id="tombolTambahStok"
                >
                    Tambah Stok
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

.dash.jns-page {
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

.dash.jns-page *,
.dash.jns-page *::before,
.dash.jns-page *::after {
    box-sizing: border-box;
}

.dash.jns-page h1,
.dash.jns-page h3,
.dash.jns-page p {
    margin: 0;
}

.dash.jns-page a {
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

@keyframes softPulse {
    0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(83, 177, 122, .35); }
    50%      { opacity: .75; box-shadow: 0 0 0 7px rgba(83, 177, 122, 0); }
}

.dash.jns-page .page-top,
.dash.jns-page .alert-success,
.dash.jns-page .alert-error,
.dash.jns-page .data-info,
.dash.jns-page .jns-card {
    animation: fadeUp .65s ease both;
}

.dash.jns-page .data-info { animation-delay: .06s; }
.dash.jns-page .jns-card { animation-delay: .12s; }

/* =====================================================
   HEADER (BANNER HIJAU)
===================================================== */

.dash.jns-page .page-section {
    width: 100%;
}

.dash.jns-page .page-top {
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

.dash.jns-page .page-top::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 350px;
    top: -70px;
    right: 25%;
    background: rgba(255,255,255,.035);
    transform: rotate(35deg);
}

.dash.jns-page .page-heading {
    position: relative;
    z-index: 2;
    flex: 1;
    min-width: 0;
}

.dash.jns-page .back-link {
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

.dash.jns-page .back-link:hover {
    background: #fff;
    color: var(--forest);
    transform: translateX(-3px);
}

.dash.jns-page .page-eyebrow {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 8px;
    color: #d4ead9;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
}

.dash.jns-page .live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #a9e8b9;
    animation: softPulse 2s infinite;
}

.dash.jns-page .page-heading h1 {
    color: #fff;
    font-size: clamp(24px, 3vw, 34px);
    font-weight: 700;
    line-height: 1.3;
    letter-spacing: -.8px;
}

.dash.jns-page .page-heading p {
    max-width: 520px;
    margin-top: 10px;
    color: #d8e9dd;
    font-size: 13px;
    line-height: 1.8;
}

.dash.jns-page .page-action {
    position: relative;
    z-index: 2;
    flex-shrink: 0;
}

.dash.jns-page .add-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 44px;
    padding: 0 20px;
    border: 1px solid rgba(255,255,255,.32);
    border-radius: 12px;
    background: #fff;
    color: var(--forest-dark);
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    box-shadow: 0 8px 18px rgba(15, 42, 29, .16);
    transition: .25s ease;
}

.dash.jns-page .add-button:hover {
    background: var(--sage);
    transform: translateY(-2px);
}

.dash.jns-page .add-button span {
    font-size: 18px;
    line-height: 1;
}

/* =====================================================
   ALERT & INFO RINGKASAN
===================================================== */

.dash.jns-page .alert-success,
.dash.jns-page .alert-error {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 18px;
    padding: 13px 18px;
    border-radius: 13px;
    font-size: 12px;
}

.dash.jns-page .alert-success {
    background: #e9f5ec;
    border: 1px solid #cce5d3;
    color: #2b6e49;
}

.dash.jns-page .alert-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #37835a;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
}

.dash.jns-page .alert-error {
    flex-direction: column;
    align-items: flex-start;
    gap: 4px;
    background: #fbefed;
    border: 1px solid #f0d8d5;
    color: #9c4a42;
}

.dash.jns-page .data-info {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 20px;
    padding: 16px 22px;
    border: 1px solid #d2e9d7;
    border-radius: 17px;
    background: linear-gradient(145deg, #fff 25%, #e9f5ec);
    box-shadow: 0 3px 12px rgba(36, 75, 49, .04);
}

.dash.jns-page .info-left {
    display: flex;
    align-items: baseline;
    gap: 10px;
}

.dash.jns-page .info-left strong {
    color: #37835a;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -.4px;
}

.dash.jns-page .info-left span,
.dash.jns-page .info-right {
    color: #68776d;
    font-size: 12px;
    font-weight: 500;
}

/* =====================================================
   KARTU & HEADER TABEL
===================================================== */

.dash.jns-page .jns-card {
    overflow: hidden;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(32, 67, 44, .04);
}

.dash.jns-page .jns-card-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 18px 22px;
    border-bottom: 1px solid #edf1ed;
    background: #fbfdfb;
}

.dash.jns-page .jns-card-heading h3 {
    color: #34483b;
    font-size: 15px;
    font-weight: 700;
}

.dash.jns-page .jns-card-heading p {
    margin-top: 4px;
    color: #929e95;
    font-size: 11px;
    line-height: 1.6;
}

.dash.jns-page .jns-card-body {
    padding: 22px;
}

/* =====================================================
   PENCARIAN
===================================================== */

.dash.jns-page .search-form {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.dash.jns-page .search-form input {
    width: 240px;
    height: 40px;
    padding: 0 13px;
    border: 1px solid #dce9df;
    border-radius: 11px;
    background: #fff;
    color: var(--ink);
    font-family: inherit;
    font-size: 12px;
    outline: none;
    transition: .25s ease;
}

.dash.jns-page .search-form input:focus {
    border-color: #6aa583;
    box-shadow: 0 0 0 4px rgba(56, 128, 88, .12);
}

.dash.jns-page .search-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border: none;
    border-radius: 11px;
    background: var(--forest);
    color: #fff;
    font-size: 14px;
    cursor: pointer;
    transition: .25s ease;
}

.dash.jns-page .search-button:hover {
    background: var(--forest-dark);
}

/* =====================================================
   TABEL DATA
===================================================== */

.dash.jns-page .table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e5ede6;
    border-radius: 13px;
}

.dash.jns-page .detail-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 760px;
}

.dash.jns-page .detail-table thead {
    background: var(--forest);
}

.dash.jns-page .detail-table th {
    padding: 13px 15px;
    color: #fff;
    text-align: left;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .3px;
    white-space: nowrap;
}

.dash.jns-page .detail-table td {
    padding: 14px 15px;
    border-top: 1px solid #edf1ed;
    color: #526458;
    font-size: 12px;
    background: #fff;
    vertical-align: middle;
}

.dash.jns-page .detail-table tbody tr {
    transition: background .2s ease;
}

.dash.jns-page .detail-table tbody tr:hover td {
    background: #f4faf5;
}

.dash.jns-page .kode-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 8px;
    background: var(--sage);
    color: var(--forest);
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.dash.jns-page .jenis-name {
    color: #34483b;
    font-size: 12px;
    font-weight: 700;
}

.dash.jns-page .jumlah {
    color: #34483b;
    font-size: 12px;
    font-weight: 700;
}

.dash.jns-page .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.dash.jns-page .status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.dash.jns-page .status-badge.active {
    background: #e9f5ec;
    color: #37835a;
}

.dash.jns-page .status-badge.inactive {
    background: #f0f3f1;
    color: #829087;
}

.dash.jns-page .deskripsi-text {
    color: #68776d;
    font-size: 12px;
}

/* =====================================================
   TOMBOL AKSI TABEL
===================================================== */

.dash.jns-page .action-buttons {
    display: flex;
    align-items: center;
    gap: 8px;
}

.dash.jns-page .status-form {
    display: inline;
}

.dash.jns-page .stock-button,
.dash.jns-page .edit-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border: none;
    border-radius: 10px;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
}

.dash.jns-page .stock-button {
    background: var(--sage);
    color: var(--forest);
    font-size: 18px;
    font-weight: 700;
    line-height: 1;
}

.dash.jns-page .stock-button:hover:not(:disabled) {
    background: var(--mint);
    color: var(--forest-dark);
    transform: translateY(-1px);
}

.dash.jns-page .stock-button:disabled {
    opacity: .4;
    cursor: not-allowed;
}

.dash.jns-page .edit-button {
    background: #fbf3e4;
    color: #b27b27;
    font-size: 15px;
}

.dash.jns-page .edit-button:hover {
    background: #f5e5c4;
    transform: translateY(-1px);
}

.dash.jns-page .status-button {
    min-height: 36px;
    padding: 0 12px;
    border: none;
    border-radius: 10px;
    font-family: inherit;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s ease;
}

.dash.jns-page .status-button.deactivate {
    background: #fbefed;
    color: #bd6259;
}

.dash.jns-page .status-button.activate {
    background: #e9f5ec;
    color: #37835a;
}

.dash.jns-page .status-button:hover {
    transform: translateY(-1px);
}

.dash.jns-page .empty-data {
    padding: 36px 18px !important;
    color: #929e95;
    text-align: center;
    font-size: 12px;
}

/* =====================================================
   MODAL TAMBAH STOK
===================================================== */

.modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(25, 45, 35, .48);
    backdrop-filter: blur(3px);
}

.modal-overlay.show {
    display: flex;
}

.modal-card {
    width: 100%;
    max-width: 440px;
    overflow: hidden;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    color: #23352c;
    font-family: 'Poppins', 'Segoe UI', sans-serif;
    box-shadow: 0 16px 38px rgba(25, 45, 35, .18);
    animation: fadeUp .25s ease both;
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    padding: 18px 22px;
    border-bottom: 1px solid #edf1ed;
    background: #fbfdfb;
}

.modal-header h3 {
    margin: 0;
    color: #34483b;
    font-size: 16px;
    font-weight: 700;
}

.modal-header p {
    margin: 4px 0 0;
    color: #929e95;
    font-size: 11px;
    line-height: 1.6;
}

.modal-close {
    flex-shrink: 0;
    border: none;
    background: transparent;
    color: #829087;
    font-size: 24px;
    line-height: 1;
    cursor: pointer;
}

.modal-close:hover {
    color: #34483b;
}

.modal-body {
    padding: 20px 22px;
}

.modal-body label {
    display: block;
    margin-bottom: 7px;
    color: #34483b;
    font-size: 12px;
    font-weight: 600;
}

.modal-body input {
    width: 100%;
    height: 42px;
    padding: 0 13px;
    margin-bottom: 16px;
    border: 1px solid #dce9df;
    border-radius: 11px;
    background: #fbfdfb;
    color: #23352c;
    font-family: inherit;
    font-size: 12px;
    outline: none;
    box-sizing: border-box;
    transition: .25s ease;
}

.modal-body input:focus {
    border-color: #6aa583;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(56, 128, 88, .12);
}

.modal-body input[readonly] {
    background: #f2f5f3;
    color: #68776d;
    cursor: not-allowed;
}

.modal-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    border: 1px solid #d2e9d7;
    border-radius: 12px;
    background: #e9f5ec;
    color: #526458;
    font-size: 11px;
    line-height: 1.6;
}

.modal-note > span {
    color: #37835a;
    font-size: 14px;
    line-height: 1.3;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 15px 22px;
    background: #fbfdfb;
    border-top: 1px solid #edf1ed;
}

.cancel-button,
.confirm-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 38px;
    padding: 0 16px;
    border: none;
    border-radius: 11px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s ease;
}

.cancel-button {
    border: 1px solid #dce9df;
    background: #fff;
    color: #526458;
}

.cancel-button:hover {
    background: #e9f2eb;
    color: #245b45;
}

.confirm-button {
    background: var(--forest, #245b45);
    color: #fff;
}

.confirm-button:hover {
    background: var(--forest-dark, #194532);
}

.confirm-button:disabled {
    opacity: .6;
    cursor: wait;
}

/* =====================================================
   RESPONSIVE — TABLET & HP
===================================================== */

@media (max-width: 900px) {
    .dash.jns-page .page-top {
        flex-direction: column;
        align-items: flex-start;
    }

    .dash.jns-page .page-action {
        width: 100%;
    }

    .dash.jns-page .add-button {
        width: 100%;
    }

    .dash.jns-page .jns-card-heading {
        flex-direction: column;
        align-items: flex-start;
    }

    .dash.jns-page .search-form {
        width: 100%;
    }

    .dash.jns-page .search-form input {
        flex: 1;
        width: auto;
    }
}

@media (max-width: 720px) {
    .dash.jns-page {
        width: calc(100% - 30px);
        padding-top: 20px;
    }

    .dash.jns-page .page-top {
        min-height: 0;
        padding: 24px 22px;
        border-radius: 20px;
    }

    .dash.jns-page .page-heading h1 {
        font-size: 25px;
    }

    .dash.jns-page .page-heading p {
        font-size: 12px;
    }

    .dash.jns-page .data-info,
    .dash.jns-page .jns-card-heading,
    .dash.jns-page .jns-card-body {
        padding: 18px 16px;
    }
}

@media (max-width: 600px) {
    .dash.jns-page .data-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    .dash.jns-page .info-right {
        display: none;
    }
}

@media (max-width: 380px) {
    .dash.jns-page {
        width: calc(100% - 24px);
    }

    .dash.jns-page .page-top {
        padding: 20px 18px;
    }

    .dash.jns-page .page-heading h1 {
        font-size: 22px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .dash.jns-page *,
    .dash.jns-page *::before,
    .dash.jns-page *::after,
    .modal-overlay,
    .modal-card {
        animation: none !important;
        transition: none !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
    function bukaModalStok(button) {
        if (button.disabled) {
            return;
        }

        const modal = document.getElementById('modalStok');
        const form = document.getElementById('formTambahStok');
        const jumlahInput = document.getElementById('tambah_stok');
        const tombol = document.getElementById('tombolTambahStok');

        document.getElementById('namaJenisStok').value =
            button.dataset.nama;

        form.action = button.dataset.url;
        jumlahInput.value = '';
        jumlahInput.setCustomValidity('');

        tombol.disabled = false;
        tombol.textContent = 'Tambah Stok';

        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');

        jumlahInput.focus();
    }

    function tutupModalStok() {
        const modal = document.getElementById('modalStok');

        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.getElementById('modalStok').addEventListener(
        'click',
        function (event) {
            if (event.target === this) {
                tutupModalStok();
            }
        }
    );

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            tutupModalStok();
        }
    });

    document.getElementById('formTambahStok').addEventListener(
        'submit',
        function (event) {
            const jumlahInput = document.getElementById('tambah_stok');
            const jumlah = Number(jumlahInput.value);

            jumlahInput.setCustomValidity('');

            if (
                !Number.isInteger(jumlah) ||
                jumlah < 1 ||
                jumlah > 9999
            ) {
                event.preventDefault();

                jumlahInput.setCustomValidity(
                    'Jumlah stok harus berupa bilangan bulat antara 1 dan 9999.'
                );

                jumlahInput.reportValidity();
                jumlahInput.setCustomValidity('');

                return;
            }

            const tombol = document.getElementById('tombolTambahStok');
            tombol.disabled = true;
            tombol.textContent = 'Memproses...';
        }
    );
</script>
@endpush