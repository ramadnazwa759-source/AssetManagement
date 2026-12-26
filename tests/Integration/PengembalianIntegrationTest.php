<?php

namespace Tests\Integration;

use Tests\TestCase;
use App\Models\User;
use App\Models\KategoriAset;
use App\Models\SubKategoriAset;
use App\Models\JenisAset;
use App\Models\LokasiAset;
use App\Models\Aset;
use App\Models\PeminjamanAset;
use App\Models\DetailPeminjaman;
use App\Models\DetailUnitPeminjaman;
use App\Models\PengembalianAset;
use App\Models\DetailPengembalian;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PengembalianIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengembalian_sebagian_dan_penolakan_jumlah_berlebih(): void
    {
        $user = User::factory()->create([
    'role' => 'admin',
    ]);

    $this->actingAs($user);

    session([
        'asset_management_authenticated' => true,
        'asset_management_user_id' => $user->id,
    ]);

        KategoriAset::create([
            'id_kategori' => 'KAT-001',
            'nama_kategori' => 'Elektronik',
        ]);

        SubKategoriAset::create([
            'id_sub_kategori' => 'SUB-001',
            'id_kategori' => 'KAT-001',
            'nama_sub_kategori' => 'Komputer',
        ]);

        JenisAset::create([
            'id_jenis' => 'JNS-001',
            'id_sub_kategori_aset' => 'SUB-001',
            'nama_jenis' => 'Laptop',
            'stok' => 3,
            'status_jenis' => 'Aktif',
        ]);

        LokasiAset::create([
            'id_lokasi' => 'LOK-001',
            'nama_lokasi' => 'Ruang Inventaris',
        ]);

        foreach (range(1, 3) as $i) {
            Aset::create([
                'kode_aset' => 'AST-00' . $i,
                'id_jenis' => 'JNS-001',
                'id_lokasi' => 'LOK-001',
                'nama_aset' => 'Laptop',
                'kondisi_aset' => 'Baik',
                'status_aset' => 'Dipinjam',
            ]);
        }

        $peminjaman = PeminjamanAset::create([
            'kode_peminjaman' => 'PJM-TEST-001',
            'nama_peminjam' => 'Nazwa',
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_pengembalian' => now()->addDays(4)->toDateString(),
            'tujuan' => 'Pengujian integration test',
            'jumlah_dikembalikan' => 0,
            'status_peminjaman' => 'Dipinjam',
            'catatan' => 'Pengujian IT-18',
        ]);

        $detail = DetailPeminjaman::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'id_jenis' => 'JNS-001',
            'jumlah_pinjam' => 3,
            'jumlah_dikembalikan' => 0,
        ]);

        foreach (range(1, 3) as $i) {
            DetailUnitPeminjaman::create([
                'id_detail_peminjaman' => $detail->id_detail_peminjaman,
                'kode_aset' => 'AST-00' . $i,
                'status_unit' => 'Dipinjam',
            ]);
        }

        // Skenario 1: Mengembalikan 2 unit.
        $response = $this->post(
            route('pengembalian.store', $peminjaman->id_peminjaman),
            [
                'tanggal_pengembalian' => now()->toDateString(),
                'catatan' => 'Pengembalian sebagian',
                'unit' => [
                    'AST-001' => 'Baik',
                    'AST-002' => 'Baik',
                ],
            ]
        );
        
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'jumlah_dikembalikan' => 2,
            'status_peminjaman' => 'Sebagian Dikembalikan',
        ]);

        $this->assertDatabaseCount('pengembalian_aset', 1);
        $this->assertDatabaseCount('detail_pengembalian', 2);

        $this->assertSame(
            2,
            Aset::where('status_aset', 'Tersedia')->count()
        );

        // Skenario 2: Mengirim unit yang sudah dikembalikan.
        $response = $this->post(
            route('pengembalian.store', $peminjaman->id_peminjaman),
            [
                'tanggal_pengembalian' => now()->toDateString(),
                'catatan' => 'Pengembalian melebihi sisa',
                'unit' => [
                    'AST-001' => 'Baik',
                    'AST-003' => 'Baik',
                ],
            ]
        );

        $response->assertSessionHasErrors('unit');

        $this->assertDatabaseCount('pengembalian_aset', 1);
        $this->assertDatabaseCount('detail_pengembalian', 2);

        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'jumlah_dikembalikan' => 2,
            'status_peminjaman' => 'Sebagian Dikembalikan',
        ]);
    }
}
