@extends('layouts.app')

@section('content')
<div class="dash kmb-detail-page">

    <section class="page-section">

        {{-- HEADER --}}
        <div class="page-top">
            <div class="page-heading">
                <a href="{{ route('peminjaman.show', $pengembalian->id_peminjaman) }}" class="back-link">
                    <span aria-hidden="true">←</span> Kembali ke Peminjaman
                </a>

                <span class="page-eyebrow">
                    <span class="live-dot"></span>
                    TRANSAKSI ASET
                </span>

                <h1>Detail Pengembalian</h1>

                <p>Informasi pencatatan pengembalian aset.</p>
            </div>

            <div class="page-art" aria-hidden="true">
                <div class="art-circle art-circle-one"></div>
                <div class="art-circle art-circle-two"></div>
                <div class="art-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 14l-4-4 4-4"/>
                        <path d="M5 10h11a4 4 0 1 1 0 8h-1"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- NOTIFIKASI BERHASIL --}}
        @if (session('success'))
            <div class="alert-success" role="alert">
                <span class="alert-icon">✓</span>
                <div>
                    <strong>Pengembalian berhasil.</strong>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        {{-- INFORMASI PENGEMBALIAN --}}
        <div class="kmb-card">
            <div class="kmb-card-heading">
                <div>
                    <h3>Informasi Pengembalian</h3>
                    <p>{{ $pengembalian->kode_pengembalian }}</p>
                </div>

                <span class="status-badge status-returned">
                    <span class="status-dot"></span>
                    Pengembalian Tercatat
                </span>
            </div>

            <div class="kmb-card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Kode Pengembalian</span>
                        <div class="info-value">
                            <span class="kode-badge">{{ $pengembalian->kode_pengembalian }}</span>
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Kode Peminjaman</span>
                        <div class="info-value">
                            {{ $pengembalian->peminjaman->kode_peminjaman ?? '-' }}
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Tanggal Pengembalian</span>
                        <div class="info-value">
                            {{ $pengembalian->tanggal_pengembalian
                                ? \Carbon\Carbon::parse($pengembalian->tanggal_pengembalian)->format('d M Y')
                                : '-' }}
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Nama Peminjam</span>
                        <div class="info-value strong-value">
                            {{ $pengembalian->peminjaman->nama_peminjam ?? '-' }}
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Jumlah Barang Dikembalikan</span>
                        <div class="info-value">
                            {{ $pengembalian->jumlah_barang }} unit
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Status Peminjaman</span>
                        <div class="info-value">
                            @php
                                $status = $pengembalian->peminjaman->status_peminjaman ?? '-';
                            @endphp

                            @if ($status === 'Dikembalikan')
                                <span class="status-badge status-returned">
                                    <span class="status-dot"></span>
                                    {{ $status }}
                                </span>
                            @elseif ($status === 'Sebagian Dikembalikan')
                                <span class="status-badge status-partial">
                                    <span class="status-dot"></span>
                                    {{ $status }}
                                </span>
                            @else
                                <span class="status-badge status-default">
                                    <span class="status-dot"></span>
                                    {{ $status }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($pengembalian->catatan)
                    <div class="note-divider"></div>
                    <div class="info-label">Catatan Pengembalian</div>
                    <div class="note-text">
                        {{ $pengembalian->catatan }}
                    </div>
                @endif
            </div>
        </div>

        {{-- DAFTAR ASET --}}
        <div class="kmb-card">
            <div class="kmb-card-heading">
                <div>
                    <h3>Daftar Aset yang Dikembalikan</h3>
                    <p>Rincian unit aset beserta kondisi setelah pengembalian.</p>
                </div>
            </div>

            <div class="kmb-card-body">
                <div class="table-wrapper">
                    <table class="detail-table">
                        <thead>
                            <tr>
                                <th width="55">No.</th>
                                <th>Kode Aset</th>
                                <th>Nama Aset</th>
                                <th>Jenis Aset</th>
                                <th>Kondisi</th>
                                <th>Status Aset</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pengembalian->detailPengembalian as $index => $detail)
                                @php
                                    $kondisi = $detail->kondisi;
                                    $statusAset = $detail->aset->status_aset ?? '-';
                                @endphp

                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <span class="kode-badge">{{ $detail->id_aset }}</span>
                                    </td>

                                    <td class="asset-name">
                                        {{ $detail->aset->nama_aset ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $detail->aset->jenis->nama_jenis ?? '-' }}
                                    </td>

                                    <td>
                                        @if ($kondisi === 'Baik')
                                            <span class="status-badge status-returned">
                                                <span class="status-dot"></span>
                                                {{ $kondisi }}
                                            </span>
                                        @else
                                            <span class="status-badge status-cancelled">
                                                <span class="status-dot"></span>
                                                {{ $kondisi }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($statusAset === 'Tersedia')
                                            <span class="status-badge status-returned">
                                                <span class="status-dot"></span>
                                                Tersedia
                                            </span>
                                        @elseif ($statusAset === 'Perlu Perbaikan')
                                            <span class="status-badge status-borrowed">
                                                <span class="status-dot"></span>
                                                Perlu Perbaikan
                                            </span>
                                        @else
                                            <span class="status-badge status-default">
                                                <span class="status-dot"></span>
                                                {{ $statusAset }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        Belum ada detail aset yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="info-box">
                    <span>ⓘ</span>
                    <div>
                        Aset dengan kondisi <strong>Baik</strong> akan memiliki
                        status <strong>Tersedia</strong>. Sementara aset dengan
                        kondisi <strong>Rusak Ringan</strong> atau
                        <strong>Rusak Berat</strong> akan memiliki status
                        <strong>Perlu Perbaikan</strong>.
                    </div>
                </div>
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

.dash.kmb-detail-page {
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

.dash.kmb-detail-page *,
.dash.kmb-detail-page *::before,
.dash.kmb-detail-page *::after {
    box-sizing: border-box;
}

.dash.kmb-detail-page h1,
.dash.kmb-detail-page h3,
.dash.kmb-detail-page p {
    margin: 0;
}

.dash.kmb-detail-page a {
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

.dash.kmb-detail-page .page-top,
.dash.kmb-detail-page .alert-success,
.dash.kmb-detail-page .kmb-card {
    animation: fadeUp .65s ease both;
}

.dash.kmb-detail-page .kmb-card:nth-of-type(2) { animation-delay: .1s; }

/* =====================================================
   HEADER (BANNER HIJAU)
===================================================== */

.dash.kmb-detail-page .page-section {
    width: 100%;
}

.dash.kmb-detail-page .page-top {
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

.dash.kmb-detail-page .page-top::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 350px;
    top: -70px;
    right: 25%;
    background: rgba(255,255,255,.035);
    transform: rotate(35deg);
}

.dash.kmb-detail-page .page-heading {
    position: relative;
    z-index: 2;
    flex: 1;
    min-width: 0;
}

.dash.kmb-detail-page .back-link {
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

.dash.kmb-detail-page .back-link:hover {
    background: #fff;
    color: var(--forest);
    transform: translateX(-3px);
}

.dash.kmb-detail-page .page-eyebrow {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 8px;
    color: #d4ead9;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
}

.dash.kmb-detail-page .live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #a9e8b9;
    animation: softPulse 2s infinite;
}

.dash.kmb-detail-page .page-heading h1 {
    color: #fff;
    font-size: clamp(24px, 3vw, 34px);
    font-weight: 700;
    line-height: 1.3;
    letter-spacing: -.8px;
}

.dash.kmb-detail-page .page-heading p {
    max-width: 520px;
    margin-top: 10px;
    color: #d8e9dd;
    font-size: 13px;
    line-height: 1.8;
}

.dash.kmb-detail-page .page-art {
    position: relative;
    z-index: 1;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 170px;
    height: 150px;
    margin-right: 30px;
}

.dash.kmb-detail-page .art-circle {
    position: absolute;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 50%;
}

.dash.kmb-detail-page .art-circle-one { width: 150px; height: 150px; }

.dash.kmb-detail-page .art-circle-two {
    width: 110px;
    height: 110px;
    border-style: dashed;
    animation: spin 30s linear infinite;
}

.dash.kmb-detail-page .art-icon {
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

.dash.kmb-detail-page .art-icon svg {
    width: 40px;
    height: 40px;
}

/* =====================================================
   NOTIFIKASI BERHASIL
===================================================== */

.dash.kmb-detail-page .alert-success {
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

.dash.kmb-detail-page .alert-icon {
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

.dash.kmb-detail-page .alert-success strong {
    margin-right: 4px;
    color: var(--forest-dark);
}

/* =====================================================
   KARTU & INFORMASI
===================================================== */

.dash.kmb-detail-page .kmb-card {
    overflow: hidden;
    margin-bottom: 20px;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(32, 67, 44, .04);
}

.dash.kmb-detail-page .kmb-card-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 18px 22px;
    border-bottom: 1px solid #edf1ed;
    background: #fbfdfb;
}

.dash.kmb-detail-page .kmb-card-heading h3 {
    color: #34483b;
    font-size: 15px;
    font-weight: 700;
}

.dash.kmb-detail-page .kmb-card-heading p {
    margin-top: 4px;
    color: #929e95;
    font-size: 11px;
    line-height: 1.6;
}

.dash.kmb-detail-page .kmb-card-body {
    padding: 22px;
}

.dash.kmb-detail-page .info-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px 22px;
}

.dash.kmb-detail-page .info-label {
    display: block;
    margin-bottom: 6px;
    color: #829087;
    font-size: 11px;
    font-weight: 600;
}

.dash.kmb-detail-page .info-value {
    color: #526458;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.dash.kmb-detail-page .info-value.strong-value {
    color: #34483b;
    font-weight: 700;
}

.dash.kmb-detail-page .kode-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 8px;
    background: var(--sage);
    color: var(--forest);
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.dash.kmb-detail-page .note-divider {
    height: 1px;
    margin: 18px 0;
    background: #edf1ed;
}

.dash.kmb-detail-page .note-text {
    color: #526458;
    font-size: 12px;
    line-height: 1.65;
    white-space: pre-line;
}

/* =====================================================
   STATUS BADGE & TABEL
===================================================== */

.dash.kmb-detail-page .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.dash.kmb-detail-page .status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.dash.kmb-detail-page .status-returned {
    background: #e9f5ec;
    color: #37835a;
}

.dash.kmb-detail-page .status-partial {
    background: #eaf2fa;
    color: #477ca9;
}

.dash.kmb-detail-page .status-borrowed {
    background: #fbf3e4;
    color: #b27b27;
}

.dash.kmb-detail-page .status-cancelled {
    background: #fbefed;
    color: #bd6259;
}

.dash.kmb-detail-page .status-default {
    background: #f0f3f1;
    color: #829087;
}

.dash.kmb-detail-page .table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e5ede6;
    border-radius: 13px;
}

.dash.kmb-detail-page .detail-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

.dash.kmb-detail-page .detail-table thead {
    background: var(--forest);
}

.dash.kmb-detail-page .detail-table th {
    padding: 12px 15px;
    color: #fff;
    text-align: left;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .3px;
    white-space: nowrap;
}

.dash.kmb-detail-page .detail-table td {
    padding: 13px 15px;
    border-top: 1px solid #edf1ed;
    color: #526458;
    font-size: 12px;
    background: #fff;
    vertical-align: middle;
}

.dash.kmb-detail-page .detail-table tbody tr {
    transition: background .2s ease;
}

.dash.kmb-detail-page .detail-table tbody tr:hover td {
    background: #f4faf5;
}

.dash.kmb-detail-page .asset-name {
    color: #34483b !important;
    font-weight: 700;
}

.dash.kmb-detail-page .empty-state {
    padding: 28px 16px !important;
    text-align: center;
    color: #929e95 !important;
    font-size: 12px;
}

.dash.kmb-detail-page .info-box {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 16px;
    padding: 14px 16px;
    border: 1px solid #d2e9d7;
    border-radius: 13px;
    background: linear-gradient(145deg, #fff 25%, #e9f5ec);
    color: #526458;
    font-size: 12px;
    line-height: 1.65;
}

.dash.kmb-detail-page .info-box > span {
    color: #37835a;
    font-size: 14px;
    line-height: 1.4;
}

.dash.kmb-detail-page .info-box strong {
    color: var(--forest-dark);
}

/* =====================================================
   RESPONSIVE — TABLET & HP
===================================================== */

@media (max-width: 900px) {
    .dash.kmb-detail-page .page-art {
        display: none;
    }

    .dash.kmb-detail-page .info-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 720px) {
    .dash.kmb-detail-page {
        width: calc(100% - 30px);
        padding-top: 20px;
    }

    .dash.kmb-detail-page .page-top {
        min-height: 0;
        padding: 24px 22px;
        border-radius: 20px;
    }

    .dash.kmb-detail-page .page-heading h1 {
        font-size: 25px;
    }

    .dash.kmb-detail-page .page-heading p {
        font-size: 12px;
    }

    .dash.kmb-detail-page .kmb-card-heading,
    .dash.kmb-detail-page .kmb-card-body {
        padding: 18px 16px;
    }

    .dash.kmb-detail-page .kmb-card-heading {
        flex-direction: column;
        align-items: flex-start;
    }
}

@media (max-width: 480px) {
    .dash.kmb-detail-page .info-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 380px) {
    .dash.kmb-detail-page {
        width: calc(100% - 24px);
    }

    .dash.kmb-detail-page .page-top {
        padding: 20px 18px;
    }

    .dash.kmb-detail-page .page-heading h1 {
        font-size: 22px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .dash.kmb-detail-page *,
    .dash.kmb-detail-page *::before,
    .dash.kmb-detail-page *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>
@endpush