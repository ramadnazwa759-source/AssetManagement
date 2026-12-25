<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LokasiAset extends Model
{
    protected $table = 'lokasi_aset';

    protected $primaryKey = 'id_lokasi';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_lokasi',
        'nama_lokasi',
        'deskripsi',
    ];

    public function aset(): HasMany
    {
        return $this->hasMany(Aset::class, 'id_lokasi', 'id_lokasi');
    }
}
