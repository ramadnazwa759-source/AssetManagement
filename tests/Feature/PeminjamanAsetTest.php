<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PembatalanPeminjamanAsetTest extends TestCase
{
    use RefreshDatabase;

    private function loginAsAdmin(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)->withSession([
            'asset_management_authenticated' => true,
            'asset_management_user_id' => $admin->id,
        ]);
    }

    private function createLoan(): array
    {
        DB::table('kategori_aset')->insert([
            'id_kategori' => 'KAT-TEST',
            'nama_kategori' => 'Kategori Pengujian',
        ]);

        DB::table('sub_kategori_aset')->insert([
            'id_sub_kategori' => 'SUB-TEST',
            'id_kategori' => 'KAT-TEST',
            'nama_sub_kategori' => 'Subkategori Pengujian',
        ]);

        DB::table('lokasi_aset')->insert([
            'id_lokasi' => 'LOK-TEST',
            'nama_lokasi' => 'Lokasi Pengujian',
        ]);

        DB::table('jenis_aset')->insert([
            'id_jenis' => 'JNS-TEST',
            'id_sub_kategori_aset' => 'SUB-TEST',
            'nama_jenis' => 'Jenis Pengujian',
            'stok' => 1,
            'status_jenis' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('aset')->insert([
            'kode_aset' => 'AST-TEST-001',
            'id_jenis' => 'JNS-TEST',
            'id_lokasi' => 'LOK-TEST',
            'nama_aset' => 'Unit Pengujian',
            'kondisi_aset' => 'Baik',
            'status_aset' => 'Tersedia',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $idPeminjaman = DB::table('peminjaman_aset')->insertGetId([
            'kode_peminjaman' => 'PMJ-TEST-001',
            'nama_peminjam' => 'Penguji',
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_pengembalian' => now()->addDays(3)->toDateString(),
            'tujuan' => 'Pengujian pembatalan',
            'jumlah_dikembalikan' => 0,
            'status_peminjaman' => 'Dipinjam',
            'catatan' => null,
        ], 'id_peminjaman');

        $idDetail = DB::table('detail_peminjaman')->insertGetId([
            'id_peminjaman' => $idPeminjaman,
            'id_jenis' => 'JNS-TEST',
            'jumlah_pinjam' => 1,
        ], 'id_detail_peminjaman');

        DB::table('detail_unit_peminjaman')->insert([
            'id_detail_peminjaman' => $idDetail,
            'kode_aset' => 'AST-TEST-001',
            'status_unit' => 'Dipinjam',
        ]);

        DB::table('aset')
            ->where('kode_aset', 'AST-TEST-001')
            ->update(['status_aset' => 'Dipinjam']);

        return [
            'id_peminjaman' => $idPeminjaman,
            'kode_aset' => 'AST-TEST-001',
        ];
    }

    public function test_pembatalan_pinjaman_saat_jenis_aset_nonaktif(): void
    {
        $this->loginAsAdmin();

        $loan = $this->createLoan();

        // Memastikan unit awalnya Dipinjam.
        $this->assertDatabaseHas('aset', [
            'kode_aset' => $loan['kode_aset'],
            'status_aset' => 'Dipinjam',
        ]);

        // Menonaktifkan Jenis Aset melalui route sebenarnya.
        $responseNonaktif = $this->patch(
            route('jenis-aset.status', 'JNS-TEST')
        );

        $responseNonaktif->assertRedirect(
            route('jenis-aset.index')
        );

        $this->assertDatabaseHas('jenis_aset', [
            'id_jenis' => 'JNS-TEST',
            'status_jenis' => 'Nonaktif',
        ]);

        // Unit yang sedang dipinjam tidak ikut berubah.
        $this->assertDatabaseHas('aset', [
            'kode_aset' => $loan['kode_aset'],
            'status_aset' => 'Dipinjam',
        ]);

        // Mengambil jumlah unit tersedia sebelum pembatalan.
        $stokSebelum = DB::table('aset')
            ->where('id_jenis', 'JNS-TEST')
            ->where('status_aset', 'Tersedia')
            ->count();

        // Membatalkan pinjaman.
        $responseBatal = $this->post(
            route('peminjaman.batal', $loan['id_peminjaman']),
            [
                'catatan' => 'Pengujian pembatalan saat jenis aset nonaktif.',
            ]
        );

        $responseBatal->assertRedirect(
            route('peminjaman.index')
        );

        // Memastikan transaksi dibatalkan.
        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $loan['id_peminjaman'],
            'status_peminjaman' => 'Dibatalkan',
        ]);

        // Memastikan detail unit dibatalkan.
        $this->assertDatabaseHas('detail_unit_peminjaman', [
            'kode_aset' => $loan['kode_aset'],
            'status_unit' => 'Dibatalkan',
        ]);

        // Unit harus tetap Nonaktif.
        $this->assertDatabaseHas('aset', [
            'kode_aset' => $loan['kode_aset'],
            'kondisi_aset' => 'Baik',
            'status_aset' => 'Nonaktif',
        ]);

        // Stok tersedia tidak boleh bertambah.
        $stokSesudah = DB::table('aset')
            ->where('id_jenis', 'JNS-TEST')
            ->where('status_aset', 'Tersedia')
            ->count();

        $this->assertSame($stokSebelum, $stokSesudah);
        $this->assertSame(0, $stokSesudah);

        // Memastikan jenis Nonaktif tidak muncul di form peminjaman.
        $responseForm = $this->get(
            route('peminjaman.create')
        );

        $responseForm->assertOk();
        $responseForm->assertViewHas('jenisAset', function ($jenisAset) {
            return $jenisAset->where('id_jenis', 'JNS-TEST')->isEmpty();
        });

        // Memastikan dashboard dapat dibuka.
        $responseDashboard = $this->get(
            route('dashboard')
        );

        $responseDashboard->assertOk();
    }
}
