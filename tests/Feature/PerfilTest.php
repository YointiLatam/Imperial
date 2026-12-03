<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Livewire\Admin\Perfil;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class PerfilTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_both_roles_see_their_profile_with_the_role_read_only(): void
    {
        foreach ([User::factory()->create(), User::factory()->administrador()->create()] as $usuario) {
            $this->actingAs($usuario)->get('/admin/perfil')->assertOk()
                ->assertSeeLivewire(Perfil::class)
                ->assertSee($usuario->role->label());
        }
    }

    public function test_a_worker_can_only_change_email_phone_and_password(): void
    {
        $trabajador = User::factory()->create();
        $original = $trabajador->only(['nombres', 'apellidos', 'dni']);

        // Simula una petición manipulada.
        Livewire::actingAs($trabajador)->test(Perfil::class)
            ->set('nombres', 'Otro Nombre')
            ->set('apellidos', 'Otro Apellido')
            ->set('dni', '99999999')
            ->set('email', ' Nuevo@Example.com ')
            ->set('telefono', '900000111')
            ->call('guardar')
            ->assertHasNoErrors()
            ->assertSee('Cambios guardados.');

        $trabajador->refresh();
        $this->assertSame($original, $trabajador->only(['nombres', 'apellidos', 'dni']));
        $this->assertSame('nuevo@example.com', $trabajador->email);
        $this->assertSame('900000111', $trabajador->telefono);
        $this->assertSame(Role::Trabajador, $trabajador->role);
    }

    public function test_an_administrador_can_change_all_their_data(): void
    {
        $admin = User::factory()->administrador()->create();

        Livewire::actingAs($admin)->test(Perfil::class)
            ->set('nombres', 'Nombre Nuevo')
            ->set('apellidos', 'Apellido Nuevo')
            ->set('dni', '12345678')
            ->call('guardar')
            ->assertHasNoErrors()
            ->assertDispatched('perfil-actualizado', nombre: 'Nombre Nuevo Apellido Nuevo');

        $this->assertSame('12345678', $admin->fresh()->dni);
        $this->assertSame('Nombre Nuevo', $admin->fresh()->nombres);
    }

    public function test_password_is_not_changed_without_the_correct_current_one(): void
    {
        $usuario = User::factory()->create();

        foreach (['', 'equivocada'] as $actual) {
            Livewire::actingAs($usuario)->test(Perfil::class)
                ->set('password_actual', $actual)
                ->set('password', 'clave-nueva-123')
                ->set('password_confirmation', 'clave-nueva-123')
                ->call('guardar')
                ->assertHasErrors('password_actual');
        }

        $this->assertTrue(Hash::check('password', $usuario->fresh()->password));
    }

    public function test_new_password_must_be_confirmed(): void
    {
        $usuario = User::factory()->create();

        Livewire::actingAs($usuario)->test(Perfil::class)
            ->set('password_actual', 'password')
            ->set('password', 'clave-nueva-123')
            ->set('password_confirmation', 'otra-cosa-123')
            ->call('guardar')
            ->assertHasErrors('password');

        $this->assertTrue(Hash::check('password', $usuario->fresh()->password));
    }

    public function test_password_is_changed_with_the_current_one_and_confirmation(): void
    {
        $usuario = User::factory()->create();

        Livewire::actingAs($usuario)->test(Perfil::class)
            ->set('password_actual', 'password')
            ->set('password', 'clave-nueva-123')
            ->set('password_confirmation', 'clave-nueva-123')
            ->call('guardar')
            ->assertHasNoErrors()
            ->assertSet('password', '')
            ->assertSet('password_actual', '');

        $this->assertTrue(Hash::check('clave-nueva-123', $usuario->fresh()->password));
        $this->assertAuthenticatedAs($usuario);
    }

    public function test_email_stays_unique(): void
    {
        User::factory()->create(['email' => 'ocupado@example.com']);

        Livewire::actingAs(User::factory()->create())->test(Perfil::class)
            ->set('email', 'ocupado@example.com')
            ->call('guardar')
            ->assertHasErrors('email')
            ->assertSee('Ya existe un usuario con este correo.');
    }

    public function test_cancel_restores_the_saved_data(): void
    {
        $usuario = User::factory()->create();

        Livewire::actingAs($usuario)->test(Perfil::class)
            ->set('telefono', '000')
            ->call('cancelar')
            ->assertSet('telefono', $usuario->telefono);
    }
}
