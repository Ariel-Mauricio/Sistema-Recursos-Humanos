<?php

namespace App\Http\Controllers;

use App\Exports\EmpleadosExport;
use App\Exports\NominasExport;
use App\Exports\AsistenciaExport;
use App\Exports\ContratosExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Empleado;
use App\Models\Nomina;
use App\Models\RegistroAsistencia;
use App\Models\Contrato;

class ExportController extends Controller
{
    // ==================== EXCEL EXPORTS ====================
    
    public function empleadosExcel()
    {
        return Excel::download(new EmpleadosExport, 'empleados_' . date('Y-m-d') . '.xlsx');
    }

    public function nominasExcel(Request $request)
    {
        $mes = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);
        
        return Excel::download(new NominasExport($mes, $anio), 'nominas_' . date('Y-m-d') . '.xlsx');
    }

    public function asistenciaExcel(Request $request)
    {
        $fechaInicio = $request->get('fecha_inicio', now()->startOfMonth()->toDateString());
        $fechaFin = $request->get('fecha_fin', now()->toDateString());
        
        return Excel::download(new AsistenciaExport($fechaInicio, $fechaFin), 'asistencia_' . date('Y-m-d') . '.xlsx');
    }

    public function contratosExcel()
    {
        return Excel::download(new ContratosExport, 'contratos_' . date('Y-m-d') . '.xlsx');
    }

    // ==================== PDF EXPORTS ====================

    public function empleadosPdf()
    {
        $empleados = Empleado::with(['departamentoArea', 'cargo'])->get();
        
        $pdf = Pdf::loadView('exports.empleados-pdf', compact('empleados'));
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('empleados_' . date('Y-m-d') . '.pdf');
    }

    public function nominasPdf(Request $request)
    {
        $mes = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);
        
        $nominas = Nomina::with(['empleado', 'empleado.departamentoArea'])
            ->whereMonth('fecha_pago', $mes)
            ->whereYear('fecha_pago', $anio)
            ->get();
        
        $totalNeto = $nominas->sum('salario_neto');
        $totalDeducciones = $nominas->sum('deducciones');
        $totalBonificaciones = $nominas->sum('bonificaciones');
        
        $pdf = Pdf::loadView('exports.nominas-pdf', compact('nominas', 'mes', 'anio', 'totalNeto', 'totalDeducciones', 'totalBonificaciones'));
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('nominas_' . $mes . '_' . $anio . '.pdf');
    }

    public function asistenciaPdf(Request $request)
    {
        $fechaInicio = $request->get('fecha_inicio', now()->startOfMonth()->toDateString());
        $fechaFin = $request->get('fecha_fin', now()->toDateString());
        
        $asistencias = RegistroAsistencia::with(['empleado', 'empleado.departamentoArea'])
            ->whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->orderBy('fecha', 'desc')
            ->get();
        
        $pdf = Pdf::loadView('exports.asistencia-pdf', compact('asistencias', 'fechaInicio', 'fechaFin'));
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('asistencia_' . date('Y-m-d') . '.pdf');
    }

    public function contratosPdf()
    {
        $contratos = Contrato::with(['empleado', 'tipoContrato'])->get();
        
        $pdf = Pdf::loadView('exports.contratos-pdf', compact('contratos'));
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('contratos_' . date('Y-m-d') . '.pdf');
    }

    // ==================== SINGLE RECORD PDF ====================

    public function empleadoPdf(Empleado $empleado)
    {
        $empleado->load(['departamentoArea', 'cargo', 'contratos', 'nominas']);
        
        $pdf = Pdf::loadView('exports.empleado-single-pdf', compact('empleado'));
        
        return $pdf->download('empleado_' . $empleado->cedula . '.pdf');
    }

    public function nominaPdf(Nomina $nomina)
    {
        $nomina->load(['empleado', 'empleado.departamentoArea', 'empleado.cargo']);
        
        $pdf = Pdf::loadView('exports.nomina-single-pdf', compact('nomina'));
        
        return $pdf->download('nomina_' . $nomina->id . '.pdf');
    }
}
