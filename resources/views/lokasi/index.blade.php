@extends('layouts.app')

@section('content')

<div class="dash lok-page">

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

                <h1>
                    Lokasi Aset
                </h1>

                <p>
                    Kelola lokasi tetap yang menjadi identitas aset
                </p>

            </div>

            <div class="page-action">

                <a
                    href="{{ route('lokasi.create') }}"
                    class="add-button"
                >
                    <span>+</span>
                    Tambah Lokasi
                </a>

            </div>

        </div>

        {{-- =====================================================
            ALERT
        ===================================================== --}}

        @if (session('success'))
            <div class="alert-success">
                <span class="alert-icon">✓</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert-error">
                <span class="alert-icon">!</span>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        {{-- =====================================================
            INFORMASI DATA
        ===================================================== --}}

        <div class="data-info">

            <div class="info-left">

                <strong>
                    {{ $lokasi->count() }}
                </strong>

                <span>
                    Lokasi aset terdaftar
                </span>

            </div>

            <div class="info-right">
                Data master lokasi aset
            </div>

        </div>

        {{-- =====================================================
            TABLE
        ===================================================== --}}

        <div class="lok-card">

            {{-- TABLE HEADER + SEARCH --}}

            <div class="lok-card-heading">

                <div>

                    <h3>
                        Daftar Lokasi Aset
                    </h3>

                    <p>
                        Kelola lokasi tetap yang menjadi identitas aset.
                    </p>

                </div>

                {{-- SEARCH --}}

                <form
                    action="{{ route('lokasi.index') }}"
                    method="GET"
                    class="search-form"
                >

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama lokasi..."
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

            <div class="lok-card-body">

                <div class="table-wrapper">

                    <table class="detail-table">

                        <thead>

                            <tr>
                                <th>ID Lokasi</th>
                                <th>Nama Lokasi</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($lokasi as $item)

                                <tr>

                                    {{-- ID LOKASI --}}

                                    <td>

                                        <span class="kode-badge">
                                            {{ $item->id_lokasi }}
                                        </span>

                                    </td>

                                    {{-- NAMA LOKASI --}}

                                    <td>

                                        <strong class="lokasi-name">
                                            {{ $item->nama_lokasi }}
                                        </strong>

                                    </td>

                                    {{-- DESKRIPSI --}}

                                    <td>

                                        <span class="deskripsi-text">
                                            {{ $item->deskripsi ?: '-' }}
                                        </span>

                                    </td>

                                    {{-- AKSI --}}

                                    <td>

                                        <div class="action-buttons">

                                            {{-- DETAIL --}}

                                            <button
                                                type="button"
                                                class="detail-button"
                                                onclick="openDetail(
                                                    '{{ $item->id_lokasi }}',
                                                    '{{ addslashes($item->nama_lokasi) }}',
                                                    '{{ addslashes($item->deskripsi ?: '-') }}'
                                                )"
                                                title="Detail Lokasi"
                                            >
                                                ⓘ
                                            </button>

                                            {{-- EDIT --}}

                                            <a
                                                href="{{ route(
                                                    'lokasi.edit',
                                                    $item->id_lokasi
                                                ) }}"
                                                class="edit-button"
                                                title="Ubah Lokasi"
                                            >
                                                ✎
                                            </a>

                                            {{-- HAPUS --}}

                                            <button
                                                type="button"
                                                class="delete-button"
                                                data-id="{{ $item->id_lokasi }}"
                                                data-nama="{{ $item->nama_lokasi }}"
                                                data-url="{{ route(
                                                    'lokasi.destroy',
                                                    $item->id_lokasi
                                                ) }}"
                                                onclick="openDeleteModal(this)"
                                                title="Hapus Lokasi"
                                            >
                                                🗑
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="4"
                                        class="empty-data"
                                    >

                                        @if(request('search'))

                                            Lokasi
                                            "{{ request('search') }}"
                                            tidak ditemukan.

                                        @else

                                            Belum ada data lokasi aset.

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

{{-- =====================================================
    MODAL DETAIL
===================================================== --}}

<div id="detailModal" class="modal" aria-hidden="true">

    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="detailModalTitle">

        <div class="modal-header">

            <div>

                <h2 id="detailModalTitle">
                    Detail Lokasi Aset
                </h2>

                <p>
                    Rincian informasi lokasi aset tetap.
                </p>

            </div>

            <button
                type="button"
                class="close-modal"
                onclick="closeDetail()"
                aria-label="Tutup"
            >
                &times;
            </button>

        </div>

        <div class="modal-body">

            {{-- ID --}}

            <div class="detail-item">

                <label>
                    ID Lokasi
                </label>

                <div id="detailId"></div>

            </div>

            {{-- NAMA --}}

            <div class="detail-item">

                <label>
                    Nama Lokasi
                </label>

                <div id="detailNama"></div>

            </div>

            {{-- DESKRIPSI --}}

            <div class="detail-item">

                <label>
                    Deskripsi
                </label>

                <div id="detailDeskripsi"></div>

            </div>

        </div>

        <div class="modal-actions">

            <button
                type="button"
                class="btn-tutup"
                onclick="closeDetail()"
            >
                Tutup
            </button>

        </div>

    </div>

</div>

{{-- =====================================================
    MODAL KONFIRMASI HAPUS
===================================================== --}}

<div id="deleteModal" class="modal" aria-hidden="true">

    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">

        <div class="modal-header">

            <div>

                <h2 id="deleteModalTitle">
                    Konfirmasi Hapus Lokasi
                </h2>

                <p>
                    Pastikan lokasi yang akan dihapus sudah sesuai.
                </p>

            </div>

            <button
                type="button"
                class="close-modal"
                onclick="closeDeleteModal()"
                aria-label="Tutup"
            >
                &times;
            </button>

        </div>

        <form id="formHapusLokasi" method="POST">

            @csrf
            @method('DELETE')

            <div class="modal-body">

                <div class="detail-item">

                    <label>
                        Lokasi yang Akan Dihapus
                    </label>

                    <div class="delete-target">
                        <span class="kode-badge" id="deleteIdLokasi">-</span>
                        <strong id="deleteNamaLokasi">-</strong>
                    </div>

                </div>

                <div class="delete-warning">
                    <span>!</span>
                    <div>
                        Yakin ingin menghapus lokasi ini? Data aset yang
                        menggunakan lokasi ini tetap dipertahankan.
                    </div>
                </div>

            </div>

            <div class="modal-actions">

                <button
                    type="button"
                    class="btn-batal"
                    onclick="closeDeleteModal()"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="btn-hapus"
                    id="tombolKonfirmasiHapus"
                >
                    Ya, Hapus Lokasi
                </button>

            </div>

        </form>

    </div>

</div>

<script>

    function openDetail(id, nama, deskripsi) {

        document.getElementById('detailId').innerText = id;

        document.getElementById('detailNama').innerText = nama;

        document.getElementById('detailDeskripsi').innerText = deskripsi;

        const modal = document.getElementById('detailModal');
        modal.style.display = 'flex';
        modal.setAttribute('aria-hidden', 'false');

    }

    function closeDetail() {

        const modal = document.getElementById('detailModal');
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');

    }

    function openDeleteModal(button) {

        const form = document.getElementById('formHapusLokasi');
        const tombol = document.getElementById('tombolKonfirmasiHapus');

        document.getElementById('deleteIdLokasi').innerText = button.dataset.id || '-';
        document.getElementById('deleteNamaLokasi').innerText = button.dataset.nama || '-';

        form.action = button.dataset.url;
        tombol.disabled = false;
        tombol.textContent = 'Ya, Hapus Lokasi';

        const modal = document.getElementById('deleteModal');
        modal.style.display = 'flex';
        modal.setAttribute('aria-hidden', 'false');

    }

    function closeDeleteModal() {

        const modal = document.getElementById('deleteModal');
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');

    }

    document.getElementById('formHapusLokasi').addEventListener('submit', function () {

        const tombol = document.getElementById('tombolKonfirmasiHapus');
        tombol.disabled = true;
        tombol.textContent = 'Menghapus...';

    });

    window.addEventListener('click', function(event) {

        const detailModal = document.getElementById('detailModal');
        const deleteModal = document.getElementById('deleteModal');

        if (event.target === detailModal) {
            closeDetail();
        }

        if (event.target === deleteModal) {
            closeDeleteModal();
        }

    });

    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {
            closeDetail();
            closeDeleteModal();
        }

    });

</script>

@endsection


{{-- =====================================================
    CSS
===================================================== --}}

@push('styles')

<style>

/* =====================================================
   GLOBAL (SAMA DENGAN INDEX DATA ASET)
===================================================== */

.dash.lok-page {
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

.dash.lok-page *,
.dash.lok-page *::before,
.dash.lok-page *::after {
    box-sizing: border-box;
}

.dash.lok-page h1,
.dash.lok-page h3,
.dash.lok-page p {
    margin: 0;
}

.dash.lok-page a {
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

.dash.lok-page .page-top,
.dash.lok-page .alert-success,
.dash.lok-page .data-info,
.dash.lok-page .lok-card {
    animation: fadeUp .65s ease both;
}

.dash.lok-page .data-info { animation-delay: .06s; }
.dash.lok-page .lok-card { animation-delay: .12s; }

/* =====================================================
   HEADER (BANNER HIJAU)
===================================================== */

.dash.lok-page .page-section {
    width: 100%;
}

.dash.lok-page .page-top {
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

.dash.lok-page .page-top::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 350px;
    top: -70px;
    right: 25%;
    background: rgba(255,255,255,.035);
    transform: rotate(35deg);
}

.dash.lok-page .page-heading {
    position: relative;
    z-index: 2;
    flex: 1;
    min-width: 0;
}

.dash.lok-page .back-link {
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

.dash.lok-page .back-link:hover {
    background: #fff;
    color: var(--forest);
    transform: translateX(-3px);
}

.dash.lok-page .page-eyebrow {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 8px;
    color: #d4ead9;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
}

.dash.lok-page .live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #a9e8b9;
    animation: softPulse 2s infinite;
}

.dash.lok-page .page-heading h1 {
    color: #fff;
    font-size: clamp(24px, 3vw, 34px);
    font-weight: 700;
    line-height: 1.3;
    letter-spacing: -.8px;
}

.dash.lok-page .page-heading p {
    max-width: 520px;
    margin-top: 10px;
    color: #d8e9dd;
    font-size: 13px;
    line-height: 1.8;
}

.dash.lok-page .page-action {
    position: relative;
    z-index: 2;
    flex-shrink: 0;
}

.dash.lok-page .add-button {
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

.dash.lok-page .add-button:hover {
    background: var(--sage);
    transform: translateY(-2px);
}

.dash.lok-page .add-button span {
    font-size: 18px;
    line-height: 1;
}

/* =====================================================
   ALERT & INFORMASI DATA
===================================================== */

.dash.lok-page .alert-success {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 18px;
    padding: 13px 18px;
    border: 1px solid #cce5d3;
    border-radius: 13px;
    background: #e9f5ec;
    color: #2b6e49;
    font-size: 12px;
}

.dash.lok-page .alert-error {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 18px;
    padding: 13px 18px;
    border: 1px solid #f0d8d5;
    border-radius: 13px;
    background: #fbefed;
    color: #9c4a42;
    font-size: 12px;
}

.dash.lok-page .alert-icon {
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

.dash.lok-page .data-info {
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

.dash.lok-page .info-left {
    display: flex;
    align-items: baseline;
    gap: 10px;
}

.dash.lok-page .info-left strong {
    color: #37835a;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -.4px;
}

.dash.lok-page .info-left span,
.dash.lok-page .info-right {
    color: #68776d;
    font-size: 12px;
    font-weight: 500;
}

/* =====================================================
   KARTU & HEADER TABEL
===================================================== */

.dash.lok-page .lok-card {
    overflow: hidden;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(32, 67, 44, .04);
}

.dash.lok-page .lok-card-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 18px 22px;
    border-bottom: 1px solid #edf1ed;
    background: #fbfdfb;
}

.dash.lok-page .lok-card-heading h3 {
    color: #34483b;
    font-size: 15px;
    font-weight: 700;
}

.dash.lok-page .lok-card-heading p {
    margin-top: 4px;
    color: #929e95;
    font-size: 11px;
    line-height: 1.6;
}

.dash.lok-page .lok-card-body {
    padding: 22px;
}

/* =====================================================
   SEARCH
===================================================== */

.dash.lok-page .search-form {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.dash.lok-page .search-form input {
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

.dash.lok-page .search-form input:focus {
    border-color: #6aa583;
    box-shadow: 0 0 0 4px rgba(56, 128, 88, .12);
}

.dash.lok-page .search-button {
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

.dash.lok-page .search-button:hover {
    background: var(--forest-dark);
}

/* =====================================================
   TABEL DATA
===================================================== */

.dash.lok-page .table-wrapper {
    display: block;
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
    border: 1px solid #e5ede6;
    border-radius: 13px;
}

.dash.lok-page .detail-table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
    table-layout: auto;
}

.dash.lok-page .detail-table thead {
    background: var(--forest);
}

.dash.lok-page .detail-table th {
    padding: 13px 15px;
    color: #fff;
    text-align: left;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .3px;
    white-space: nowrap;
}

.dash.lok-page .detail-table td {
    padding: 14px 15px;
    border-top: 1px solid #edf1ed;
    color: #526458;
    font-size: 12px;
    background: #fff;
    vertical-align: middle;
}

.dash.lok-page .detail-table tbody tr {
    transition: background .2s ease;
}

.dash.lok-page .detail-table tbody tr:hover td {
    background: #f4faf5;
}

.dash.lok-page .kode-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 8px;
    background: var(--sage);
    color: var(--forest);
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.dash.lok-page .lokasi-name {
    color: #34483b;
    font-size: 12px;
    font-weight: 700;
}

.dash.lok-page .deskripsi-text {
    color: #68776d;
    font-size: 12px;
}

/* =====================================================
   AKSI
===================================================== */

.dash.lok-page .action-buttons {
    display: flex;
    align-items: center;
    gap: 8px;
}

.dash.lok-page .detail-button,
.dash.lok-page .edit-button,
.dash.lok-page .delete-button {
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

.dash.lok-page .detail-button {
    background: var(--sage);
    color: var(--forest);
    font-size: 15px;
    font-weight: 700;
}

.dash.lok-page .detail-button:hover {
    background: var(--mint);
    color: var(--forest-dark);
    transform: translateY(-1px);
}

.dash.lok-page .edit-button {
    background: #fbf3e4;
    color: #b27b27;
    font-size: 15px;
}

.dash.lok-page .edit-button:hover {
    background: #f5e5c4;
    transform: translateY(-1px);
}

.dash.lok-page .delete-button {
    background: #fbefed;
    color: #bd6259;
    font-size: 14px;
}

.dash.lok-page .delete-button:hover {
    background: #f6dcd8;
    transform: translateY(-1px);
}

.dash.lok-page .empty-data {
    padding: 36px 18px !important;
    color: #929e95;
    text-align: center;
    font-size: 12px;
}

/* =====================================================
   MODAL DETAIL & KONFIRMASI HAPUS
===================================================== */

.modal {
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

.modal-content {
    width: 100%;
    max-width: 460px;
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

.modal-header h2 {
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

.close-modal {
    flex-shrink: 0;
    border: none;
    background: transparent;
    color: #829087;
    font-size: 24px;
    line-height: 1;
    cursor: pointer;
}

.close-modal:hover {
    color: #34483b;
}

.modal-body {
    padding: 20px 22px;
}

.detail-item {
    margin-bottom: 14px;
}

.detail-item:last-child {
    margin-bottom: 0;
}

.detail-item label {
    display: block;
    margin-bottom: 6px;
    color: #829087;
    font-size: 11px;
    font-weight: 600;
}

.detail-item > div:not(.delete-target) {
    padding: 10px 13px;
    border: 1px solid #e5ede6;
    border-radius: 11px;
    background: #fbfdfb;
    color: #34483b;
    font-size: 12px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.delete-target {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 13px;
    border: 1px solid #e5ede6;
    border-radius: 11px;
    background: #fbfdfb;
}

.delete-target strong {
    color: #34483b;
    font-size: 12px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.delete-warning {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 14px;
    padding: 12px 14px;
    border: 1px solid #f0d8d5;
    border-radius: 12px;
    background: #fbefed;
    color: #9c4a42;
    font-size: 11px;
    line-height: 1.6;
}

.delete-warning > span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #bd6259;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    line-height: 1;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 15px 22px;
    border-top: 1px solid #edf1ed;
    background: #fbfdfb;
}

.btn-tutup,
.btn-batal,
.btn-hapus {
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

.btn-tutup {
    background: #245b45;
    color: #fff;
}

.btn-tutup:hover {
    background: #194532;
}

.btn-batal {
    border: 1px solid #dce9df;
    background: #fff;
    color: #526458;
}

.btn-batal:hover {
    background: #e9f2eb;
    color: #245b45;
}

.btn-hapus {
    background: #bd6259;
    color: #fff;
}

.btn-hapus:hover {
    background: #9f4b43;
}

.btn-hapus:disabled {
    opacity: .65;
    cursor: wait;
}

/* =====================================================
   RESPONSIVE — TABLET & HP
===================================================== */

@media (max-width: 900px) {
    .dash.lok-page .page-top {
        flex-direction: column;
        align-items: flex-start;
    }

    .dash.lok-page .page-action {
        width: 100%;
    }

    .dash.lok-page .add-button {
        width: 100%;
    }

    .dash.lok-page .lok-card-heading {
        flex-direction: column;
        align-items: flex-start;
    }

    .dash.lok-page .search-form {
        width: 100%;
    }

    .dash.lok-page .search-form input {
        flex: 1;
        width: auto;
    }
}

@media (max-width: 720px) {
    .dash.lok-page {
        width: calc(100% - 30px);
        padding-top: 20px;
    }

    .dash.lok-page .page-top {
        min-height: 0;
        padding: 24px 22px;
        border-radius: 20px;
    }

    .dash.lok-page .page-heading h1 {
        font-size: 25px;
    }

    .dash.lok-page .page-heading p {
        font-size: 12px;
    }

    .dash.lok-page .data-info,
    .dash.lok-page .lok-card-heading,
    .dash.lok-page .lok-card-body {
        padding: 18px 16px;
    }
}

@media (max-width: 600px) {
    .dash.lok-page .data-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    .dash.lok-page .info-right {
        display: none;
    }
}

@media (max-width: 380px) {
    .dash.lok-page {
        width: calc(100% - 24px);
    }

    .dash.lok-page .page-top {
        padding: 20px 18px;
    }

    .dash.lok-page .page-heading h1 {
        font-size: 22px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .dash.lok-page *,
    .dash.lok-page *::before,
    .dash.lok-page *::after,
    .modal-content {
        animation: none !important;
        transition: none !important;
    }
}

</style>

@endpush