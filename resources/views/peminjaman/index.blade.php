@extends('layouts.app')

@section('content')

<div class="dash">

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

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="page-section">

        {{-- HEADER --}}
        <div class="page-top">
            <div class="page-heading">
                <a href="{{ route('dashboard') }}" class="back-link">
                    <span aria-hidden="true">←</span> Kembali ke Dashboard
                </a>

                <span class="page-eyebrow">
                    <span class="live-dot"></span>
                    TRANSAKSI ASET
                </span>

                <h1>Data Peminjaman</h1>

                <p>Kelola dan pantau seluruh transaksi peminjaman aset.</p>
            </div>

            <div class="page-header-right">
                <div class="page-art" aria-hidden="true">
                    <div class="art-circle art-circle-one"></div>
                    <div class="art-circle art-circle-two"></div>
                    <div class="art-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <path d="M7 9h10M7 13h6M7 17h4"/>
                        </svg>
                    </div>
                </div>

                <div class="header-actions">
                    <a href="{{ route('peminjaman.create') }}" class="add-button">
                        <span>+</span> Tambah Peminjaman
                    </a>
                </div>
            </div>
        </div>

        {{-- INFORMASI DATA --}}
        <div class="data-info">
            <div class="info-left">
                <strong>{{ $peminjaman->total() }}</strong>
                <span>Total Transaksi · Transaksi sesuai pencarian dan filter</span>
            </div>

            <div class="info-right">
                Transaksi peminjaman aset
            </div>
        </div>

        {{-- DAFTAR TRANSAKSI --}}
        <div class="table-card">

            <div class="table-header">
                <div class="table-heading">
                    <h3>Daftar Transaksi Peminjaman</h3>
                    <p>Informasi peminjam, aset yang dipinjam, dan status transaksi.</p>
                </div>

                {{-- PENCARIAN --}}
                <form action="{{ route('peminjaman.index') }}" method="GET" class="search-form">
                    <input
                        type="text"
                        name="search"
                        id="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode, nama peminjam, atau jenis aset..."
                        maxlength="100"
                        aria-label="Cari transaksi peminjaman"
                    >

                    @foreach (['tanggal_mulai', 'tanggal_akhir', 'status_peminjaman'] as $filter)
                        @if (request($filter))
                            <input
                                type="hidden"
                                name="{{ $filter }}"
                                value="{{ request($filter) }}"
                            >
                        @endif
                    @endforeach

                    <button type="submit" class="search-button">Cari</button>
                </form>
            </div>

            {{-- FILTER --}}
            <form action="{{ route('peminjaman.index') }}" method="GET" class="filter-form">
                <input
                    type="hidden"
                    name="search"
                    value="{{ request('search') }}"
                >

                <div class="filter-field">
                    <label for="tanggal_mulai">Dari Tanggal</label>
                    <input
                        type="date"
                        name="tanggal_mulai"
                        id="tanggal_mulai"
                        value="{{ request('tanggal_mulai') }}"
                    >
                </div>

                <div class="filter-field">
                    <label for="tanggal_akhir">Sampai Tanggal</label>
                    <input
                        type="date"
                        name="tanggal_akhir"
                        id="tanggal_akhir"
                        value="{{ request('tanggal_akhir') }}"
                    >
                </div>

                <div class="filter-field">
                    <label for="status_peminjaman">Status Peminjaman</label>
                    <select name="status_peminjaman" id="status_peminjaman">
                        <option value="">Semua Status</option>

                        @foreach ([
                            'Dipinjam',
                            'Sebagian Dikembalikan',
                            'Dikembalikan',
                            'Dibatalkan'
                        ] as $status)
                            <option
                                value="{{ $status }}"
                                @selected(request('status_peminjaman') === $status)
                            >
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="filter-button">Terapkan Filter</button>
                    <a href="{{ route('peminjaman.index') }}" class="reset-button">Reset</a>
                </div>
            </form>

            {{-- INFORMASI HASIL --}}
            <div class="result-info">
                Menampilkan
                <strong>{{ $peminjaman->firstItem() ?? 0 }}–{{ $peminjaman->lastItem() ?? 0 }}</strong>
                dari
                <strong>{{ $peminjaman->total() }}</strong>
                transaksi
            </div>

            {{-- TABEL --}}
            <div class="table-wrapper">
                <table class="responsive-table">
                    <thead>
                        <tr>
                            <th width="55">No.</th>
                            <th>Kode Peminjaman</th>
                            <th>Nama Peminjam</th>
                            <th>Tanggal Pinjam</th>
                            <th>Rencana Pengembalian</th>
                            <th>Jenis Aset</th>
                            <th class="text-center">Jumlah Unit</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($peminjaman as $item)
                            <tr>
                                <td data-label="No." class="cell-no">
                                    {{ $peminjaman->firstItem() + $loop->index }}
                                </td>

                                <td data-label="Kode Peminjaman">
                                    <span class="kode-badge">
                                        {{ $item->kode_peminjaman }}
                                    </span>
                                </td>

                                <td data-label="Nama Peminjam" class="cell-name">
                                    <strong class="borrower-name">
                                        {{ $item->nama_peminjam }}
                                    </strong>
                                </td>

                                <td data-label="Tanggal Pinjam" class="date-cell">
                                    {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}
                                </td>

                                <td data-label="Rencana Pengembalian" class="date-cell">
                                    {{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d/m/Y') }}
                                </td>

                                <td data-label="Jenis Aset">
                                    <div class="asset-list">
                                        @forelse ($item->detailPeminjaman as $detail)
                                            <div class="asset-item">
                                                {{ $detail->jenis->nama_jenis ?? '-' }}
                                            </div>
                                        @empty
                                            <span class="muted">Tidak ada detail aset</span>
                                        @endforelse
                                    </div>
                                </td>

                                <td data-label="Jumlah Unit" class="text-center cell-qty">
                                    <span class="quantity">
                                        {{ $item->detailPeminjaman->sum('jumlah_pinjam') }}
                                    </span>
                                    <span class="unit-label">unit</span>
                                </td>

                                <td data-label="Status">
                                    @php
                                        $statusClass = match ($item->status_peminjaman) {
                                            'Dipinjam' => 'status-borrowed',
                                            'Sebagian Dikembalikan' => 'status-partial',
                                            'Dikembalikan' => 'status-returned',
                                            'Dibatalkan' => 'status-cancelled',
                                            default => 'status-default',
                                        };
                                    @endphp

                                    <span class="status-badge {{ $statusClass }}">
                                        <span class="status-dot"></span>
                                        {{ $item->status_peminjaman }}
                                    </span>
                                </td>

                                {{-- AKSI --}}
                                <td data-label="Aksi" class="text-center cell-action">
                                    <div class="action-buttons">
                                        <a
                                            href="{{ route('peminjaman.show', $item->id_peminjaman) }}"
                                            class="detail-button"
                                        >
                                            Detail
                                        </a>

                                        @if (in_array($item->status_peminjaman, [
                                            'Dipinjam',
                                            'Sebagian Dikembalikan'
                                        ]))
                                            <a
                                                href="{{ route('pengembalian.create', $item->id_peminjaman) }}"
                                                class="return-button"
                                            >
                                                Pengembalian
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="9" class="empty-cell">
                                    <div class="empty-state">
                                        <div class="empty-icon">▤</div>

                                        @if (
                                            request()->filled('search') ||
                                            request()->filled('tanggal_mulai') ||
                                            request()->filled('tanggal_akhir') ||
                                            request()->filled('status_peminjaman')
                                        )
                                            <strong>Data peminjaman tidak ditemukan</strong>
                                            <p>Coba ubah kata pencarian atau filter yang digunakan.</p>
                                            <a href="{{ route('peminjaman.index') }}" class="empty-reset">
                                                Hapus Filter
                                            </a>
                                        @else
                                            <strong>Belum ada transaksi peminjaman</strong>
                                            <p>Transaksi peminjaman yang ditambahkan akan ditampilkan di sini.</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($peminjaman->hasPages())
                <div class="pagination-container">
                    {{ $peminjaman->withQueryString()->links() }}
                </div>
            @endif

        </div>
    </section>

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
.data-info,
.table-card {
    animation: fadeUp .65s ease both;
}

.data-info { animation-delay: .08s; }
.table-card { animation-delay: .16s; }

/* =====================================================
   HEADER (BANNER HIJAU)
===================================================== */

.page-section {
    width: 100%;
}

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

.page-header-right {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 22px;
    flex-shrink: 0;
}

.page-art {
    position: relative;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 150px;
    height: 140px;
}

.art-circle {
    position: absolute;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 50%;
}

.art-circle-one { width: 136px; height: 136px; }

.art-circle-two {
    width: 100px;
    height: 100px;
    border-style: dashed;
    animation: spin 30s linear infinite;
}

.art-icon {
    display: grid;
    place-items: center;
    width: 74px;
    height: 74px;
    border: 1px solid rgba(255,255,255,.28);
    border-radius: 22px;
    background: rgba(255,255,255,.13);
    color: #e6f5e9;
    backdrop-filter: blur(8px);
    animation: float 4s ease-in-out infinite;
}

.art-icon svg {
    width: 36px;
    height: 36px;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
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
   KARTU TABEL (PANEL)
===================================================== */

.table-card {
    min-width: 0;
    overflow: hidden;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(32, 67, 44, .04);
}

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
   PENCARIAN
===================================================== */

.search-form {
    display: flex;
    align-items: center;
    flex-shrink: 0;
    gap: 8px;
}

.search-form input {
    width: 280px;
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

.search-form input:focus,
.filter-field input:focus,
.filter-field select:focus {
    border-color: #6aa583;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(56, 128, 88, .12);
}

.search-button,
.filter-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    padding: 0 18px;
    border: none;
    border-radius: 11px;
    background: var(--forest);
    color: #fff;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: .25s ease;
}

.search-button:hover,
.filter-button:hover {
    background: var(--forest-dark);
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(36, 91, 69, .22);
}

/* =====================================================
   FILTER
===================================================== */

.filter-form {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr)) auto;
    align-items: end;
    gap: 14px;
    padding: 17px 22px;
    border-bottom: 1px solid #edf1ed;
    background: #f7fbf8;
}

.filter-field {
    display: flex;
    flex-direction: column;
    gap: 7px;
    min-width: 0;
}

.filter-field label {
    color: #68776d;
    font-size: 11px;
    font-weight: 600;
}

.filter-field input,
.filter-field select {
    width: 100%;
    min-width: 0;
    height: 42px;
    padding: 0 12px;
    border: 1px solid #dce9df;
    border-radius: 11px;
    outline: none;
    background: #fff;
    color: var(--ink);
    font-family: inherit;
    font-size: 12px;
    transition: .25s ease;
}

.filter-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-button,
.reset-button {
    min-height: 42px;
    white-space: nowrap;
}

.reset-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 16px;
    border: 1px solid #dce9df;
    border-radius: 11px;
    background: #fff;
    color: var(--forest);
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    transition: .25s ease;
}

.reset-button:hover {
    background: var(--sage);
    border-color: #b9d6c0;
}

/* =====================================================
   INFORMASI HASIL
===================================================== */

.result-info {
    padding: 12px 22px;
    color: #68776d;
    font-size: 12px;
    background: #fbfdfb;
    border-bottom: 1px solid #edf1ed;
}

.result-info strong {
    color: #34483b;
}

/* =====================================================
   TABEL (DESKTOP)
===================================================== */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1100px;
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

th.text-center,
td.text-center {
    text-align: center;
}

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

.borrower-name {
    color: #34483b;
    font-size: 12px;
    font-weight: 700;
}

.date-cell {
    white-space: nowrap;
    color: #526458;
    font-size: 11px;
}

.asset-list {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.asset-item {
    color: #526458;
    line-height: 1.4;
}

.quantity {
    color: #34483b;
    font-weight: 700;
}

.unit-label {
    color: #829087;
    font-size: 10px;
}

.muted {
    color: #929e95;
}

/* =====================================================
   STATUS BADGE
===================================================== */

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.status-borrowed {
    background: #fbf3e4;
    color: #b27b27;
}

.status-partial {
    background: #eaf2fa;
    color: #477ca9;
}

.status-returned {
    background: #e9f5ec;
    color: #37835a;
}

.status-cancelled {
    background: #fbefed;
    color: #bd6259;
}

.status-default {
    background: #f0f3f1;
    color: #829087;
}

/* =====================================================
   TOMBOL AKSI
===================================================== */

.action-buttons {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.detail-button,
.return-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 34px;
    padding: 0 13px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
    transition: .25s ease;
}

.detail-button {
    border: 1px solid #dce9df;
    background: #f5faf6;
    color: var(--forest);
}

.detail-button:hover {
    background: var(--forest);
    border-color: var(--forest);
    color: #fff;
}

.return-button {
    border: 1px solid #cbe4d3;
    background: #e9f5ec;
    color: #2b6b48;
}

.return-button:hover {
    background: #37835a;
    border-color: #37835a;
    color: #fff;
}

/* =====================================================
   EMPTY STATE, PAGINATION & NOTIFIKASI
===================================================== */

.empty-cell {
    padding: 0 !important;
}

.empty-state {
    padding: 46px 20px;
    text-align: center;
}

.empty-icon {
    margin-bottom: 10px;
    color: #929e95;
    font-size: 28px;
}

.empty-state strong {
    display: block;
    color: #34483b;
    font-size: 13px;
}

.empty-state p {
    margin: 6px 0 0;
    color: #929e95;
    font-size: 12px;
    line-height: 1.7;
}

.empty-reset {
    display: inline-block;
    margin-top: 12px;
    color: var(--forest);
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
}

.empty-reset:hover {
    text-decoration: underline;
}

.pagination-container {
    display: flex;
    justify-content: flex-end;
    padding: 16px 22px;
    background: #fbfdfb;
    border-top: 1px solid #edf1ed;
}

.alert {
    margin-bottom: 18px;
    padding: 13px 18px;
    border-radius: 13px;
    font-size: 12px;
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

.alert-error ul {
    margin: 8px 0 0;
    padding-left: 20px;
}

/* =====================================================
   RESPONSIVE — TABLET
===================================================== */

@media (max-width: 1150px) {
    .page-header-right {
        gap: 14px;
    }

    .page-art {
        display: none;
    }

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

    .filter-form {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .filter-actions {
        grid-column: 1 / -1;
    }
}

@media (max-width: 900px) {
    .page-top {
        flex-direction: column;
        align-items: flex-start;
        gap: 18px;
    }

    .page-header-right,
    .header-actions,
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

    .info-left {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    .info-right {
        display: none;
    }

    .table-header {
        padding: 17px 16px;
    }

    .filter-form {
        grid-template-columns: minmax(0, 1fr);
        gap: 12px;
        padding: 16px;
    }

    .filter-actions {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        grid-column: auto;
        width: 100%;
    }

    .filter-button,
    .reset-button {
        width: 100%;
        padding: 0 8px;
    }

    .result-info {
        padding: 12px 16px;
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
        min-width: 0;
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

    .responsive-table td,
    .responsive-table td.text-center {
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

    .responsive-table .cell-no {
        display: none;
    }

    .responsive-table .cell-name {
        padding-top: 13px;
    }

    .responsive-table .borrower-name {
        font-size: 13px;
    }

    .responsive-table .asset-list {
        align-items: flex-end;
    }

    .responsive-table .asset-item {
        text-align: right;
    }

    .responsive-table .cell-action {
        padding-bottom: 13px;
    }

    .responsive-table .action-buttons {
        justify-content: flex-end;
        flex-wrap: wrap;
    }

    .responsive-table .empty-row {
        padding: 0;
    }

    .responsive-table .empty-row td,
    .responsive-table .empty-row td.text-center {
        display: block;
        text-align: center;
    }

    .responsive-table .empty-row td::before {
        content: none;
    }

    .pagination-container {
        justify-content: flex-start;
        padding: 14px 16px;
        overflow-x: auto;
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