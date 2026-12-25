<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatAset extends Model
{
    protected $table = 'riwayat_aset';

    protected $primaryKey = 'id_riwayat';

    protected $fillable = [
        'kode_aset',
        'jenis_aktivitas',
        'tanggal_aktivitas',
        'kondisi_sebelumnya',
        'kondisi_sesudahnya',
        'status_sebelumnya',
        'status_sesudahnya',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_aktivitas' => 'datetime',
    ];

    public function aset(): BelongsTo
    {
        return $this->belongsTo(
            Aset::class,
            'kode_aset',
            'kode_aset'
        );
    }
}