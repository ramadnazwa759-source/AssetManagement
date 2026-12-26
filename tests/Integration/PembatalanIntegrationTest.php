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
use Illuminate\Foundation\Testing\RefreshDatabase;

class PembatalanIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function siapkanPeminjaman(): PeminjamanAset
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
            'tujuan' => 'Pengujian pembatalan',
            'jumlah_dikembalikan' => 0,
            'status_peminjaman' => 'Dipinjam',
            'catatan' => 'Pengujian IT-19',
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

        return $peminjaman;
    }

    /**
     * IT-19 Skenario 1:
     * Membatalkan peminjaman dengan alasan.
     */
    public function test_peminjaman_berhasil_dibatalkan_dengan_alasan(): void
    {
        $peminjaman = $this->siapkanPeminjaman();

        $response = $this->post(
            route('peminjaman.batal', $peminjaman->id_peminjaman),
            [
                'catatan' => 'Pembatalan karena kegiatan ditunda.',
            ]
        );

        $response->assertRedirect(route('peminjaman.index'));

        $response->assertSessionHas(
            'success',
            'Transaksi peminjaman berhasil dibatalkan.'
        );

        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'status_peminjaman' => 'Dibatalkan',
            'catatan' => 'Pembatalan karena kegiatan ditunda.',
        ]);

        $this->assertSame(
            3,
            Aset::where('status_aset', 'Tersedia')->count()
        );

        $this->assertSame(
            3,
            DetailUnitPeminjaman::where(
                'status_unit',
                'Dibatalkan'
            )->count()
        );
    }

    /**
     * IT-19 Skenario 2:
     * Membatalkan peminjaman tanpa alasan.
     */
    public function test_peminjaman_ditolak_jika_tanpa_alasan(): void
    {
        $peminjaman = $this->siapkanPeminjaman();

        $response = $this->post(
            route('peminjaman.batal', $peminjaman->id_peminjaman),
            [
                'catatan' => '',
            ]
        );

        $response->assertSessionHasErrors('catatan');

        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'status_peminjaman' => 'Dipinjam',
        ]);

        $this->assertSame(
            3,
            Aset::where('status_aset', 'Dipinjam')->count()
        );

        $this->assertSame(
            3,
            DetailUnitPeminjaman::where(
                'status_unit',
                'Dipinjam'
            )->count()
        );
    }
}
