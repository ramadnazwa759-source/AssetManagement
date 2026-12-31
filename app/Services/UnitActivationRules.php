<?php

namespace App\Services;

class UnitActivationRules
{
    public const REASON_TYPE_DEACTIVATION =
        'Status unit berubah karena Jenis Aset dinonaktifkan.';

    /**
     * Menentukan apakah unit boleh aktif otomatis.
     */
    public function canReactivateAutomatically(
        ?string $statusTerakhir,
        ?string $alasanTerakhir
    ): bool {
        return $statusTerakhir === 'Nonaktif'
            && $alasanTerakhir === self::REASON_TYPE_DEACTIVATION;
    }
}
