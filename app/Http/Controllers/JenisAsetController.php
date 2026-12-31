<?php

namespace App\Http\Controllers;

use App\Models\JenisAset;
use App\Models\Aset;
use App\Models\RiwayatAset;
use App\Models\SubKategoriAset;
use App\Services\StockRules;
use App\Services\UnitActivationRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JenisAsetController extends Controller
{
    /**
     * FR-AM-JNS-001
     * Menampilkan daftar Jenis Aset.
     *
     * FR-AM-JNS-004
     * Mencari Jenis Aset.
     */
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
        ]);

        $search = trim($request->input('search', ''));

        $jenis = JenisAset::with('subKategori')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('id_jenis', 'like', '%' . $search . '%')
                        ->orWhere('nama_jenis', 'like', '%' . $search . '%')
                        ->orWhere('status_jenis', 'like', '%' . $search . '%')
                        ->orWhereHas('subKategori', function ($subQuery) use ($search) {
                            $subQuery->where(
                                'nama_sub_kategori',
                                'like',
                                '%' . $search . '%'
                            );
                        });
                });
            })
            ->latest()
            ->get();

        return view('jenis-aset.index', compact('jenis'));
    }

    /**
     * FR-AM-JNS-002
     * Menampilkan form tambah Jenis Aset.
     */
    public function create()
    {
        $subKategori = SubKategoriAset::all();

        $idJenisBaru = $this->generateKodeJenis();

        return view(
            'jenis-aset.create',
            compact('subKategori', 'idJenisBaru')
        );
    }

    /**
     * FR-AM-JNS-002
     * Menambahkan Jenis Aset.
     */
    public function store(Request $request)
    {
        // VR-AM-JNS-004
        // Admin tidak boleh menentukan kode jenis secara manual.
        if ($request->has('id_jenis')) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_jenis' => 'Kode Jenis Aset dibuat otomatis oleh sistem.',
                ]);
        }

        // VR-AM-JNS-001 dan VR-AM-JNS-002
        $request->merge([
            'nama_jenis' => trim($request->input('nama_jenis', '')),
        ]);

        $validated = $request->validate([
            'id_sub_kategori_aset' => [
                'required',
                'exists:sub_kategori_aset,id_sub_kategori',
            ],
            'nama_jenis' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'unique:jenis_aset,nama_jenis',
            ],
            'stok' => [
                'required',
                'integer',
                'min:0',
            ],
            'deskripsi' => [
                'nullable',
                'string',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $idJenis = $this->generateKodeJenis();

            $jenis = JenisAset::create([
                'id_jenis' => $idJenis,
                'id_sub_kategori_aset' => $validated['id_sub_kategori_aset'],
                'nama_jenis' => $validated['nama_jenis'],
                'stok' => $validated['stok'],
                'status_jenis' => 'Aktif',
                'deskripsi' => $validated['deskripsi'] ?? null,
            ]);

            // Membuat unit aset sesuai stok awal.
            for ($i = 0; $i < $validated['stok']; $i++) {
                $aset = Aset::create([
                    'kode_aset' => $this->generateKodeAset(
                        $jenis->nama_jenis,
                        $jenis->id_jenis
                    ),
                    'id_jenis' => $jenis->id_jenis,
                    'id_lokasi' => null,
                    'nama_aset' => $jenis->nama_jenis,
                    'tanggal_beli' => null,
                    'kondisi_aset' => 'Baik',
                    'status_aset' => 'Tersedia',
                    'gambar' => null,
                    'keterangan' => null,
                ]);

                $this->catatRiwayatPenambahan($aset);
            }
        });

        return redirect()
            ->route('jenis-aset.index')
            ->with('success', 'Jenis aset berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail Jenis Aset.
     */
    public function show(string $id)
    {
        $jenis = JenisAset::with([
            'subKategori',
            'aset',
        ])->findOrFail($id);

        return view('jenis-aset.show', compact('jenis'));
    }

    /**
     * FR-AM-JNS-003
     * Menampilkan form edit.
     */
    public function edit(string $id)
    {
        $jenis = JenisAset::findOrFail($id);

        $subKategori = SubKategoriAset::all();

        return view(
            'jenis-aset.update',
            compact('jenis', 'subKategori')
        );
    }

    /**
     * FR-AM-JNS-003
     * Mengubah Jenis Aset.
     */
    public function update(Request $request, string $id)
    {
        // VR-AM-JNS-007
        $jenis = JenisAset::find($id);

        if (!$jenis) {
            return back()
                ->withInput()
                ->withErrors([
                    'jenis' => 'Jenis Aset yang akan diubah tidak ditemukan.',
                ]);
        }

        // VR-AM-JNS-006
        // Kode Jenis Aset tidak boleh diubah.
        if ($request->has('id_jenis')) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_jenis' => 'Kode Jenis Aset tidak dapat diubah.',
                ]);
        }

        // VR-AM-JNS-001 dan VR-AM-JNS-002
        $request->merge([
            'nama_jenis' => trim($request->input('nama_jenis', '')),
        ]);

        $validated = $request->validate([
            'id_sub_kategori_aset' => [
                'required',
                'exists:sub_kategori_aset,id_sub_kategori',
            ],
            'nama_jenis' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'unique:jenis_aset,nama_jenis,' .
                    $jenis->id_jenis .
                    ',id_jenis',
            ],
            'deskripsi' => [
                'nullable',
                'string',
            ],
        ]);

        $jenis->update([
            'id_sub_kategori_aset' => $validated['id_sub_kategori_aset'],
            'nama_jenis' => $validated['nama_jenis'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        return redirect()
            ->route('jenis-aset.index')
            ->with('success', 'Jenis aset berhasil diperbarui.');
    }

    /**
     * FR-AM-JNS-005
     * Menambahkan stok Jenis Aset.
     */
    public function addStock(Request $request, string $id)
    {
        // VR-AM-JNS-009
        $validated = $request->validate([
            'tambah_stok' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $berhasil = DB::transaction(function () use ($id, $validated) {
            // Mengunci data Jenis Aset selama proses penambahan stok.
            $jenis = JenisAset::where('id_jenis', $id)
                ->lockForUpdate()
                ->firstOrFail();

            $rules = new StockRules();

            // VR-AM-JNS-010
            // Jenis Aset Nonaktif tidak boleh ditambahkan stok.
            if (!$rules->canAddStock($jenis->status_jenis)) {
                return false;
            }

            $stokLama = (int) $jenis->stok;
            $tambahStok = (int) $validated['tambah_stok'];

            $stokBaru = $rules->calculateNewStock(
                $stokLama,
                $tambahStok
            );

            $jenis->update([
                'stok' => $stokBaru,
            ]);

            // VR-AM-JNS-012
            // Membuat unit baru sebanyak jumlah stok tambahan.
            for ($i = 0; $i < $tambahStok; $i++) {
                $aset = Aset::create([
                    'kode_aset' => $this->generateKodeAset(
                        $jenis->nama_jenis,
                        $jenis->id_jenis
                    ),
                    'id_jenis' => $jenis->id_jenis,
                    'id_lokasi' => null,
                    'nama_aset' => $jenis->nama_jenis,
                    'tanggal_beli' => null,
                    'kondisi_aset' => 'Baik',
                    'status_aset' => 'Tersedia',
                    'gambar' => null,
                    'keterangan' => null,
                ]);

                $this->catatRiwayatPenambahan($aset);
            }

            return true;
        });

        if (!$berhasil) {
            return back()
                ->withErrors([
                    'tambah_stok' =>
                        'Jenis Aset Nonaktif tidak dapat digunakan untuk menambah stok.',
                ]);
        }

        return redirect()
            ->route('jenis-aset.index')
            ->with('success', 'Stok aset berhasil ditambahkan.');
    }

    /**
     * FR-AM-JNS-006
     * Mengubah status Jenis Aset.
     *
     * Setiap perubahan status unit aset
     * dicatat ke dalam Riwayat Aset.
     */
    public function ubahStatus(string $id)
    {
        DB::transaction(function () use ($id) {
            $jenis = JenisAset::where('id_jenis', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($jenis->status_jenis === 'Aktif') {
                // Menonaktifkan Jenis Aset.
                $jenis->update([
                    'status_jenis' => 'Nonaktif',
                ]);

                /*
                 * Hanya unit berstatus Tersedia
                 * yang ikut dinonaktifkan.
                 */
                $unitTersedia = $jenis->aset()
                    ->where('status_aset', 'Tersedia')
                    ->lockForUpdate()
                    ->get();

                foreach ($unitTersedia as $aset) {
                    $statusLama = $aset->status_aset;

                    $aset->update([
                        'status_aset' => 'Nonaktif',
                    ]);

                    $this->catatRiwayatStatus(
                        $aset,
                        $statusLama,
                        'Nonaktif',
                        UnitActivationRules::REASON_TYPE_DEACTIVATION
                    );
                }
            } else {
                // Mengaktifkan kembali Jenis Aset.
                $jenis->update([
                    'status_jenis' => 'Aktif',
                ]);

                /*
                 * Mengambil riwayat status terakhir setiap unit.
                 * Hanya unit yang perubahan status terakhirnya
                 * disebabkan oleh penonaktifan Jenis Aset
                 * yang boleh diaktifkan kembali.
                 */
                $riwayatTerakhir = RiwayatAset::query()
                    ->whereIn(
                        'id_riwayat',
                        RiwayatAset::query()
                            ->selectRaw('MAX(id_riwayat)')
                            ->whereIn(
                                'kode_aset',
                                $jenis->aset()->select('kode_aset')
                            )
                            ->groupBy('kode_aset')
                    )
                    ->get([
                        'kode_aset',
                        'status_sesudahnya',
                        'keterangan',
                    ]);

                // Memeriksa alasan penonaktifan menggunakan aturan khusus.
                $activationRules = new UnitActivationRules();

                $kodeAsetOtomatisNonaktif = $riwayatTerakhir
                    ->filter(function ($riwayat) use ($activationRules) {
                        return $activationRules->canReactivateAutomatically(
                            $riwayat->status_sesudahnya,
                            $riwayat->keterangan
                        );
                    })
                    ->pluck('kode_aset');

                $unitNonaktif = $jenis->aset()
                    ->where('status_aset', 'Nonaktif')
                    ->whereIn('kode_aset', $kodeAsetOtomatisNonaktif)
                    ->lockForUpdate()
                    ->get();

                foreach ($unitNonaktif as $aset) {
                    $statusLama = $aset->status_aset;

                    $statusBaru = $aset->kondisi_aset === 'Baik'
                        ? 'Tersedia'
                        : 'Perlu Perbaikan';

                    $aset->update([
                        'status_aset' => $statusBaru,
                    ]);

                    $this->catatRiwayatStatus(
                        $aset,
                        $statusLama,
                        $statusBaru,
                        'Status unit berubah karena Jenis Aset diaktifkan kembali.'
                    );
                }
            }
        });

        $jenis = JenisAset::findOrFail($id);

        $pesan = $jenis->status_jenis === 'Aktif'
            ? 'Jenis aset dan unit aset berhasil diaktifkan.'
            : 'Jenis aset dan unit aset berhasil dinonaktifkan.';

        return redirect()
            ->route('jenis-aset.index')
            ->with('success', $pesan);
    }

    /**
     * Mencatat riwayat penambahan unit aset.
     */
    private function catatRiwayatPenambahan(Aset $aset): void
    {
        RiwayatAset::create([
            'kode_aset' => $aset->kode_aset,
            'jenis_aktivitas' => 'Penambahan Aset',
            'tanggal_aktivitas' => now(),

            'kondisi_sebelumnya' => null,
            'kondisi_sesudahnya' => $aset->kondisi_aset,

            'status_sebelumnya' => null,
            'status_sesudahnya' => $aset->status_aset,

            'keterangan' => 'Unit aset ditambahkan ke dalam sistem dengan jenis aset '
                . $aset->nama_aset
                . ' (' . $aset->id_jenis . ').',
        ]);
    }

    /**
     * Mencatat perubahan status unit aset.
     */
    private function catatRiwayatStatus(
        Aset $aset,
        string $statusLama,
        string $statusBaru,
        string $keterangan
    ): void {
        RiwayatAset::create([
            'kode_aset' => $aset->kode_aset,
            'jenis_aktivitas' => 'Perubahan Status',
            'tanggal_aktivitas' => now(),

            'kondisi_sebelumnya' => $aset->kondisi_aset,
            'kondisi_sesudahnya' => $aset->kondisi_aset,

            'status_sebelumnya' => $statusLama,
            'status_sesudahnya' => $statusBaru,

            'keterangan' => $keterangan,
        ]);
    }

    /**
     * Generate kode Jenis Aset otomatis.
     *
     * Format:
     * JA-001
     * JA-002
     * JA-003
     */
    private function generateKodeJenis(): string
    {
        $jenisTerakhir = JenisAset::query()
            ->orderByRaw(
                "CAST(SUBSTRING(id_jenis, 4) AS UNSIGNED) DESC"
            )
            ->first();

        if (!$jenisTerakhir) {
            $nomorBaru = 1;
        } else {
            $nomorTerakhir = (int) str_replace(
                'JA-',
                '',
                $jenisTerakhir->id_jenis
            );

            $nomorBaru = $nomorTerakhir + 1;
        }

        do {
            $kode = 'JA-' . str_pad(
                $nomorBaru,
                3,
                '0',
                STR_PAD_LEFT
            );

            $nomorBaru++;
        } while (
            JenisAset::where('id_jenis', $kode)->exists()
        );

        return $kode;
    }

    /**
     * Generate kode Unit/Data Aset.
     *
     * Contoh:
     * LAP01
     * LAP02
     * KUR01
     */
    private function generateKodeAset(
        string $namaJenis,
        string $idJenis
    ): string {
        $prefix = $this->getPrefix($namaJenis);

        $nomor = Aset::where('id_jenis', $idJenis)->count() + 1;

        do {
            $kode = $prefix . str_pad(
                $nomor,
                2,
                '0',
                STR_PAD_LEFT
            );

            $nomor++;
        } while (
            Aset::where('kode_aset', $kode)->exists()
        );

        return $kode;
    }

    /**
     * Mengambil 3 huruf pertama dari nama Jenis Aset.
     */
    private function getPrefix(string $namaJenis): string
    {
        $nama = preg_replace(
            '/[^a-zA-Z]/',
            '',
            trim($namaJenis)
        );

        $prefix = strtoupper(
            substr($nama, 0, 3)
        );

        return str_pad(
            $prefix,
            3,
            'X'
        );
    }
}
