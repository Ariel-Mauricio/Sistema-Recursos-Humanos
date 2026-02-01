<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Contrato;
use App\Models\Departamento;
use App\Models\Nomina;
use App\Models\SolicitudVacaciones;
use App\Models\Capacitacion;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BusquedaController extends Controller
{
    public function buscar(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json(['results' => []]);
        }

        $results = [];

        // Buscar empleados
        $empleados = Empleado::where('nombre', 'like', "%{$query}%")
            ->orWhere('apellido', 'like', "%{$query}%")
            ->orWhere('cedula', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->limit(5)
            ->get();

        foreach ($empleados as $emp) {
            $results[] = [
                'type' => 'empleado',
                'icon' => 'person',
                'title' => $emp->nombre . ' ' . $emp->apellido,
                'subtitle' => $emp->cedula . ' • ' . ($emp->cargo->nombre ?? 'Sin cargo'),
                'url' => route('empleados.show', $emp->id)
            ];
        }

        // Buscar departamentos
        $departamentos = Departamento::where('nombre', 'like', "%{$query}%")
            ->limit(3)
            ->get();

        foreach ($departamentos as $dep) {
            $results[] = [
                'type' => 'departamento',
                'icon' => 'building',
                'title' => $dep->nombre,
                'subtitle' => 'Departamento',
                'url' => route('departamentos.show', $dep->id)
            ];
        }

        // Buscar contratos por número o empleado
        $contratos = Contrato::with('empleado')
            ->whereHas('empleado', function($q) use ($query) {
                $q->where('nombre', 'like', "%{$query}%")
                  ->orWhere('apellido', 'like', "%{$query}%");
            })
            ->limit(3)
            ->get();

        foreach ($contratos as $cont) {
            $results[] = [
                'type' => 'contrato',
                'icon' => 'file-earmark-text',
                'title' => 'Contrato - ' . ($cont->empleado->nombre ?? 'N/A'),
                'subtitle' => ($cont->tipoContrato->nombre ?? 'Sin tipo') . ' • ' . ($cont->fecha_inicio ? $cont->fecha_inicio->format('d/m/Y') : ''),
                'url' => route('contratos.show', $cont->id)
            ];
        }

        // Acciones rápidas basadas en búsqueda
        $acciones = [
            'nuevo empleado' => ['icon' => 'person-plus', 'title' => 'Crear Nuevo Empleado', 'url' => route('empleados.create')],
            'nueva nomina' => ['icon' => 'cash-stack', 'title' => 'Generar Nómina', 'url' => route('nomina.create')],
            'nuevo contrato' => ['icon' => 'file-plus', 'title' => 'Crear Contrato', 'url' => route('contratos.create')],
            'vacaciones' => ['icon' => 'calendar-heart', 'title' => 'Gestionar Vacaciones', 'url' => route('vacaciones.index')],
            'asistencia' => ['icon' => 'clock', 'title' => 'Registro de Asistencia', 'url' => route('asistencia.index')],
            'evaluacion' => ['icon' => 'star', 'title' => 'Evaluaciones', 'url' => route('evaluaciones.index')],
            'reporte' => ['icon' => 'file-bar-graph', 'title' => 'Reportes', 'url' => route('reportes.empleados')],
            'capacitacion' => ['icon' => 'mortarboard', 'title' => 'Capacitaciones', 'url' => route('capacitaciones.index')],
        ];

        foreach ($acciones as $key => $accion) {
            if (stripos($key, strtolower($query)) !== false) {
                $results[] = [
                    'type' => 'accion',
                    'icon' => $accion['icon'],
                    'title' => $accion['title'],
                    'subtitle' => 'Acción rápida',
                    'url' => $accion['url']
                ];
            }
        }

        return response()->json([
            'results' => array_slice($results, 0, 10),
            'query' => $query
        ]);
    }
}
