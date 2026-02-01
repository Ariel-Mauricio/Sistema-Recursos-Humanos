<?php

namespace App\Http\Controllers;

use App\Models\Nomina;
use App\Models\Empleado;
use App\Services\NominaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controlador de Nómina
 */
class NominaController extends Controller
{
    protected $nominaService;

    public function __construct(NominaService $nominaService)
    {
        $this->nominaService = $nominaService;
    }

    /**
     * Listar nóminas
     */
    public function index(Request $request): View
    {
        $query = Nomina::with('empleado');

        if ($request->filled('mes')) {
            $fecha = Carbon::createFromFormat('Y-m', $request->mes);
            $query->where('periodo_mes', $fecha->month)
                ->where('periodo_anio', $fecha->year);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('empleado')) {
            $termino = $request->empleado;
            $query->whereHas('empleado', function($q) use ($termino) {
                $q->where('nombre', 'like', "%$termino%")
                  ->orWhere('cedula', 'like', "%$termino%");
            });
        }

        $nominas = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('nomina.index', ['nominas' => $nominas]);
    }

    /**
     * Formulario para generar nóminas
     */
    public function create(): View
    {
        return view('nomina.create');
    }

    /**
     * Ver detalle de nómina
     */
    public function show(Nomina $nomina): View
    {
        $nomina->load(['empleado', 'detalles', 'aprobadaPor']);

        return view('nomina.show', ['nomina' => $nomina]);
    }

    /**
     * Generar nóminas mensuales
     */
    public function generarMensuales(Request $request): RedirectResponse
    {
        $mes = $request->mes ?? now()->month;
        $anio = $request->anio ?? now()->year;

        $nominas = $this->nominaService->generarNominasMensuales($mes, $anio);
        $cantidad = $nominas->count();

        return redirect()
            ->route('nomina.index')
            ->with('success', "Se generaron {$cantidad} nóminas exitosamente");
    }

    /**
     * Aprobar nómina
     */
    public function aprobar(Nomina $nomina): RedirectResponse
    {
        $this->nominaService->aprobarNomina($nomina, Auth::id());

        return back()
            ->with('success', 'Nómina aprobada correctamente');
    }

    /**
     * Registrar pago
     */
    public function registrarPago(Nomina $nomina): RedirectResponse
    {
        $this->nominaService->registrarPago($nomina);

        return back()
            ->with('success', 'Pago registrado correctamente');
    }
}
