<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

/**
 * Contacto y redes del sitio (tabla settings). Solo el administrador.
 */
class Configuracion extends Component
{
    // Dominios aceptados para cada red (también sus subdominios, como m.facebook.com).
    private const DOMINIOS = [
        'facebook' => ['facebook.com', 'fb.com', 'fb.me'],
        'tiktok' => ['tiktok.com'],
        'instagram' => ['instagram.com'],
    ];

    private const REDES = ['facebook' => 'Facebook', 'tiktok' => 'TikTok', 'instagram' => 'Instagram'];

    public string $razon_social = '';

    public string $ruc = '';

    public string $whatsapp = '';

    public string $whatsapp_2 = '';

    public string $telefono = '';

    public string $correo = '';

    public string $direccion = '';

    public string $facebook = '';

    public string $tiktok = '';

    public string $instagram = '';

    public bool $guardado = false;

    // Se ejecuta en cada petición de Livewire, no solo al cargar la página.
    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrador(), 403);
    }

    public function mount(): void
    {
        $this->cargar();
    }

    public function guardar(): void
    {
        $this->guardado = false;

        foreach (Setting::CLAVES as $clave) {
            $this->{$clave} = trim($this->{$clave});
        }

        $this->correo = mb_strtolower($this->correo);
        $this->ruc = preg_replace('/\s+/', '', $this->ruc);
        $this->whatsapp = $this->normalizarWhatsapp($this->whatsapp);
        $this->whatsapp_2 = $this->normalizarWhatsapp($this->whatsapp_2);

        foreach (array_keys(self::DOMINIOS) as $red) {
            $this->{$red} = $this->normalizarEnlace($this->{$red});
        }

        $datos = $this->validate($this->reglas(), $this->mensajes());

        DB::transaction(function () use ($datos) {
            foreach (Setting::CLAVES as $clave) {
                // save() dispara el evento que limpia la caché de SiteSettings.
                Setting::updateOrCreate(['clave' => $clave], ['valor' => filled($datos[$clave]) ? $datos[$clave] : null]);
            }
        });

        $this->cargar();
        $this->guardado = true;
    }

    public function cancelar(): void
    {
        $this->cargar();
    }

    public function render(): View
    {
        return view('livewire.admin.configuracion');
    }

    private function cargar(): void
    {
        $valores = Setting::pluck('valor', 'clave');

        foreach (Setting::CLAVES as $clave) {
            $this->{$clave} = (string) ($valores[$clave] ?? '');
        }

        $this->guardado = false;
        $this->resetValidation();
    }

    // Un celular peruano de 9 dígitos se guarda con el código de país (wa.me lo necesita).
    private function normalizarWhatsapp(string $numero): string
    {
        $digitos = preg_replace('/\D/', '', $numero);

        if (strlen($digitos) === 9 && str_starts_with($digitos, '9') && ! str_starts_with($numero, '+')) {
            return '+51 '.substr($digitos, 0, 3).' '.substr($digitos, 3, 3).' '.substr($digitos, 6);
        }

        return $numero;
    }

    // "facebook.com/imperial" se guarda como "https://facebook.com/imperial".
    private function normalizarEnlace(string $enlace): string
    {
        if ($enlace === '' || preg_match('#^[a-z][a-z0-9+.-]*://#i', $enlace)) {
            return $enlace;
        }

        return 'https://'.ltrim($enlace, '/');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function reglas(): array
    {
        $reglas = [
            'razon_social' => ['nullable', 'string', 'max:150'],
            // RUC peruano: 11 dígitos; empieza en 10 (persona natural) o 20 (empresa), entre otros.
            'ruc' => ['nullable', 'regex:/^(10|15|17|20)\d{9}$/'],
            'whatsapp' => $this->reglaWhatsapp(),
            'whatsapp_2' => $this->reglaWhatsapp(),
            'telefono' => ['nullable', 'string', 'max:30', 'regex:/^\+?[\d\s()-]+$/'],
            'correo' => ['nullable', 'email', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
        ];

        foreach (self::DOMINIOS as $red => $dominios) {
            $reglas[$red] = ['nullable', 'string', 'max:255', 'url:http,https', $this->dominioDeRed($red, $dominios)];
        }

        return $reglas;
    }

    /**
     * @return array<int, mixed>
     */
    private function reglaWhatsapp(): array
    {
        return ['nullable', 'string', 'max:30', 'regex:/^\+?[\d\s()-]+$/', function (string $campo, mixed $valor, Closure $fallar) {
            $digitos = strlen(preg_replace('/\D/', '', $valor));

            if ($digitos < 10 || $digitos > 15) {
                $fallar('Escribe el número con el código de país, por ejemplo +51 987 654 321.');
            }
        }];
    }

    /**
     * @param  array<int, string>  $dominios
     */
    private function dominioDeRed(string $red, array $dominios): Closure
    {
        return function (string $campo, mixed $valor, Closure $fallar) use ($red, $dominios) {
            $host = Str::lower((string) parse_url($valor, PHP_URL_HOST));

            foreach ($dominios as $dominio) {
                if ($host === $dominio || str_ends_with($host, ".{$dominio}")) {
                    return;
                }
            }

            $fallar('Debe ser un enlace de '.self::REDES[$red].", por ejemplo https://{$dominios[0]}/imperial.");
        };
    }

    /**
     * @return array<string, string>
     */
    private function mensajes(): array
    {
        return [
            'razon_social.max' => 'Máximo 150 caracteres.',
            'ruc.regex' => 'El RUC tiene 11 dígitos y empieza en 10, 15, 17 o 20.',
            'whatsapp.max' => 'Máximo 30 caracteres.',
            'whatsapp.regex' => 'Usa solo números, espacios, guiones y el + del código de país.',
            'whatsapp_2.max' => 'Máximo 30 caracteres.',
            'whatsapp_2.regex' => 'Usa solo números, espacios, guiones y el + del código de país.',
            'telefono.max' => 'Máximo 30 caracteres.',
            'telefono.regex' => 'Usa solo números, espacios, guiones, paréntesis y el +.',
            'correo.email' => 'Ingresa un correo válido, por ejemplo contacto@imperial.com.',
            'correo.max' => 'El correo es demasiado largo.',
            'direccion.max' => 'Máximo 255 caracteres.',
            '*.url' => 'Ingresa un enlace válido, por ejemplo https://facebook.com/imperial.',
            'facebook.max' => 'El enlace es demasiado largo.',
            'tiktok.max' => 'El enlace es demasiado largo.',
            'instagram.max' => 'El enlace es demasiado largo.',
        ];
    }
}
