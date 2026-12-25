# SISTEM OPERASIONAL ASSET MANAGEMENT KALISAWAH ADVENTURE BANYUWANGI

**Kelas:** 3B TRPL

## Deskripsi

Sistem Informasi Manajemen Aset merupakan aplikasi berbasis web yang digunakan untuk membantu proses pengelolaan aset secara lebih terstruktur. Sistem ini mencakup pengelolaan data aset, kategori aset, subkategori, jenis aset, lokasi, kondisi, status, serta proses peminjaman dan pengembalian aset. Aplikasi ini dibuat untuk memudahkan admin dalam melakukan input, pembaruan, dan monitoring data aset sehingga proses manajemen aset dapat dilakukan dengan lebih terorganisir dan efisien.

## Persyaratan Sistem

- PHP sesuai versi yang dibutuhkan proyek.
- Composer.
- Node.js dan NPM.
- MySQL 8.4 atau versi yang kompatibel.

## Instalasi dan Konfigurasi

1. Clone repository proyek dan masuk ke direktori proyek.
2. Jalankan perintah:

   ```bash
   composer setup
   ```

3. Buat database MySQL dengan nama `asset_management`.
4. Sesuaikan konfigurasi database pada file `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=asset_management
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Jalankan migration:

   ```bash
   php artisan migrate
   ```

6. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

7. Buka alamat `http://localhost:8000` melalui browser.

## Konfigurasi Database Testing

Untuk menjalankan pengujian, buat database terpisah bernama `asset_management_testing`, kemudian sesuaikan konfigurasi pada `.env.testing`.

Pastikan konfigurasi menggunakan MySQL dan mengarah ke database testing, bukan database utama.

Jalankan pengujian dengan:

```bash
php artisan test
```

## Anggota Kelompok

- Citra Resa Permata
- Nazwa Ridev Ramadhani
- Rasya Aprilia
- Maulina Dwi Wahyunengtias
