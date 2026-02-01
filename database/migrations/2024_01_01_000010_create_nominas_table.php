<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nominas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->integer('periodo_mes');
            $table->integer('periodo_anio');
            $table->decimal('sueldo_base', 12, 2);
            $table->decimal('horas_extra_valor', 12, 2)->default(0);
            $table->decimal('bonos', 12, 2)->default(0);
            $table->decimal('descuentos', 12, 2)->default(0);
            $table->decimal('impuesto_renta', 12, 2)->default(0);
            $table->decimal('aporte_pensional', 12, 2)->default(0);
            $table->decimal('aporte_salud', 12, 2)->default(0);
            $table->decimal('otros_descuentos', 12, 2)->default(0);
            $table->decimal('total_descuentos', 12, 2)->default(0);
            $table->decimal('sueldo_neto', 12, 2)->default(0);
            $table->enum('estado', ['borrador', 'generada', 'aprobada', 'pagada'])->default('borrador');
            $table->timestamp('generada_en')->nullable();
            $table->timestamp('aprobada_en')->nullable();
            $table->foreignId('aprobada_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('pagada_en')->nullable();
            $table->string('documento_pdf')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['empleado_id', 'periodo_mes', 'periodo_anio']);
            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nominas');
    }
};
