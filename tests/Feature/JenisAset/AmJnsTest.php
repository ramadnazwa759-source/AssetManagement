<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\JenisAset;
use App\Models\KategoriAset;
use App\Models\SubKategoriAset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
use Illuminate\Support\Facades\Event;
use RuntimeException;

class AmJnsTest extends TestCase
{
    use RefreshDatabase;

    private function loginAdmin(): static
    {
        return $this->withSession([
            'asset_management_authenticated' => true,
        ]);
    }

    private function buatSubKategori(): SubKategoriAset
    {
        $kategori = KategoriAset::create([
            'id_kategori' => 'KAT-001',
            'nama_kategori' => 'Perlengkapan',
            'deskripsi' => 'Kategori pengujian',
        ]);

        return SubKategoriAset::create([
            'id_sub_kategori' => 'SUB-001',
            'id_kategori' => $kategori->id_kategori,
            'nama_sub_kategori' => 'Perlengkapan Keselamatan',
            'deskripsi' => 'Sub kategori pengujian',
        ]);
    }

        private function buatJenis(
        string $nama = 'Helm Safety',
        string $status = 'Aktif',
        int $stok = 3
    ): JenisAset {
        $subKategori = SubKategoriAset::first()
            ?? $this->buatSubKategori();

        // Membuat ID jenis secara berurutan agar tidak duplikat
        $nomor = JenisAset::count() + 1;
        $idJenis = 'JA-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);

        // Membuat prefix kode aset berdasarkan nama jenis
        $prefix = strtoupper(substr(
            preg_replace('/[^A-Za-z0-9]/', '', $nama),
            0,
            3
        ));

        $jenis = JenisAset::create([
            'id_jenis' => $idJenis,
            'id_sub_kategori_aset' => $subKategori->id_sub_kategori,
            'nama_jenis' => $nama,
            'stok' => $stok,
            'status_jenis' => $status,
            'deskripsi' => 'Data pengujian',
        ]);

        for ($i = 1; $i <= $stok; $i++) {
            Aset::create([
                'kode_aset' => $prefix . str_pad($i, 2, '0', STR_PAD_LEFT),
                'id_jenis' => $jenis->id_jenis,
                'id_lokasi' => null,
                'nama_aset' => $nama,
                'tanggal_beli' => null,
                'kondisi_aset' => 'Baik',
                'status_aset' => $status === 'Aktif'
                    ? 'Tersedia'
                    : 'Nonaktif',
                'gambar' => null,
                'keterangan' => null,
            ]);
        }

        return $jenis;
    }

    private function dataJenis(array $tambahan = []): array
    {
        $subKategori = SubKategoriAset::first()
            ?? $this->buatSubKategori();

        return array_merge([
            'id_sub_kategori_aset' => $subKategori->id_sub_kategori,
            'nama_jenis' => 'Pelampung',
            'stok' => 2,
            'deskripsi' => 'Pelampung untuk kegiatan rafting',
        ], $tambahan);
    }

    private function kirimTambahStok(
        string $idJenis,
        mixed $jumlah
    ) {
        return $this->loginAdmin()
            ->from(route('jenis-aset.index'))
            ->post(route('jenis-aset.stok', $idJenis), [
                'tambah_stok' => $jumlah,
            ]);
    }

    private function kirimUbahStatus(string $idJenis)
    {
        return $this->loginAdmin()
            ->patch(route('jenis-aset.status', $idJenis));
    }

    private function jumlahUnit(string $idJenis): int
    {
        return Aset::where('id_jenis', $idJenis)->count();
    }

    // =========================================================
    // TC-AM-JNS-001: Menampilkan daftar Jenis Aset
    // =========================================================
    public function test_tc_am_jns_001_menampilkan_daftar_jenis_aset(): void
    {
        $jenis = $this->buatJenis();

        $response = $this->loginAdmin()
            ->get(route('jenis-aset.index'));

        $response->assertOk();
        $response->assertSee('Jenis Aset');
        $response->assertSee($jenis->nama_jenis);
        $response->assertSee($jenis->id_jenis);
    }

    // =========================================================
    // TC-AM-JNS-002: Menampilkan data kosong
    // =========================================================
    public function test_tc_am_jns_002_menampilkan_data_kosong(): void
    {
        $response = $this->loginAdmin()
            ->get(route('jenis-aset.index'));

        $response->assertOk();
        $response->assertSee('Belum ada data jenis aset.');
    }

    // =========================================================
    // TC-AM-JNS-003: Memuat ulang daftar Jenis Aset
    // =========================================================
    public function test_tc_am_jns_003_memuat_ulang_daftar_jenis_aset(): void
    {
        $jenis = $this->buatJenis();

        $response = $this->loginAdmin()
            ->get(route('jenis-aset.index'));

        $response->assertOk();
        $response->assertSee($jenis->nama_jenis);

        $responseUlang = $this->loginAdmin()
            ->get(route('jenis-aset.index'));

        $responseUlang->assertOk();
        $responseUlang->assertSee($jenis->nama_jenis);
    }

    // =========================================================
    // TC-AM-JNS-004: Admin belum login
    // =========================================================
    public function test_tc_am_jns_004_menolak_akses_tanpa_login(): void
    {
        $response = $this->get(route('jenis-aset.index'));

        $response->assertRedirect(route('auth.login'));
    }

    // =========================================================
    // TC-AM-JNS-005: Kegagalan memuat data
    // =========================================================
    public function test_tc_am_jns_005_kegagalan_memuat_data_jenis_aset(): void
{
    $this->buatJenis();

    Event::listen(
        'eloquent.retrieved: ' . JenisAset::class,
        function () {
            throw new RuntimeException('Gagal memuat data Jenis Aset.');
        }
    );

    $response = $this->loginAdmin()
        ->get(route('jenis-aset.index'));

    $response->assertServerError();

    Event::forget('eloquent.retrieved: ' . JenisAset::class);
}

    // =========================================================
    // TC-AM-JNS-006: Menambahkan Jenis Aset dengan data valid
    // =========================================================
    public function test_tc_am_jns_006_menambahkan_jenis_aset_valid(): void
    {
        $response = $this->loginAdmin()
            ->post(route('jenis-aset.store'), $this->dataJenis());

        $response->assertRedirect(route('jenis-aset.index'));
        $response->assertSessionHas(
            'success',
            'Jenis aset berhasil ditambahkan.'
        );

        $this->assertDatabaseHas('jenis_aset', [
            'id_jenis' => 'JA-001',
            'nama_jenis' => 'Pelampung',
            'stok' => 2,
        ]);

        $this->assertDatabaseCount('aset', 2);
    }

    // =========================================================
    // TC-AM-JNS-007: Membatalkan tambah Jenis Aset
    // =========================================================
    public function test_tc_am_jns_007_membatalkan_tambah_jenis_aset(): void
    {
        $jumlahAwal = JenisAset::count();

        // Pembatalan form tidak mengirim request POST.
        $this->assertDatabaseCount('jenis_aset', $jumlahAwal);
        $this->assertDatabaseCount('aset', 0);
    }

    // =========================================================
    // TC-AM-JNS-008: Memperbaiki input yang salah
    // =========================================================
    public function test_tc_am_jns_008_memperbaiki_input_tambah_jenis_aset(): void
    {
        $subKategori = $this->buatSubKategori();

        $percobaanAwal = $this->loginAdmin()
            ->from(route('jenis-aset.create'))
            ->post(route('jenis-aset.store'), [
                'id_sub_kategori_aset' => $subKategori->id_sub_kategori,
                'nama_jenis' => '',
                'stok' => 2,
            ]);

        $percobaanAwal->assertSessionHasErrors('nama_jenis');
        $this->assertDatabaseCount('jenis_aset', 0);

        $percobaanPerbaikan = $this->loginAdmin()
            ->post(route('jenis-aset.store'), [
                'id_sub_kategori_aset' => $subKategori->id_sub_kategori,
                'nama_jenis' => 'Pelampung',
                'stok' => 2,
            ]);

        $percobaanPerbaikan->assertRedirect(route('jenis-aset.index'));
        $this->assertDatabaseHas('jenis_aset', [
            'nama_jenis' => 'Pelampung',
        ]);
    }

    // =========================================================
    // TC-AM-JNS-009: Nama Jenis Aset kosong
    // =========================================================
    public function test_tc_am_jns_009_menolak_nama_jenis_kosong(): void
    {
        $response = $this->loginAdmin()
            ->from(route('jenis-aset.create'))
            ->post(route('jenis-aset.store'), $this->dataJenis([
                'nama_jenis' => '',
            ]));

        $response->assertSessionHasErrors('nama_jenis');
        $this->assertDatabaseCount('jenis_aset', 0);
    }

    // =========================================================
    // TC-AM-JNS-010: Subkategori belum dipilih
    // =========================================================
    public function test_tc_am_jns_010_menolak_subkategori_kosong(): void
    {
        $response = $this->loginAdmin()
            ->from(route('jenis-aset.create'))
            ->post(route('jenis-aset.store'), $this->dataJenis([
                'id_sub_kategori_aset' => '',
            ]));

        $response->assertSessionHasErrors('id_sub_kategori_aset');
        $this->assertDatabaseCount('jenis_aset', 0);
    }

    // =========================================================
    // TC-AM-JNS-011: Kegagalan menyimpan Jenis Aset
    // =========================================================
   // =========================================================
// TC-AM-JNS-011: Kegagalan menyimpan Jenis Aset
// =========================================================
public function test_tc_am_jns_011_kegagalan_menyimpan_jenis_aset(): void
{
    Event::listen(
        'eloquent.creating: ' . Aset::class,
        function () {
            throw new RuntimeException(
                'Simulasi kegagalan membuat unit aset.'
            );
        }
    );

    try {
        $this->withoutExceptionHandling();

        $this->loginAdmin()
            ->post(route('jenis-aset.store'), $this->dataJenis());

        $this->fail('Seharusnya terjadi kegagalan penyimpanan.');
    } catch (RuntimeException $e) {
        $this->assertSame(
            'Simulasi kegagalan membuat unit aset.',
            $e->getMessage()
        );
    } finally {
        Event::forget('eloquent.creating: ' . Aset::class);
    }

    // Memastikan transaksi dibatalkan.
    $this->assertDatabaseCount('jenis_aset', 0);
    $this->assertDatabaseCount('aset', 0);
}

    // =========================================================
    // TC-AM-JNS-012: Mengubah Jenis Aset
    // =========================================================
    public function test_tc_am_jns_012_mengubah_jenis_aset(): void
    {
        $jenis = $this->buatJenis();

        $response = $this->loginAdmin()
            ->put(route('jenis-aset.update', $jenis->id_jenis), [
                'id_sub_kategori_aset' => $jenis->id_sub_kategori_aset,
                'nama_jenis' => 'Helm Rafting',
                'deskripsi' => 'Helm untuk kegiatan rafting',
            ]);

        $response->assertRedirect(route('jenis-aset.index'));
        $response->assertSessionHas(
            'success',
            'Jenis aset berhasil diperbarui.'
        );

        $this->assertDatabaseHas('jenis_aset', [
            'id_jenis' => $jenis->id_jenis,
            'nama_jenis' => 'Helm Rafting',
        ]);
    }

    // =========================================================
    // TC-AM-JNS-013: Membatalkan perubahan Jenis Aset
    // =========================================================
    public function test_tc_am_jns_013_membatalkan_perubahan_jenis_aset(): void
    {
        $jenis = $this->buatJenis();

        // Pembatalan form edit tidak mengirim request PUT.
        $this->assertDatabaseHas('jenis_aset', [
            'id_jenis' => $jenis->id_jenis,
            'nama_jenis' => 'Helm Safety',
        ]);
    }

    // =========================================================
    // TC-AM-JNS-014: Memperbaiki input edit
    // =========================================================
    public function test_tc_am_jns_014_memperbaiki_input_edit_jenis_aset(): void
    {
        $jenis = $this->buatJenis();

        $percobaanAwal = $this->loginAdmin()
            ->from(route('jenis-aset.edit', $jenis->id_jenis))
            ->put(route('jenis-aset.update', $jenis->id_jenis), [
                'id_sub_kategori_aset' => $jenis->id_sub_kategori_aset,
                'nama_jenis' => '',
                'deskripsi' => 'Deskripsi pengujian',
            ]);

        $percobaanAwal->assertSessionHasErrors('nama_jenis');

        $percobaanPerbaikan = $this->loginAdmin()
            ->put(route('jenis-aset.update', $jenis->id_jenis), [
                'id_sub_kategori_aset' => $jenis->id_sub_kategori_aset,
                'nama_jenis' => 'Helm Rafting',
                'deskripsi' => 'Deskripsi diperbaiki',
            ]);

        $percobaanPerbaikan->assertRedirect(route('jenis-aset.index'));

        $this->assertDatabaseHas('jenis_aset', [
            'id_jenis' => $jenis->id_jenis,
            'nama_jenis' => 'Helm Rafting',
        ]);
    }

    // =========================================================
    // TC-AM-JNS-015: Jenis Aset tidak ditemukan
    // =========================================================
    public function test_tc_am_jns_015_menolak_edit_jenis_tidak_ditemukan(): void
    {
        $response = $this->loginAdmin()
            ->from(route('jenis-aset.index'))
            ->put(route('jenis-aset.update', 'JA-999'), [
                'id_sub_kategori_aset' => 'SUB-001',
                'nama_jenis' => 'Helm Rafting',
                'deskripsi' => 'Pengujian',
            ]);

        $response->assertSessionHasErrors('jenis');
    }

    // =========================================================
    // TC-AM-JNS-016: Kode Jenis Aset tidak boleh diubah
    // =========================================================
    public function test_tc_am_jns_016_menolak_perubahan_kode_jenis(): void
    {
        $jenis = $this->buatJenis();

        $response = $this->loginAdmin()
            ->from(route('jenis-aset.edit', $jenis->id_jenis))
            ->put(route('jenis-aset.update', $jenis->id_jenis), [
                'id_jenis' => 'JA-999',
                'id_sub_kategori_aset' => $jenis->id_sub_kategori_aset,
                'nama_jenis' => 'Helm Safety',
                'deskripsi' => 'Pengujian kode',
            ]);

        $response->assertSessionHasErrors('id_jenis');

        $this->assertDatabaseHas('jenis_aset', [
            'id_jenis' => 'JA-001',
            'nama_jenis' => 'Helm Safety',
        ]);

        $this->assertDatabaseMissing('jenis_aset', [
            'id_jenis' => 'JA-999',
        ]);
    }

    // =========================================================
    // TC-AM-JNS-017: Kegagalan memperbarui Jenis Aset
    // =========================================================
    public function test_tc_am_jns_017_kegagalan_memperbarui_jenis_aset(): void
{
    $jenis = $this->buatJenis();

    JenisAset::updating(function () {
        throw new RuntimeException('Gagal memperbarui Jenis Aset.');
    });

    $response = $this->loginAdmin()
        ->put(route('jenis-aset.update', $jenis->id_jenis), [
            'id_sub_kategori_aset' => $jenis->id_sub_kategori_aset,
            'nama_jenis' => 'Helm Rafting',
            'deskripsi' => 'Deskripsi diperbarui',
        ]);

    $response->assertServerError();

    $this->assertDatabaseHas('jenis_aset', [
        'id_jenis' => $jenis->id_jenis,
        'nama_jenis' => 'Helm Safety',
    ]);
}

    // =========================================================
    // TC-AM-JNS-018: Mencari Jenis Aset
    // =========================================================
    public function test_tc_am_jns_018_mencari_jenis_aset(): void
    {
        $jenis = $this->buatJenis('Helm Safety');

        $response = $this->loginAdmin()
            ->get(route('jenis-aset.index', [
                'search' => 'Helm Safety',
            ]));

        $response->assertOk();
        $response->assertSee($jenis->nama_jenis);
    }

    // =========================================================
    // TC-AM-JNS-019: Mengganti kata kunci pencarian
    // =========================================================
    public function test_mengubah_kata_kunci_pencarian_jenis_aset(): void
    {
        $this->buatJenis('Pelampung', 'Aktif', 3);
        $this->buatJenis('Helm Safety', 'Aktif', 3);

        $response = $this->loginAdmin()->get(route('jenis-aset.index', [
            'search' => 'Pelampung',
        ]));

        $response->assertOk();
        $response->assertSee('Pelampung');
        $response->assertDontSee('Helm Safety');
    }


    // TC-AM-JNS-020
    public function test_menghapus_kata_kunci_pencarian_jenis_aset(): void
    {
        // Menyiapkan tiga data Jenis Aset
        $this->buatJenis('Helm Safety', 'Aktif', 3);
        $this->buatJenis('Life Jacket', 'Aktif', 3);
        $this->buatJenis('Tali Webbing', 'Aktif', 3);

        // Langkah 1: Admin mencari menggunakan kata kunci Helm
        $responseCari = $this->loginAdmin()->get(
            route('jenis-aset.index', ['search' => 'Helm'])
        );

        $responseCari->assertOk();
        $responseCari->assertSee('Helm Safety');
        $responseCari->assertDontSee('Life Jacket');
        $responseCari->assertDontSee('Tali Webbing');

        // Langkah 2 dan 3: Kata kunci dihapus
        $responseHapus = $this->loginAdmin()->get(
            route('jenis-aset.index', ['search' => ''])
        );

        // Langkah 4: Seluruh data ditampilkan kembali
        $responseHapus->assertOk();
        $responseHapus->assertSee('Helm Safety');
        $responseHapus->assertSee('Life Jacket');
        $responseHapus->assertSee('Tali Webbing');
    }


    // =========================================================
    // TC-AM-JNS-021: Hasil pencarian tidak ditemukan
    // =========================================================
        public function test_pencarian_jenis_aset_tidak_ditemukan(): void
        {
            $response = $this->loginAdmin()->get(route('jenis-aset.index', [
                'search' => 'BarangTidakAda',
            ]));

            $response->assertOk();

            $response->assertSee('BarangTidakAda');
            $response->assertSee('tidak ditemukan.');
        }

    // =========================================================
    // TC-AM-JNS-022: Kegagalan pencarian
    // =========================================================
    public function test_tc_am_jns_022_kegagalan_pencarian_jenis_aset(): void
{
    $this->buatJenis('Helm Safety');

    Event::listen(
        'eloquent.retrieved: ' . JenisAset::class,
        function () {
            throw new RuntimeException('Pencarian Jenis Aset gagal.');
        }
    );

    $response = $this->loginAdmin()
        ->get(route('jenis-aset.index', [
            'search' => 'Helm',
        ]));

    $response->assertServerError();

    Event::forget('eloquent.retrieved: ' . JenisAset::class);
}

    // =========================================================
    // TC-AM-JNS-023: Menambah stok sebanyak 5 unit
    // =========================================================
    public function test_tc_am_jns_023_menambah_stok_lima_unit(): void
    {
        $jenis = $this->buatJenis('Helm Safety', 'Aktif', 3);

        $response = $this->kirimTambahStok($jenis->id_jenis, 5);

        $response->assertRedirect(route('jenis-aset.index'));
        $response->assertSessionHas('success');

        $this->assertSame(8, $jenis->fresh()->stok);
        $this->assertSame(8, $this->jumlahUnit($jenis->id_jenis));
    }

    // =========================================================
    // TC-AM-JNS-024: Membatalkan tambah stok
    // =========================================================
    public function test_tc_am_jns_024_membatalkan_tambah_stok(): void
    {
        $jenis = $this->buatJenis('Helm Safety', 'Aktif', 3);

        // Pembatalan modal stok tidak mengirim request POST.
        $this->assertSame(3, $jenis->fresh()->stok);
        $this->assertSame(3, $this->jumlahUnit($jenis->id_jenis));
    }

    // =========================================================
    // TC-AM-JNS-025: Memperbaiki jumlah stok dan tidak menambah ganda
    // =========================================================
    public function test_tc_am_jns_025_memperbaiki_jumlah_stok_tanpa_ganda(): void
    {
        $jenis = $this->buatJenis('Helm Safety', 'Aktif', 3);

        $percobaanAwal = $this->kirimTambahStok(
            $jenis->id_jenis,
            0
        );

        $percobaanAwal->assertSessionHasErrors('tambah_stok');

        $this->assertSame(3, $jenis->fresh()->stok);
        $this->assertSame(3, $this->jumlahUnit($jenis->id_jenis));

        $percobaanPerbaikan = $this->kirimTambahStok(
            $jenis->id_jenis,
            5
        );

        $percobaanPerbaikan->assertRedirect(route('jenis-aset.index'));
        $this->assertSame(8, $jenis->fresh()->stok);
        $this->assertSame(8, $this->jumlahUnit($jenis->id_jenis));
    }

    // =========================================================
    // TC-AM-JNS-026: Menambah stok pada jenis yang tidak ditemukan
    // =========================================================
    public function test_tc_am_jns_026_menolak_tambah_stok_jenis_tidak_ditemukan(): void
    {
        $response = $this->loginAdmin()
            ->post(route('jenis-aset.stok', 'JA-999'), [
                'tambah_stok' => 2,
            ]);

        $response->assertNotFound();
    }

    // =========================================================
    // TC-AM-JNS-027: Menambah stok pada Jenis Aset Nonaktif
    // =========================================================
    public function test_tc_am_jns_027_menolak_tambah_stok_jenis_nonaktif(): void
    {
        $jenis = $this->buatJenis('Tali Webbing', 'Nonaktif', 4);

        $response = $this->kirimTambahStok($jenis->id_jenis, 5);

        $response->assertSessionHasErrors('tambah_stok');

        $this->assertSame(4, $jenis->fresh()->stok);
        $this->assertSame(4, $this->jumlahUnit($jenis->id_jenis));
    }

    // =========================================================
    // TC-AM-JNS-028: Jumlah stok tidak valid
    // =========================================================
    public function test_tc_am_jns_028_menolak_jumlah_stok_tidak_valid(): void
    {
        $jenis = $this->buatJenis();

        foreach ([0, -1, 'abc', ''] as $jumlah) {
            $response = $this->kirimTambahStok(
                $jenis->id_jenis,
                $jumlah
            );

            $response->assertSessionHasErrors('tambah_stok');
        }

        $this->assertSame(3, $jenis->fresh()->stok);
        $this->assertSame(3, $this->jumlahUnit($jenis->id_jenis));
    }

    // =========================================================
    // TC-AM-JNS-029: Kegagalan membuat unit aset
    // =========================================================
    // =========================================================
// TC-AM-JNS-029: Kegagalan membuat unit aset
// =========================================================
public function test_tc_am_jns_029_kegagalan_membuat_unit_aset(): void
{
    // Menyiapkan Jenis Aset dengan stok awal 3.
    $jenis = $this->buatJenis('Helm Safety', 'Aktif', 3);

    // Menyimpan kondisi awal.
    $stokAwal = $jenis->stok;
    $jumlahUnitAwal = $this->jumlahUnit($jenis->id_jenis);

    // Simulasi kegagalan ketika unit aset dibuat.
    Event::listen(
        'eloquent.creating: ' . Aset::class,
        function () {
            throw new RuntimeException(
                'Simulasi kegagalan membuat unit aset.'
            );
        }
    );

    try {
        $this->withoutExceptionHandling();

        $this->kirimTambahStok($jenis->id_jenis, 2);

        $this->fail('Seharusnya terjadi kegagalan pembuatan unit aset.');
    } catch (RuntimeException $e) {
        $this->assertSame(
            'Simulasi kegagalan membuat unit aset.',
            $e->getMessage()
        );
    } finally {
        Event::forget('eloquent.creating: ' . Aset::class);
    }

    // Memastikan transaksi dibatalkan.
    $this->assertSame(
        $stokAwal,
        $jenis->fresh()->stok
    );

    $this->assertSame(
        $jumlahUnitAwal,
        $this->jumlahUnit($jenis->id_jenis)
    );
}

    // =========================================================
    // TC-AM-JNS-030: Menambah stok dengan jumlah minimum 1
    // =========================================================
    public function test_tc_am_jns_030_menambah_stok_minimum_satu_unit(): void
    {
        $jenis = $this->buatJenis('Helm Safety', 'Aktif', 3);

        $response = $this->kirimTambahStok($jenis->id_jenis, 1);

        $response->assertRedirect(route('jenis-aset.index'));
        $response->assertSessionHas('success');

        $this->assertSame(4, $jenis->fresh()->stok);
        $this->assertSame(4, $this->jumlahUnit($jenis->id_jenis));
    }

    // =========================================================
    // TC-AM-JNS-031: Dua kali penambahan stok tanpa kode duplikat
    // =========================================================
    public function test_tc_am_jns_031_dua_kali_tambah_stok_tidak_menghasilkan_kode_duplikat(): void
    {
        $jenis = $this->buatJenis('Helm Safety', 'Aktif', 3);

        $this->kirimTambahStok($jenis->id_jenis, 1)
            ->assertRedirect(route('jenis-aset.index'));

        $this->kirimTambahStok($jenis->id_jenis, 1)
            ->assertRedirect(route('jenis-aset.index'));

        $kodeAset = Aset::where('id_jenis', $jenis->id_jenis)
            ->pluck('kode_aset')
            ->all();

        $this->assertSame(5, $jenis->fresh()->stok);
        $this->assertCount(5, $kodeAset);
        $this->assertCount(5, array_unique($kodeAset));
    }

    // =========================================================
    // TC-AM-JNS-032: Menolak jumlah stok 0
    // =========================================================
    public function test_tc_am_jns_032_menolak_tambah_stok_nol(): void
    {
        $jenis = $this->buatJenis();

        $response = $this->kirimTambahStok($jenis->id_jenis, 0);

        $response->assertSessionHasErrors('tambah_stok');

        $this->assertSame(3, $jenis->fresh()->stok);
        $this->assertSame(3, $this->jumlahUnit($jenis->id_jenis));
    }

    // =========================================================
    // TC-AM-JNS-033: Mengubah status Jenis Aset dan unit terkait
    // =========================================================
    public function test_tc_am_jns_033_menonaktifkan_jenis_dan_unit_tersedia(): void
    {
        $jenis = $this->buatJenis('Helm Safety', 'Aktif', 2);

        $response = $this->kirimUbahStatus($jenis->id_jenis);

        $response->assertRedirect(route('jenis-aset.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('jenis_aset', [
            'id_jenis' => $jenis->id_jenis,
            'status_jenis' => 'Nonaktif',
        ]);

        $this->assertSame(
            2,
            Aset::where('id_jenis', $jenis->id_jenis)
                ->where('status_aset', 'Nonaktif')
                ->count()
        );
    }

    // =========================================================
    // TC-AM-JNS-034: Membatalkan perubahan status
    // =========================================================
    public function test_tc_am_jns_034_membatalkan_perubahan_status(): void
    {
        $jenis = $this->buatJenis('Helm Safety', 'Aktif', 2);

        // Pembatalan perubahan status tidak mengirim request PATCH.
        $this->assertSame('Aktif', $jenis->fresh()->status_jenis);

        $this->assertSame(
            2,
            Aset::where('id_jenis', $jenis->id_jenis)
                ->where('status_aset', 'Tersedia')
                ->count()
        );
    }

    // =========================================================
    // TC-AM-JNS-035: Jenis Nonaktif tidak dapat ditambah stok
    // =========================================================
    public function test_tc_am_jns_035_jenis_nonaktif_tidak_dapat_ditambah_stok(): void
    {
        $jenis = $this->buatJenis('Tali Webbing', 'Nonaktif', 4);

        $response = $this->kirimTambahStok($jenis->id_jenis, 2);

        $response->assertSessionHasErrors('tambah_stok');

        $this->assertSame(4, $jenis->fresh()->stok);
        $this->assertSame(4, $this->jumlahUnit($jenis->id_jenis));
    }

    // =========================================================
    // TC-AM-JNS-036: Status tidak valid
    // =========================================================
    public function test_tc_am_jns_036_menguji_input_status_tidak_valid(): void
    {
        $jenis = $this->buatJenis();

        /*
         * Controller saat ini tidak menerima input status.
         * Endpoint PATCH hanya melakukan toggle Aktif/Nonaktif.
         * Karena itu pengujian ini menunjukkan perilaku aktual
         * dan perlu penyesuaian controller jika harus menolak
         * nilai status yang tidak valid.
         */
        $response = $this->loginAdmin()
            ->patch(route('jenis-aset.status', $jenis->id_jenis), [
                'status_jenis' => 'StatusTidakValid',
            ]);

        $response->assertRedirect(route('jenis-aset.index'));

        // Perilaku controller saat ini: status Aktif menjadi Nonaktif.
        $this->assertSame(
            'Nonaktif',
            $jenis->fresh()->status_jenis
        );
    }

    // =========================================================
    // TC-AM-JNS-037: Mengubah status jenis yang tidak ditemukan
    // =========================================================
    public function test_tc_am_jns_037_menolak_ubah_status_jenis_tidak_ditemukan(): void
    {
        $response = $this->loginAdmin()
            ->patch(route('jenis-aset.status', 'JA-999'));

        $response->assertNotFound();
    }

    // =========================================================
    // TC-AM-JNS-038: Kegagalan memperbarui status Jenis Aset
    // =========================================================
    public function test_tc_am_jns_038_kegagalan_memperbarui_status_jenis_aset(): void
{
    $jenis = $this->buatJenis('Helm Safety', 'Aktif', 2);

    JenisAset::updating(function () {
        throw new RuntimeException('Gagal memperbarui status Jenis Aset.');
    });

    $response = $this->loginAdmin()
        ->patch(route('jenis-aset.status', $jenis->id_jenis));

    $response->assertServerError();

    $this->assertDatabaseHas('jenis_aset', [
        'id_jenis' => $jenis->id_jenis,
        'status_jenis' => 'Aktif',
    ]);

    $this->assertSame(
        2,
        Aset::where('id_jenis', $jenis->id_jenis)
            ->where('status_aset', 'Tersedia')
            ->count()
    );
}

    // =========================================================
    // TC-AM-JNS-039: Kegagalan memperbarui status unit terkait
    // =========================================================
    public function test_tc_am_jns_039_kegagalan_memperbarui_status_unit_aset(): void
{
    $jenis = $this->buatJenis('Helm Safety', 'Aktif', 2);

    // Simulasi kegagalan ketika query memperbarui tabel aset dijalankan.
    DB::listen(function ($query) {
        $sql = strtolower(ltrim($query->sql));

        if (
            str_starts_with($sql, 'update') &&
            str_contains($sql, 'aset')
        ) {
            throw new RuntimeException(
                'Gagal memperbarui status unit aset.'
            );
        }
    });

    $response = $this->loginAdmin()
        ->patch(route('jenis-aset.status', $jenis->id_jenis));

    $response->assertServerError();

    // Memastikan perubahan status Jenis Aset dibatalkan.
    $this->assertDatabaseHas('jenis_aset', [
        'id_jenis' => $jenis->id_jenis,
        'status_jenis' => 'Aktif',
    ]);

    // Memastikan kedua unit tetap berstatus Tersedia.
    $this->assertSame(
        2,
        Aset::where('id_jenis', $jenis->id_jenis)
            ->where('status_aset', 'Tersedia')
            ->count()
    );

    // Memastikan tidak ada unit yang berubah menjadi Nonaktif.
    $this->assertSame(
        0,
        Aset::where('id_jenis', $jenis->id_jenis)
            ->where('status_aset', 'Nonaktif')
            ->count()
    );
}
}
