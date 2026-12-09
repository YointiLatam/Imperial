<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Libro de Reclamaciones virtual (Código de Protección y Defensa del
 * Consumidor, Ley 29571, y su reglamento D.S. 011-2011-PCM).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reclamaciones', function (Blueprint $table) {
            $table->id();
            // Correlativo por año: 2026-000001.
            $table->unsignedSmallInteger('anio');
            $table->unsignedInteger('numero');
            $table->string('codigo', 20)->unique();

            // 1. Consumidor reclamante.
            $table->string('nombres', 120);
            $table->string('apellidos', 120);
            $table->string('tipo_documento', 20);
            $table->string('numero_documento', 20);
            $table->string('domicilio', 255);
            $table->string('telefono', 30);
            $table->string('email', 255);
            $table->boolean('menor_de_edad')->default(false);
            $table->string('apoderado', 240)->nullable();

            // 2. Bien contratado.
            $table->string('tipo_bien', 20);
            $table->decimal('monto', 12, 2)->nullable();
            $table->text('descripcion_bien');

            // 3. Detalle.
            $table->string('tipo', 20);
            $table->text('detalle');
            $table->text('pedido');

            // 4. Respuesta del proveedor.
            $table->text('respuesta')->nullable();
            $table->timestamp('respondido_at')->nullable();
            $table->foreignId('respondido_por')->nullable()->constrained('users')->nullOnDelete();

            $table->string('ip', 45)->nullable();
            $table->timestamps();

            $table->unique(['anio', 'numero']);
            $table->index('respondido_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reclamaciones');
    }
};
