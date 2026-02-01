<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->enum('tipo', ['contrato', 'certificado', 'evaluacion', 'capacitacion', 'examen_medico', 'otro'])->default('otro');
            $table->string('numero_documento')->nullable();
            $table->date('fecha_documento')->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->enum('estado', ['vigente', 'vencido', 'pendiente'])->default('pendiente');
            $table->string('archivo')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('empleado_id');
            $table->index('tipo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
