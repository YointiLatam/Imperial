<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // El código solo debe ser único entre los productos activos: el de uno eliminado se puede reutilizar.
        // `codigo_activo` queda en NULL al eliminar y los NULL no chocan en un índice único.
        Schema::table('productos', function (Blueprint $table) {
            $table->dropUnique(['codigo']);
            $table->index('codigo');
            $table->string('codigo_activo', 50)->nullable()->virtualAs('case when deleted_at is null then codigo end');
        });

        Schema::table('productos', function (Blueprint $table) {
            $table->unique('codigo_activo');
        });
    }

    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropUnique(['codigo_activo']);
        });

        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn('codigo_activo');
            $table->dropIndex(['codigo']);
            $table->unique('codigo');
        });
    }
};
