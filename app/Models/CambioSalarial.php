<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Cambio Salarial
 */
class CambioSalarial extends Model
{
    use HasFactory;

    protected $table = 'cambios_salariales';

    protected $fillable = [
        'contrato_id',
        'salario_anterior',
        'salario_nuevo',
        'fecha_cambio',
        'motivo',
        'aprobado_por',
        'fecha_aprobacion',
    ];

    protected $casts = [
        'salario_anterior' => 'decimal:2',
        'salario_nuevo' => 'decimal:2',
        'fecha_cambio' => 'date',
        'fecha_aprobacion' => 'datetime',
    ];

    public function contrato()
    {
        return $this->belongsTo(Contrato::class);
    }

    public function aprobadoPor()
    {
        return $this->belongsTo(User::class, 'aprobado_por');
    }

    public function getAumentoAttribute()
    {
        return $this->salario_nuevo - $this->salario_anterior;
    }

    public function getPorcentajeAumentoAttribute()
    {
        if ($this->salario_anterior == 0) {
            return 0;
        }
        return (($this->salario_nuevo - $this->salario_anterior) / $this->salario_anterior) * 100;
    }
}
