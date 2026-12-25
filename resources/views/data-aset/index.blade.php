@extends('layouts.app')

@section('content')

<div class="dash">

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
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
                    <span aria-hidden="true">←</span> Kembali
                </a>

                <span class="page-eyebrow">
                    <span class="live-dot"></span>
                    MASTER DATA
                </span>
                <h1>Data Aset</h1>

                <p>
                    Kelola data unit aset yang terdaftar dalam sistem
                    Asset Management.
                </p>
            </div>

            <div class="page-art" aria-hidden="true">
                <div class="art-circle art-circle-one"></div>
                <div class="art-circle art-circle-two"></div>
                <div class="art-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="4" width="16" height="16" rx="2"/>
                        <path d="M8 9h8M8 13h8M8 17h5"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- INFORMASI DATA --}}
        <div class="data-info">
            <div class="info-left">
                <strong>{{ $aset->count() }}</strong>
                <span>Unit aset ditampilkan</span>
            </div>

            <div class="info-right">
                Data unit aset
            </div>
        </div>

        {{-- TABEL DATA --}}
        <div class="table-card">

            <div class="table-header">
                <div class="table-heading">
                    <h3>Daftar Data Aset</h3>
                    <p>
                        Daftar unit aset beserta jenis, lokasi, kondisi,
                        status, dan waktu penambahan stoknya.
                    </p>
                </div>

                {{-- PENCARIAN --}}
                <form
                    action="{{ route('aset.index') }}"
                    method="GET"
                    class="search-form"
                >
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode atau nama aset..."
                        maxlength="100"
                        aria-label="Cari data aset"
                    >

                    {{-- Pertahankan filter saat melakukan pencarian --}}
                    @foreach (['id_jenis', 'id_lokasi', 'status_aset'] as $filter)
                        @if (request($filter))
                            <input
                                type="hidden"
                                name="{{ $filter }}"
                                value="{{ request($filter) }}"
                            >
                        @endif
                    @endforeach

                    <button type="submit" class="search-button">
                        Cari
                    </button>
                </form>
            </div>

            {{-- FILTER UTAMA --}}
            <form
                action="{{ route('aset.index') }}"
                method="GET"
                class="filter-form"
            >
                <input
                    type="hidden"
                    name="search"
                    value="{{ request('search') }}"
                >

                {{-- JENIS ASET --}}
                <div class="filter-field">
                    <label for="id_jenis">Jenis Aset</label>

                    <select name="id_jenis" id="id_jenis">
                        <option value="">Semua Jenis</option>

                        @isset($jenisAset)
                            @foreach ($jenisAset as $jenis)
                                <option
                                    value="{{ $jenis->id_jenis }}"
                                    @selected(request('id_jenis') == $jenis->id_jenis)
                                >
                                    {{ $jenis->nama_jenis }}
                                </option>
                            @endforeach
                        @endisset
                    </select>
                </div>

                {{-- LOKASI --}}
                <div class="filter-field">
                    <label for="id_lokasi">Lokasi</label>

                    <select name="id_lokasi" id="id_lokasi">
                        <option value="">Semua Lokasi</option>

                        @isset($lokasi)
                            @foreach ($lokasi as $itemLokasi)
                                <option
                                    value="{{ $itemLokasi->id_lokasi }}"
                                    @selected(request('id_lokasi') == $itemLokasi->id_lokasi)
                                >
                                    {{ $itemLokasi->nama_lokasi }}
                                </option>
                            @endforeach
                        @endisset
                    </select>
                </div>

                {{-- STATUS --}}
                <div class="filter-field">
                    <label for="status_aset">Status</label>

                    <select name="status_aset" id="status_aset">
                        <option value="">Semua Status</option>

                        @foreach ([
                            'Tersedia',
                            'Dipinjam',
                            'Perlu Perbaikan',
                            'Nonaktif'
                        ] as $status)
                            <option
                                value="{{ $status }}"
                                @selected(request('status_aset') === $status)
                            >
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- TOMBOL FILTER --}}
                <div class="filter-actions">
                    <button type="submit" class="filter-button">
                        Terapkan Filter
                    </button>

                    <a
                        href="{{ route('aset.index') }}"
                        class="reset-button"
                    >
                        Reset
                    </a>
                </div>
            </form>

            {{-- TABEL --}}
            <div class="table-wrapper">
                <table class="responsive-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Jenis Aset</th>
                            <th>Lokasi</th>
                            <th>Tanggal Beli</th>
                            <th>Waktu Penambahan Stok</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($aset as $index => $item)
                            <tr>
                                <td data-label="No" class="cell-no">{{ $index + 1 }}</td>

                                <td data-label="Kode Aset">
                                    <span class="kode-badge">
                                        {{ $item->kode_aset }}
                                    </span>
                                </td>

                                <td data-label="Nama Aset" class="cell-name">
                                    <strong class="asset-name">
                                        {{ $item->nama_aset }}
                                    </strong>
                                </td>

                                <td data-label="Jenis Aset">
                                    {{ $item->jenis->nama_jenis ?? '-' }}
                                </td>

                                <td data-label="Lokasi">
                                    {{ $item->lokasi->nama_lokasi ?? 'Lokasi Tidak Diketahui' }}
                                </td>

                                <td data-label="Tanggal Beli">
                                    {{ $item->tanggal_beli
                                        ? $item->tanggal_beli->format('d-m-Y')
                                        : '-' }}
                                </td>

                                {{-- WAKTU PENAMBAHAN STOK --}}
                                <td data-label="Waktu Penambahan Stok" class="stock-date">
                                    {{ $item->created_at
                                        ? $item->created_at->format('d-m-Y H:i')
                                        : '-' }}
                                </td>

                                <td data-label="Kondisi">
                                    @if ($item->kondisi_aset === 'Baik')
                                        <span class="condition-badge good">
                                            Baik
                                        </span>
                                    @elseif ($item->kondisi_aset === 'Rusak Ringan')
                                        <span class="condition-badge minor">
                                            Rusak Ringan
                                        </span>
                                    @else
                                        <span class="condition-badge damaged">
                                            Rusak Berat
                                        </span>
                                    @endif
                                </td>

                                <td data-label="Status">
                                    @php
                                        $statusClass = match ($item->status_aset) {
                                            'Tersedia' => 'available',
                                            'Dipinjam' => 'borrowed',
                                            'Perlu Perbaikan' => 'repair',
                                            'Nonaktif' => 'inactive',
                                            default => 'inactive',
                                        };
                                    @endphp

                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $item->status_aset }}
                                    </span>
                                </td>

                                <td data-label="Aksi" class="cell-action">
                                    <div class="action-buttons">
                                        <a
                                            href="{{ route('aset.show', $item->kode_aset) }}"
                                            class="detail-button"
                                            title="Detail Aset"
                                        >
                                            Detail
                                        </a>

                                        <a
                                            href="{{ route('aset.edit', $item->kode_aset) }}"
                                            class="edit-button"
                                            title="Ubah Data Aset"
                                            aria-label="Ubah {{ $item->nama_aset }}"
                                        >
                                            ✎
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="10" class="empty-data">
                                    @if (
                                        collect(request()->only([
                                            'search',
                                            'id_jenis',
                                            'id_lokasi',
                                            'status_aset'
                                        ]))->filter(
                                            fn ($value) => $value !== null && $value !== ''
                                        )->isNotEmpty()
                                    )
                                        Data aset tidak ditemukan.
                                        Coba ubah kata pencarian atau filter.
                                    @else
                                        Belum ada data aset.
                                        Tambahkan stok melalui menu Jenis Aset
                                        untuk membuat unit aset baru.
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
    max-width: 490px;
    margin-top: 10px;
    color: #d8e9dd;
    font-size: 13px;
    line-height: 1.8;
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

.search-form input:focus,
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

.asset-name {
    color: #34483b;
    font-size: 12px;
    font-weight: 700;
}

.stock-date {
    min-width: 145px;
    white-space: nowrap;
    font-size: 11px;
}

.condition-badge,
.status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.condition-badge.good,
.status-badge.available {
    background: #e9f5ec;
    color: #37835a;
}

.condition-badge.minor,
.status-badge.repair {
    background: #fbf3e4;
    color: #b27b27;
}

.condition-badge.damaged,
.status-badge.borrowed {
    background: #fbefed;
    color: #bd6259;
}

.status-badge.borrowed {
    background: #eaf2fa;
    color: #477ca9;
}

.status-badge.inactive {
    background: #f0f3f1;
    color: #829087;
}

/* =====================================================
   TOMBOL AKSI
===================================================== */

.action-buttons {
    display: flex;
    align-items: center;
    gap: 8px;
}

.detail-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 34px;
    padding: 0 14px;
    border: 1px solid #dce9df;
    border-radius: 10px;
    background: #f5faf6;
    color: var(--forest);
    text-decoration: none;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
    transition: .25s ease;
}

.detail-button:hover {
    background: var(--forest);
    border-color: var(--forest);
    color: #fff;
}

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
   DATA KOSONG DAN NOTIFIKASI
===================================================== */

.empty-data {
    padding: 44px 20px !important;
    color: #929e95;
    text-align: center;
    font-size: 12px;
    line-height: 1.8;
}

.alert-success,
.alert-error {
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

    .page-art {
        display: none;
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

    .filter-form {
        grid-template-columns: minmax(0, 1fr);
        gap: 12px;
        padding: 16px;
    }

    .filter-actions {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        width: 100%;
    }

    .filter-button,
    .reset-button {
        width: 100%;
        padding: 0 8px;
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

    .responsive-table .cell-no {
        display: none;
    }

    .responsive-table .cell-name {
        padding-top: 13px;
    }

    .responsive-table .asset-name {
        font-size: 13px;
    }

    .responsive-table .stock-date {
        min-width: 0;
        white-space: normal;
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