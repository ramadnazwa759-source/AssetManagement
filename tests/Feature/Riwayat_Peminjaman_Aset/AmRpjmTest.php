<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AmRpjmTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    // TC-AM-RPJM-002
    // Menampilkan pesan ketika belum ada riwayat peminjaman
    public function test_tc_am_rpjm_002_menampilkan_pesan_riwayat_kosong(): void
    {
        $response = $this->withSession([
            'asset_management_authenticated' => true,
        ])->get(route('peminjaman.index'));

        $response->assertOk();
        $response->assertSee('Belum ada transaksi peminjaman');
    }

    // TC-AM-RPJM-003
    // Menampilkan respons 404 ketika detail peminjaman tidak ditemukan
    public function test_tc_am_rpjm_003_detail_peminjaman_tidak_ditemukan(): void
    {
        $response = $this->withSession([
            'asset_management_authenticated' => true,
        ])->get(route('peminjaman.show', 999999));

        $response->assertNotFound();
    }

    // TC-AM-RPJM-008
    // Menampilkan seluruh riwayat ketika tidak ada filter yang dipilih
    public function test_tc_am_rpjm_008_menampilkan_seluruh_riwayat_tanpa_filter(): void
    {
        $sekarang = now();

        // Membuat data pengujian sesuai struktur tabel pada migration
        Schema::disableForeignKeyConstraints();

        try {
            DB::table('jenis_aset')->insert([
                'id_jenis' => 'JNS-TEST',
                'id_sub_kategori_aset' => 'SUB-TEST',
                'nama_jenis' => 'Jenis Pengujian',
                'stok' => 10,
                'deskripsi' => 'Data untuk pengujian',
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ]);

                DB::table('peminjaman_aset')->insert([
        [
            'kode_peminjaman' => 'PJM-TEST-001',
            'id_jenis' => 'JNS-TEST',
            'nama_peminjam' => 'Peminjam Pengujian A',
            'tanggal_pinjam' => '2026-11-01',
            'jumlah_pinjam' => 1,
            'tujuan' => 'Pengujian riwayat peminjaman',
            'tanggal_pengembalian' => '2026-11-03',
            'jumlah_dikembalikan' => 1,
            'status_peminjaman' => 'Dikembalikan',
            'catatan' => null,
            'created_at' => $sekarang,
            'updated_at' => $sekarang,
        ],
        [
            'kode_peminjaman' => 'PJM-TEST-002',
            'id_jenis' => 'JNS-TEST',
            'nama_peminjam' => 'Peminjam Pengujian B',
            'tanggal_pinjam' => '2026-11-02',
            'jumlah_pinjam' => 2,
            'tujuan' => 'Pengujian riwayat peminjaman',
            'tanggal_pengembalian' => null,
            'jumlah_dikembalikan' => 0,
            'status_peminjaman' => 'Dipinjam',
            'catatan' => null,
            'created_at' => $sekarang,
            'updated_at' => $sekarang,
        ],
    ]);

        } finally {
            Schema::enableForeignKeyConstraints();
        }

        $response = $this->withSession([
            'asset_management_authenticated' => true,
        ])->get(route('peminjaman.index'));

        $response->assertOk();
        $response->assertSee('Peminjam Pengujian A');
        $response->assertSee('Peminjam Pengujian B');
        $response->assertDontSee('Data peminjaman tidak ditemukan');
    }

    // TC-AM-RPJM-009
// Menampilkan validasi ketika filter memiliki nilai tidak valid
public function test_tc_am_rpjm_009_filter_dengan_data_tidak_valid(): void
{
    $response = $this->withSession([
        'asset_management_authenticated' => true,
    ])->from(route('peminjaman.index'))
      ->get(route('peminjaman.index', [
          'status_peminjaman' => 'Status Tidak Valid',
      ]));

    $response->assertRedirect(route('peminjaman.index'));
    $response->assertSessionHasErrors('status_peminjaman');
}
}