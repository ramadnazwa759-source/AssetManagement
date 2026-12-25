<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\SubKategoriAset;
use App\Models\User;
use App\Models\PeminjamanAset;
use App\Models\PengembalianAset;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->session()->get('asset_management_authenticated')) {
            return redirect()->route('auth.login');
        }

        $userId = $request->session()->get('asset_management_user_id');

        $user = User::where('id', $userId)->first();

        if (!$user || $user->role !== 'admin') {
            $request->session()->forget([
                'asset_management_authenticated',
                'asset_management_user_id',
            ]);

            return redirect()->route('auth.login');
        }

        /*
        |--------------------------------------------------------------------------
        | SUBKATEGORI UNTUK DASHBOARD
        |--------------------------------------------------------------------------
        */

        $subKategori = SubKategoriAset::with('jenisAset')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | RINGKASAN ASET
        |--------------------------------------------------------------------------
        */

        $totalAset = Aset::count();

        $asetTersedia = Aset::where(
            'status_aset',
            'Tersedia'
        )->count();

        $asetDipinjam = Aset::where(
            'status_aset',
            'Dipinjam'
        )->count();

        $perluPerbaikan = Aset::where(
            'status_aset',
            'Perlu Perbaikan'
        )->count();

        /*
        |--------------------------------------------------------------------------
        | RIWAYAT PERGERAKAN ASET
        |--------------------------------------------------------------------------
        */

    // Riwayat peminjaman
    $riwayatPinjam = PeminjamanAset::with([
        'detailPeminjaman.jenis',
        'detailPeminjaman.detailUnit.aset',
    ])
        ->get()
        ->flatMap(function ($peminjaman) {

            return $peminjaman->detailPeminjaman
                ->flatMap(function ($detail) use ($peminjaman) {

                    return $detail->detailUnit->map(function ($unit) use ($peminjaman, $detail) {

                        return [
                            'kode_aset' => $unit->kode_aset ?? '-',

                            'nama_aset' => $unit->aset?->nama_aset
                                ?? $detail->jenis?->nama_jenis
                                ?? 'Aset Terdaftar',

                            'jenis_pergerakan' => 'Peminjaman Aset',

                            'nama_peminjam' => $peminjaman->nama_peminjam ?? '-',

                            'tanggal' => $peminjaman->tanggal_pinjam
                                ? $peminjaman->tanggal_pinjam->format('Y-m-d')
                                : null,

                            // Waktu pencatatan transaksi.
                            'waktu_sort' => $peminjaman->created_at?->timestamp ?? 0,

                            // Penentu urutan jika waktu sama.
                            'id_transaksi_sort' => $peminjaman->id_peminjaman,

                            'status' => $unit->status_unit ?? 'Dipinjam',

                            'tipe' => 'peminjaman',
                        ];
                    });
                });
        });

    // Riwayat pengembalian
    $riwayatKembali = PengembalianAset::with([
        'peminjaman',
        'detailPengembalian.aset',
    ])
        ->get()
        ->flatMap(function ($pengembalian) {

            return $pengembalian->detailPengembalian
                ->map(function ($detail) use ($pengembalian) {

                    return [
                        'kode_aset' => $detail->aset?->kode_aset ?? '-',

                        'nama_aset' => $detail->aset?->nama_aset
                            ?? 'Aset Terdaftar',

                        'jenis_pergerakan' => 'Pengembalian Aset',

                        'nama_peminjam' => $pengembalian->peminjaman?->nama_peminjam
                            ?? '-',

                        'tanggal' => $pengembalian->tanggal_pengembalian
                            ? $pengembalian->tanggal_pengembalian->format('Y-m-d')
                            : null,

                        // Waktu pencatatan transaksi.
                        'waktu_sort' => $pengembalian->created_at?->timestamp ?? 0,

                        // Penentu urutan jika waktu sama.
                        'id_transaksi_sort' => $pengembalian->id_pengembalian,

                        'status' => 'Dikembalikan',

                        'tipe' => 'pengembalian',
                    ];
                });
        });

    // Gabungkan dan urutkan aktivitas terbaru.
    $riwayatPeminjaman = $riwayatPinjam
        ->concat($riwayatKembali)
        ->sortBy([
            ['waktu_sort', 'desc'],
            ['tanggal', 'desc'],
            ['id_transaksi_sort', 'desc'],
            ['tipe', 'asc'],
            ['kode_aset', 'asc'],
        ])
        ->take(6)
        ->values();


        return view(
            'dashboard.index',
            compact(
                'subKategori',
                'totalAset',
                'asetTersedia',
                'asetDipinjam',
                'perluPerbaikan',
                'riwayatPeminjaman'
            )
        );
    }
}
