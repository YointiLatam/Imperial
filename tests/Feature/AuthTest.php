<?php

namespace Tests\Feature;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_shown(): void
    {
        $this->get('/login')->assertOk()->assertSee('Bienvenido');
    }

    public function test_guest_is_redirected_from_the_panel_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_user_can_log_in_with_correct_credentials(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
        $this->get('/admin')->assertOk()->assertSee($user->nombre_completo)->assertSee('images/admin-welcome-official.webp');
    }

    public function test_wrong_password_shows_an_error(): void
    {
        $user = User::factory()->create();

        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'incorrecta'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'El correo o la contraseña son incorrectos.']);

        $this->assertGuest();
    }

    public function test_deleted_user_cannot_log_in(): void
    {
        $user = User::factory()->create();
        $user->delete();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_remember_me_sets_the_recaller_cookie(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password', 'remember' => '1'])
            ->assertCookie(Auth::guard()->getRecallerName());
    }

    public function test_production_links_and_redirects_always_use_https(): void
    {
        $this->app['env'] = 'production';
        (new AppServiceProvider($this->app))->boot();

        $this->assertStringStartsWith('https://', url('/login'));
        $this->assertStringStartsWith('https://', route('admin.inicio'));
    }

    public function test_login_is_blocked_after_too_many_attempts_and_released_after_a_minute(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < LoginRequest::MAX_INTENTOS; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'incorrecta']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertStringContainsString('Demasiados intentos', session('errors')->first('email'));
        $this->assertGuest();

        $this->travel(LoginRequest::SEGUNDOS_BLOQUEO + 1)->seconds();

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_user_visiting_login_goes_to_the_panel(): void
    {
        $this->actingAs(User::factory()->create())->get('/login')->assertRedirect('/admin');
    }

    public function test_administrador_routes_are_forbidden_for_trabajadores(): void
    {
        Route::middleware(['web', 'auth', 'administrador'])->get('/_solo-administrador', fn () => 'ok');

        $this->actingAs(User::factory()->create())->get('/_solo-administrador')->assertForbidden();
        $this->actingAs(User::factory()->administrador()->create())->get('/_solo-administrador')->assertOk();
    }

    public function test_logout_invalidates_the_session_and_returns_home(): void
    {
        $this->actingAs(User::factory()->create())
            ->withSession(['dato' => 'previo'])
            ->post('/logout')
            ->assertRedirect('/')
            ->assertSessionMissing('dato');

        $this->assertGuest();
    }

    public function test_logout_asks_for_confirmation_in_a_dialog(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.inicio'))
            ->assertOk()
            ->assertSee('data-cerrar-sesion', false)
            ->assertSee('<dialog id="confirmar-cierre"', false)
            ->assertSee('¿Seguro que quieres salir del panel?')
            ->assertSeeInOrder(['<dialog id="confirmar-cierre"', 'action="'.route('logout').'"'], false);
    }
}
