<?php

namespace Tests\Feature;

use App\Livewire\Admin\Marcas;
use App\Livewire\Admin\Productos;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\Sistema;
use App\Models\User;
use App\Support\OptimizadorImagenes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class OptimizarImagenesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (! OptimizadorImagenes::disponible()) {
            $this->markTestSkipped('GD sin soporte WebP.');
        }

        $this->withoutVite();
        Storage::fake('public');
    }

    public function test_a_large_product_photo_is_reduced_and_saved_as_webp(): void
    {
        Livewire::actingAs(User::factory()->create())->test(Productos::class)
            ->call('registrar')
            ->set('nombre', 'Amortiguador')
            ->set('marca_id', (string) Marca::factory()->create()->id)
            ->set('sistema_id', (string) Sistema::factory()->create()->id)
            ->set('codigo', 'IMP-001')
            ->set('stock', '1')
            ->set('imagen', UploadedFile::fake()->image('foto.jpg', 3000, 2000))
            ->call('guardar')
            ->assertHasNoErrors();

        $ruta = Producto::sole()->imagen_path;

        $this->assertStringStartsWith('productos/', $ruta);
        $this->assertStringEndsWith('.webp', $ruta);
        $this->assertSame([1200, 800, 'image/webp'], $this->medidas($ruta));
    }

    public function test_small_images_are_not_enlarged(): void
    {
        $ruta = app(OptimizadorImagenes::class)->guardar(UploadedFile::fake()->image('chica.png', 300, 500), 'productos', 1200);

        $this->assertSame([300, 500, 'image/webp'], $this->medidas($ruta));
    }

    public function test_brand_logos_are_reduced_to_their_own_size(): void
    {
        Livewire::actingAs(User::factory()->create())->test(Marcas::class)
            ->call('registrar')
            ->set('nombre', 'Valeo')
            ->set('logo', UploadedFile::fake()->image('logo.png', 2000, 1000))
            ->call('guardar')
            ->assertHasNoErrors();

        $this->assertSame([600, 300, 'image/webp'], $this->medidas(Marca::sole()->logo_path));
    }

    public function test_the_quick_brand_from_the_product_form_is_also_optimized(): void
    {
        Livewire::actingAs(User::factory()->create())->test(Productos::class)
            ->call('registrarMarca')
            ->set('marcaNombre', 'Sachs')
            ->set('marcaLogo', UploadedFile::fake()->image('logo.jpg', 1200, 1200))
            ->call('guardarMarca')
            ->assertHasNoErrors();

        $this->assertSame([600, 600, 'image/webp'], $this->medidas(Marca::sole()->logo_path));
    }

    public function test_the_command_converts_existing_images_and_deletes_the_originals(): void
    {
        $original = UploadedFile::fake()->image('vieja.jpg', 2400, 1200)->store('productos', 'public');
        $producto = Producto::factory()->create(['imagen_path' => $original]);
        $producto->delete(); // Los de la papelera también se optimizan.
        $editadoEl = $producto->fresh()->updated_at;

        $logo = UploadedFile::fake()->image('logo.png', 900, 300)->store('marcas', 'public');
        $marca = Marca::factory()->create(['logo_path' => $logo]);

        $this->travel(1)->day();
        $this->artisan('imperial:optimizar-imagenes')->assertSuccessful();

        $producto = Producto::withTrashed()->find($producto->id);
        $this->assertStringEndsWith('.webp', $producto->imagen_path);
        $this->assertSame([1200, 600, 'image/webp'], $this->medidas($producto->imagen_path));
        $this->assertEquals($editadoEl, $producto->updated_at);
        Storage::disk('public')->assertMissing($original);

        $this->assertSame([600, 200, 'image/webp'], $this->medidas($marca->fresh()->logo_path));
        Storage::disk('public')->assertMissing($logo);
    }

    public function test_the_command_skips_svg_and_webp_and_can_run_twice(): void
    {
        Storage::disk('public')->put('marcas/wabco.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>');
        $svg = Marca::factory()->create(['logo_path' => 'marcas/wabco.svg']);
        $webp = app(OptimizadorImagenes::class)->guardar(UploadedFile::fake()->image('ya.png', 100, 100), 'productos', 1200);
        $producto = Producto::factory()->create(['imagen_path' => $webp]);

        $this->artisan('imperial:optimizar-imagenes')->assertSuccessful();
        $this->artisan('imperial:optimizar-imagenes')->assertSuccessful();

        $this->assertSame('marcas/wabco.svg', $svg->fresh()->logo_path);
        $this->assertSame($webp, $producto->fresh()->imagen_path);
        Storage::disk('public')->assertExists(['marcas/wabco.svg', $webp]);
    }

    public function test_simulating_changes_nothing(): void
    {
        $original = UploadedFile::fake()->image('vieja.jpg', 2000, 2000)->store('productos', 'public');
        $producto = Producto::factory()->create(['imagen_path' => $original]);

        $this->artisan('imperial:optimizar-imagenes --simular')
            ->expectsOutputToContain('se optimizaría')
            ->assertSuccessful();

        $this->assertSame($original, $producto->fresh()->imagen_path);
        Storage::disk('public')->assertExists($original);
    }

    /**
     * @return array{0: int, 1: int, 2: string}
     */
    private function medidas(string $ruta): array
    {
        Storage::disk('public')->assertExists($ruta);
        $info = getimagesizefromstring(Storage::disk('public')->get($ruta));

        return [$info[0], $info[1], $info['mime']];
    }
}
