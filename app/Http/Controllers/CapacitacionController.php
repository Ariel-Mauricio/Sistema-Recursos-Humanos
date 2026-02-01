<?php

namespace App\Http\Controllers;

use App\Models\Capacitacion;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CapacitacionController extends Controller
{
    public function index(Request $request): View
    {
        $capacitaciones = Capacitacion::query()
            ->when($request->q, fn($q) => $q->where('nombre', 'like', '%' . $request->q . '%'))
            ->when($request->tipo, fn($q) => $q->where('tipo', $request->tipo))
            ->when($request->estado, fn($q) => $q->where('estado', $request->estado))
            ->when($request->desde, fn($q) => $q->where('fecha_inicio', '>=', $request->desde))
            ->when($request->hasta, fn($q) => $q->where('fecha_fin', '<=', $request->hasta))
            ->latest('fecha_inicio')
            ->paginate(15);
        
        // Estadísticas
        $totalCapacitaciones = Capacitacion::count();
        $completadas = Capacitacion::where('estado', 'completada')->count();
        $enCurso = Capacitacion::where('estado', 'en_curso')->count();
        $participantes = 0; // TODO: Contar participantes si hay tabla pivote
        
        return view('capacitaciones.index', compact('capacitaciones', 'totalCapacitaciones', 'completadas', 'enCurso', 'participantes'));
    }

    public function create(): View
    {
        $empleados = Empleado::where('estado', 'activo')->orderBy('nombre')->get();
        return view('capacitaciones.create', compact('empleados'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo' => 'required|in:presencial,virtual,mixta',
            'categoria' => 'nullable|string',
            'duracion_horas' => 'required|integer|min:1',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'hora_inicio' => 'nullable',
            'hora_fin' => 'nullable',
            'instructor' => 'nullable|string|max:255',
            'proveedor' => 'nullable|string|max:255',
            'lugar' => 'nullable|string|max:255',
            'cupo_maximo' => 'nullable|integer|min:1',
            'costo' => 'nullable|numeric|min:0',
            'estado' => 'required|in:programada,en_curso,completada,cancelada',
            'requisitos' => 'nullable|string',
            'materiales' => 'nullable|string',
            'participantes' => 'nullable|array',
        ]);

        $capacitacion = Capacitacion::create($validated);

        // Asociar participantes si existe la relación
        if ($request->has('participantes') && method_exists($capacitacion, 'empleados')) {
            $capacitacion->empleados()->sync($request->participantes);
        }

        return redirect()->route('capacitaciones.index')->with('success', 'Capacitación creada correctamente');
    }

    public function show(Capacitacion $capacitacion): View
    {
        if (method_exists($capacitacion, 'empleados')) {
            $capacitacion->load('empleados');
        }
        return view('capacitaciones.show', compact('capacitacion'));
    }

    public function edit(Capacitacion $capacitacion): View
    {
        $empleados = Empleado::where('estado', 'activo')->orderBy('nombre')->get();
        return view('capacitaciones.edit', compact('capacitacion', 'empleados'));
    }

    public function update(Request $request, Capacitacion $capacitacion)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo' => 'required|in:presencial,virtual,mixta',
            'categoria' => 'nullable|string',
            'duracion_horas' => 'required|integer|min:1',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'hora_inicio' => 'nullable',
            'hora_fin' => 'nullable',
            'instructor' => 'nullable|string|max:255',
            'proveedor' => 'nullable|string|max:255',
            'lugar' => 'nullable|string|max:255',
            'cupo_maximo' => 'nullable|integer|min:1',
            'costo' => 'nullable|numeric|min:0',
            'estado' => 'required|in:programada,en_curso,completada,cancelada',
            'requisitos' => 'nullable|string',
            'materiales' => 'nullable|string',
            'participantes' => 'nullable|array',
        ]);

        $capacitacion->update($validated);

        // Actualizar participantes si existe la relación
        if ($request->has('participantes') && method_exists($capacitacion, 'empleados')) {
            $capacitacion->empleados()->sync($request->participantes);
        }

        return redirect()->route('capacitaciones.index')->with('success', 'Capacitación actualizada correctamente');
    }

    public function destroy(Capacitacion $capacitacion)
    {
        $capacitacion->delete();
        return redirect()->route('capacitaciones.index')->with('success', 'Capacitación eliminada');
    }
}
