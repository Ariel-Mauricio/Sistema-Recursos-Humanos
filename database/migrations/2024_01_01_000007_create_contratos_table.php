<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contratos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->foreignId('tipo_contrato_id')->constrained('tipos_contrato')->cascadeOnDelete();
            $table->string('numero_contrato')->unique();
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->decimal('salario', 12, 2);
            $table->boolean('es_vigente')->default(true);
            $table->string('documento_pdf')->nullable();
            $table->integer('version')->default(1);
            $table->string('motivo_cambio')->nullable();
            $table->foreignId('aprobado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('fecha_aprobacion')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('empleado_id');
            $table->index('es_vigente');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contratos');
    }
};
