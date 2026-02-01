<?php

namespace App\Http\Controllers;

use App\Models\EvaluacionDesempenio;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EvaluacionController extends Controller
{
    public function index(Request $request): View
    {
        $evaluaciones = EvaluacionDesempenio::with(['empleado', 'evaluador'])
            ->when($request->empleado_id, fn($q) => $q->where('empleado_id', $request->empleado_id))
            ->when($request->periodo, fn($q) => $q->where('periodo', $request->periodo))
            ->latest('fecha_evaluacion')
            ->paginate(15);
        
        $empleados = Empleado::where('estado', 'activo')->orderBy('nombre')->get();
        
        // Estadísticas
        $totalEvaluaciones = EvaluacionDesempenio::count();
        $promedioGeneral = number_format(EvaluacionDesempenio::avg('puntuacion') ?? 0, 1);
        $pendientes = EvaluacionDesempenio::where('estado', 'pendiente')->count();
        $esteMes = EvaluacionDesempenio::whereMonth('fecha_evaluacion', now()->month)
            ->whereYear('fecha_evaluacion', now()->year)
            ->count();
        
        return view('evaluaciones.index', compact('evaluaciones', 'empleados', 'totalEvaluaciones', 'promedioGeneral', 'pendientes', 'esteMes'));
    }

    public function create(): View
    {
        $empleados = Empleado::where('estado', 'activo')->orderBy('nombre')->get();
        return view('evaluaciones.create', compact('empleados'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'empleado_id' => 'required|exists:empleados,id',
            'periodo' => 'required|string',
            'fecha_evaluacion' => 'required|date',
            'evaluador' => 'required|string',
            'puntuacion' => 'required|numeric|min:0|max:100',
            'fortalezas' => 'nullable|string',
            'areas_mejora' => 'nullable|string',
            'objetivos' => 'nullable|string',
            'comentarios' => 'nullable|string',
        ]);

        $validated['evaluador_id'] = Auth::id();
        $validated['estado'] = 'completada';

        EvaluacionDesempenio::create($validated);

        return redirect()->route('evaluaciones.index')->with('success', 'Evaluación creada correctamente');
    }

    public function show(EvaluacionDesempenio $evaluacion): View
    {
        $evaluacion->load('empleado', 'evaluador');
        return view('evaluaciones.show', compact('evaluacion'));
    }

    public function edit(EvaluacionDesempenio $evaluacion): View
    {
        $empleados = Empleado::where('estado', 'activo')->orderBy('nombre')->get();
        return view('evaluaciones.edit', compact('evaluacion', 'empleados'));
    }

    public function update(Request $request, EvaluacionDesempenio $evaluacion)
    {
        $validated = $request->validate([
            'empleado_id' => 'required|exists:empleados,id',
            'periodo' => 'required|string',
            'fecha_evaluacion' => 'required|date',
            'evaluador' => 'required|string',
            'puntuacion' => 'required|numeric|min:0|max:100',
            'fortalezas' => 'nullable|string',
            'areas_mejora' => 'nullable|string',
            'objetivos' => 'nullable|string',
            'comentarios' => 'nullable|string',
        ]);

        $evaluacion->update($validated);

        return redirect()->route('evaluaciones.index')->with('success', 'Evaluación actualizada correctamente');
    }

    public function destroy(EvaluacionDesempenio $evaluacion)
    {
        $evaluacion->delete();
        return redirect()->route('evaluaciones.index')->with('success', 'Evaluación eliminada');
    }
}
