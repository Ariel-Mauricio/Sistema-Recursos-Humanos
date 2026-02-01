<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empleados', function (Blueprint $table) {
            $table->id();
            $table->string('cedula')->unique();
            $table->string('nombre');
            $table->string('apellido');
            $table->string('email')->unique();
            $table->string('telefono')->nullable();
            $table->string('celular')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->enum('genero', ['M', 'F', 'Otro'])->nullable();
            $table->string('estado_civil')->nullable();
            $table->text('direccion')->nullable();
            $table->string('ciudad')->nullable();
            $table->string('departamento')->nullable();
            $table->string('pais')->default('Colombia');
            $table->string('foto')->nullable();
            $table->enum('estado', ['activo', 'suspendido', 'desvinculado', 'licencia'])->default('activo');
            $table->date('fecha_ingreso');
            $table->foreignId('departamento_id')->constrained('departamentos')->cascadeOnDelete();
            $table->foreignId('cargo_id')->constrained('cargos')->cascadeOnDelete();
            $table->foreignId('supervisor_id')->nullable()->constrained('empleados')->nullOnDelete();
            $table->foreignId('tipo_contrato_id')->constrained('tipos_contrato')->cascadeOnDelete();
            $table->decimal('salario_base', 12, 2);
            $table->string('banco')->nullable();
            $table->string('numero_cuenta')->nullable();
            $table->string('afiliacion_seguridad_social')->nullable();
            $table->string('afiliacion_pensional')->nullable();
            $table->string('numero_afiliacion')->nullable();
            $table->string('rh')->nullable();
            $table->text('alergias')->nullable();
            $table->string('contacto_emergencia')->nullable();
            $table->string('telefono_emergencia')->nullable();
            $table->timestamp('datos_personales_actualizados')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('estado');
            $table->index('departamento_id');
            $table->index('cargo_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
