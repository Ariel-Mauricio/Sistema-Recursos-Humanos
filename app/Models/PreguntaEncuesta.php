<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Pregunta de Encuesta
 */
class PreguntaEncuesta extends Model
{
    use HasFactory;

    protected $table = 'preguntas_encuesta';

    protected $fillable = [
        'encuesta_id',
        'pregunta',
        'tipo_respuesta', // escala, si_no, multiple
        'orden',
        'es_obligatoria',
        'opciones',
    ];

    protected $casts = [
        'es_obligatoria' => 'boolean',
        'opciones' => 'json',
    ];

    public function encuesta()
    {
        return $this->belongsTo(EncuestaClimaLaboral::class, 'encuesta_id');
    }

    public function respuestas()
    {
        return $this->hasMany(RespuestaEncuesta::class, 'pregunta_id');
    }
}
