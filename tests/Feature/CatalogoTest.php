<?php

namespace Tests\Feature;

use App\Livewire\Public\Catalogo;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\Sistema;
use Database\Seeders\MarcaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CatalogoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
    }

    public function test_home_embeds_the_catalogue_with_real_products_and_no_price(): void
    {
        $producto = Producto::factory()->create(['nombre' => 'Secador de aire', 'precio' => 987.65]);

        $this->get('/')->assertOk()
            ->assertSeeLivewire(Catalogo::class)
            ->assertSee('Secador de aire')
            ->assertSee(route('catalogo.producto', $producto->slug))
            ->assertDontSee('987.65')
            ->assertDontSee('987,65');
    }

    public function test_eight_products_per_page(): void
    {
        foreach (range('A', 'J') as $letra) {
            Producto::factory()->create(['nombre' => "Pieza {$letra}"]);
        }

        Livewire::test(Catalogo::class)
            ->assertSee('10 productos')
            ->assertSee('Pieza H')->assertDontSee('Pieza I')
            ->call('nextPage')
            ->assertSee('Pieza I')->assertDontSee('Pieza H')
            // Al filtrar se vuelve a la primera página.
            ->set('buscar', 'Pieza')
            ->assertSet('paginators.page', 1);
    }

    public function test_search_and_filters_are_combined(): void
    {
        $marca = Marca::factory()->create(['nombre' => 'Haldex']);
        $sistema = Sistema::factory()->create();
        Producto::factory()->create([
            'nombre' => 'Valvula', 'codigo' => 'VAL-1', 'oem' => 'OEM-555',
            'marca_id' => $marca->id, 'sistema_id' => $sistema->id,
        ]);
        Producto::factory()->create(['nombre' => 'Cruceta', 'codigo' => 'CRU-1', 'oem' => 'OEM-999']);

        foreach (['buscar' => ['valvula', 'VAL-1', 'OEM-555', 'haldex'], 'oem' => ['555']] as $campo => $textos) {
            foreach ($textos as $texto) {
                Livewire::test(Catalogo::class)->set($campo, $texto)
                    ->assertSee('Valvula')->assertDontSee('Cruceta');
            }
        }

        Livewire::test(Catalogo::class)
            ->set('marca', (string) $marca->id)
            ->set('sistema', (string) $sistema->id)
            ->assertSee('Valvula')->assertDontSee('Cruceta')
            ->set('oem', '999')
            ->assertSee('No hay coincidencias')
            ->call('limpiarFiltros')
            ->assertSee('Cruceta')->assertSee('Valvula');
    }

    public function test_a_shared_search_comes_from_the_url(): void
    {
        Producto::factory()->create(['nombre' => 'Tensor']);
        Producto::factory()->create(['nombre' => 'Cruceta']);

        Livewire::withQueryParams(['pieza' => 'tensor'])->test(Catalogo::class)
            ->assertSet('buscar', 'tensor')
            ->assertSee('Tensor')->assertDontSee('Cruceta');
    }

    public function test_cards_show_the_stock_state(): void
    {
        Producto::factory()->create(['stock' => 0]);

        Livewire::test(Catalogo::class)->assertSee('FUERA DE STOCK')->assertDontSee('EN STOCK');
    }

    public function test_products_in_stock_have_no_label(): void
    {
        Producto::factory()->create(['stock' => 5]);

        Livewire::test(Catalogo::class)->assertDontSee('EN STOCK')->assertDontSee('FUERA DE STOCK');
    }

    public function test_deleted_products_do_not_appear(): void
    {
        Producto::factory()->create(['nombre' => 'Producto retirado'])->delete();

        Livewire::test(Catalogo::class)->assertDontSee('Producto retirado')->assertSee('Catálogo en preparación');
        $this->get('/')->assertDontSee('Producto retirado')->assertDontSee('Novedades para tu flota');
    }

    public function test_novelties_are_the_last_four_products(): void
    {
        foreach (['Antiguo', 'Segundo', 'Tercero', 'Cuarto', 'Quinto'] as $nombre) {
            Producto::factory()->create(['nombre' => $nombre]);
        }

        $novedades = $this->get('/')->viewData('novedades');

        $this->assertSame(['Quinto', 'Cuarto', 'Tercero', 'Segundo'], $novedades->pluck('nombre')->all());
    }

    public function test_only_brands_with_a_logo_are_shown(): void
    {
        Marca::factory()->create(['nombre' => 'Sin imagen SA', 'logo_path' => null]);
        $con = Marca::factory()->create(['nombre' => 'Con imagen SA', 'logo_path' => 'marcas/x.png']);

        $this->get('/')->assertSee('alt="Con imagen SA"', false)
            ->assertSee($con->logo_url, false)
            ->assertDontSee('alt="Sin imagen SA"', false);
    }

    public function test_initial_brands_are_loaded_once_and_keep_existing_logos(): void
    {
        Marca::factory()->create(['nombre' => 'WABCO', 'logo_path' => null]);
        Marca::factory()->create(['nombre' => 'Valeo', 'logo_path' => 'marcas/propio.png']);

        $this->seed(MarcaSeeder::class);
        $this->seed(MarcaSeeder::class);

        $this->assertSame(6, Marca::count());
        $this->assertSame('marcas/propio.png', Marca::where('slug', 'valeo')->value('logo_path'));
        Storage::disk('public')->assertExists(Marca::where('slug', 'wabco')->value('logo_path'));
    }
}
