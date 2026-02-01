<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Objetivo (KPI)
 */
class Objetivo extends Model
{
    use HasFactory;

    protected $table = 'objetivos';

    protected $fillable = [
        'empleado_id',
        'titulo',
        'descripcion',
        'meta_cuantitativa',
        'fecha_inicio',
        'fecha_fin',
        'peso_porcentaje',
        'avance_actual',
        'estado',
        'resultados_trimestral',
        'impacto_bono',
        'observaciones',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'meta_cuantitativa' => 'decimal:2',
        'avance_actual' => 'decimal:2',
        'peso_porcentaje' => 'decimal:2',
        'impacto_bono' => 'decimal:2',
    ];

    const ESTADO_ACTIVO = 'activo';
    const ESTADO_COMPLETADO = 'completado';
    const ESTADO_NO_COMPLETADO = 'no_completado';
    const ESTADO_CANCELADO = 'cancelado';

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function getPorcentajeAvanceAttribute()
    {
        if ($this->meta_cuantitativa == 0) {
            return 0;
        }
        return ($this->avance_actual / $this->meta_cuantitativa) * 100;
    }

    public function getEstadoAvanceAttribute()
    {
        $porcentaje = $this->porcentaje_avance;
        if ($porcentaje < 50) {
            return 'En Riesgo';
        } elseif ($porcentaje < 80) {
            return 'En Progreso';
        } else {
            return 'En Camino';
        }
    }
}
