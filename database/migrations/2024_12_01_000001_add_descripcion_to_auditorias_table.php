<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('auditorias', function (Blueprint $table) {
            if (!Schema::hasColumn('auditorias', 'descripcion')) {
                $table->text('descripcion')->nullable()->after('tabla_afectada');
            }
            if (!Schema::hasColumn('auditorias', 'ip')) {
                $table->string('ip')->nullable()->after('descripcion');
            }
        });
    }

    public function down(): void
    {
        Schema::table('auditorias', function (Blueprint $table) {
            $table->dropColumn(['descripcion', 'ip']);
        });
    }
};
