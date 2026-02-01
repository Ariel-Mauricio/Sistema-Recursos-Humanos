<?php

namespace App\Services;

use App\Models\RegistroAsistencia;
use App\Models\Empleado;
use App\Models\ParametroSistema;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Servicio de Asistencia
 */
class AsistenciaService
{
    /**
     * Registrar entrada de un empleado
     */
    public function registrarEntrada(Empleado $empleado): RegistroAsistencia
    {
        $hoy = Carbon::today();

        // Verificar si ya tiene entrada registrada
        $registro = RegistroAsistencia::where('empleado_id', $empleado->id)
            ->where('fecha', $hoy)
            ->first();

        if (!$registro) {
            $registro = RegistroAsistencia::create([
                'empleado_id' => $empleado->id,
                'fecha' => $hoy,
                'hora_entrada' => now(),
            ]);
        }

        return $registro;
    }

    /**
     * Registrar salida de un empleado
     */
    public function registrarSalida(Empleado $empleado): RegistroAsistencia
    {
        $hoy = Carbon::today();

        $registro = RegistroAsistencia::where('empleado_id', $empleado->id)
            ->where('fecha', $hoy)
            ->firstOrFail();

        // Calcular horas laboradas
        $horasLaboradas = $registro->hora_entrada->diffInMinutes(now());

        // Restar tiempo de descanso
        $descansoMinutos = ParametroSistema::obtener(
            ParametroSistema::DESCANSO_MINUTOS,
            60
        );

        $horasLaboradasNetas = max(0, $horasLaboradas - $descansoMinutos);

        $registro->update([
            'hora_salida' => now(),
            'horas_laboradas' => $horasLaboradasNetas / 60,
        ]);

        // Calcular horas extra y falta
        $this->calcularVariacionesHorarias($registro);

        return $registro;
    }

    /**
     * Calcular variaciones horarias (extras y faltas)
     */
    private function calcularVariacionesHorarias(RegistroAsistencia $registro): void
    {
        $horasLaboradas = $registro->horas_laboradas ?? 0;
        $horasEsperadas = 8; // 8 horas laborales estándar

        if ($horasLaboradas > $horasEsperadas) {
            $minutoExtra = ($horasLaboradas - $horasEsperadas) * 60;
            $registro->update([
                'minutos_extras' => $minutoExtra,
                'minutos_falta' => 0,
            ]);
        } elseif ($horasLaboradas < $horasEsperadas) {
            $minutosFalta = ($horasEsperadas - $horasLaboradas) * 60;
            $registro->update([
                'minutos_falta' => $minutosFalta,
                'minutos_extras' => 0,
            ]);
        } else {
            $registro->update([
                'minutos_extras' => 0,
                'minutos_falta' => 0,
            ]);
        }
    }

    /**
     * Registrar inasistencia
     */
    public function registrarInasistencia(
        Empleado $empleado,
        Carbon $fecha,
        $motivo,
        $es_justificada = false,
        $documento = null
    ): RegistroAsistencia {
        return RegistroAsistencia::create([
            'empleado_id' => $empleado->id,
            'fecha' => $fecha,
            'motivo_inasistencia' => $motivo,
            'es_justificada' => $es_justificada,
            'justificacion_documento' => $documento,
        ]);
    }

    /**
     * Justificar inasistencia
     */
    public function justificarInasistencia(
        RegistroAsistencia $registro,
        $documento = null
    ): RegistroAsistencia {
        $registro->update([
            'es_justificada' => true,
            'justificacion_documento' => $documento,
        ]);

        return $registro;
    }

    /**
     * Obtener reporte mensual de asistencia
     */
    public function obtenerReporteMensual(Empleado $empleado, $mes, $anio): Collection
    {
        return $empleado->registrosAsistencia()
            ->whereMonth('fecha', $mes)
            ->whereYear('fecha', $anio)
            ->orderBy('fecha')
            ->get();
    }

    /**
     * Calcular estadísticas mensuales
     */
    public function calcularEstadisticasMensuales(Empleado $empleado, $mes, $anio): array
    {
        $registros = $this->obtenerReporteMensual($empleado, $mes, $anio);

        $diasLaborados = $registros->whereNotNull('hora_entrada')->count();
        $diasFalta = $registros->whereNotNull('motivo_inasistencia')
            ->where('es_justificada', false)
            ->count();
        $diasJustificados = $registros->where('es_justificada', true)->count();
        $horasExtra = $registros->sum('minutos_extras') / 60;
        $minutosFalta = $registros->sum('minutos_falta');

        $porcentajeAsistencia = $diasLaborados > 0 
            ? ($diasLaborados / 22) * 100 
            : 0; // 22 días laborales promedio

        return [
            'dias_laborados' => $diasLaborados,
            'dias_falta' => $diasFalta,
            'dias_justificados' => $diasJustificados,
            'horas_extra' => round($horasExtra, 2),
            'minutos_falta' => $minutosFalta,
            'porcentaje_asistencia' => round($porcentajeAsistencia, 2),
        ];
    }

    /**
     * Marcar festivo
     */
    public function marcarFestivo(Carbon $fecha): void
    {
        // Obtener todos los registros de esta fecha
        RegistroAsistencia::where('fecha', $fecha)
            ->update(['es_festivo' => true]);
    }

    /**
     * Obtener empleados que llegaron tarde
     */
    public function obtenerEmpleadosConRetrasos($fecha): Collection
    {
        $minutosToleranica = ParametroSistema::obtener(
            ParametroSistema::MINUTOS_TOLERANCIA,
            15
        );

        $horaEsperada = ParametroSistema::obtener(
            ParametroSistema::HORA_ENTRADA_ESPERADA,
            '08:00'
        );

        // Lógica para obtener retrasos basada en la hora esperada
        $registros = RegistroAsistencia::where('fecha', $fecha)
            ->whereHas('empleado', function ($q) {
                $q->where('estado', 'activo');
            })
            ->with('empleado')
            ->get();

        return $registros->filter(function ($registro) use ($minutosToleranica, $horaEsperada) {
            if (!$registro->hora_entrada) {
                return false;
            }

            $retrasoMinutos = $registro->minutos_atraso ?? 0;
            return $retrasoMinutos > $minutosToleranica;
        });
    }
}
