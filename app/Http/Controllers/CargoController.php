<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CargoController extends Controller
{
    public function index(): View
    {
        $cargos = Cargo::withCount('empleados')->paginate(15);
        return view('cargos.index', compact('cargos'));
    }

    public function create(): View
    {
        return view('cargos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:cargos',
            'descripcion' => 'nullable|string',
            'salario_minimo' => 'nullable|numeric|min:0',
            'salario_maximo' => 'nullable|numeric|min:0|gte:salario_minimo',
            'nivel_jerarquico' => 'nullable|integer|min:1|max:10',
            'requiere_titulo' => 'boolean',
        ]);

        $validated['estado'] = 'activo';
        $validated['requiere_titulo'] = $request->has('requiere_titulo');
        
        Cargo::create($validated);

        return redirect()->route('cargos.index')->with('success', 'Cargo creado correctamente');
    }

    public function show(Cargo $cargo): View
    {
        $cargo->load('empleados');
        return view('cargos.show', compact('cargo'));
    }

    public function edit(Cargo $cargo): View
    {
        return view('cargos.edit', compact('cargo'));
    }

    public function update(Request $request, Cargo $cargo)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:cargos,nombre,' . $cargo->id,
            'descripcion' => 'nullable|string',
            'salario_minimo' => 'nullable|numeric|min:0',
            'salario_maximo' => 'nullable|numeric|min:0|gte:salario_minimo',
            'nivel_jerarquico' => 'nullable|integer|min:1|max:10',
            'requiere_titulo' => 'boolean',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $validated['requiere_titulo'] = $request->has('requiere_titulo');

        $cargo->update($validated);

        return redirect()->route('cargos.index')->with('success', 'Cargo actualizado correctamente');
    }

    public function destroy(Cargo $cargo)
    {
        if ($cargo->empleados()->count() > 0) {
            return back()->with('error', 'No se puede eliminar un cargo con empleados asignados');
        }
        
        $cargo->delete();
        return redirect()->route('cargos.index')->with('success', 'Cargo eliminado');
    }
}
