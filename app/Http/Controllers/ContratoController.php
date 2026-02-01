<?php

namespace App\Http\Controllers;

use App\Models\Contrato;
use App\Models\Empleado;
use App\Models\TipoContrato;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContratoController extends Controller
{
    public function index(Request $request): View
    {
        $contratos = Contrato::with(['empleado', 'tipoContrato'])
            ->when($request->tipo_contrato_id, fn($q) => $q->where('tipo_contrato_id', $request->tipo_contrato_id))
            ->when($request->estado, fn($q) => $q->where('estado', $request->estado))
            ->latest()
            ->paginate(15);
        
        $tiposContrato = TipoContrato::all();
        $empleados = Empleado::where('estado', 'activo')->orderBy('nombre')->get();
        
        // Estadísticas
        $totalContratos = Contrato::count();
        $contratosActivos = Contrato::where('estado', 'activo')->count();
        $contratosPorVencer = Contrato::where('estado', 'activo')
            ->where('fecha_fin', '<=', now()->addDays(30))
            ->where('fecha_fin', '>=', now())
            ->count();
        $contratosVencidos = Contrato::where('fecha_fin', '<', now())->count();
        
        return view('contratos.index', compact('contratos', 'tiposContrato', 'empleados', 'totalContratos', 'contratosActivos', 'contratosPorVencer', 'contratosVencidos'));
    }

    public function create(): View
    {
        $empleados = Empleado::where('estado', 'activo')->orderBy('nombre')->get();
        $tiposContrato = TipoContrato::all();
        return view('contratos.create', compact('empleados', 'tiposContrato'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'empleado_id' => 'required|exists:empleados,id',
            'tipo_contrato_id' => 'required|exists:tipos_contrato,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'salario_base' => 'required|numeric|min:0',
            'cargo' => 'nullable|string|max:100',
            'departamento' => 'nullable|string|max:100',
            'jornada_laboral' => 'nullable|string|max:50',
            'observaciones' => 'nullable|string',
        ]);

        $validated['estado'] = 'activo';

        Contrato::create($validated);

        return redirect()->route('contratos.index')->with('success', 'Contrato creado correctamente');
    }

    public function show(Contrato $contrato): View
    {
        $contrato->load('empleado', 'tipoContrato', 'anexos', 'cambiosSalariales');
        return view('contratos.show', compact('contrato'));
    }

    public function edit(Contrato $contrato): View
    {
        $empleados = Empleado::where('estado', 'activo')->orderBy('nombre')->get();
        $tiposContrato = TipoContrato::all();
        return view('contratos.edit', compact('contrato', 'empleados', 'tiposContrato'));
    }

    public function update(Request $request, Contrato $contrato)
    {
        $validated = $request->validate([
            'empleado_id' => 'required|exists:empleados,id',
            'tipo_contrato_id' => 'required|exists:tipos_contrato,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'salario_base' => 'required|numeric|min:0',
            'cargo' => 'nullable|string|max:100',
            'departamento' => 'nullable|string|max:100',
            'jornada_laboral' => 'nullable|string|max:50',
            'estado' => 'required|in:activo,finalizado,cancelado',
            'observaciones' => 'nullable|string',
        ]);

        $contrato->update($validated);

        return redirect()->route('contratos.index')->with('success', 'Contrato actualizado correctamente');
    }

    public function destroy(Contrato $contrato)
    {
        $contrato->delete();
        return redirect()->route('contratos.index')->with('success', 'Contrato eliminado');
    }
}
