<?php

namespace App\Traits;

use App\Models\Auditoria;
use Illuminate\Support\Facades\Auth;

trait RegistraActividad
{
    public static function bootRegistraActividad()
    {
        static::created(function ($model) {
            self::registrarActividad($model, 'crear');
        });

        static::updated(function ($model) {
            self::registrarActividad($model, 'actualizar');
        });

        static::deleted(function ($model) {
            self::registrarActividad($model, 'eliminar');
        });
    }

    protected static function registrarActividad($model, $accion)
    {
        if (!Auth::check()) {
            return;
        }

        $tabla = $model->getTable();
        $descripcion = self::generarDescripcion($model, $accion, $tabla);

        Auditoria::create([
            'usuario_id' => Auth::id(),
            'modelo' => get_class($model),
            'id_registro' => $model->id,
            'accion' => $accion === 'crear' ? 'create' : ($accion === 'actualizar' ? 'update' : 'delete'),
            'tabla_afectada' => $tabla,
            'datos_anteriores' => $accion === 'actualizar' ? json_encode($model->getOriginal()) : null,
            'datos_nuevos' => $accion !== 'eliminar' ? json_encode($model->toArray()) : null,
            'descripcion' => $descripcion,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    protected static function generarDescripcion($model, $accion, $tabla)
    {
        $nombreTabla = str_replace('_', ' ', $tabla);
        $nombreTabla = ucfirst($nombreTabla);
        
        $identificador = '';
        
        // Intentar obtener un identificador legible
        if (isset($model->nombre)) {
            $identificador = $model->nombre;
            if (isset($model->apellido)) {
                $identificador .= ' ' . $model->apellido;
            }
        } elseif (isset($model->titulo)) {
            $identificador = $model->titulo;
        } elseif (isset($model->cedula)) {
            $identificador = $model->cedula;
        } else {
            $identificador = '#' . $model->id;
        }
        
        $acciones = [
            'crear' => 'Creó',
            'actualizar' => 'Actualizó',
            'eliminar' => 'Eliminó'
        ];
        
        return ($acciones[$accion] ?? $accion) . " registro en {$nombreTabla}: {$identificador}";
    }
}
