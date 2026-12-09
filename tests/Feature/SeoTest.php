<?php

namespace Tests\Feature;

use App\Models\Marca;
use App\Models\Producto;
use App\Models\Setting;
use App\Models\Sistema;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->seed(SettingSeeder::class);
    }

    // Vista previa al compartir

    public function test_the_home_has_canonical_and_share_preview(): void
    {
        $this->get('/?pieza=freno&sistema=2')->assertOk()
            // La canónica no lleva los filtros del catálogo.
            ->assertSee('<link rel="canonical" href="'.url('/').'">', false)
            ->assertSee('<meta property="og:type" content="website">', false)
            ->assertSee('<meta property="og:url" content="'.url('/').'">', false)
            ->assertSee('<meta property="og:image" content="'.asset('images/og-imperial.jpg').'">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('<meta property="og:description" content="Imperial Parts Import SAC: repuestos para camiones', false);

        $this->assertFileExists(public_path('images/og-imperial.jpg'));
    }

    public function test_a_product_shares_its_own_title_description_and_image(): void
    {
        $producto = $this->producto(['nombre' => 'Tensor "HD"', 'codigo' => 'TEN-1']);
        $url = route('catalogo.producto', $producto->slug);

        $this->get($url)->assertOk()
            ->assertSee('<link rel="canonical" href="'.$url.'">', false)
            ->assertSee('<meta property="og:type" content="product">', false)
            ->assertSee('<meta property="og:title" content="Tensor &quot;HD&quot; — Imperial Parts Import SAC">', false)
            ->assertSee('<meta property="og:description" content="Tensor &quot;HD&quot; '.e($producto->marca->nombre).', código TEN-1.', false)
            ->assertSee('<meta property="og:image" content="'.url($producto->imagen_url).'">', false);

        // Aunque el disco devuelva una ruta relativa, WhatsApp y Facebook necesitan la URL completa.
        $this->assertStringStartsWith('http', url($producto->imagen_url));
    }

    public function test_a_product_without_image_shares_the_default_one(): void
    {
        $producto = Producto::factory()->create(['imagen_path' => null]);

        $this->get(route('catalogo.producto', $producto->slug))
            ->assertSee('<meta property="og:image" content="'.asset('images/og-imperial.jpg').'">', false);
    }

    public function test_texts_are_not_escaped_twice(): void
    {
        $producto = $this->producto(['nombre' => 'Faro & luz']);

        $this->get(route('catalogo.producto', $producto->slug))
            ->assertSee('<title>Faro &amp; luz — Imperial Parts Import SAC</title>', false)
            ->assertDontSee('&amp;amp;', false);
    }

    // Datos estructurados

    public function test_the_home_describes_the_business(): void
    {
        Setting::where('clave', 'facebook')->update(['valor' => 'https://facebook.com/imperial']);

        $datos = $this->jsonLd($this->get('/'))[0];

        $this->assertSame('AutoPartsStore', $datos['@type']);
        $this->assertSame('Imperial Parts Import SAC', $datos['name']);
        $this->assertSame('+51 987 654 321', $datos['telephone']);
        $this->assertSame('contacto@imperialpartsimport.com', $datos['email']);
        $this->assertSame('Lima, Perú', $datos['address']['streetAddress']);
        $this->assertSame(['https://facebook.com/imperial'], $datos['sameAs']);
    }

    public function test_a_product_has_product_and_breadcrumb_data_without_price(): void
    {
        $producto = $this->producto(['nombre' => 'Disco de freno', 'codigo' => 'DF-9', 'oem' => '21023491', 'precio' => 150]);

        [$datos, $migas] = $this->jsonLd($this->get(route('catalogo.producto', $producto->slug)));

        $this->assertSame('Product', $datos['@type']);
        $this->assertSame('Disco de freno', $datos['name']);
        $this->assertSame('DF-9', $datos['sku']);
        $this->assertSame('21023491', $datos['mpn']);
        $this->assertSame($producto->marca->nombre, $datos['brand']['name']);
        $this->assertSame($producto->sistema->nombre, $datos['category']);
        $this->assertSame(url($producto->imagen_url), $datos['image']);
        $this->assertArrayNotHasKey('offers', $datos);

        $this->assertSame('BreadcrumbList', $migas['@type']);
        $this->assertSame('Disco de freno', $migas['itemListElement'][1]['name']);
    }

    public function test_structured_data_cannot_close_the_script_tag(): void
    {
        $producto = $this->producto(['descripcion' => '</script><script>alert(1)</script>']);

        $this->get(route('catalogo.producto', $producto->slug))
            ->assertDontSee('</script><script>alert(1)', false);
    }

    // Sitemap y robots

    public function test_the_sitemap_lists_the_home_and_active_products_with_images(): void
    {
        $activo = $this->producto();
        $sinImagen = Producto::factory()->create(['imagen_path' => null]);
        $eliminado = $this->producto();
        $eliminado->delete();

        $respuesta = $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = simplexml_load_string($respuesta->getContent());
        $this->assertNotFalse($xml);

        $urls = [];
        foreach ($xml->url as $url) {
            $urls[] = (string) $url->loc;
        }
        $this->assertSame([
            url('/'),
            route('reclamaciones.create'),
            route('catalogo.producto', $activo->slug),
            route('catalogo.producto', $sinImagen->slug),
        ], $urls);

        $respuesta->assertSee('<image:loc>'.url($activo->imagen_url).'</image:loc>', false)
            ->assertSee('<lastmod>'.$activo->updated_at->toAtomString().'</lastmod>', false);
    }

    public function test_robots_points_to_the_sitemap_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->get('/robots.txt')->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: '.url('/sitemap.xml'));
    }

    public function test_robots_blocks_everything_outside_production(): void
    {
        $respuesta = $this->get('/robots.txt')->assertOk();

        $this->assertSame("User-agent: *\nDisallow: /\n", $respuesta->getContent());
    }

    public function test_the_panel_and_login_are_not_indexed(): void
    {
        $this->get('/login')->assertSee('<meta name="robots" content="noindex, nofollow">', false);
        $this->actingAs(User::factory()->create())->get('/admin')->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        auth()->logout();
        $this->get('/')->assertDontSee('name="robots"', false);
    }

    /**
     * @param  array<string, mixed>  $datos
     */
    private function producto(array $datos = []): Producto
    {
        $ruta = UploadedFile::fake()->image('pieza.png')->store('productos', 'public');

        return Producto::factory()
            ->for(Marca::factory())
            ->for(Sistema::factory())
            ->create(['imagen_path' => $ruta] + $datos);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function jsonLd(TestResponse $respuesta): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $respuesta->getContent(), $bloques);

        return array_map(fn (string $json) => json_decode($json, true, flags: JSON_THROW_ON_ERROR), $bloques[1]);
    }
}
