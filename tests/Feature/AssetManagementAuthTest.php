<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetManagementAuthTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $user = User::factory()->create();

        $user->forceFill([
            'role' => 'admin',
        ])->save();

        return $user;
    }

    // TC-AM-AUTH-001
    public function test_TC_AM_AUTH_001_login_dengan_kredensial_valid(): void
    {
        $user = $this->createAdmin();

        $response = $this->post(route('auth.authenticate'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $response->assertSessionHas('asset_management_authenticated', true);
        $response->assertSessionHas('asset_management_user_id', $user->id);
    }

    // TC-AM-AUTH-002
    public function test_TC_AM_AUTH_002_login_dengan_password_salah(): void
    {
        $user = $this->createAdmin();

        $response = $this->from(route('auth.login'))
            ->post(route('auth.authenticate'), [
                'email' => $user->email,
                'password' => 'password-salah',
            ]);

        $response->assertRedirect(route('auth.login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    // TC-AM-AUTH-003
    public function test_TC_AM_AUTH_003_login_dengan_email_tidak_terdaftar(): void
    {
        $response = $this->from(route('auth.login'))
            ->post(route('auth.authenticate'), [
                'email' => 'tidakterdaftar@example.com',
                'password' => 'password',
            ]);

        $response->assertRedirect(route('auth.login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    // TC-AM-AUTH-004
    public function test_TC_AM_AUTH_004_login_dengan_form_kosong(): void
    {
        $response = $this->from(route('auth.login'))
            ->post(route('auth.authenticate'), []);

        $response->assertRedirect(route('auth.login'));
        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    // TC-AM-AUTH-005
    public function test_TC_AM_AUTH_005_logout_dari_asset_management(): void
    {
        $user = $this->createAdmin();

        $this->actingAs($user);

        $this->withSession([
            'asset_management_authenticated' => true,
            'asset_management_user_id' => $user->id,
        ]);

        $response = $this->post(route('auth.logout'));

        $response->assertRedirect(route('auth.login'));
        $this->assertGuest();
        $response->assertSessionMissing('asset_management_authenticated');
        $response->assertSessionMissing('asset_management_user_id');
    }

    // TC-AM-AUTH-006
    public function test_TC_AM_AUTH_006_akses_dashboard_setelah_logout(): void
    {
        $user = $this->createAdmin();

        $this->actingAs($user);

        $this->withSession([
            'asset_management_authenticated' => true,
            'asset_management_user_id' => $user->id,
        ]);

        $this->post(route('auth.logout'));

        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('auth.login'));
        $this->assertGuest();
    }
}
