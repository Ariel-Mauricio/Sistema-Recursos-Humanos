<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluaciones_desempenio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->foreignId('evaluador_id')->constrained('users')->cascadeOnDelete();
            $table->date('periodo_inicio');
            $table->date('periodo_fin');
            $table->decimal('calificacion_general', 3, 1)->nullable();
            $table->decimal('puntaje_competencias', 3, 1)->nullable();
            $table->decimal('puntaje_objetivos', 3, 1)->nullable();
            $table->decimal('puntaje_comportamiento', 3, 1)->nullable();
            $table->text('fortalezas')->nullable();
            $table->text('areas_mejora')->nullable();
            $table->text('comentarios')->nullable();
            $table->timestamp('fecha_evaluacion')->nullable();
            $table->enum('estado', ['borrador', 'completada', 'compartida_con_empleado'])->default('borrador');
            $table->timestamps();
            $table->softDeletes();

            $table->index('empleado_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluaciones_desempenio');
    }
};
