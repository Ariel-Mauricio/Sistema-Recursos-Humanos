<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empleado_capacitacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->foreignId('capacitacion_id')->constrained('capacitaciones')->cascadeOnDelete();
            $table->date('fecha_completada')->nullable();
            $table->string('certificado')->nullable();
            $table->timestamps();

            $table->unique(['empleado_id', 'capacitacion_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empleado_capacitacion');
    }
};
