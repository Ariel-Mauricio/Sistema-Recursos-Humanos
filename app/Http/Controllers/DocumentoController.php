<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class DocumentoController extends Controller
{
    public function index(Request $request): View
    {
        $query = Documento::with('empleado');

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('empleado')) {
            $termino = $request->empleado;
            $query->whereHas('empleado', function($q) use ($termino) {
                $q->where('nombre', 'like', "%$termino%")
                  ->orWhere('cedula', 'like', "%$termino%");
            });
        }

        $documentos = $query->orderBy('created_at', 'desc')->paginate(20);
        $empleados = Empleado::where('estado', 'activo')->get();
        
        return view('documentos.index', [
            'documentos' => $documentos,
            'empleados' => $empleados
        ]);
    }

    public function subir(Request $request)
    {
        $validated = $request->validate([
            'empleado_id' => 'required|exists:empleados,id',
            'descripcion' => 'required|string',
            'tipo' => 'required|string',
            'archivo' => 'required|file|max:10000',
            'fecha_vencimiento' => 'nullable|date',
        ]);

        if ($request->hasFile('archivo')) {
            $ruta = $request->file('archivo')->store('documentos', 'public');
            $validated['archivo'] = $ruta;
        }

        Documento::create($validated);

        return back()->with('success', 'Documento subido correctamente');
    }

    public function show(Documento $documento): View
    {
        $documento->load('empleado');
        return view('documentos.show', ['documento' => $documento]);
    }

    public function descargar(Documento $documento)
    {
        return Storage::disk('public')->download($documento->archivo);
    }
}
