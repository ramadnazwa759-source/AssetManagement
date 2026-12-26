<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\KategoriAset;
use App\Models\SubKategoriAset;
use App\Models\JenisAset;
use App\Models\LokasiAset;
use App\Models\Aset;
use App\Models\PeminjamanAset;
use App\Models\DetailPeminjaman;
use App\Models\DetailUnitPeminjaman;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PeminjamanIntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Login admin Asset Management.
     * Mengikuti pola AccessIntegrationTest.
     */
    private function loginAdminAsset(): void
    {
        $admin = new User();

        $admin->forceFill([
            'name' => 'Admin Pengujian',
            'email' => 'admin-peminjaman@test.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ])->save();

        $this->withSession([
            'asset_management_authenticated' => true,
            'asset_management_user_id' => $admin->id,
        ]);
    }

    /**
     * Menyiapkan data kategori, jenis, lokasi,
     * dan 5 unit aset tersedia.
     */
    private function siapkanDataAset(): void
    {
        KategoriAset::create([
            'id_kategori' => 'KAT-001',
            'nama_kategori' => 'Elektronik',
        ]);

        SubKategoriAset::create([
            'id_sub_kategori' => 'SUB-001',
            'id_kategori' => 'KAT-001',
            'nama_sub_kategori' => 'Komputer',
        ]);

        JenisAset::create([
            'id_jenis' => 'JNS-001',
            'id_sub_kategori_aset' => 'SUB-001',
            'nama_jenis' => 'Laptop',
            'stok' => 5,
            'status_jenis' => 'Aktif',
        ]);

        LokasiAset::create([
            'id_lokasi' => 'LOK-001',
            'nama_lokasi' => 'Ruang Inventaris',
        ]);

        for ($i = 1; $i <= 5; $i++) {
            Aset::create([
                'kode_aset' => 'AST-00' . $i,
                'id_jenis' => 'JNS-001',
                'id_lokasi' => 'LOK-001',
                'nama_aset' => 'Laptop',
                'kondisi_aset' => 'Baik',
                'status_aset' => 'Tersedia',
            ]);
        }
    }

    /**
     * Data input peminjaman.
     */
    private function dataPeminjaman(int $jumlah): array
    {
        return [
            'nama_peminjam' => 'Nazwa',
            'tanggal_pinjam' => '2026-12-26',
            'tanggal_pengembalian' => '2026-12-30',
            'tujuan' => 'Kegiatan pengujian',
            'catatan' => 'Pengujian integration test',
            'detail' => [
                [
                    'id_jenis' => 'JNS-001',
                    'jumlah_pinjam' => $jumlah,
                ],
            ],
        ];
    }

    /**
     * IT-17 Skenario 1:
     * Meminjam 3 unit dari 5 unit tersedia.
     */
    public function test_peminjaman_berhasil_dan_status_unit_diperbarui(): void
    {
        $this->loginAdminAsset();

        $this->siapkanDataAset();

        $response = $this->post(
            route('peminjaman.store'),
            $this->dataPeminjaman(3)
        );

        // Memastikan transaksi berhasil.
        $response->assertSessionHas(
            'success',
            'Transaksi peminjaman berhasil disimpan.'
        );

        // Memastikan transaksi utama tersimpan.
        $this->assertDatabaseHas('peminjaman_aset', [
            'nama_peminjam' => 'Nazwa',
            'status_peminjaman' => 'Dipinjam',
        ]);

        // Memastikan detail jenis aset tersimpan.
        $this->assertDatabaseHas('detail_peminjaman', [
            'id_jenis' => 'JNS-001',
            'jumlah_pinjam' => 3,
        ]);

        // Memastikan 3 unit tercatat dalam transaksi.
        $this->assertDatabaseCount(
            'detail_unit_peminjaman',
            3
        );

        // Memastikan unit berstatus Dipinjam.
        $this->assertSame(
            3,
            DetailUnitPeminjaman::where(
                'status_unit',
                'Dipinjam'
            )->count()
        );

        // Memastikan 3 aset berubah menjadi Dipinjam.
        $this->assertSame(
            3,
            Aset::where(
                'status_aset',
                'Dipinjam'
            )->count()
        );

        // Memastikan 2 aset tetap tersedia.
        $this->assertSame(
            2,
            Aset::where(
                'status_aset',
                'Tersedia'
            )->count()
        );
    }

    /**
     * IT-17 Skenario 2:
     * Meminjam 10 unit ketika hanya tersedia 5 unit.
     */
    public function test_peminjaman_ditolak_jika_stok_tidak_mencukupi(): void
    {
        $this->loginAdminAsset();

        $this->siapkanDataAset();

        $response = $this->post(
            route('peminjaman.store'),
            $this->dataPeminjaman(10)
        );

        // Memastikan transaksi tidak berhasil.
        // Controller menggunakan ValidationException.
        $response->assertSessionHasErrors('detail');

        // Memastikan transaksi utama tidak tersimpan.
        $this->assertDatabaseCount(
            'peminjaman_aset',
            0
        );

        // Memastikan detail peminjaman tidak tersimpan.
        $this->assertDatabaseCount(
            'detail_peminjaman',
            0
        );

        // Memastikan detail unit tidak tersimpan.
        $this->assertDatabaseCount(
            'detail_unit_peminjaman',
            0
        );

        // Semua 5 aset tetap tersedia.
        $this->assertSame(
            5,
            Aset::where(
                'status_aset',
                'Tersedia'
            )->count()
        );

        // Tidak ada aset yang berubah menjadi Dipinjam.
        $this->assertSame(
            0,
            Aset::where(
                'status_aset',
                'Dipinjam'
            )->count()
        );
    }
}
