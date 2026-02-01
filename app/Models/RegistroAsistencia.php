<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Registro de Asistencia
 */
class RegistroAsistencia extends Model
{
    use HasFactory;

    protected $table = 'registros_asistencia';

    protected $fillable = [
        'empleado_id',
        'fecha',
        'hora_entrada',
        'hora_salida',
        'tipo_jornada',
        'horas_laboradas',
        'minutos_extras',
        'minutos_falta',
        'motivo_inasistencia',
        'justificacion_documento',
        'es_justificada',
        'es_festivo',
        'observaciones',
    ];

    protected $casts = [
        'fecha' => 'date',
        'hora_entrada' => 'datetime',
        'hora_salida' => 'datetime',
        'horas_laboradas' => 'decimal:2',
        'es_justificada' => 'boolean',
        'es_festivo' => 'boolean',
    ];

    const TIPO_JORNADA_COMPLETA = 'completa';
    const TIPO_JORNADA_MEDIA = 'media';
    const TIPO_JORNADA_NOCTURNA = 'nocturna';

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function scopeFechas($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('fecha', [$fechaInicio, $fechaFin]);
    }

    public function scopeSinJustificar($query)
    {
        return $query->where('es_justificada', false)
            ->whereNotNull('motivo_inasistencia');
    }

    public function getMinutosAtrasoAttribute()
    {
        if (!$this->hora_entrada) {
            return null;
        }
        // Asumiendo jornada comienza a las 8:00 AM
        $horaEsperada = $this->fecha->setTime(8, 0);
        return max(0, $this->hora_entrada->diffInMinutes($horaEsperada));
    }
}
