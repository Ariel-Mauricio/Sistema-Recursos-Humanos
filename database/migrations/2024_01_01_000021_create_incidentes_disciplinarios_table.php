<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incidentes_disciplinarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->string('tipo_falta');
            $table->enum('gravedad', ['leve', 'moderada', 'grave'])->default('leve');
            $table->text('descripcion');
            $table->date('fecha_incidente');
            $table->date('fecha_reporte');
            $table->text('testigos')->nullable();
            $table->text('medidas_disciplinarias')->nullable();
            $table->enum('sanciones_aplicadas', ['llamado_verbal', 'llamado_escrito', 'suspension', 'desvinculacion', 'ninguna'])->default('ninguna');
            $table->boolean('apelacion_presentada')->default(false);
            $table->enum('resultado_apelacion', ['aprobada', 'rechazada', 'pendiente', 'na'])->default('na');
            $table->enum('estado', ['activo', 'resueltо', 'apelando'])->default('activo');
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('empleado_id');
            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidentes_disciplinarios');
    }
};
