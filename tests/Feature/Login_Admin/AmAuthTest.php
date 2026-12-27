<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AmAuthTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * TC-ADM-AUTH-001
     * Login Admin dengan kredensial valid.
     */
    public function test_admin_berhasil_login_dengan_kredensial_valid(): void
    {
        $password = 'password123';

        $admin = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => Hash::make($password),
        ]);

        $response = $this->post(route('auth.authenticate'), [
            'email' => $admin->email,
            'password' => $password,
        ]);

        $response->assertRedirect();

        $response->assertSessionHas(
            'asset_management_authenticated',
            true
        );
    }

    /**
     * TC-ADM-AUTH-002
     * Login Admin dengan password salah.
     */
    public function test_admin_gagal_login_dengan_password_salah(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->from(route('auth.login'))
            ->post(route('auth.authenticate'), [
                'email' => $admin->email,
                'password' => 'passwordsalah',
            ]);

        $response->assertRedirect(route('auth.login'));

        $response->assertSessionMissing(
            'asset_management_authenticated'
        );
    }

    /**
     * TC-ADM-AUTH-003
     * Login Admin dengan email tidak terdaftar.
     */
    public function test_admin_gagal_login_dengan_email_tidak_terdaftar(): void
    {
        $response = $this->from(route('auth.login'))
            ->post(route('auth.authenticate'), [
                'email' => 'tidakterdaftar@test.com',
                'password' => 'password123',
            ]);

        $response->assertRedirect(route('auth.login'));

        $response->assertSessionMissing(
            'asset_management_authenticated'
        );
    }

    /**
     * TC-ADM-AUTH-004
     * Login Admin dengan formulir dikosongkan.
     */
    public function test_admin_gagal_login_dengan_formulir_kosong(): void
    {
        $response = $this->from(route('auth.login'))
            ->post(route('auth.authenticate'), [
                'email' => '',
                'password' => '',
            ]);

        $response->assertRedirect(route('auth.login'));

        $response->assertSessionHasErrors([
            'email',
            'password',
        ]);

        $response->assertSessionMissing(
            'asset_management_authenticated'
        );
    }

    /**
     * TC-ADM-AUTH-005
     * Logout Admin.
     */
    public function test_admin_berhasil_logout(): void
    {
        $response = $this
            ->withSession([
                'asset_management_authenticated' => true,
            ])
            ->post(route('auth.logout'));

        $response->assertRedirect();

        $response->assertSessionMissing(
            'asset_management_authenticated'
        );
    }

    /**
     * TC-ADM-AUTH-006
     * Mengakses Dashboard Admin setelah logout.
     */
    public function test_dashboard_tidak_dapat_diakses_setelah_logout(): void
    {
        $this->withSession([
            'asset_management_authenticated' => true,
        ])->post(route('auth.logout'));

        $dashboard = $this->get(route('dashboard'));

        $dashboard->assertRedirect(route('auth.login'));
    }
}
