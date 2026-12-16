@extends('layouts.app')

@section('content')

@php
    $total = (int) ($totalAset ?? 0);
    $tersedia = (int) ($asetTersedia ?? 0);
    $dipinjam = (int) ($asetDipinjam ?? 0);
    $perbaikan = (int) ($perluPerbaikan ?? 0);

    $persen = fn ($jumlah) => $total > 0
        ? min(100, round(($jumlah / $total) * 100))
        : 0;

    $stats = [
        [
            'label' => 'Total Aset',
            'value' => $total,
            'note'  => 'Seluruh aset tercatat',
            'tone'  => 'blue',
            'icon'  => '▦',
        ],
        [
            'label' => 'Tersedia',
            'value' => $tersedia,
            'note'  => $persen($tersedia) . '% dari total aset',
            'tone'  => 'green',
            'icon'  => '✓',
        ],
        [
            'label' => 'Dipinjam',
            'value' => $dipinjam,
            'note'  => $persen($dipinjam) . '% dari total aset',
            'tone'  => 'amber',
            'icon'  => '↗',
        ],
        [
            'label' => 'Perlu Perbaikan',
            'value' => $perbaikan,
            'note'  => $persen($perbaikan) . '% dari total aset',
            'tone'  => 'red',
            'icon'  => '⚒',
        ],
    ];

    $masterData = [
        [
            'title'  => 'Data Aset',
            'desc'   => 'Lihat dan kelola seluruh aset',
            'icon'   => '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 9h8M8 13h8M8 17h5"/>',
            'link'   => route('aset.index'),
            'tone'   => 'green',
            'number' => '01',
        ],
        [
            'title'  => 'Kategori',
            'desc'   => 'Kelola kategori dan subkategori',
            'icon'   => '<path d="M4 5h7v7H4zM13 5h7v7h-7zM4 14h7v5H4zM13 14h7v5h-7z"/>',
            'link'   => route('kategori.index'),
            'tone'   => 'purple',
            'number' => '02',
        ],
        [
            'title'  => 'Jenis Aset',
            'desc'   => 'Kelola jenis dan stok aset',
            'icon'   => '<path d="M12 3 3 7.5 12 12l9-4.5L12 3ZM3 12l9 4.5 9-4.5M3 16.5 12 21l9-4.5"/>',
            'link'   => route('jenis-aset.index'),
            'tone'   => 'blue',
            'number' => '03',
        ],
        [
            'title'  => 'Lokasi Aset',
            'desc'   => 'Atur tempat penyimpanan aset',
            'icon'   => '<path d="M12 21s7-5.6 7-11a7 7 0 1 0-14 0c0 5.4 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
            'link'   => route('lokasi.index'),
            'tone'   => 'orange',
            'number' => '04',
        ],
        [
            'title'  => 'Peminjaman',
            'desc'   => 'Kelola transaksi pinjam dan kembali',
            'icon'   => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4.5V3h6v1.5M9 10h6M9 14h6M9 18h3"/>',
            'link'   => route('peminjaman.index'),
            'tone'   => 'teal',
            'number' => '05',
        ],
    ];

    $subs = collect($subKategori ?? [])->take(8);

    $rawMovements = $riwayatPeminjaman ?? ($pergerakanAset ?? ($riwayatAset ?? collect()));
    $movements = collect($rawMovements)->take(6);
@endphp

<div class="dash">

    {{-- WELCOME --}}
    <section class="welcome">
        <div class="welcome-content">
            <div class="welcome-tag">
                <span class="live-dot"></span>
                ASSET MANAGEMENT SYSTEM
            </div>

            <h1>Kelola Aset dengan<br><span>Lebih Mudah &amp; Teratur.</span></h1>

            <p>
                Pantau kondisi, ketersediaan, dan pergerakan aset
                dalam satu tempat.
            </p>
        </div>

        <div class="welcome-art" aria-hidden="true">
            <div class="art-circle art-circle-one"></div>
            <div class="art-circle art-circle-two"></div>
            <div class="art-icon">
                <svg viewBox="0 0 100 100" fill="none">
                    <path d="M50 9 13 28v43l37 20 37-20V28L50 9Z"
                        stroke="currentColor" stroke-width="4"
                        stroke-linejoin="round"/>
                    <path d="m13 28 37 20 37-20M50 48v43"
                        stroke="currentColor" stroke-width="4"
                        stroke-linejoin="round"/>
                    <path d="m32 19 37 20M32 62l12 7 25-14"
                        stroke="currentColor" stroke-width="4"
                        stroke-linecap="round"/>
                </svg>
            </div>
            <span class="art-spark spark-one">✦</span>
            <span class="art-spark spark-two">✧</span>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="dash-section">
        <div class="section-head">
            <div>
                <span class="section-kicker">OVERVIEW</span>
                <h2>Ringkasan Aset</h2>
                <p>Gambaran umum kondisi dan ketersediaan aset saat ini.</p>
            </div>

            <a href="{{ route('aset.index') }}" class="section-link">
                Lihat semua aset <span>→</span>
            </a>
        </div>

        <div class="stat-grid">
            @foreach ($stats as $index => $s)
                <div class="stat stat-{{ $s['tone'] }}"
                     style="--delay: {{ $index * 80 }}ms">

                    <div class="stat-top">
                        <span class="stat-label">{{ $s['label'] }}</span>
                        <span class="stat-icon">{{ $s['icon'] }}</span>
                    </div>

                    <strong class="stat-value">
                        {{ number_format($s['value']) }}
                    </strong>

                    <div class="stat-bottom">
                        <span class="stat-note">{{ $s['note'] }}</span>
                        <span class="stat-decoration">✦</span>
                    </div>

                    <div class="stat-progress">
                        <span style="width: {{ $persen($s['value']) }}%"></span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- MENU PENGELOLAAN --}}
    <section class="dash-section">
        <div class="section-head">
            <div>
                <span class="section-kicker">QUICK ACCESS</span>
                <h2>Pengelolaan Data</h2>
                <p>Pilih menu untuk mengelola master data dan transaksi aset.</p>
            </div>
        </div>

        <div class="tile-grid">
            @foreach ($masterData as $index => $item)
                <a href="{{ $item['link'] }}"
                   class="tile tile-{{ $item['tone'] }}"
                   style="--delay: {{ $index * 70 }}ms">

                    <div class="tile-top">
                        <span class="tile-number">{{ $item['number'] }}</span>
                        <span class="tile-arrow">↗</span>
                    </div>

                    <span class="tile-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            {!! $item['icon'] !!}
                        </svg>
                    </span>

                    <span class="tile-text">
                        <strong>{{ $item['title'] }}</strong>
                        <small>{{ $item['desc'] }}</small>
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- REKAPAN RIWAYAT PERGERAKAN ASET --}}
    <section class="dash-section">
        <div class="section-head">
            <div>
                <span class="section-kicker">ASSET MOVEMENT</span>
                <h2>Rekapan Riwayat Pergerakan Aset</h2>
                <p>Pantau aktivitas peminjaman, pengembalian, dan perpindahan aset terbaru.</p>
            </div>

            <a href="{{ route('peminjaman.index') }}" class="section-link">
                Kelola peminjaman <span>→</span>
            </a>
        </div>

        <div class="panel">
            <div class="panel-heading">
                <div class="panel-heading-icon">⇄</div>
                <div>
                    <strong>Aktivitas Pergerakan Terbaru</strong>
                    <small>
                        {{ $movements->count() }} catatan pergerakan ditampilkan
                    </small>
                </div>
                <span class="panel-badge">PERGERAKAN ASET</span>
            </div>

            @if ($movements->isNotEmpty())
                <div class="movement-body">
                    <div class="movement-table-wrap">
                        <table class="movement-table">
                            <thead>
                                <tr>
                                    <th>Aset / Kode</th>
                                    <th>Jenis Pergerakan</th>
                                    <th>Pihak / Lokasi</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($movements as $row)
                                    @php
                                        $kodeAset = $row->kode_aset ?? $row->id_aset ?? $row->id_peminjaman ?? '-';
                                        $namaAset = $row->nama_aset ?? optional($row->aset)->nama_aset ?? optional($row->jenisAset)->nama_jenis ?? 'Aset Terdaftar';
                                        $statusRaw = strtolower((string) ($row->status ?? $row->status_peminjaman ?? $row->jenis_pergerakan ?? 'dipinjam'));

                                        if (str_contains($statusRaw, 'kembali') || str_contains($statusRaw, 'selesai') || str_contains($statusRaw, 'tersedia')) {
                                            $badgeClass = 'status-returned';
                                            $statusLabel = $row->status ?? $row->status_peminjaman ?? 'Dikembalikan';
                                            $gerakanLabel = $row->jenis_pergerakan ?? 'Pengembalian Aset';
                                        } elseif (str_contains($statusRaw, 'perbaikan') || str_contains($statusRaw, 'rusak') || str_contains($statusRaw, 'mutasi')) {
                                            $badgeClass = 'status-moved';
                                            $statusLabel = $row->status ?? $row->jenis_pergerakan ?? 'Mutasi / Perbaikan';
                                            $gerakanLabel = $row->jenis_pergerakan ?? 'Perpindahan / Kondisi';
                                        } else {
                                            $badgeClass = 'status-borrowed';
                                            $statusLabel = $row->status ?? $row->status_peminjaman ?? 'Sedang Dipinjam';
                                            $gerakanLabel = $row->jenis_pergerakan ?? 'Peminjaman Aset';
                                        }

                                        $pihakLokasi = $row->peminjam ?? $row->nama_peminjam ?? optional($row->lokasi)->nama_lokasi ?? $row->lokasi ?? '-';
                                        $tanggalRaw = $row->tanggal_pinjam ?? $row->tanggal ?? $row->created_at ?? null;
                                        $tanggalText = $tanggalRaw
                                            ? (\Carbon\Carbon::parse($tanggalRaw)->format('d M Y'))
                                            : '-';
                                    @endphp

                                    <tr>
                                        <td>
                                            <div class="mv-asset">
                                                <span class="mv-code">{{ $kodeAset }}</span>
                                                <strong class="mv-name">{{ $namaAset }}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="mv-type">{{ $gerakanLabel }}</span>
                                        </td>
                                        <td>
                                            <span class="mv-party">{{ $pihakLokasi }}</span>
                                        </td>
                                        <td>
                                            <span class="mv-date">{{ $tanggalText }}</span>
                                        </td>
                                        <td>
                                            <span class="mv-status {{ $badgeClass }}">{{ $statusLabel }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="empty">
                    <span class="empty-icon">⇄</span>
                    <strong>Belum ada rekapan pergerakan aset</strong>
                    <p>Riwayat peminjaman, pengembalian, dan pergerakan aset akan muncul di sini.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- SUBKATEGORI --}}
    <section class="dash-section">
        <div class="section-head">
            <div>
                <span class="section-kicker">ASSET CLASSIFICATION</span>
                <h2>Subkategori Aset</h2>
                <p>Daftar subkategori yang telah terdaftar dalam sistem.</p>
            </div>

            <a href="{{ route('kategori.index') }}" class="section-link">
                Lihat semua <span>→</span>
            </a>
        </div>

        <div class="panel">
            <div class="panel-heading">
                <div class="panel-heading-icon">▤</div>
                <div>
                    <strong>Daftar Subkategori</strong>
                    <small>
                        {{ $subs->count() }} subkategori ditampilkan
                    </small>
                </div>
                <span class="panel-badge">TERDAFTAR</span>
            </div>

            @if ($subs->isNotEmpty())
                <div class="sub-grid">
                    @foreach ($subs as $index => $item)
                        @php
                            $namaSub = $item->nama_subkategori ?? $item->nama ?? '-';
                        @endphp

                        <a href="{{ route('kategori.index') }}" class="sub-item"
                           style="--delay: {{ $index * 50 }}ms">

                            <span class="sub-avatar">
                                @if (!empty($item->gambar))
                                    <img
                                        src="{{ asset('storage/' . $item->gambar) }}"
                                        alt="{{ $namaSub }}"
                                    >
                                @else
                                    <span class="sub-initial">
                                        {{ strtoupper(substr($namaSub, 0, 1)) }}
                                    </span>
                                @endif
                            </span>

                            <span class="sub-name">{{ $namaSub }}</span>
                            <span class="sub-arrow">→</span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="empty">
                    <span class="empty-icon">▤</span>
                    <strong>Belum ada subkategori</strong>
                    <p>Data subkategori aset akan ditampilkan di sini.</p>
                </div>
            @endif
        </div>
    </section>

    <div class="dash-bottom">
        <span>ASSET MANAGEMENT</span>
        <span class="bottom-line"></span>
        <span>Manage better, work smarter.</span>
    </div>

</div>

@endsection

@push('styles')
<style>
/* =====================================================
   GLOBAL DASHBOARD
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
    padding: 12px 0 32px;
    scroll-margin-top: 70px;
    color: var(--ink);
    font-family: 'Poppins', 'Segoe UI', sans-serif;
}

.dash *,
.dash *::before,
.dash *::after {
    box-sizing: border-box;
}

.dash h1,
.dash h2,
.dash p {
    margin: 0;
}

.dash a {
    -webkit-tap-highlight-color: transparent;
}

footer {
    display: none !important;
}

/* =====================================================
   ANIMATIONS
===================================================== */

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(14px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
}

@keyframes softPulse {
    0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(83, 177, 122, .35); }
    50% { opacity: .75; box-shadow: 0 0 0 7px rgba(83, 177, 122, 0); }
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

@keyframes progressIn {
    from { width: 0 !important; }
}

.dash-section,
.welcome {
    animation: fadeUp .55s ease both;
}

.dash-section:nth-of-type(2) { animation-delay: .06s; }
.dash-section:nth-of-type(3) { animation-delay: .12s; }
.dash-section:nth-of-type(4) { animation-delay: .18s; }
.dash-section:nth-of-type(5) { animation-delay: .24s; }

/* =====================================================
   WELCOME BANNER
===================================================== */

.welcome {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 170px;
    overflow: hidden;
    padding: 24px 36px;
    margin-bottom: 22px;
    border: 1px solid #d5e8d9;
    border-radius: 22px;
    background:
        radial-gradient(circle at 90% 15%, rgba(255,255,255,.18), transparent 30%),
        linear-gradient(115deg, #194c37 0%, #28674a 58%, #3c805c 100%);
    color: white;
    box-shadow: 0 10px 26px rgba(31, 91, 62, .12);
}

.welcome::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 350px;
    top: -70px;
    right: 25%;
    background: rgba(255,255,255,.035);
    transform: rotate(35deg);
}

.welcome-content {
    position: relative;
    z-index: 2;
}

.welcome-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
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

.welcome h1 {
    font-size: clamp(23px, 2.8vw, 32px);
    font-weight: 700;
    line-height: 1.25;
    letter-spacing: -.7px;
}

.welcome h1 span {
    color: #bde6c7;
}

.welcome p {
    max-width: 490px;
    margin-top: 9px;
    color: #d8e9dd;
    font-size: 12.5px;
    line-height: 1.65;
}

.welcome-art {
    position: relative;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 170px;
    height: 140px;
    margin-right: 20px;
}

.art-circle {
    position: absolute;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 50%;
}

.art-circle-one {
    width: 140px;
    height: 140px;
}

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
    border-radius: 22px;
    background: rgba(255,255,255,.13);
    color: #e6f5e9;
    backdrop-filter: blur(8px);
    animation: float 4s ease-in-out infinite;
}

.art-icon svg {
    width: 50px;
    height: 50px;
}

.art-spark {
    position: absolute;
    color: #c2ebcb;
    animation: float 3s ease-in-out infinite;
}

.spark-one {
    top: 8px;
    right: 16px;
    font-size: 20px;
}

.spark-two {
    bottom: 6px;
    left: 12px;
    font-size: 24px;
    animation-delay: 1s;
}

/* =====================================================
   SECTION HEADINGS
===================================================== */

.dash-section {
    margin-top: 24px;
}

.section-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 14px;
}

.section-kicker {
    display: block;
    margin-bottom: 4px;
    color: #7d9a86;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1.7px;
}

.section-head h2 {
    color: var(--ink);
    font-size: 18px;
    font-weight: 700;
    letter-spacing: -.3px;
}

.section-head p {
    margin-top: 4px;
    color: var(--muted);
    font-size: 12px;
}

.section-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 13px;
    border: 1px solid #dce9df;
    border-radius: 9px;
    color: var(--forest);
    background: #f5faf6;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    transition: .25s ease;
}

.section-link span {
    font-size: 15px;
    transition: transform .25s ease;
}

.section-link:hover {
    background: var(--forest);
    border-color: var(--forest);
    color: white;
}

.section-link:hover span {
    transform: translateX(4px);
}

/* =====================================================
   STATISTICS CARDS
===================================================== */

.stat-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
}

.stat {
    --tone: #397b58;
    --tone-bg: #e8f3eb;
    --tone-line: #d2e8d8;

    position: relative;
    display: flex;
    flex-direction: column;
    min-height: 150px;
    overflow: hidden;
    padding: 18px 20px;
    border: 1px solid var(--tone-line);
    border-radius: 17px;
    background: linear-gradient(145deg, #fff 25%, var(--tone-bg));
    box-shadow: 0 4px 15px rgba(36, 75, 49, .045);
    animation: fadeUp .55s ease both;
    animation-delay: var(--delay, 0ms);
    transition: transform .3s ease, box-shadow .3s ease;
}

.stat::after {
    content: '';
    position: absolute;
    width: 100px;
    height: 100px;
    top: -38px;
    right: -35px;
    border: 17px solid var(--tone-line);
    border-radius: 50%;
    opacity: .6;
}

.stat:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(36, 75, 49, .10);
}

.stat-blue { --tone: #477ca9; --tone-bg: #eaf2fa; --tone-line: #d7e6f5; }
.stat-green { --tone: #37835a; --tone-bg: #e9f5ec; --tone-line: #d1e9d7; }
.stat-amber { --tone: #b27b27; --tone-bg: #fbf3e4; --tone-line: #f0e2c5; }
.stat-red { --tone: #bd6259; --tone-bg: #fbefed; --tone-line: #f0d8d5; }

.stat-top,
.stat-bottom {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.stat-label {
    color: #68776d;
    font-size: 12px;
    font-weight: 600;
}

.stat-icon {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: var(--tone-bg);
    color: var(--tone);
    font-size: 18px;
    font-weight: 700;
}

.stat-value {
    position: relative;
    z-index: 1;
    margin-top: 10px;
    color: var(--tone);
    font-size: 32px;
    font-weight: 750;
    line-height: 1;
    letter-spacing: -1px;
}

.stat-bottom {
    margin-top: 9px;
}

.stat-note {
    color: #859188;
    font-size: 10.5px;
}

.stat-decoration {
    color: var(--tone);
    font-size: 12px;
    opacity: .6;
}

.stat-progress {
    position: relative;
    z-index: 1;
    height: 4px;
    overflow: hidden;
    margin-top: auto;
    border-radius: 10px;
    background: rgba(100, 120, 105, .12);
}

.stat-progress span {
    display: block;
    height: 100%;
    border-radius: inherit;
    background: var(--tone);
    animation: progressIn 1.1s ease both;
    transform-origin: left;
}

/* =====================================================
   QUICK ACCESS TILES
===================================================== */

.tile-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 14px;
}

.tile {
    --tile-color: #397b58;
    --tile-bg: #e9f3eb;

    position: relative;
    display: flex;
    flex-direction: column;
    min-height: 164px;
    overflow: hidden;
    padding: 16px;
    border: 1px solid #e7eee8;
    border-radius: 16px;
    background: #fff;
    color: inherit;
    text-decoration: none;
    box-shadow: 0 3px 12px rgba(32, 67, 44, .045);
    animation: fadeUp .55s ease both;
    animation-delay: var(--delay, 0ms);
    transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease;
}

.tile::after {
    content: '';
    position: absolute;
    width: 90px;
    height: 90px;
    right: -35px;
    bottom: -45px;
    border-radius: 50%;
    background: var(--tile-bg);
    opacity: .8;
    transition: transform .35s ease;
}

.tile:hover {
    transform: translateY(-5px);
    border-color: var(--tile-color);
    box-shadow: 0 12px 24px rgba(32, 67, 44, .10);
}

.tile:hover::after {
    transform: scale(1.6);
}

.tile-green { --tile-color: #397b58; --tile-bg: #e8f3eb; }
.tile-purple { --tile-color: #8063a9; --tile-bg: #f0eafb; }
.tile-blue { --tile-color: #477ca9; --tile-bg: #eaf2fa; }
.tile-orange { --tile-color: #c18445; --tile-bg: #fbf0e3; }
.tile-teal { --tile-color: #318b86; --tile-bg: #e5f4f2; }

.tile-top {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.tile-number {
    color: #a3afa6;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
}

.tile-arrow {
    color: var(--tile-color);
    font-size: 17px;
    transition: transform .25s ease;
}

.tile:hover .tile-arrow {
    transform: translate(3px, -3px);
}

.tile-icon {
    position: relative;
    z-index: 2;
    display: grid;
    place-items: center;
    width: 40px;
    height: 40px;
    margin-top: 12px;
    border-radius: 12px;
    background: var(--tile-bg);
    color: var(--tile-color);
    transition: transform .3s ease;
}

.tile:hover .tile-icon {
    transform: rotate(-6deg) scale(1.06);
}

.tile-icon svg {
    width: 21px;
    height: 21px;
}

.tile-text {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    gap: 4px;
    margin-top: 11px;
}

.tile-text strong {
    color: #34483b;
    font-size: 13px;
    font-weight: 700;
}

.tile-text small {
    color: #87938a;
    font-size: 10.5px;
    line-height: 1.55;
}

/* =====================================================
   PANEL & REKAPAN PERGERAKAN ASET
===================================================== */

.panel {
    overflow: hidden;
    border: 1px solid #e5ede6;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(32, 67, 44, .04);
}

.panel-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px 20px;
    border-bottom: 1px solid #edf1ed;
    background: #fbfdfb;
}

.panel-heading-icon {
    display: grid;
    place-items: center;
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #eaf3eb;
    color: var(--forest);
    font-size: 17px;
    font-weight: 700;
}

.panel-heading strong {
    display: block;
    color: #34483b;
    font-size: 12.5px;
    font-weight: 700;
}

.panel-heading small {
    display: block;
    margin-top: 2px;
    color: #929e95;
    font-size: 10.5px;
}

.panel-badge {
    margin-left: auto;
    padding: 5px 10px;
    border-radius: 20px;
    background: #eaf5ed;
    color: #44825a;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .7px;
    white-space: nowrap;
}

.movement-body {
    padding: 16px;
}

.movement-table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e5ede6;
    border-radius: 13px;
}

.movement-table {
    width: 100%;
    min-width: 680px;
    border-collapse: collapse;
}

.movement-table thead {
    background: var(--forest);
}

.movement-table th {
    padding: 11px 14px;
    color: #fff;
    text-align: left;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .3px;
    white-space: nowrap;
}

.movement-table td {
    padding: 12px 14px;
    border-top: 1px solid #edf1ed;
    color: #526458;
    font-size: 12px;
    background: #fff;
    vertical-align: middle;
}

.movement-table tbody tr:hover td {
    background: #f4faf5;
}

.mv-asset {
    display: flex;
    align-items: center;
    gap: 8px;
}

.mv-code {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 7px;
    background: var(--sage);
    color: var(--forest);
    font-size: 10.5px;
    font-weight: 700;
    white-space: nowrap;
}

.mv-name {
    color: #34483b;
    font-size: 12px;
    font-weight: 600;
}

.mv-type,
.mv-party,
.mv-date {
    color: #526458;
    font-size: 11.5px;
}

.mv-status {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 600;
    white-space: nowrap;
}

.mv-status.status-borrowed {
    background: #fbf3e4;
    color: #9e6b1b;
}

.mv-status.status-returned {
    background: #e9f5ec;
    color: #2b6e49;
}

.mv-status.status-moved {
    background: #eaf2fa;
    color: #36648b;
}

/* =====================================================
   SUBCATEGORY GRID
===================================================== */

.sub-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 11px;
    padding: 16px;
}

.sub-item {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    padding: 10px 12px;
    border: 1px solid #edf1ed;
    border-radius: 12px;
    background: #fbfdfb;
    color: inherit;
    text-decoration: none;
    animation: fadeUp .45s ease both;
    animation-delay: var(--delay, 0ms);
    transition: .25s ease;
}

.sub-item:hover {
    border-color: #b9d6c0;
    background: #f0f7f1;
    transform: translateY(-2px);
}

.sub-avatar {
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 34px;
    height: 34px;
    overflow: hidden;
    border-radius: 10px;
    background: #e5f0e7;
}

.sub-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.sub-initial {
    color: var(--forest);
    font-size: 13px;
    font-weight: 700;
}

.sub-name {
    flex: 1;
    min-width: 0;
    overflow: hidden;
    color: #526458;
    font-size: 11.5px;
    font-weight: 600;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.sub-arrow {
    color: #8ba993;
    font-size: 14px;
    transition: transform .2s ease;
}

.sub-item:hover .sub-arrow {
    transform: translateX(3px);
}

.empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 32px 16px;
    text-align: center;
}

.empty-icon {
    display: grid;
    place-items: center;
    width: 48px;
    height: 48px;
    margin-bottom: 10px;
    border-radius: 14px;
    background: #edf5ee;
    color: var(--forest);
    font-size: 21px;
}

.empty strong {
    color: #526458;
    font-size: 12.5px;
}

.empty p {
    margin-top: 4px;
    color: #929e95;
    font-size: 11px;
}

/* =====================================================
   BOTTOM SIGNATURE
===================================================== */

.dash-bottom {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 28px;
    color: #9aa79e;
    font-size: 9px;
    font-weight: 600;
    letter-spacing: 1px;
}

.bottom-line {
    flex: 1;
    height: 1px;
    background: #e6ece7;
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1150px) {
    .stat-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .tile-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .sub-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 720px) {
    .dash {
        width: calc(100% - 24px);
        padding-top: 10px;
        scroll-margin-top: 60px;
    }

    .welcome {
        min-height: 160px;
        padding: 20px;
    }

    .welcome-art {
        width: 112px;
        margin-right: 0;
    }

    .art-circle-one { width: 102px; height: 102px; }
    .art-circle-two { width: 78px; height: 78px; }
    .art-icon { width: 60px; height: 60px; border-radius: 17px; }
    .art-icon svg { width: 38px; height: 38px; }

    .welcome h1 { font-size: 22px; }
    .welcome p { font-size: 11px; }

    .dash-section { margin-top: 20px; }

    .tile-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .tile { min-height: 150px; }
}

@media (max-width: 480px) {
    .welcome {
        padding: 18px 16px;
    }

    .welcome-art {
        display: none;
    }

    .stat-grid {
        gap: 10px;
    }

    .stat {
        min-height: 134px;
        padding: 13px;
    }

    .stat-value {
        font-size: 26px;
    }

    .section-head h2 {
        font-size: 16px;
    }

    .section-head p {
        font-size: 10.5px;
    }

    .section-link {
        padding: 7px 10px;
        font-size: 10px;
    }

    .tile-grid,
    .sub-grid {
        grid-template-columns: 1fr;
    }

    .tile {
        min-height: 136px;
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