<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Auditoría
 * 
 * Registro completo de todos los cambios en el sistema
 */
class Auditoria extends Model
{
    use HasFactory;

    protected $table = 'auditorias';

    protected $fillable = [
        'usuario_id',
        'modelo',
        'id_registro',
        'accion',
        'datos_anteriores',
        'datos_nuevos',
        'tabla_afectada',
        'descripcion',
        'ip',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'datos_anteriores' => 'json',
        'datos_nuevos' => 'json',
        'created_at' => 'datetime',
    ];

    const ACCION_CREAR = 'crear';
    const ACCION_ACTUALIZAR = 'actualizar';
    const ACCION_ELIMINAR = 'eliminar';

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeDelModelo($query, $modelo)
    {
        return $query->where('modelo', $modelo);
    }

    public function scopeDelRegistro($query, $id_registro)
    {
        return $query->where('id_registro', $id_registro);
    }

    public function scopeDelUsuario($query, $usuario_id)
    {
        return $query->where('usuario_id', $usuario_id);
    }

    public function scopeDelTipoAccion($query, $accion)
    {
        return $query->where('accion', $accion);
    }

    public function getDescripcionAttribute()
    {
        return "{$this->accion} en {$this->tabla_afectada} - {$this->fecha_accion->format('d/m/Y H:i:s')}";
    }
}
