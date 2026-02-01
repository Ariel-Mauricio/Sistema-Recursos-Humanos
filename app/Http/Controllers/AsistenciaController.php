<?php

namespace App\Http\Controllers;

use App\Models\RegistroAsistencia;
use App\Models\Empleado;
use App\Services\AsistenciaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AsistenciaController extends Controller
{
    protected $asistenciaService;

    public function __construct(AsistenciaService $asistenciaService)
    {
        $this->asistenciaService = $asistenciaService;
    }

    public function index(Request $request): View
    {
        $asistencias = RegistroAsistencia::with('empleado')
            ->latest('fecha')
            ->paginate(15);
        $empleados = Empleado::where('estado', 'activo')->get();
        
        // Estadísticas
        $registroHoy = RegistroAsistencia::whereDate('fecha', now()->toDateString())->count();
        $asistenciaMes = RegistroAsistencia::whereMonth('fecha', now()->month)
            ->whereYear('fecha', now()->year)
            ->whereNotNull('hora_entrada')
            ->count();
        $inasistenciasMes = Empleado::where('estado', 'activo')->count() - $asistenciaMes;
        $horasExtrasMes = 0; // TODO: Calcular horas extras
        
        return view('asistencia.index', compact('asistencias', 'empleados', 'registroHoy', 'asistenciaMes', 'inasistenciasMes', 'horasExtrasMes'));
    }

    public function create(): View
    {
        $empleados = Empleado::where('estado', 'activo')->orderBy('nombre')->get();
        return view('asistencia.create', compact('empleados'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'empleado_id' => 'required|exists:empleados,id',
            'fecha' => 'required|date',
            'hora_entrada' => 'nullable',
            'hora_salida' => 'nullable',
        ]);

        $data = [
            'empleado_id' => $validated['empleado_id'],
            'fecha' => $validated['fecha'],
        ];

        if (!empty($validated['hora_entrada'])) {
            $data['hora_entrada'] = $validated['fecha'] . ' ' . $validated['hora_entrada'] . ':00';
        }
        if (!empty($validated['hora_salida'])) {
            $data['hora_salida'] = $validated['fecha'] . ' ' . $validated['hora_salida'] . ':00';
        }

        RegistroAsistencia::create($data);

        return back()->with('success', 'Asistencia registrada correctamente');
    }

    public function destroy(RegistroAsistencia $registro)
    {
        $registro->delete();
        return back()->with('success', 'Registro eliminado');
    }

    public function show(RegistroAsistencia $registro): View
    {
        $registro->load('empleado');
        return view('asistencia.show', compact('registro'));
    }

    public function edit(RegistroAsistencia $registro): View
    {
        $empleados = Empleado::where('estado', 'activo')->orderBy('nombre')->get();
        return view('asistencia.edit', compact('registro', 'empleados'));
    }

    public function update(Request $request, RegistroAsistencia $registro)
    {
        $validated = $request->validate([
            'empleado_id' => 'required|exists:empleados,id',
            'fecha' => 'required|date',
            'hora_entrada' => 'nullable',
            'hora_salida' => 'nullable',
        ]);

        $data = [
            'empleado_id' => $validated['empleado_id'],
            'fecha' => $validated['fecha'],
        ];

        if (!empty($validated['hora_entrada'])) {
            $data['hora_entrada'] = $validated['fecha'] . ' ' . $validated['hora_entrada'] . ':00';
        }
        if (!empty($validated['hora_salida'])) {
            $data['hora_salida'] = $validated['fecha'] . ' ' . $validated['hora_salida'] . ':00';
        }

        $registro->update($data);

        return redirect()->route('asistencia.index')->with('success', 'Registro actualizado correctamente');
    }

    public function registrarEntrada(Request $request)
    {
        $empleado = Auth::user()->empleado ?? Empleado::where('email', Auth::user()->email)->first();
        $this->asistenciaService->registrarEntrada($empleado);
        return back()->with('success', 'Entrada registrada');
    }

    public function registrarSalida(Request $request)
    {
        $empleado = Auth::user()->empleado ?? Empleado::where('email', Auth::user()->email)->first();
        $this->asistenciaService->registrarSalida($empleado);
        return back()->with('success', 'Salida registrada');
    }

    /**
     * Marcar entrada rápida desde el dashboard
     */
    public function marcarEntradaRapida(Request $request)
    {
        $empleadoId = $request->input('empleado_id');
        
        // Si no se especifica empleado, usar el del usuario actual
        if (!$empleadoId) {
            $empleado = Auth::user()->empleado ?? Empleado::where('email', Auth::user()->email)->first();
        } else {
            $empleado = Empleado::find($empleadoId);
        }

        if (!$empleado) {
            return response()->json([
                'success' => false, 
                'message' => 'No se encontró el empleado asociado'
            ], 400);
        }

        // Verificar si ya tiene registro de entrada hoy
        $registroHoy = RegistroAsistencia::where('empleado_id', $empleado->id)
            ->whereDate('fecha', now()->toDateString())
            ->first();

        if ($registroHoy && $registroHoy->hora_entrada) {
            return response()->json([
                'success' => false,
                'message' => 'Ya se registró entrada para hoy a las ' . date('H:i', strtotime($registroHoy->hora_entrada))
            ], 400);
        }

        if (!$registroHoy) {
            $registroHoy = RegistroAsistencia::create([
                'empleado_id' => $empleado->id,
                'fecha' => now()->toDateString(),
                'hora_entrada' => now(),
            ]);
        } else {
            $registroHoy->update(['hora_entrada' => now()]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Entrada registrada a las ' . now()->format('H:i'),
            'hora' => now()->format('H:i:s')
        ]);
    }

    /**
     * Marcar salida rápida desde el dashboard
     */
    public function marcarSalidaRapida(Request $request)
    {
        $empleadoId = $request->input('empleado_id');
        
        if (!$empleadoId) {
            $empleado = Auth::user()->empleado ?? Empleado::where('email', Auth::user()->email)->first();
        } else {
            $empleado = Empleado::find($empleadoId);
        }

        if (!$empleado) {
            return response()->json([
                'success' => false, 
                'message' => 'No se encontró el empleado asociado'
            ], 400);
        }

        $registroHoy = RegistroAsistencia::where('empleado_id', $empleado->id)
            ->whereDate('fecha', now()->toDateString())
            ->first();

        if (!$registroHoy) {
            return response()->json([
                'success' => false,
                'message' => 'No hay registro de entrada para hoy'
            ], 400);
        }

        if ($registroHoy->hora_salida) {
            return response()->json([
                'success' => false,
                'message' => 'Ya se registró salida para hoy a las ' . date('H:i', strtotime($registroHoy->hora_salida))
            ], 400);
        }

        $registroHoy->update(['hora_salida' => now()]);

        // Calcular horas trabajadas
        $entrada = \Carbon\Carbon::parse($registroHoy->hora_entrada);
        $salida = now();
        $horasTrabajadas = $entrada->diffInHours($salida);
        $minutos = $entrada->diff($salida)->i;

        return response()->json([
            'success' => true,
            'message' => "Salida registrada a las " . now()->format('H:i') . ". Trabajaste {$horasTrabajadas}h {$minutos}m",
            'hora' => now()->format('H:i:s'),
            'horas_trabajadas' => "{$horasTrabajadas}h {$minutos}m"
        ]);
    }

    /**
     * Estado de asistencia del día actual
     */
    public function estadoHoy(Request $request)
    {
        $empleadoId = $request->input('empleado_id');
        
        if (!$empleadoId) {
            $empleado = Auth::user()->empleado ?? Empleado::where('email', Auth::user()->email)->first();
        } else {
            $empleado = Empleado::find($empleadoId);
        }

        if (!$empleado) {
            return response()->json([
                'tiene_entrada' => false,
                'tiene_salida' => false,
                'hora_entrada' => null,
                'hora_salida' => null
            ]);
        }

        $registroHoy = RegistroAsistencia::where('empleado_id', $empleado->id)
            ->whereDate('fecha', now()->toDateString())
            ->first();

        return response()->json([
            'tiene_entrada' => $registroHoy ? !is_null($registroHoy->hora_entrada) : false,
            'tiene_salida' => $registroHoy ? !is_null($registroHoy->hora_salida) : false,
            'hora_entrada' => $registroHoy && $registroHoy->hora_entrada ? date('H:i', strtotime($registroHoy->hora_entrada)) : null,
            'hora_salida' => $registroHoy && $registroHoy->hora_salida ? date('H:i', strtotime($registroHoy->hora_salida)) : null,
        ]);
    }

    public function reporte(Request $request): View
    {
        $mes = $request->mes ?? now()->month;
        $anio = $request->anio ?? now()->year;
        $empleadoId = $request->empleado_id;

        $registros = RegistroAsistencia::whereMonth('fecha', $mes)
            ->whereYear('fecha', $anio);

        if ($empleadoId) {
            $registros->where('empleado_id', $empleadoId);
        }

        return view('asistencia.reporte', [
            'registros' => $registros->paginate(30),
            'mes' => $mes,
            'anio' => $anio,
        ]);
    }
}
