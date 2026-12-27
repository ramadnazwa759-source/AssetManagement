<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\KategoriAset;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AmKatTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat session admin untuk pengujian.
     */
    private function sesiAdmin(): array
    {
        return [
            'asset_management_authenticated' => true,
        ];
    }

    /**
     * Membuat data kategori untuk kebutuhan pengujian.
     */
    private function buatKategori(
        string $id,
        string $nama,
        ?string $deskripsi = null
    ): KategoriAset {
        return KategoriAset::create([
            'id_kategori' => $id,
            'nama_kategori' => $nama,
            'deskripsi' => $deskripsi,
        ]);
    }

    // =====================================================
    // TC-AM-KAT-001
    // Menampilkan daftar kategori aset
    // =====================================================

    public function test_admin_dapat_melihat_daftar_kategori_aset(): void
    {
        $this->buatKategori(
            'KAT-01',
            'Perlengkapan Wisata',
            'Peralatan yang digunakan untuk kegiatan wisata'
        );

        $this->buatKategori(
            'KAT-02',
            'Peralatan Kebersihan',
            'Peralatan untuk menjaga kebersihan area wisata'
        );

        $response = $this->withSession($this->sesiAdmin())
            ->get(route('kategori.index'));

        $response->assertOk();

        $response->assertViewHas('kategori', function ($kategori) {
            return $kategori->count() === 2;
        });

        $response->assertSee('Perlengkapan Wisata');
        $response->assertSee('Peralatan Kebersihan');
    }

    // =====================================================
    // TC-AM-KAT-002
    // Menampilkan tombol aksi pada daftar kategori aset
    // =====================================================

    public function test_daftar_kategori_menampilkan_kontrol_aksi(): void
    {
        $this->buatKategori(
            'KAT-01',
            'Perlengkapan Keselamatan'
        );

        $response = $this->withSession($this->sesiAdmin())
            ->get(route('kategori.index'));

        $response->assertOk();

        // Memastikan tersedia jalur menuju halaman tambah kategori.
        $response->assertSee(route('kategori.create'), false);

        // Memastikan tersedia jalur menuju halaman ubah kategori.
        $response->assertSee(
            route('kategori.edit', ['id' => 'KAT-01']),
            false
        );

        // Memastikan tersedia form atau jalur pencarian kategori.
        $response->assertSee('name="search"', false);
    }

    // =====================================================
    // TC-AM-KAT-003
    // Menampilkan informasi ketika data kategori kosong
    // =====================================================

    public function test_sistem_menampilkan_halaman_kategori_ketika_data_kosong(): void
    {
        $response = $this->withSession($this->sesiAdmin())
            ->get(route('kategori.index'));

        $response->assertOk();

        $response->assertViewHas('kategori', function ($kategori) {
            return $kategori->isEmpty();
        });

        $response->assertViewHas('subKategori', function ($subKategori) {
            return $subKategori->isEmpty();
        });
    }

    // =====================================================
    // TC-AM-KAT-004
    // Menambahkan kategori aset dengan nama valid
    // =====================================================

    public function test_admin_dapat_menambahkan_kategori_dengan_nama_valid(): void
    {
        $response = $this->withSession($this->sesiAdmin())
            ->post(route('kategori.store'), [
                'nama_kategori' => 'Perlengkapan Wisata',
                'deskripsi' => 'Peralatan yang digunakan untuk mendukung kegiatan wisata Kalisawah',
            ]);

        $response->assertRedirect(route('kategori.index'));

        $response->assertSessionHas(
            'success',
            'Kategori berhasil ditambahkan.'
        );

        $this->assertDatabaseHas('kategori_aset', [
            'id_kategori' => 'KAT-01',
            'nama_kategori' => 'Perlengkapan Wisata',
            'deskripsi' => 'Peralatan yang digunakan untuk mendukung kegiatan wisata Kalisawah',
        ]);
    }

    // =====================================================
    // TC-AM-KAT-005
    // Kategori baru tersedia sebagai pilihan kategori induk
    // subkategori
    // =====================================================

    public function test_kategori_baru_tersedia_sebagai_pilihan_kategori_induk_subkategori(): void
    {
        $this->withSession($this->sesiAdmin())
            ->post(route('kategori.store'), [
                'nama_kategori' => 'Peralatan Area Wisata',
                'deskripsi' => 'Peralatan untuk mendukung operasional area wisata Kalisawah',
            ])
            ->assertRedirect(route('kategori.index'));

        $kategori = KategoriAset::where(
            'nama_kategori',
            'Peralatan Area Wisata'
        )->first();

        $this->assertNotNull($kategori);

        // Membuka halaman tambah subkategori untuk kategori tersebut.
        $response = $this->withSession($this->sesiAdmin())
            ->get(route('kategori.sub-kategori.create', [
                'id_kategori' => $kategori->id_kategori,
            ]));

        $response->assertOk();

        // Memastikan kategori baru ditampilkan pada halaman subkategori.
        $response->assertSee('Peralatan Area Wisata');
    }

    // =====================================================
    // TC-AM-KAT-006
    // Menambahkan kategori aset dengan nama kosong
    // =====================================================

    public function test_admin_gagal_menambahkan_kategori_dengan_nama_kosong(): void
    {
        $response = $this->withSession($this->sesiAdmin())
            ->from(route('kategori.create'))
            ->post(route('kategori.store'), [
                'nama_kategori' => '',
                'deskripsi' => 'Peralatan pendukung kegiatan wisata',
            ]);

        $response->assertRedirect(route('kategori.create'));

        $response->assertSessionHasErrors('nama_kategori');

        $this->assertDatabaseMissing('kategori_aset', [
            'nama_kategori' => '',
        ]);

        $this->assertDatabaseCount('kategori_aset', 0);
    }

    // =====================================================
    // TC-AM-KAT-007
    // Mengubah kategori aset dengan nama valid
    // =====================================================

    public function test_admin_dapat_mengubah_kategori_dengan_nama_valid(): void
    {
        $this->buatKategori(
            'KAT-01',
            'Perlengkapan Lama',
            'Peralatan pendukung wisata'
        );

        $response = $this->withSession($this->sesiAdmin())
            ->put(route('kategori.update', [
                'id' => 'KAT-01',
            ]), [
                'nama_kategori' => 'Perlengkapan Keselamatan',
                'deskripsi' => 'Peralatan untuk menunjang keselamatan pengunjung',
            ]);

        $response->assertRedirect(route('kategori.index'));

        $response->assertSessionHas(
            'success',
            'Kategori berhasil diubah.'
        );

        $this->assertDatabaseHas('kategori_aset', [
            'id_kategori' => 'KAT-01',
            'nama_kategori' => 'Perlengkapan Keselamatan',
            'deskripsi' => 'Peralatan untuk menunjang keselamatan pengunjung',
        ]);

        $this->assertDatabaseMissing('kategori_aset', [
            'id_kategori' => 'KAT-01',
            'nama_kategori' => 'Perlengkapan Lama',
        ]);
    }

    // =====================================================
    // TC-AM-KAT-008
    // Mengubah kategori aset dengan nama kosong
    // =====================================================

    public function test_admin_gagal_mengubah_kategori_dengan_nama_kosong(): void
    {
        $this->buatKategori(
            'KAT-01',
            'Perlengkapan Wisata',
            'Peralatan pendukung kegiatan wisata'
        );

        $response = $this->withSession($this->sesiAdmin())
            ->from(route('kategori.edit', [
                'id' => 'KAT-01',
            ]))
            ->put(route('kategori.update', [
                'id' => 'KAT-01',
            ]), [
                'nama_kategori' => '',
                'deskripsi' => 'Deskripsi yang diubah',
            ]);

        $response->assertRedirect(
            route('kategori.edit', ['id' => 'KAT-01'])
        );

        $response->assertSessionHasErrors('nama_kategori');

        // Memastikan nama dan deskripsi awal tidak berubah.
        $this->assertDatabaseHas('kategori_aset', [
            'id_kategori' => 'KAT-01',
            'nama_kategori' => 'Perlengkapan Wisata',
            'deskripsi' => 'Peralatan pendukung kegiatan wisata',
        ]);
    }

    // =====================================================
    // TC-AM-KAT-009
    // Mencari kategori aset dengan kata kunci yang sesuai
    // =====================================================

    public function test_admin_dapat_mencari_kategori_dengan_kata_kunci_sesuai(): void
    {
        $this->buatKategori('KAT-01', 'Perlengkapan Wisata');
        $this->buatKategori('KAT-02', 'Peralatan Kebersihan');
        $this->buatKategori('KAT-03', 'Perlengkapan Keselamatan');

        $response = $this->withSession($this->sesiAdmin())
            ->get(route('kategori.index', [
                'search' => 'Perlengkapan Wisata',
            ]));

        $response->assertOk();

        $response->assertViewHas('kategori', function ($kategori) {
            return $kategori->count() === 1
                && $kategori->first()->nama_kategori === 'Perlengkapan Wisata';
        });

        $response->assertSee('Perlengkapan Wisata');
        $response->assertDontSee('Peralatan Kebersihan');
        $response->assertDontSee('Perlengkapan Keselamatan');
    }

    // =====================================================
    // TC-AM-KAT-010
    // Mencari kategori aset yang tidak ditemukan
    // =====================================================

    public function test_sistem_menampilkan_kategori_kosong_jika_pencarian_tidak_ditemukan(): void
    {
        $this->buatKategori('KAT-01', 'Perlengkapan Wisata');
        $this->buatKategori('KAT-02', 'Peralatan Kebersihan');

        $response = $this->withSession($this->sesiAdmin())
            ->get(route('kategori.index', [
                'search' => 'KategoriTidakDitemukan999',
            ]));

        $response->assertOk();

        $response->assertViewHas('kategori', function ($kategori) {
            return $kategori->isEmpty();
        });

        $response->assertDontSee('Perlengkapan Wisata');
        $response->assertDontSee('Peralatan Kebersihan');
    }
}