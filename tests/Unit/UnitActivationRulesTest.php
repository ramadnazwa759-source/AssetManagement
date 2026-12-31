<?php

namespace Tests\Unit;

use App\Services\UnitActivationRules;
use PHPUnit\Framework\TestCase;

class UnitActivationRulesTest extends TestCase
{
    private UnitActivationRules $rules;

    protected function setUp(): void
    {
        parent::setUp();

        $this->rules = new UnitActivationRules();
    }

    /**
     * Unit yang dinonaktifkan karena status jenis
     * boleh aktif kembali secara otomatis.
     */
    public function test_unit_yang_dinonaktifkan_karena_status_jenis_boleh_aktif_otomatis(): void
    {
        $hasil = $this->rules->canReactivateAutomatically(
            'Nonaktif',
            UnitActivationRules::REASON_TYPE_DEACTIVATION
        );

        $this->assertTrue($hasil);
    }

    /**
     * Unit yang dinonaktifkan secara manual
     * tidak boleh aktif otomatis.
     */
    public function test_unit_yang_dinonaktifkan_manual_tidak_boleh_aktif_otomatis(): void
    {
        $hasil = $this->rules->canReactivateAutomatically(
            'Nonaktif',
            'Status unit diubah secara manual melalui Data Aset.'
        );

        $this->assertFalse($hasil);
    }

    /**
     * Unit yang status terakhirnya bukan Nonaktif
     * tidak perlu diaktifkan kembali.
     */
    public function test_unit_yang_status_terakhirnya_tersedia_tidak_diproses(): void
    {
        $hasil = $this->rules->canReactivateAutomatically(
            'Tersedia',
            UnitActivationRules::REASON_TYPE_DEACTIVATION
        );

        $this->assertFalse($hasil);
    }

    /**
     * Riwayat tanpa alasan penonaktifan jenis
     * tidak boleh menyebabkan aktivasi otomatis.
     */
    public function test_unit_tanpa_alasan_penonaktifan_jenis_tidak_boleh_aktif_otomatis(): void
    {
        $hasil = $this->rules->canReactivateAutomatically(
            'Nonaktif',
            null
        );

        $this->assertFalse($hasil);
    }
}
