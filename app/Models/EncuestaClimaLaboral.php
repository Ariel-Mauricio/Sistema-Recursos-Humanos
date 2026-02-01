<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Encuesta de Clima Laboral
 */
class EncuestaClimaLaboral extends Model
{
    use HasFactory;

    protected $table = 'encuestas_clima_laboral';

    protected $fillable = [
        'titulo',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'es_anonima',
        'estado',
        'indicador_clima_esperado',
        'observaciones',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'es_anonima' => 'boolean',
        'indicador_clima_esperado' => 'decimal:2',
    ];

    const ESTADO_ACTIVA = 'activa';
    const ESTADO_CERRADA = 'cerrada';
    const ESTADO_ANALISIS = 'en_analisis';

    public function preguntas()
    {
        return $this->hasMany(PreguntaEncuesta::class, 'encuesta_id');
    }

    public function respuestas()
    {
        return $this->hasMany(RespuestaEncuesta::class, 'encuesta_id');
    }

    public function getIndicadorClimaCalculadoAttribute()
    {
        $respuestas = $this->respuestas()->get();
        if ($respuestas->isEmpty()) {
            return 0;
        }
        return $respuestas->avg('puntuacion');
    }

    public function getTasaRespuestaAttribute()
    {
        $totalEmpleados = Empleado::activos()->count();
        if ($totalEmpleados == 0) {
            return 0;
        }
        $respondieron = $this->respuestas()
            ->distinct('empleado_id')
            ->count('empleado_id');
        return ($respondieron / $totalEmpleados) * 100;
    }
}
