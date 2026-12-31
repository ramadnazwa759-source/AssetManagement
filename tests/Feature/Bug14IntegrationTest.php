<?php

namespace Tests\Feature;

use App\Http\Controllers\AsetController;
use App\Http\Controllers\PeminjamanAsetController;
use App\Http\Controllers\JenisAsetController;
use App\Models\Aset;
use App\Models\JenisAset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class Bug14IntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * BUG-14 Integration
     *
     * Unit yang dinonaktifkan secara manual
     * harus tetap Nonaktif setelah Jenis Aset
     * dinonaktifkan dan diaktifkan kembali.
     */
    public function test_unit_yang_dinonaktifkan_manual_tetap_nonaktif_setelah_jenis_diaktifkan_kembali(): void
    {
        // 1. Membuat data kategori.
        DB::table('kategori_aset')->insert([
            'id_kategori' => 'KAT-TEST',
            'nama_kategori' => 'Perlengkapan Uji',
            'deskripsi' => 'Kategori untuk pengujian BUG-14',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Membuat data subkategori.
        DB::table('sub_kategori_aset')->insert([
            'id_sub_kategori' => 'SUB-TEST',
            'id_kategori' => 'KAT-TEST',
            'nama_sub_kategori' => 'Perlengkapan Keselamatan',
            'gambar' => null,
            'deskripsi' => 'Subkategori untuk pengujian BUG-14',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Membuat lokasi aset.
        DB::table('lokasi_aset')->insert([
            'id_lokasi' => 'LOK-TEST',
            'nama_lokasi' => 'Gudang Uji',
            'deskripsi' => 'Lokasi untuk pengujian BUG-14',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Membuat Jenis Aset dalam kondisi Aktif.
        JenisAset::create([
            'id_jenis' => 'JA-TEST',
            'id_sub_kategori_aset' => 'SUB-TEST',
            'nama_jenis' => 'Helm Safety',
            'stok' => 1,
            'status_jenis' => 'Aktif',
            'deskripsi' => 'Jenis aset untuk pengujian BUG-14',
        ]);

        // 5. Membuat unit HELM01.
        Aset::create([
            'kode_aset' => 'HELM01',
            'id_jenis' => 'JA-TEST',
            'id_lokasi' => 'LOK-TEST',
            'nama_aset' => 'Helm Safety',
            'tanggal_beli' => null,
            'kondisi_aset' => 'Baik',
            'status_aset' => 'Tersedia',
            'gambar' => null,
            'keterangan' => null,
        ]);

        // Memastikan kondisi awal.
        $this->assertDatabaseHas('aset', [
            'kode_aset' => 'HELM01',
            'status_aset' => 'Tersedia',
        ]);

        // 6. Menonaktifkan HELM01 secara manual.
        app(AsetController::class)->ubahStatus('HELM01');

        // Memastikan status HELM01 menjadi Nonaktif.
        $this->assertDatabaseHas('aset', [
            'kode_aset' => 'HELM01',
            'status_aset' => 'Nonaktif',
        ]);

        // Memastikan riwayat penonaktifan manual tercatat.
        $this->assertDatabaseHas('riwayat_aset', [
            'kode_aset' => 'HELM01',
            'status_sebelumnya' => 'Tersedia',
            'status_sesudahnya' => 'Nonaktif',
            'keterangan' =>
                'Status unit diubah secara manual melalui Data Aset.',
        ]);

        // 7. Menonaktifkan Jenis Aset.
        app(JenisAsetController::class)->ubahStatus('JA-TEST');

        $this->assertDatabaseHas('jenis_aset', [
            'id_jenis' => 'JA-TEST',
            'status_jenis' => 'Nonaktif',
        ]);

        // HELM01 tetap Nonaktif.
        $this->assertDatabaseHas('aset', [
            'kode_aset' => 'HELM01',
            'status_aset' => 'Nonaktif',
        ]);

        // 8. Mengaktifkan kembali Jenis Aset.
        app(JenisAsetController::class)->ubahStatus('JA-TEST');

        // 9. Memastikan Jenis Aset kembali Aktif.
        $this->assertDatabaseHas('jenis_aset', [
            'id_jenis' => 'JA-TEST',
            'status_jenis' => 'Aktif',
        ]);

        // 10. Memastikan HELM01 tetap Nonaktif.
        $this->assertDatabaseHas('aset', [
            'kode_aset' => 'HELM01',
            'status_aset' => 'Nonaktif',
        ]);
    }

    /**
     * BUG-14 Integration
     *
     * Peminjaman harus ditolak apabila seluruh unit
     * pada jenis aset berstatus Nonaktif.
     * Tidak boleh ada transaksi baru yang tersimpan.
     */
    public function test_peminjaman_ditolak_jika_satu_satunya_unit_berstatus_nonaktif(): void
    {
        // 1. Membuat data kategori.
        DB::table('kategori_aset')->insert([
            'id_kategori' => 'KAT-TEST',
            'nama_kategori' => 'Perlengkapan Uji',
            'deskripsi' => 'Kategori untuk pengujian BUG-14',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Membuat data subkategori.
        DB::table('sub_kategori_aset')->insert([
            'id_sub_kategori' => 'SUB-TEST',
            'id_kategori' => 'KAT-TEST',
            'nama_sub_kategori' => 'Perlengkapan Keselamatan',
            'gambar' => null,
            'deskripsi' => 'Subkategori untuk pengujian BUG-14',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Membuat lokasi aset.
        DB::table('lokasi_aset')->insert([
            'id_lokasi' => 'LOK-TEST',
            'nama_lokasi' => 'Gudang Uji',
            'deskripsi' => 'Lokasi untuk pengujian BUG-14',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Membuat jenis aset dengan stok satu unit.
        JenisAset::create([
            'id_jenis' => 'JA-TEST',
            'id_sub_kategori_aset' => 'SUB-TEST',
            'nama_jenis' => 'Helm Safety',
            'stok' => 1,
            'status_jenis' => 'Aktif',
            'deskripsi' => 'Jenis aset untuk pengujian BUG-14',
        ]);

        // 5. Membuat satu-satunya unit HELM01.
        Aset::create([
            'kode_aset' => 'HELM01',
            'id_jenis' => 'JA-TEST',
            'id_lokasi' => 'LOK-TEST',
            'nama_aset' => 'Helm Safety',
            'tanggal_beli' => null,
            'kondisi_aset' => 'Baik',
            'status_aset' => 'Tersedia',
            'gambar' => null,
            'keterangan' => null,
        ]);

        // 6. Menonaktifkan HELM01 secara manual.
        app(AsetController::class)->ubahStatus('HELM01');

        // Memastikan jenis aset tetap Aktif.
        $this->assertDatabaseHas('jenis_aset', [
            'id_jenis' => 'JA-TEST',
            'status_jenis' => 'Aktif',
        ]);

        // Memastikan satu-satunya unit berstatus Nonaktif.
        $this->assertDatabaseHas('aset', [
            'kode_aset' => 'HELM01',
            'status_aset' => 'Nonaktif',
        ]);

        // Memastikan stok tersedia menjadi nol.
        $stokTersedia = Aset::where('id_jenis', 'JA-TEST')
            ->where('kondisi_aset', 'Baik')
            ->where('status_aset', 'Tersedia')
            ->count();

        $this->assertSame(0, $stokTersedia);

        // 7. Menghitung transaksi sebelum percobaan peminjaman.
        $jumlahTransaksiSebelum = DB::table('peminjaman_aset')->count();

        // 8. Mencoba melakukan peminjaman satu unit.
        $request = Request::create('/peminjaman', 'POST', [
            'nama_peminjam' => 'Penguji BUG-14',
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_pengembalian' => now()->addDays(1)->toDateString(),
            'tujuan' => 'Pengujian peminjaman Helm Safety',
            'catatan' => null,
            'detail' => [
                [
                    'id_jenis' => 'JA-TEST',
                    'jumlah_pinjam' => 1,
                ],
            ],
        ]);

        // Peminjaman harus ditolak karena stok tersedia nol.
        try {
            app(PeminjamanAsetController::class)->store($request);

            $this->fail('Peminjaman seharusnya ditolak karena stok tidak mencukupi.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey(
                'detail',
                $exception->errors()
            );
        }

        // 9. Memastikan tidak ada transaksi baru.
        $this->assertSame(
            $jumlahTransaksiSebelum,
            DB::table('peminjaman_aset')->count()
        );

        // Memastikan tidak ada detail peminjaman baru.
        $this->assertDatabaseCount('detail_peminjaman', 0);

        // Memastikan tidak ada detail unit peminjaman baru.
        $this->assertDatabaseCount('detail_unit_peminjaman', 0);

        // 10. Memastikan status HELM01 tetap Nonaktif.
        $this->assertDatabaseHas('aset', [
            'kode_aset' => 'HELM01',
            'status_aset' => 'Nonaktif',
        ]);
    }
}
