<?php

namespace Tests\Feature\IntegrationTesting;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use App\Models\Aset;
use App\Models\RiwayatAset;

class RiwayatAsetTest extends TestCase
{
    use RefreshDatabase;

    private function loginAdmin(): static
    {
        return $this->withSession([
            'asset_management_authenticated' => true,
        ]);
    }

    /**
     * Membuat data master kategori, subkategori,
     * dan jenis aset untuk pengujian.
     */
    private function buatDataMaster(): void
    {
        DB::table('kategori_aset')->insert([
            'id_kategori' => 'KT-IT20',
            'nama_kategori' => 'Kategori Pengujian IT-20',
            'deskripsi' => 'Kategori untuk pengujian integrasi.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('sub_kategori_aset')->insert([
            'id_sub_kategori' => 'SK-IT20',
            'id_kategori' => 'KT-IT20',
            'nama_sub_kategori' => 'Subkategori Pengujian IT-20',
            'gambar' => null,
            'deskripsi' => 'Subkategori untuk pengujian integrasi.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('jenis_aset')->insert([
            'id_jenis' => 'JNS-IT20',
            'id_sub_kategori_aset' => 'SK-IT20',
            'nama_jenis' => 'Jenis Pengujian IT-20',
            'stok' => 2,
            'status_jenis' => 'Aktif',
            'deskripsi' => 'Jenis aset untuk pengujian integrasi.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Membuat data unit aset.
     */
    private function buatAset(string $kodeAset, string $namaAset): Aset
    {
        return Aset::create([
            'kode_aset' => $kodeAset,
            'id_jenis' => 'JNS-IT20',
            'id_lokasi' => null,
            'nama_aset' => $namaAset,
            'tanggal_beli' => null,
            'kondisi_aset' => 'Baik',
            'status_aset' => 'Tersedia',
            'gambar' => null,
            'keterangan' => null,
        ]);
    }

    /**
     * IT-20 Skenario 1:
     * Memastikan riwayat unit mencatat aktivitas
     * peminjaman dan pengembalian.
     */
    public function test_it_20_riwayat_unit_mencatat_peminjaman_dan_pengembalian(): void
    {
        $this->buatDataMaster();

        $aset = $this->buatAset('IT20-001', 'Helm Safety');

        RiwayatAset::create([
            'kode_aset' => $aset->kode_aset,
            'jenis_aktivitas' => 'Peminjaman',
            'tanggal_aktivitas' => now(),
            'kondisi_sebelumnya' => 'Baik',
            'kondisi_sesudahnya' => 'Baik',
            'status_sebelumnya' => 'Tersedia',
            'status_sesudahnya' => 'Dipinjam',
            'keterangan' => 'Aset dipinjam untuk pengujian.',
        ]);

        RiwayatAset::create([
            'kode_aset' => $aset->kode_aset,
            'jenis_aktivitas' => 'Pengembalian',
            'tanggal_aktivitas' => now()->addMinute(),
            'kondisi_sebelumnya' => 'Baik',
            'kondisi_sesudahnya' => 'Baik',
            'status_sebelumnya' => 'Dipinjam',
            'status_sesudahnya' => 'Tersedia',
            'keterangan' => 'Aset dikembalikan dalam kondisi baik.',
        ]);

        $response = $this->loginAdmin()
            ->get(route('aset.show', $aset->kode_aset));

        $response->assertOk();

        $this->assertDatabaseHas('riwayat_aset', [
            'kode_aset' => 'IT20-001',
            'jenis_aktivitas' => 'Peminjaman',
            'status_sesudahnya' => 'Dipinjam',
        ]);

        $this->assertDatabaseHas('riwayat_aset', [
            'kode_aset' => 'IT20-001',
            'jenis_aktivitas' => 'Pengembalian',
            'status_sesudahnya' => 'Tersedia',
        ]);

        $this->assertSame(
            2,
            RiwayatAset::where('kode_aset', $aset->kode_aset)->count()
        );
    }

    /**
     * IT-20 Skenario 2:
     * Memastikan catatan pembatalan tetap tersimpan
     * pada riwayat unit aset.
     */
    public function test_it_20_catatan_pembatalan_tetap_tersimpan(): void
    {
        $this->buatDataMaster();

        $aset = $this->buatAset('IT20-002', 'Pelampung');

        RiwayatAset::create([
            'kode_aset' => $aset->kode_aset,
            'jenis_aktivitas' => 'Pembatalan Peminjaman',
            'tanggal_aktivitas' => now(),
            'kondisi_sebelumnya' => 'Baik',
            'kondisi_sesudahnya' => 'Baik',
            'status_sebelumnya' => 'Dipinjam',
            'status_sesudahnya' => 'Tersedia',
            'keterangan' => 'Peminjaman dibatalkan: Pengujian IT-20.',
        ]);

        $response = $this->loginAdmin()
            ->get(route('aset.show', $aset->kode_aset));

        $response->assertOk();

        $this->assertDatabaseHas('riwayat_aset', [
            'kode_aset' => 'IT20-002',
            'jenis_aktivitas' => 'Pembatalan Peminjaman',
            'keterangan' => 'Peminjaman dibatalkan: Pengujian IT-20.',
        ]);

        $this->assertSame(
            1,
            RiwayatAset::where('kode_aset', $aset->kode_aset)
                ->where('jenis_aktivitas', 'Pembatalan Peminjaman')
                ->count()
        );
    }
}
