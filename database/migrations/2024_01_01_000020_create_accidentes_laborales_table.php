<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accidentes_laborales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->date('fecha_accidente');
            $table->timestamp('hora_accidente')->nullable();
            $table->string('lugar');
            $table->text('descripcion');
            $table->enum('tipo_accidente', ['traumatismo', 'quemadura', 'corte', 'fractura', 'otro'])->default('otro');
            $table->string('parte_cuerpo_afectada')->nullable();
            $table->enum('grado_severidad', ['leve', 'moderado', 'grave', 'fatal'])->default('leve');
            $table->boolean('requiere_hospitalizacion')->default(false);
            $table->integer('dias_incapacidad')->nullable();
            $table->text('testigos')->nullable();
            $table->text('acciones_correctivas')->nullable();
            $table->string('reporte_asegurador')->nullable();
            $table->string('numero_radicado')->nullable();
            $table->enum('estado', ['reportado', 'investigado', 'resuelto'])->default('reportado');
            $table->timestamps();
            $table->softDeletes();

            $table->index('empleado_id');
            $table->index('fecha_accidente');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accidentes_laborales');
    }
};
