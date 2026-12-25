<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DAmDashTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat session admin untuk mengakses dashboard.
     */
    private function loginAsAdmin(): void
    {
        $user = User::factory()->create();

        DB::table('users')
            ->where('id', $user->id)
            ->update(['role' => 'admin']);

        $this->withSession([
            'asset_management_authenticated' => true,
            'asset_management_user_id' => $user->id,
        ]);
    }

    /**
     * Menyiapkan data kategori, subkategori, dan jenis aset.
     */
    private function buatDataSubkategori(): void
    {
        $now = now();

        DB::table('kategori_aset')->insert([
            'id_kategori' => 'KAT-001',
            'nama_kategori' => 'Peralatan',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('sub_kategori_aset')->insert([
            [
                'id_sub_kategori' => 'SUB-001',
                'id_kategori' => 'KAT-001',
                'nama_sub_kategori' => 'Peralatan Camping',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_sub_kategori' => 'SUB-002',
                'id_kategori' => 'KAT-001',
                'nama_sub_kategori' => 'Peralatan Rafting',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('jenis_aset')->insert([
            [
                'id_jenis' => 'JA-001',
                'id_sub_kategori_aset' => 'SUB-001',
                'nama_jenis' => 'Tenda',
                'stok' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_jenis' => 'JA-002',
                'id_sub_kategori_aset' => 'SUB-002',
                'nama_jenis' => 'Pelampung',
                'stok' => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    /**
     * TC-AM-DASH-001
     * Menampilkan ringkasan dashboard sesuai data aset.
     */
    public function test_dashboard_menampilkan_ringkasan_sesuai_data_aset(): void
    {
        $this->withoutVite();
        $this->loginAsAdmin();

        $now = now();

        DB::table('kategori_aset')->insert([
            'id_kategori' => 'KAT-001',
            'nama_kategori' => 'Peralatan',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('sub_kategori_aset')->insert([
            'id_sub_kategori' => 'SUB-001',
            'id_kategori' => 'KAT-001',
            'nama_sub_kategori' => 'Peralatan Camping',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('jenis_aset')->insert([
            'id_jenis' => 'JA-001',
            'id_sub_kategori_aset' => 'SUB-001',
            'nama_jenis' => 'Tenda',
            'stok' => 3,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('lokasi_aset')->insert([
            'id_lokasi' => 'LOK-001',
            'nama_lokasi' => 'Gudang Utama',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('aset')->insert([
            [
                'kode_aset' => 'AS-001',
                'id_jenis' => 'JA-001',
                'id_lokasi' => 'LOK-001',
                'nama_aset' => 'Tenda 1',
                'status_aset' => 'Tersedia',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_aset' => 'AS-002',
                'id_jenis' => 'JA-001',
                'id_lokasi' => 'LOK-001',
                'nama_aset' => 'Tenda 2',
                'status_aset' => 'Dipinjam',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_aset' => 'AS-003',
                'id_jenis' => 'JA-001',
                'id_lokasi' => 'LOK-001',
                'nama_aset' => 'Tenda 3',
                'status_aset' => 'Perlu Perbaikan',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $response = $this->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.index');
        $response->assertSee('Total Aset');
        $response->assertSee('Tersedia');
        $response->assertSee('Dipinjam');
        $response->assertSee('Perlu Perbaikan');

        $response->assertViewHas('totalAset', 3);
        $response->assertViewHas('asetTersedia', 1);
        $response->assertViewHas('asetDipinjam', 1);
        $response->assertViewHas('perluPerbaikan', 1);
    }

    /**
     * TC-AM-DASH-002
     * Menampilkan navigasi menu pada dashboard.
     */
    public function test_dashboard_menampilkan_menu_navigasi(): void
    {
        $this->withoutVite();
        $this->loginAsAdmin();

        $response = $this->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Data Aset');
        $response->assertSee('Kategori');
        $response->assertSee('Jenis Aset');
        $response->assertSee('Lokasi Aset');
        $response->assertSee('Peminjaman');

        $response->assertSee(route('aset.index'), false);
        $response->assertSee(route('kategori.index'), false);
        $response->assertSee(route('jenis-aset.index'), false);
        $response->assertSee(route('lokasi.index'), false);
        $response->assertSee(route('peminjaman.index'), false);
    }

    /**
     * TC-AM-DASH-003
     * Menampilkan dashboard ketika belum terdapat data aset.
     */
    public function test_dashboard_tetap_ditampilkan_ketika_belum_ada_data_aset(): void
    {
        $this->withoutVite();
        $this->loginAsAdmin();

        $response = $this->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.index');

        $response->assertViewHas('totalAset', 0);
        $response->assertViewHas('asetTersedia', 0);
        $response->assertViewHas('asetDipinjam', 0);
        $response->assertViewHas('perluPerbaikan', 0);

        $response->assertSee('Belum ada data subkategori aset.');
    }

    /**
     * TC-AM-DASH-004
     * Melihat jenis aset berdasarkan subkategori.
     */
    public function test_dashboard_menampilkan_jenis_aset_berdasarkan_subkategori(): void
    {
        $this->withoutVite();
        $this->loginAsAdmin();
        $this->buatDataSubkategori();

        $response = $this->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Peralatan Camping');
        $response->assertSee('Tenda');
    }

    /**
     * TC-AM-DASH-005
     * Berpindah antar subkategori menampilkan jenis aset yang berbeda.
     */
    public function test_dashboard_menampilkan_jenis_aset_yang_sesuai_antar_subkategori(): void
    {
        $this->withoutVite();
        $this->loginAsAdmin();
        $this->buatDataSubkategori();

        $response = $this->get(route('dashboard'));

        $response->assertStatus(200);

        // Memastikan setiap jenis aset tampil bersama subkategorinya.
        $response->assertSee('Peralatan Camping');
        $response->assertSee('Tenda');
        $response->assertSee('Peralatan Rafting');
        $response->assertSee('Pelampung');
    }

    /**
     * TC-AM-DASH-006
     * Memilih subkategori yang belum memiliki jenis aset.
     */
    public function test_dashboard_menampilkan_kondisi_kosong_jika_subkategori_belum_memiliki_jenis_aset(): void
    {
        $this->withoutVite();
        $this->loginAsAdmin();

        $now = now();

        DB::table('kategori_aset')->insert([
            'id_kategori' => 'KAT-001',
            'nama_kategori' => 'Peralatan',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('sub_kategori_aset')->insert([
            [
                'id_sub_kategori' => 'SUB-001',
                'id_kategori' => 'KAT-001',
                'nama_sub_kategori' => 'Peralatan Camping',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_sub_kategori' => 'SUB-002',
                'id_kategori' => 'KAT-001',
                'nama_sub_kategori' => 'Peralatan Rafting',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('jenis_aset')->insert([
            'id_jenis' => 'JA-001',
            'id_sub_kategori_aset' => 'SUB-001',
            'nama_jenis' => 'Tenda',
            'stok' => 3,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $response = $this->get(route('dashboard'));

        $response->assertStatus(200);

        // Jenis aset hanya dimiliki subkategori camping.
        $response->assertSee('Peralatan Camping');
        $response->assertSee('Tenda');

        // Subkategori rafting tidak boleh menampilkan jenis aset milik camping.
        $response->assertSee('Peralatan Rafting');
        $response->assertSee('Belum ada jenis aset.');
        $response->assertDontSee('Pelampung');
    }
}
