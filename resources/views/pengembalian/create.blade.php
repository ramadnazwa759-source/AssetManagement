@extends('layouts.app')

@section('content')

<div class="dash kmb-page">

    <section class="page-section">

        {{-- HEADER --}}
        <div class="page-top">
            <div class="page-heading">
                <a href="{{ route('peminjaman.show', $peminjaman->id_peminjaman) }}" class="back-link">
                    <span aria-hidden="true">←</span> Kembali
                </a>

                <span class="page-eyebrow">
                    <span class="live-dot"></span>
                    TRANSAKSI ASET
                </span>

                <h1>Pengembalian Aset</h1>

                <p>Catat pengembalian unit dari transaksi peminjaman.</p>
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

        {{-- ERROR VALIDASI --}}
        @if ($errors->any())
            <div class="alert-error">
                <strong>Pengembalian belum dapat disimpan.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- INFORMASI PEMINJAMAN --}}
        <div class="kmb-card">
            <div class="kmb-card-heading">
                <div>
                    <h3>Informasi Peminjaman</h3>
                    <p>Detail transaksi peminjaman aset.</p>
                </div>

                @php
                    $statusClass = match ($peminjaman->status_peminjaman) {
                        'Dipinjam' => 'status-borrowed',
                        'Sebagian Dikembalikan' => 'status-partial',
                        'Dikembalikan' => 'status-returned',
                        'Dibatalkan' => 'status-cancelled',
                        default => 'status-default',
                    };
                @endphp

                <span class="status-badge {{ $statusClass }}">
                    <span class="status-dot"></span>
                    {{ $peminjaman->status_peminjaman }}
                </span>
            </div>

            <div class="kmb-card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <span>Kode Peminjaman</span>
                        <div>
                            <span class="kode-badge">{{ $peminjaman->kode_peminjaman }}</span>
                        </div>
                    </div>

                    <div class="info-item">
                        <span>Nama Peminjam</span>
                        <strong class="strong-value">{{ $peminjaman->nama_peminjam }}</strong>
                    </div>

                    <div class="info-item">
                        <span>Tanggal Peminjaman</span>
                        <strong>
                            {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y') }}
                        </strong>
                    </div>

                    <div class="info-item">
                        <span>Rencana Pengembalian</span>
                        <strong>
                            {{ \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian)->format('d/m/Y') }}
                        </strong>
                    </div>

                    <div class="info-item">
                        <span>Tujuan Peminjaman</span>
                        <strong class="normal-value">{{ $peminjaman->tujuan }}</strong>
                    </div>

                    <div class="info-item">
                        <span>Status Peminjaman</span>
                        <div>
                            <span class="status-badge {{ $statusClass }}">
                                <span class="status-dot"></span>
                                {{ $peminjaman->status_peminjaman }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- FORM PENGEMBALIAN --}}
        <form action="{{ route('pengembalian.store', $peminjaman->id_peminjaman) }}"
              method="POST"
              id="formPengembalian">
            @csrf

            {{-- DATA PENGEMBALIAN --}}
            <div class="kmb-card">
                <div class="kmb-card-heading">
                    <div>
                        <h3>Data Pengembalian</h3>
                        <p>Masukkan tanggal dan catatan pengembalian.</p>
                    </div>
                </div>

                <div class="kmb-card-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="tanggal_pengembalian">
                                Tanggal Pengembalian <span class="required">*</span>
                            </label>

                            <input
                                type="date"
                                name="tanggal_pengembalian"
                                id="tanggal_pengembalian"
                                class="kmb-input @error('tanggal_pengembalian') is-invalid @enderror"
                                value="{{ old('tanggal_pengembalian', now()->toDateString()) }}"
                                min="{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('Y-m-d') }}"
                                required
                            >

                            @error('tanggal_pengembalian')
                                <div class="form-error">{{ $message }}</div>
                            @enderror

                            <small class="form-hint">
                                Minimal sesuai tanggal peminjaman.
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="catatan">Catatan Pengembalian</label>

                            <textarea
                                name="catatan"
                                id="catatan"
                                rows="2"
                                class="kmb-input @error('catatan') is-invalid @enderror"
                                placeholder="Masukkan catatan jika diperlukan..."
                            >{{ old('catatan') }}</textarea>

                            @error('catatan')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- DAFTAR UNIT ASET --}}
            <div class="kmb-card">
                <div class="kmb-card-heading">
                    <div>
                        <h3>Daftar Unit Aset</h3>
                        <p>Pilih unit dan tentukan kondisi saat dikembalikan.</p>
                    </div>
                </div>

                <div class="kmb-card-body">
                    <div class="table-info">
                        <div>
                            <strong>{{ $unit->count() }} unit</strong>
                            <span>belum dikembalikan</span>
                        </div>

                        <div class="selection-info">
                            <span id="jumlahDipilih">0</span> unit dipilih
                        </div>
                    </div>

                    <div class="table-wrapper">
                        <table class="asset-table">
                            <thead>
                                <tr>
                                    <th class="text-center" width="54">Pilih</th>
                                    <th width="55">No.</th>
                                    <th>Kode Aset</th>
                                    <th>Nama Aset</th>
                                    <th>Jenis Aset</th>
                                    <th>Kondisi Saat Ini</th>
                                    <th width="180">Kondisi Pengembalian</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($unit as $index => $detailUnit)
                                    @php
                                        $kodeAset = $detailUnit->kode_aset;
                                        $oldCondition = old('unit.' . $kodeAset);
                                        $isChecked = $oldCondition !== null;
                                    @endphp

                                    <tr>
                                        <td class="text-center">
                                            <input
                                                type="checkbox"
                                                class="unit-checkbox"
                                                data-target="kondisi-{{ $index }}"
                                                {{ $isChecked ? 'checked' : '' }}
                                                aria-label="Pilih aset {{ $kodeAset }}"
                                            >
                                        </td>

                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            <span class="kode-badge">
                                                {{ $kodeAset }}
                                            </span>
                                        </td>

                                        <td class="asset-name">
                                            {{ $detailUnit->aset->nama_aset ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $detailUnit->detailPeminjaman->jenis->nama_jenis ?? '-' }}
                                        </td>

                                        <td>
                                            <span class="condition-current">
                                                {{ $detailUnit->aset->kondisi_aset ?? '-' }}
                                            </span>
                                        </td>

                                        <td>
                                            <select
                                                name="unit[{{ $kodeAset }}]"
                                                id="kondisi-{{ $index }}"
                                                class="kmb-select condition-select"
                                                {{ $isChecked ? '' : 'disabled' }}
                                            >
                                                <option value="">Pilih kondisi</option>

                                                <option value="Baik"
                                                    {{ $oldCondition === 'Baik' ? 'selected' : '' }}>
                                                    Baik
                                                </option>

                                                <option value="Rusak Ringan"
                                                    {{ $oldCondition === 'Rusak Ringan' ? 'selected' : '' }}>
                                                    Rusak Ringan
                                                </option>

                                                <option value="Rusak Berat"
                                                    {{ $oldCondition === 'Rusak Berat' ? 'selected' : '' }}>
                                                    Rusak Berat
                                                </option>
                                            </select>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="empty-state">
                                            Tidak ada unit yang dapat dikembalikan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="condition-note">
                        <span>ⓘ</span>
                        <div>
                            <strong>Informasi kondisi aset</strong>
                            <p>
                                Aset dengan kondisi Baik akan berstatus Tersedia.
                                Sementara itu, aset dengan kondisi Rusak Ringan
                                atau Rusak Berat akan berstatus Perlu Perbaikan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ACTION --}}
            <div class="form-actions">
                <a href="{{ route('peminjaman.show', $peminjaman->id_peminjaman) }}"
                   class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-submit">
                    Simpan Pengembalian
                </button>
            </div>
        </form>

    </section>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkboxes = document.querySelectorAll('.unit-checkbox');
        const jumlahDipilih = document.getElementById('jumlahDipilih');
        const form = document.getElementById('formPengembalian');

        function updateSelection() {
            let total = 0;

            checkboxes.forEach(function (checkbox) {
                const select = document.getElementById(checkbox.dataset.target);

                select.disabled = !checkbox.checked;

                if (checkbox.checked) {
                    total++;
                } else {
                    select.value = '';
                }
            });

            jumlahDipilih.textContent = total;
        }

        checkboxes.forEach(function (checkbox) {
            checkbox.addEventListener('change', updateSelection);
        });

        updateSelection();

        form.addEventListener('submit', function (event) {
            const selected = document.querySelectorAll('.unit-checkbox:checked');

            if (selected.length === 0) {
                event.preventDefault();
                alert('Pilih minimal satu unit aset yang akan dikembalikan.');
                return;
            }

            for (const checkbox of selected) {
                const select = document.getElementById(checkbox.dataset.target);

                if (!select.value) {
                    event.preventDefault();
                    alert('Pilih kondisi pengembalian untuk setiap unit yang dipilih.');
                    select.focus();
                    return;
                }
            }
        });
    });
</script>

@endsection

@push('styles')
<style>
/* =====================================================
   GLOBAL (SAMA DENGAN INDEX DATA ASET)
===================================================== */

.dash.kmb-page {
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

.dash.kmb-page *,
.dash.kmb-page *::before,
.dash.kmb-page *::after {
    box-sizing: border-box;
}

.dash.kmb-page h1,
.dash.kmb-page h3,
.dash.kmb-page p {
    margin: 0;
}

.dash.kmb-page a {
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

.dash.kmb-page .page-top,
.dash.kmb-page .kmb-card,
.dash.kmb-page .form-actions {
    animation: fadeUp .65s ease both;
}

.dash.kmb-page .kmb-card:nth-of-type(2) { animation-delay: .08s; }
.dash.kmb-page .kmb-card:nth-of-type(3) { animation-delay: .14s; }
.dash.kmb-page .form-actions { animation-delay: .2s; }

/* =====================================================
   HEADER (BANNER HIJAU)
===================================================== */

.dash.kmb-page .page-section {
    width: 100%;
}

.dash.kmb-page .page-top {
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

.dash.kmb-page .page-top::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 350px;
    top: -70px;
    right: 25%;
    background: rgba(255,255,255,.035);
    transform: rotate(35deg);
}

.dash.kmb-page .page-heading {
    position: relative;
    z-index: 2;
    flex: 1;
    min-width: 0;
}

.dash.kmb-page .back-link {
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

.dash.kmb-page .back-link:hover {
    background: #fff;
    color: var(--forest);
    transform: translateX(-3px);
}

.dash.kmb-page .page-eyebrow {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 8px;
    color: #d4ead9;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
}

.dash.kmb-page .live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #a9e8b9;
    animation: softPulse 2s infinite;
}

.dash.kmb-page .page-heading h1 {
    color: #fff;
    font-size: clamp(24px, 3vw, 34px);
    font-weight: 700;
    line-height: 1.3;
    letter-spacing: -.8px;
}

.dash.kmb-page .page-heading p {
    max-width: 520px;
    margin-top: 10px;
    color: #d8e9dd;
    font-size: 13px;
    line-height: 1.8;
}

.dash.kmb-page .page-art {
    position: relative;
    z-index: 1;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 170px;
    height: 150px;
    margin-right: 30px;
}

.dash.kmb-page .art-circle {
    position: absolute;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 50%;
}

.dash.kmb-page .art-circle-one { width: 150px; height: 150px; }

.dash.kmb-page .art-circle-two {
    width: 110px;
    height: 110px;
    border-style: dashed;
    animation: spin 30s linear infinite;
}

.dash.kmb-page .art-icon {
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

.dash.kmb-page .art-icon svg {
    width: 40px;
    height: 40px;
}

/* =====================================================
   ALERT ERROR
===================================================== */

.dash.kmb-page .alert-error {
    margin-bottom: 18px;
    padding: 13px 18px;
    border: 1px solid #f0d8d5;
    border-radius: 13px;
    background: #fbefed;
    color: #9c4a42;
    font-size: 12px;
    animation: fadeUp .5s ease both;
}

.dash.kmb-page .alert-error ul {
    margin: 8px 0 0;
    padding-left: 20px;
}

/* =====================================================
   KARTU KONTEN
===================================================== */

.dash.kmb-page .kmb-card {
    overflow: hidden;
    margin-bottom: 20px;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(32, 67, 44, .04);
}

.dash.kmb-page .kmb-card-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 18px 22px;
    border-bottom: 1px solid #edf1ed;
    background: #fbfdfb;
}

.dash.kmb-page .kmb-card-heading h3 {
    color: #34483b;
    font-size: 15px;
    font-weight: 700;
}

.dash.kmb-page .kmb-card-heading p {
    margin-top: 4px;
    color: #929e95;
    font-size: 11px;
    line-height: 1.6;
}

.dash.kmb-page .kmb-card-body {
    padding: 22px;
}

/* =====================================================
   INFORMASI PEMINJAMAN & BADGE
===================================================== */

.dash.kmb-page .info-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px 22px;
}

.dash.kmb-page .info-item {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}

.dash.kmb-page .info-item > span {
    color: #829087;
    font-size: 11px;
    font-weight: 600;
}

.dash.kmb-page .info-item strong {
    color: #526458;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.dash.kmb-page .info-item strong.strong-value {
    color: #34483b;
    font-weight: 700;
}

.dash.kmb-page .info-item strong.normal-value {
    font-weight: 400;
}

.dash.kmb-page .kode-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 8px;
    background: var(--sage);
    color: var(--forest);
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.dash.kmb-page .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    width: fit-content;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.dash.kmb-page .status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.dash.kmb-page .status-borrowed {
    background: #fbf3e4;
    color: #b27b27;
}

.dash.kmb-page .status-partial {
    background: #eaf2fa;
    color: #477ca9;
}

.dash.kmb-page .status-returned {
    background: #e9f5ec;
    color: #37835a;
}

.dash.kmb-page .status-cancelled {
    background: #fbefed;
    color: #bd6259;
}

.dash.kmb-page .status-default {
    background: #f0f3f1;
    color: #829087;
}

/* =====================================================
   FORM DATA PENGEMBALIAN
===================================================== */

.dash.kmb-page .form-grid {
    display: grid;
    grid-template-columns: minmax(0, .85fr) minmax(0, 1.15fr);
    gap: 18px 22px;
}

.dash.kmb-page .form-group {
    min-width: 0;
}

.dash.kmb-page .form-group label {
    display: block;
    margin-bottom: 7px;
    color: #34483b;
    font-size: 12px;
    font-weight: 600;
}

.dash.kmb-page .required {
    color: #bd6259;
}

.dash.kmb-page .kmb-input,
.dash.kmb-page .kmb-select {
    display: block;
    width: 100%;
    min-width: 0;
    padding: 0 13px;
    border: 1px solid #dce9df;
    border-radius: 11px;
    background: #fbfdfb;
    color: var(--ink);
    font-family: inherit;
    font-size: 12px;
    outline: none;
    transition: .25s ease;
}

.dash.kmb-page input.kmb-input,
.dash.kmb-page .kmb-select {
    height: 42px;
}

.dash.kmb-page textarea.kmb-input {
    min-height: 76px;
    padding: 10px 13px;
    resize: vertical;
    line-height: 1.6;
}

.dash.kmb-page .kmb-input:focus,
.dash.kmb-page .kmb-select:focus {
    border-color: #6aa583;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(56, 128, 88, .12);
}

.dash.kmb-page .form-hint {
    display: block;
    margin-top: 6px;
    color: #929e95;
    font-size: 11px;
}

.dash.kmb-page .form-error {
    margin-top: 6px;
    color: #bd6259;
    font-size: 11px;
    font-weight: 500;
}

/* =====================================================
   TABEL DAFTAR UNIT ASET
===================================================== */

.dash.kmb-page .table-info {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 14px;
    font-size: 12px;
}

.dash.kmb-page .table-info strong {
    color: #37835a;
    font-weight: 700;
}

.dash.kmb-page .table-info > div:first-child span {
    color: #68776d;
    margin-left: 3px;
}

.dash.kmb-page .selection-info {
    padding: 5px 12px;
    border-radius: 20px;
    background: var(--sage);
    color: var(--forest);
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.dash.kmb-page .selection-info span {
    font-weight: 700;
}

.dash.kmb-page .table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e5ede6;
    border-radius: 13px;
}

.dash.kmb-page .asset-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 790px;
    margin: 0;
}

.dash.kmb-page .asset-table thead {
    background: var(--forest);
}

.dash.kmb-page .asset-table thead th {
    padding: 13px 14px;
    color: #fff;
    text-align: left;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .3px;
    white-space: nowrap;
}

.dash.kmb-page .asset-table thead th.text-center,
.dash.kmb-page .asset-table tbody td.text-center {
    text-align: center;
}

.dash.kmb-page .asset-table tbody td {
    padding: 13px 14px;
    border-top: 1px solid #edf1ed;
    color: #526458;
    font-size: 12px;
    background: #fff;
    vertical-align: middle;
}

.dash.kmb-page .asset-table tbody tr {
    transition: background .2s ease;
}

.dash.kmb-page .asset-table tbody tr:hover td {
    background: #f4faf5;
}

.dash.kmb-page .asset-name {
    color: #34483b !important;
    font-weight: 700;
}

.dash.kmb-page .condition-current {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    background: #f2f5f3;
    color: #526458;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.dash.kmb-page .condition-select {
    height: 36px;
    min-width: 145px;
    padding: 0 10px;
    font-size: 11px;
    background: #fff;
}

.dash.kmb-page .condition-select:disabled {
    background: #f4f7f5;
    color: #9aa79f;
    border-color: #e4ebe6;
    cursor: not-allowed;
}

.dash.kmb-page .unit-checkbox {
    width: 16px;
    height: 16px;
    margin: 0;
    cursor: pointer;
    accent-color: var(--forest);
    vertical-align: middle;
}

.dash.kmb-page .empty-state {
    padding: 28px 16px !important;
    text-align: center;
    color: #929e95 !important;
    font-size: 12px;
}

/* =====================================================
   CATATAN KONDISI & TOMBOL AKSI
===================================================== */

.dash.kmb-page .condition-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 16px;
    padding: 14px 16px;
    border: 1px solid #d2e9d7;
    border-radius: 13px;
    background: linear-gradient(145deg, #fff 25%, #e9f5ec);
    color: #526458;
}

.dash.kmb-page .condition-note > span {
    color: #37835a;
    font-size: 14px;
    line-height: 1.4;
}

.dash.kmb-page .condition-note strong {
    display: block;
    margin-bottom: 3px;
    color: var(--forest-dark);
    font-size: 12px;
    font-weight: 700;
}

.dash.kmb-page .condition-note p {
    margin: 0;
    color: #68776d;
    font-size: 11px;
    line-height: 1.6;
}

.dash.kmb-page .form-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 22px;
}

.btn-cancel,
.btn-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 130px;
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

.btn-cancel {
    border: 1px solid #dce9df;
    background: #fff;
    color: #526458;
}

.btn-cancel:hover {
    background: var(--sage);
    border-color: #b9d6c0;
    color: var(--forest);
}

.btn-submit {
    border: none;
    background: var(--forest);
    color: #fff;
}

.btn-submit:hover {
    background: var(--forest-dark);
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(36, 91, 69, .22);
}

/* =====================================================
   RESPONSIVE — TABLET & HP
===================================================== */

@media (max-width: 900px) {
    .dash.kmb-page .page-art {
        display: none;
    }

    .dash.kmb-page .info-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 720px) {
    .dash.kmb-page {
        width: calc(100% - 30px);
        padding-top: 20px;
    }

    .dash.kmb-page .page-top {
        min-height: 0;
        padding: 24px 22px;
        border-radius: 20px;
    }

    .dash.kmb-page .page-heading h1 {
        font-size: 25px;
    }

    .dash.kmb-page .page-heading p {
        font-size: 12px;
    }

    .dash.kmb-page .kmb-card-heading,
    .dash.kmb-page .kmb-card-body {
        padding: 18px 16px;
    }

    .dash.kmb-page .kmb-card-heading {
        flex-direction: column;
        align-items: flex-start;
    }

    .dash.kmb-page .form-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .dash.kmb-page .form-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .dash.kmb-page .btn-cancel,
    .dash.kmb-page .btn-submit {
        width: 100%;
    }
}

@media (max-width: 480px) {
    .dash.kmb-page .info-grid {
        grid-template-columns: 1fr;
        gap: 14px;
    }
}

@media (max-width: 380px) {
    .dash.kmb-page {
        width: calc(100% - 24px);
    }

    .dash.kmb-page .page-top {
        padding: 20px 18px;
    }

    .dash.kmb-page .page-heading h1 {
        font-size: 22px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .dash.kmb-page *,
    .dash.kmb-page *::before,
    .dash.kmb-page *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>
@endpush