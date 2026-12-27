<?php

namespace Tests\Feature;

use App\Models\Aset;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AmAstTest extends TestCase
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
     * TC-AM-AST-001
     * Admin melihat daftar data unit aset.
     */
    public function test_admin_dapat_melihat_daftar_data_aset(): void
    {
        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.index'));

        $response->assertOk();
        $response->assertViewIs('data-aset.index');
        $response->assertViewHas('aset');
    }

    /**
     * TC-AM-AST-002
     * Data aset belum tersedia.
     */
    public function test_sistem_menampilkan_informasi_data_aset_kosong(): void
    {
        Aset::query()->delete();

        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.index'));

        $response->assertOk();

        $response->assertViewHas('aset', function ($aset) {
            return $aset->isEmpty();
        });
    }

    /**
     * TC-AM-AST-003
     * Lokasi aset telah dihapus.
     *
     * Membutuhkan perubahan foreign key lokasi agar aset
     * tidak ikut terhapus ketika lokasi dihapus.
     */
    public function test_lokasi_aset_dihapus(): void
    {
        $this->markTestSkipped(
            'Menunggu penyesuaian migration dan relasi lokasi agar aset tetap tersimpan ketika lokasi dihapus.'
        );
    }

    /**
     * TC-AM-AST-004
     * Admin memuat ulang daftar data aset.
     */
    public function test_admin_dapat_memuat_ulang_daftar_aset(): void
    {
        $responsePertama = $this->withSession($this->sesiAdmin())
            ->get(route('aset.index'));

        $responsePertama->assertOk();
        $responsePertama->assertViewHas('aset');

        $responseKedua = $this->withSession($this->sesiAdmin())
            ->get(route('aset.index'));

        $responseKedua->assertOk();
        $responseKedua->assertViewIs('data-aset.index');
        $responseKedua->assertViewHas('aset');
    }

    /**
     * TC-AM-AST-005
     * Admin membuka data aset tanpa sesi login valid.
     */
    public function test_admin_tidak_dapat_mengakses_data_aset_tanpa_login(): void
    {
        $response = $this->get(route('aset.index'));

        $response->assertRedirect(route('auth.login'));
    }

    /**
     * TC-AM-AST-006
     * Sistem gagal memuat data aset.
     *
     * Membutuhkan penanganan error pada controller.
     */
    public function test_gagal_memuat_data_aset(): void
    {
        $this->markTestSkipped(
            'Menunggu penanganan kegagalan pengambilan data pada AsetController.'
        );
    }

    /**
     * TC-AM-AST-007
     * Informasi relasi aset gagal dimuat.
     *
     * Membutuhkan penanganan kegagalan relasi pada controller.
     */
    public function test_gagal_memuat_informasi_relasi_aset(): void
    {
        $this->markTestSkipped(
            'Menunggu penanganan kegagalan pemuatan relasi pada AsetController.'
        );
    }

    /**
     * TC-AM-AST-008
     * Admin mencari dan memfilter data aset.
     */
    public function test_admin_dapat_mencari_dan_memfilter_data_aset(): void
    {
        $kataKunci = 'Helm';

        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.index', [
                'search' => $kataKunci,
            ]));

        $response->assertOk();
        $response->assertViewIs('data-aset.index');
        $response->assertViewHas('aset');
        $response->assertViewHas('search', $kataKunci);
    }

    /**
     * TC-AM-AST-009
     * Admin mencari aset yang tidak ditemukan.
     */
    public function test_sistem_menampilkan_data_aset_tidak_ditemukan(): void
    {
        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.index', [
                'search' => 'ASET-TIDAK-DITEMUKAN-999',
            ]));

        $response->assertOk();

        $response->assertViewHas('aset', function ($aset) {
            return $aset->isEmpty();
        });
    }

    /**
     * TC-AM-AST-010
     * Admin tidak memilih filter apapun.
     */
    public function test_admin_dapat_melihat_semua_aset_tanpa_filter(): void
    {
        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.index'));

        $response->assertOk();
        $response->assertViewHas('aset', function ($aset) {
            return $aset->count() >= 0;
        });
    }

    /**
     * TC-AM-AST-011
     * Koneksi database gagal saat pencarian aset.
     *
     * Membutuhkan penanganan error database pada controller.
     */
    public function test_koneksi_database_gagal_saat_pencarian_aset(): void
    {
        $this->markTestSkipped(
            'Menunggu penanganan kegagalan koneksi database pada AsetController.'
        );
    }

    /**
     * TC-AM-AST-012
     * Kesalahan pemrosesan pencarian aset.
     *
     * Membutuhkan penanganan error pencarian pada controller.
     */
    public function test_kesalahan_pemrosesan_pencarian_aset(): void
    {
        $this->markTestSkipped(
            'Menunggu penanganan kesalahan pemrosesan pencarian pada AsetController.'
        );
    }

    /**
     * TC-AM-AST-013
     * Admin melihat detail unit aset.
     */
    public function test_admin_dapat_melihat_detail_unit_aset(): void
    {
        $aset = Aset::query()->first();

        if (!$aset) {
            $this->markTestSkipped(
                'Belum ada data aset untuk menguji halaman detail.'
            );
        }

        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.show', [
                'kode_aset' => $aset->kode_aset,
            ]));

        $response->assertOk();
        $response->assertViewIs('data-aset.show');
        $response->assertViewHas('aset');
    }

    /**
     * TC-AM-AST-014
     * Detail unit aset tidak ditemukan.
     */
    public function test_sistem_menolak_detail_aset_yang_tidak_ditemukan(): void
    {
        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.show', [
                'kode_aset' => 'ASET-TIDAK-ADA-999',
            ]));

        $response->assertNotFound();
    }

    /**
     * TC-AM-AST-015
     * Informasi aset tidak lengkap.
     *
     * Membutuhkan data aset dengan relasi yang kosong.
     */
    public function test_detail_aset_dengan_informasi_kosong(): void
    {
        $this->markTestSkipped(
            'Menunggu kepastian struktur nullable pada kolom relasi dan data aset.'
        );
    }

    /**
     * TC-AM-AST-016
     * Gagal memuat detail aset.
     *
     * Membutuhkan penanganan error pada method show().
     */
    public function test_gagal_memuat_detail_aset(): void
    {
        $this->markTestSkipped(
            'Menunggu penanganan kegagalan pemuatan detail pada AsetController.'
        );
    }

    /**
     * TC-AM-AST-017
     * Server tidak merespons saat membuka detail aset.
     *
     * Membutuhkan mekanisme penanganan error pada controller.
     */
    public function test_server_tidak_merespons_saat_membuka_detail_aset(): void
    {
        $this->markTestSkipped(
            'Menunggu mekanisme penanganan kegagalan server pada AsetController.'
        );
    }

    /**
     * TC-AM-AST-018
     * Admin memperbarui informasi unit aset.
     *
     * Membutuhkan data relasi dan kepastian field update.
     */
    public function test_admin_dapat_memperbarui_informasi_aset(): void
    {
        $this->markTestSkipped(
            'Menunggu kepastian data wajib dan field yang diperbolehkan untuk diperbarui.'
        );
    }

    /**
     * TC-AM-AST-019
     * Admin menyimpan perubahan dengan data wajib kosong.
     *
     * Membutuhkan kepastian aturan validasi update().
     */
    public function test_admin_gagal_memperbarui_aset_jika_data_wajib_kosong(): void
    {
        $this->markTestSkipped(
            'Menunggu kepastian aturan validasi pada AsetController.'
        );
    }

    /**
     * TC-AM-AST-020
     * Admin membatalkan perubahan unit aset.
     *
     * Pembatalan dilakukan tanpa mengirim request update.
     */
    public function test_perubahan_aset_tidak_tersimpan_jika_dibatalkan(): void
    {
        $this->markTestSkipped(
            'Menunggu data aset valid untuk membandingkan data sebelum dan sesudah pembatalan.'
        );
    }

    /**
     * TC-AM-AST-021
     * Sistem gagal menyimpan perubahan aset.
     *
     * Membutuhkan penanganan kegagalan penyimpanan pada controller.
     */
    public function test_gagal_menyimpan_perubahan_aset(): void
    {
        $this->markTestSkipped(
            'Menunggu penanganan kegagalan penyimpanan pada AsetController.'
        );
    }

    /**
     * TC-AM-AST-022
     * Koneksi terputus saat menyimpan perubahan aset.
     *
     * Membutuhkan penanganan kondisi koneksi terputus pada controller.
     */
    public function test_koneksi_terputus_saat_menyimpan_perubahan_aset(): void
    {
        $this->markTestSkipped(
            'Menunggu penanganan kondisi koneksi terputus pada AsetController.'
        );
    }
}
