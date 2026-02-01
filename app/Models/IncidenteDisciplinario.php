<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Incidente Disciplinario
 */
class IncidenteDisciplinario extends Model
{
    use HasFactory;

    protected $table = 'incidentes_disciplinarios';

    protected $fillable = [
        'empleado_id',
        'tipo_falta',
        'gravedad',
        'descripcion',
        'fecha_incidente',
        'fecha_reporte',
        'testigos',
        'medidas_disciplinarias',
        'sanciones_aplicadas',
        'apelacion_presentada',
        'resultado_apelacion',
        'estado',
        'observaciones',
    ];

    protected $casts = [
        'fecha_incidente' => 'date',
        'fecha_reporte' => 'date',
        'apelacion_presentada' => 'boolean',
    ];

    const GRAVEDAD_LEVE = 'leve';
    const GRAVEDAD_MODERADA = 'moderada';
    const GRAVEDAD_GRAVE = 'grave';

    const TIPO_IMPUNTUALIDAD = 'impuntualidad';
    const TIPO_INASISTENCIA = 'inasistencia';
    const TIPO_INCUMPLIMIENTO_DEBER = 'incumplimiento_deber';
    const TIPO_INSUBORDINACION = 'insubordinacion';
    const TIPO_CONDUCTA_INADECUADA = 'conducta_inadecuada';
    const TIPO_NEGLIGENCIA = 'negligencia';
    const TIPO_ROBO = 'robo';
    const TIPO_VIOLENCIA = 'violencia';

    const SANCION_LLAMADO_VERBAL = 'llamado_verbal';
    const SANCION_LLAMADO_ESCRITO = 'llamado_escrito';
    const SANCION_SUSPENSION = 'suspension';
    const SANCION_DESVINCULACION = 'desvinculacion';

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }

    public function getEsApelableAttribute()
    {
        return !$this->apelacion_presentada && $this->gravedad !== self::GRAVEDAD_LEVE;
    }
}
