<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\LokasiAset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LokasiAsetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        $user->forceFill(['role' => 'admin'])->save();

        $this->actingAs($user);
    }

    private function buatLokasi(string $nama = 'Gudang Utama'): LokasiAset
    {
        static $nomor = 0;
        $nomor++;

        return LokasiAset::create([
            'id_lokasi' => 'LOK-TEST-' . $nomor,
            'nama_lokasi' => $nama,
            'deskripsi' => 'Lokasi pengujian',
        ]);
    }

    private function buatAset(LokasiAset $lokasi): Aset
    {
        DB::table('kategori_aset')->insert([
            'id_kategori' => 'KAT-TEST',
            'nama_kategori' => 'Kategori Pengujian',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('sub_kategori_aset')->insert([
            'id_sub_kategori' => 'SUB-TEST',
            'id_kategori' => 'KAT-TEST',
            'nama_sub_kategori' => 'Subkategori Pengujian',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('jenis_aset')->insert([
            'id_jenis' => 'JNS-TEST',
            'id_sub_kategori_aset' => 'SUB-TEST',
            'nama_jenis' => 'Peralatan Pengujian',
            'stok' => 1,
            'status_jenis' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return Aset::create([
            'kode_aset' => 'AST-TEST-001',
            'id_jenis' => 'JNS-TEST',
            'id_lokasi' => $lokasi->id_lokasi,
            'nama_aset' => 'Peralatan Test',
            'kondisi_aset' => 'Baik',
            'status_aset' => 'Tersedia',
        ]);
    }

    // TC-AM-LOK-001
    public function test_TC_AM_LOK_001_admin_melihat_daftar_lokasi(): void
    {
        $lokasi = $this->buatLokasi();

        $response = $this->get(route('lokasi.index'));

        $response->assertOk()
            ->assertSee($lokasi->nama_lokasi)
            ->assertSee(route('lokasi.edit', $lokasi->id_lokasi))
            ->assertSee(route('lokasi.destroy', $lokasi->id_lokasi));
    }

    // TC-AM-LOK-002
    public function test_TC_AM_LOK_002_daftar_lokasi_kosong(): void
    {
        $response = $this->get(route('lokasi.index'));

        $response->assertOk()
            ->assertSee('Belum ada data lokasi aset.');
    }

    // TC-AM-LOK-003
    public function test_TC_AM_LOK_003_refresh_daftar_lokasi_tidak_menduplikasi_data(): void
    {
        $this->buatLokasi('Gudang Utama');
        $this->buatLokasi('Pos Outbound');

        $this->get(route('lokasi.index'))->assertOk();
        $this->get(route('lokasi.index'))->assertOk();

        $this->assertDatabaseCount('lokasi_aset', 2);
    }

    // TC-AM-LOK-006
    public function test_TC_AM_LOK_006_admin_berhasil_menambahkan_lokasi(): void
    {
        $response = $this->post(route('lokasi.store'), [
            'nama_lokasi' => 'Basecamp',
            'deskripsi' => 'Lokasi utama',
        ]);

        $response->assertRedirect(route('lokasi.index'))
            ->assertSessionHas('success', 'Lokasi berhasil ditambahkan.');

        $this->assertDatabaseHas('lokasi_aset', [
            'nama_lokasi' => 'Basecamp',
            'deskripsi' => 'Lokasi utama',
        ]);
    }

    // TC-AM-LOK-008
    public function test_TC_AM_LOK_008_admin_memperbaiki_input_lokasi_dan_menyimpan(): void
    {
        $this->post(route('lokasi.store'), [
            'nama_lokasi' => 'A',
        ])->assertSessionHasErrors('nama_lokasi');

        $this->post(route('lokasi.store'), [
            'nama_lokasi' => 'Basecamp Baru',
            'deskripsi' => 'Lokasi pengujian',
        ])->assertRedirect(route('lokasi.index'));

        $this->assertDatabaseHas('lokasi_aset', [
            'nama_lokasi' => 'Basecamp Baru',
        ]);

        $this->assertDatabaseCount('lokasi_aset', 1);
    }

    // TC-AM-LOK-009
    public function test_TC_AM_LOK_009_nama_lokasi_kosong_ditolak(): void
    {
        $response = $this->post(route('lokasi.store'), [
            'nama_lokasi' => '',
        ]);

        $response->assertSessionHasErrors('nama_lokasi');

        $this->assertDatabaseCount('lokasi_aset', 0);
    }

    // TC-AM-LOK-011
    public function test_TC_AM_LOK_011_admin_berhasil_mengubah_lokasi(): void
    {
        $lokasi = $this->buatLokasi();

        $response = $this->put(
            route('lokasi.update', $lokasi->id_lokasi),
            [
                'nama_lokasi' => 'Gudang Baru',
                'deskripsi' => 'Deskripsi terbaru',
            ]
        );

        $response->assertRedirect(route('lokasi.index'))
            ->assertSessionHas('success', 'Lokasi berhasil diubah.');

        $this->assertDatabaseHas('lokasi_aset', [
            'id_lokasi' => $lokasi->id_lokasi,
            'nama_lokasi' => 'Gudang Baru',
            'deskripsi' => 'Deskripsi terbaru',
        ]);
    }

    // TC-AM-LOK-013
    public function test_TC_AM_LOK_013_admin_memperbaiki_input_edit_dan_menyimpan(): void
    {
        $lokasi = $this->buatLokasi();

        $this->put(
            route('lokasi.update', $lokasi->id_lokasi),
            ['nama_lokasi' => 'A']
        )->assertSessionHasErrors('nama_lokasi');

        $this->put(
            route('lokasi.update', $lokasi->id_lokasi),
            [
                'nama_lokasi' => 'Gudang Revisi',
                'deskripsi' => 'Data telah diperbaiki',
            ]
        )->assertRedirect(route('lokasi.index'));

        $this->assertDatabaseHas('lokasi_aset', [
            'id_lokasi' => $lokasi->id_lokasi,
            'nama_lokasi' => 'Gudang Revisi',
        ]);

        $this->assertDatabaseCount('lokasi_aset', 1);
    }

    // TC-AM-LOK-014
    public function test_TC_AM_LOK_014_edit_lokasi_yang_tidak_ada_menghasilkan_404(): void
    {
        $response = $this->get(route('lokasi.edit', 'LOK-TIDAK-ADA'));

        $response->assertNotFound();
    }

    // TC-AM-LOK-016
    public function test_TC_AM_LOK_016_pencarian_lokasi_berdasarkan_gudang(): void
    {
        $this->buatLokasi('Gudang Utama');
        $this->buatLokasi('Pos Outbound');

        $response = $this->get(route('lokasi.index', [
            'search' => 'Gudang',
        ]));

        $response->assertOk()
            ->assertSee('Gudang Utama')
            ->assertDontSee('Pos Outbound');
    }

    // TC-AM-LOK-017
    public function test_TC_AM_LOK_017_perubahan_kata_kunci_pencarian_pos(): void
    {
        $this->buatLokasi('Gudang Utama');
        $this->buatLokasi('Pos Outbound');

        $response = $this->get(route('lokasi.index', [
            'search' => 'Pos',
        ]));

        $response->assertOk()
            ->assertSee('Pos Outbound')
            ->assertDontSee('Gudang Utama');
    }

    // TC-AM-LOK-018
    public function test_TC_AM_LOK_018_menghapus_kata_kunci_menampilkan_semua_lokasi(): void
    {
        $this->buatLokasi('Gudang Utama');
        $this->buatLokasi('Pos Outbound');

        $response = $this->get(route('lokasi.index'));

        $response->assertOk()
            ->assertSee('Gudang Utama')
            ->assertSee('Pos Outbound');
    }

    // TC-AM-LOK-019
    public function test_TC_AM_LOK_019_pencarian_tanpa_hasil_menampilkan_pesan(): void
    {
        $this->buatLokasi('Gudang Utama');

        $response = $this->get(route('lokasi.index', [
            'search' => 'Lapangan Tidak Ada',
        ]));

        $response->assertOk()
            ->assertSee('tidak ditemukan');
    }

    // TC-AM-LOK-021
    public function test_TC_AM_LOK_021_admin_berhasil_menghapus_lokasi(): void
    {
        $lokasi = $this->buatLokasi('Pos Outbound');

        $response = $this->delete(
            route('lokasi.destroy', $lokasi->id_lokasi)
        );

        $response->assertRedirect(route('lokasi.index'));

        $this->assertDatabaseMissing('lokasi_aset', [
            'id_lokasi' => $lokasi->id_lokasi,
        ]);
    }

    // TC-AM-LOK-023
    public function test_TC_AM_LOK_023_aset_tetap_ada_setelah_lokasi_dihapus(): void
    {
        $lokasi = $this->buatLokasi('Gudang Aset');
        $aset = $this->buatAset($lokasi);

        $response = $this->delete(
            route('lokasi.destroy', $lokasi->id_lokasi)
        );

        $response->assertRedirect(route('lokasi.index'));

        $this->assertDatabaseMissing('lokasi_aset', [
            'id_lokasi' => $lokasi->id_lokasi,
        ]);

        $this->assertDatabaseHas('aset', [
            'kode_aset' => $aset->kode_aset,
            'id_lokasi' => null,
        ]);
    }

    // TC-AM-LOK-024
    public function test_TC_AM_LOK_024_hapus_lokasi_yang_tidak_ada_menghasilkan_404(): void
    {
        $response = $this->delete(
            route('lokasi.destroy', 'LOK-TIDAK-ADA')
        );

        $response->assertNotFound();
    }
}
