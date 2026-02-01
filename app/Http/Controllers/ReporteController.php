<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Nomina;
use App\Models\RegistroAsistencia;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReporteController extends Controller
{
    public function index(): View
    {
        return view('reportes.index');
    }

    public function reporteEmpleados(Request $request): View
    {
        $empleados = Empleado::with('departamentoArea', 'cargo')->get();
        return view('reportes.empleados', ['empleados' => $empleados]);
    }

    public function reporteNomina(Request $request): View
    {
        $mes = $request->mes ?? now()->month;
        $anio = $request->anio ?? now()->year;

        $nominas = Nomina::where('periodo_mes', $mes)
            ->where('periodo_anio', $anio)
            ->with('empleado')
            ->get();

        $totalDevengado = $nominas->sum(function ($n) {
            return $n->sueldo_base + $n->horas_extra_valor + $n->bonos;
        });

        $totalDescuentos = $nominas->sum('total_descuentos');
        $totalNeto = $nominas->sum('sueldo_neto');

        return view('reportes.nomina', [
            'nominas' => $nominas,
            'totalDevengado' => $totalDevengado,
            'totalDescuentos' => $totalDescuentos,
            'totalNeto' => $totalNeto,
            'mes' => $mes,
            'anio' => $anio,
        ]);
    }

    public function reporteAsistencia(Request $request): View
    {
        $desde = $request->desde ?? now()->startOfMonth()->format('Y-m-d');
        $hasta = $request->hasta ?? now()->format('Y-m-d');

        $registros = RegistroAsistencia::whereBetween('fecha', [$desde, $hasta])
            ->with('empleado')
            ->orderBy('fecha', 'desc')
            ->get();

        return view('reportes.asistencia', [
            'registros' => $registros,
            'desde' => $desde,
            'hasta' => $hasta,
        ]);
    }
}
