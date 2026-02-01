<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Cargo
 */
class Cargo extends Model
{
    use HasFactory;

    protected $table = 'cargos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'salario_minimo',
        'salario_maximo',
        'nivel_jerarquico',
        'requiere_titulo',
        'estado',
    ];

    protected $casts = [
        'salario_minimo' => 'decimal:2',
        'salario_maximo' => 'decimal:2',
    ];

    public function empleados()
    {
        return $this->hasMany(Empleado::class);
    }

    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }
}
