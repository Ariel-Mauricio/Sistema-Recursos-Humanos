<?php

namespace App\Services;

use App\Models\Nomina;
use App\Models\DetallNomina;
use App\Models\Empleado;
use App\Models\ParametroSistema;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Servicio de Nómina
 * 
 * Gestiona todos los cálculos y operaciones relacionadas con nómina
 */
class NominaService
{
    /**
     * Generar nómina para un mes y año específico
     */
    public function generarNominasMensuales($mes, $anio): Collection
    {
        $empleados = Empleado::activos()->get();
        $nominas = collect();

        foreach ($empleados as $empleado) {
            $nomina = $this->generarNominaEmpleado($empleado, $mes, $anio);
            $nominas->push($nomina);
        }

        return $nominas;
    }

    /**
     * Generar nómina para un empleado en un período
     */
    public function generarNominaEmpleado(Empleado $empleado, $mes, $anio): Nomina
    {
        // Verificar si ya existe
        $nomina = Nomina::where('empleado_id', $empleado->id)
            ->where('periodo_mes', $mes)
            ->where('periodo_anio', $anio)
            ->first();

        if (!$nomina) {
            $nomina = new Nomina([
                'empleado_id' => $empleado->id,
                'periodo_mes' => $mes,
                'periodo_anio' => $anio,
                'sueldo_base' => $empleado->salario_base,
                'estado' => Nomina::ESTADO_BORRADOR,
                'generada_en' => now(),
            ]);
        }

        // Calcular componentes
        $horasExtra = $this->calcularHorasExtra($empleado, $mes, $anio);
        $bonos = $this->calcularBonos($empleado, $mes, $anio);
        $descuentos = $this->calcularDescuentos($empleado, $mes, $anio);

        // Asignar valores calculados
        $nomina->horas_extra_valor = $horasExtra['valor'];
        $nomina->bonos = $bonos;

        // Calcular retenciones
        $aportePensional = $this->calcularAportePensional($empleado);
        $aporteSalud = $this->calcularAporteSalud($empleado);
        $impuestoRenta = $this->calcularImpuestoRenta($empleado, $nomina);

        $nomina->aporte_pensional = $aportePensional;
        $nomina->aporte_salud = $aporteSalud;
        $nomina->impuesto_renta = $impuestoRenta;
        $nomina->otros_descuentos = $descuentos;
        $nomina->total_descuentos = $aportePensional + $aporteSalud + $impuestoRenta + $descuentos;

        // Calcular sueldo neto
        $totalDevengado = $nomina->sueldo_base + $nomina->horas_extra_valor + $nomina->bonos;
        $nomina->sueldo_neto = $totalDevengado - $nomina->total_descuentos;

        // Guardar detalles
        $this->generarDetallesNomina($nomina);

        $nomina->save();
        return $nomina;
    }

    /**
     * Calcular horas extra
     */
    private function calcularHorasExtra(Empleado $empleado, $mes, $anio): array
    {
        $registros = $empleado->registrosAsistencia()
            ->whereMonth('fecha', $mes)
            ->whereYear('fecha', $anio)
            ->get();

        $totalMinutosExtra = $registros->sum('minutos_extras');
        $horas = $totalMinutosExtra / 60;

        // Valor hora extra = (salario_base / 240 horas mensuales) * 1.25
        $valorHora = ($empleado->salario_base / 240) * 1.25;
        $valor = $horas * $valorHora;

        return [
            'horas' => $horas,
            'valor' => $valor,
        ];
    }

    /**
     * Calcular bonos del período
     */
    private function calcularBonos(Empleado $empleado, $mes, $anio): float
    {
        // Bonos por objetivos cumplidos
        $bonoPorObjectivos = $this->calcularBonoPorObjectivos($empleado);
        
        // Bonos por desempeño
        $bonoPorDesempenio = $this->calcularBonoPorDesempenio($empleado);

        // Bonos adicionales (pueden ser agregados manualmente)
        return $bonoPorObjectivos + $bonoPorDesempenio;
    }

    /**
     * Calcular aporte pensional
     */
    private function calcularAportePensional(Empleado $empleado): float
    {
        $porcentaje = ParametroSistema::obtener(
            ParametroSistema::PORCENTAJE_APORTE_PENSIONAL,
            8
        );

        return ($empleado->salario_base * $porcentaje) / 100;
    }

    /**
     * Calcular aporte salud
     */
    private function calcularAporteSalud(Empleado $empleado): float
    {
        $porcentaje = ParametroSistema::obtener(
            ParametroSistema::PORCENTAJE_APORTE_SALUD,
            4
        );

        return ($empleado->salario_base * $porcentaje) / 100;
    }

    /**
     * Calcular impuesto de renta
     */
    private function calcularImpuestoRenta(Empleado $empleado, Nomina $nomina): float
    {
        $minimoParaRetencion = ParametroSistema::obtener(
            ParametroSistema::IMPUESTO_RENTA_MINIMO,
            1300000
        );

        $baseLiquidacion = $nomina->sueldo_base + $nomina->horas_extra_valor + $nomina->bonos 
            - $nomina->aporte_pensional - $nomina->aporte_salud;

        if ($baseLiquidacion < $minimoParaRetencion) {
            return 0;
        }

        // Porcentaje progresivo simplificado
        $exceso = $baseLiquidacion - $minimoParaRetencion;
        if ($exceso < 1000000) {
            return $exceso * 0.05; // 5%
        } elseif ($exceso < 2000000) {
            return (1000000 * 0.05) + (($exceso - 1000000) * 0.08);
        } else {
            return (1000000 * 0.05) + (1000000 * 0.08) + (($exceso - 2000000) * 0.11);
        }
    }

    /**
     * Calcular bono por objetivos
     */
    private function calcularBonoPorObjectivos(Empleado $empleado): float
    {
        $objetivos = $empleado->objetivos()
            ->where('estado', 'completado')
            ->get();

        if ($objetivos->isEmpty()) {
            return 0;
        }

        $bonoTotal = $objetivos->sum('impacto_bono');
        return $bonoTotal;
    }

    /**
     * Calcular bono por desempeño
     */
    private function calcularBonoPorDesempenio(Empleado $empleado): float
    {
        $ultimaEvaluacion = $empleado->evaluaciones()
            ->orderBy('fecha_evaluacion', 'desc')
            ->first();

        if (!$ultimaEvaluacion) {
            return 0;
        }

        // Bono según calificación
        $calificacion = $ultimaEvaluacion->calificacion_general;
        if ($calificacion >= 4.5) {
            return $empleado->salario_base * 0.10; // 10%
        } elseif ($calificacion >= 4) {
            return $empleado->salario_base * 0.07; // 7%
        } elseif ($calificacion >= 3.5) {
            return $empleado->salario_base * 0.05; // 5%
        }

        return 0;
    }

    /**
     * Calcular descuentos adicionales
     */
    private function calcularDescuentos(Empleado $empleado, $mes, $anio): float
    {
        $descuentos = 0;

        // Descuentos por faltas no justificadas
        $faltasNoJustificadas = $empleado->registrosAsistencia()
            ->whereMonth('fecha', $mes)
            ->whereYear('fecha', $anio)
            ->where('es_justificada', false)
            ->where('motivo_inasistencia', '!=', null)
            ->count();

        if ($faltasNoJustificadas > 0) {
            $valorDia = $empleado->salario_base / 30;
            $descuentos += $faltasNoJustificadas * $valorDia;
        }

        return $descuentos;
    }

    /**
     * Generar detalles de la nómina
     */
    private function generarDetallesNomina(Nomina $nomina): void
    {
        // Limpiar detalles anteriores
        DetallNomina::where('nomina_id', $nomina->id)->delete();

        // Devengos
        DetallNomina::create([
            'nomina_id' => $nomina->id,
            'concepto' => 'Sueldo Base',
            'tipo' => 'devengado',
            'valor_total' => $nomina->sueldo_base,
        ]);

        if ($nomina->horas_extra_valor > 0) {
            DetallNomina::create([
                'nomina_id' => $nomina->id,
                'concepto' => 'Horas Extra',
                'tipo' => 'devengado',
                'valor_total' => $nomina->horas_extra_valor,
            ]);
        }

        if ($nomina->bonos > 0) {
            DetallNomina::create([
                'nomina_id' => $nomina->id,
                'concepto' => 'Bonificaciones',
                'tipo' => 'devengado',
                'valor_total' => $nomina->bonos,
            ]);
        }

        // Descuentos
        DetallNomina::create([
            'nomina_id' => $nomina->id,
            'concepto' => 'Aporte Pensional',
            'tipo' => 'retencion',
            'valor_total' => $nomina->aporte_pensional,
        ]);

        DetallNomina::create([
            'nomina_id' => $nomina->id,
            'concepto' => 'Aporte Salud',
            'tipo' => 'retencion',
            'valor_total' => $nomina->aporte_salud,
        ]);

        if ($nomina->impuesto_renta > 0) {
            DetallNomina::create([
                'nomina_id' => $nomina->id,
                'concepto' => 'Impuesto Renta',
                'tipo' => 'retencion',
                'valor_total' => $nomina->impuesto_renta,
            ]);
        }

        if ($nomina->otros_descuentos > 0) {
            DetallNomina::create([
                'nomina_id' => $nomina->id,
                'concepto' => 'Otros Descuentos',
                'tipo' => 'descuento',
                'valor_total' => $nomina->otros_descuentos,
            ]);
        }
    }

    /**
     * Aprobar nómina
     */
    public function aprobarNomina(Nomina $nomina, $usuarioId): Nomina
    {
        $nomina->update([
            'estado' => Nomina::ESTADO_APROBADA,
            'aprobada_en' => now(),
            'aprobada_por' => $usuarioId,
        ]);

        return $nomina;
    }

    /**
     * Registrar como pagada
     */
    public function registrarPago(Nomina $nomina): Nomina
    {
        $nomina->update([
            'estado' => Nomina::ESTADO_PAGADA,
            'pagada_en' => now(),
        ]);

        return $nomina;
    }
}
