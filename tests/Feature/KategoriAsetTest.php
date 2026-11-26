<?php

namespace Tests\Feature;

use App\Models\KategoriAset;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;


class KategoriAsetTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    //  Menampilkan kkategori kosong
    public function test_sistem_menampilkan_data_kosong(): void
    {
        
        KategoriAset::query()->delete();

        $sessionData = [
            'asset_management_authenticated' => true,
        ];

        
        $response = $this->withSession($sessionData)
            ->get(route('kategori.index'));

        
        $response->assertStatus(200);
        $response->assertSee('Belum ada data kategori aset.');
    }

    //  Admin dapat mengakses halaman tambah kategori
    public function test_admin_dapat_mengakses_halaman_tambah_kategori(): void
    {
        
        $sessionData = [
            'asset_management_authenticated' => true,
        ];

        
        $indexResponse = $this->withSession($sessionData)
            ->get(route('kategori.index'));

        $createResponse = $this->withSession($sessionData)
            ->get(route('kategori.create'));

        
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee(route('kategori.create'));
        $indexResponse->assertSee('Tambah Kategori Aset');

        $createResponse->assertStatus(200);
        $createResponse->assertSee('Tambah Kategori Aset');
        $createResponse->assertSee(route('kategori.store'));
    }

    //  Berhasil menambahkan kategori dengan data valid
    public function test_kategori_berhasil_disimpan_dengan_data_valid(): void
    {
        
        $sessionData = [
            'asset_management_authenticated' => true,
        ];

        $payload = [
            'nama_kategori' => 'Camping',
            'deskripsi' => 'Peralatan kusus camping kalisawah',
        ];

        
        $response = $this->withSession($sessionData)
            ->post(route('kategori.store'), $payload);

        
        $response->assertRedirect(route('kategori.index'));
        $response->assertSessionHas('success', 'Kategori berhasil ditambahkan.');

        $this->assertDatabaseHas('kategori_aset', $payload);

        $indexResponse = $this->withSession($sessionData)
        ->get(route('kategori.index'));

    $indexResponse->assertStatus(200);
    $indexResponse->assertSee('Camping');
    $indexResponse->assertSee('Peralatan kusus camping kalisawah');
    }

    //  Menolak nama kategori kosong
    public function test_gagal_menambahkan_kategori_jika_nama_kosong(): void
    {
        
        $sessionData = [
            'asset_management_authenticated' => true,
        ];

        $payload = [
            'nama_kategori' => '',
            'deskripsi' => 'Deskripsi tanpa nama kategori',
        ];

        
        $response = $this->withSession($sessionData)
            ->post(route('kategori.store'), $payload);

        
        $response->assertStatus(302);
        $response->assertSessionHasErrors(['nama_kategori']);

        $this->assertDatabaseMissing('kategori_aset', [
            'nama_kategori' => '',
        ]);
    }

    //  Menolak nama kategori duplikat
    public function test_gagal_menambahkan_kategori_jika_nama_duplikat(): void
    {
        
        $sessionData = [
            'asset_management_authenticated' => true,
        ];

        KategoriAset::create([
            'id_kategori' => 'KAT-99',
            'nama_kategori' => 'Peralatan Kantor Utama',
            'deskripsi' => 'Kategori awal',
        ]);

        $payload = [
            'nama_kategori' => 'Peralatan Kantor Utama',
            'deskripsi' => 'Mencoba menambahkan kategori duplikat',
        ];

        
        $response = $this->withSession($sessionData)
            ->post(route('kategori.store'), $payload);

        
        $response->assertStatus(302);
        $response->assertSessionHasErrors(['nama_kategori']);

        $jumlahData = KategoriAset::where(
            'nama_kategori',
            'Peralatan Kantor Utama'
        )->count();

        $this->assertSame(1, $jumlahData);
    }
}