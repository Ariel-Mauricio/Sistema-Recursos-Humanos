<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Evaluación de Desempeño
 */
class EvaluacionDesempenio extends Model
{
    use HasFactory;

    protected $table = 'evaluaciones_desempenio';

    protected $fillable = [
        'empleado_id',
        'evaluador_id',
        'periodo_inicio',
        'periodo_fin',
        'calificacion_general',
        'puntaje_competencias',
        'puntaje_objetivos',
        'puntaje_comportamiento',
        'fortalezas',
        'areas_mejora',
        'comentarios',
        'fecha_evaluacion',
        'estado',
    ];

    protected $casts = [
        'periodo_inicio' => 'date',
        'periodo_fin' => 'date',
        'calificacion_general' => 'decimal:2',
        'puntaje_competencias' => 'decimal:2',
        'puntaje_objetivos' => 'decimal:2',
        'puntaje_comportamiento' => 'decimal:2',
        'fecha_evaluacion' => 'datetime',
    ];

    const ESTADO_BORRADOR = 'borrador';
    const ESTADO_COMPLETADA = 'completada';
    const ESTADO_COMPARTIDA = 'compartida_con_empleado';

    const CALIFICACION_EXCELENTE = 5;
    const CALIFICACION_MUY_BUENA = 4;
    const CALIFICACION_BUENA = 3;
    const CALIFICACION_NECESITA_MEJORA = 2;
    const CALIFICACION_DEFICIENTE = 1;

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function evaluador()
    {
        return $this->belongsTo(User::class, 'evaluador_id');
    }

    public function getCalificacionTextoAttribute()
    {
        $calificaciones = [
            self::CALIFICACION_EXCELENTE => 'Excelente',
            self::CALIFICACION_MUY_BUENA => 'Muy Buena',
            self::CALIFICACION_BUENA => 'Buena',
            self::CALIFICACION_NECESITA_MEJORA => 'Necesita Mejora',
            self::CALIFICACION_DEFICIENTE => 'Deficiente',
        ];

        return $calificaciones[$this->calificacion_general] ?? 'Sin Calificar';
    }

    public function getPromedioPuntajesAttribute()
    {
        return ($this->puntaje_competencias + $this->puntaje_objetivos + $this->puntaje_comportamiento) / 3;
    }
}
