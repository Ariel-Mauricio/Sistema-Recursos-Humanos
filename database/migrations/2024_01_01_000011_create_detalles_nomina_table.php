<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalles_nomina', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nomina_id')->constrained('nominas')->cascadeOnDelete();
            $table->string('concepto');
            $table->enum('tipo', ['devengado', 'descuento', 'retencion'])->default('devengado');
            $table->decimal('cantidad', 10, 2)->nullable();
            $table->decimal('valor_unitario', 12, 2)->nullable();
            $table->decimal('valor_total', 12, 2);
            $table->string('descripcion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalles_nomina');
    }
};
