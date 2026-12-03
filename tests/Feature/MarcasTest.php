<?php

namespace Tests\Feature;

use App\Livewire\Admin\Marcas;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class MarcasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
    }

    public function test_both_roles_can_use_the_screen_and_guests_cannot(): void
    {
        $this->get('/admin/marcas')->assertRedirect('/login');

        foreach ([User::factory()->create(), User::factory()->administrador()->create()] as $usuario) {
            $this->actingAs($usuario)->get('/admin/marcas')->assertOk()
                ->assertSeeLivewire(Marcas::class)
                ->assertSee(route('admin.marcas'));
        }
    }

    public function test_a_brand_is_registered_with_its_logo(): void
    {
        $this->componente()->call('registrar')
            ->set('nombre', 'Wabco')
            ->set('logo', UploadedFile::fake()->image('wabco.png'))
            ->call('guardar')
            ->assertHasNoErrors()
            ->assertSee('Marca registrada.');

        $marca = Marca::where('nombre', 'Wabco')->sole();
        Storage::disk('public')->assertExists($marca->logo_path);
    }

    public function test_name_and_logo_are_required(): void
    {
        $this->componente()->call('registrar')
            ->call('guardar')
            ->assertHasErrors(['nombre' => 'required', 'logo' => 'required']);

        $this->assertSame(0, Marca::count());
    }

    public function test_repeated_names_are_rejected(): void
    {
        Marca::factory()->create(['nombre' => 'Mann Filter']);

        $this->componente()->call('registrar')
            ->set('nombre', 'mann-filter')
            ->set('logo', UploadedFile::fake()->image('logo.png'))
            ->call('guardar')
            ->assertHasErrors('nombre')
            ->assertSee('Ya existe una marca con este nombre.');
    }

    public function test_logo_must_be_an_allowed_image_up_to_5_mb(): void
    {
        $this->componente()->call('registrar')
            ->set('logo', UploadedFile::fake()->create('logo.pdf', 10, 'application/pdf'))
            ->assertHasErrors('logo')
            ->set('logo', UploadedFile::fake()->image('grande.png')->size(5121))
            ->assertHasErrors('logo')
            ->assertSee('El logo no puede pesar más de 5 MB.');
    }

    public function test_replacing_the_logo_deletes_the_previous_file(): void
    {
        $marca = $this->marcaConLogo();
        $anterior = $marca->logo_path;

        $this->componente()->call('editar', $marca->id)
            ->set('logo', UploadedFile::fake()->create('nuevo.webp', 20, 'image/webp'))
            ->call('guardar')
            ->assertHasNoErrors();

        Storage::disk('public')->assertMissing($anterior);
        Storage::disk('public')->assertExists($marca->fresh()->logo_path);
    }

    public function test_editing_the_name_keeps_the_logo(): void
    {
        $marca = $this->marcaConLogo();

        $this->componente()->call('editar', $marca->id)
            ->set('nombre', 'Nombre nuevo')
            ->call('guardar')
            ->assertHasNoErrors()
            ->assertSee('Marca actualizada.');

        $this->assertSame($marca->logo_path, $marca->fresh()->logo_path);
        $this->assertSame('nombre-nuevo', $marca->fresh()->slug);
    }

    public function test_a_brand_without_logo_asks_for_one_when_edited(): void
    {
        $marca = Marca::factory()->create(['logo_path' => null]);

        $this->componente()->call('editar', $marca->id)->call('guardar')->assertHasErrors(['logo' => 'required']);
    }

    public function test_an_unused_brand_is_deleted_with_its_logo(): void
    {
        $marca = $this->marcaConLogo();

        $this->componente()->call('confirmarEliminacion', $marca->id)
            ->assertSee('¿Eliminar la marca '.$marca->nombre.'?', false)
            ->call('eliminar')
            ->assertSee('Marca eliminada.');

        $this->assertModelMissing($marca);
        Storage::disk('public')->assertMissing($marca->logo_path);
    }

    public function test_a_brand_with_products_is_not_deleted(): void
    {
        $marca = $this->marcaConLogo();
        Producto::factory()->count(2)->for($marca)->create();

        $this->componente()->call('confirmarEliminacion', $marca->id)
            ->assertSet('eliminarId', null)
            ->assertSee('No se puede eliminar: tiene 2 productos');

        $this->assertModelExists($marca);
        Storage::disk('public')->assertExists($marca->logo_path);
    }

    public function test_deleted_products_also_keep_their_brand(): void
    {
        $marca = $this->marcaConLogo();
        Producto::factory()->for($marca)->create()->delete();

        $this->componente()->call('confirmarEliminacion', $marca->id)
            ->assertSee('No se puede eliminar: tiene 1 producto eliminado');

        $this->assertModelExists($marca);
    }

    private function componente(): Testable
    {
        return Livewire::actingAs(User::factory()->create())->test(Marcas::class);
    }

    private function marcaConLogo(): Marca
    {
        $ruta = UploadedFile::fake()->image('logo.png')->store('marcas', 'public');

        return Marca::factory()->create(['logo_path' => $ruta]);
    }
}
