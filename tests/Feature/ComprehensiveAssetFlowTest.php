<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\DetailPengembalian;
use App\Models\DetailUnitPeminjaman;
use App\Models\JenisAset;
use App\Models\KategoriAset;
use App\Models\LokasiAset;
use App\Models\PeminjamanAset;
use App\Models\SubKategoriAset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ComprehensiveAssetFlowTest extends TestCase
{
    use RefreshDatabase;

    private const DB_TESTING = 'asset_management_testing';

    protected function beforeRefreshingDatabase(): void
    {
        $namaDb = DB::connection()->getDatabaseName();

        if (app()->environment() !== 'testing' || $namaDb !== self::DB_TESTING) {
            throw new \RuntimeException(
                "TEST DIHENTIKAN: database yang terbaca adalah '{$namaDb}', bukan '" . self::DB_TESTING . "'. " .
                'Periksa .env.testing dan konfigurasi PHPUnit.'
            );
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Middleware AssetManagementAuth menggunakan session khusus ini.
        $this->withSession([
            'asset_management_authenticated' => true,
            'asset_management_user_id' => 1,
        ]);
    }

    public function test_admin_dapat_melihat_daftar_aset(): void
    {
        $aset = $this->buatAset('AST-TEST-001');

        $response = $this->get(route('aset.index'));

        $response->assertOk()
            ->assertViewIs('data-aset.index')
            ->assertViewHas('aset', function ($data) use ($aset) {
                return $data->contains('kode_aset', $aset->kode_aset);
            });
    }

    public function test_admin_dapat_melihat_detail_aset(): void
    {
        $aset = $this->buatAset('AST-TEST-002');

        $this->get(route('aset.show', $aset->kode_aset))
            ->assertOk()
            ->assertViewIs('data-aset.show')
            ->assertViewHas('aset', fn ($data) => $data->kode_aset === $aset->kode_aset);
    }

    public function test_admin_dapat_memperbarui_data_aset(): void
    {
        $aset = $this->buatAset('AST-TEST-003');
        $lokasiBaru = LokasiAset::query()->create([
            'id_lokasi' => 'LOK-TEST-02',
            'nama_lokasi' => 'Gudang Baru',
            'deskripsi' => 'Lokasi pengujian',
        ]);

        $response = $this->put(route('aset.update', $aset->kode_aset), [
            'id_lokasi' => $lokasiBaru->id_lokasi,
            'tanggal_beli' => '2026-01-15',
            'kondisi_aset' => 'Baik',
            'status_aset' => 'Tersedia',
            'keterangan' => 'Diperbarui melalui feature test',
        ]);

        $response->assertRedirect(route('aset.index'))
            ->assertSessionHas('success', 'Data aset berhasil diperbarui.');

        $this->assertDatabaseHas('aset', [
            'kode_aset' => $aset->kode_aset,
            'id_lokasi' => $lokasiBaru->id_lokasi,
            'tanggal_beli' => '2026-01-15',
            'kondisi_aset' => 'Baik',
            'status_aset' => 'Tersedia',
            'keterangan' => 'Diperbarui melalui feature test',
        ]);
    }

    public function test_admin_berhasil_meminjam_aset_dan_status_unit_menjadi_dipinjam(): void
    {
        $jenis = $this->buatJenisAset();
        $aset1 = $this->buatAset('AST-TEST-004', $jenis);
        $aset2 = $this->buatAset('AST-TEST-005', $jenis);

        $response = $this->post(route('peminjaman.store'), $this->dataPeminjaman($jenis, 2));

        $response->assertRedirect(route('peminjaman.index'))
            ->assertSessionHas('success', 'Transaksi peminjaman berhasil disimpan.');

        $peminjaman = PeminjamanAset::query()->firstOrFail();
        $this->assertSame('Dipinjam', $peminjaman->status_peminjaman);
        $this->assertDatabaseHas('detail_peminjaman', [
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'id_jenis' => $jenis->id_jenis,
            'jumlah_pinjam' => 2,
        ]);

        foreach ([$aset1, $aset2] as $aset) {
            $this->assertDatabaseHas('aset', [
                'kode_aset' => $aset->kode_aset,
                'status_aset' => 'Dipinjam',
            ]);
            $this->assertDatabaseHas('detail_unit_peminjaman', [
                'kode_aset' => $aset->kode_aset,
                'status_unit' => 'Dipinjam',
            ]);
        }
    }

    public function test_peminjaman_ditolak_jika_stok_unit_baik_tersedia_tidak_mencukupi(): void
    {
        $jenis = $this->buatJenisAset();
        $this->buatAset('AST-TEST-006', $jenis);

        $response = $this->from(route('peminjaman.create'))
            ->post(route('peminjaman.store'), $this->dataPeminjaman($jenis, 2));

        $response->assertRedirect(route('peminjaman.create'))
            ->assertSessionHasErrors('detail');

        $this->assertDatabaseCount('peminjaman_aset', 0);
        $this->assertDatabaseCount('detail_peminjaman', 0);
        $this->assertDatabaseCount('detail_unit_peminjaman', 0);
        $this->assertDatabaseHas('aset', [
            'kode_aset' => 'AST-TEST-006',
            'status_aset' => 'Tersedia',
        ]);
    }

    public function test_pengembalian_dengan_kondisi_baik_mengembalikan_status_aset_menjadi_tersedia(): void
    {
        [$peminjaman, $kodeAset] = $this->buatPeminjamanDenganUnit(1);

        $response = $this->post(route('pengembalian.store', $peminjaman->id_peminjaman), [
            'tanggal_pengembalian' => now()->toDateString(),
            'unit' => [$kodeAset[0] => 'Baik'],
        ]);

        $response->assertRedirect()
            ->assertSessionHas('success', 'Pengembalian aset berhasil disimpan.');

        $this->assertDatabaseHas('aset', [
            'kode_aset' => $kodeAset[0],
            'kondisi_aset' => 'Baik',
            'status_aset' => 'Tersedia',
        ]);
        $this->assertDatabaseHas('detail_unit_peminjaman', [
            'kode_aset' => $kodeAset[0],
            'status_unit' => 'Dikembalikan',
        ]);
        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'jumlah_dikembalikan' => 1,
            'status_peminjaman' => 'Dikembalikan',
        ]);
        $this->assertDatabaseHas('detail_pengembalian', [
            'id_aset' => $kodeAset[0],
            'kondisi' => 'Baik',
            'status' => 'Dikembalikan',
        ]);
    }

    public function test_pengembalian_rusak_ringan_mengubah_status_aset_perlu_perbaikan(): void
    {
        [$peminjaman, $kodeAset] = $this->buatPeminjamanDenganUnit(1);

        $this->post(route('pengembalian.store', $peminjaman->id_peminjaman), [
            'tanggal_pengembalian' => now()->toDateString(),
            'unit' => [$kodeAset[0] => 'Rusak Ringan'],
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('aset', [
            'kode_aset' => $kodeAset[0],
            'kondisi_aset' => 'Rusak Ringan',
            'status_aset' => 'Perlu Perbaikan',
        ]);
        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'status_peminjaman' => 'Dikembalikan',
            'jumlah_dikembalikan' => 1,
        ]);
    }

    public function test_pengembalian_rusak_berat_mengubah_status_aset_perlu_perbaikan(): void
    {
        [$peminjaman, $kodeAset] = $this->buatPeminjamanDenganUnit(1);

        $this->post(route('pengembalian.store', $peminjaman->id_peminjaman), [
            'tanggal_pengembalian' => now()->toDateString(),
            'unit' => [$kodeAset[0] => 'Rusak Berat'],
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('aset', [
            'kode_aset' => $kodeAset[0],
            'kondisi_aset' => 'Rusak Berat',
            'status_aset' => 'Perlu Perbaikan',
        ]);
    }

    public function test_pengembalian_sebagian_mempertahankan_status_transaksi_sebagian_dikembalikan(): void
    {
        [$peminjaman, $kodeAset] = $this->buatPeminjamanDenganUnit(2);

        $this->post(route('pengembalian.store', $peminjaman->id_peminjaman), [
            'tanggal_pengembalian' => now()->toDateString(),
            'unit' => [$kodeAset[0] => 'Baik'],
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'jumlah_dikembalikan' => 1,
            'status_peminjaman' => 'Sebagian Dikembalikan',
        ]);
        $this->assertDatabaseHas('aset', [
            'kode_aset' => $kodeAset[0],
            'status_aset' => 'Tersedia',
        ]);
        $this->assertDatabaseHas('aset', [
            'kode_aset' => $kodeAset[1],
            'status_aset' => 'Dipinjam',
        ]);
    }

    public function test_pengembalian_sisa_unit_menyelesaikan_transaksi_peminjaman(): void
    {
        [$peminjaman, $kodeAset] = $this->buatPeminjamanDenganUnit(2);

        $this->post(route('pengembalian.store', $peminjaman->id_peminjaman), [
            'tanggal_pengembalian' => now()->toDateString(),
            'unit' => [$kodeAset[0] => 'Baik'],
        ])->assertRedirect()->assertSessionHas('success');

        $this->post(route('pengembalian.store', $peminjaman->id_peminjaman), [
            'tanggal_pengembalian' => now()->toDateString(),
            'unit' => [$kodeAset[1] => 'Baik'],
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('peminjaman_aset', [
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'jumlah_dikembalikan' => 2,
            'status_peminjaman' => 'Dikembalikan',
        ]);
        $this->assertSame(2, DetailPengembalian::query()
            ->whereHas('pengembalian', fn ($query) => $query->where('id_peminjaman', $peminjaman->id_peminjaman))
            ->count());
    }

    private function buatJenisAset(): JenisAset
    {
        $kategori = KategoriAset::query()->create([
            'id_kategori' => 'KAT-TEST-01',
            'nama_kategori' => 'Perlengkapan Uji',
            'deskripsi' => 'Kategori feature test',
        ]);

        $subKategori = SubKategoriAset::query()->create([
            'id_sub_kategori' => 'SUB-TEST-01',
            'id_kategori' => $kategori->id_kategori,
            'nama_sub_kategori' => 'Subkategori Uji',
            'gambar' => null,
            'deskripsi' => 'Subkategori feature test',
        ]);

        return JenisAset::query()->create([
            'id_jenis' => 'JNS-TEST-01',
            'id_sub_kategori_aset' => $subKategori->id_sub_kategori,
            'nama_jenis' => 'Helm Safety',
            'stok' => 5,
            'status_jenis' => 'Aktif',
            'deskripsi' => 'Jenis aset feature test',
        ]);
    }

    private function buatAset(string $kode, ?JenisAset $jenis = null): Aset
    {
        $jenis ??= $this->buatJenisAset();
        $lokasi = LokasiAset::query()->firstOrCreate(
            ['id_lokasi' => 'LOK-TEST-01'],
            ['nama_lokasi' => 'Gudang Uji', 'deskripsi' => 'Lokasi feature test']
        );

        return Aset::query()->create([
            'kode_aset' => $kode,
            'id_jenis' => $jenis->id_jenis,
            'id_lokasi' => $lokasi->id_lokasi,
            'nama_aset' => $jenis->nama_jenis,
            'tanggal_beli' => '2025-01-01',
            'kondisi_aset' => 'Baik',
            'status_aset' => 'Tersedia',
            'gambar' => null,
            'keterangan' => 'Aset untuk feature test',
        ]);
    }

    private function dataPeminjaman(JenisAset $jenis, int $jumlah): array
    {
        return [
            'nama_peminjam' => 'Peminjam Uji',
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_pengembalian' => now()->addDays(3)->toDateString(),
            'tujuan' => 'Pengujian alur peminjaman',
            'catatan' => null,
            'detail' => [[
                'id_jenis' => $jenis->id_jenis,
                'jumlah_pinjam' => $jumlah,
            ]],
        ];
    }

    /** Membuat transaksi peminjaman melalui endpoint aplikasi, bukan menyisipkan transaksi tiruan. */
    private function buatPeminjamanDenganUnit(int $jumlah): array
    {
        $jenis = $this->buatJenisAset();
        $kodeAset = [];

        for ($i = 1; $i <= $jumlah; $i++) {
            $kode = sprintf('AST-RET-%03d', $i);
            $kodeAset[] = $kode;
            $this->buatAset($kode, $jenis);
        }

        $response = $this->post(route('peminjaman.store'), $this->dataPeminjaman($jenis, $jumlah));
        $response->assertRedirect(route('peminjaman.index'));

        return [PeminjamanAset::query()->firstOrFail(), $kodeAset];
    }
}
