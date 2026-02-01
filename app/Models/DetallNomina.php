<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Detalle de Nómina
 */
class DetallNomina extends Model
{
    use HasFactory;

    protected $table = 'detalles_nomina';

    protected $fillable = [
        'nomina_id',
        'concepto',
        'tipo', // devengado, descuento, retension
        'cantidad',
        'valor_unitario',
        'valor_total',
        'descripcion',
    ];

    protected $casts = [
        'valor_unitario' => 'decimal:2',
        'valor_total' => 'decimal:2',
    ];

    public function nomina()
    {
        return $this->belongsTo(Nomina::class);
    }
}
