<?php

namespace App\Http\Requests\Public;

use App\Models\Reclamacion;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarReclamacionRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $limpiar = fn (?string $valor) => $valor === null ? null : trim(preg_replace('/[ \t]+/', ' ', $valor));

        $this->merge([
            'nombres' => $limpiar($this->input('nombres')),
            'apellidos' => $limpiar($this->input('apellidos')),
            'numero_documento' => strtoupper(preg_replace('/\s+/', '', (string) $this->input('numero_documento'))),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'menor_de_edad' => $this->boolean('menor_de_edad'),
            'monto' => filled($this->input('monto')) ? str_replace(',', '.', (string) $this->input('monto')) : null,
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'nombres' => ['required', 'string', 'max:120'],
            'apellidos' => ['required', 'string', 'max:120'],
            'tipo_documento' => ['required', Rule::in(array_keys(Reclamacion::TIPOS_DOCUMENTO))],
            'numero_documento' => ['required', 'string', 'max:20', $this->documentoValido()],
            'domicilio' => ['required', 'string', 'max:255'],
            'telefono' => ['required', 'string', 'max:30', 'regex:/^\+?[\d\s()-]{6,}$/'],
            'email' => ['required', 'email', 'max:255'],
            'menor_de_edad' => ['boolean'],
            'apoderado' => ['nullable', 'required_if:menor_de_edad,true', 'string', 'max:240'],
            'tipo_bien' => ['required', Rule::in(array_keys(Reclamacion::TIPOS_BIEN))],
            'monto' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'descripcion_bien' => ['required', 'string', 'max:1000'],
            'tipo' => ['required', Rule::in(array_keys(Reclamacion::TIPOS))],
            'detalle' => ['required', 'string', 'max:3000'],
            'pedido' => ['required', 'string', 'max:2000'],
            'acepta' => ['accepted'],
            // Campo oculto: solo lo llenan los robots.
            'sitio_web' => ['prohibited'],
        ];
    }

    private function documentoValido(): Closure
    {
        return function (string $campo, mixed $valor, Closure $fallar) {
            $patron = match ($this->input('tipo_documento')) {
                'DNI' => ['/^\d{8}$/', 'El DNI tiene 8 dígitos.'],
                'RUC' => ['/^(10|15|17|20)\d{9}$/', 'El RUC tiene 11 dígitos y empieza en 10, 15, 17 o 20.'],
                default => ['/^[A-Z0-9]{6,12}$/', 'Escribe entre 6 y 12 letras o números, sin espacios.'],
            };

            if (! preg_match($patron[0], (string) $valor)) {
                $fallar($patron[1]);
            }
        };
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'apoderado.required_if' => 'Si eres menor de edad, escribe el nombre de tu padre, madre o apoderado.',
            'telefono.regex' => 'Usa solo números, espacios, guiones y el + del código de país.',
            'acepta.accepted' => 'Debes confirmar que los datos son correctos.',
            'sitio_web.prohibited' => 'No pudimos registrar el reclamo. Inténtalo de nuevo.',
            'monto.numeric' => 'Escribe solo el número, por ejemplo 350.50.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'tipo_documento' => 'tipo de documento',
            'numero_documento' => 'número de documento',
            'domicilio' => 'domicilio',
            'apoderado' => 'padre, madre o apoderado',
            'tipo_bien' => 'producto o servicio',
            'monto' => 'monto reclamado',
            'descripcion_bien' => 'descripción del producto o servicio',
            'tipo' => 'tipo (reclamo o queja)',
            'detalle' => 'detalle',
            'pedido' => 'pedido',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function datos(): array
    {
        $datos = $this->safe()->except(['acepta', 'sitio_web']);
        $datos['apoderado'] = $datos['menor_de_edad'] ? $datos['apoderado'] : null;

        return $datos + ['ip' => $this->ip()];
    }
}
