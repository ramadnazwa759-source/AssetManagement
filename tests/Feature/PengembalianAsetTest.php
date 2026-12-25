<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use RuntimeException;
use Tests\TestCase;

class PengembalianAsetTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $user = User::factory()->create();

        $user->forceFill([
            'role' => 'admin',
        ])->save();

        return $user;
    }

    /**
     * Membuat transaksi peminjaman beserta unit aset.
     */
    private function createLoan(int $jumlahUnit = 2): array
    {
        $kategori = DB::table('kategori_aset')->insertGetId(
            [
                'id_kategori' => 'KAT-TEST',
                'nama_kategori' => 'Kategori Test',
                'deskripsi' => 'Kategori pengujian',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            'id_kategori'
        );

        DB::table('sub_kategori_aset')->insert([
            'id_sub_kategori' => 'SUB-TEST',
            'id_kategori' => $kategori,
            'nama_sub_kategori' => 'Subkategori Test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('lokasi_aset')->insert([
            'id_lokasi' => 'LOK-TEST',
            'nama_lokasi' => 'Lokasi Test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('jenis_aset')->insert([
            'id_jenis' => 'JNS-TEST',
            'id_sub_kategori_aset' => 'SUB-TEST',
            'nama_jenis' => 'Jenis Test',
            'stok' => $jumlahUnit,
            'status_jenis' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $kodeAset = [];

        for ($i = 1; $i <= $jumlahUnit; $i++) {
            $kode = 'AST-TEST-' . str_pad($i, 3, '0', STR_PAD_LEFT);

            DB::table('aset')->insert([
                'kode_aset' => $kode,
                'id_jenis' => 'JNS-TEST',
                'id_lokasi' => 'LOK-TEST',
                'nama_aset' => 'Aset Test ' . $i,
                'kondisi_aset' => 'Baik',
                'status_aset' => 'Dipinjam',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $kodeAset[] = $kode;
        }

        $idPeminjaman = DB::table('peminjaman_aset')->insertGetId([
            'kode_peminjaman' => 'PJM-TEST-001',
            'id_jenis' => 'JNS-TEST',
            'nama_peminjam' => 'Pengguna Test',
            'tanggal_pinjam' => now()->subDays(2)->toDateString(),
            'jumlah_pinjam' => $jumlahUnit,
            'tujuan' => 'Pengujian pengembalian',
            'jumlah_dikembalikan' => 0,
            'status_peminjaman' => 'Dipinjam',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $idDetail = DB::table('detail_peminjaman')->insertGetId([
            'id_peminjaman' => $idPeminjaman,
            'id_jenis' => 'JNS-TEST',
            'jumlah_pinjam' => $jumlahUnit,
            'jumlah_dikembalikan' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ($kodeAset as $kode) {
            DB::table('detail_unit_peminjaman')->insert([
                'id_detail_peminjaman' => $idDetail,
                'kode_aset' => $kode,
                'status_unit' => 'Dipinjam',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return [
            'id_peminjaman' => $idPeminjaman,
            'kode_aset' => $kodeAset,
        ];
    }

    private function submitReturn(int $idPeminjaman, array $units)
    {
        return $this->post(
            route('pengembalian.store', $idPeminjaman),
            [
                'tanggal_pengembalian' => now()->toDateString(),
                'catatan' => 'Pengembalian untuk pengujian',
                'unit' => $units,
            ]
        );
    }

    // TC-AM-PGN-001
    public function test_TC_AM_PGN_001_pengembalian_semua_unit_dalam_kondisi_baik(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin)->withSession([
            'asset_management_authenticated' => true,
            'asset_management_user_id' => $admin->id,
        ]);

        $loan = $this->createLoan(2);

        $units = array_fill_keys($loan['kode_aset'], 'Baik');

        $response = $this->submitReturn(
            $loan['id_peminjaman'],
            $units
        );

        $response->assertRedirect(
            route('pengembalian.show', DB::table('pengembalian_aset')
                ->where('id_peminjaman', $loan['id_peminjaman'])
                ->value('id_pengembalian'))
        );

        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $loan['id_peminjaman'],
            'status_peminjaman' => 'Dikembalikan',
            'jumlah_dikembalikan' => 2,
        ]);

        foreach ($loan['kode_aset'] as $kode) {
            $this->assertDatabaseHas('aset', [
                'kode_aset' => $kode,
                'status_aset' => 'Tersedia',
                'kondisi_aset' => 'Baik',
            ]);

            $this->assertDatabaseHas('detail_unit_peminjaman', [
                'kode_aset' => $kode,
                'status_unit' => 'Dikembalikan',
            ]);

            $this->assertDatabaseHas('riwayat_aset', [
                'kode_aset' => $kode,
                'status_sebelumnya' => 'Dipinjam',
                'status_sesudahnya' => 'Tersedia',
            ]);
        }

        $this->assertDatabaseCount('detail_pengembalian', 2);
    }

    // TC-AM-PGN-002
    public function test_TC_AM_PGN_002_pengembalian_sebagian_unit(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin)->withSession([
            'asset_management_authenticated' => true,
            'asset_management_user_id' => $admin->id,
        ]);

        $loan = $this->createLoan(2);

        $kodeDikembalikan = $loan['kode_aset'][0];
        $kodeMasihDipinjam = $loan['kode_aset'][1];

        $response = $this->submitReturn(
            $loan['id_peminjaman'],
            [$kodeDikembalikan => 'Rusak Ringan']
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $loan['id_peminjaman'],
            'status_peminjaman' => 'Sebagian Dikembalikan',
            'jumlah_dikembalikan' => 1,
        ]);

        $this->assertDatabaseHas('aset', [
            'kode_aset' => $kodeDikembalikan,
            'status_aset' => 'Perlu Perbaikan',
            'kondisi_aset' => 'Rusak Ringan',
        ]);

        $this->assertDatabaseHas('aset', [
            'kode_aset' => $kodeMasihDipinjam,
            'status_aset' => 'Dipinjam',
        ]);

        $this->assertDatabaseHas('detail_unit_peminjaman', [
            'kode_aset' => $kodeDikembalikan,
            'status_unit' => 'Dikembalikan',
        ]);

        $this->assertDatabaseHas('detail_unit_peminjaman', [
            'kode_aset' => $kodeMasihDipinjam,
            'status_unit' => 'Dipinjam',
        ]);

        $this->assertDatabaseCount('detail_pengembalian', 1);
    }

    // TC-AM-PGN-003
    public function test_TC_AM_PGN_003_jumlah_pengembalian_melebihi_sisa_peminjaman(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin)->withSession([
            'asset_management_authenticated' => true,
            'asset_management_user_id' => $admin->id,
        ]);

        $loan = $this->createLoan(1);

        $response = $this->submitReturn(
            $loan['id_peminjaman'],
            [
                $loan['kode_aset'][0] => 'Baik',
                'AST-TIDAK-TERDAFTAR' => 'Baik',
            ]
        );

        $response->assertSessionHasErrors();

        $this->assertDatabaseCount('pengembalian_aset', 0);
        $this->assertDatabaseCount('detail_pengembalian', 0);

        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $loan['id_peminjaman'],
            'status_peminjaman' => 'Dipinjam',
            'jumlah_dikembalikan' => 0,
        ]);

        $this->assertDatabaseHas('aset', [
            'kode_aset' => $loan['kode_aset'][0],
            'status_aset' => 'Dipinjam',
        ]);
    }

    // TC-AM-PGN-004
    public function test_TC_AM_PGN_004_gagal_menyimpan_data_pengembalian(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin)->withSession([
            'asset_management_authenticated' => true,
            'asset_management_user_id' => $admin->id,
        ]);

        $loan = $this->createLoan(1);

        DB::listen(function ($query) {
            if (str_contains(
                strtolower($query->sql),
                'insert into `detail_pengembalian`'
            )) {
                throw new RuntimeException('Simulasi kegagalan penyimpanan');
            }
        });

        $this->withoutExceptionHandling();

        try {
            $this->submitReturn(
                $loan['id_peminjaman'],
                [$loan['kode_aset'][0] => 'Baik']
            );

            $this->fail('Seharusnya terjadi kegagalan penyimpanan.');
        } catch (RuntimeException $exception) {
            $this->assertSame(
                'Simulasi kegagalan penyimpanan',
                $exception->getMessage()
            );
        }

        $this->assertDatabaseCount('pengembalian_aset', 0);
        $this->assertDatabaseCount('detail_pengembalian', 0);

        $this->assertDatabaseHas('aset', [
            'kode_aset' => $loan['kode_aset'][0],
            'status_aset' => 'Dipinjam',
        ]);

        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $loan['id_peminjaman'],
            'status_peminjaman' => 'Dipinjam',
            'jumlah_dikembalikan' => 0,
        ]);
    }

    // TC-AM-PGN-005
    public function test_TC_AM_PGN_005_gagal_memperbarui_status_aset(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin)->withSession([
            'asset_management_authenticated' => true,
            'asset_management_user_id' => $admin->id,
        ]);

        $loan = $this->createLoan(1);

        DB::listen(function ($query) {
            if (str_contains(
                strtolower($query->sql),
                'update `aset`'
            )) {
                throw new RuntimeException('Simulasi kegagalan update aset');
            }
        });

        $this->withoutExceptionHandling();

        try {
            $this->submitReturn(
                $loan['id_peminjaman'],
                [$loan['kode_aset'][0] => 'Baik']
            );

            $this->fail('Seharusnya terjadi kegagalan update aset.');
        } catch (RuntimeException $exception) {
            $this->assertSame(
                'Simulasi kegagalan update aset',
                $exception->getMessage()
            );
        }

        $this->assertDatabaseCount('pengembalian_aset', 0);
        $this->assertDatabaseCount('detail_pengembalian', 0);

        $this->assertDatabaseHas('aset', [
            'kode_aset' => $loan['kode_aset'][0],
            'status_aset' => 'Dipinjam',
        ]);

        $this->assertDatabaseHas('detail_unit_peminjaman', [
            'kode_aset' => $loan['kode_aset'][0],
            'status_unit' => 'Dipinjam',
        ]);

        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $loan['id_peminjaman'],
            'status_peminjaman' => 'Dipinjam',
            'jumlah_dikembalikan' => 0,
        ]);
    }

    // TC-AM-PGN-006
    public function test_TC_AM_PGN_006_pengembalian_unit_yang_sama_dua_kali(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin)->withSession([
            'asset_management_authenticated' => true,
            'asset_management_user_id' => $admin->id,
        ]);

        $loan = $this->createLoan(2);

        $kodeDikembalikan = $loan['kode_aset'][0];

        $this->submitReturn(
            $loan['id_peminjaman'],
            [$kodeDikembalikan => 'Baik']
        );

        $this->assertDatabaseCount('pengembalian_aset', 1);
        $this->assertDatabaseCount('detail_pengembalian', 1);

        $response = $this->submitReturn(
            $loan['id_peminjaman'],
            [$kodeDikembalikan => 'Baik']
        );

        $response->assertSessionHasErrors();

        $this->assertDatabaseCount('pengembalian_aset', 1);
        $this->assertDatabaseCount('detail_pengembalian', 1);

        $this->assertDatabaseHas('aset', [
            'kode_aset' => $kodeDikembalikan,
            'status_aset' => 'Tersedia',
        ]);

        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $loan['id_peminjaman'],
            'status_peminjaman' => 'Sebagian Dikembalikan',
            'jumlah_dikembalikan' => 1,
        ]);
    }
}
