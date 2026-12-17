<?php

namespace Tests\Feature;

use App\Models\Marca;
use App\Models\Producto;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\MarcaSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->seed(SettingSeeder::class);
    }

    public function test_home_follows_the_mockup_and_the_menu_targets_exist(): void
    {
        Producto::factory()->create();
        $this->seed(MarcaSeeder::class);

        $response = $this->get('/')->assertOk()
            ->assertSeeInOrder([
                'tu flota en ruta.', 'Encuentra tu repuesto', 'Novedades para tu flota',
                'Marcas para cada ruta', 'Repuestos por sistema', 'El respaldo que mueve tu flota.', 'Hablemos',
            ]);

        foreach (['inicio', 'catalogo', 'marcas', 'nosotros', 'contacto'] as $id) {
            $response->assertSee('href="#'.$id.'"', false)->assertSee('id="'.$id.'"', false);
        }
    }

    public function test_footer_reads_settings_and_shows_networks_without_link_as_plain_icons(): void
    {
        $this->setting('facebook', 'https://facebook.com/ejemplo');

        $this->get('/')
            ->assertSee('+51 987 654 321')
            ->assertSee('contacto@imperialpartsimport.com')
            ->assertSee('aria-label="Facebook"', false)
            ->assertSee('href="https://facebook.com/ejemplo"', false)
            ->assertSee('aria-label="TikTok (sin enlace)"', false)
            ->assertSee('aria-label="Instagram (sin enlace)"', false);
    }

    public function test_footer_shows_the_company_name_and_ruc(): void
    {
        $this->setting('razon_social', 'Imperial Parts Import S.A.C.');
        $this->setting('ruc', '20123456789');

        $this->get('/')
            ->assertSee('Imperial Parts Import S.A.C. · RUC 20123456789');
    }

    public function test_whatsapp_button_is_always_visible_and_links_only_with_a_number(): void
    {
        $this->get('/')->assertSee('floating-whatsapp-button')->assertDontSee('wa.me');

        $this->setting('whatsapp', '+51 987 654 321');

        $this->get('/')
            ->assertSee('https://wa.me/51987654321?text=Hola%2C%20quisiera%20hacer%20una%20consulta', false)
            ->assertDontSee('floating-whatsapp-button');
    }

    public function test_second_whatsapp_button_appears_with_its_number_and_both_are_labeled(): void
    {
        $this->setting('whatsapp', '+51 987 654 321');

        $this->get('/')->assertDontSee('floating-whatsapp-numero');

        $this->setting('whatsapp_2', '+51 912 345 678');

        $this->get('/')
            ->assertSee('https://wa.me/51987654321?text=', false)
            ->assertSee('https://wa.me/51912345678?text=', false)
            ->assertSee('<span class="floating-whatsapp-numero" aria-hidden="true">1</span>', false)
            ->assertSee('<span class="floating-whatsapp-numero" aria-hidden="true">2</span>', false);
    }

    public function test_product_detail_shows_similar_products_without_price(): void
    {
        $this->setting('whatsapp', '51987654321');
        $producto = Producto::factory()->create();
        Producto::factory()->create(['sistema_id' => $producto->sistema_id]);

        $this->get('/catalogo/'.$producto->slug)->assertOk()
            ->assertSee($producto->nombre)
            ->assertSee($producto->codigo)
            ->assertSee('Productos similares')
            ->assertSee(rawurlencode("(código {$producto->codigo})"), false)
            ->assertDontSee('Precio');
    }

    public function test_detail_shows_the_brand_logo_or_its_name(): void
    {
        $con = Producto::factory()->for(Marca::factory()->create(['nombre' => 'Con logo SA', 'logo_path' => 'marcas/x.png']))->create();
        $sin = Producto::factory()->for(Marca::factory()->create(['nombre' => 'Sin logo SA', 'logo_path' => null]))->create();

        $this->get('/catalogo/'.$con->slug)
            ->assertSee('<img src="'.$con->marca->logo_url.'" alt="Con logo SA">', false);
        $this->get('/catalogo/'.$sin->slug)->assertSee('<strong>Sin logo SA</strong>', false);
    }

    public function test_detail_has_a_whatsapp_button_next_to_the_card(): void
    {
        $producto = Producto::factory()->create(['nombre' => 'Cruceta', 'codigo' => 'CRU-1']);

        // Sin número se ve igual y avisa; no enlaza a ningún sitio.
        $this->get('/catalogo/'.$producto->slug)
            ->assertSee('Consultar por WhatsApp')
            ->assertSee('data-aviso="ficha-whatsapp-aviso"', false)
            ->assertDontSee('wa.me');

        $this->setting('whatsapp', '51987654321');
        $enlace = 'https://wa.me/51987654321?text='.rawurlencode('Hola, me interesa el producto Cruceta (código CRU-1)');

        $this->get('/catalogo/'.$producto->slug)
            ->assertSee('class="ficha-whatsapp-link" href="'.$enlace.'"', false)
            ->assertDontSee('data-aviso', false);
    }

    public function test_detail_title_and_description_name_the_product(): void
    {
        $producto = Producto::factory()->create(['nombre' => 'Tensor "HD"', 'codigo' => 'TEN-1']);

        $this->get('/catalogo/'.$producto->slug)
            ->assertSee('<title>Tensor &quot;HD&quot; — Imperial Parts Import SAC</title>', false)
            ->assertSee('<meta name="description" content="Tensor &quot;HD&quot; '.e($producto->marca->nombre).', código TEN-1.', false);
    }

    public function test_unknown_product_returns_404(): void
    {
        $this->get('/catalogo/no-existe')->assertNotFound();
    }

    public function test_login_page_has_remember_me_and_help_email(): void
    {
        $this->get('/login')->assertOk()
            ->assertSee('Bienvenido')
            ->assertSee('name="remember"', false)
            ->assertSee('mailto:contacto@imperialpartsimport.com', false);
    }

    public function test_panel_menu_and_users_page_depend_on_the_role(): void
    {
        $trabajador = User::factory()->create();

        $this->actingAs($trabajador)->get('/admin')->assertOk()
            ->assertSee($trabajador->nombre_completo)
            ->assertDontSee(route('admin.usuarios'));
        $this->get('/admin/usuarios')->assertForbidden();
        $this->get('/admin/perfil')->assertOk()->assertSee($trabajador->dni);
        $this->get('/admin/productos')->assertOk();

        $this->actingAs(User::factory()->administrador()->create())
            ->get('/admin/usuarios')->assertOk()->assertSee(route('admin.usuarios'));
    }

    private function setting(string $clave, string $valor): void
    {
        Setting::where('clave', $clave)->sole()->update(['valor' => $valor]);
    }
}
