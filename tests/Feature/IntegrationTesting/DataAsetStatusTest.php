<?php

namespace Tests\Feature\IntegrationTesting;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Aset;
use App\Models\JenisAset;
use App\Models\KategoriAset;
use App\Models\SubKategoriAset;

class JenisAsetDataAsetStatusTest extends TestCase
{
    use RefreshDatabase;

    private function loginAdmin(): static
    {
        return $this->withSession([
            'asset_management_authenticated' => true,
        ]);
    }

    private function buatSubKategori(): SubKategoriAset
    {
        $kategori = KategoriAset::create([
            'id_kategori' => 'KAT-001',
            'nama_kategori' => 'Perlengkapan',
            'deskripsi' => 'Kategori pengujian',
        ]);

        return SubKategoriAset::create([
            'id_sub_kategori' => 'SUB-001',
            'id_kategori' => $kategori->id_kategori,
            'nama_sub_kategori' => 'Perlengkapan Keselamatan',
            'deskripsi' => 'Sub kategori pengujian',
        ]);
    }

    private function buatJenis(
        string $nama = 'Helm Safety',
        string $status = 'Aktif',
        int $stok = 2
    ): JenisAset {
        $subKategori = SubKategoriAset::first()
            ?? $this->buatSubKategori();

        $nomor = JenisAset::count() + 1;
        $idJenis = 'JA-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);

        $prefix = strtoupper(substr(
            preg_replace('/[^A-Za-z0-9]/', '', $nama),
            0,
            3
        ));

        $jenis = JenisAset::create([
            'id_jenis' => $idJenis,
            'id_sub_kategori_aset' => $subKategori->id_sub_kategori,
            'nama_jenis' => $nama,
            'stok' => $stok,
            'status_jenis' => $status,
            'deskripsi' => 'Data pengujian',
        ]);

        for ($i = 1; $i <= $stok; $i++) {
            Aset::create([
                'kode_aset' => $prefix . str_pad($i, 2, '0', STR_PAD_LEFT),
                'id_jenis' => $jenis->id_jenis,
                'id_lokasi' => null,
                'nama_aset' => $nama,
                'tanggal_beli' => null,
                'status_aset' => $status === 'Aktif'
                    ? 'Tersedia'
                    : 'Nonaktif',
                'gambar' => null,
                'keterangan' => null,
            ]);
        }

        return $jenis;
    }

    /**
     * IT-15: Menonaktifkan Jenis Aset dan unit Data Aset terkait.
     */
    public function test_it_15_menonaktifkan_jenis_dan_unit_aset_terkait(): void
    {
        $jenis = $this->buatJenis('Helm Safety', 'Aktif', 2);

        $response = $this->loginAdmin()
            ->patch(route('jenis-aset.status', $jenis->id_jenis));

        $response->assertRedirect(route('jenis-aset.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('jenis_aset', [
            'id_jenis' => $jenis->id_jenis,
            'status_jenis' => 'Nonaktif',
        ]);

        $this->assertSame(
            2,
            Aset::where('id_jenis', $jenis->id_jenis)
                ->where('status_aset', 'Nonaktif')
                ->count()
        );

        $this->assertSame(
            0,
            Aset::where('id_jenis', $jenis->id_jenis)
                ->where('status_aset', 'Tersedia')
                ->count()
        );
    }

    /**
     * IT-15: Menguji pengiriman status yang tidak valid.
     */
    public function test_it_15_menguji_input_status_rusak_semua(): void
    {
        $jenis = $this->buatJenis('Helm Safety', 'Aktif', 2);

        $response = $this->loginAdmin()
            ->patch(route('jenis-aset.status', $jenis->id_jenis), [
                'status_jenis' => 'Rusak Semua',
            ]);

        $response->assertRedirect(route('jenis-aset.index'));

        /*
         * Controller saat ini mengabaikan input status_jenis.
         * Endpoint PATCH tetap menjalankan toggle status.
         * Jadi status Jenis Aset berubah menjadi Nonaktif.
         */
        $this->assertSame(
            'Nonaktif',
            $jenis->fresh()->status_jenis
        );

        $this->assertSame(
            2,
            Aset::where('id_jenis', $jenis->id_jenis)
                ->where('status_aset', 'Nonaktif')
                ->count()
        );
    }
}