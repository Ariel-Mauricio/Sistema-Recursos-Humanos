<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Departamento
 */
class Departamento extends Model
{
    use HasFactory;

    protected $table = 'departamentos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'gerente_id',
        'estado',
        'presupuesto_anual',
    ];

    protected $casts = [
        'presupuesto_anual' => 'decimal:2',
    ];

    public function empleados()
    {
        return $this->hasMany(Empleado::class);
    }

    public function gerente()
    {
        return $this->belongsTo(Empleado::class, 'gerente_id');
    }

    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }
}
