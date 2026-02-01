<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('capacitaciones', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->string('instructor')->nullable();
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->integer('duracion_horas')->default(0);
            $table->string('tipo')->nullable();
            $table->string('area_conocimiento')->nullable();
            $table->boolean('obligatoria')->default(false);
            $table->boolean('certificado_generado')->default(false);
            $table->decimal('costo', 12, 2)->nullable();
            $table->string('proveedor')->nullable();
            $table->enum('estado', ['activa', 'completada', 'cancelada'])->default('activa');
            $table->timestamps();
            $table->softDeletes();

            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('capacitaciones');
    }
};
