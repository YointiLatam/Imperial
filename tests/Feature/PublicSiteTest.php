<?php

namespace Tests\Feature;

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
                'Repuestos que mantienen tu flota en ruta.', 'Encuentra tu repuesto', 'Novedades para tu flota',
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

    public function test_whatsapp_button_is_always_visible_and_links_only_with_a_number(): void
    {
        $this->get('/')->assertSee('floating-whatsapp-button')->assertDontSee('wa.me');

        $this->setting('whatsapp', '+51 987 654 321');

        $this->get('/')
            ->assertSee('https://wa.me/51987654321?text=Hola%2C%20quisiera%20hacer%20una%20consulta', false)
            ->assertDontSee('floating-whatsapp-button');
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
