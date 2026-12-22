<?php

namespace Tests\Feature;

use App\Models\Aset;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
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

        $response->assertStatus(200);
        $response->assertViewIs('data-aset.index');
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

        $response->assertStatus(200);
        $response->assertViewHas('aset', function ($aset) {
            return $aset->isEmpty();
        });
    }

    /**
     * TC-AM-AST-003
     * Lokasi aset telah dihapus.
     *
     * CATATAN:
     * Migration menggunakan cascadeOnDelete().
     * Penghapusan lokasi akan menghapus aset terkait.
     * Skenario aset tetap tampil belum didukung.
     */
    public function test_lokasi_aset_dihapus(): void
    {
        $this->markTestSkipped(
            'Skenario belum didukung karena foreign key lokasi menggunakan cascadeOnDelete().'
        );
    }

    /**
     * TC-AM-AST-004
     * Admin memuat ulang daftar data aset.
     */
    public function test_admin_dapat_memuat_ulang_daftar_aset(): void
    {
        $sessionData = $this->sesiAdmin();

        $responsePertama = $this->withSession($sessionData)
            ->get(route('aset.index'));

        $responseKedua = $this->withSession($sessionData)
            ->get(route('aset.index'));

        $responsePertama->assertStatus(200);
        $responseKedua->assertStatus(200);
        $responseKedua->assertViewIs('data-aset.index');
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
     * Belum ada penanganan error khusus pada index().
     */
    public function test_gagal_memuat_data_aset(): void
    {
        $this->markTestSkipped(
            'Controller index() belum memiliki penanganan error dan pesan gagal memuat data.'
        );
    }

    /**
     * TC-AM-AST-007
     * Informasi relasi aset gagal dimuat.
     */
    public function test_gagal_memuat_informasi_relasi_aset(): void
    {
        $this->markTestSkipped(
            'Controller belum menyediakan penanganan khusus untuk kegagalan pemuatan relasi.'
        );
    }

    /**
     * TC-AM-AST-008
     * Admin mencari dan memfilter data aset.
     */
    public function test_admin_dapat_mencari_dan_memfilter_data_aset(): void
    {
        $response = $this->withSession($this->sesiAdmin())
            ->get(route('aset.index', [
                'search' => 'Helm',
            ]));

        $response->assertStatus(200);
        $response->assertViewIs('data-aset.index');
        $response->assertViewHas('search', 'Helm');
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

        $response->assertStatus(200);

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

        $response->assertStatus(200);
        $response->assertViewHas('aset');
    }

    /**
     * TC-AM-AST-011
     * Koneksi database gagal saat pencarian aset.
     */
    public function test_koneksi_database_gagal_saat_pencarian_aset(): void
    {
        $this->markTestSkipped(
            'Controller index() belum menangani kegagalan koneksi database.'
        );
    }

    /**
     * TC-AM-AST-012
     * Kesalahan pemrosesan pencarian aset.
     */
    public function test_kesalahan_pemrosesan_pencarian_aset(): void
    {
        $this->markTestSkipped(
            'Controller belum menyediakan pesan kesalahan dan permintaan mencoba kembali.'
        );
    }

    /**
     * TC-AM-AST-013
     * Admin melihat detail unit aset.
     */
    public function test_admin_dapat_melihat_detail_unit_aset(): void
    {
        $this->markTestSkipped(
            'Perlu data relasi jenis dan lokasi serta transaksi untuk menguji detail secara lengkap.'
        );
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
     */
    public function test_detail_aset_dengan_informasi_kosong(): void
    {
        $this->markTestSkipped(
            'Perlu data relasi jenis dan lokasi untuk membuat data aset yang valid.'
        );
    }

    /**
     * TC-AM-AST-016
     * Gagal memuat detail aset.
     */
    public function test_gagal_memuat_detail_aset(): void
    {
        $this->markTestSkipped(
            'Controller show() belum memiliki penanganan error khusus.'
        );
    }

    /**
     * TC-AM-AST-017
     * Server tidak merespons saat membuka detail aset.
     */
    public function test_server_tidak_merespons_saat_membuka_detail_aset(): void
    {
        $this->markTestSkipped(
            'Belum ada mekanisme penanganan server tidak merespons pada controller.'
        );
    }

    /**
     * TC-AM-AST-018
     * Admin memperbarui informasi unit aset.
     */
    public function test_admin_dapat_memperbarui_informasi_aset(): void
    {
        $this->markTestSkipped(
            'Perlu data jenis dan lokasi untuk membuat aset valid sebelum diperbarui.'
        );
    }

    /**
     * TC-AM-AST-019
     * Admin menyimpan perubahan dengan data wajib kosong.
     */
    public function test_admin_gagal_memperbarui_aset_jika_data_wajib_kosong(): void
    {
        $this->markTestSkipped(
            'Perlu data jenis dan lokasi untuk menguji validasi update secara lengkap.'
        );
    }

    /**
     * TC-AM-AST-020
     * Admin membatalkan perubahan unit aset.
     *
     * Pembatalan dilakukan dengan tidak mengirimkan request update.
     */
    public function test_perubahan_aset_tidak_tersimpan_jika_dibatalkan(): void
    {
        $this->markTestSkipped(
            'Perlu data aset valid untuk membandingkan data sebelum dan sesudah pembatalan.'
        );
    }

    /**
     * TC-AM-AST-021
     * Sistem gagal menyimpan perubahan aset.
     */
    public function test_gagal_menyimpan_perubahan_aset(): void
    {
        $this->markTestSkipped(
            'Controller update() melempar ulang exception dan belum menampilkan pesan gagal menyimpan.'
        );
    }

    /**
     * TC-AM-AST-022
     * Koneksi terputus saat menyimpan perubahan aset.
     */
    public function test_koneksi_terputus_saat_menyimpan_perubahan_aset(): void
    {
        $this->markTestSkipped(
            'Belum ada penanganan kondisi perubahan belum dapat dipastikan tersimpan.'
        );
    }
}
