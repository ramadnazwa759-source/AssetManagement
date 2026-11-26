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
     * TC-AM-DASH-001
     * Menampilkan ringkasan dashboard sesuai data aset.
     */
    public function test_dashboard_menampilkan_ringkasan_sesuai_data_aset(): void
    {
        $this->withoutVite();

        $this->loginAsAdmin();

        $now = now();

        // Data kategori
        DB::table('kategori_aset')->insert([
            'id_kategori' => 'KAT-001',
            'nama_kategori' => 'Peralatan',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Data subkategori
        DB::table('sub_kategori_aset')->insert([
            'id_sub_kategori' => 'SUB-001',
            'id_kategori' => 'KAT-001',
            'nama_sub_kategori' => 'Peralatan Camping',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Data jenis aset
        DB::table('jenis_aset')->insert([
            'id_jenis' => 'JA-001',
            'id_sub_kategori_aset' => 'SUB-001',
            'nama_jenis' => 'Tenda',
            'stok' => 3,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Data lokasi
        DB::table('lokasi_aset')->insert([
            'id_lokasi' => 'LOK-001',
            'nama_lokasi' => 'Gudang Utama',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Data aset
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

        // Memastikan ringkasan ditampilkan
        $response->assertSee('Total Aset');
        $response->assertSee('Tersedia');
        $response->assertSee('Dipinjam');
        $response->assertSee('Perlu Perbaikan');

        // Memastikan jumlah aset sesuai data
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

        // Memastikan nama menu ditampilkan
        $response->assertSee('Data Aset');
        $response->assertSee('Kategori');
        $response->assertSee('Jenis Aset');
        $response->assertSee('Lokasi Aset');
        $response->assertSee('Peminjaman');

        // Memastikan tautan navigasi tersedia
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

        // Memastikan seluruh jumlah aset bernilai nol
        $response->assertViewHas('totalAset', 0);
        $response->assertViewHas('asetTersedia', 0);
        $response->assertViewHas('asetDipinjam', 0);
        $response->assertViewHas('perluPerbaikan', 0);

        // Memastikan tampilan kosong subkategori muncul
        $response->assertSee('Belum ada data subkategori aset.');
    }
}
