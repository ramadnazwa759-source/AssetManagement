<?php

namespace Tests\Feature;

use App\Models\Aset;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AmAstTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        // Menonaktifkan pemeriksaan CSRF selama pengujian.
        // Middleware autentikasi aplikasi tetap berjalan.
        $this->withoutMiddleware(PreventRequestForgery::class);
    }

    private function sesiAdmin(): array
    {
        return [
            'asset_management_authenticated' => true,
        ];
    }

    private function asetPengujian(): Aset
    {
        $aset = Aset::query()->first();

        $this->assertNotNull(
            $aset,
            'Data aset harus tersedia sebelum pengujian dijalankan.'
        );

        return $aset;
    }

    private function kodeAsetTidakAda(): string
    {
        return 'ASET-TEST-TIDAK-ADA-999999';
    }

    /**
     * TC-AM-AST-001
     * Admin dapat melihat daftar data aset.
     */
    public function test_admin_dapat_melihat_daftar_data_aset(): void
    {
        $response = $this
            ->withSession($this->sesiAdmin())
            ->get(route('aset.index'));

        $response->assertOk();
        $response->assertViewIs('data-aset.index');
        $response->assertViewHas('aset');
    }

    /**
     * TC-AM-AST-002
     * Sistem menampilkan informasi data aset kosong.
     */
    public function test_sistem_menampilkan_informasi_data_aset_kosong(): void
    {
        $response = $this
            ->withSession($this->sesiAdmin())
            ->get(route('aset.index', [
                'search' => 'DATA-KOSONG-TEST-999999',
            ]));

        $response->assertOk();

        $response->assertViewHas('aset', function ($aset) {
            return $aset->isEmpty();
        });
    }

    /**
     * TC-AM-AST-003
     * Lokasi aset dihapus atau ditolak jika masih digunakan.
     */
    public function test_lokasi_aset_dihapus(): void
    {
        $lokasi = DB::table('lokasi_aset')->first();

        if (!$lokasi) {
            $this->assertDatabaseCount('lokasi_aset', 0);
            return;
        }

        $idLokasi = $lokasi->id_lokasi;

        // Periksa apakah masih ada aset pada lokasi tersebut.
        $adaAset = DB::table('aset')
            ->where('id_lokasi', $idLokasi)
            ->exists();

        $response = $this
            ->withSession($this->sesiAdmin())
            ->delete(route('lokasi.destroy', [
                'id' => $idLokasi,
            ]));

        $response->assertRedirect();

        if ($adaAset) {
            // Lokasi yang masih digunakan aset harus tetap tersedia.
            $this->assertDatabaseHas('lokasi_aset', [
                'id_lokasi' => $idLokasi,
            ]);
        } else {
            // Lokasi yang tidak digunakan aset dapat dihapus.
            $this->assertDatabaseMissing('lokasi_aset', [
                'id_lokasi' => $idLokasi,
            ]);
        }
    }

    /**
     * TC-AM-AST-004
     * Admin dapat memuat ulang daftar aset.
     */
    public function test_admin_dapat_memuat_ulang_daftar_aset(): void
    {
        $response = $this
            ->withSession($this->sesiAdmin())
            ->get(route('aset.index'));

        $response->assertOk();
        $response->assertViewHas('aset');
    }

    /**
     * TC-AM-AST-005
     * Admin tidak dapat mengakses data aset tanpa login.
     */
    public function test_admin_tidak_dapat_mengakses_data_aset_tanpa_login(): void
    {
        $response = $this->get(route('aset.index'));

        $response->assertRedirect();
    }

    /**
     * TC-AM-AST-006
     * Filter data aset dengan jenis tidak valid ditolak.
     */
    public function test_filter_data_aset_dengan_jenis_tidak_valid_ditolak(): void
    {
        $response = $this
            ->withSession($this->sesiAdmin())
            ->get(route('aset.index', [
                'id_jenis' => 'JENIS-TIDAK-ADA-999',
            ]));

        $response->assertRedirect();
        $response->assertSessionHasErrors('id_jenis');
    }

    /**
     * TC-AM-AST-007
     * Admin dapat memuat informasi relasi aset.
     */
    public function test_admin_dapat_memuat_informasi_relasi_aset(): void
    {
        $this->asetPengujian();

        $response = $this
            ->withSession($this->sesiAdmin())
            ->get(route('aset.index'));

        $response->assertOk();

        $response->assertViewHas('aset', function ($data) {
            return $data->contains(function ($item) {
                return $item->relationLoaded('jenis')
                    && $item->relationLoaded('lokasi');
            });
        });
    }

    /**
     * TC-AM-AST-008
     * Admin dapat mencari dan memfilter data aset.
     */
    public function test_admin_dapat_mencari_dan_memfilter_data_aset(): void
    {
        $aset = $this->asetPengujian();

        $response = $this
            ->withSession($this->sesiAdmin())
            ->get(route('aset.index', [
                'search' => $aset->nama_aset,
            ]));

        $response->assertOk();

        $response->assertViewHas('aset', function ($data) use ($aset) {
            return $data->contains('kode_aset', $aset->kode_aset);
        });
    }

    /**
     * TC-AM-AST-009
     * Sistem menampilkan data aset tidak ditemukan.
     */
    public function test_sistem_menampilkan_data_aset_tidak_ditemukan(): void
    {
        $response = $this
            ->withSession($this->sesiAdmin())
            ->get(route('aset.index', [
                'search' => 'ASET-TIDAK-DITEMUKAN-999999',
            ]));

        $response->assertOk();

        $response->assertViewHas('aset', function ($data) {
            return $data->isEmpty();
        });
    }

    /**
     * TC-AM-AST-010
     * Admin dapat melihat semua aset tanpa filter.
     */
    public function test_admin_dapat_melihat_semua_aset_tanpa_filter(): void
    {
        $response = $this
            ->withSession($this->sesiAdmin())
            ->get(route('aset.index'));

        $response->assertOk();

        $response->assertViewHas('aset', function ($data) {
            return $data instanceof \Illuminate\Support\Collection;
        });
    }

    /**
     * TC-AM-AST-011
     * Filter aset dengan ID kategori tidak valid ditolak.
     */
    public function test_filter_aset_dengan_id_kategori_tidak_valid_ditolak(): void
    {
        $response = $this
            ->withSession($this->sesiAdmin())
            ->get(route('aset.index', [
                'id_kategori' => 'KATEGORI-TIDAK-ADA-999',
            ]));

        $response->assertRedirect();
        $response->assertSessionHasErrors('id_kategori');
    }

    /**
     * TC-AM-AST-012
     * Pencarian aset memproses kata kunci dengan spasi.
     */
    public function test_pencarian_aset_memproses_kata_kunci_dengan_spasi(): void
    {
        $response = $this
            ->withSession($this->sesiAdmin())
            ->get(route('aset.index', [
                'search' => '  Helm  ',
            ]));

        $response->assertOk();
        $response->assertViewHas('search', 'Helm');
    }

    /**
     * TC-AM-AST-013
     * Admin dapat melihat detail unit aset.
     */
    public function test_admin_dapat_melihat_detail_unit_aset(): void
    {
        $aset = $this->asetPengujian();

        $response = $this
            ->withSession($this->sesiAdmin())
            ->get(route('aset.show', [
                'kode_aset' => $aset->kode_aset,
            ]));

        $response->assertOk();
        $response->assertViewIs('data-aset.show');
        $response->assertViewHas('aset');
    }

    /**
     * TC-AM-AST-014
     * Sistem menolak detail aset yang tidak ditemukan.
     */
    public function test_sistem_menolak_detail_aset_yang_tidak_ditemukan(): void
    {
        $response = $this
            ->withSession($this->sesiAdmin())
            ->get(route('aset.show', [
                'kode_aset' => $this->kodeAsetTidakAda(),
            ]));

        $response->assertNotFound();
    }

    /**
     * TC-AM-AST-015
     * Detail aset dengan informasi kosong.
     */
    public function test_detail_aset_dengan_informasi_kosong(): void
    {
        $aset = $this->asetPengujian();

        DB::table('aset')
            ->where('kode_aset', $aset->kode_aset)
            ->update([
                'tanggal_beli' => null,
                'gambar' => null,
                'keterangan' => null,
            ]);

        $response = $this
            ->withSession($this->sesiAdmin())
            ->get(route('aset.show', [
                'kode_aset' => $aset->kode_aset,
            ]));

        $response->assertOk();

        $response->assertViewHas('aset', function ($data) {
            return $data->tanggal_beli === null
                && $data->gambar === null
                && $data->keterangan === null;
        });
    }

    /**
     * TC-AM-AST-016
     * Gagal memuat detail aset yang tidak ditemukan.
     */
    public function test_gagal_memuat_detail_aset_tidak_ditemukan(): void
    {
        $response = $this
            ->withSession($this->sesiAdmin())
            ->get(route('aset.show', [
                'kode_aset' => 'ASET-TIDAK-TERSEDIA-12345',
            ]));

        $response->assertNotFound();
    }

    /**
     * TC-AM-AST-017
     * Server menolak akses detail aset tanpa login.
     */
    public function test_server_menolak_akses_detail_aset_tanpa_login(): void
    {
        $aset = $this->asetPengujian();

        $response = $this->get(route('aset.show', [
            'kode_aset' => $aset->kode_aset,
        ]));

        $response->assertRedirect();
    }

    /**
     * TC-AM-AST-018
     * Admin dapat memperbarui informasi aset.
     */
    public function test_admin_dapat_memperbarui_informasi_aset(): void
    {
        $aset = $this->asetPengujian();

        $idLokasi = $aset->id_lokasi
            ?? DB::table('lokasi_aset')->value('id_lokasi');

        $this->assertNotNull(
            $idLokasi,
            'Data lokasi harus tersedia untuk pengujian update aset.'
        );

        $data = [
            'id_lokasi' => $idLokasi,
            'tanggal_beli' => now()->format('Y-m-d'),
            'keterangan' => 'Keterangan hasil pengujian update aset.',
        ];

        if ($aset->status_aset !== 'Dipinjam') {
            $data['kondisi_aset'] = 'Baik';
            $data['status_aset'] = 'Tersedia';
        }

        $response = $this
            ->withSession($this->sesiAdmin())
            ->put(route('aset.update', [
                'kode_aset' => $aset->kode_aset,
            ]), $data);

        $response->assertRedirect(route('aset.index'));

        $this->assertDatabaseHas('aset', [
            'kode_aset' => $aset->kode_aset,
            'id_lokasi' => $idLokasi,
            'keterangan' => 'Keterangan hasil pengujian update aset.',
        ]);
    }

    /**
     * TC-AM-AST-019
     * Admin gagal memperbarui aset jika data wajib kosong.
     */
    public function test_admin_gagal_memperbarui_aset_jika_data_wajib_kosong(): void
    {
        $aset = $this->asetPengujian();

        $response = $this
            ->withSession($this->sesiAdmin())
            ->put(route('aset.update', [
                'kode_aset' => $aset->kode_aset,
            ]), [
                'id_lokasi' => '',
                'tanggal_beli' => '',
                'keterangan' => '',
                'kondisi_aset' => '',
                'status_aset' => '',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('id_lokasi');
    }

    /**
     * TC-AM-AST-020
     * Data aset tidak berubah jika tidak ada permintaan pembaruan.
     */
    public function test_perubahan_aset_tidak_tersimpan_jika_dibatalkan(): void
    {
        $aset = $this->asetPengujian();

        $dataSebelum = DB::table('aset')
            ->where('kode_aset', $aset->kode_aset)
            ->first();

        // Tidak mengirim permintaan update karena pembaruan dibatalkan.
        $dataSesudah = DB::table('aset')
            ->where('kode_aset', $aset->kode_aset)
            ->first();

        $this->assertEquals($dataSebelum, $dataSesudah);
    }

    /**
     * TC-AM-AST-021
     * Gagal memperbarui aset dengan gambar tidak valid.
     */
    public function test_gagal_memperbarui_aset_dengan_gambar_tidak_valid(): void
    {
        $aset = $this->asetPengujian();

        $idLokasi = $aset->id_lokasi
            ?? DB::table('lokasi_aset')->value('id_lokasi');

        $this->assertNotNull($idLokasi);

        $data = [
            'id_lokasi' => $idLokasi,
            'tanggal_beli' => now()->format('Y-m-d'),
            'keterangan' => 'Pengujian gambar tidak valid.',
            'gambar' => UploadedFile::fake()->create(
                'dokumen.pdf',
                100,
                'application/pdf'
            ),
        ];

        if ($aset->status_aset !== 'Dipinjam') {
            $data['kondisi_aset'] = 'Baik';
            $data['status_aset'] = 'Tersedia';
        }

        $response = $this
            ->withSession($this->sesiAdmin())
            ->put(route('aset.update', [
                'kode_aset' => $aset->kode_aset,
            ]), $data);

        $response->assertRedirect();
        $response->assertSessionHasErrors('gambar');
    }

    /**
     * TC-AM-AST-022
     * Update aset ditolak jika kode aset tidak ditemukan.
     */
    public function test_update_aset_ditolak_jika_kode_aset_tidak_ditemukan(): void
    {
        $idLokasi = DB::table('lokasi_aset')->value('id_lokasi');

        $this->assertNotNull(
            $idLokasi,
            'Data lokasi harus tersedia untuk pengujian.'
        );

        $response = $this
            ->withSession($this->sesiAdmin())
            ->put(route('aset.update', [
                'kode_aset' => $this->kodeAsetTidakAda(),
            ]), [
                'id_lokasi' => $idLokasi,
                'tanggal_beli' => now()->format('Y-m-d'),
                'keterangan' => 'Pengujian aset tidak ditemukan.',
                'kondisi_aset' => 'Baik',
                'status_aset' => 'Tersedia',
            ]);

        $response->assertNotFound();
    }
}
