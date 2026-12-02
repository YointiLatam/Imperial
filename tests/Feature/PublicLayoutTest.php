<?php

namespace Tests\Feature;

use App\Models\Setting;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(SettingSeeder::class);
    }

    public function test_home_has_the_sections_the_menu_points_to(): void
    {
        $response = $this->get('/')->assertOk();

        foreach (['inicio', 'catalogo', 'marcas', 'nosotros', 'contacto'] as $id) {
            $response->assertSee('href="#'.$id.'"', false)->assertSee('id="'.$id.'"', false);
        }

        $response->assertSee('href="'.url('/login').'"', false);
    }

    public function test_footer_shows_contact_data(): void
    {
        $this->get('/')
            ->assertSee('Hablemos')
            ->assertSee('+51 987 654 321')
            ->assertSee('contacto@imperialpartsimport.com')
            ->assertSee('Lima, Perú');
    }

    public function test_social_networks_without_link_are_hidden(): void
    {
        $this->setting('facebook', 'https://facebook.com/ejemplo');

        $this->get('/')
            ->assertSee('aria-label="Facebook"', false)
            ->assertDontSee('aria-label="TikTok"', false)
            ->assertDontSee('aria-label="Instagram"', false);
    }

    public function test_whatsapp_button_only_appears_with_a_number(): void
    {
        $this->get('/')->assertDontSee('wa.me');

        $this->setting('whatsapp', '51987654321');

        $this->get('/')->assertSee('https://wa.me/51987654321?text=Hola%2C%20quisiera%20hacer%20una%20consulta', false);
    }

    private function setting(string $clave, string $valor): void
    {
        Setting::where('clave', $clave)->sole()->update(['valor' => $valor]);
    }
}
