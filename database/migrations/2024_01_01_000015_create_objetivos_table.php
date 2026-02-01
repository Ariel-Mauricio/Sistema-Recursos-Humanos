<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('objetivos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->decimal('meta_cuantitativa', 12, 2)->nullable();
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->decimal('peso_porcentaje', 5, 2)->default(0);
            $table->decimal('avance_actual', 12, 2)->default(0);
            $table->enum('estado', ['activo', 'completado', 'no_completado', 'cancelado'])->default('activo');
            $table->json('resultados_trimestral')->nullable();
            $table->decimal('impacto_bono', 12, 2)->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('empleado_id');
            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('objetivos');
    }
};
