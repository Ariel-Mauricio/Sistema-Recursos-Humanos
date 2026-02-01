<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('respuestas_encuesta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encuesta_id')->constrained('encuestas_clima_laboral')->cascadeOnDelete();
            $table->foreignId('pregunta_id')->constrained('preguntas_encuesta')->cascadeOnDelete();
            $table->foreignId('empleado_id')->nullable()->constrained('empleados')->nullOnDelete();
            $table->text('respuesta_texto')->nullable();
            $table->decimal('puntuacion', 3, 1)->nullable();
            $table->timestamp('fecha_respuesta')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();

            $table->index('encuesta_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('respuestas_encuesta');
    }
};
