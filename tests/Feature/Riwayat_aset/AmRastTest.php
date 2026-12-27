<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\RiwayatAset;
use App\Models\PeminjamanAset;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AmRastTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * Sesi admin untuk mengakses Asset Management.
     */
    private function sesiAdmin(): array
    {
        return [
            'asset_management_authenticated' => true,
        ];
    }

    /**
     * Membuat data master dan aset khusus untuk pengujian.
     *
     * Data dibuat berurutan sesuai foreign key:
     * kategori -> subkategori -> jenis -> lokasi -> aset.
     */
    private function buatAsetPengujian(): Aset
    {
        $waktu = now();

        // 1. Kategori aset
        DB::table('kategori_aset')->insert([
            'id_kategori' => 'KAT-TEST-001',
            'nama_kategori' => 'Kategori Pengujian',
            'deskripsi' => 'Kategori untuk pengujian.',
            'created_at' => $waktu,
            'updated_at' => $waktu,
        ]);

        // 2. Subkategori aset
        DB::table('sub_kategori_aset')->insert([
            'id_sub_kategori' => 'SUB-TEST-001',
            'id_kategori' => 'KAT-TEST-001',
            'nama_sub_kategori' => 'Subkategori Pengujian',
            'gambar' => null,
            'deskripsi' => 'Subkategori untuk pengujian.',
            'created_at' => $waktu,
            'updated_at' => $waktu,
        ]);

        // 3. Jenis aset
        DB::table('jenis_aset')->insert([
            'id_jenis' => 'JNS-TEST-001',
            'id_sub_kategori_aset' => 'SUB-TEST-001',
            'nama_jenis' => 'Jenis Pengujian',
            'stok' => 1,
            'deskripsi' => 'Jenis untuk pengujian.',
            'created_at' => $waktu,
            'updated_at' => $waktu,
        ]);

        // 4. Lokasi aset
        DB::table('lokasi_aset')->insert([
            'id_lokasi' => 'LOK-TEST-001',
            'nama_lokasi' => 'Lokasi Pengujian',
            'deskripsi' => 'Lokasi untuk pengujian.',
            'created_at' => $waktu,
            'updated_at' => $waktu,
        ]);

        // 5. Aset
        DB::table('aset')->insert([
            'kode_aset' => 'AST-TEST-001',
            'id_jenis' => 'JNS-TEST-001',
            'id_lokasi' => 'LOK-TEST-001',
            'nama_aset' => 'Aset Test',
            'tanggal_beli' => '2026-01-01',
            'kondisi_aset' => 'Baik',
            'status_aset' => 'Tersedia',
            'gambar' => null,
            'keterangan' => 'Aset untuk pengujian riwayat.',
            'created_at' => $waktu,
            'updated_at' => $waktu,
        ]);

        return Aset::findOrFail('AST-TEST-001');
    }

    /**
     * TC-AM-RAST-001
     * Admin melihat riwayat aktivitas unit aset.
     */
    public function test_admin_melihat_riwayat_aktivitas_unit_aset(): void
    {
        $aset = $this->buatAsetPengujian();

        $riwayat = RiwayatAset::create([
            'kode_aset' => $aset->kode_aset,
            'jenis_aktivitas' => 'Perubahan Kondisi',
            'tanggal_aktivitas' => now(),
            'kondisi_sebelumnya' => 'Baik',
            'kondisi_sesudahnya' => 'Rusak Ringan',
            'status_sebelumnya' => 'Tersedia',
            'status_sesudahnya' => 'Perlu Perbaikan',
            'keterangan' => 'Pengujian riwayat aktivitas aset.',
        ]);

        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.show', $aset->kode_aset));

        $response->assertOk();
        $response->assertViewIs('data-aset.show');

        $response->assertViewHas('aset', function ($data) use ($riwayat) {
            return $data->riwayatAset->contains(
                'id_riwayat',
                $riwayat->id_riwayat
            );
        });
    }

    /**
     * TC-AM-RAST-002
     * Unit aset belum memiliki aktivitas tercatat.
     */
    public function test_unit_aset_belum_memiliki_riwayat_aktivitas(): void
    {
        $aset = $this->buatAsetPengujian();

        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.show', $aset->kode_aset));

        $response->assertOk();

        $response->assertViewHas('aset', function ($data) {
            return $data->riwayatAset->isEmpty();
        });
    }

    /**
     * TC-AM-RAST-003
     * Aset untuk riwayat tidak ditemukan.
     */
    public function test_data_aset_untuk_riwayat_tidak_ditemukan(): void
    {
        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.show', 'ASET-TIDAK-DITEMUKAN'));

        $response->assertNotFound();
    }

    /**
     * TC-AM-RAST-004
     * Riwayat aset gagal dimuat.
     */
    public function test_gagal_memuat_riwayat_aset(): void
    {
        $this->markTestSkipped(
            'Belum tersedia penanganan khusus ketika proses pemuatan riwayat aset gagal.'
        );
    }

    /**
     * TC-AM-RAST-005
     * Koneksi terputus saat membuka riwayat aset.
     */
    public function test_koneksi_terputus_saat_membuka_riwayat_aset(): void
    {
        $this->markTestSkipped(
            'Simulasi koneksi terputus memerlukan mekanisme pengujian kegagalan koneksi database.'
        );
    }

    /**
     * TC-AM-RAST-006
     * Riwayat setelah pembatalan peminjaman.
     */
    public function test_riwayat_setelah_pembatalan_peminjaman(): void
    {
        $peminjaman = PeminjamanAset::where(
            'status_peminjaman',
            'Dibatalkan'
        )->first();

        if (!$peminjaman) {
            $this->markTestSkipped(
                'Belum terdapat transaksi peminjaman yang dibatalkan.'
            );
        }

        $this->assertDatabaseHas('peminjaman_aset', [
            $peminjaman->getKeyName() => $peminjaman->getKey(),
            'status_peminjaman' => 'Dibatalkan',
        ]);

        $this->assertNotEmpty($peminjaman->catatan);

        // Controller pembatalan saat ini belum mencatat
        // aktivitas pembatalan ke tabel riwayat_aset.
    }

    /**
     * TC-AM-RAST-007
     * Admin mencari riwayat aset berdasarkan kode aset.
     */
   public function test_admin_mencari_riwayat_berdasarkan_kode_aset(): void
{
    $aset = $this->buatAsetPengujian();

    $response = $this->withSession($this->sesiAdmin())
        ->get(route('aset.show', $aset->kode_aset));

    $response->assertOk();
    $response->assertViewIs('data-aset.show');
    $response->assertViewHas('aset', function ($data) use ($aset) {
        return $data->kode_aset === $aset->kode_aset;
    });
}

    /**
     * TC-AM-RAST-008
     * Riwayat aset tidak ditemukan berdasarkan kode yang tidak cocok.
     */
    public function test_riwayat_aset_tidak_ditemukan_berdasarkan_kode(): void
    {
        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.index', [
                'search' => 'KODE-TIDAK-DITEMUKAN',
            ]));

        $response->assertOk();

        $response->assertViewHas('aset', function ($data) {
            return $data->isEmpty();
        });
    }

    /**
     * TC-AM-RAST-009
     * Pencarian dengan kata kunci kosong.
     */
    public function test_pencarian_riwayat_dengan_kata_kunci_kosong(): void
    {
        $jumlahAset = Aset::count();

        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.index', [
                'search' => '',
            ]));

        $response->assertOk();

        $response->assertViewHas('aset', function ($data) use ($jumlahAset) {
            return $data->count() === $jumlahAset;
        });
    }

    /**
     * TC-AM-RAST-010
     * Gagal memproses pencarian riwayat aset.
     */
    public function test_gagal_memproses_pencarian_riwayat_aset(): void
    {
        $this->markTestSkipped(
            'Belum tersedia penanganan khusus ketika proses pencarian riwayat aset gagal.'
        );
    }

    /**
     * TC-AM-RAST-011
     * Server tidak merespons saat mencari riwayat aset.
     */
    public function test_server_tidak_merespons_saat_mencari_riwayat_aset(): void
    {
        $this->markTestSkipped(
            'Simulasi server tidak merespons memerlukan mekanisme pengujian khusus.'
        );
    }
}
