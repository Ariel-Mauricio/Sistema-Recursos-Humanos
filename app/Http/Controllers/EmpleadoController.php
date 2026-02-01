<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Departamento;
use App\Models\Cargo;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controlador de Empleados
 */
class EmpleadoController extends Controller
{
    /**
     * Listar empleados
     */
    public function index(Request $request): View
    {
        $query = Empleado::with(['departamentoArea', 'cargo', 'supervisor']);

        // Filtros
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('departamento_id')) {
            $query->where('departamento_id', $request->departamento_id);
        }

        if ($request->filled('buscar')) {
            $termino = $request->buscar;
            $query->where(function ($q) use ($termino) {
                $q->where('nombre', 'like', "%$termino%")
                    ->orWhere('apellido', 'like', "%$termino%")
                    ->orWhere('cedula', 'like', "%$termino%")
                    ->orWhere('email', 'like', "%$termino%");
            });
        }

        $empleados = $query->paginate(15);
        $departamentos = Departamento::activos()->get();

        return view('empleados.index', [
            'empleados' => $empleados,
            'departamentos' => $departamentos,
        ]);
    }

    /**
     * Crear empleado
     */
    public function create(): View
    {
        $departamentos = Departamento::all();
        $cargos = Cargo::all();
        $tiposContrato = \App\Models\TipoContrato::all();
        $supervisores = Empleado::where('estado', 'activo')->get();

        return view('empleados.create', [
            'departamentos' => $departamentos,
            'cargos' => $cargos,
            'tiposContrato' => $tiposContrato,
            'supervisores' => $supervisores,
        ]);
    }

    /**
     * Guardar empleado
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cedula' => 'required|unique:empleados|string|max:20',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'required|email|unique:empleados',
            'telefono' => 'nullable|string|max:20',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required|in:M,F,Otro',
            'estado_civil' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'departamento_id' => 'required|exists:departamentos,id',
            'cargo_id' => 'required|exists:cargos,id',
            'tipo_contrato_id' => 'required|exists:tipos_contrato,id',
            'salario_base' => 'required|numeric|min:0',
            'fecha_inicio' => 'required|date',
            'supervisor_id' => 'nullable|exists:empleados,id',
        ]);

        // El checkbox envía 'on' cuando está marcado, o no envía nada
        $validated['estado'] = $request->has('estado') ? 'activo' : 'inactivo';
        
        // Mapear fecha_inicio a fecha_ingreso (campo de la BD)
        $validated['fecha_ingreso'] = $validated['fecha_inicio'];
        $fechaInicio = $validated['fecha_inicio']; // Guardar para el contrato
        unset($validated['fecha_inicio']);

        $empleado = Empleado::create($validated);

        // Crear contrato asociado
        $empleado->contratos()->create([
            'tipo_contrato_id' => $validated['tipo_contrato_id'],
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => now()->addYears(1),
            'salario' => $validated['salario_base'],
            'es_vigente' => true,
        ]);

        return redirect()
            ->route('empleados.show', $empleado)
            ->with('success', 'Empleado creado correctamente');
    }

    /**
     * Ver detalle de empleado
     */
    public function show(Empleado $empleado): View
    {
        $empleado->load([
            'departamentoArea',
            'cargo',
            'supervisor',
            'contratos',
            'nominas',
            'evaluaciones',
            'registrosAsistencia',
            'solicitudesVacaciones',
        ]);

        $estadisticas = [
            'antiguedad' => $empleado->antiguedad,
            'edad' => $empleado->edad,
            'dias_vacaciones_disponibles' => $empleado->getDiasVacacionesDisponibles(),
            'desempenio_promedio' => $empleado->evaluaciones()->avg('calificacion_general') ?? 0,
        ];

        return view('empleados.show', [
            'empleado' => $empleado,
            'estadisticas' => $estadisticas,
        ]);
    }

    /**
     * Editar empleado
     */
    public function edit(Empleado $empleado): View
    {
        $departamentos = Departamento::all();
        $cargos = Cargo::all();
        $supervisores = Empleado::where('estado', 'activo')
            ->where('id', '!=', $empleado->id)
            ->get();

        return view('empleados.edit', [
            'empleado' => $empleado,
            'departamentos' => $departamentos,
            'cargos' => $cargos,
            'supervisores' => $supervisores,
        ]);
    }

    /**
     * Actualizar empleado
     */
    public function update(Request $request, Empleado $empleado): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'celular' => 'required|string|max:20',
            'fecha_nacimiento' => 'required|date',
            'departamento_id' => 'required|exists:departamentos,id',
            'cargo_id' => 'required|exists:cargos,id',
            'salario_base' => 'required|numeric|min:0',
            'numero_cuenta' => 'nullable|string|max:30',
            'banco' => 'nullable|string|max:100',
            'estado' => 'required|in:activo,suspendido,desvinculado,licencia',
        ]);

        $empleado->update($validated);

        return redirect()
            ->route('empleados.show', $empleado)
            ->with('success', 'Empleado actualizado correctamente');
    }

    /**
     * Eliminar empleado
     */
    public function destroy(Empleado $empleado): RedirectResponse
    {
        $empleado->delete();

        return redirect()
            ->route('empleados.index')
            ->with('success', 'Empleado eliminado correctamente');
    }
}
