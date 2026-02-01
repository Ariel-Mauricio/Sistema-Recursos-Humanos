<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Nomina;
use App\Models\Contrato;
use App\Models\RegistroAsistencia;
use App\Models\SolicitudVacaciones;
use App\Models\EvaluacionDesempenio;
use App\Models\Departamento;
use App\Models\Auditoria;
use App\Models\AccidenteLaboral;
use App\Models\IncidenteDisciplinario;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

/**
 * Controlador del Dashboard
 */
class DashboardController extends Controller
{
    /**
     * Mostrar el dashboard principal
     */
    public function index(): View
    {
        // KPIs principales
        $totalEmpleados = Empleado::count();
        $empleadosActivos = Empleado::where('estado', 'activo')->count();
        $empleadosInactivos = $totalEmpleados - $empleadosActivos;
        
        // Contratos vigentes
        $contratosVigentes = Contrato::where('fecha_vencimiento', '>=', now())->count();
        $totalContratos = Contrato::count();
        
        // Total nómina mensual
        $totalNomina = Nomina::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('sueldo_neto');

        // Asistencias hoy
        $asistenciaHoy = RegistroAsistencia::where('fecha', now()->toDateString())
            ->whereNotNull('hora_entrada')
            ->count();

        // Nóminas generadas este mes
        $nominasGeneradas = Nomina::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Solicitudes vacaciones pendientes
        $vacacionesPendientes = SolicitudVacaciones::where('estado', 'pendiente')->count();

        // Evaluaciones pendientes
        $evaluacionesPendientes = EvaluacionDesempenio::where('estado', 'pendiente')->count();

        // Tareas pendientes total
        $tareasPendientes = $vacacionesPendientes + $evaluacionesPendientes;

        // Empleados recientes (últimos 5)
        $empleadosRecientes = Empleado::with(['departamentoArea', 'cargo'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Contratos por vencer (próximos 30 días)
        $contratosPorVencer = Contrato::with(['empleado', 'tipoContrato'])
            ->where('fecha_vencimiento', '>=', now())
            ->where('fecha_vencimiento', '<=', now()->addDays(30))
            ->orderBy('fecha_vencimiento')
            ->take(5)
            ->get();

        // Departamentos con conteo de empleados
        $departamentos = Departamento::withCount('empleados')->get();

        // Datos para gráfico de departamentos (datos reales)
        $chartDepartamentos = [
            'labels' => $departamentos->pluck('nombre')->toArray(),
            'data' => $departamentos->pluck('empleados_count')->toArray(),
        ];

        // Datos para gráfico de empleados por mes (últimos 6 meses)
        $empleadosPorMes = [];
        $mesesLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $fecha = now()->subMonths($i);
            $mesesLabels[] = $fecha->translatedFormat('M');
            $empleadosPorMes[] = Empleado::whereDate('created_at', '<=', $fecha->endOfMonth())->count();
        }

        // Datos de asistencia semanal (últimos 5 días laborables)
        $asistenciaSemanal = [];
        $diasLabels = [];
        for ($i = 4; $i >= 0; $i--) {
            $fecha = now()->subDays($i);
            if ($fecha->isWeekday()) {
                $diasLabels[] = $fecha->translatedFormat('D');
                $presentes = RegistroAsistencia::where('fecha', $fecha->toDateString())
                    ->whereNotNull('hora_entrada')
                    ->count();
                $asistenciaSemanal[] = $presentes;
            }
        }
        
        // Rellenar si no hay suficientes días
        while (count($diasLabels) < 5) {
            array_unshift($diasLabels, '—');
            array_unshift($asistenciaSemanal, 0);
        }

        // Datos de nómina por mes (últimos 6 meses)
        $nominaPorMes = [];
        $mesesNominaLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $fecha = now()->subMonths($i);
            $mesesNominaLabels[] = $fecha->translatedFormat('M');
            $total = Nomina::whereMonth('created_at', $fecha->month)
                ->whereYear('created_at', $fecha->year)
                ->sum('sueldo_neto');
            $nominaPorMes[] = (float) $total;
        }

        // Auditoría reciente
        $auditorias = Auditoria::with('usuario')
            ->latest()
            ->take(10)
            ->get();

        // Cumpleaños de la semana
        $cumpleaniosSemana = Empleado::where('estado', 'activo')
            ->whereRaw("strftime('%m-%d', fecha_nacimiento) >= strftime('%m-%d', 'now')")
            ->whereRaw("strftime('%m-%d', fecha_nacimiento) <= strftime('%m-%d', 'now', '+7 days')")
            ->orderByRaw("strftime('%m-%d', fecha_nacimiento)")
            ->take(5)
            ->get();

        // Cumpleaños de hoy
        $cumpleaniosHoy = Empleado::where('estado', 'activo')
            ->whereRaw("strftime('%m-%d', fecha_nacimiento) = strftime('%m-%d', 'now')")
            ->get();

        // Aniversarios laborales del mes
        $aniversariosLaborales = Empleado::where('estado', 'activo')
            ->whereRaw("strftime('%m', fecha_ingreso) = strftime('%m', 'now')")
            ->orderByRaw("strftime('%d', fecha_ingreso)")
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalEmpleados',
            'empleadosActivos',
            'empleadosInactivos',
            'contratosVigentes',
            'totalContratos',
            'totalNomina',
            'asistenciaHoy',
            'nominasGeneradas',
            'vacacionesPendientes',
            'evaluacionesPendientes',
            'tareasPendientes',
            'empleadosRecientes',
            'contratosPorVencer',
            'departamentos',
            'chartDepartamentos',
            'empleadosPorMes',
            'mesesLabels',
            'asistenciaSemanal',
            'diasLabels',
            'nominaPorMes',
            'mesesNominaLabels',
            'auditorias',
            'cumpleaniosSemana',
            'cumpleaniosHoy',
            'aniversariosLaborales'
        ));
    }
}
