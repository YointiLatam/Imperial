<?php

namespace Tests\Feature;

use App\Livewire\Admin\Marcas;
use App\Livewire\Admin\Productos;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\Sistema;
use App\Models\User;
use Database\Seeders\SistemaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class InicioFrontendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(SistemaSeeder::class);
    }

    private function sistema(string $nombre): Sistema
    {
        return Sistema::where('nombre', $nombre)->firstOrFail();
    }

    public function test_every_layout_declares_the_site_icons(): void
    {
        foreach (['/favicon.ico', '/favicon-32.png', '/apple-touch-icon.png', '/icon-192.png', '/icon-512.png', '/site.webmanifest'] as $archivo) {
            $this->assertFileExists(public_path($archivo));
            $this->assertGreaterThan(0, filesize(public_path($archivo)), "{$archivo} está vacío");
        }

        $this->get('/')->assertSee('rel="manifest"', false)->assertSee('/apple-touch-icon.png', false);
        $this->get('/no-existe')->assertSee('/favicon.ico', false);
        $this->actingAs(User::factory()->create())->get('/admin')->assertSee('/favicon.ico', false);
    }

    public function test_systems_section_comes_from_the_config(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Repuestos por sistema', 'Frenos', 'Suspensión y dirección', 'Cubos y ruedas'])
            ->assertSee('Compresoras y moduladores de aire')
            ->assertSee('R&amp;G Automotives', false);

        config(['imperial.sistemas_destacados' => [[
            'titulo' => 'Panel de prueba',
            'sistemas' => ['Motor'],
            'imagen' => null,
            'marcas' => ['Marca X' => 'Lo que suministra'],
        ]]]);

        $this->get('/')->assertSee('Panel de prueba')->assertSee('Marca X')->assertDontSee('Cubos y ruedas');
    }

    public function test_links_to_the_filtered_catalogue_only_when_the_system_has_products(): void
    {
        $frenos = $this->sistema('Frenos');
        Producto::factory()->count(2)->for($frenos)->create();

        $this->get('/')
            ->assertSee(url('/').'?sistema='.$frenos->id.'#catalogo', false)
            ->assertSee('Ver repuestos')
            ->assertDontSee('?sistema='.$this->sistema('Refrigeración')->id.'#catalogo', false);
    }

    public function test_a_panel_with_several_systems_links_to_each_one(): void
    {
        Producto::factory()->for($this->sistema('Suspensión'))->create();
        Producto::factory()->for($this->sistema('Dirección'))->create();

        $this->get('/')
            ->assertSee('?sistema='.$this->sistema('Suspensión')->id.'#catalogo', false)
            ->assertSee('?sistema='.$this->sistema('Dirección')->id.'#catalogo', false);
    }

    public function test_panel_uses_its_own_photo_with_the_configured_focus(): void
    {
        $this->get('/')
            ->assertSee('src="/images/sistemas/frenos.webp" style="object-position: 29% center"', false);
    }

    public function test_panel_uses_a_product_photo_or_the_brand_background(): void
    {
        // Sin foto propia en la configuración.
        config(['imperial.sistemas_destacados' => collect(config('imperial.sistemas_destacados'))
            ->map(fn (array $panel) => [...$panel, 'imagen' => null])->all()]);
        $producto = Producto::factory()->for($this->sistema('Frenos'))->create(['imagen_path' => 'productos/freno.webp']);

        $this->get('/')
            ->assertSee($producto->imagen_url, false)
            ->assertSee('system-panel sin-foto', false)
            ->assertDontSee('placeholder.svg" alt="Repuestos de', false);
    }

    public function test_the_system_link_filters_the_catalogue(): void
    {
        $frenos = $this->sistema('Frenos');
        Producto::factory()->for($frenos)->create(['nombre' => 'Válvula relé']);
        Producto::factory()->for($this->sistema('Motor'))->create(['nombre' => 'Pistón de motor']);

        $this->get('/?sistema='.$frenos->id)
            ->assertSee('Válvula relé')
            ->assertSee('1 producto');
    }

    public function test_admin_home_shows_the_catalogue_summary(): void
    {
        Producto::factory()->count(3)->create(['stock' => 5, 'imagen_path' => 'productos/a.webp']);
        Producto::factory()->agotado()->create(['nombre' => 'Producto agotado']);
        Producto::factory()->create()->delete();

        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Resumen del catálogo')
            ->assertSeeInOrder(['4', 'Productos publicados', '1', 'Sin stock', '1', 'Sin foto', '1', 'En la papelera'])
            ->assertSee(route('admin.productos', ['stock' => 'sin']), false)
            ->assertSee(route('admin.productos', ['foto' => 'sin']), false)
            ->assertSee('Producto agotado')
            ->assertSee(route('admin.productos', ['nuevo' => 1]), false);
    }

    public function test_admin_home_without_products_invites_to_create_one(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertSee('Aún no hay productos');
    }

    public function test_shortcuts_open_the_creation_forms(): void
    {
        $usuario = User::factory()->create();

        Livewire::withQueryParams(['nuevo' => 1])->actingAs($usuario)
            ->test(Productos::class)->assertSet('formularioAbierto', true);
        Livewire::withQueryParams(['nuevo' => 1])->actingAs($usuario)
            ->test(Marcas::class)->assertSet('formularioAbierto', true);
        Livewire::withQueryParams([])->actingAs($usuario)
            ->test(Productos::class)->assertSet('formularioAbierto', false);
    }

    public function test_products_can_be_filtered_by_photo(): void
    {
        $marca = Marca::factory()->create();
        Producto::factory()->for($marca)->create(['nombre' => 'Con imagen', 'imagen_path' => 'productos/x.webp']);
        Producto::factory()->for($marca)->create(['nombre' => 'Sin imagen']);

        Livewire::actingAs(User::factory()->create())->test(Productos::class)
            ->set('foto', 'sin')->assertSee('Sin imagen')->assertDontSee('Con imagen')
            ->set('foto', 'con')->assertSee('Con imagen')->assertDontSee('Sin imagen');
    }
}
