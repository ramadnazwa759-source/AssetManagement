<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AccessIntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * IT-12 Skenario 1:
     * Admin yang sudah login Asset Management
     * dapat membuka modul pengelolaan.
     */
    public function test_admin_yang_sudah_login_dapat_membuka_modul(): void
    {
        $admin = new User();

        $admin->forceFill([
            'name' => 'Admin Pengujian',
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ])->save();

        $response = $this
            ->withSession([
                'asset_management_authenticated' => true,
                'asset_management_user_id' => $admin->id,
            ])
            ->get(route('dashboard'));

        $response->assertOk();
    }

    /**
     * IT-12 Skenario 2:
     * Pengguna yang belum login Asset Management
     * diarahkan ke halaman login.
     */
    public function test_admin_yang_belum_login_diarahkan_ke_halaman_login(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('auth.login'));
    }
}
