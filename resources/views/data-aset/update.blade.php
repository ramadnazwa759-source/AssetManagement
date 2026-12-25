@extends('layouts.app')

@section('content')

<div class="dash create-page">

    {{-- HEADER --}}
    <div class="page-header">
        <div class="header-left">
            <a href="{{ route('aset.index') }}" class="back-button">
                <span aria-hidden="true">←</span> Kembali
            </a>

            <span class="page-eyebrow">
                <span class="live-dot"></span>
                DATA ASET
            </span>

            <h1>Update Unit Aset</h1>

            <p>
                Perbarui informasi unit aset yang telah terdaftar.
            </p>
        </div>

        <div class="header-art" aria-hidden="true">
            <div class="art-circle art-circle-one"></div>
            <div class="art-circle art-circle-two"></div>
            <div class="art-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 20h9"/>
                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            Terdapat data yang belum sesuai. Silakan periksa kembali form.
        </div>
    @endif

    {{-- FORM --}}
    <div class="form-card">

        <form
            action="{{ route('aset.update', $aset->kode_aset) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="form-grid">

                {{-- KODE ASET --}}
                <div class="form-group">
                    <label for="kode_aset">Kode Aset</label>

                    <input
                        type="text"
                        id="kode_aset"
                        value="{{ $aset->kode_aset }}"
                        readonly
                    >

                    <small>
                        Kode aset merupakan identitas unik setiap unit dan tidak dapat diubah.
                    </small>
                </div>

                {{-- JENIS ASET --}}
                <div class="form-group">
                    <label for="nama_jenis">Jenis Aset</label>

                    <input
                        type="text"
                        id="nama_jenis"
                        value="{{ $aset->jenis->nama_jenis ?? '-' }}"
                        readonly
                    >

                    <small>
                        Jenis aset mengikuti data jenis aset yang terdaftar.
                    </small>
                </div>

                {{-- NAMA ASET --}}
                <div class="form-group full">
                    <label for="nama_aset">Nama Aset</label>

                    <input
                        type="text"
                        id="nama_aset"
                        value="{{ $aset->nama_aset }}"
                        readonly
                    >
                </div>

                {{-- LOKASI ASET --}}
                <div class="form-group">
                    <label for="id_lokasi">
                        Lokasi Aset <span>*</span>
                    </label>

                    <select
                        id="id_lokasi"
                        name="id_lokasi"
                        required
                    >
                        <option value="">Pilih Lokasi Aset</option>

                        @foreach ($lokasi as $item)
                            <option
                                value="{{ $item->id_lokasi }}"
                                {{ old('id_lokasi', $aset->id_lokasi) == $item->id_lokasi ? 'selected' : '' }}
                            >
                                {{ $item->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>

                    @error('id_lokasi')
                        <small class="input-error">{{ $message }}</small>
                    @else
                        @if (is_null($aset->id_lokasi))
                            <small class="field-warning">
                                Lokasi sebelumnya sudah tidak tersedia. Silakan pilih lokasi baru untuk unit aset ini.
                            </small>
                        @else
                            <small>
                                Pilih lokasi tempat unit aset disimpan atau digunakan.
                            </small>
                        @endif
                    @enderror
                </div>

                {{-- TANGGAL BELI --}}
                <div class="form-group">
                    <label for="tanggal_beli">Tanggal Beli</label>

                    <input
                        type="date"
                        id="tanggal_beli"
                        name="tanggal_beli"
                        value="{{ old('tanggal_beli', $aset->tanggal_beli ? $aset->tanggal_beli->format('Y-m-d') : '') }}"
                    >

                    @error('tanggal_beli')
                        <small class="input-error">{{ $message }}</small>
                    @else
                        <small>
                            Isi tanggal pembelian aset jika tersedia. Kolom ini boleh dikosongkan.
                        </small>
                    @enderror
                </div>

                {{-- KONDISI ASET --}}
                <div class="form-group">
                    <label for="kondisi_aset">
                        Kondisi Aset <span>*</span>
                    </label>

                    <select
                        id="kondisi_aset"
                        name="kondisi_aset"
                        required
                        {{ $aset->status_aset === 'Dipinjam' ? 'disabled' : '' }}
                    >
                        @foreach ($kondisiOptions as $kondisi)
                            <option
                                value="{{ $kondisi }}"
                                {{ old('kondisi_aset', $aset->kondisi_aset) === $kondisi ? 'selected' : '' }}
                            >
                                {{ $kondisi }}
                            </option>
                        @endforeach
                    </select>

                    @if ($aset->status_aset === 'Dipinjam')
                        <small class="field-warning">
                            Kondisi tidak dapat diubah karena aset sedang dipinjam. Kondisi akan diperbarui saat proses pengembalian.
                        </small>
                    @else
                        @error('kondisi_aset')
                            <small class="input-error">{{ $message }}</small>
                        @else
                            <small>
                                Kondisi aset dapat diperbarui secara manual berdasarkan hasil pemeriksaan.
                            </small>
                        @enderror
                    @endif
                </div>

                {{-- STATUS ASET --}}
                <div class="form-group">
                    <label for="status_aset">
                        Status Aset <span>*</span>
                    </label>

                    <select
                        id="status_aset"
                        name="status_aset"
                        required
                        {{ $aset->status_aset === 'Dipinjam' ? 'disabled' : '' }}
                    >
                        @if ($aset->status_aset === 'Dipinjam')
                            <option value="Dipinjam" selected>
                                Dipinjam
                            </option>
                        @endif

                        @foreach ($statusOptions as $status)
                            <option
                                value="{{ $status }}"
                                {{ old('status_aset', $aset->status_aset) === $status ? 'selected' : '' }}
                            >
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>

                    @if ($aset->status_aset === 'Dipinjam')
                        <small class="field-warning">
                            Status tidak dapat diubah secara manual selama aset dipinjam. Status akan diperbarui melalui proses pengembalian.
                        </small>
                    @else
                        @error('status_aset')
                            <small class="input-error">{{ $message }}</small>
                        @else
                            <small>
                                Pilih Tersedia untuk aset berkondisi Baik, Perlu Perbaikan untuk aset rusak, atau Nonaktif jika aset tidak digunakan.
                            </small>
                        @enderror
                    @endif
                </div>

                {{-- GAMBAR ASET --}}
                <div class="form-group full">
                    <label for="gambar">Gambar Aset</label>

                    @if ($aset->gambar)
                        <div class="current-image">
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($aset->gambar) }}"
                                alt="Gambar {{ $aset->nama_aset }}"
                            >

                            <small>Gambar aset saat ini</small>
                        </div>
                    @endif

                    <input
                        type="file"
                        id="gambar"
                        name="gambar"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    @error('gambar')
                        <small class="input-error">{{ $message }}</small>
                    @else
                        <small>
                            Format yang diperbolehkan JPG, JPEG, PNG, atau WEBP dengan ukuran maksimal 2 MB. Kosongkan jika tidak ingin mengganti gambar.
                        </small>
                    @enderror
                </div>

                {{-- KETERANGAN --}}
                <div class="form-group full">
                    <label for="keterangan">Keterangan</label>

                    <textarea
                        id="keterangan"
                        name="keterangan"
                        rows="5"
                        placeholder="Masukkan keterangan tambahan mengenai aset..."
                    >{{ old('keterangan', $aset->keterangan) }}</textarea>

                    @error('keterangan')
                        <small class="input-error">{{ $message }}</small>
                    @else
                        <small>
                            Tambahkan informasi lain mengenai unit aset jika diperlukan.
                        </small>
                    @enderror
                </div>

            </div>

            {{-- CATATAN --}}
            <div class="form-note">
                <strong>Catatan:</strong>

                Admin dapat memperbarui lokasi, tanggal beli, kondisi,
                status, gambar, dan keterangan aset. Namun, kondisi dan
                status aset yang sedang dipinjam hanya dapat diperbarui
                melalui proses pengembalian. Status Dipinjam juga hanya
                ditetapkan melalui proses peminjaman.
            </div>

            {{-- BUTTON --}}
            <div class="form-actions">
                <a
                    href="{{ route('aset.index') }}"
                    class="cancel-button"
                >
                    Batal
                </a>

                <button type="submit" class="save-button">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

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

    width: min(100% - 56px, 980px);
    margin: 0 auto;
    padding: 30px 0 40px;
    color: var(--ink);
    font-family: 'Poppins', 'Segoe UI', sans-serif;
}

.dash *,
.dash *::before,
.dash *::after {
    box-sizing: border-box;
}

.dash h1,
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

.page-header,
.form-card {
    animation: fadeUp .65s ease both;
}

.form-card { animation-delay: .1s; }

/* =====================================================
   HEADER (BANNER HIJAU)
===================================================== */

.page-header {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    min-height: 190px;
    overflow: hidden;
    padding: 30px 42px;
    margin-bottom: 22px;
    border: 1px solid #d5e8d9;
    border-radius: 23px;
    background:
        radial-gradient(circle at 90% 15%, rgba(255,255,255,.18), transparent 30%),
        linear-gradient(115deg, #194c37 0%, #28674a 58%, #3c805c 100%);
    color: #fff;
    box-shadow: 0 12px 30px rgba(31, 91, 62, .14);
}

.page-header::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 350px;
    top: -70px;
    right: 25%;
    background: rgba(255,255,255,.035);
    transform: rotate(35deg);
}

.header-left {
    position: relative;
    z-index: 2;
    min-width: 0;
}

.back-button {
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

.back-button:hover {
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

.page-header h1 {
    color: #fff;
    font-size: clamp(24px, 3vw, 32px);
    font-weight: 700;
    line-height: 1.3;
    letter-spacing: -.8px;
}

.page-header p {
    max-width: 480px;
    margin-top: 10px;
    color: #d8e9dd;
    font-size: 13px;
    line-height: 1.8;
}

.header-art {
    position: relative;
    z-index: 1;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 160px;
    height: 140px;
    margin-right: 25px;
}

.art-circle {
    position: absolute;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 50%;
}

.art-circle-one { width: 140px; height: 140px; }

.art-circle-two {
    width: 104px;
    height: 104px;
    border-style: dashed;
    animation: spin 30s linear infinite;
}

.art-icon {
    display: grid;
    place-items: center;
    width: 78px;
    height: 78px;
    border: 1px solid rgba(255,255,255,.28);
    border-radius: 23px;
    background: rgba(255,255,255,.13);
    color: #e6f5e9;
    backdrop-filter: blur(8px);
    animation: float 4s ease-in-out infinite;
}

.art-icon svg {
    width: 38px;
    height: 38px;
}

/* =====================================================
   NOTIFIKASI
===================================================== */

.alert {
    margin-bottom: 18px;
    padding: 13px 18px;
    border-radius: 13px;
    font-size: 12px;
    line-height: 1.6;
    animation: fadeUp .5s ease both;
}

.alert-error {
    background: #fbefed;
    border: 1px solid #f0d8d5;
    color: #9c4a42;
}

/* =====================================================
   KARTU FORM
===================================================== */

.form-card {
    width: 100%;
    padding: 28px;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(32, 67, 44, .04);
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px 22px;
}

.form-group {
    min-width: 0;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #34483b;
    font-size: 12px;
    font-weight: 700;
}

.form-group label span {
    color: #bd6259;
}

/* INPUT */
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 0 14px;
    border: 1px solid #dce9df;
    border-radius: 11px;
    outline: none;
    background: #fbfdfb;
    color: var(--ink);
    font-family: inherit;
    font-size: 13px;
    transition: .25s ease;
}

.form-group input,
.form-group select {
    height: 44px;
}

.form-group textarea {
    min-height: 120px;
    padding: 12px 14px;
    line-height: 1.7;
    resize: vertical;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #6aa583;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(56, 128, 88, .12);
}

.form-group input::placeholder,
.form-group textarea::placeholder {
    color: #a3afa6;
}

.form-group input[readonly],
.form-group select:disabled {
    border-color: #e5ede6;
    background: #f0f5f1;
    color: #829087;
    cursor: not-allowed;
    opacity: 1;
}

.form-group input[type="file"] {
    height: auto;
    padding: 10px;
    cursor: pointer;
}

.form-group input[type="file"]::file-selector-button {
    padding: 8px 14px;
    margin-right: 12px;
    border: none;
    border-radius: 9px;
    background: var(--sage);
    color: var(--forest);
    font-family: inherit;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: .25s ease;
}

.form-group input[type="file"]::file-selector-button:hover {
    background: var(--forest);
    color: #fff;
}

/* TEKS BANTUAN */
.form-group small {
    display: block;
    margin-top: 6px;
    color: #929e95;
    font-size: 11px;
    line-height: 1.6;
}

.input-error {
    color: #bd6259 !important;
    font-weight: 600;
}

.field-warning {
    color: #b27b27 !important;
}

/* GAMBAR SAAT INI */
.current-image {
    display: inline-block;
    max-width: 100%;
    padding: 10px;
    margin-bottom: 12px;
    border: 1px solid #e5ede6;
    border-radius: 15px;
    background: #f7fbf8;
}

.current-image img {
    display: block;
    width: 180px;
    max-width: 100%;
    max-height: 180px;
    object-fit: cover;
    border-radius: 10px;
}

.current-image small {
    margin-top: 8px;
    text-align: center;
}

/* CATATAN */
.form-note {
    margin: 24px 0;
    padding: 14px 16px;
    border: 1px solid #f0e2c5;
    border-radius: 13px;
    background: #fbf3e4;
    color: #8a5f1c;
    font-size: 12px;
    line-height: 1.7;
}

.form-note strong {
    color: #6d4a12;
}

/* TOMBOL */
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding-top: 20px;
    border-top: 1px solid #edf1ed;
}

.cancel-button,
.save-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    padding: 0 22px;
    border-radius: 11px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: .25s ease;
}

.cancel-button {
    border: 1px solid #dce9df;
    background: #fff;
    color: var(--forest);
}

.cancel-button:hover {
    border-color: #b9d6c0;
    background: var(--sage);
}

.save-button {
    border: none;
    background: var(--forest);
    color: #fff;
}

.save-button:hover {
    background: var(--forest-dark);
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(36, 91, 69, .22);
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 720px) {
    .dash {
        width: calc(100% - 30px);
        padding-top: 20px;
    }

    .page-header {
        min-height: 0;
        padding: 24px 22px;
        border-radius: 20px;
    }

    .header-art {
        display: none;
    }

    .page-header p {
        font-size: 12px;
    }

    .form-card {
        padding: 20px 16px;
    }

    .form-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 18px;
    }

    .form-group.full {
        grid-column: auto;
    }

    /* 16px mencegah zoom otomatis di iOS saat fokus */
    .form-group input,
    .form-group select,
    .form-group textarea {
        font-size: 16px;
    }

    .form-actions {
        flex-direction: column-reverse;
    }

    .cancel-button,
    .save-button {
        width: 100%;
    }
}

@media (max-width: 380px) {
    .dash {
        width: calc(100% - 24px);
    }

    .page-header {
        padding: 20px 18px;
    }

    .page-header h1 {
        font-size: 22px;
    }

    .form-card {
        padding: 18px 14px;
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