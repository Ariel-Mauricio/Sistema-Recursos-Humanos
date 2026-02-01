<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Modelo de Documento
 */
class Documento extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'documentos';

    protected $fillable = [
        'empleado_id',
        'titulo',
        'descripcion',
        'tipo',
        'numero_documento',
        'fecha_documento',
        'fecha_vencimiento',
        'estado',
        'archivo',
        'observaciones',
    ];

    protected $casts = [
        'fecha_documento' => 'date',
        'fecha_vencimiento' => 'date',
    ];

    const TIPO_CONTRATO = 'contrato';
    const TIPO_CERTIFICADO = 'certificado';
    const TIPO_EVALUACION = 'evaluacion';
    const TIPO_CAPACITACION = 'capacitacion';
    const TIPO_EXAMEN_MEDICO = 'examen_medico';
    const TIPO_OTRO = 'otro';

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function scopeVigentes($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('fecha_vencimiento')
                ->orWhere('fecha_vencimiento', '>=', now());
        });
    }

    public function scopeVencidos($query)
    {
        return $query->whereNotNull('fecha_vencimiento')
            ->where('fecha_vencimiento', '<', now());
    }

    public function getNecesitaRenovacionAttribute()
    {
        if (!$this->fecha_vencimiento) {
            return false;
        }
        return $this->fecha_vencimiento->lte(now()->addMonth())
            && $this->fecha_vencimiento->gte(now());
    }
}
