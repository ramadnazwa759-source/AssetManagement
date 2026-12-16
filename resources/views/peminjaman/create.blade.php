@extends('layouts.app')

@section('content')

<div class="dash pjm-page">

    <section class="page-section">

        {{-- HEADER --}}
        <div class="page-top">
            <div class="page-heading">
                <a href="{{ route('peminjaman.index') }}" class="back-link">
                    <span aria-hidden="true">←</span> Kembali
                </a>

                <span class="page-eyebrow">
                    <span class="live-dot"></span>
                    PENGELOLAAN ASET
                </span>

                <h1>Tambah Peminjaman</h1>

                <p>Lengkapi informasi untuk mencatat transaksi peminjaman aset.</p>
            </div>

            <div class="page-art" aria-hidden="true">
                <div class="art-circle art-circle-one"></div>
                <div class="art-circle art-circle-two"></div>
                <div class="art-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <path d="M12 8v8M8 12h8"/>
                    </svg>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert-error">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf

            {{-- INFORMASI PEMINJAM --}}
            <section class="pjm-card">
                <div class="pjm-card-heading">
                    <h3>Informasi Peminjam</h3>
                    <p>Masukkan informasi pihak yang melakukan peminjaman.</p>
                </div>

                <div class="pjm-card-body">
                    <div class="pjm-grid">
                        <div class="pjm-field full">
                            <label class="pjm-label" for="nama_peminjam">
                                Nama Peminjam <span class="pjm-required">*</span>
                            </label>
                            <input
                                type="text"
                                id="nama_peminjam"
                                name="nama_peminjam"
                                class="pjm-input"
                                value="{{ old('nama_peminjam') }}"
                                maxlength="100"
                                placeholder="Masukkan nama peminjam"
                                required
                            >
                            @error('nama_peminjam')
                                <span class="pjm-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="pjm-field">
                            <label class="pjm-label" for="tanggal_pinjam">
                                Tanggal Peminjaman <span class="pjm-required">*</span>
                            </label>
                            <input
                                type="date"
                                id="tanggal_pinjam"
                                name="tanggal_pinjam"
                                class="pjm-input"
                                value="{{ old('tanggal_pinjam') }}"
                                required
                            >
                            @error('tanggal_pinjam')
                                <span class="pjm-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="pjm-field">
                            <label class="pjm-label" for="tanggal_pengembalian">
                                Rencana Pengembalian <span class="pjm-required">*</span>
                            </label>
                            <input
                                type="date"
                                id="tanggal_pengembalian"
                                name="tanggal_pengembalian"
                                class="pjm-input"
                                value="{{ old('tanggal_pengembalian') }}"
                                required
                            >
                            @error('tanggal_pengembalian')
                                <span class="pjm-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="pjm-field full">
                            <label class="pjm-label" for="tujuan">
                                Tujuan Peminjaman <span class="pjm-required">*</span>
                            </label>
                            <textarea
                                id="tujuan"
                                name="tujuan"
                                class="pjm-input"
                                maxlength="255"
                                placeholder="Tuliskan tujuan penggunaan aset"
                                required
                            >{{ old('tujuan') }}</textarea>
                            @error('tujuan')
                                <span class="pjm-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="pjm-field full">
                            <label class="pjm-label" for="catatan">
                                Keterangan / Catatan
                            </label>
                            <textarea
                                id="catatan"
                                name="catatan"
                                class="pjm-input"
                                maxlength="1000"
                                placeholder="Tambahkan keterangan jika diperlukan"
                            >{{ old('catatan') }}</textarea>
                            <span class="pjm-hint">Opsional, maksimal 1.000 karakter.</span>
                            @error('catatan')
                                <span class="pjm-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </section>

            {{-- DETAIL ASET --}}
            <section class="pjm-card">
                <div class="pjm-card-heading">
                    <h3>Detail Aset yang Dipinjam</h3>
                    <p>Ketik untuk mencari jenis aset, pilih dari hasil yang muncul, lalu atur jumlah unit.</p>
                </div>

                <div class="pjm-card-body">
                    @php
                        $oldDetails = old('detail', [
                            ['id_jenis' => '', 'jumlah_pinjam' => 1]
                        ]);

                        $jenisList = $jenisAset->map(function ($j) {
                            return [
                                'id' => (string) $j->id_jenis,
                                'nama' => (string) $j->nama_jenis,
                                'stok' => (int) $j->stok_tersedia,
                            ];
                        })->values();
                    @endphp

                    <div id="asset-list" class="asset-list">
                        @foreach ($oldDetails as $index => $oldDetail)
                            @php
                                $selectedId = (string) ($oldDetail['id_jenis'] ?? '');
                                $matched = $jenisList->firstWhere('id', $selectedId);
                                $initialLabel = $matched
                                    ? $matched['nama'] . ' (' . $matched['stok'] . ' tersedia)'
                                    : '';
                            @endphp

                            <div class="asset-row">
                                <div class="asset-field asset-search-wrap">
                                    <label class="pjm-label">
                                        Jenis Aset <span class="pjm-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        class="pjm-input jenis-search"
                                        value="{{ $initialLabel }}"
                                        placeholder="Ketik nama jenis aset..."
                                        autocomplete="off"
                                    >

                                    <input
                                        type="hidden"
                                        name="detail[{{ $index }}][id_jenis]"
                                        class="jenis-id-input"
                                        value="{{ $selectedId }}"
                                        required
                                    >

                                    <div class="jenis-dropdown" role="listbox"></div>
                                </div>

                                <div class="asset-field">
                                    <label class="pjm-label">
                                        Jumlah Unit <span class="pjm-required">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        name="detail[{{ $index }}][jumlah_pinjam]"
                                        class="pjm-input jumlah-input"
                                        min="1"
                                        step="1"
                                        value="{{ $oldDetail['jumlah_pinjam'] ?? 1 }}"
                                        required
                                    >

                                    <span class="asset-stock">Pilih jenis aset terlebih dahulu.</span>
                                </div>

                                <div class="asset-action-col">
                                    <span class="pjm-label pjm-label-spacer" aria-hidden="true">&nbsp;</span>
                                    <button
                                        type="button"
                                        class="asset-remove"
                                        title="Hapus jenis aset"
                                        aria-label="Hapus jenis aset"
                                    >×</button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" id="add-asset" class="asset-add">
                        <span>＋</span> Tambah Jenis Aset
                    </button>

                    @error('detail')
                        <span class="pjm-error">{{ $message }}</span>
                    @enderror

                    <div class="pjm-info">
                        <span>ⓘ</span>
                        <div>
                            Unit aset akan dipilih otomatis oleh sistem berdasarkan
                            kondisi <strong>Baik</strong> dan status <strong>Tersedia</strong>.
                            Pastikan jumlah yang dimasukkan sesuai dengan stok yang tersedia.
                            Sistem akan memeriksa kembali ketersediaan saat transaksi disimpan.
                        </div>
                    </div>
                </div>
            </section>

            <div class="pjm-actions">
                <a href="{{ route('peminjaman.index') }}" class="pjm-btn pjm-btn-cancel">
                    Batal
                </a>

                <button type="submit" class="pjm-btn pjm-btn-submit">
                    Simpan Peminjaman
                </button>
            </div>
        </form>

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const jenisData = @json($jenisList);
    const list = document.getElementById('asset-list');
    const addButton = document.getElementById('add-asset');

    let nextIndex = {{ count($oldDetails) }};

    function getSelectedIds(excludeRow = null) {
        return Array.from(list.querySelectorAll('.asset-row'))
            .filter(row => row !== excludeRow)
            .map(row => row.querySelector('.jenis-id-input').value)
            .filter(val => val !== '');
    }

    function syncRowState(row) {
        const hiddenInput = row.querySelector('.jenis-id-input');
        const quantity = row.querySelector('.jumlah-input');
        const stockText = row.querySelector('.asset-stock');
        const selectedAsset = jenisData.find(item => item.id === hiddenInput.value);

        if (selectedAsset) {
            const stock = Number(selectedAsset.stok || 0);
            quantity.max = stock > 0 ? stock : 1;
            stockText.textContent = `Stok tersedia: ${stock} unit.`;

            if (Number(quantity.value) > stock) {
                quantity.setCustomValidity(`Jumlah melebihi stok tersedia (${stock} unit).`);
            } else {
                quantity.setCustomValidity('');
            }
        } else {
            quantity.removeAttribute('max');
            quantity.setCustomValidity('');
            stockText.textContent = 'Pilih jenis aset terlebih dahulu.';
        }
    }

    function updateAllRows() {
        const rows = Array.from(list.querySelectorAll('.asset-row'));
        rows.forEach(row => {
            syncRowState(row);
            row.querySelector('.asset-remove').disabled = rows.length === 1;
        });
    }

    function renderDropdown(row, queryText = '') {
        const dropdown = row.querySelector('.jenis-dropdown');
        const searchInput = row.querySelector('.jenis-search');
        const hiddenInput = row.querySelector('.jenis-id-input');
        const takenIds = getSelectedIds(row);
        const q = queryText.trim().toLowerCase();

        const matches = jenisData.filter(item => {
            if (takenIds.includes(item.id)) return false;
            if (!q) return true;
            return item.nama.toLowerCase().includes(q);
        });

        dropdown.innerHTML = '';

        if (matches.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'jenis-option jenis-option-empty';
            empty.textContent = 'Jenis aset tidak ditemukan.';
            dropdown.appendChild(empty);
            dropdown.classList.add('is-open');
            return;
        }

        matches.forEach(item => {
            const opt = document.createElement('div');
            opt.className = 'jenis-option';
            opt.setAttribute('role', 'option');

            const nameSpan = document.createElement('span');
            nameSpan.className = 'jenis-option-name';
            nameSpan.textContent = item.nama;

            const stokSpan = document.createElement('span');
            stokSpan.className = 'jenis-option-stok';
            stokSpan.textContent = `${item.stok} tersedia`;

            opt.append(nameSpan, stokSpan);

            opt.addEventListener('mousedown', function (e) {
                e.preventDefault();
                hiddenInput.value = item.id;
                searchInput.value = `${item.nama} (${item.stok} tersedia)`;
                searchInput.setCustomValidity('');
                dropdown.classList.remove('is-open');
                updateAllRows();
                row.querySelector('.jumlah-input').focus();
            });

            dropdown.appendChild(opt);
        });

        dropdown.classList.add('is-open');
    }

    function closeAllDropdowns(exceptRow = null) {
        list.querySelectorAll('.asset-row').forEach(row => {
            if (row !== exceptRow) {
                row.querySelector('.jenis-dropdown').classList.remove('is-open');
            }
        });
    }

    function bindRowEvents(row) {
        const searchInput = row.querySelector('.jenis-search');
        const hiddenInput = row.querySelector('.jenis-id-input');
        const quantityInput = row.querySelector('.jumlah-input');

        searchInput.addEventListener('focus', function () {
            closeAllDropdowns(row);
            const currentAsset = jenisData.find(i => i.id === hiddenInput.value);
            const filterQuery = currentAsset && searchInput.value === `${currentAsset.nama} (${currentAsset.stok} tersedia)`
                ? ''
                : searchInput.value;
            renderDropdown(row, filterQuery);
        });

        searchInput.addEventListener('input', function () {
            hiddenInput.value = '';
            searchInput.setCustomValidity('Silakan pilih jenis aset dari daftar yang muncul.');
            syncRowState(row);
            renderDropdown(row, searchInput.value);
        });

        searchInput.addEventListener('blur', function () {
            setTimeout(function () {
                const dropdown = row.querySelector('.jenis-dropdown');
                dropdown.classList.remove('is-open');

                if (!hiddenInput.value) {
                    searchInput.value = '';
                    searchInput.setCustomValidity('');
                    syncRowState(row);
                }
            }, 120);
        });

        quantityInput.addEventListener('input', function () {
            syncRowState(row);
        });
    }

    function addRow() {
        const row = document.createElement('div');
        row.className = 'asset-row';

        const searchWrap = document.createElement('div');
        searchWrap.className = 'asset-field asset-search-wrap';

        const searchLabel = document.createElement('label');
        searchLabel.className = 'pjm-label';
        searchLabel.innerHTML = 'Jenis Aset <span class="pjm-required">*</span>';

        const searchInput = document.createElement('input');
        searchInput.type = 'text';
        searchInput.className = 'pjm-input jenis-search';
        searchInput.placeholder = 'Ketik nama jenis aset...';
        searchInput.autocomplete = 'off';

        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = `detail[${nextIndex}][id_jenis]`;
        hiddenInput.className = 'jenis-id-input';
        hiddenInput.required = true;

        const dropdown = document.createElement('div');
        dropdown.className = 'jenis-dropdown';
        dropdown.setAttribute('role', 'listbox');

        searchWrap.append(searchLabel, searchInput, hiddenInput, dropdown);

        const quantityField = document.createElement('div');
        quantityField.className = 'asset-field';

        const quantityLabel = document.createElement('label');
        quantityLabel.className = 'pjm-label';
        quantityLabel.innerHTML = 'Jumlah Unit <span class="pjm-required">*</span>';

        const quantity = document.createElement('input');
        quantity.type = 'number';
        quantity.name = `detail[${nextIndex}][jumlah_pinjam]`;
        quantity.className = 'pjm-input jumlah-input';
        quantity.min = '1';
        quantity.step = '1';
        quantity.value = '1';
        quantity.required = true;

        const hint = document.createElement('span');
        hint.className = 'asset-stock';
        hint.textContent = 'Pilih jenis aset terlebih dahulu.';

        quantityField.append(quantityLabel, quantity, hint);

        const actionCol = document.createElement('div');
        actionCol.className = 'asset-action-col';

        const spacerLabel = document.createElement('span');
        spacerLabel.className = 'pjm-label pjm-label-spacer';
        spacerLabel.setAttribute('aria-hidden', 'true');
        spacerLabel.innerHTML = '&nbsp;';

        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'asset-remove';
        remove.title = 'Hapus jenis aset';
        remove.setAttribute('aria-label', 'Hapus jenis aset');
        remove.textContent = '×';

        actionCol.append(spacerLabel, remove);

        row.append(searchWrap, quantityField, actionCol);
        list.appendChild(row);

        nextIndex++;
        bindRowEvents(row);
        updateAllRows();
        searchInput.focus();
    }

    addButton.addEventListener('click', addRow);

    list.addEventListener('click', function (event) {
        if (event.target.classList.contains('asset-remove')) {
            if (list.querySelectorAll('.asset-row').length > 1) {
                event.target.closest('.asset-row').remove();
                updateAllRows();
            }
        }
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.asset-search-wrap')) {
            closeAllDropdowns();
        }
    });

    const tanggalPinjam = document.getElementById('tanggal_pinjam');
    const tanggalKembali = document.getElementById('tanggal_pengembalian');

    function updateTanggal() {
        tanggalKembali.min = tanggalPinjam.value || '';
    }

    tanggalPinjam.addEventListener('change', updateTanggal);
    updateTanggal();

    list.querySelectorAll('.asset-row').forEach(bindRowEvents);
    updateAllRows();
});
</script>
@endsection

@push('styles')
<style>
/* =====================================================
   GLOBAL (SAMA DENGAN INDEX DATA ASET)
===================================================== */

.dash.pjm-page {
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

.dash.pjm-page *,
.dash.pjm-page *::before,
.dash.pjm-page *::after {
    box-sizing: border-box;
}

.dash.pjm-page h1,
.dash.pjm-page h3,
.dash.pjm-page p {
    margin: 0;
}

.dash.pjm-page a {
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

.dash.pjm-page .page-top,
.dash.pjm-page .pjm-card,
.dash.pjm-page .pjm-actions {
    animation: fadeUp .65s ease both;
}

.dash.pjm-page .pjm-card { animation-delay: .1s; }
.dash.pjm-page .pjm-actions { animation-delay: .18s; }

/* =====================================================
   HEADER (BANNER HIJAU)
===================================================== */

.dash.pjm-page .page-section {
    width: 100%;
}

.dash.pjm-page .page-top {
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

.dash.pjm-page .page-top::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 350px;
    top: -70px;
    right: 25%;
    background: rgba(255,255,255,.035);
    transform: rotate(35deg);
}

.dash.pjm-page .page-heading {
    position: relative;
    z-index: 2;
    flex: 1;
    min-width: 0;
}

.dash.pjm-page .back-link {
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

.dash.pjm-page .back-link:hover {
    background: #fff;
    color: var(--forest);
    transform: translateX(-3px);
}

.dash.pjm-page .page-eyebrow {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 8px;
    color: #d4ead9;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
}

.dash.pjm-page .live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #a9e8b9;
    animation: softPulse 2s infinite;
}

.dash.pjm-page .page-heading h1 {
    color: #fff;
    font-size: clamp(24px, 3vw, 34px);
    font-weight: 700;
    line-height: 1.3;
    letter-spacing: -.8px;
}

.dash.pjm-page .page-heading p {
    max-width: 520px;
    margin-top: 10px;
    color: #d8e9dd;
    font-size: 13px;
    line-height: 1.8;
}

.dash.pjm-page .page-art {
    position: relative;
    z-index: 1;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 170px;
    height: 150px;
    margin-right: 30px;
}

.dash.pjm-page .art-circle {
    position: absolute;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 50%;
}

.dash.pjm-page .art-circle-one { width: 150px; height: 150px; }

.dash.pjm-page .art-circle-two {
    width: 110px;
    height: 110px;
    border-style: dashed;
    animation: spin 30s linear infinite;
}

.dash.pjm-page .art-icon {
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

.dash.pjm-page .art-icon svg {
    width: 40px;
    height: 40px;
}

/* =====================================================
   ALERT ERROR
===================================================== */

.dash.pjm-page .alert-error {
    margin-bottom: 18px;
    padding: 13px 18px;
    border: 1px solid #f0d8d5;
    border-radius: 13px;
    background: #fbefed;
    color: #9c4a42;
    font-size: 12px;
    animation: fadeUp .5s ease both;
}

.dash.pjm-page .alert-error ul {
    margin: 8px 0 0;
    padding-left: 20px;
}

/* =====================================================
   FORM CARD
===================================================== */

.dash.pjm-page .pjm-card {
    overflow: visible;
    margin-bottom: 20px;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(32, 67, 44, .04);
}

.dash.pjm-page .pjm-card-heading {
    padding: 18px 22px;
    border-bottom: 1px solid #edf1ed;
    background: #fbfdfb;
    border-radius: 17px 17px 0 0;
}

.dash.pjm-page .pjm-card-heading h3 {
    color: #34483b;
    font-size: 15px;
    font-weight: 700;
}

.dash.pjm-page .pjm-card-heading p {
    margin-top: 4px;
    color: #929e95;
    font-size: 11px;
    line-height: 1.6;
}

.dash.pjm-page .pjm-card-body {
    padding: 22px;
}

.dash.pjm-page .pjm-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px 22px;
}

.dash.pjm-page .pjm-field {
    min-width: 0;
}

.dash.pjm-page .pjm-field.full {
    grid-column: 1 / -1;
}

.dash.pjm-page .pjm-label {
    display: block;
    margin-bottom: 7px;
    color: #34483b;
    font-size: 12px;
    font-weight: 600;
}

.dash.pjm-page .pjm-required {
    color: #bd6259;
}

.dash.pjm-page .pjm-input {
    display: block;
    width: 100%;
    min-width: 0;
    height: 42px;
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

.dash.pjm-page .pjm-input:focus {
    border-color: #6aa583;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(56, 128, 88, .12);
}

.dash.pjm-page textarea.pjm-input {
    height: 96px;
    padding: 11px 13px;
    resize: vertical;
    line-height: 1.6;
}

.dash.pjm-page .pjm-hint {
    display: block;
    margin-top: 6px;
    color: #929e95;
    font-size: 11px;
}

.dash.pjm-page .pjm-error {
    display: block;
    margin-top: 6px;
    color: #bd6259;
    font-size: 11px;
    font-weight: 500;
}

/* =====================================================
   BARIS PILIHAN ASET + AUTOCOMPLETE DROPDOWN
===================================================== */

.dash.pjm-page .asset-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.dash.pjm-page .asset-row {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 170px 42px;
    align-items: start;
    gap: 14px;
    padding: 17px;
    border: 1px solid #dce9df;
    border-radius: 14px;
    background: #f7fbf8;
}

.dash.pjm-page .asset-field {
    min-width: 0;
}

.dash.pjm-page .asset-search-wrap {
    position: relative;
}

.dash.pjm-page .asset-action-col {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.dash.pjm-page .pjm-label-spacer {
    user-select: none;
}

.dash.pjm-page .asset-row .pjm-input {
    height: 42px;
    border-radius: 11px;
    background: #fff;
}

.dash.pjm-page .jenis-dropdown {
    display: none;
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    right: 0;
    z-index: 40;
    max-height: 220px;
    overflow-y: auto;
    border: 1px solid #cce3d3;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 12px 26px rgba(32, 67, 44, .12);
}

.dash.pjm-page .jenis-dropdown.is-open {
    display: block;
}

.dash.pjm-page .jenis-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 14px;
    font-size: 12px;
    color: var(--ink);
    cursor: pointer;
    border-bottom: 1px solid #edf3ee;
    transition: background .15s ease;
}

.dash.pjm-page .jenis-option:last-child {
    border-bottom: none;
}

.dash.pjm-page .jenis-option:hover:not(.jenis-option-empty) {
    background: var(--sage);
    color: var(--forest-dark);
}

.dash.pjm-page .jenis-option-name {
    font-weight: 600;
}

.dash.pjm-page .jenis-option-stok {
    padding: 3px 9px;
    border-radius: 999px;
    background: #e9f5ec;
    color: #37835a;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.dash.pjm-page .jenis-option-empty {
    justify-content: center;
    color: #929e95;
    cursor: default;
}

.dash.pjm-page .asset-stock {
    display: block;
    margin-top: 6px;
    color: #68776d;
    font-size: 11px;
}

.dash.pjm-page .asset-remove {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 42px;
    height: 42px;
    border: 1px solid #f0d8d5;
    border-radius: 11px;
    background: #fff;
    color: #bd6259;
    font-size: 18px;
    cursor: pointer;
    transition: .25s ease;
}

.dash.pjm-page .asset-remove:hover:not(:disabled) {
    background: #fbefed;
    border-color: #e4b6b1;
}

.dash.pjm-page .asset-remove:disabled {
    opacity: .35;
    cursor: not-allowed;
}

.dash.pjm-page .asset-add {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 40px;
    margin-top: 14px;
    padding: 0 15px;
    border: 1px solid #cce3d3;
    border-radius: 11px;
    background: var(--sage);
    color: var(--forest);
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: .25s ease;
}

.dash.pjm-page .asset-add:hover {
    background: var(--mint);
    border-color: #b4d8c1;
    color: var(--forest-dark);
}

.dash.pjm-page .pjm-info {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 14px 16px;
    margin-top: 18px;
    border: 1px solid #d2e9d7;
    border-radius: 13px;
    background: linear-gradient(145deg, #fff 25%, #e9f5ec);
    color: #526458;
    font-size: 12px;
    line-height: 1.65;
}

.dash.pjm-page .pjm-info > span {
    color: #37835a;
    font-size: 14px;
    line-height: 1.4;
}

.dash.pjm-page .pjm-info strong {
    color: var(--forest-dark);
}

/* =====================================================
   TOMBOL AKSI
===================================================== */

.dash.pjm-page .pjm-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 22px;
}

.dash.pjm-page .pjm-btn {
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

.dash.pjm-page .pjm-btn-cancel {
    border: 1px solid #dce9df;
    background: #fff;
    color: #526458;
}

.dash.pjm-page .pjm-btn-cancel:hover {
    background: var(--sage);
    border-color: #b9d6c0;
    color: var(--forest);
}

.dash.pjm-page .pjm-btn-submit {
    border: none;
    background: var(--forest);
    color: #fff;
}

.dash.pjm-page .pjm-btn-submit:hover {
    background: var(--forest-dark);
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(36, 91, 69, .22);
}

/* =====================================================
   RESPONSIVE — TABLET & HP
===================================================== */

@media (max-width: 720px) {
    .dash.pjm-page {
        width: calc(100% - 30px);
        padding-top: 20px;
    }

    .dash.pjm-page .page-top {
        min-height: 0;
        padding: 24px 22px;
        border-radius: 20px;
    }

    .dash.pjm-page .page-art {
        display: none;
    }

    .dash.pjm-page .page-heading h1 {
        font-size: 25px;
    }

    .dash.pjm-page .page-heading p {
        font-size: 12px;
    }

    .dash.pjm-page .pjm-card-heading,
    .dash.pjm-page .pjm-card-body {
        padding: 18px 16px;
    }

    .dash.pjm-page .pjm-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .dash.pjm-page .pjm-field.full {
        grid-column: auto;
    }

    .dash.pjm-page .asset-row {
        grid-template-columns: minmax(0, 1fr) 105px 38px;
        gap: 8px;
        padding: 13px;
    }

    .dash.pjm-page .asset-remove {
        width: 38px;
    }

    .dash.pjm-page .pjm-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .dash.pjm-page .pjm-btn {
        width: 100%;
    }
}

@media (max-width: 380px) {
    .dash.pjm-page {
        width: calc(100% - 24px);
    }

    .dash.pjm-page .page-top {
        padding: 20px 18px;
    }

    .dash.pjm-page .page-heading h1 {
        font-size: 22px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .dash.pjm-page *,
    .dash.pjm-page *::before,
    .dash.pjm-page *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>
@endpush