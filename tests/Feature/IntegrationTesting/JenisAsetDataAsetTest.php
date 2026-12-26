<?php

namespace Tests\Feature\IntegrationTesting;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use App\Models\Aset;
use App\Models\JenisAset;
use App\Models\KategoriAset;
use App\Models\SubKategoriAset;
use RuntimeException;

class JenisAsetDataAsetTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Login sebagai admin.
     */
    private function loginAdmin(): static
    {
        return $this->withSession([
            'asset_management_authenticated' => true,
        ]);
    }

    /**
     * Membuat kategori dan subkategori untuk pengujian.
     */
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

    /**
     * Menyiapkan data jenis aset.
     */
    private function dataJenis(array $tambahan = []): array
    {
        $subKategori = SubKategoriAset::first()
            ?? $this->buatSubKategori();

        return array_merge([
            'id_sub_kategori_aset' => $subKategori->id_sub_kategori,
            'nama_jenis' => 'Pelampung',
            'stok' => 2,
            'deskripsi' => 'Pelampung untuk kegiatan rafting',
        ], $tambahan);
    }

    /**
     * IT-14 Kondisi 1:
     * Penambahan Jenis Aset berhasil membuat dua unit Data Aset.
     */
    public function test_it_14_jenis_aset_berhasil_membuat_dua_unit_aset(): void
    {
        $data = $this->dataJenis([
            'nama_jenis' => 'Life Jacket',
            'stok' => 2,
        ]);

        $response = $this->loginAdmin()
            ->post(route('jenis-aset.store'), $data);

        $response->assertRedirect(route('jenis-aset.index'));

        $response->assertSessionHas(
            'success',
            'Jenis aset berhasil ditambahkan.'
        );

        $this->assertDatabaseHas('jenis_aset', [
            'nama_jenis' => 'Life Jacket',
            'stok' => 2,
        ]);

        $jenis = JenisAset::where(
            'nama_jenis',
            'Life Jacket'
        )->first();

        $this->assertNotNull($jenis);

        $this->assertSame(2, $jenis->aset()->count());

        $this->assertSame(
            2,
            Aset::where('id_jenis', $jenis->id_jenis)->count()
        );
    }

    /**
     * IT-14 Kondisi 2:
     * Kegagalan pembuatan unit aset harus membatalkan transaksi.
     */
    public function test_it_14_kegagalan_membuat_unit_aset_melakukan_rollback(): void
    {
        Event::listen(
            'eloquent.creating: ' . Aset::class,
            function () {
                throw new RuntimeException(
                    'Simulasi kegagalan membuat unit aset.'
                );
            }
        );

        try {
            $this->withoutExceptionHandling();

            $this->loginAdmin()->post(
                route('jenis-aset.store'),
                $this->dataJenis([
                    'nama_jenis' => 'Life Jacket',
                    'stok' => 2,
                ])
            );

            $this->fail(
                'Seharusnya terjadi kegagalan penyimpanan.'
            );
        } catch (RuntimeException $e) {
            $this->assertSame(
                'Simulasi kegagalan membuat unit aset.',
                $e->getMessage()
            );
        } finally {
            Event::forget(
                'eloquent.creating: ' . Aset::class
            );
        }

        $this->assertDatabaseMissing('jenis_aset', [
            'nama_jenis' => 'Life Jacket',
        ]);

        $this->assertDatabaseCount('aset', 0);
    }
}
