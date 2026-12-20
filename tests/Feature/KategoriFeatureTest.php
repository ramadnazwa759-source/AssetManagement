<?php

namespace Tests\Feature;

use App\Models\KategoriAset;
use App\Models\SubKategoriAset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class KategoriFeatureTest extends TestCase
{
    use RefreshDatabase;

    /** Database khusus pengujian. */
    private const DB_TESTING = 'asset_management_testing';

    private User $admin;

    protected function beforeRefreshingDatabase()
    {
        $namaDb = DB::connection()->getDatabaseName();

        if (
            app()->environment() !== 'testing' ||
            $namaDb !== self::DB_TESTING
        ) {
            throw new \RuntimeException(
                "TEST DIHENTIKAN: database yang terbaca adalah '{$namaDb}', "
                . "bukan '" . self::DB_TESTING . "'. "
                . 'Periksa .env.testing dan phpunit.xml.'
            );
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::query()->create([
            'name' => 'Admin Uji',
            'email' => 'admin-kategori@example.test',
            'password' => 'Testing123!',
        ]);
    }

    // =====================================================
    // TC-KAT-001: Menampilkan daftar kategori
    // =====================================================

    public function test_admin_dapat_melihat_daftar_kategori(): void
    {
        $kategori = $this->buatKategori('Alat Keselamatan');

        $response = $this->sesiAdmin()
            ->get(route('kategori.index'));

        $response->assertOk()
            ->assertViewIs('kategori.index')
            ->assertViewHas('kategori', function ($data) use ($kategori) {
                return $data->contains('id_kategori', $kategori->id_kategori);
            });
    }

    // =====================================================
    // TC-KAT-002: Pencarian kategori
    // =====================================================

    public function test_pencarian_kategori_menampilkan_data_yang_sesuai(): void
    {
        $sesuai = $this->buatKategori('Alat Keselamatan');
        $tidakSesuai = $this->buatKategori('Peralatan Dapur');

        $response = $this->sesiAdmin()
            ->get(route('kategori.index', ['search' => 'Keselamatan']));

        $response->assertOk()
            ->assertViewHas('kategori', function ($data) use ($sesuai, $tidakSesuai) {
                return $data->contains('id_kategori', $sesuai->id_kategori)
                    && !$data->contains('id_kategori', $tidakSesuai->id_kategori);
            });
    }

    // =====================================================
    // TC-KAT-003: Menampilkan form tambah kategori
    // =====================================================

    public function test_form_tambah_kategori_dapat_ditampilkan(): void
    {
        $response = $this->sesiAdmin()
            ->get(route('kategori.create'));

        $response->assertOk()
            ->assertViewIs('kategori.create')
            ->assertViewHas('idKategoriBaru', 'KAT-01');
    }

    // =====================================================
    // TC-KAT-004: Menambah kategori valid
    // =====================================================

    public function test_admin_dapat_menambahkan_kategori_valid(): void
    {
        $response = $this->sesiAdmin()
            ->from(route('kategori.create'))
            ->post(route('kategori.store'), [
                'nama_kategori' => 'Perlengkapan Keselamatan',
                'deskripsi' => 'Kategori perlengkapan keselamatan wisata.',
            ]);

        $response->assertRedirect(route('kategori.index'))
            ->assertSessionHas('success', 'Kategori berhasil ditambahkan.');

        $this->assertDatabaseHas('kategori_aset', [
            'id_kategori' => 'KAT-01',
            'nama_kategori' => 'Perlengkapan Keselamatan',
            'deskripsi' => 'Kategori perlengkapan keselamatan wisata.',
        ]);
    }

    // =====================================================
    // TC-KAT-005: Nama kategori kosong
    // =====================================================

    public function test_penambahan_kategori_ditolak_jika_nama_kosong(): void
    {
        $response = $this->sesiAdmin()
            ->from(route('kategori.create'))
            ->post(route('kategori.store'), [
                'nama_kategori' => '',
                'deskripsi' => null,
            ]);

        $response->assertSessionHasErrors('nama_kategori');

        $this->assertDatabaseCount('kategori_aset', 0);
    }

    // =====================================================
    // TC-KAT-006: Nama kategori duplikat
    // =====================================================

    public function test_penambahan_kategori_ditolak_jika_nama_duplikat(): void
    {
        $this->buatKategori('Alat Keselamatan');

        $response = $this->sesiAdmin()
            ->from(route('kategori.create'))
            ->post(route('kategori.store'), [
                'nama_kategori' => 'Alat Keselamatan',
                'deskripsi' => null,
            ]);

        $response->assertSessionHasErrors('nama_kategori');

        $this->assertDatabaseCount('kategori_aset', 1);
    }

    // =====================================================
    // TC-KAT-007: Nama kategori kurang dari 3 karakter
    // =====================================================

    public function test_penambahan_kategori_ditolak_jika_nama_kurang_dari_tiga_karakter(): void
    {
        $response = $this->sesiAdmin()
            ->from(route('kategori.create'))
            ->post(route('kategori.store'), [
                'nama_kategori' => 'AB',
                'deskripsi' => null,
            ]);

        $response->assertSessionHasErrors('nama_kategori');

        $this->assertDatabaseCount('kategori_aset', 0);
    }

    // =====================================================
    // TC-KAT-008: Nama kategori hanya simbol
    // =====================================================

    public function test_penambahan_kategori_ditolak_jika_nama_hanya_simbol(): void
    {
        $response = $this->sesiAdmin()
            ->from(route('kategori.create'))
            ->post(route('kategori.store'), [
                'nama_kategori' => '@#$%',
                'deskripsi' => null,
            ]);

        $response->assertSessionHasErrors('nama_kategori');

        $this->assertDatabaseCount('kategori_aset', 0);
    }

    // =====================================================
    // TC-KAT-009: Menampilkan detail kategori
    // =====================================================

    public function test_admin_dapat_melihat_detail_kategori_dan_subkategori(): void
    {
        $kategori = $this->buatKategori('Alat Keselamatan');

        $subKategori = $this->buatSubKategori(
            $kategori->id_kategori,
            'Perlengkapan Pelindung'
        );

        $response = $this->sesiAdmin()
            ->get(route('kategori.show', $kategori->id_kategori));

        $response->assertOk()
            ->assertViewIs('kategori.show')
            ->assertViewHas('kategori', function ($data) use ($kategori) {
                return $data->id_kategori === $kategori->id_kategori;
            })
            ->assertViewHas('subKategori', function ($data) use ($subKategori) {
                return $data->contains(
                    'id_sub_kategori',
                    $subKategori->id_sub_kategori
                );
            });
    }

    // =====================================================
    // TC-KAT-010: Menampilkan form edit kategori
    // =====================================================

    public function test_form_edit_kategori_dapat_ditampilkan(): void
    {
        $kategori = $this->buatKategori('Alat Keselamatan');

        $response = $this->sesiAdmin()
            ->get(route('kategori.edit', $kategori->id_kategori));

        $response->assertOk()
            ->assertViewIs('kategori.update')
            ->assertViewHas('kategori', function ($data) use ($kategori) {
                return $data->id_kategori === $kategori->id_kategori;
            });
    }

    // =====================================================
    // TC-KAT-011: Mengubah kategori
    // =====================================================

    public function test_admin_dapat_mengubah_kategori(): void
    {
        $kategori = $this->buatKategori('Alat Keselamatan');

        $response = $this->sesiAdmin()
            ->from(route('kategori.edit', $kategori->id_kategori))
            ->put(route('kategori.update', $kategori->id_kategori), [
                'nama_kategori' => 'Perlengkapan Wisata',
                'deskripsi' => 'Kategori perlengkapan wisata.',
            ]);

        $response->assertRedirect(route('kategori.index'))
            ->assertSessionHas('success', 'Kategori berhasil diubah.');

        $this->assertDatabaseHas('kategori_aset', [
            'id_kategori' => $kategori->id_kategori,
            'nama_kategori' => 'Perlengkapan Wisata',
            'deskripsi' => 'Kategori perlengkapan wisata.',
        ]);
    }

    // =====================================================
    // TC-KAT-012: Nama duplikat saat mengubah kategori
    // =====================================================

    public function test_perubahan_kategori_ditolak_jika_nama_duplikat(): void
    {
        $kategori1 = $this->buatKategori('Alat Keselamatan', 'KAT-01');
        $kategori2 = $this->buatKategori('Peralatan Dapur', 'KAT-02');

        $response = $this->sesiAdmin()
            ->from(route('kategori.edit', $kategori2->id_kategori))
            ->put(route('kategori.update', $kategori2->id_kategori), [
                'nama_kategori' => 'Alat Keselamatan',
                'deskripsi' => null,
            ]);

        $response->assertSessionHasErrors('nama_kategori');

        $this->assertDatabaseHas('kategori_aset', [
            'id_kategori' => $kategori1->id_kategori,
            'nama_kategori' => 'Alat Keselamatan',
        ]);

        $this->assertDatabaseHas('kategori_aset', [
            'id_kategori' => $kategori2->id_kategori,
            'nama_kategori' => 'Peralatan Dapur',
        ]);
    }

    // =====================================================
    // TC-KAT-013: Kategori tidak ditemukan
    // =====================================================

    public function test_detail_kategori_tidak_ditemukan_menghasilkan_404(): void
    {
        $response = $this->sesiAdmin()
            ->get(route('kategori.show', 'KAT-99'));

        $response->assertNotFound();
    }

    // =====================================================
    // TC-KAT-014: Menambah kategori tanpa sesi admin
    // =====================================================

    public function test_penambahan_kategori_tanpa_sesi_admin_dialihkan_ke_login(): void
    {
        $response = $this->post(route('kategori.store'), [
            'nama_kategori' => 'Alat Keselamatan',
            'deskripsi' => null,
        ]);

        $response->assertRedirect(route('auth.login'));

        $this->assertDatabaseCount('kategori_aset', 0);
    }

    // =====================================================
    // TEST DATA DAN HELPER
    // =====================================================

    private function sesiAdmin()
    {
        return $this->withSession([
            'asset_management_authenticated' => true,
            'asset_management_user_id' => $this->admin->id,
        ]);
    }

    private function buatKategori(
        string $nama,
        ?string $id = null
    ): KategoriAset {
        $jumlah = KategoriAset::count() + 1;

        return KategoriAset::query()->create([
            'id_kategori' => $id ?? 'KAT-' . str_pad(
                (string) $jumlah,
                2,
                '0',
                STR_PAD_LEFT
            ),
            'nama_kategori' => $nama,
            'deskripsi' => 'Data kategori untuk pengujian.',
        ]);
    }

    private function buatSubKategori(
        string $idKategori,
        string $nama
    ): SubKategoriAset {
        return SubKategoriAset::query()->create([
            'id_sub_kategori' => 'SUB-01',
            'id_kategori' => $idKategori,
            'nama_sub_kategori' => $nama,
            'gambar' => null,
            'deskripsi' => 'Data subkategori untuk pengujian.',
        ]);
    }
}