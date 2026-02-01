<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Respuesta de Encuesta
 */
class RespuestaEncuesta extends Model
{
    use HasFactory;

    protected $table = 'respuestas_encuesta';

    protected $fillable = [
        'encuesta_id',
        'pregunta_id',
        'empleado_id',
        'respuesta_texto',
        'puntuacion',
        'fecha_respuesta',
        'ip_address',
    ];

    protected $casts = [
        'fecha_respuesta' => 'datetime',
        'puntuacion' => 'decimal:2',
    ];

    public function encuesta()
    {
        return $this->belongsTo(EncuestaClimaLaboral::class, 'encuesta_id');
    }

    public function pregunta()
    {
        return $this->belongsTo(PreguntaEncuesta::class, 'pregunta_id');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }
}
