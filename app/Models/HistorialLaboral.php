<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Historial Laboral
 */
class HistorialLaboral extends Model
{
    use HasFactory;

    protected $table = 'historial_laboral';

    protected $fillable = [
        'empleado_id',
        'tipo_evento',
        'fecha_evento',
        'descripcion',
        'datos_anteriores',
        'datos_nuevos',
        'usuario_registrador',
        'justificacion',
    ];

    protected $casts = [
        'fecha_evento' => 'datetime',
        'datos_anteriores' => 'json',
        'datos_nuevos' => 'json',
    ];

    const TIPO_INGRESO = 'ingreso';
    const TIPO_CAMBIO_CARGO = 'cambio_cargo';
    const TIPO_CAMBIO_DEPARTAMENTO = 'cambio_departamento';
    const TIPO_CAMBIO_SALARIO = 'cambio_salario';
    const TIPO_PROMOCION = 'promocion';
    const TIPO_SUSPENSION = 'suspension';
    const TIPO_REINTEGRO = 'reintegro';
    const TIPO_DESVINCULACION = 'desvinculacion';
    const TIPO_CONTRATO_FIRMADO = 'contrato_firmado';
    const TIPO_EVALUACION = 'evaluacion';

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function usuarioRegistrador()
    {
        return $this->belongsTo(User::class, 'usuario_registrador');
    }

    public function scopeDelEmpleado($query, $empleado_id)
    {
        return $query->where('empleado_id', $empleado_id)
            ->orderBy('fecha_evento', 'desc');
    }

    public function getDescripcionComplejaAttribute()
    {
        return "{$this->tipo_evento} realizado en {$this->fecha_evento->format('d/m/Y')}";
    }
}
