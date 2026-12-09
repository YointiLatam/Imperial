<?php

namespace Tests\Feature;

use App\Livewire\Admin\Configuracion;
use App\Livewire\Admin\Reclamaciones;
use App\Mail\ReclamacionRegistrada;
use App\Mail\ReclamacionRespondida;
use App\Models\Reclamacion;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class LibroReclamacionesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(SettingSeeder::class);
        Setting::updateOrCreate(['clave' => 'ruc'], ['valor' => '20123456789']);
        Mail::fake();
    }

    /**
     * @return array<string, mixed>
     */
    private function datos(array $cambios = []): array
    {
        return array_merge([
            'nombres' => 'Rosa',
            'apellidos' => 'Quispe Mamani',
            'tipo_documento' => 'DNI',
            'numero_documento' => '45678912',
            'domicilio' => 'Av. Argentina 123, Lima',
            'telefono' => '987 654 321',
            'email' => 'Rosa@Correo.pe',
            'tipo_bien' => 'producto',
            'monto' => '350,50',
            'descripcion_bien' => 'Compresora WABCO',
            'tipo' => 'reclamo',
            'detalle' => 'La compresora llegó con una fuga.',
            'pedido' => 'Cambio del producto.',
            'acepta' => '1',
        ], $cambios);
    }

    public function test_the_form_shows_the_company_data_and_the_legal_notices(): void
    {
        $this->get('/libro-de-reclamaciones')
            ->assertOk()
            ->assertSee('Libro de Reclamaciones')
            ->assertSee('Imperial Parts Import S.A.C.')
            ->assertSee('20123456789')
            ->assertSee('no impide acudir a otras vías de solución de controversias')
            ->assertSee('15 días hábiles')
            ->assertSee('Reclamo')
            ->assertSee('Queja');
    }

    public function test_every_public_page_links_to_the_book(): void
    {
        $this->get('/')->assertSee(route('reclamaciones.create'), false);
        $this->get('/sitemap.xml')->assertSee(route('reclamaciones.create'), false);
    }

    public function test_a_consumer_registers_a_claim_and_receives_a_copy(): void
    {
        $this->post('/libro-de-reclamaciones', $this->datos())
            ->assertRedirect(route('reclamaciones.enviada'));

        $reclamacion = Reclamacion::sole();
        $this->assertSame(now()->year.'-000001', $reclamacion->codigo);
        $this->assertSame('rosa@correo.pe', $reclamacion->email);
        $this->assertSame('350.50', $reclamacion->monto);
        $this->assertNull($reclamacion->apoderado);
        $this->assertFalse($reclamacion->respondida);

        Mail::assertSent(ReclamacionRegistrada::class, fn ($correo) => $correo->hasTo('rosa@correo.pe')
            && $correo->hasBcc('contacto@imperialpartsimport.com'));

        $this->get(route('reclamaciones.enviada'))
            ->assertOk()
            ->assertSee('Registramos tu reclamo')
            ->assertSee($reclamacion->codigo)
            ->assertSee('Rosa Quispe Mamani')
            ->assertSee('S/ 350.50')
            ->assertSee('noindex', false);
    }

    public function test_the_receipt_cannot_be_opened_without_submitting(): void
    {
        Reclamacion::factory()->create();

        $this->get(route('reclamaciones.enviada'))->assertRedirect(route('reclamaciones.create'));
    }

    public function test_sheet_numbers_are_correlative(): void
    {
        $this->post('/libro-de-reclamaciones', $this->datos());
        $this->post('/libro-de-reclamaciones', $this->datos(['tipo' => 'queja']));

        $this->assertSame(
            [now()->year.'-000001', now()->year.'-000002'],
            Reclamacion::orderBy('id')->pluck('codigo')->all(),
        );
    }

    public function test_the_form_is_validated(): void
    {
        $this->from('/libro-de-reclamaciones')
            ->post('/libro-de-reclamaciones', $this->datos([
                'nombres' => '',
                'numero_documento' => '123',
                'email' => 'no-es-correo',
                'menor_de_edad' => '1',
                'apoderado' => '',
                'tipo' => 'otro',
                'acepta' => null,
            ]))
            ->assertRedirect('/libro-de-reclamaciones')
            ->assertSessionHasErrors([
                'nombres', 'email', 'tipo', 'acepta',
                'numero_documento' => 'El DNI tiene 8 dígitos.',
                'apoderado' => 'Si eres menor de edad, escribe el nombre de tu padre, madre o apoderado.',
            ]);

        $this->assertSame(0, Reclamacion::count());
        Mail::assertNothingSent();
    }

    public function test_the_hidden_field_stops_bots(): void
    {
        $this->post('/libro-de-reclamaciones', $this->datos(['sitio_web' => 'http://spam.test']))
            ->assertSessionHasErrors('sitio_web');

        $this->assertSame(0, Reclamacion::count());
    }

    public function test_a_minor_must_give_the_guardian_name(): void
    {
        $this->post('/libro-de-reclamaciones', $this->datos(['menor_de_edad' => '1', 'apoderado' => 'Juan Quispe']))
            ->assertRedirect(route('reclamaciones.enviada'));

        $this->assertSame('Juan Quispe', Reclamacion::sole()->apoderado);
    }

    public function test_the_deadline_counts_fifteen_business_days(): void
    {
        // Lunes 7 de diciembre de 2026 → 15 días hábiles después es el lunes 28.
        $reclamacion = Reclamacion::factory()->create(['created_at' => Carbon::parse('2026-12-07 10:00', 'America/Lima')]);

        $this->assertSame('2026-12-28', $reclamacion->fecha_limite->toDateString());

        // Viernes 11 a las 11:30 p. m. en Lima (ya sábado en UTC): cuenta desde el viernes.
        $deNoche = Reclamacion::factory()->create(['created_at' => Carbon::parse('2026-12-11 23:30', 'America/Lima')]);
        $this->assertSame('2027-01-01', $deNoche->fecha_limite->toDateString());

        Carbon::setTestNow('2026-12-29 09:00');
        $this->assertTrue($reclamacion->fresh()->vencida);
        Carbon::setTestNow();
    }

    public function test_only_the_administrador_sees_the_claims(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/reclamaciones')->assertForbidden();
        Livewire::actingAs(User::factory()->create())->test(Reclamaciones::class)->assertForbidden();

        $admin = User::factory()->administrador()->create();
        Reclamacion::factory()->count(2)->create();
        Reclamacion::factory()->respondida()->create();

        $this->actingAs($admin)->get('/admin/reclamaciones')
            ->assertOk()
            ->assertSee('Libro de Reclamaciones')
            ->assertSee('Pendientes (2)');

        $this->actingAs($admin)->get('/admin')
            ->assertSee('Reclamos sin responder')
            ->assertSee('class="nav-contador"', false);
    }

    public function test_the_administrador_answers_a_claim(): void
    {
        $admin = User::factory()->administrador()->create();
        $reclamacion = Reclamacion::factory()->create(['email' => 'cliente@correo.pe']);

        Livewire::actingAs($admin)->test(Reclamaciones::class)
            ->call('abrir', $reclamacion->id)
            ->assertSee($reclamacion->codigo)
            ->set('respuesta', 'corta')
            ->call('responder')
            ->assertHasErrors('respuesta')
            ->set('respuesta', 'Se cambió la compresora el 10/12/2026.')
            ->call('responder')
            ->assertHasNoErrors()
            ->assertSet('abiertaId', null)
            ->assertSee('Respuesta enviada a cliente@correo.pe');

        $reclamacion->refresh();
        $this->assertTrue($reclamacion->respondida);
        $this->assertTrue($reclamacion->respondidoPor->is($admin));
        Mail::assertSent(ReclamacionRespondida::class, fn ($correo) => $correo->hasTo('cliente@correo.pe'));
    }

    public function test_an_answered_claim_cannot_be_answered_again(): void
    {
        $reclamacion = Reclamacion::factory()->respondida()->create(['respuesta' => 'Respuesta original.']);

        Livewire::actingAs(User::factory()->administrador()->create())->test(Reclamaciones::class)
            ->set('estado', 'todas')
            ->call('abrir', $reclamacion->id)
            ->assertDontSee('Enviar respuesta')
            ->set('respuesta', 'Otra respuesta distinta.')
            ->call('responder');

        $this->assertSame('Respuesta original.', $reclamacion->fresh()->respuesta);
        Mail::assertNothingSent();
    }

    public function test_claims_can_be_searched_and_filtered(): void
    {
        Reclamacion::factory()->create(['nombres' => 'Ana', 'apellidos' => 'Pendiente']);
        Reclamacion::factory()->respondida()->create(['nombres' => 'Luis', 'apellidos' => 'Respondido']);

        Livewire::actingAs(User::factory()->administrador()->create())->test(Reclamaciones::class)
            ->assertSee('Ana Pendiente')->assertDontSee('Luis Respondido')
            ->set('estado', 'respondidas')->assertSee('Luis Respondido')->assertDontSee('Ana Pendiente')
            ->set('estado', 'todas')->set('buscar', 'Luis')->assertSee('Luis Respondido')->assertDontSee('Ana Pendiente');
    }

    public function test_ruc_and_business_name_are_edited_in_configuracion(): void
    {
        Livewire::actingAs(User::factory()->administrador()->create())->test(Configuracion::class)
            ->set('ruc', '123')
            ->call('guardar')
            ->assertHasErrors(['ruc' => 'El RUC tiene 11 dígitos y empieza en 10, 15, 17 o 20.'])
            ->set('ruc', '20 600 123 456')
            ->set('razon_social', 'Imperial Parts Import S.A.C.')
            ->call('guardar')
            ->assertHasNoErrors();

        $this->assertSame('20600123456', Setting::where('clave', 'ruc')->value('valor'));
    }

    public function test_the_emails_render_the_whole_sheet(): void
    {
        $reclamacion = Reclamacion::factory()->create(['nombres' => 'Rosa', 'menor_de_edad' => true, 'apoderado' => 'Juan Quispe']);

        (new ReclamacionRegistrada($reclamacion))
            ->assertSeeInHtml($reclamacion->codigo)
            ->assertSeeInHtml('Hola Rosa')
            ->assertSeeInHtml('Juan Quispe')
            ->assertSeeInHtml('20123456789');

        $reclamacion->responder('Se cambió el producto.', User::factory()->administrador()->create());

        (new ReclamacionRespondida($reclamacion))
            ->assertHasSubject("Respuesta a tu reclamo N.° {$reclamacion->codigo}")
            ->assertSeeInHtml('Se cambió el producto.');
    }
}
