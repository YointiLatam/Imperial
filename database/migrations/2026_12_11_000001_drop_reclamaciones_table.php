<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * Se quitó el Libro de Reclamaciones: se borra su tabla (y sus hojas) donde exista.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('reclamaciones');
    }

    public function down(): void
    {
        // Sin vuelta atrás: la funcionalidad ya no existe.
    }
};
