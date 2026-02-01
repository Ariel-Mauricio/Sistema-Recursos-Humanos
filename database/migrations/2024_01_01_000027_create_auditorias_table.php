<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auditorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('modelo');
            $table->unsignedBigInteger('id_registro');
            $table->enum('accion', ['create', 'update', 'delete', 'restore'])->default('update');
            $table->json('datos_anteriores')->nullable();
            $table->json('datos_nuevos')->nullable();
            $table->string('tabla_afectada');
            $table->timestamp('fecha_accion')->useCurrent();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();

            $table->index(['modelo', 'id_registro']);
            $table->index('usuario_id');
            $table->index('fecha_accion');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditorias');
    }
};
