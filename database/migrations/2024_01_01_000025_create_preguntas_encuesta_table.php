<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preguntas_encuesta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encuesta_id')->constrained('encuestas_clima_laboral')->cascadeOnDelete();
            $table->text('pregunta');
            $table->enum('tipo_respuesta', ['escala', 'si_no', 'multiple', 'abierta'])->default('escala');
            $table->integer('orden')->default(1);
            $table->boolean('es_obligatoria')->default(true);
            $table->json('opciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preguntas_encuesta');
    }
};
