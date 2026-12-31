<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class PengembalianAsetTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat akun admin untuk pengujian.
     */
    private function createAdmin(): User
    {
        $user = User::factory()->create();

        $user->forceFill([
            'role' => 'admin',
        ])->save();

        return $user;
    }

    /**
     * Membuat data peminjaman beserta unit aset.
     */
    private function createLoan(int $jumlahUnit = 2): array
    {
        $kategori = 'KAT-TEST';

        DB::table('kategori_aset')->insert([
            'id_kategori' => $kategori,
            'nama_kategori' => 'Kategori Test',
            'deskripsi' => 'Kategori pengujian',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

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

    /**
     * Mengirim permintaan pengembalian aset.
     */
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

    /**
     * Menyiapkan autentikasi admin.
     */
    private function loginAsAdmin(): User
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->withSession([
            'asset_management_authenticated' => true,
            'asset_management_user_id' => $admin->id,
        ]);

        return $admin;
    }

    // =====================================================
    // UT-AM-PGN-001
    // Admin mencatat pengembalian seluruh unit dalam
    // kondisi baik.
    // =====================================================

    public function test_UT_AM_PGN_001_pengembalian_semua_unit_dalam_kondisi_baik(): void
    {
        $this->loginAsAdmin();

        $loan = $this->createLoan(2);

        $units = array_fill_keys($loan['kode_aset'], 'Baik');

        $response = $this->submitReturn(
            $loan['id_peminjaman'],
            $units
        );

        $idPengembalian = DB::table('pengembalian_aset')
            ->where('id_peminjaman', $loan['id_peminjaman'])
            ->value('id_pengembalian');

        $this->assertNotNull($idPengembalian);

        $response->assertRedirect(
            route('pengembalian.show', $idPengembalian)
        );

        // Memastikan transaksi peminjaman selesai.
        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $loan['id_peminjaman'],
            'status_peminjaman' => 'Dikembalikan',
            'jumlah_dikembalikan' => 2,
        ]);

        foreach ($loan['kode_aset'] as $kode) {
            // Memastikan aset kembali tersedia.
            $this->assertDatabaseHas('aset', [
                'kode_aset' => $kode,
                'status_aset' => 'Tersedia',
                'kondisi_aset' => 'Baik',
            ]);

            // Memastikan unit peminjaman telah dikembalikan.
            $this->assertDatabaseHas('detail_unit_peminjaman', [
                'kode_aset' => $kode,
                'status_unit' => 'Dikembalikan',
            ]);

            // Memastikan riwayat perubahan status aset tercatat.
            $this->assertDatabaseHas('riwayat_aset', [
                'kode_aset' => $kode,
                'status_sebelumnya' => 'Dipinjam',
                'status_sesudahnya' => 'Tersedia',
            ]);
        }

        $this->assertDatabaseCount('detail_pengembalian', 2);
    }

    // =====================================================
    // UT-AM-PGN-002
    // Admin mencatat pengembalian sebagian unit.
    // =====================================================

    public function test_UT_AM_PGN_002_pengembalian_sebagian_unit(): void
    {
        $this->loginAsAdmin();

        $loan = $this->createLoan(2);

        $kodeDikembalikan = $loan['kode_aset'][0];
        $kodeMasihDipinjam = $loan['kode_aset'][1];

        $response = $this->submitReturn(
            $loan['id_peminjaman'],
            [
                $kodeDikembalikan => 'Rusak Ringan',
            ]
        );

        $response->assertRedirect();

        // Memastikan transaksi berstatus sebagian dikembalikan.
        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $loan['id_peminjaman'],
            'status_peminjaman' => 'Sebagian Dikembalikan',
            'jumlah_dikembalikan' => 1,
        ]);

        // Memastikan aset yang dikembalikan perlu diperbaiki.
        $this->assertDatabaseHas('aset', [
            'kode_aset' => $kodeDikembalikan,
            'status_aset' => 'Perlu Perbaikan',
            'kondisi_aset' => 'Rusak Ringan',
        ]);

        // Memastikan aset yang belum dikembalikan tetap dipinjam.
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

    // =====================================================
    // UT-AM-PGN-003
    // Jumlah pengembalian melebihi sisa pinjaman.
    // =====================================================

    public function test_UT_AM_PGN_003_jumlah_pengembalian_melebihi_sisa_peminjaman(): void
    {
        $this->loginAsAdmin();

        $loan = $this->createLoan(1);

        $response = $this->submitReturn(
            $loan['id_peminjaman'],
            [
                $loan['kode_aset'][0] => 'Baik',
                'AST-TIDAK-TERDAFTAR' => 'Baik',
            ]
        );

        // Sistem harus menolak data unit yang tidak terdaftar.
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

    // =====================================================
    // UT-AM-PGN-004
    // Sistem gagal menyimpan data pengembalian.
    // =====================================================

    public function test_UT_AM_PGN_004_gagal_menyimpan_data_pengembalian(): void
    {
        $this->loginAsAdmin();

        $loan = $this->createLoan(1);

        $shouldFail = true;

        // Simulasi kegagalan sebelum query INSERT dijalankan.
        DB::connection()->beforeExecuting(
            function ($sql, $bindings, $connection) use (&$shouldFail) {
                if (
                    $shouldFail &&
                    str_contains(
                        strtolower($sql),
                        'insert into `detail_pengembalian`'
                    )
                ) {
                    $shouldFail = false;

                    throw new RuntimeException(
                        'Simulasi kegagalan penyimpanan'
                    );
                }
            }
        );

        $this->withoutExceptionHandling();

        try {
            $this->submitReturn(
                $loan['id_peminjaman'],
                [
                    $loan['kode_aset'][0] => 'Baik',
                ]
            );

            $this->fail('Seharusnya terjadi kegagalan penyimpanan.');
        } catch (RuntimeException $exception) {
            $this->assertSame(
                'Simulasi kegagalan penyimpanan',
                $exception->getMessage()
            );
        }

        // Memastikan transaksi pengembalian dibatalkan.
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

    // =====================================================
    // UT-AM-PGN-005
    // Sistem gagal memperbarui status aset.
    // =====================================================

    public function test_UT_AM_PGN_005_gagal_memperbarui_status_aset(): void
    {
        $this->loginAsAdmin();

        $loan = $this->createLoan(1);

        $shouldFail = true;

        // Simulasi kegagalan sebelum query UPDATE aset dijalankan.
        DB::connection()->beforeExecuting(
            function ($sql, $bindings, $connection) use (&$shouldFail) {
                if (
                    $shouldFail &&
                    str_contains(
                        strtolower($sql),
                        'update `aset`'
                    )
                ) {
                    $shouldFail = false;

                    throw new RuntimeException(
                        'Simulasi kegagalan update aset'
                    );
                }
            }
        );

        $this->withoutExceptionHandling();

        try {
            $this->submitReturn(
                $loan['id_peminjaman'],
                [
                    $loan['kode_aset'][0] => 'Baik',
                ]
            );

            $this->fail('Seharusnya terjadi kegagalan update aset.');
        } catch (RuntimeException $exception) {
            $this->assertSame(
                'Simulasi kegagalan update aset',
                $exception->getMessage()
            );
        }

        // Memastikan seluruh perubahan dibatalkan.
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

    // =====================================================
    // UT-AM-PGN-006
    // Unit yang sama dikembalikan dua kali.
    // =====================================================

    public function test_UT_AM_PGN_006_pengembalian_unit_yang_sama_dua_kali(): void
    {
        $this->loginAsAdmin();

        $loan = $this->createLoan(2);

        $kodeDikembalikan = $loan['kode_aset'][0];

        // Pengembalian pertama.
        $this->submitReturn(
            $loan['id_peminjaman'],
            [
                $kodeDikembalikan => 'Baik',
            ]
        );

        $this->assertDatabaseCount('pengembalian_aset', 1);
        $this->assertDatabaseCount('detail_pengembalian', 1);

        // Pengembalian kedua untuk unit yang sama.
        $response = $this->submitReturn(
            $loan['id_peminjaman'],
            [
                $kodeDikembalikan => 'Baik',
            ]
        );

        // Sistem harus menolak pengembalian ganda.
        $response->assertSessionHasErrors();

        // Tidak boleh ada catatan pengembalian tambahan.
        $this->assertDatabaseCount('pengembalian_aset', 1);
        $this->assertDatabaseCount('detail_pengembalian', 1);

        // Status aset harus tetap benar.
        $this->assertDatabaseHas('aset', [
            'kode_aset' => $kodeDikembalikan,
            'status_aset' => 'Tersedia',
        ]);

        $this->assertDatabaseHas('detail_unit_peminjaman', [
            'kode_aset' => $kodeDikembalikan,
            'status_unit' => 'Dikembalikan',
        ]);

        // Transaksi tetap sebagian dikembalikan.
        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $loan['id_peminjaman'],
            'status_peminjaman' => 'Sebagian Dikembalikan',
            'jumlah_dikembalikan' => 1,
        ]);
    }


    // =====================================================
    // UT-AM-PGN-007
    // Pengembalian unit dalam kondisi Baik ketika
    // Jenis Aset berstatus Nonaktif.
    // =====================================================

    public function test_UT_AM_PGN_007_pengembalian_baik_saat_jenis_aset_nonaktif(): void
    {
        $this->loginAsAdmin();

        // Menyiapkan satu unit yang sedang dipinjam.
        $loan = $this->createLoan(1);

        $kodeAset = $loan['kode_aset'][0];

        // Menonaktifkan Jenis Aset melalui controller.
        $responseNonaktif = $this->patch(
            route('jenis-aset.status', 'JNS-TEST')
        );

        $responseNonaktif->assertRedirect(
            route('jenis-aset.index')
        );

        // Memastikan Jenis Aset menjadi Nonaktif.
        $this->assertDatabaseHas('jenis_aset', [
            'id_jenis' => 'JNS-TEST',
            'status_jenis' => 'Nonaktif',
        ]);

        // Unit yang sedang dipinjam tidak ikut dinonaktifkan.
        $this->assertDatabaseHas('aset', [
            'kode_aset' => $kodeAset,
            'status_aset' => 'Dipinjam',
            'kondisi_aset' => 'Baik',
        ]);

        // Memastikan belum ada unit yang tersedia.
        $this->assertSame(
            0,
            DB::table('aset')
                ->where('id_jenis', 'JNS-TEST')
                ->where('status_aset', 'Tersedia')
                ->count()
        );

        // Mengembalikan unit dalam kondisi Baik.
        $responsePengembalian = $this->submitReturn(
            $loan['id_peminjaman'],
            [
                $kodeAset => 'Baik',
            ]
        );

        $idPengembalian = DB::table('pengembalian_aset')
            ->where('id_peminjaman', $loan['id_peminjaman'])
            ->value('id_pengembalian');

        // Memastikan pengembalian berhasil.
        $this->assertNotNull($idPengembalian);

        $responsePengembalian->assertRedirect(
            route('pengembalian.show', $idPengembalian)
        );

        // Unit harus tetap Nonaktif meskipun kondisinya Baik.
        $this->assertDatabaseHas('aset', [
            'kode_aset' => $kodeAset,
            'kondisi_aset' => 'Baik',
            'status_aset' => 'Nonaktif',
        ]);

        // Detail unit peminjaman harus tercatat Dikembalikan.
        $this->assertDatabaseHas('detail_unit_peminjaman', [
            'kode_aset' => $kodeAset,
            'status_unit' => 'Dikembalikan',
        ]);

        // Memastikan detail pengembalian tersimpan.
        $this->assertDatabaseHas('detail_pengembalian', [
            'id_pengembalian' => $idPengembalian,
            'id_aset' => $kodeAset,
            'kondisi' => 'Baik',
            'status' => 'Dikembalikan',
        ]);

        // Memastikan riwayat perubahan status tercatat.
        $this->assertDatabaseHas('riwayat_aset', [
            'kode_aset' => $kodeAset,
            'status_sebelumnya' => 'Dipinjam',
            'status_sesudahnya' => 'Nonaktif',
            'kondisi_sesudahnya' => 'Baik',
        ]);

        // Memastikan transaksi peminjaman selesai.
        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $loan['id_peminjaman'],
            'status_peminjaman' => 'Dikembalikan',
            'jumlah_dikembalikan' => 1,
        ]);

        // Memastikan stok total tidak berubah.
        $this->assertDatabaseHas('jenis_aset', [
            'id_jenis' => 'JNS-TEST',
            'stok' => 1,
            'status_jenis' => 'Nonaktif',
        ]);

        // Memastikan stok tersedia tetap 0.
        $jumlahTersedia = DB::table('aset')
            ->where('id_jenis', 'JNS-TEST')
            ->where('status_aset', 'Tersedia')
            ->count();

        $this->assertSame(0, $jumlahTersedia);
    }

}
