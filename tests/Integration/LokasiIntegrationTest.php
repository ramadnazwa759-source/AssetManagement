<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Aset;
use App\Models\LokasiAset;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LokasiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat admin untuk autentikasi Asset Management.
     */
    private function loginAdmin(): User
    {
        $admin = new User();

        $admin->forceFill([
            'name' => 'Admin Pengujian',
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ])->save();

        $this->withSession([
            'asset_management_authenticated' => true,
            'asset_management_user_id' => $admin->id,
        ]);

        return $admin;
    }

    /**
     * Membuat data pendukung kategori, subkategori,
     * jenis aset, dan unit aset.
     */
    private function buatAsetDenganLokasi(LokasiAset $lokasi): Aset
    {
        \DB::table('kategori_aset')->insert([
            'id_kategori' => 'KAT-001',
            'nama_kategori' => 'Elektronik',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        \DB::table('sub_kategori_aset')->insert([
            'id_sub_kategori' => 'SUB-001',
            'id_kategori' => 'KAT-001',
            'nama_sub_kategori' => 'Komputer',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        \DB::table('jenis_aset')->insert([
            'id_jenis' => 'JNS-001',
            'id_sub_kategori_aset' => 'SUB-001',
            'nama_jenis' => 'Laptop',
            'stok' => 1,
            'status_jenis' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return Aset::create([
            'kode_aset' => 'AST-001',
            'id_jenis' => 'JNS-001',
            'id_lokasi' => $lokasi->id_lokasi,
            'nama_aset' => 'Laptop Admin',
            'tanggal_beli' => '2026-01-01',
            'kondisi_aset' => 'Baik',
            'status_aset' => 'Tersedia',
        ]);
    }

    /**
     * IT-16 Skenario 1:
     * Admin menambahkan lokasi dan menggunakan
     * lokasi tersebut pada unit aset.
     */
    public function test_lokasi_berhasil_ditambahkan_dan_digunakan_pada_aset(): void
    {
        $this->loginAdmin();

        $response = $this->post(route('lokasi.store'), [
            'nama_lokasi' => 'Ruang Laboratorium',
            'deskripsi' => 'Lokasi penyimpanan aset komputer',
        ]);

        $response->assertRedirect(route('lokasi.index'));

        $lokasi = LokasiAset::where(
            'nama_lokasi',
            'Ruang Laboratorium'
        )->firstOrFail();

        $aset = $this->buatAsetDenganLokasi($lokasi);

        $this->assertDatabaseHas('aset', [
            'kode_aset' => 'AST-001',
            'id_lokasi' => $lokasi->id_lokasi,
        ]);

        $this->assertEquals(
            'Ruang Laboratorium',
            $aset->fresh()->lokasi->nama_lokasi
        );
    }

    /**
     * IT-16 Skenario 2:
     * Admin menghapus lokasi dan memastikan
     * unit aset tetap tersimpan.
     */
    public function test_aset_tetap_ada_setelah_lokasi_dihapus(): void
    {
        $this->loginAdmin();

        $lokasi = LokasiAset::create([
            'id_lokasi' => 'LOK-001',
            'nama_lokasi' => 'Ruang Laboratorium',
            'deskripsi' => 'Lokasi pengujian',
        ]);

        $aset = $this->buatAsetDenganLokasi($lokasi);

        $response = $this->delete(
            route('lokasi.destroy', $lokasi->id_lokasi)
        );

        $response->assertRedirect(route('lokasi.index'));

        // Lokasi berhasil dihapus.
        $this->assertDatabaseMissing('lokasi_aset', [
            'id_lokasi' => 'LOK-001',
        ]);

        // Unit aset tetap ada.
        $this->assertDatabaseHas('aset', [
            'kode_aset' => 'AST-001',
        ]);

        // Relasi lokasi menjadi NULL.
        $this->assertDatabaseHas('aset', [
            'kode_aset' => 'AST-001',
            'id_lokasi' => null,
        ]);

        // Halaman detail menampilkan keterangan lokasi.
        $detail = $this->get(
            route('aset.show', $aset->kode_aset)
        );

        $detail->assertOk();
        $detail->assertSee('Lokasi Tidak Ditemukan');
    }
}
