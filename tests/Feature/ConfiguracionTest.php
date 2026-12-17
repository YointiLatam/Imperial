<?php

namespace Tests\Feature;

use App\Livewire\Admin\Configuracion;
use App\Models\Producto;
use App\Models\Setting;
use App\Models\User;
use App\Support\SiteSettings;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class ConfiguracionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(SettingSeeder::class);
        $this->admin = User::factory()->administrador()->create();
    }

    public function test_only_an_administrador_can_see_and_use_the_screen(): void
    {
        $this->actingAs($this->admin)->get('/admin/configuracion')->assertOk()
            ->assertSeeLivewire(Configuracion::class)
            ->assertSee('Configuración');

        $trabajador = User::factory()->create();
        $this->actingAs($trabajador)->get('/admin/configuracion')->assertForbidden();
        Livewire::actingAs($trabajador)->test(Configuracion::class)->assertForbidden();

        auth()->logout();
        $this->get('/admin/configuracion')->assertRedirect('/login');
    }

    public function test_the_menu_link_is_only_shown_to_the_administrador(): void
    {
        $this->actingAs($this->admin)->get('/admin')->assertSee('href="'.route('admin.configuracion').'"', false);
        $this->actingAs(User::factory()->create())->get('/admin')->assertDontSee(route('admin.configuracion'));
    }

    public function test_the_form_loads_the_current_values(): void
    {
        Livewire::actingAs($this->admin)->test(Configuracion::class)
            ->assertSet('telefono', '+51 987 654 321')
            ->assertSet('correo', 'contacto@imperialpartsimport.com')
            ->assertSet('direccion', 'Lima, Perú')
            ->assertSet('whatsapp', '');
    }

    public function test_saving_updates_the_settings_and_the_public_site(): void
    {
        $settings = app(SiteSettings::class);
        $settings->all(); // Deja la caché llena para comprobar que se limpia.

        $this->formulario()->call('guardar')
            ->assertHasNoErrors()
            ->assertSee('Cambios guardados.');

        $this->assertSame('+51 999 888 777', $settings->get('whatsapp'));
        $this->assertSame('ventas@imperial.test', $settings->get('correo'));
        $this->assertSame('https://facebook.com/imperial', $settings->get('facebook'));
        $this->assertSame('https://www.tiktok.com/@imperial', $settings->get('tiktok'));
        $this->assertSame('https://instagram.com/imperial', $settings->get('instagram'));

        $this->get('/')->assertOk()
            ->assertSee('https://wa.me/51999888777', false)
            ->assertSee('ventas@imperial.test')
            ->assertSee('https://facebook.com/imperial', false);

        $producto = Producto::factory()->create();
        $this->get(route('catalogo.producto', $producto->slug))->assertSee('https://wa.me/51999888777', false);
    }

    public function test_empty_fields_are_saved_as_null_and_hidden(): void
    {
        $this->formulario()->set('telefono', '  ')->set('direccion', '')->set('facebook', '')
            ->call('guardar')->assertHasNoErrors();

        $this->assertNull(Setting::where('clave', 'telefono')->value('valor'));
        $this->assertNull(Setting::where('clave', 'direccion')->value('valor'));
        $this->assertNull(app(SiteSettings::class)->get('facebook'));
        $this->get('/')->assertDontSee('Teléfono:');
    }

    public function test_a_peruvian_mobile_gets_the_country_code(): void
    {
        $this->formulario()->set('whatsapp', '987654321')->call('guardar')->assertHasNoErrors();
        $this->assertSame('+51 987 654 321', app(SiteSettings::class)->get('whatsapp'));

        $this->formulario()->set('whatsapp', '+34 612 345 678')->call('guardar')->assertHasNoErrors();
        $this->assertSame('+34 612 345 678', app(SiteSettings::class)->get('whatsapp'));

        $this->formulario()->set('whatsapp_2', '912345678')->call('guardar')->assertHasNoErrors();
        $this->assertSame('+51 912 345 678', app(SiteSettings::class)->get('whatsapp_2'));
    }

    public function test_invalid_values_are_rejected_without_saving(): void
    {
        $casos = [
            'whatsapp' => ['12345', 'abc 987', '1234567890123456'],
            'whatsapp_2' => ['12345', 'abc 987'],
            'telefono' => ['llamar al 999'],
            'correo' => ['no-es-correo'],
            'facebook' => ['https://instagram.com/imperial', 'https://notfacebook.com/x', 'javascript:alert(1)'],
            'tiktok' => ['https://facebook.com/imperial'],
            'instagram' => ['ftp://instagram.com/imperial'],
            'direccion' => [str_repeat('a', 256)],
        ];

        foreach ($casos as $campo => $valores) {
            foreach ($valores as $valor) {
                $this->formulario()->set($campo, $valor)->call('guardar')->assertHasErrors($campo);
            }
        }

        $this->assertNull(app(SiteSettings::class)->get('whatsapp'));
        $this->assertSame('+51 987 654 321', app(SiteSettings::class)->get('telefono'));
    }

    public function test_links_without_scheme_and_subdomains_are_accepted(): void
    {
        $this->formulario()
            ->set('facebook', 'm.facebook.com/imperial')
            ->set('instagram', 'www.instagram.com/imperial')
            ->call('guardar')->assertHasNoErrors();

        $this->assertSame('https://m.facebook.com/imperial', app(SiteSettings::class)->get('facebook'));
        $this->assertSame('https://www.instagram.com/imperial', app(SiteSettings::class)->get('instagram'));
    }

    public function test_missing_keys_are_created_on_save(): void
    {
        Setting::where('clave', 'tiktok')->delete();

        $this->formulario()->call('guardar')->assertHasNoErrors();

        $this->assertSame(count(Setting::CLAVES), Setting::count());
        $this->assertSame('https://www.tiktok.com/@imperial', app(SiteSettings::class)->get('tiktok'));
    }

    public function test_cancel_discards_unsaved_changes(): void
    {
        Livewire::actingAs($this->admin)->test(Configuracion::class)
            ->set('telefono', '000')
            ->call('cancelar')
            ->assertSet('telefono', '+51 987 654 321');

        $this->assertSame('+51 987 654 321', app(SiteSettings::class)->get('telefono'));
    }

    private function formulario(): Testable
    {
        return Livewire::actingAs($this->admin)->test(Configuracion::class)
            ->set('whatsapp', '999 888 777')
            ->set('telefono', '+51 (1) 234-5678')
            ->set('correo', ' Ventas@Imperial.test ')
            ->set('direccion', 'Av. Argentina 123, Lima')
            ->set('facebook', 'https://facebook.com/imperial')
            ->set('tiktok', 'https://www.tiktok.com/@imperial')
            ->set('instagram', 'instagram.com/imperial');
    }
}
