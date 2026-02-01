<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial_laboral', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->enum('tipo_evento', ['ingreso', 'cambio_cargo', 'cambio_departamento', 'cambio_salario', 'promocion', 'suspension', 'reintegro', 'desvinculacion', 'contrato_firmado', 'evaluacion'])->default('ingreso');
            $table->timestamp('fecha_evento');
            $table->text('descripcion')->nullable();
            $table->json('datos_anteriores')->nullable();
            $table->json('datos_nuevos')->nullable();
            $table->foreignId('usuario_registrador')->nullable()->constrained('users')->nullOnDelete();
            $table->text('justificacion')->nullable();
            $table->timestamps();

            $table->index('empleado_id');
            $table->index('fecha_evento');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_laboral');
    }
};
