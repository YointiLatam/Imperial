<?php

namespace Tests\Feature;

use App\Livewire\Admin\Marcas;
use App\Livewire\Admin\Productos;
use App\Livewire\Admin\Usuarios;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PapeleraTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->admin = User::factory()->administrador()->create();
    }

    // Productos

    public function test_the_trash_lists_only_deleted_products(): void
    {
        Producto::factory()->create(['nombre' => 'Producto activo']);
        Producto::factory()->create(['nombre' => 'Producto borrado'])->delete();

        Livewire::actingAs(User::factory()->create())->test(Productos::class)
            ->assertSee('Producto activo')->assertDontSee('Producto borrado')
            ->call('mostrar', 'eliminados')
            ->assertSet('vista', 'eliminados')
            ->assertSee('Producto borrado')->assertDontSee('Producto activo')
            ->assertSee('Mostrando 1–1 de 1 productos eliminados');

        $this->actingAs($this->admin)->get('/admin/productos?ver=eliminados')->assertOk()->assertSee('Producto borrado');
    }

    public function test_the_trash_tab_shows_how_many_products_are_deleted(): void
    {
        Producto::factory()->count(2)->create()->each->delete();

        Livewire::actingAs($this->admin)->test(Productos::class)
            ->assertSeeHtml('<span class="admin-tabs-count">2</span>');
    }

    public function test_the_filters_also_apply_in_the_trash(): void
    {
        Producto::factory()->create(['nombre' => 'Filtro de aceite'])->delete();
        Producto::factory()->create(['nombre' => 'Disco de freno'])->delete();

        Livewire::actingAs($this->admin)->test(Productos::class)
            ->call('mostrar', 'eliminados')
            ->set('buscar', 'aceite')
            ->assertSee('Filtro de aceite')->assertDontSee('Disco de freno');
    }

    public function test_a_deleted_product_can_be_restored(): void
    {
        $producto = Producto::factory()->create(['nombre' => 'Amortiguador']);
        $producto->delete();

        Livewire::actingAs(User::factory()->create())->test(Productos::class)
            ->call('mostrar', 'eliminados')
            ->call('restaurar', $producto->id)
            ->assertSee('Producto Amortiguador restaurado.')
            ->assertSee('La papelera está vacía.');

        $this->assertNotSoftDeleted($producto);
        $this->get(route('catalogo.producto', $producto->slug))->assertOk();
    }

    public function test_a_product_cannot_be_restored_if_its_code_is_in_use(): void
    {
        $eliminado = Producto::factory()->create(['codigo' => 'ABC-1']);
        $eliminado->delete();
        Producto::factory()->create(['codigo' => 'ABC-1']);

        Livewire::actingAs($this->admin)->test(Productos::class)
            ->call('mostrar', 'eliminados')
            ->call('restaurar', $eliminado->id)
            ->assertSee('No se puede restaurar: el código ABC-1 ya lo usa otro producto.');

        $this->assertSoftDeleted($eliminado);
    }

    public function test_a_deleted_product_can_be_deleted_for_good_with_its_image(): void
    {
        $ruta = UploadedFile::fake()->image('pieza.png')->store('productos', 'public');
        $producto = Producto::factory()->create(['nombre' => 'Embrague', 'codigo' => 'EMB-1', 'imagen_path' => $ruta]);
        $producto->delete();

        Livewire::actingAs(User::factory()->create())->test(Productos::class)
            ->call('mostrar', 'eliminados')
            ->call('confirmarEliminacionDefinitiva', $producto->id)
            ->assertSee('¿Eliminar para siempre el producto Embrague (código EMB-1)')
            ->call('eliminarDefinitivamente')
            ->assertSee('Producto eliminado definitivamente.');

        $this->assertModelMissing($producto);
        Storage::disk('public')->assertMissing($ruta);
    }

    public function test_only_deleted_products_can_be_restored_or_deleted_for_good(): void
    {
        $activo = Producto::factory()->create();

        Livewire::actingAs($this->admin)->test(Productos::class)
            ->call('restaurar', $activo->id)->assertNotFound();

        Livewire::actingAs($this->admin)->test(Productos::class)
            ->call('confirmarEliminacionDefinitiva', $activo->id)->assertNotFound();

        $this->assertModelExists($activo);
    }

    public function test_a_brand_can_be_deleted_once_its_deleted_products_are_gone(): void
    {
        $marca = Marca::factory()->create(['nombre' => 'Valeo']);
        $producto = Producto::factory()->for($marca)->create();
        $producto->delete();

        Livewire::actingAs($this->admin)->test(Marcas::class)
            ->call('confirmarEliminacion', $marca->id)
            ->assertSee('en la papelera de Productos');

        Livewire::actingAs($this->admin)->test(Productos::class)
            ->call('confirmarEliminacionDefinitiva', $producto->id)
            ->call('eliminarDefinitivamente');

        Livewire::actingAs($this->admin)->test(Marcas::class)
            ->call('confirmarEliminacion', $marca->id)
            ->call('eliminar')
            ->assertSee('Marca eliminada.');

        $this->assertModelMissing($marca);
    }

    public function test_registering_a_product_from_the_trash_returns_to_the_active_list(): void
    {
        Livewire::actingAs($this->admin)->test(Productos::class)
            ->call('mostrar', 'eliminados')
            ->call('registrar')
            ->set('nombre', 'Amortiguador')
            ->set('marca_id', (string) Marca::factory()->create()->id)
            ->set('sistema_id', (string) Producto::factory()->create()->sistema_id)
            ->set('codigo', 'NUEVO-1')
            ->set('stock', '1')
            ->set('imagen', UploadedFile::fake()->image('pieza.png'))
            ->call('guardar')
            ->assertHasNoErrors()
            ->assertSet('vista', '')
            ->assertSee('NUEVO-1');
    }

    // Usuarios

    public function test_the_trash_lists_only_deleted_users(): void
    {
        User::factory()->create(['nombres' => 'Teodoro']);
        User::factory()->create(['nombres' => 'Bartolomé'])->delete();

        Livewire::actingAs($this->admin)->test(Usuarios::class)
            ->assertSee('Teodoro')->assertDontSee('Bartolomé')
            ->call('mostrar', 'eliminados')
            ->assertSee('Bartolomé')->assertDontSee('Teodoro')
            ->assertSee('Mostrando 1–1 de 1 usuarios eliminados');
    }

    public function test_a_deleted_user_can_be_restored_and_log_in_again(): void
    {
        $usuario = User::factory()->create(['nombres' => 'Rosa', 'apellidos' => 'Quispe', 'email' => 'rosa@imperial.test']);
        $usuario->delete();

        Livewire::actingAs($this->admin)->test(Usuarios::class)
            ->call('mostrar', 'eliminados')
            ->call('restaurar', $usuario->id)
            ->assertSee('Usuario Rosa Quispe restaurado.')
            ->assertSee('La papelera está vacía.');

        $this->assertNotSoftDeleted($usuario);

        auth()->logout();
        $this->post('/login', ['email' => 'rosa@imperial.test', 'password' => 'password'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($usuario->fresh());
    }

    public function test_the_duplicate_message_points_to_the_trash(): void
    {
        User::factory()->create(['email' => 'repetido@imperial.test'])->delete();

        Livewire::actingAs($this->admin)->test(Usuarios::class)
            ->call('registrar')
            ->set('email', 'repetido@imperial.test')
            ->call('guardar')
            ->assertSee('Este correo pertenece a un usuario eliminado. Puedes restaurarlo desde la papelera.');
    }

    public function test_a_worker_cannot_open_or_restore_users(): void
    {
        $eliminado = User::factory()->create();
        $eliminado->delete();

        Livewire::actingAs(User::factory()->create())->test(Usuarios::class)->assertForbidden();

        Livewire::actingAs($this->admin)->test(Usuarios::class)
            ->call('restaurar', User::factory()->create()->id)->assertNotFound();

        $this->assertSoftDeleted($eliminado);
    }
}
