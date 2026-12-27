<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class TwoFactorAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_enable_and_confirm_google_authenticator_2fa(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret-password'),
        ]);

        // 1. Enable 2FA -> generates secret and shows QR code
        $this->actingAs($user)
            ->post(route('admin.two-factor.enable'))
            ->assertRedirect(route('admin.two-factor.show'));

        $user->refresh();
        $this->assertNotNull($user->two_factor_secret);
        $this->assertNull($user->two_factor_confirmed_at);
        $this->assertFalse($user->hasTwoFactorEnabled());

        // Secrets must be hidden from JSON serialization
        $this->assertArrayNotHasKey('two_factor_secret', $user->toArray());
        $this->assertArrayNotHasKey('two_factor_recovery_codes', $user->toArray());

        // Settings page renders inline SVG QR code
        $this->actingAs($user)
            ->get(route('admin.two-factor.show'))
            ->assertOk()
            ->assertSee('<svg', false)
            ->assertSee($user->two_factor_secret);

        // 2. Invalid code fails confirmation
        $this->actingAs($user)
            ->post(route('admin.two-factor.confirm'), ['code' => '000000'])
            ->assertSessionHasErrors('code');

        $this->assertFalse($user->fresh()->hasTwoFactorEnabled());

        // 3. Valid TOTP code confirms 2FA and creates 8 recovery codes
        $google2fa = new Google2FA();
        $validCode = $google2fa->getCurrentOtp($user->two_factor_secret);

        $this->actingAs($user)
            ->post(route('admin.two-factor.confirm'), ['code' => $validCode])
            ->assertRedirect(route('admin.two-factor.show'));

        $user->refresh();
        $this->assertTrue($user->hasTwoFactorEnabled());
        $this->assertCount(8, $user->two_factor_recovery_codes);
    }

    public function test_login_prompts_for_2fa_challenge_and_verifies_totp(): void
    {
        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey();

        $user = User::factory()->create([
            'password'                  => Hash::make('secret-password'),
            'two_factor_secret'         => $secret,
            'two_factor_recovery_codes' => ['AAAAA-BBBBB', 'CCCCC-DDDDD'],
            'two_factor_confirmed_at'   => now(),
        ]);

        // Password login should NOT authenticate immediately
        $this->post('/login', [
            'email'    => $user->email,
            'password' => 'secret-password',
        ])->assertRedirect(route('two-factor.challenge'));

        $this->assertGuest();

        // Challenge page renders
        $this->get(route('two-factor.challenge'))->assertOk();

        // Wrong code rejected
        $this->post(route('two-factor.challenge.store'), ['code' => '123456'])
            ->assertSessionHasErrors('code');
        $this->assertGuest();

        // Valid TOTP code authenticates user
        $validCode = $google2fa->getCurrentOtp($secret);
        $this->post(route('two-factor.challenge.store'), ['code' => $validCode])
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    public function test_single_use_recovery_code_logs_in_and_is_consumed(): void
    {
        $google2fa = new Google2FA();
        $user = User::factory()->create([
            'password'                  => Hash::make('secret-password'),
            'two_factor_secret'         => $google2fa->generateSecretKey(),
            'two_factor_recovery_codes' => ['AAAAA-BBBBB', 'CCCCC-DDDDD'],
            'two_factor_confirmed_at'   => now(),
        ]);

        $this->post('/login', [
            'email'    => $user->email,
            'password' => 'secret-password',
        ])->assertRedirect(route('two-factor.challenge'));

        $this->post(route('two-factor.challenge.store'), [
            'recovery_code' => 'aaaaa-bbbbb',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
        $this->assertSame(['CCCCC-DDDDD'], $user->fresh()->two_factor_recovery_codes);
    }

    public function test_disable_2fa_requires_current_password(): void
    {
        $google2fa = new Google2FA();
        $user = User::factory()->create([
            'password'                  => Hash::make('secret-password'),
            'two_factor_secret'         => $google2fa->generateSecretKey(),
            'two_factor_recovery_codes' => ['AAAAA-BBBBB'],
            'two_factor_confirmed_at'   => now(),
        ]);

        $this->actingAs($user)
            ->delete(route('admin.two-factor.disable'), ['password' => 'wrong'])
            ->assertSessionHasErrors('password');

        $this->assertTrue($user->fresh()->hasTwoFactorEnabled());

        $this->actingAs($user)
            ->delete(route('admin.two-factor.disable'), ['password' => 'secret-password'])
            ->assertRedirect(route('admin.two-factor.show'));

        $user->refresh();
        $this->assertFalse($user->hasTwoFactorEnabled());
        $this->assertNull($user->two_factor_secret);
    }
}
