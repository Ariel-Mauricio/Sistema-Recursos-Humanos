<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registros_asistencia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->date('fecha');
            $table->timestamp('hora_entrada')->nullable();
            $table->timestamp('hora_salida')->nullable();
            $table->enum('tipo_jornada', ['completa', 'media', 'nocturna'])->default('completa');
            $table->decimal('horas_laboradas', 5, 2)->nullable();
            $table->integer('minutos_extras')->default(0);
            $table->integer('minutos_falta')->default(0);
            $table->string('motivo_inasistencia')->nullable();
            $table->string('justificacion_documento')->nullable();
            $table->boolean('es_justificada')->default(false);
            $table->boolean('es_festivo')->default(false);
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['empleado_id', 'fecha']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registros_asistencia');
    }
};
