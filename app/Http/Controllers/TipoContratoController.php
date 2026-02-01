<?php

namespace App\Http\Controllers;

use App\Models\TipoContrato;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TipoContratoController extends Controller
{
    public function index(): View
    {
        $tiposContrato = TipoContrato::withCount('contratos')->paginate(15);
        return view('tipos-contrato.index', compact('tiposContrato'));
    }

    public function create(): View
    {
        return view('tipos-contrato.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:tipos_contrato',
            'descripcion' => 'nullable|string',
            'duracion_dias' => 'nullable|integer|min:1',
            'es_indefinido' => 'boolean',
            'requiere_renovacion' => 'boolean',
            'beneficios_descritos' => 'nullable|string',
        ]);

        $validated['es_indefinido'] = $request->has('es_indefinido');
        $validated['requiere_renovacion'] = $request->has('requiere_renovacion');
        
        TipoContrato::create($validated);

        return redirect()->route('tipos-contrato.index')->with('success', 'Tipo de contrato creado correctamente');
    }

    public function show(TipoContrato $tipos_contrato): View
    {
        $tipos_contrato->load('contratos');
        return view('tipos-contrato.show', ['tipoContrato' => $tipos_contrato]);
    }

    public function edit(TipoContrato $tipos_contrato): View
    {
        return view('tipos-contrato.edit', ['tipoContrato' => $tipos_contrato]);
    }

    public function update(Request $request, TipoContrato $tipos_contrato)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:tipos_contrato,nombre,' . $tipos_contrato->id,
            'descripcion' => 'nullable|string',
            'duracion_dias' => 'nullable|integer|min:1',
            'es_indefinido' => 'boolean',
            'requiere_renovacion' => 'boolean',
            'beneficios_descritos' => 'nullable|string',
        ]);

        $validated['es_indefinido'] = $request->has('es_indefinido');
        $validated['requiere_renovacion'] = $request->has('requiere_renovacion');

        $tipos_contrato->update($validated);

        return redirect()->route('tipos-contrato.index')->with('success', 'Tipo de contrato actualizado correctamente');
    }

    public function destroy(TipoContrato $tipos_contrato)
    {
        if ($tipos_contrato->contratos()->count() > 0) {
            return back()->with('error', 'No se puede eliminar un tipo de contrato con contratos asociados');
        }
        
        $tipos_contrato->delete();
        return redirect()->route('tipos-contrato.index')->with('success', 'Tipo de contrato eliminado');
    }
}
