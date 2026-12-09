<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PaginasErrorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        // En producción no se muestra el detalle técnico del error.
        config(['app.debug' => false]);
    }

    public function test_a_missing_public_page_shows_the_spanish_404(): void
    {
        $this->get('/no-existe')
            ->assertNotFound()
            ->assertSee('No encontramos esta página')
            ->assertSee('Ver el catálogo')
            ->assertSee('noindex, nofollow', false)
            ->assertDontSee('Not Found');
    }

    public function test_a_missing_product_shows_the_404(): void
    {
        $this->get('/catalogo/producto-que-no-existe')
            ->assertNotFound()
            ->assertSee('No encontramos esta página');
    }

    public function test_a_missing_admin_page_points_back_to_the_panel(): void
    {
        $this->actingAs(User::factory()->administrador()->create())
            ->get('/admin/no-existe')
            ->assertNotFound()
            ->assertSee('Ir al panel')
            ->assertDontSee('Ver el catálogo');
    }

    public function test_a_trabajador_sees_the_spanish_403(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/usuarios')
            ->assertForbidden()
            ->assertSee('No tienes acceso')
            ->assertSee('Ir al panel');
    }

    public function test_server_errors_are_shown_without_technical_details(): void
    {
        Route::get('/_prueba/500', fn () => throw new \RuntimeException('detalle interno secreto'));

        $this->get('/_prueba/500')
            ->assertStatus(500)
            ->assertSee('Algo salió mal')
            ->assertSee('Reintentar')
            ->assertDontSee('detalle interno secreto');
    }

    /** @return array<string, array{int, string}> */
    public static function codigos(): array
    {
        return [
            'sesión expirada' => [419, 'La sesión expiró'],
            'demasiados intentos' => [429, 'Demasiados intentos'],
            'mantenimiento' => [503, 'Volvemos en unos minutos'],
            'otro 4xx' => [405, 'No pudimos atender la solicitud'],
            'otro 5xx' => [502, 'Algo salió mal'],
        ];
    }

    #[DataProvider('codigos')]
    public function test_each_error_code_has_its_own_spanish_page(int $codigo, string $titulo): void
    {
        Route::get("/_prueba/{$codigo}", fn () => abort($codigo));

        $this->get("/_prueba/{$codigo}")
            ->assertStatus($codigo)
            ->assertSee($titulo)
            ->assertSee((string) $codigo);
    }

    public function test_framework_messages_are_in_spanish(): void
    {
        $this->assertSame('es', app()->getLocale());
        $this->assertSame(
            'El campo correo electrónico es obligatorio.',
            __('validation.required', ['attribute' => __('validation.attributes.email')]),
        );
        $this->assertSame(
            'Demasiados intentos de acceso. Inténtalo de nuevo en 30 segundos.',
            __('auth.throttle', ['seconds' => 30]),
        );
    }
}
