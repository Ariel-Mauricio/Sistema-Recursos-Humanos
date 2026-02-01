<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Activo
 */
class Activo extends Model
{
    use HasFactory;

    protected $table = 'activos';

    protected $fillable = [
        'empleado_id',
        'numero_serial',
        'descripcion',
        'tipo',
        'marca',
        'modelo',
        'valor',
        'fecha_asignacion',
        'fecha_devolucion',
        'estado',
        'observaciones',
        'documento_entrega',
        'documento_devolucion',
    ];

    protected $casts = [
        'fecha_asignacion' => 'date',
        'fecha_devolucion' => 'date',
        'valor' => 'decimal:2',
    ];

    const ESTADO_ASIGNADO = 'asignado';
    const ESTADO_DISPONIBLE = 'disponible';
    const ESTADO_DAÑADO = 'dañado';
    const ESTADO_EXTRAVIADO = 'extraviado';
    const ESTADO_DEVUELTO = 'devuelto';

    const TIPO_EQUIPO = 'equipo';
    const TIPO_HERRAMIENTA = 'herramienta';
    const TIPO_UNIFORME = 'uniforme';
    const TIPO_OTRO = 'otro';

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function scopeAsignados($query)
    {
        return $query->where('estado', self::ESTADO_ASIGNADO);
    }

    public function getDiasAsignacionAttribute()
    {
        if (!$this->fecha_asignacion) {
            return null;
        }
        return $this->fecha_asignacion->diffInDays(now());
    }
}
