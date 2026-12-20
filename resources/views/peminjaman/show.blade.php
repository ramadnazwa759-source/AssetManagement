@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')

<div class="dash dtl-page">

    <section class="page-section">

        {{-- HEADER --}}
        <div class="page-top">
            <div class="page-heading">
                <a href="{{ route('peminjaman.index') }}" class="back-link">
                    <span aria-hidden="true">←</span> Kembali
                </a>

                <span class="page-eyebrow">
                    <span class="live-dot"></span>
                    TRANSAKSI ASET
                </span>

                <h1>Detail Peminjaman</h1>

                <p>Informasi transaksi peminjaman aset.</p>
            </div>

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
        </div>

        {{-- INFORMASI TRANSAKSI --}}
        <div class="dtl-card">
            <div class="dtl-card-heading">
                <h3>Informasi Transaksi</h3>

                @if ($peminjaman->status_peminjaman === 'Dipinjam')
                    <span class="status-badge status-borrowed">
                        <span class="status-dot"></span>
                        Dipinjam
                    </span>
                @elseif ($peminjaman->status_peminjaman === 'Dikembalikan')
                    <span class="status-badge status-returned">
                        <span class="status-dot"></span>
                        Dikembalikan
                    </span>
                @elseif ($peminjaman->status_peminjaman === 'Dibatalkan')
                    <span class="status-badge status-cancelled">
                        <span class="status-dot"></span>
                        Dibatalkan
                    </span>
                @elseif ($peminjaman->status_peminjaman === 'Sebagian Dikembalikan')
                    <span class="status-badge status-partial">
                        <span class="status-dot"></span>
                        Sebagian Dikembalikan
                    </span>
                @endif
            </div>

            <div class="dtl-card-body">
                <div class="info-grid">
                    <div>
                        <span class="info-label">Kode Peminjaman</span>
                        <div class="info-value">
                            <span class="kode-badge">{{ $peminjaman->kode_peminjaman }}</span>
                        </div>
                    </div>

                    <div>
                        <span class="info-label">Nama Peminjam</span>
                        <div class="info-value strong-value">{{ $peminjaman->nama_peminjam }}</div>
                    </div>

                    <div>
                        <span class="info-label">Tanggal Peminjaman</span>
                        <div class="info-value">
                            {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y') }}
                        </div>
                    </div>

                    <div>
                        <span class="info-label">Rencana Pengembalian</span>
                        <div class="info-value">
                            {{ \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian)->format('d/m/Y') }}
                        </div>
                    </div>

                    <div>
                        <span class="info-label">Tujuan Peminjaman</span>
                        <div class="info-value normal">{{ $peminjaman->tujuan }}</div>
                    </div>

                    <div>
                        <span class="info-label">Catatan</span>
                        <div class="info-value normal">{{ $peminjaman->catatan ?: '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RINGKASAN --}}
        <div class="dtl-card">
            <div class="dtl-card-heading">
                <h3>Ringkasan Peminjaman</h3>
                <p>Rekapitulasi jenis dan jumlah unit aset pada transaksi ini.</p>
            </div>

            <div class="dtl-card-body">
                <div class="summary-grid">
                    <div class="summary-item">
                        <span>Jenis Aset</span>
                        <strong>{{ $peminjaman->detailPeminjaman->count() }} jenis</strong>
                    </div>

                    <div class="summary-item">
                        <span>Total Unit Dipinjam</span>
                        <strong>{{ $peminjaman->detailPeminjaman->sum('jumlah_pinjam') }} unit</strong>
                    </div>

                    <div class="summary-item">
                        <span>Total Unit Dikembalikan</span>
                        <strong>{{ $peminjaman->detailPeminjaman->sum('jumlah_dikembalikan') }} unit</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- DETAIL ASET --}}
        <div class="dtl-card">
            <div class="dtl-card-heading">
                <h3>Detail Aset yang Dipinjam</h3>
                <p>Rincian unit aset, kondisi, dan status pengembalian per jenis aset.</p>
            </div>

            <div class="dtl-card-body">
                @forelse ($peminjaman->detailPeminjaman as $index => $detail)
                    <div class="asset-section">
                        <div class="asset-title">
                            {{ $index + 1 }}. {{ $detail->jenis->nama_jenis ?? 'Jenis aset tidak ditemukan' }}
                        </div>

                        <div class="asset-subtitle">
                            Dipinjam: <strong>{{ $detail->jumlah_pinjam }} unit</strong>
                            <span class="sep">|</span>
                            Dikembalikan: <strong>{{ $detail->jumlah_dikembalikan }} unit</strong>
                        </div>

                        <div class="table-wrapper">
                            <table class="detail-table">
                                <thead>
                                    <tr>
                                        <th width="60">No.</th>
                                        <th>Kode Aset</th>
                                        <th>Kondisi</th>
                                        <th>Status Unit</th>
                                        <th>Tanggal Dikembalikan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($detail->detailUnit as $unitIndex => $unit)
                                        <tr>
                                            <td>{{ $unitIndex + 1 }}</td>
                                            <td><span class="kode-badge">{{ $unit->kode_aset }}</span></td>
                                            <td>{{ $unit->aset->kondisi_aset ?? '-' }}</td>
                                            <td>
                                                @if ($unit->status_unit === 'Dipinjam')
                                                    <span class="status-badge status-borrowed">
                                                        <span class="status-dot"></span>
                                                        Dipinjam
                                                    </span>
                                                @elseif ($unit->status_unit === 'Dikembalikan')
                                                    <span class="status-badge status-returned">
                                                        <span class="status-dot"></span>
                                                        Dikembalikan
                                                    </span>
                                                @elseif ($unit->status_unit === 'Dibatalkan')
                                                    <span class="status-badge status-cancelled">
                                                        <span class="status-dot"></span>
                                                        Dibatalkan
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="date-cell">
                                                {{ $unit->tanggal_dikembalikan
                                                    ? \Carbon\Carbon::parse($unit->tanggal_dikembalikan)->format('d/m/Y')
                                                    : '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="empty-state">
                                                Belum ada unit aset yang tercatat.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        Belum ada detail aset pada transaksi ini.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- PEMBATALAN --}}
        @if ($peminjaman->status_peminjaman === 'Dipinjam')
            <div class="dtl-card cancel-card">
                <div class="dtl-card-heading">
                    <div>
                        <h3>Pembatalan Peminjaman</h3>
                        <p class="cancel-description">
                            Pembatalan berlaku untuk seluruh transaksi peminjaman beserta unit aset yang tercatat di dalamnya.
                        </p>
                    </div>

                    <button type="button" class="btn-cancel" onclick="openCancelModal()">
                        Batalkan Peminjaman
                    </button>
                </div>
            </div>
        @elseif ($peminjaman->status_peminjaman === 'Dibatalkan')
            <div class="dtl-card cancel-card">
                <div class="dtl-card-heading">
                    <h3>Informasi Pembatalan</h3>
                    <span class="status-badge status-cancelled">
                        <span class="status-dot"></span>
                        Dibatalkan
                    </span>
                </div>

                <div class="dtl-card-body">
                    <span class="info-label">Alasan Pembatalan</span>
                    <div class="note-box">
                        {{ $peminjaman->catatan ?: 'Tidak ada alasan pembatalan yang tercatat.' }}
                    </div>
                </div>
            </div>
        @endif

    </section>

</div>

{{-- Modal Konfirmasi Pembatalan --}}
@if ($peminjaman->status_peminjaman === 'Dipinjam')
    <div class="modal-overlay" id="cancelModal">
        <div class="modal-box">
            <h3>Konfirmasi Pembatalan</h3>

            <p class="modal-description">
                Apakah kamu yakin ingin membatalkan seluruh transaksi peminjaman
                <strong>{{ $peminjaman->kode_peminjaman }}</strong>?
                Seluruh unit aset dalam transaksi ini akan diproses sebagai batal.
            </p>

            <form
                action="{{ route('peminjaman.batal', $peminjaman->id_peminjaman) }}"
                method="POST"
            >
                @csrf

                <label for="catatan" class="form-label">
                    Alasan Pembatalan <span class="req-star">*</span>
                </label>

                <textarea
                    name="catatan"
                    id="catatan"
                    class="form-textarea"
                    maxlength="1000"
                    required
                    placeholder="Tuliskan alasan pembatalan..."
                >{{ old('catatan') }}</textarea>

                @error('catatan')
                    <div class="form-error">{{ $message }}</div>
                @enderror

                <div class="modal-actions">
                    <button type="button" class="btn-close-modal" onclick="closeCancelModal()">
                        Kembali
                    </button>

                    <button type="submit" class="btn-confirm">
                        Ya, Batalkan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

<script>
    function openCancelModal() {
        document.getElementById('cancelModal').classList.add('show');
    }

    function closeCancelModal() {
        document.getElementById('cancelModal').classList.remove('show');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('cancelModal');

        if (modal) {
            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeCancelModal();
                }
            });

            @if ($errors->has('catatan'))
                openCancelModal();
            @endif
        }
    });
</script>

@endsection

@push('styles')
<style>
/* =====================================================
   GLOBAL (SAMA DENGAN INDEX DATA ASET)
===================================================== */

.dash.dtl-page {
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

.dash.dtl-page *,
.dash.dtl-page *::before,
.dash.dtl-page *::after {
    box-sizing: border-box;
}

.dash.dtl-page h1,
.dash.dtl-page h3,
.dash.dtl-page p {
    margin: 0;
}

.dash.dtl-page a {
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

.dash.dtl-page .page-top,
.dash.dtl-page .dtl-card {
    animation: fadeUp .65s ease both;
}

.dash.dtl-page .dtl-card:nth-of-type(2) { animation-delay: .08s; }
.dash.dtl-page .dtl-card:nth-of-type(3) { animation-delay: .14s; }
.dash.dtl-page .dtl-card:nth-of-type(4) { animation-delay: .2s; }

/* =====================================================
   HEADER (BANNER HIJAU)
===================================================== */

.dash.dtl-page .page-section {
    width: 100%;
}

.dash.dtl-page .page-top {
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

.dash.dtl-page .page-top::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 350px;
    top: -70px;
    right: 25%;
    background: rgba(255,255,255,.035);
    transform: rotate(35deg);
}

.dash.dtl-page .page-heading {
    position: relative;
    z-index: 2;
    flex: 1;
    min-width: 0;
}

.dash.dtl-page .back-link {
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

.dash.dtl-page .back-link:hover {
    background: #fff;
    color: var(--forest);
    transform: translateX(-3px);
}

.dash.dtl-page .page-eyebrow {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 8px;
    color: #d4ead9;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
}

.dash.dtl-page .live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #a9e8b9;
    animation: softPulse 2s infinite;
}

.dash.dtl-page .page-heading h1 {
    color: #fff;
    font-size: clamp(24px, 3vw, 34px);
    font-weight: 700;
    line-height: 1.3;
    letter-spacing: -.8px;
}

.dash.dtl-page .page-heading p {
    max-width: 520px;
    margin-top: 10px;
    color: #d8e9dd;
    font-size: 13px;
    line-height: 1.8;
}

.dash.dtl-page .page-art {
    position: relative;
    z-index: 1;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 170px;
    height: 150px;
    margin-right: 30px;
}

.dash.dtl-page .art-circle {
    position: absolute;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 50%;
}

.dash.dtl-page .art-circle-one { width: 150px; height: 150px; }

.dash.dtl-page .art-circle-two {
    width: 110px;
    height: 110px;
    border-style: dashed;
    animation: spin 30s linear infinite;
}

.dash.dtl-page .art-icon {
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

.dash.dtl-page .art-icon svg {
    width: 40px;
    height: 40px;
}

/* =====================================================
   KARTU KONTEN
===================================================== */

.dash.dtl-page .dtl-card {
    overflow: hidden;
    margin-bottom: 20px;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(32, 67, 44, .04);
}

.dash.dtl-page .dtl-card-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 18px 22px;
    border-bottom: 1px solid #edf1ed;
    background: #fbfdfb;
}

.dash.dtl-page .dtl-card-heading h3 {
    color: #34483b;
    font-size: 15px;
    font-weight: 700;
}

.dash.dtl-page .dtl-card-heading p {
    margin-top: 4px;
    color: #929e95;
    font-size: 11px;
    line-height: 1.6;
}

.dash.dtl-page .dtl-card-body {
    padding: 22px;
}

/* =====================================================
   INFORMASI TRANSAKSI
===================================================== */

.dash.dtl-page .info-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px 22px;
}

.dash.dtl-page .info-label {
    display: block;
    margin-bottom: 6px;
    color: #829087;
    font-size: 11px;
    font-weight: 600;
}

.dash.dtl-page .info-value {
    color: #526458;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.55;
    overflow-wrap: anywhere;
}

.dash.dtl-page .info-value.strong-value {
    color: #34483b;
    font-weight: 700;
}

.dash.dtl-page .info-value.normal {
    font-weight: 400;
}

.dash.dtl-page .kode-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 8px;
    background: var(--sage);
    color: var(--forest);
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

/* =====================================================
   STATUS BADGE
===================================================== */

.dash.dtl-page .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.dash.dtl-page .status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.dash.dtl-page .status-borrowed {
    background: #fbf3e4;
    color: #b27b27;
}

.dash.dtl-page .status-partial {
    background: #eaf2fa;
    color: #477ca9;
}

.dash.dtl-page .status-returned {
    background: #e9f5ec;
    color: #37835a;
}

.dash.dtl-page .status-cancelled {
    background: #fbefed;
    color: #bd6259;
}

/* =====================================================
   RINGKASAN
===================================================== */

.dash.dtl-page .summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

.dash.dtl-page .summary-item {
    position: relative;
    overflow: hidden;
    padding: 16px 18px;
    border: 1px solid #d2e9d7;
    border-radius: 14px;
    background: linear-gradient(145deg, #fff 25%, #e9f5ec);
    box-shadow: 0 3px 12px rgba(36, 75, 49, .04);
}

.dash.dtl-page .summary-item span {
    display: block;
    margin-bottom: 6px;
    color: #68776d;
    font-size: 11px;
    font-weight: 600;
}

.dash.dtl-page .summary-item strong {
    color: #37835a;
    font-size: 20px;
    font-weight: 700;
    letter-spacing: -.4px;
}

/* =====================================================
   DETAIL ASET & TABEL
===================================================== */

.dash.dtl-page .asset-section + .asset-section {
    margin-top: 22px;
    padding-top: 20px;
    border-top: 1px solid #edf1ed;
}

.dash.dtl-page .asset-title {
    display: inline-flex;
    align-items: center;
    padding: 6px 12px;
    margin-bottom: 8px;
    border-radius: 9px;
    background: var(--sage);
    color: var(--forest-dark);
    font-size: 13px;
    font-weight: 700;
}

.dash.dtl-page .asset-subtitle {
    margin-bottom: 12px;
    color: #68776d;
    font-size: 12px;
}

.dash.dtl-page .asset-subtitle strong {
    color: #34483b;
}

.dash.dtl-page .asset-subtitle .sep {
    margin: 0 8px;
    color: #c5d2c9;
}

.dash.dtl-page .table-wrapper {
    display: block;
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
    border: 1px solid #e5ede6;
    border-radius: 13px;
}

.dash.dtl-page .detail-table {
    width: 100%;
    min-width: 580px;
    border-collapse: collapse;
    table-layout: auto;
}

.dash.dtl-page .detail-table thead {
    background: var(--forest);
}

.dash.dtl-page .detail-table th {
    padding: 12px 15px;
    color: #fff;
    text-align: left;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .3px;
    white-space: nowrap;
}

.dash.dtl-page .detail-table td {
    padding: 13px 15px;
    border-top: 1px solid #edf1ed;
    color: #526458;
    font-size: 12px;
    background: #fff;
    vertical-align: middle;
}

.dash.dtl-page .detail-table tbody tr {
    transition: background .2s ease;
}

.dash.dtl-page .detail-table tbody tr:hover td {
    background: #f4faf5;
}

.dash.dtl-page .date-cell {
    white-space: nowrap;
    font-size: 11px;
}

.dash.dtl-page .empty-state {
    padding: 28px 16px;
    text-align: center;
    color: #929e95;
    font-size: 12px;
}

/* =====================================================
   KARTU PEMBATALAN
===================================================== */

.dash.dtl-page .cancel-card {
    border-color: #f0d8d5;
    background: #fffafa;
}

.dash.dtl-page .cancel-card .dtl-card-heading {
    background: #fdf6f5;
    border-bottom-color: #f4e2e2;
}

.dash.dtl-page .cancel-card .dtl-card-heading h3 {
    color: #9c4a42;
}

.dash.dtl-page .cancel-description {
    margin-top: 4px !important;
    color: #8b6666 !important;
    font-size: 11px !important;
    line-height: 1.6 !important;
}

.dash.dtl-page .btn-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 38px;
    padding: 0 16px;
    border: 1px solid #e7bab5;
    border-radius: 11px;
    background: #fbefed;
    color: #bd6259;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    cursor: pointer;
    transition: .25s ease;
}

.dash.dtl-page .btn-cancel:hover {
    background: #bd6259;
    border-color: #bd6259;
    color: #fff;
}

.dash.dtl-page .note-box {
    padding: 13px 15px;
    border: 1px solid #f0d8d5;
    border-radius: 12px;
    background: #fff;
    color: #526458;
    font-size: 12px;
    line-height: 1.65;
    white-space: pre-line;
}

/* =====================================================
   MODAL PEMBATALAN
===================================================== */

.modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 16px;
    overflow-y: auto;
    background: rgba(25, 45, 35, .48);
    backdrop-filter: blur(3px);
}

.modal-overlay.show {
    display: flex;
}

.modal-box {
    width: 100%;
    max-width: 430px;
    max-height: calc(100vh - 32px);
    overflow-y: auto;
    margin: auto;
    padding: 22px;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    color: #23352c;
    font-family: 'Poppins', 'Segoe UI', sans-serif;
    box-shadow: 0 16px 38px rgba(25, 45, 35, .18);
    animation: fadeUp .25s ease both;
}

.modal-box h3 {
    margin: 0 0 7px;
    color: #34483b;
    font-size: 16px;
    font-weight: 700;
}

.modal-description {
    margin: 0 0 16px;
    color: #68776d;
    font-size: 12px;
    line-height: 1.65;
}

.form-label {
    display: block;
    margin-bottom: 7px;
    color: #34483b;
    font-size: 12px;
    font-weight: 600;
}

.req-star {
    color: #bd6259;
}

.form-textarea {
    width: 100%;
    min-height: 90px;
    padding: 11px 13px;
    border: 1px solid #dce9df;
    border-radius: 11px;
    background: #fbfdfb;
    color: #23352c;
    font-family: inherit;
    font-size: 12px;
    line-height: 1.6;
    resize: vertical;
    outline: none;
    box-sizing: border-box;
    transition: .25s ease;
}

.form-textarea:focus {
    border-color: #6aa583;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(56, 128, 88, .12);
}

.form-error {
    margin-top: 6px;
    color: #bd6259;
    font-size: 11px;
    font-weight: 500;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 18px;
}

.btn-close-modal,
.btn-confirm {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 38px;
    padding: 0 16px;
    border-radius: 11px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s ease;
}

.btn-close-modal {
    border: 1px solid #dce9df;
    background: #fff;
    color: #526458;
}

.btn-close-modal:hover {
    background: #e9f2eb;
    color: #245b45;
}

.btn-confirm {
    border: none;
    background: #bd6259;
    color: #fff;
}

.btn-confirm:hover {
    background: #9f4c44;
}

/* =====================================================
   RESPONSIVE — TABLET & HP
===================================================== */

@media (max-width: 900px) {
    .dash.dtl-page .page-art {
        display: none;
    }

    .dash.dtl-page .info-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 720px) {
    .dash.dtl-page {
        width: calc(100% - 30px);
        padding-top: 20px;
    }

    .dash.dtl-page .page-top {
        min-height: 0;
        padding: 24px 22px;
        border-radius: 20px;
    }

    .dash.dtl-page .page-heading h1 {
        font-size: 25px;
    }

    .dash.dtl-page .page-heading p {
        font-size: 12px;
    }

    .dash.dtl-page .dtl-card-heading,
    .dash.dtl-page .dtl-card-body {
        padding: 18px 16px;
    }

    .dash.dtl-page .dtl-card-heading {
        flex-direction: column;
        align-items: flex-start;
    }

    .dash.dtl-page .summary-grid {
        grid-template-columns: 1fr;
    }

    .dash.dtl-page .btn-cancel {
        width: 100%;
    }
}

@media (max-width: 480px) {
    .dash.dtl-page .info-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 380px) {
    .dash.dtl-page {
        width: calc(100% - 24px);
    }

    .dash.dtl-page .page-top {
        padding: 20px 18px;
    }

    .dash.dtl-page .page-heading h1 {
        font-size: 22px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .dash.dtl-page *,
    .dash.dtl-page *::before,
    .dash.dtl-page *::after,
    .modal-overlay,
    .modal-box {
        animation: none !important;
        transition: none !important;
    }
}
</style>
@endpush