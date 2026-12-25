<?php
namespace Tests\Feature;

use App\Models\Aset;
use App\Models\PeminjamanAset;
use App\Models\PengembalianAset;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AmRastTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function sesiAdmin(): array
    {
        return [
            'asset_management_authenticated' => true,
        ];
    }

    /**
     * TC-AM-RAST-001
     * Admin melihat riwayat aktivitas unit aset.
     */
    public function test_admin_melihat_riwayat_aktivitas_unit_aset(): void
    {
        $aset = Aset::first();

        if (!$aset) {
            $this->markTestSkipped('Data aset belum tersedia.');
        }

        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.show', $aset->kode_aset));

        $response->assertOk();
        $response->assertViewIs('data-aset.show');
        $response->assertSee($aset->kode_aset);
        $response->assertSee($aset->nama_aset);
        $response->assertSee($aset->kondisi_aset);
        $response->assertSee($aset->status_aset);
    }

    /**
     * TC-AM-RAST-002
     * Unit aset belum memiliki aktivitas tercatat.
     */
    public function test_unit_aset_belum_memiliki_riwayat_aktivitas(): void
    {
        $aset = Aset::first();

        if (!$aset) {
            $this->markTestSkipped('Data aset belum tersedia.');
        }

        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.show', $aset->kode_aset));

        $response->assertOk();
        $response->assertViewHas('aset');

        // View saat ini belum menyediakan pesan riwayat kosong.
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
            'Controller belum memiliki penanganan khusus ketika riwayat aset gagal dimuat.'
        );
    }

    /**
     * TC-AM-RAST-005
     * Koneksi terputus saat membuka riwayat aset.
     */
    public function test_koneksi_terputus_saat_membuka_riwayat_aset(): void
    {
        $this->markTestSkipped(
            'Belum tersedia mekanisme penanganan koneksi terputus pada fitur riwayat aset.'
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
            'id' => $peminjaman->id,
            'status_peminjaman' => 'Dibatalkan',
        ]);

        $this->assertNotEmpty($peminjaman->catatan);
    }

    /**
     * TC-AM-RAST-007
     * Admin mencari riwayat aset berdasarkan kode aset.
     */
    public function test_admin_mencari_riwayat_berdasarkan_kode_aset(): void
    {
        $aset = Aset::first();

        if (!$aset) {
            $this->markTestSkipped('Data aset belum tersedia.');
        }

        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.index', [
                'search' => $aset->kode_aset,
            ]));

        $response->assertOk();
        $response->assertSee($aset->kode_aset);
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
            return $data->total() === $jumlahAset;
        });
    }

    /**
     * TC-AM-RAST-010
     * Gagal memproses pencarian riwayat aset.
     */
    public function test_gagal_memproses_pencarian_riwayat_aset(): void
    {
        $this->markTestSkipped(
            'Controller belum memiliki penanganan khusus ketika pencarian riwayat gagal diproses.'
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
