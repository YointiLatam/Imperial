<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\GuardarReclamacionRequest;
use App\Mail\ReclamacionRegistrada;
use App\Models\Reclamacion;
use App\Support\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class LibroReclamacionesController extends Controller
{
    public function create(): View
    {
        return view('public.libro-reclamaciones');
    }

    public function store(GuardarReclamacionRequest $request, SiteSettings $settings): RedirectResponse
    {
        $reclamacion = Reclamacion::registrar($request->datos());

        // El reclamo ya quedó guardado: si el correo falla, no se pierde.
        try {
            $correo = Mail::to($reclamacion->email);
            if ($copia = $settings->get('correo')) {
                $correo->bcc($copia);
            }
            $correo->send(new ReclamacionRegistrada($reclamacion));
        } catch (Throwable $error) {
            Log::error('No se pudo enviar la constancia del reclamo '.$reclamacion->codigo, ['error' => $error->getMessage()]);
        }

        return redirect()->route('reclamaciones.enviada')->with('reclamacion', $reclamacion->id);
    }

    /**
     * Constancia para imprimir. Solo se ve justo después de enviar (el id va
     * en la sesión), para que nadie pueda ver reclamos ajenos cambiando la URL.
     */
    public function enviada(): View|RedirectResponse
    {
        $reclamacion = Reclamacion::find(session('reclamacion'));

        if (! $reclamacion) {
            return redirect()->route('reclamaciones.create');
        }

        session()->keep('reclamacion');

        return view('public.reclamacion-enviada', ['reclamacion' => $reclamacion]);
    }
}
