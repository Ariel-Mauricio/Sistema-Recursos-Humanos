<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\RegistraActividad;

/**
 * Modelo de Nómina
 * 
 * Gestión de nóminas con detalles de cálculos, impuestos y retenciones
 */
class Nomina extends Model
{
    use HasFactory, RegistraActividad;

    protected $table = 'nominas';

    protected $fillable = [
        'empleado_id',
        'periodo_mes',
        'periodo_anio',
        'sueldo_base',
        'horas_extra_valor',
        'bonos',
        'descuentos',
        'impuesto_renta',
        'aporte_pensional',
        'aporte_salud',
        'otros_descuentos',
        'total_descuentos',
        'sueldo_neto',
        'estado',
        'generada_en',
        'aprobada_en',
        'aprobada_por',
        'pagada_en',
        'documento_pdf',
        'observaciones',
    ];

    protected $casts = [
        'sueldo_base' => 'decimal:2',
        'horas_extra_valor' => 'decimal:2',
        'bonos' => 'decimal:2',
        'descuentos' => 'decimal:2',
        'impuesto_renta' => 'decimal:2',
        'aporte_pensional' => 'decimal:2',
        'aporte_salud' => 'decimal:2',
        'otros_descuentos' => 'decimal:2',
        'total_descuentos' => 'decimal:2',
        'sueldo_neto' => 'decimal:2',
        'generada_en' => 'datetime',
        'aprobada_en' => 'datetime',
        'pagada_en' => 'datetime',
    ];

    const ESTADO_BORRADOR = 'borrador';
    const ESTADO_GENERADA = 'generada';
    const ESTADO_APROBADA = 'aprobada';
    const ESTADO_PAGADA = 'pagada';

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function aprobadaPor()
    {
        return $this->belongsTo(User::class, 'aprobada_por');
    }

    public function detalles()
    {
        return $this->hasMany(DetallNomina::class, 'nomina_id');
    }

    public function scopeDelPeriodo($query, $mes, $anio)
    {
        return $query->where('periodo_mes', $mes)
            ->where('periodo_anio', $anio);
    }

    public function scopeAprobadas($query)
    {
        return $query->where('estado', self::ESTADO_APROBADA)
            ->orWhere('estado', self::ESTADO_PAGADA);
    }

    public function getTotalDevengadoAttribute()
    {
        return $this->sueldo_base + $this->horas_extra_valor + $this->bonos;
    }
}
