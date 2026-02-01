<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->nullable()->constrained('empleados')->nullOnDelete();
            $table->string('numero_serial')->unique();
            $table->string('descripcion');
            $table->enum('tipo', ['equipo', 'herramienta', 'uniforme', 'otro'])->default('equipo');
            $table->string('marca')->nullable();
            $table->string('modelo')->nullable();
            $table->decimal('valor', 12, 2)->nullable();
            $table->date('fecha_asignacion')->nullable();
            $table->date('fecha_devolucion')->nullable();
            $table->enum('estado', ['asignado', 'disponible', 'dañado', 'extraviado', 'devuelto'])->default('disponible');
            $table->text('observaciones')->nullable();
            $table->string('documento_entrega')->nullable();
            $table->string('documento_devolucion')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('estado');
            $table->index('empleado_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activos');
    }
};
