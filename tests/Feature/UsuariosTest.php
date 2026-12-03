<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Livewire\Admin\Usuarios;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class UsuariosTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->admin = User::factory()->administrador()->create();
    }

    public function test_only_an_administrador_can_see_and_use_the_screen(): void
    {
        $this->actingAs($this->admin)->get('/admin/usuarios')->assertOk()->assertSeeLivewire(Usuarios::class);

        $trabajador = User::factory()->create();
        $this->actingAs($trabajador)->get('/admin/usuarios')->assertForbidden();
        Livewire::actingAs($trabajador)->test(Usuarios::class)->assertForbidden();
    }

    public function test_a_user_can_be_registered(): void
    {
        $this->formulario()->call('guardar')
            ->assertHasNoErrors()
            ->assertSet('formularioAbierto', false)
            ->assertSee('Usuario registrado.');

        $usuario = User::where('dni', '45678912')->sole();
        $this->assertSame('nuevo@example.com', $usuario->email);
        $this->assertSame(Role::Trabajador, $usuario->role);
        $this->assertTrue(Hash::check('clave-segura', $usuario->password));
    }

    public function test_dni_and_email_cannot_be_repeated(): void
    {
        User::factory()->create(['dni' => '45678912', 'email' => 'nuevo@example.com']);

        $this->formulario()->call('guardar')
            ->assertHasErrors(['dni', 'email'])
            ->assertSee('Ya existe un usuario con este DNI.')
            ->assertSee('Ya existe un usuario con este correo.');
    }

    public function test_data_of_a_deleted_user_is_blocked_with_a_notice(): void
    {
        User::factory()->create(['dni' => '45678912', 'email' => 'nuevo@example.com'])->delete();

        $this->formulario()->call('guardar')
            ->assertSee('Este DNI pertenece a un usuario eliminado.')
            ->assertSee('Este correo pertenece a un usuario eliminado.');

        $this->assertSame(2, User::withTrashed()->count());
    }

    public function test_dni_password_and_role_are_validated(): void
    {
        $this->formulario(['dni' => '1234567A', 'password' => 'corta', 'role' => 'jefe'])
            ->call('guardar')
            ->assertHasErrors(['dni', 'password', 'role'])
            ->assertSee('El DNI debe tener 8 dígitos.')
            ->assertSee('El tipo de usuario no es válido.');
    }

    public function test_editing_without_password_keeps_the_current_one(): void
    {
        $usuario = User::factory()->create();
        $hash = $usuario->password;

        Livewire::actingAs($this->admin)->test(Usuarios::class)
            ->call('editar', $usuario->id)
            ->assertSet('password', '')
            ->set('nombres', 'Nombre Nuevo')
            ->call('guardar')
            ->assertHasNoErrors();

        $this->assertSame('Nombre Nuevo', $usuario->fresh()->nombres);
        $this->assertSame($hash, $usuario->fresh()->password);
    }

    public function test_editing_with_password_changes_it(): void
    {
        $usuario = User::factory()->create();

        Livewire::actingAs($this->admin)->test(Usuarios::class)
            ->call('editar', $usuario->id)
            ->set('password', 'otra-clave-123')
            ->call('guardar')
            ->assertHasNoErrors();

        $this->assertTrue(Hash::check('otra-clave-123', $usuario->fresh()->password));
    }

    public function test_deleting_asks_for_confirmation_and_is_soft(): void
    {
        $usuario = User::factory()->create();

        Livewire::actingAs($this->admin)->test(Usuarios::class)
            ->call('confirmarEliminacion', $usuario->id)
            ->assertSee('¿Eliminar a '.$usuario->nombre_completo.'?', false)
            ->call('eliminar')
            ->assertSee('Usuario eliminado.');

        $this->assertSoftDeleted($usuario);
    }

    public function test_administrador_cannot_delete_themself(): void
    {
        Livewire::actingAs($this->admin)->test(Usuarios::class)
            ->call('confirmarEliminacion', $this->admin->id)
            ->assertForbidden();

        $this->assertNotSoftDeleted($this->admin);
    }

    public function test_administrador_cannot_change_their_own_role(): void
    {
        $componente = Livewire::actingAs($this->admin)->test(Usuarios::class)
            ->call('editar', $this->admin->id);

        $this->assertMatchesRegularExpression('/name="role"\s+disabled/', $componente->html());

        $componente->set('role', Role::Trabajador->value)
            ->call('guardar')
            ->assertHasErrors('role');

        $this->assertSame(Role::Administrador, $this->admin->fresh()->role);
    }

    public function test_list_is_paginated_and_new_users_open_the_last_page(): void
    {
        User::factory()->count(7)->create();

        $this->formulario()->call('guardar')
            ->assertSee('Mostrando 8–9 de 9 usuarios')
            ->assertSee('nuevo@example.com');
    }

    /**
     * @param  array<string, string>  $cambios
     */
    private function formulario(array $cambios = []): Testable
    {
        $datos = array_merge([
            'nombres' => 'Lucía',
            'apellidos' => 'Valdivia Ramos',
            'dni' => '45678912',
            'email' => '  Nuevo@Example.com ',
            'telefono' => '987654321',
            'password' => 'clave-segura',
            'role' => Role::Trabajador->value,
        ], $cambios);

        $componente = Livewire::actingAs($this->admin)->test(Usuarios::class)->call('registrar');

        foreach ($datos as $campo => $valor) {
            $componente->set($campo, $valor);
        }

        return $componente;
    }
}
