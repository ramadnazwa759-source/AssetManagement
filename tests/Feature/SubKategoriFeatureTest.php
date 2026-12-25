<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\KategoriAset;
use App\Models\SubKategoriAset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SubKategoriFeatureTest extends TestCase
{
    use RefreshDatabase;

    private const DB_TESTING = 'asset_management_testing';

    protected function beforeRefreshingDatabase()
    {
        $namaDb = DB::connection()->getDatabaseName();

        if (app()->environment() !== 'testing' || $namaDb !== self::DB_TESTING) {
            throw new \RuntimeException(
                'Pengujian hanya boleh dijalankan pada database asset_management_testing.'
            );
        }
    }

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Testing',
            'email' => 'admin.testing@example.com',
            'password' => bcrypt('password'),
        ]);

        Storage::fake('public');
    }

    private function sesiAdmin(): static
    {
        return $this->actingAs($this->admin)->withSession([
            'asset_management_authenticated' => true,
            'user_id' => $this->admin->id,
        ]);
    }

    private function buatKategori(string $nama = 'Kategori Testing'): KategoriAset
    {
        return KategoriAset::create([
            'id_kategori' => 'KAT-' . str_pad(
                (string) (KategoriAset::count() + 1),
                2,
                '0',
                STR_PAD_LEFT
            ),
            'nama_kategori' => $nama,
            'deskripsi' => 'Deskripsi kategori testing',
        ]);
    }

    private function buatSubKategori(
        string $idKategori,
        string $nama = 'Subkategori Testing'
    ): SubKategoriAset {
        return SubKategoriAset::create([
            'id_sub_kategori' => 'SUB-' . str_pad(
                (string) (SubKategoriAset::count() + 1),
                2,
                '0',
                STR_PAD_LEFT
            ),
            'id_kategori' => $idKategori,
            'nama_sub_kategori' => $nama,
            'gambar' => null,
            'deskripsi' => 'Deskripsi subkategori testing',
        ]);
    }

    public function test_admin_dapat_melihat_daftar_subkategori(): void
    {
        $kategori = $this->buatKategori();
        $subKategori = $this->buatSubKategori($kategori->id_kategori);

        $response = $this->sesiAdmin()->get(
            route('kategori.sub-kategori.index', $kategori->id_kategori)
        );

        $response->assertOk()
            ->assertViewIs('sub-kategori.index')
            ->assertViewHas('kategori')
            ->assertViewHas('subKategori', function ($data) use ($subKategori) {
                return $data->contains('id_sub_kategori', $subKategori->id_sub_kategori);
            });
    }

    public function test_daftar_subkategori_hanya_menampilkan_data_kategori_induknya(): void
    {
        $kategoriPertama = $this->buatKategori('Kategori Pertama');
        $kategoriKedua = $this->buatKategori('Kategori Kedua');

        $subPertama = $this->buatSubKategori(
            $kategoriPertama->id_kategori,
            'Subkategori Pertama'
        );

        $subKedua = $this->buatSubKategori(
            $kategoriKedua->id_kategori,
            'Subkategori Kedua'
        );

        $response = $this->sesiAdmin()->get(
            route('kategori.sub-kategori.index', $kategoriPertama->id_kategori)
        );

        $response->assertOk()
            ->assertViewHas('subKategori', function ($data) use ($subPertama, $subKedua) {
                return $data->contains('id_sub_kategori', $subPertama->id_sub_kategori)
                    && !$data->contains('id_sub_kategori', $subKedua->id_sub_kategori);
            });
    }

    public function test_pencarian_subkategori_berjalan(): void
    {
        $kategori = $this->buatKategori();

        $ditemukan = $this->buatSubKategori(
            $kategori->id_kategori,
            'Peralatan Rafting'
        );

        $this->buatSubKategori(
            $kategori->id_kategori,
            'Perlengkapan Camping'
        );

        $response = $this->sesiAdmin()->get(
            route('kategori.sub-kategori.index', $kategori->id_kategori)
                . '?search=Rafting'
        );

        $response->assertOk()
            ->assertViewHas('subKategori', function ($data) use ($ditemukan) {
                return $data->count() === 1
                    && $data->contains('id_sub_kategori', $ditemukan->id_sub_kategori);
            });
    }

    public function test_form_tambah_subkategori_dapat_ditampilkan(): void
    {
        $kategori = $this->buatKategori();

        $response = $this->sesiAdmin()->get(
            route('kategori.sub-kategori.create', $kategori->id_kategori)
        );

        $response->assertOk()
            ->assertViewIs('sub-kategori.create')
            ->assertViewHas('kategori');
    }

    public function test_admin_dapat_menambahkan_subkategori(): void
    {
        $kategori = $this->buatKategori();

        $response = $this->sesiAdmin()->post(
            route('kategori.sub-kategori.store', $kategori->id_kategori),
            [
                'nama_sub_kategori' => 'Peralatan Rafting',
                'deskripsi' => 'Peralatan untuk kegiatan rafting',
            ]
        );

        $response->assertRedirect(
            route('kategori.sub-kategori.index', $kategori->id_kategori)
        );

        $this->assertDatabaseHas('sub_kategori_aset', [
            'id_kategori' => $kategori->id_kategori,
            'nama_sub_kategori' => 'Peralatan Rafting',
            'deskripsi' => 'Peralatan untuk kegiatan rafting',
        ]);
    }

    public function test_penambahan_subkategori_ditolak_jika_nama_kosong(): void
    {
        $kategori = $this->buatKategori();

        $response = $this->sesiAdmin()->post(
            route('kategori.sub-kategori.store', $kategori->id_kategori),
            [
                'nama_sub_kategori' => '',
                'deskripsi' => 'Deskripsi testing',
            ]
        );

        $response->assertSessionHasErrors('nama_sub_kategori');

        $this->assertDatabaseCount('sub_kategori_aset', 0);
    }

    public function test_admin_dapat_mengunggah_gambar_subkategori(): void
    {
        $kategori = $this->buatKategori();
        $gambar = UploadedFile::fake()->image('peralatan.jpg');

        $response = $this->sesiAdmin()->post(
            route('kategori.sub-kategori.store', $kategori->id_kategori),
            [
                'nama_sub_kategori' => 'Peralatan Rafting',
                'deskripsi' => 'Peralatan rafting',
                'gambar' => $gambar,
            ]
        );

        $response->assertRedirect(
            route('kategori.sub-kategori.index', $kategori->id_kategori)
        );

        $subKategori = SubKategoriAset::where(
            'nama_sub_kategori',
            'Peralatan Rafting'
        )->firstOrFail();

        $this->assertNotNull($subKategori->gambar);

        Storage::disk('public')->assertExists($subKategori->gambar);
    }

    public function test_penambahan_subkategori_ditolak_jika_format_gambar_tidak_valid(): void
    {
        $kategori = $this->buatKategori();
        $file = UploadedFile::fake()->create(
            'dokumen.pdf',
            100,
            'application/pdf'
        );

        $response = $this->sesiAdmin()->post(
            route('kategori.sub-kategori.store', $kategori->id_kategori),
            [
                'nama_sub_kategori' => 'Peralatan Rafting',
                'deskripsi' => 'Peralatan rafting',
                'gambar' => $file,
            ]
        );

        $response->assertSessionHasErrors('gambar');

        $this->assertDatabaseCount('sub_kategori_aset', 0);
    }

    public function test_form_edit_subkategori_dapat_ditampilkan(): void
    {
        $kategori = $this->buatKategori();
        $subKategori = $this->buatSubKategori($kategori->id_kategori);

        $response = $this->sesiAdmin()->get(
            route('kategori.sub-kategori.edit', [
                $kategori->id_kategori,
                $subKategori->id_sub_kategori,
            ])
        );

        $response->assertOk()
            ->assertViewIs('sub-kategori.update')
            ->assertViewHas('kategori')
            ->assertViewHas('subKategori');
    }

    public function test_admin_dapat_mengubah_subkategori(): void
    {
        $kategori = $this->buatKategori();
        $subKategori = $this->buatSubKategori($kategori->id_kategori);

        $response = $this->sesiAdmin()->put(
            route('kategori.sub-kategori.update', [
                $kategori->id_kategori,
                $subKategori->id_sub_kategori,
            ]),
            [
                'nama_sub_kategori' => 'Peralatan Rafting Baru',
                'deskripsi' => 'Deskripsi yang sudah diperbarui',
            ]
        );

        $response->assertRedirect(
            route('kategori.sub-kategori.index', $kategori->id_kategori)
        );

        $this->assertDatabaseHas('sub_kategori_aset', [
            'id_sub_kategori' => $subKategori->id_sub_kategori,
            'id_kategori' => $kategori->id_kategori,
            'nama_sub_kategori' => 'Peralatan Rafting Baru',
            'deskripsi' => 'Deskripsi yang sudah diperbarui',
        ]);
    }

    public function test_subkategori_tidak_dapat_diedit_dari_kategori_induk_yang_salah(): void
    {
        $kategoriPertama = $this->buatKategori('Kategori Pertama');
        $kategoriKedua = $this->buatKategori('Kategori Kedua');

        $subKategori = $this->buatSubKategori($kategoriPertama->id_kategori);

        $response = $this->sesiAdmin()->get(
            route('kategori.sub-kategori.edit', [
                $kategoriKedua->id_kategori,
                $subKategori->id_sub_kategori,
            ])
        );

        $response->assertNotFound();
    }

    public function test_subkategori_tidak_dapat_diubah_dari_kategori_induk_yang_salah(): void
    {
        $kategoriPertama = $this->buatKategori('Kategori Pertama');
        $kategoriKedua = $this->buatKategori('Kategori Kedua');

        $subKategori = $this->buatSubKategori($kategoriPertama->id_kategori);

        $response = $this->sesiAdmin()->put(
            route('kategori.sub-kategori.update', [
                $kategoriKedua->id_kategori,
                $subKategori->id_sub_kategori,
            ]),
            [
                'nama_sub_kategori' => 'Nama yang Diubah',
                'deskripsi' => 'Deskripsi baru',
            ]
        );

        $response->assertNotFound();

        $this->assertDatabaseHas('sub_kategori_aset', [
            'id_sub_kategori' => $subKategori->id_sub_kategori,
            'nama_sub_kategori' => 'Subkategori Testing',
        ]);
    }

    public function test_subkategori_tidak_dapat_ditambahkan_jika_kategori_induk_tidak_ditemukan(): void
    {
        $response = $this->sesiAdmin()->post(
            route('kategori.sub-kategori.store', 'KAT-TIDAK-ADA'),
            [
                'nama_sub_kategori' => 'Peralatan Rafting',
                'deskripsi' => 'Deskripsi testing',
            ]
        );

        $response->assertNotFound();

        $this->assertDatabaseCount('sub_kategori_aset', 0);
    }
}
