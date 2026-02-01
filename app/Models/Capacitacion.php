<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Capacitación
 */
class Capacitacion extends Model
{
    use HasFactory;

    protected $table = 'capacitaciones';

    protected $fillable = [
        'titulo',
        'descripcion',
        'instructor',
        'fecha_inicio',
        'fecha_fin',
        'duracion_horas',
        'tipo',
        'area_conocimiento',
        'obligatoria',
        'certificado_generado',
        'costo',
        'proveedor',
        'estado',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'obligatoria' => 'boolean',
        'certificado_generado' => 'boolean',
        'costo' => 'decimal:2',
    ];

    public function empleados()
    {
        return $this->belongsToMany(Empleado::class, 'empleado_capacitacion')
            ->withPivot('fecha_completada', 'certificado')
            ->withTimestamps();
    }

    public function scopeActivas($query)
    {
        return $query->where('estado', 'activa');
    }

    public function scopeCompletadas($query)
    {
        return $query->where('estado', 'completada');
    }

    public function getAsistenciaAttribute()
    {
        return $this->empleados()->count();
    }
}
