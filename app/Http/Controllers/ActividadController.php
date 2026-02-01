<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActividadController extends Controller
{
    public function index(Request $request): View
    {
        $query = Auditoria::with('usuario')->latest();
        
        // Filtro por tipo de acción
        if ($request->filled('accion')) {
            $query->where('accion', $request->accion);
        }
        
        // Filtro por fecha
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }
        
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }
        
        // Filtro por usuario
        if ($request->filled('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }
        
        $actividades = $query->paginate(20);
        
        $usuarios = \App\Models\User::all();
        
        return view('actividades.index', compact('actividades', 'usuarios'));
    }
}
