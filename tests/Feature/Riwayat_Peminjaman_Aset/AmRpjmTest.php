<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
use RuntimeException;

class AmRpjmTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function loginAdmin()
    {
        return $this->withSession([
            'asset_management_authenticated' => true,
        ]);
    }

    private function buatRiwayat(
        string $kode,
        string $nama,
        string $tanggal = '2026-11-01',
        string $status = 'Dipinjam'
    ): void {
        $sekarang = now();

        Schema::disableForeignKeyConstraints();

        try {
            if (!DB::table('jenis_aset')->where('id_jenis', 'JNS-TEST')->exists()) {
                DB::table('jenis_aset')->insert([
                    'id_jenis' => 'JNS-TEST',
                    'id_sub_kategori_aset' => 'SUB-TEST',
                    'nama_jenis' => 'Jenis Pengujian',
                    'stok' => 10,
                    'deskripsi' => 'Data untuk pengujian',
                    'created_at' => $sekarang,
                    'updated_at' => $sekarang,
                ]);
            }

            DB::table('peminjaman_aset')->insert([
                'kode_peminjaman' => $kode,
                'id_jenis' => 'JNS-TEST',
                'nama_peminjam' => $nama,
                'tanggal_pinjam' => $tanggal,
                'jumlah_pinjam' => 1,
                'tujuan' => 'Pengujian riwayat peminjaman',
                'tanggal_pengembalian' => $status === 'Dikembalikan'
                    ? '2026-11-03'
                    : null,
                'jumlah_dikembalikan' => $status === 'Dikembalikan' ? 1 : 0,
                'status_peminjaman' => $status,
                'catatan' => null,
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ]);
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }

    // TC-AM-RPJM-001
    // Admin melihat riwayat peminjaman beserta informasi pengembalian.
    public function test_tc_am_rpjm_001_menampilkan_riwayat_peminjaman(): void
    {
        $this->buatRiwayat(
            'PJM-TEST-001',
            'Peminjam Pengujian',
            '2026-11-01',
            'Dikembalikan'
        );

        $response = $this->loginAdmin()
            ->get(route('peminjaman.index'));

        $response->assertOk();
        $response->assertSee('PJM-TEST-001');
        $response->assertSee('Peminjam Pengujian');
        $response->assertSee('Dikembalikan');
    }

    // TC-AM-RPJM-002
    // Menampilkan informasi ketika belum ada transaksi peminjaman.
    public function test_tc_am_rpjm_002_menampilkan_pesan_riwayat_kosong(): void
    {
        $response = $this->loginAdmin()
            ->get(route('peminjaman.index'));

        $response->assertOk();
        $response->assertSee('Belum ada transaksi peminjaman');
    }

    // TC-AM-RPJM-003
    // Menampilkan 404 ketika detail peminjaman tidak ditemukan.
    public function test_tc_am_rpjm_003_detail_peminjaman_tidak_ditemukan(): void
    {
        $response = $this->loginAdmin()
            ->get(route('peminjaman.show', '999999'));

        $response->assertNotFound();
    }

    // TC-AM-RPJM-004
    // Simulasi kegagalan ketika memuat riwayat.
    public function test_tc_am_rpjm_004_gagal_memuat_riwayat(): void
    {
        DB::listen(function ($query) {
            if (str_contains($query->sql, 'peminjaman_aset')) {
                throw new RuntimeException(
                    'Simulasi kegagalan memuat riwayat.'
                );
            }
        });

        $this->withoutExceptionHandling();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            'Simulasi kegagalan memuat riwayat.'
        );

        $this->loginAdmin()
            ->get(route('peminjaman.index'));
    }

    // TC-AM-RPJM-005
    // Simulasi server tidak merespons ketika membuka detail riwayat.
    public function test_tc_am_rpjm_005_server_tidak_merespons_saat_membuka_detail(): void
    {
        $this->buatRiwayat(
            'PJM-TEST-005',
            'Peminjam Pengujian'
        );

        $id = DB::table('peminjaman_aset')
            ->where('kode_peminjaman', 'PJM-TEST-005')
            ->value('id_peminjaman');

        DB::listen(function ($query) {
            if (str_contains($query->sql, 'peminjaman_aset')) {
                throw new RuntimeException(
                    'Simulasi server tidak merespons.'
                );
            }
        });

        $this->withoutExceptionHandling();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            'Simulasi server tidak merespons.'
        );

        $this->loginAdmin()
            ->get(route('peminjaman.show', $id));
    }

    // TC-AM-RPJM-006
    // Admin mencari dan memfilter riwayat peminjaman.
    public function test_tc_am_rpjm_006_mencari_dan_memfilter_riwayat(): void
    {
        $this->buatRiwayat(
            'PJM-TEST-006',
            'Andi Pengujian',
            '2026-11-01',
            'Dipinjam'
        );

        $this->buatRiwayat(
            'PJM-TEST-007',
            'Budi Pengujian',
            '2026-11-02',
            'Dikembalikan'
        );

        $response = $this->loginAdmin()
            ->get(route('peminjaman.index', [
                'search' => 'Andi Pengujian',
                'status_peminjaman' => 'Dipinjam',
            ]));

        $response->assertOk();
        $response->assertSee('Andi Pengujian');
        $response->assertDontSee('Budi Pengujian');
    }

    // TC-AM-RPJM-007
    // Menampilkan informasi ketika pencarian tidak menemukan data.
    public function test_tc_am_rpjm_007_riwayat_tidak_ditemukan(): void
    {
        $response = $this->loginAdmin()
            ->get(route('peminjaman.index', [
                'search' => 'Nama Tidak Ada',
            ]));

        $response->assertOk();
        $response->assertSee('Data peminjaman tidak ditemukan');
    }

    // TC-AM-RPJM-008
    // Menampilkan seluruh riwayat tanpa filter.
    public function test_tc_am_rpjm_008_menampilkan_seluruh_riwayat_tanpa_filter(): void
    {
        $this->buatRiwayat(
            'PJM-TEST-008A',
            'Peminjam Pengujian A'
        );

        $this->buatRiwayat(
            'PJM-TEST-008B',
            'Peminjam Pengujian B'
        );

        $response = $this->loginAdmin()
            ->get(route('peminjaman.index'));

        $response->assertOk();
        $response->assertSee('Peminjam Pengujian A');
        $response->assertSee('Peminjam Pengujian B');
    }

    // TC-AM-RPJM-009
    // Menguji kegagalan validasi ketika filter tidak valid.
    public function test_tc_am_rpjm_009_gagal_memproses_filter(): void
    {
        $response = $this->loginAdmin()
            ->from(route('peminjaman.index'))
            ->get(route('peminjaman.index', [
                'status_peminjaman' => 'Status Tidak Valid',
            ]));

        $response->assertRedirect(route('peminjaman.index'));
        $response->assertSessionHasErrors('status_peminjaman');
    }

    // TC-AM-RPJM-010
    // Simulasi database gagal diakses ketika mencari riwayat.
    public function test_tc_am_rpjm_010_database_tidak_dapat_diakses(): void
    {
        DB::listen(function ($query) {
            if (str_contains($query->sql, 'peminjaman_aset')) {
                throw new RuntimeException(
                    'Simulasi database tidak dapat diakses.'
                );
            }
        });

        $this->withoutExceptionHandling();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            'Simulasi database tidak dapat diakses.'
        );

        $this->loginAdmin()
            ->get(route('peminjaman.index', [
                'search' => 'Peminjam',
            ]));
    }
}
