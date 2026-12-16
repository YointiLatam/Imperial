<?php

namespace Tests\Feature;

use App\Livewire\Admin\Productos;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\Sistema;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class ProductosTest extends TestCase
{
    use RefreshDatabase;

    private User $usuario;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->usuario = User::factory()->create();
    }

    public function test_both_roles_can_use_the_screen_and_guests_cannot(): void
    {
        $this->get('/admin/productos')->assertRedirect('/login');

        foreach ([$this->usuario, User::factory()->administrador()->create()] as $usuario) {
            $this->actingAs($usuario)->get('/admin/productos')->assertOk()->assertSeeLivewire(Productos::class);
        }
    }

    public function test_a_product_is_registered_with_its_image_and_author(): void
    {
        $this->formularioCompleto()->call('guardar')->assertHasNoErrors()->assertSee('Producto registrado.');

        $producto = Producto::sole();
        Storage::disk('public')->assertExists($producto->imagen_path);
        $this->assertSame($this->usuario->id, $producto->created_by);
        $this->assertSame($this->usuario->id, $producto->updated_by);
        $this->assertNull($producto->precio);
        $this->assertNull($producto->oem);
    }

    public function test_the_listing_shows_the_image_and_the_price_in_dollars(): void
    {
        $producto = $this->productoConImagen(['precio' => 1250.5]);

        $this->componente()
            ->assertSee($producto->imagen_url, false)
            ->assertSee('US$ 1,250.50')->assertDontSee('S/ 1,250.50');
    }

    public function test_required_fields_are_validated(): void
    {
        $this->componente()->call('registrar')->call('guardar')->assertHasErrors([
            'nombre' => 'required', 'marca_id' => 'required', 'sistema_id' => 'required',
            'codigo' => 'required', 'stock' => 'required', 'imagen' => 'required',
        ]);

        $this->assertSame(0, Producto::count());
    }

    public function test_numbers_are_validated(): void
    {
        $this->formularioCompleto()
            ->set('stock', '-1')
            ->set('precio', '10.555')
            ->call('guardar')
            ->assertHasErrors(['stock' => 'min', 'precio' => 'decimal']);
    }

    public function test_the_code_of_an_active_product_cannot_be_repeated(): void
    {
        Producto::factory()->create(['codigo' => 'ABC-1']);

        $this->formularioCompleto()->set('codigo', 'ABC-1')->call('guardar')
            ->assertHasErrors('codigo')
            ->assertSee('Ya existe un producto con este código.');
    }

    public function test_the_code_of_a_deleted_product_can_be_reused(): void
    {
        $eliminado = Producto::factory()->create(['nombre' => 'Filtro de aire', 'codigo' => 'ABC-1']);
        $eliminado->delete();

        $this->formularioCompleto()->set('nombre', 'Filtro de aire')->set('codigo', 'ABC-1')
            ->call('guardar')
            ->assertHasNoErrors();

        $nuevo = Producto::sole();
        $this->assertSame('ABC-1', $nuevo->codigo);
        // El enlace del eliminado no pasa al producto nuevo.
        $this->assertNotSame($eliminado->slug, $nuevo->slug);
        $this->assertSame(2, Producto::withTrashed()->count());
    }

    public function test_image_must_be_an_allowed_file_up_to_5_mb(): void
    {
        $this->componente()->call('registrar')
            ->set('imagen', UploadedFile::fake()->create('ficha.pdf', 10, 'application/pdf'))
            ->assertHasErrors('imagen')
            ->set('imagen', UploadedFile::fake()->image('grande.png')->size(5121))
            ->assertHasErrors('imagen')
            ->assertSee('La imagen no puede pesar más de 5 MB.')
            ->call('quitarImagen')
            ->assertHasNoErrors();
    }

    public function test_editing_keeps_the_image_and_records_the_editor(): void
    {
        $producto = $this->productoConImagen(['codigo' => 'ABC-1']);

        $this->componente()->call('editar', $producto->id)
            ->assertSet('codigo', 'ABC-1')
            ->set('nombre', 'Nombre nuevo')
            ->call('guardar')
            ->assertHasNoErrors()
            ->assertSee('Producto actualizado.');

        $actual = $producto->fresh();
        $this->assertSame($producto->imagen_path, $actual->imagen_path);
        $this->assertSame($producto->slug, $actual->slug);
        $this->assertSame($this->usuario->id, $actual->updated_by);
    }

    public function test_replacing_the_image_deletes_the_previous_file(): void
    {
        $producto = $this->productoConImagen();

        $this->componente()->call('editar', $producto->id)
            ->set('imagen', UploadedFile::fake()->image('nueva.jpg'))
            ->call('guardar')
            ->assertHasNoErrors();

        Storage::disk('public')->assertMissing($producto->imagen_path);
        Storage::disk('public')->assertExists($producto->fresh()->imagen_path);
    }

    public function test_deleting_asks_for_confirmation_and_is_soft(): void
    {
        $producto = $this->productoConImagen(['nombre' => 'Disco de freno']);

        $this->componente()->call('confirmarEliminacion', $producto->id)
            ->assertSee('¿Eliminar el producto Disco de freno')
            ->call('eliminar')
            ->assertSee('Producto eliminado.')
            ->assertDontSee('Disco de freno');

        $this->assertSoftDeleted($producto);
        Storage::disk('public')->assertExists($producto->imagen_path);
    }

    public function test_a_brand_created_from_the_product_form_stays_selected(): void
    {
        $componente = $this->componente()->call('registrar')
            ->set('nombre', 'Secador de aire')
            ->call('registrarMarca')
            ->set('marcaNombre', 'Wabco')
            ->set('marcaLogo', UploadedFile::fake()->image('wabco.png'))
            ->call('guardarMarca')
            ->assertHasNoErrors()
            ->assertSet('marcaAbierta', false)
            ->assertSet('formularioAbierto', true)
            ->assertSet('nombre', 'Secador de aire');

        $marca = Marca::sole();
        $componente->assertSet('marca_id', (string) $marca->id);
        Storage::disk('public')->assertExists($marca->logo_path);
    }

    public function test_the_quick_brand_keeps_the_brand_rules(): void
    {
        Marca::factory()->create(['nombre' => 'Wabco']);

        $this->componente()->call('registrar')->call('registrarMarca')
            ->set('marcaNombre', 'wabco')
            ->call('guardarMarca')
            ->assertHasErrors(['marcaNombre', 'marcaLogo']);

        $this->assertSame(1, Marca::count());
    }

    public function test_a_new_product_opens_the_last_page(): void
    {
        Producto::factory()->count(7)->create();

        $this->formularioCompleto()->call('guardar')->assertSet('paginators.page', 2);
    }

    public function test_search_matches_name_code_oem_and_application(): void
    {
        $buscado = Producto::factory()->create([
            'nombre' => 'Secador de aire', 'codigo' => 'SEC-900', 'oem' => 'OEM-4324', 'aplicacion' => 'Volvo FH',
        ]);
        $otro = Producto::factory()->create([
            'nombre' => 'Cruceta', 'codigo' => 'CRU-100', 'oem' => 'OEM-1111', 'aplicacion' => 'Scania P',
        ]);

        foreach (['secador', 'SEC-900', 'OEM-4324', 'volvo'] as $texto) {
            $this->componente()->set('buscar', $texto)
                ->assertSee($buscado->codigo)
                ->assertDontSee($otro->codigo);
        }
    }

    public function test_wildcards_are_searched_literally(): void
    {
        Producto::factory()->create(['codigo' => 'ABC100']);
        $literal = Producto::factory()->create(['codigo' => 'ABC_100']);

        $this->componente()->set('buscar', 'C_1')->assertSee($literal->codigo)->assertDontSee('ABC100');
        $this->componente()->set('buscar', '%')->assertSee('Ningún producto coincide con la búsqueda.');
    }

    public function test_filters_are_combined(): void
    {
        $marca = Marca::factory()->create();
        $sistema = Sistema::factory()->create();
        $base = ['marca_id' => $marca->id, 'sistema_id' => $sistema->id];

        Producto::factory()->create($base + ['codigo' => 'CON-STOCK', 'stock' => 3]);
        Producto::factory()->create($base + ['codigo' => 'SIN-STOCK', 'stock' => 0]);
        Producto::factory()->create(['codigo' => 'OTRA-MARCA', 'sistema_id' => $sistema->id, 'stock' => 3]);

        $this->componente()
            ->set('marca', (string) $marca->id)
            ->set('sistema', (string) $sistema->id)
            ->set('existencias', 'con')
            ->assertSee('CON-STOCK')->assertDontSee('SIN-STOCK')->assertDontSee('OTRA-MARCA')
            ->set('existencias', 'sin')
            ->assertSee('SIN-STOCK')->assertDontSee('CON-STOCK')
            ->call('limpiarFiltros')
            ->assertSee('OTRA-MARCA')->assertSee('CON-STOCK');
    }

    public function test_filters_come_from_the_url_and_reset_the_page(): void
    {
        Producto::factory()->count(8)->create(['stock' => 1]);
        Producto::factory()->create(['codigo' => 'AGOTADO-1', 'stock' => 0]);

        Livewire::actingAs($this->usuario)->withQueryParams(['stock' => 'sin', 'buscar' => 'AGOTADO'])
            ->test(Productos::class)
            ->assertSet('existencias', 'sin')
            ->assertSet('buscar', 'AGOTADO')
            ->assertSee('AGOTADO-1');

        $this->componente()->call('gotoPage', 2)->set('existencias', 'con')->assertSet('paginators.page', 1);
    }

    public function test_a_new_product_is_not_hidden_by_the_filters(): void
    {
        $this->formularioCompleto()->set('buscar', 'nada')->call('guardar')
            ->assertSet('buscar', '')
            ->assertSee('IMP-001');
    }

    public function test_view_shows_a_preview_without_price(): void
    {
        $producto = $this->productoConImagen(['descripcion' => 'Descripción de la pieza', 'precio' => 987.65]);

        $this->componente()->call('ver', $producto->id)
            ->assertSeeHtml('public-product-layout')
            ->assertSee('Descripción de la pieza');

        $this->get('/catalogo/'.$producto->slug)->assertDontSee('987.65');
    }

    public function test_the_shared_link_opens_the_public_detail(): void
    {
        $sistema = Sistema::factory()->create();
        $producto = $this->productoConImagen(['nombre' => 'Amortiguador trasero', 'sistema_id' => $sistema->id]);
        Producto::factory()->create(['nombre' => 'Muelle similar', 'sistema_id' => $sistema->id]);
        Producto::factory()->create(['nombre' => 'Pieza ajena']);
        $enlace = route('catalogo.producto', $producto->slug);

        $this->componente()->assertSee('data-enlace="'.$enlace.'"', false);

        $this->get($enlace)->assertOk()
            ->assertSee('Amortiguador trasero')
            ->assertSee($producto->imagen_url, false)
            ->assertSee('Muelle similar')
            ->assertDontSee('Pieza ajena');
    }

    public function test_a_deleted_product_has_no_public_detail(): void
    {
        $producto = Producto::factory()->create();
        $producto->delete();

        $this->get('/catalogo/'.$producto->slug)->assertNotFound();
    }

    private function componente(): Testable
    {
        return Livewire::actingAs($this->usuario)->test(Productos::class);
    }

    private function formularioCompleto(): Testable
    {
        return $this->componente()->call('registrar')
            ->set('nombre', 'Amortiguador')
            ->set('marca_id', (string) Marca::factory()->create()->id)
            ->set('sistema_id', (string) Sistema::factory()->create()->id)
            ->set('codigo', 'IMP-001')
            ->set('stock', '0')
            ->set('imagen', UploadedFile::fake()->image('pieza.png'));
    }

    /**
     * @param  array<string, mixed>  $datos
     */
    private function productoConImagen(array $datos = []): Producto
    {
        $ruta = UploadedFile::fake()->image('pieza.png')->store('productos', 'public');

        return Producto::factory()->create(['imagen_path' => $ruta] + $datos);
    }
}
