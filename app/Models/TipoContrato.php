<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Tipo de Contrato
 */
class TipoContrato extends Model
{
    use HasFactory;

    protected $table = 'tipos_contrato';

    protected $fillable = [
        'nombre',
        'descripcion',
        'duracion_dias',
        'es_indefinido',
        'requiere_renovacion',
        'beneficios_descritos',
    ];

    public function empleados()
    {
        return $this->hasMany(Empleado::class, 'tipo_contrato_id');
    }

    public function contratos()
    {
        return $this->hasMany(Contrato::class, 'tipo_contrato_id');
    }
}
