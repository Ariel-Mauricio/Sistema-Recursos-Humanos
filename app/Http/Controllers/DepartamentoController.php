<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartamentoController extends Controller
{
    public function index(): View
    {
        $departamentos = Departamento::withCount('empleados')
            ->with('gerente')
            ->paginate(15);
        
        return view('departamentos.index', compact('departamentos'));
    }

    public function create(): View
    {
        $empleados = Empleado::where('estado', 'activo')->orderBy('nombre')->get();
        return view('departamentos.create', compact('empleados'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:departamentos',
            'descripcion' => 'nullable|string',
            'gerente_id' => 'nullable|exists:empleados,id',
            'presupuesto_anual' => 'nullable|numeric|min:0',
        ]);

        $validated['estado'] = 'activo';
        
        Departamento::create($validated);

        return redirect()->route('departamentos.index')->with('success', 'Departamento creado correctamente');
    }

    public function show(Departamento $departamento): View
    {
        $departamento->load(['empleados', 'gerente']);
        return view('departamentos.show', compact('departamento'));
    }

    public function edit(Departamento $departamento): View
    {
        $empleados = Empleado::where('estado', 'activo')->orderBy('nombre')->get();
        return view('departamentos.edit', compact('departamento', 'empleados'));
    }

    public function update(Request $request, Departamento $departamento)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:departamentos,nombre,' . $departamento->id,
            'descripcion' => 'nullable|string',
            'gerente_id' => 'nullable|exists:empleados,id',
            'presupuesto_anual' => 'nullable|numeric|min:0',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $departamento->update($validated);

        return redirect()->route('departamentos.index')->with('success', 'Departamento actualizado correctamente');
    }

    public function destroy(Departamento $departamento)
    {
        if ($departamento->empleados()->count() > 0) {
            return back()->with('error', 'No se puede eliminar un departamento con empleados asignados');
        }
        
        $departamento->delete();
        return redirect()->route('departamentos.index')->with('success', 'Departamento eliminado');
    }
}
