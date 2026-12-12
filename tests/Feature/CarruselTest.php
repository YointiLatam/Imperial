<?php

namespace Tests\Feature;

use App\Livewire\Admin\Carrusel;
use App\Models\CarruselImagen;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CarruselTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
    }

    public function test_only_the_administrator_manages_the_carousel(): void
    {
        $this->get('/admin/carrusel')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin/carrusel')->assertForbidden();

        $this->actingAs(User::factory()->administrador()->create())->get('/admin/carrusel')
            ->assertOk()->assertSeeLivewire(Carrusel::class);
    }

    public function test_an_image_is_uploaded_optimized_and_added_at_the_end(): void
    {
        $this->actingAs(User::factory()->administrador()->create());
        CarruselImagen::factory()->create(['orden' => 4]);

        Livewire::test(Carrusel::class)
            ->set('imagen', UploadedFile::fake()->image('portada.jpg', 2600, 1400))
            ->call('subir')
            ->assertHasNoErrors()
            ->assertSee('Imagen agregada al carrusel.');

        $nueva = CarruselImagen::latest('id')->first();
        $this->assertSame(5, $nueva->orden);
        $this->assertStringEndsWith('.webp', $nueva->imagen_path);
        Storage::disk('public')->assertExists($nueva->imagen_path);
        $this->assertSame(1920, getimagesizefromstring(Storage::disk('public')->get($nueva->imagen_path))[0]);
    }

    public function test_only_images_are_accepted(): void
    {
        $this->actingAs(User::factory()->administrador()->create());

        Livewire::test(Carrusel::class)
            ->set('imagen', UploadedFile::fake()->create('lista.pdf', 100, 'application/pdf'))
            ->call('subir')
            ->assertHasErrors('imagen');

        $this->assertSame(0, CarruselImagen::count());
    }

    public function test_images_can_be_reordered(): void
    {
        $this->actingAs(User::factory()->administrador()->create());
        [$a, $b, $c] = collect([1, 2, 3])->map(fn ($orden) => CarruselImagen::factory()->create(['orden' => $orden]));

        Livewire::test(Carrusel::class)->call('mover', $c->id, -1);
        $this->assertSame([$a->id, $c->id, $b->id], CarruselImagen::enOrden()->pluck('id')->all());

        // La primera no puede ir más atrás.
        Livewire::test(Carrusel::class)->call('mover', $a->id, -1);
        $this->assertSame([$a->id, $c->id, $b->id], CarruselImagen::enOrden()->pluck('id')->all());
    }

    public function test_deleting_an_image_removes_its_file(): void
    {
        $this->actingAs(User::factory()->administrador()->create());
        Storage::disk('public')->put('carrusel/foto.webp', 'x');
        $imagen = CarruselImagen::factory()->create(['imagen_path' => 'carrusel/foto.webp']);

        Livewire::test(Carrusel::class)
            ->call('confirmarEliminacion', $imagen->id)
            ->call('eliminar');

        $this->assertModelMissing($imagen);
        Storage::disk('public')->assertMissing('carrusel/foto.webp');
    }

    public function test_the_landing_shows_the_carousel_in_order_and_loads_only_the_first_photo(): void
    {
        CarruselImagen::factory()->create(['imagen_path' => 'carrusel/segunda.webp', 'orden' => 2]);
        CarruselImagen::factory()->create(['imagen_path' => 'carrusel/primera.webp', 'orden' => 1]);

        $this->get('/')->assertOk()
            ->assertSeeInOrder(['carrusel/primera.webp', 'carrusel/segunda.webp'])
            ->assertSee('src="'.Storage::disk('public')->url('carrusel/primera.webp').'"', false)
            ->assertSee('data-src="'.Storage::disk('public')->url('carrusel/segunda.webp').'"', false)
            ->assertSee('Mostrar imagen 2')
            ->assertSee('Imagen siguiente')
            ->assertDontSee('hero-pausa', false)
            ->assertDontSee('hero-kicker', false)
            ->assertDontSee('hero-secundario', false);
    }

    public function test_without_images_the_landing_keeps_the_hero_without_carousel(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('tu flota en ruta.')
            ->assertDontSee('hero-carrusel', false)
            ->assertDontSee('Imagen siguiente');
    }

    public function test_the_3d_truck_and_the_complaints_book_are_gone(): void
    {
        $this->get('/')->assertOk()
            ->assertDontSee('truck-stage', false)
            ->assertDontSee('license.txt', false)
            ->assertDontSee('Libro de Reclamaciones');

        $this->get('/libro-de-reclamaciones')->assertNotFound();
        $this->assertFalse(Schema::hasTable('reclamaciones'));

        $admin = User::factory()->administrador()->create();
        $this->actingAs($admin)->get('/admin')->assertOk()
            ->assertDontSee('Reclamaciones')
            ->assertSee(route('admin.carrusel'));
    }
}
