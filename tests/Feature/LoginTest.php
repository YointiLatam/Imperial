<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_uses_the_auth_view_and_email_field(): void
    {
        $this->get('/ingresar')->assertOk()->assertViewIs('auth.login')
            ->assertSee('name="email"', false)->assertSee('email-error')->assertSee('password-error');
    }

    public function test_guests_cannot_access_any_admin_page(): void
    {
        foreach (['/admin', '/admin/mi-perfil', '/admin/usuarios', '/admin/productos'] as $path) {
            $this->get($path)->assertRedirect('/ingresar');
        }
    }

    public function test_invalid_inputs_return_field_errors_without_flashing_passwords(): void
    {
        $this->from('/ingresar')->post('/ingresar', ['email' => 'invalid', 'password' => ''])
            ->assertRedirect('/ingresar')->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
        $this->assertArrayNotHasKey('password', session()->getOldInput());
    }

    public function test_wrong_credentials_are_rejected_and_email_is_preserved(): void
    {
        User::factory()->create(['email' => 'person@example.com', 'password' => 'correct-password']);
        $this->from('/ingresar')->post('/ingresar', ['email' => 'person@example.com', 'password' => 'wrong-password'])
            ->assertRedirect('/ingresar')->assertSessionHasErrors('password')
            ->assertSessionHasInput('email', 'person@example.com');
        $this->withViewErrors(['password' => 'El correo o la contraseña son incorrectos.'])
            ->view('auth.login')->assertSee('El correo o la contraseña son incorrectos.');
        $this->assertGuest();
        $this->assertArrayNotHasKey('password', session()->getOldInput());
    }

    public function test_valid_credentials_start_session_and_follow_intended_route(): void
    {
        $user = User::factory()->create(['email' => 'login@example.com', 'password' => 'correct-password']);
        $this->get('/admin/productos')->assertRedirect('/ingresar');
        $this->post('/ingresar', ['email' => $user->email, 'password' => 'correct-password'])
            ->assertRedirect('/admin/productos');
        $this->assertAuthenticatedAs($user);
        $this->get('/admin')->assertOk();
        $this->get('/ingresar')->assertRedirect('/admin');
    }

    public function test_logout_ends_session_and_removes_admin_access(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/salir')->assertRedirect('/ingresar');
        $this->assertGuest();
        $this->get('/admin')->assertRedirect('/ingresar');
        $this->get('/salir')->assertStatus(405);
    }

    public function test_repeated_failed_logins_are_limited(): void
    {
        $key = 'login:'.hash('sha256', 'limited@example.com|127.0.0.1');
        RateLimiter::clear($key);
        for ($i = 0; $i < 5; $i++) {
            $this->from('/ingresar')->post('/ingresar', ['email' => 'limited@example.com', 'password' => 'wrong'])
                ->assertSessionHasErrors('password');
        }
        $this->post('/ingresar', ['email' => 'limited@example.com', 'password' => 'wrong'])
            ->assertSessionHasErrors('email');
        RateLimiter::clear($key);
    }
}
