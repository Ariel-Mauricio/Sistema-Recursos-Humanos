<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('examenes_medicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->enum('tipo', ['ingreso', 'periodico', 'egreso', 'cambio_puesto'])->default('periodico');
            $table->date('fecha_examen');
            $table->enum('resultado', ['apto', 'apto_con_restricciones', 'no_apto'])->default('apto');
            $table->string('medico_responsable')->nullable();
            $table->string('institucion')->nullable();
            $table->text('hallazgos')->nullable();
            $table->text('recomendaciones')->nullable();
            $table->boolean('apto_para_trabajar')->default(true);
            $table->text('restricciones')->nullable();
            $table->string('documento_pdf')->nullable();
            $table->date('siguiente_control')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('empleado_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examenes_medicos');
    }
};
