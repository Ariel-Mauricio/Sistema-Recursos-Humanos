<?php

namespace App\Http\Controllers;

use App\Models\SolicitudVacaciones;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VacacionesController extends Controller
{
    public function index(Request $request): View
    {
        $vacaciones = SolicitudVacaciones::with('empleado')
            ->when($request->empleado_id, fn($q) => $q->where('empleado_id', $request->empleado_id))
            ->when($request->estado, fn($q) => $q->where('estado', $request->estado))
            ->when($request->desde, fn($q) => $q->where('fecha_inicio', '>=', $request->desde))
            ->when($request->hasta, fn($q) => $q->where('fecha_fin', '<=', $request->hasta))
            ->latest()
            ->paginate(15);
        
        $empleados = Empleado::where('estado', 'activo')->orderBy('nombre')->get();
        
        // Estadísticas
        $pendientes = SolicitudVacaciones::where('estado', 'pendiente')->count();
        $aprobadas = SolicitudVacaciones::where('estado', 'aprobada')->count();
        $rechazadas = SolicitudVacaciones::where('estado', 'rechazada')->count();
        $enCurso = SolicitudVacaciones::where('estado', 'aprobada')
            ->where('fecha_inicio', '<=', now())
            ->where('fecha_fin', '>=', now())
            ->count();
        
        return view('vacaciones.index', compact('vacaciones', 'empleados', 'pendientes', 'aprobadas', 'rechazadas', 'enCurso'));
    }

    public function create(): View
    {
        $empleados = Empleado::where('estado', 'activo')->orderBy('nombre')->get();
        return view('vacaciones.create', compact('empleados'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'empleado_id' => 'required|exists:empleados,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'motivo' => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);

        $dias = \Carbon\Carbon::parse($validated['fecha_inicio'])->diffInDays(\Carbon\Carbon::parse($validated['fecha_fin'])) + 1;

        SolicitudVacaciones::create([
            'empleado_id' => $validated['empleado_id'],
            'fecha_inicio' => $validated['fecha_inicio'],
            'fecha_fin' => $validated['fecha_fin'],
            'dias_solicitados' => $dias,
            'motivo' => $validated['motivo'] ?? null,
            'observaciones' => $validated['observaciones'] ?? null,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('vacaciones.index')->with('success', 'Solicitud de vacaciones creada correctamente');
    }

    public function show(SolicitudVacaciones $solicitud): View
    {
        $solicitud->load('empleado');
        return view('vacaciones.show', compact('solicitud'));
    }

    public function edit(SolicitudVacaciones $solicitud): View
    {
        $empleados = Empleado::where('estado', 'activo')->orderBy('nombre')->get();
        return view('vacaciones.edit', compact('solicitud', 'empleados'));
    }

    public function update(Request $request, SolicitudVacaciones $solicitud)
    {
        $validated = $request->validate([
            'empleado_id' => 'required|exists:empleados,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'motivo' => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);

        $dias = \Carbon\Carbon::parse($validated['fecha_inicio'])->diffInDays(\Carbon\Carbon::parse($validated['fecha_fin'])) + 1;

        $solicitud->update([
            'empleado_id' => $validated['empleado_id'],
            'fecha_inicio' => $validated['fecha_inicio'],
            'fecha_fin' => $validated['fecha_fin'],
            'dias_solicitados' => $dias,
            'motivo' => $validated['motivo'] ?? null,
            'observaciones' => $validated['observaciones'] ?? null,
        ]);

        return redirect()->route('vacaciones.index')->with('success', 'Solicitud actualizada correctamente');
    }

    public function destroy(SolicitudVacaciones $solicitud)
    {
        $solicitud->delete();
        return redirect()->route('vacaciones.index')->with('success', 'Solicitud eliminada');
    }

    public function aprobar(SolicitudVacaciones $solicitud)
    {
        $solicitud->update([
            'estado' => 'aprobada',
            'aprobada_por' => Auth::id(),
            'fecha_aprobacion' => now(),
        ]);

        return back()->with('success', 'Solicitud aprobada');
    }

    public function rechazar(SolicitudVacaciones $solicitud, Request $request)
    {
        $solicitud->update([
            'estado' => 'rechazada',
            'motivo_rechazo' => $request->motivo_rechazo,
            'fecha_rechazada' => now(),
        ]);

        return back()->with('success', 'Solicitud rechazada');
    }
}
