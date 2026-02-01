<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Examen Médico
 */
class ExamenMedico extends Model
{
    use HasFactory;

    protected $table = 'examenes_medicos';

    protected $fillable = [
        'empleado_id',
        'tipo',
        'fecha_examen',
        'resultado',
        'medico_responsable',
        'institucion',
        'hallazgos',
        'recomendaciones',
        'apto_para_trabajar',
        'restricciones',
        'documento_pdf',
        'siguiente_control',
    ];

    protected $casts = [
        'fecha_examen' => 'date',
        'siguiente_control' => 'date',
        'apto_para_trabajar' => 'boolean',
    ];

    const TIPO_INGRESO = 'ingreso';
    const TIPO_PERIODICO = 'periodico';
    const TIPO_EGRESO = 'egreso';
    const TIPO_CAMBIO_PUESTO = 'cambio_puesto';

    const RESULTADO_APTO = 'apto';
    const RESULTADO_APTO_CON_RESTRICCIONES = 'apto_con_restricciones';
    const RESULTADO_NO_APTO = 'no_apto';

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function scopeAptitud($query, $apto = true)
    {
        return $query->where('apto_para_trabajar', $apto);
    }

    public function getNecesitaControlAttribute()
    {
        if (!$this->siguiente_control) {
            return false;
        }
        return $this->siguiente_control->lte(now()->addMonth());
    }
}
