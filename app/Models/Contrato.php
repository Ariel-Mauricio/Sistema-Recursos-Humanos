<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\RegistraActividad;

/**
 * Modelo de Contrato
 * 
 * Gestión integral de contratos laborales con versionado y trazabilidad
 */
class Contrato extends Model
{
    use HasFactory, SoftDeletes, RegistraActividad;

    protected $table = 'contratos';

    protected $fillable = [
        'empleado_id',
        'tipo_contrato_id',
        'numero_contrato',
        'fecha_inicio',
        'fecha_fin',
        'salario',
        'es_vigente',
        'documento_pdf',
        'version',
        'motivo_cambio',
        'aprobado_por',
        'fecha_aprobacion',
        'observaciones',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'salario' => 'decimal:2',
        'es_vigente' => 'boolean',
        'fecha_aprobacion' => 'datetime',
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function tipoContrato()
    {
        return $this->belongsTo(TipoContrato::class, 'tipo_contrato_id');
    }

    public function aprobadoPor()
    {
        return $this->belongsTo(User::class, 'aprobado_por');
    }

    public function anexos()
    {
        return $this->hasMany(AnexoContrato::class);
    }

    public function cambiosSalariales()
    {
        return $this->hasMany(CambioSalarial::class);
    }

    public function scopeVigentes($query)
    {
        return $query->where('es_vigente', true)
            ->where('fecha_inicio', '<=', now())
            ->where(function ($q) {
                $q->whereNull('fecha_fin')
                    ->orWhere('fecha_fin', '>=', now());
            });
    }

    public function scopeProximosAVencer($query, $dias = 30)
    {
        return $query->whereNotNull('fecha_fin')
            ->where('fecha_fin', '<=', now()->addDays($dias))
            ->where('fecha_fin', '>', now());
    }

    public function getEstaProximoAVencerAttribute()
    {
        if (!$this->fecha_fin) {
            return false;
        }
        return $this->fecha_fin->diffInDays(now()) <= 30 && $this->fecha_fin->isFuture();
    }

    public function getDiasParaVencerAttribute()
    {
        if (!$this->fecha_fin) {
            return null;
        }
        return $this->fecha_fin->diffInDays(now(), false);
    }
}
