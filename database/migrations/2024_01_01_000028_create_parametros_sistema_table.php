<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parametros_sistema', function (Blueprint $table) {
            $table->id();
            $table->string('clave')->unique();
            $table->json('valor');
            $table->enum('tipo', ['string', 'number', 'boolean', 'json'])->default('string');
            $table->text('descripcion')->nullable();
            $table->string('modulo')->nullable();
            $table->boolean('editable')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parametros_sistema');
    }
};
