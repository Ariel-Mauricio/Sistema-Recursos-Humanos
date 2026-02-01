<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Parámetro de Sistema
 * 
 * Configuración centralizada y parametrizable sin hardcoding
 */
class ParametroSistema extends Model
{
    use HasFactory;

    protected $table = 'parametros_sistema';

    protected $fillable = [
        'clave',
        'valor',
        'tipo', // string, number, boolean, json
        'descripcion',
        'modulo',
        'editable',
    ];

    protected $casts = [
        'valor' => 'json',
        'editable' => 'boolean',
    ];

    // Módulo Nómina
    const DIAS_VACACIONES_ANUALES = 'dias_vacaciones_anuales';
    const PORCENTAJE_APORTE_PENSIONAL = 'porcentaje_aporte_pensional';
    const PORCENTAJE_APORTE_SALUD = 'porcentaje_aporte_salud';
    const IMPUESTO_RENTA_MINIMO = 'impuesto_renta_minimo';
    const MONEDA_SISTEMA = 'moneda_sistema';
    const PAIS_OPERACION = 'pais_operacion';

    // Módulo Asistencia
    const HORA_ENTRADA_ESPERADA = 'hora_entrada_esperada';
    const HORA_SALIDA_ESPERADA = 'hora_salida_esperada';
    const MINUTOS_TOLERANCIA = 'minutos_tolerancia';
    const DESCANSO_MINUTOS = 'descanso_minutos';

    // Módulo Evaluación
    const FRECUENCIA_EVALUACION = 'frecuencia_evaluacion'; // mensual, trimestral, anual
    const ESCALA_EVALUACION_MIN = 'escala_evaluacion_min';
    const ESCALA_EVALUACION_MAX = 'escala_evaluacion_max';

    public static function obtener($clave, $defecto = null)
    {
        $parametro = self::where('clave', $clave)->first();
        return $parametro ? $parametro->valor : $defecto;
    }

    public static function establecer($clave, $valor)
    {
        return self::updateOrCreate(
            ['clave' => $clave],
            ['valor' => $valor]
        );
    }

    public function scopeDelModulo($query, $modulo)
    {
        return $query->where('modulo', $modulo);
    }

    public function scopeEditables($query)
    {
        return $query->where('editable', true);
    }
}
