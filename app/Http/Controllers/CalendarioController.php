<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Contrato;
use App\Models\SolicitudVacaciones;
use App\Models\Capacitacion;
use App\Models\EvaluacionDesempenio;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class CalendarioController extends Controller
{
    public function index(): View
    {
        return view('calendario.index');
    }

    public function eventos(Request $request): JsonResponse
    {
        $eventos = [];
        
        // Cumpleaños de empleados
        $empleados = Empleado::whereNotNull('fecha_nacimiento')->get();
        foreach ($empleados as $emp) {
            if ($emp->fecha_nacimiento) {
                // Cumpleaños este año
                $cumple = $emp->fecha_nacimiento->copy()->year(now()->year);
                $eventos[] = [
                    'id' => 'cumple_' . $emp->id,
                    'title' => '🎂 ' . $emp->nombre . ' ' . $emp->apellido,
                    'start' => $cumple->format('Y-m-d'),
                    'allDay' => true,
                    'backgroundColor' => '#8b5cf6',
                    'borderColor' => '#8b5cf6',
                    'extendedProps' => [
                        'type' => 'cumpleanos',
                        'empleado_id' => $emp->id
                    ]
                ];
            }
        }
        
        // Contratos por vencer
        $contratos = Contrato::with('empleado')
            ->whereNotNull('fecha_vencimiento')
            ->where('fecha_vencimiento', '>=', now())
            ->where('fecha_vencimiento', '<=', now()->addMonths(3))
            ->get();
            
        foreach ($contratos as $cont) {
            $eventos[] = [
                'id' => 'contrato_' . $cont->id,
                'title' => '📄 Vence contrato: ' . ($cont->empleado->nombre ?? 'N/A'),
                'start' => $cont->fecha_vencimiento->format('Y-m-d'),
                'allDay' => true,
                'backgroundColor' => '#f59e0b',
                'borderColor' => '#f59e0b',
                'extendedProps' => [
                    'type' => 'contrato',
                    'contrato_id' => $cont->id
                ]
            ];
        }
        
        // Vacaciones aprobadas
        $vacaciones = SolicitudVacaciones::with('empleado')
            ->where('estado', 'aprobada')
            ->whereYear('fecha_inicio', now()->year)
            ->get();
            
        foreach ($vacaciones as $vac) {
            $eventos[] = [
                'id' => 'vacacion_' . $vac->id,
                'title' => '🏖️ Vacaciones: ' . ($vac->empleado->nombre ?? 'N/A'),
                'start' => $vac->fecha_inicio->format('Y-m-d'),
                'end' => $vac->fecha_fin ? $vac->fecha_fin->addDay()->format('Y-m-d') : null,
                'allDay' => true,
                'backgroundColor' => '#06b6d4',
                'borderColor' => '#06b6d4',
                'extendedProps' => [
                    'type' => 'vacaciones',
                    'vacacion_id' => $vac->id
                ]
            ];
        }
        
        // Capacitaciones programadas
        $capacitaciones = Capacitacion::whereNotNull('fecha_inicio')
            ->whereYear('fecha_inicio', now()->year)
            ->get();
            
        foreach ($capacitaciones as $cap) {
            $eventos[] = [
                'id' => 'capacitacion_' . $cap->id,
                'title' => '📚 ' . $cap->nombre,
                'start' => $cap->fecha_inicio->format('Y-m-d'),
                'end' => $cap->fecha_fin ? $cap->fecha_fin->addDay()->format('Y-m-d') : null,
                'allDay' => true,
                'backgroundColor' => '#10b981',
                'borderColor' => '#10b981',
                'extendedProps' => [
                    'type' => 'capacitacion',
                    'capacitacion_id' => $cap->id
                ]
            ];
        }
        
        // Evaluaciones programadas
        $evaluaciones = EvaluacionDesempenio::with('empleado')
            ->whereNotNull('fecha_evaluacion')
            ->whereYear('fecha_evaluacion', now()->year)
            ->get();
            
        foreach ($evaluaciones as $eval) {
            $eventos[] = [
                'id' => 'evaluacion_' . $eval->id,
                'title' => '⭐ Evaluación: ' . ($eval->empleado->nombre ?? 'N/A'),
                'start' => $eval->fecha_evaluacion->format('Y-m-d'),
                'allDay' => true,
                'backgroundColor' => '#ec4899',
                'borderColor' => '#ec4899',
                'extendedProps' => [
                    'type' => 'evaluacion',
                    'evaluacion_id' => $eval->id
                ]
            ];
        }
        
        // Fechas de ingreso (aniversarios)
        foreach ($empleados as $emp) {
            if ($emp->fecha_ingreso && $emp->fecha_ingreso->year < now()->year) {
                $aniversario = $emp->fecha_ingreso->copy()->year(now()->year);
                $anios = now()->year - $emp->fecha_ingreso->year;
                $eventos[] = [
                    'id' => 'aniversario_' . $emp->id,
                    'title' => '🎉 ' . $anios . ' años: ' . $emp->nombre,
                    'start' => $aniversario->format('Y-m-d'),
                    'allDay' => true,
                    'backgroundColor' => '#3b82f6',
                    'borderColor' => '#3b82f6',
                    'extendedProps' => [
                        'type' => 'aniversario',
                        'empleado_id' => $emp->id,
                        'anios' => $anios
                    ]
                ];
            }
        }

        return response()->json($eventos);
    }
}
