<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Accidente Laboral
 */
class AccidenteLaboral extends Model
{
    use HasFactory;

    protected $table = 'accidentes_laborales';

    protected $fillable = [
        'empleado_id',
        'fecha_accidente',
        'hora_accidente',
        'lugar',
        'descripcion',
        'tipo_accidente',
        'parte_cuerpo_afectada',
        'grado_severidad',
        'requiere_hospitalizacion',
        'dias_incapacidad',
        'testigos',
        'acciones_correctivas',
        'reporte_asegurador',
        'numero_radicado',
        'estado',
    ];

    protected $casts = [
        'fecha_accidente' => 'date',
        'hora_accidente' => 'datetime',
        'requiere_hospitalizacion' => 'boolean',
    ];

    const GRADO_LEVE = 'leve';
    const GRADO_MODERADO = 'moderado';
    const GRADO_GRAVE = 'grave';
    const GRADO_FATAL = 'fatal';

    const TIPO_TRAUMATISMO = 'traumatismo';
    const TIPO_QUEMADURA = 'quemadura';
    const TIPO_CORTE = 'corte';
    const TIPO_FRACTURA = 'fractura';
    const TIPO_OTRO = 'otro';

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function scopeSeveros($query)
    {
        return $query->where('grado_severidad', self::GRADO_GRAVE)
            ->orWhere('grado_severidad', self::GRADO_FATAL);
    }

    public function getRequiereReporteAttribute()
    {
        return in_array($this->grado_severidad, [self::GRADO_GRAVE, self::GRADO_FATAL])
            || $this->dias_incapacidad > 3;
    }
}
