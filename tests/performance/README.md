# Performance Testing — Modul Asset Management (Grafana k6)

Folder ini berisi skrip dan dokumentasi Performance Testing berbasis **Grafana k6** untuk project Laravel **SORIRAM — Asset Management** (`D:\AssetManagement`), tanpa mengubah source code aplikasi, konfigurasi Laravel/Laragon, maupun database.

## Struktur Folder

```text
tests/performance/
├── performance-test.js   # Skrip k6 utama (mode public & auth, 4 profil VU)
├── README.md             # Panduan eksekusi & daftar bukti pengujian
├── results/              # Output otomatis JSON ringkas, JSON raw, dan CSV
└── evidence/             # Tempat menyimpan screenshot bukti pengujian
```

## Profil Skenario (`K6_SCENARIO`)

| Nilai `K6_SCENARIO` | Virtual Users | Durasi | Keterangan |
|---|---:|---:|---|
| `sanity` | `1` | `30s` | Uji awal konektivitas & autentikasi |
| `baseline` | `10` | `30s` | Beban awal |
| `load` | `30` | `1m` | Beban menengah |
| `peak` | `50` | `2m` | Beban puncak |

## Mode Pengujian (`K6_MODE`)

- **`public` (default)**: hanya menguji halaman publik `GET /` (aman dijalankan kapan saja bila URL aplikasi sudah aktif, tanpa memerlukan akun admin).
- **`auth`**: melakukan **login admin 1x per VU** (`GET /` → ekstrak CSRF `_token` → `POST /login`), menyimpan session pada *cookie jar* k6, memverifikasi session bertahan pada request berikutnya, lalu menguji endpoint `GET` terproteksi berikut:
  - `GET /asset-management/dashboard` *(dapat dimatikan dengan `K6_INCLUDE_DASHBOARD=false` jika tabel `detail_unit_peminjaman` belum tersedia)*
  - `GET /aset` dan `GET /aset?status_aset=Tersedia` *(opsional `K6_SEARCH_ASET`, `K6_ASET_KODE`)*
  - `GET /kategori` *(opsional `K6_SEARCH_KATEGORI`, `K6_KATEGORI_ID` untuk `/kategori/{id_kategori}/sub-kategori`)*
  - `GET /lokasi` *(opsional `K6_SEARCH_LOKASI`)*
  - `GET /jenis-aset` *(opsional `K6_SEARCH_JENIS`)*
  - `GET /peminjaman` dan `GET /peminjaman?status_peminjaman=Dipinjam` *(opsional `K6_SEARCH_PEMINJAMAN`, `K6_PEMINJAMAN_ID`)*
  - `GET /pengembalian/detail/{id}` *(opsional `K6_PENGEMBALIAN_ID`)*

**Endpoint yang sengaja dikecualikan:**
- `GET /lokasi/{id}` (`lokasi.show` view belum tersedia).
- `GET /pengembalian/{id}/create` (cache route `routes-v7.php` masih stale sebagai `GET /{id}/create`).
- Endpoint `Laporan` & `Riwayat Aset` khusus (belum tersedia di `routes/web.php`).
- Seluruh endpoint `POST`, `PUT`, `PATCH`, `DELETE` selain `POST /login` sekali per VU.

## Validasi Sintaks Tanpa Mengirim Request

```powershell
k6 inspect tests/performance/performance-test.js
```

## Cara Menjalankan di Terminal VS Code (PowerShell)

> Jalankan dari root project `D:\AssetManagement`. Ganti `<URL_LOKAL_APLIKASI>` dengan URL aktif sebenarnya. **Jangan** meng-hardcode kredensial ke dalam file script.

### A. Mode Publik (`GET /` saja)

```powershell
# 1. Sanity (1 VU, 30s)
k6 run -e K6_MODE=public -e K6_SCENARIO=sanity -e K6_BASE_URL=<URL_LOKAL_APLIKASI> tests/performance/performance-test.js

# 2. Baseline (10 VU, 30s)
k6 run -e K6_MODE=public -e K6_SCENARIO=baseline -e K6_BASE_URL=<URL_LOKAL_APLIKASI> tests/performance/performance-test.js

# 3. Load (30 VU, 1m)
k6 run -e K6_MODE=public -e K6_SCENARIO=load -e K6_BASE_URL=<URL_LOKAL_APLIKASI> tests/performance/performance-test.js

# 4. Peak (50 VU, 2m)
k6 run -e K6_MODE=public -e K6_SCENARIO=peak -e K6_BASE_URL=<URL_LOKAL_APLIKASI> tests/performance/performance-test.js
```

### B. Mode Terautentikasi (`auth` — hanya jika URL, akun admin, dan session persisten sudah tersedia)

```powershell
# Isi kredensial hanya di sesi terminal (tidak disimpan ke repo)
$env:K6_BASE_URL = "<URL_LOKAL_APLIKASI>"
$env:K6_ADMIN_EMAIL = "<EMAIL_ADMIN_UJI>"
$env:K6_ADMIN_PASSWORD = "<PASSWORD_ADMIN_UJI>"

# Opsional: parameter query & ID data yang benar-benar ada
# $env:K6_INCLUDE_DASHBOARD = "false"   # aktifkan jika DB belum memiliki tabel detail_unit_peminjaman
# $env:K6_SEARCH_ASET = "Helm"
# $env:K6_ASET_KODE = "AST01"
# $env:K6_KATEGORI_ID = "KAT-01"
# $env:K6_PEMINJAMAN_ID = "1"
# $env:K6_PENGEMBALIAN_ID = "1"

# Jalankan bertahap (berhenti jika sanity gagal!)
k6 run -e K6_MODE=auth -e K6_SCENARIO=sanity tests/performance/performance-test.js
k6 run -e K6_MODE=auth -e K6_SCENARIO=baseline tests/performance/performance-test.js
k6 run -e K6_MODE=auth -e K6_SCENARIO=load tests/performance/performance-test.js
k6 run -e K6_MODE=auth -e K6_SCENARIO=peak tests/performance/performance-test.js

# Bersihkan kredensial dari sesi terminal setelah selesai
Remove-Item Env:K6_ADMIN_EMAIL, Env:K6_ADMIN_PASSWORD -ErrorAction SilentlyContinue
```

## Output Otomatis (`tests/performance/results/`)

Setiap eksekusi otomatis menghasilkan 3 file:
- `<scenario>-<mode>-summary.json` — ringkasan metrik terstruktur (total req, avg, min, med, max, P90, P95, error rate, req/s, checks, login failures)
- `<scenario>-<mode>-raw.json` — seluruh data mentah metrik k6
- `<scenario>-<mode>-summary.csv` — 1 baris CSV siap salin ke tabel laporan

## Catatan Threshold & Status

- `options.thresholds` sengaja dikosongkan karena definisi & target resmi **`KNF-SEC-016`**, **`KNF-SEC-017`**, dan **Test Plan** belum tersedia di workspace.
- Jangan menyatakan **PASS/FAIL** berdasarkan angka asumsi. Evaluasi dilakukan setelah target resmi tersedia.
- Karena lingkungan pengujian adalah Windows 10, metrik Linux `Load avg (1m)` dicatat sebagai `N/A (Windows)`.

## Daftar Bukti yang Harus Disimpan (`tests/performance/evidence/`)

1. Screenshot terminal hasil `k6 inspect tests/performance/performance-test.js`.
2. Screenshot terminal hasil masing-masing skenario (`sanity`, `baseline`, `load`, `peak`) yang menampilkan ringkasan metrik k6.
3. Screenshot Task Manager / Resource Monitor (tab **Performance**: grafik **CPU** dan **Memory**) saat beban `load` (30 VU) dan `peak` (50 VU) berlangsung.
4. File hasil eksekusi dari `tests/performance/results/` (`*-summary.json`, `*-raw.json`, dan `*-summary.csv`).
5. Catatan kondisi lingkungan saat pengujian (versi PHP, web server yang dipakai, OS, CPU/RAM, nama database, dan apakah data uji kosong/terisi).

