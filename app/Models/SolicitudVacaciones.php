<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\RegistraActividad;

/**
 * Modelo de Solicitud de Vacaciones
 */
class SolicitudVacaciones extends Model
{
    use HasFactory, RegistraActividad;

    protected $table = 'solicitudes_vacaciones';

    protected $fillable = [
        'empleado_id',
        'fecha_inicio',
        'fecha_fin',
        'dias_solicitados',
        'motivo',
        'estado',
        'aprobada_por',
        'fecha_aprobacion',
        'observaciones_aprobacion',
        'fecha_rechazada',
        'motivo_rechazo',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'fecha_aprobacion' => 'datetime',
        'fecha_rechazada' => 'datetime',
    ];

    const ESTADO_SOLICITADA = 'solicitada';
    const ESTADO_APROBADA = 'aprobada';
    const ESTADO_RECHAZADA = 'rechazada';
    const ESTADO_CANCELADA = 'cancelada';
    const ESTADO_COMPLETADA = 'completada';

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function aprobadaPor()
    {
        return $this->belongsTo(User::class, 'aprobada_por');
    }

    public function scopePendientes($query)
    {
        return $query->where('estado', self::ESTADO_SOLICITADA);
    }

    public function scopeActivas($query)
    {
        return $query->where('estado', self::ESTADO_APROBADA)
            ->where('fecha_inicio', '<=', now())
            ->where('fecha_fin', '>=', now());
    }

    public function getEsActualAttribute()
    {
        return $this->estado === self::ESTADO_APROBADA
            && $this->fecha_inicio->lte(now())
            && $this->fecha_fin->gte(now());
    }
}
