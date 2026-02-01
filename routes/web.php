<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\NominaController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\VacacionesController;
use App\Http\Controllers\EvaluacionController;
use App\Http\Controllers\ContratoController;
use App\Http\Controllers\CapacitacionController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\CargoController;
use App\Http\Controllers\TipoContratoController;
use App\Http\Controllers\BusquedaController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\ActividadController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Búsqueda Global
    Route::get('/buscar', [BusquedaController::class, 'buscar'])->name('buscar');

    // Exportaciones Excel
    Route::prefix('export')->name('export.')->group(function () {
        Route::get('empleados/excel', [ExportController::class, 'empleadosExcel'])->name('empleados.excel');
        Route::get('empleados/pdf', [ExportController::class, 'empleadosPdf'])->name('empleados.pdf');
        Route::get('empleado/{empleado}/pdf', [ExportController::class, 'empleadoPdf'])->name('empleado.pdf');
        Route::get('nominas/excel', [ExportController::class, 'nominasExcel'])->name('nominas.excel');
        Route::get('nominas/pdf', [ExportController::class, 'nominasPdf'])->name('nominas.pdf');
        Route::get('nomina/{nomina}/pdf', [ExportController::class, 'nominaPdf'])->name('nomina.pdf');
        Route::get('asistencia/excel', [ExportController::class, 'asistenciaExcel'])->name('asistencia.excel');
        Route::get('asistencia/pdf', [ExportController::class, 'asistenciaPdf'])->name('asistencia.pdf');
        Route::get('contratos/excel', [ExportController::class, 'contratosExcel'])->name('contratos.excel');
        Route::get('contratos/pdf', [ExportController::class, 'contratosPdf'])->name('contratos.pdf');
    });

    // Calendario
    Route::get('/calendario', [CalendarioController::class, 'index'])->name('calendario.index');
    Route::get('/calendario/eventos', [CalendarioController::class, 'eventos'])->name('calendario.eventos');

    // Log de Actividades
    Route::get('/actividades', [ActividadController::class, 'index'])->name('actividades.index');

    // Marcar asistencia rápida desde dashboard
    Route::post('/asistencia/marcar-entrada', [AsistenciaController::class, 'marcarEntradaRapida'])->name('asistencia.marcar-entrada');
    Route::post('/asistencia/marcar-salida', [AsistenciaController::class, 'marcarSalidaRapida'])->name('asistencia.marcar-salida');
    Route::get('/asistencia/estado-hoy', [AsistenciaController::class, 'estadoHoy'])->name('asistencia.estado-hoy');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Empleados - CRUD completo
    Route::resource('empleados', EmpleadoController::class);

    // Departamentos
    Route::resource('departamentos', DepartamentoController::class);
    
    // Cargos
    Route::resource('cargos', CargoController::class);
    
    // Tipos de Contrato
    Route::resource('tipos-contrato', TipoContratoController::class);

    // Nómina
    Route::group(['prefix' => 'nomina'], function () {
        Route::get('/', [NominaController::class, 'index'])->name('nomina.index');
        Route::get('crear', [NominaController::class, 'create'])->name('nomina.create');
        Route::post('/', [NominaController::class, 'store'])->name('nomina.store');
        Route::post('generar', [NominaController::class, 'generarMensuales'])->name('nomina.generar');
        Route::get('{nomina}', [NominaController::class, 'show'])->name('nomina.show');
        Route::get('{nomina}/editar', [NominaController::class, 'edit'])->name('nomina.edit');
        Route::put('{nomina}', [NominaController::class, 'update'])->name('nomina.update');
        Route::post('{nomina}/aprobar', [NominaController::class, 'aprobar'])->name('nomina.aprobar');
        Route::post('{nomina}/pagar', [NominaController::class, 'registrarPago'])->name('nomina.pagar');
        Route::post('generar-mensuales', [NominaController::class, 'generarMensuales'])->name('nomina.generar-mensuales');
    });

    // Asistencia
    Route::group(['prefix' => 'asistencia'], function () {
        Route::get('/', [AsistenciaController::class, 'index'])->name('asistencia.index');
        Route::get('crear', [AsistenciaController::class, 'create'])->name('asistencia.create');
        Route::get('reporte', [AsistenciaController::class, 'reporte'])->name('asistencia.reporte');
        Route::post('/', [AsistenciaController::class, 'store'])->name('asistencia.store');
        Route::post('entrada', [AsistenciaController::class, 'registrarEntrada'])->name('asistencia.entrada');
        Route::post('salida', [AsistenciaController::class, 'registrarSalida'])->name('asistencia.salida');
        Route::get('{registro}', [AsistenciaController::class, 'show'])->name('asistencia.show');
        Route::get('{registro}/editar', [AsistenciaController::class, 'edit'])->name('asistencia.edit');
        Route::put('{registro}', [AsistenciaController::class, 'update'])->name('asistencia.update');
        Route::delete('{registro}', [AsistenciaController::class, 'destroy'])->name('asistencia.destroy');
    });

    // Vacaciones
    Route::group(['prefix' => 'vacaciones'], function () {
        Route::get('/', [VacacionesController::class, 'index'])->name('vacaciones.index');
        Route::get('crear', [VacacionesController::class, 'create'])->name('vacaciones.create');
        Route::post('/', [VacacionesController::class, 'store'])->name('vacaciones.store');
        Route::get('{solicitud}', [VacacionesController::class, 'show'])->name('vacaciones.show');
        Route::get('{solicitud}/editar', [VacacionesController::class, 'edit'])->name('vacaciones.edit');
        Route::put('{solicitud}', [VacacionesController::class, 'update'])->name('vacaciones.update');
        Route::delete('{solicitud}', [VacacionesController::class, 'destroy'])->name('vacaciones.destroy');
        Route::post('{solicitud}/aprobar', [VacacionesController::class, 'aprobar'])->name('vacaciones.aprobar');
        Route::post('{solicitud}/rechazar', [VacacionesController::class, 'rechazar'])->name('vacaciones.rechazar');
    });

    // Evaluaciones
    Route::group(['prefix' => 'evaluaciones'], function () {
        Route::get('/', [EvaluacionController::class, 'index'])->name('evaluaciones.index');
        Route::get('crear', [EvaluacionController::class, 'create'])->name('evaluaciones.create');
        Route::post('/', [EvaluacionController::class, 'store'])->name('evaluaciones.store');
        Route::get('{evaluacion}', [EvaluacionController::class, 'show'])->name('evaluaciones.show');
        Route::get('{evaluacion}/editar', [EvaluacionController::class, 'edit'])->name('evaluaciones.edit');
        Route::put('{evaluacion}', [EvaluacionController::class, 'update'])->name('evaluaciones.update');
        Route::delete('{evaluacion}', [EvaluacionController::class, 'destroy'])->name('evaluaciones.destroy');
    });

    // Contratos
    Route::group(['prefix' => 'contratos'], function () {
        Route::get('/', [ContratoController::class, 'index'])->name('contratos.index');
        Route::get('crear', [ContratoController::class, 'create'])->name('contratos.create');
        Route::post('/', [ContratoController::class, 'store'])->name('contratos.store');
        Route::get('{contrato}', [ContratoController::class, 'show'])->name('contratos.show');
        Route::get('{contrato}/editar', [ContratoController::class, 'edit'])->name('contratos.edit');
        Route::put('{contrato}', [ContratoController::class, 'update'])->name('contratos.update');
        Route::delete('{contrato}', [ContratoController::class, 'destroy'])->name('contratos.destroy');
    });

    // Capacitaciones
    Route::group(['prefix' => 'capacitaciones'], function () {
        Route::get('/', [CapacitacionController::class, 'index'])->name('capacitaciones.index');
        Route::get('crear', [CapacitacionController::class, 'create'])->name('capacitaciones.create');
        Route::post('/', [CapacitacionController::class, 'store'])->name('capacitaciones.store');
        Route::get('{capacitacion}', [CapacitacionController::class, 'show'])->name('capacitaciones.show');
        Route::get('{capacitacion}/editar', [CapacitacionController::class, 'edit'])->name('capacitaciones.edit');
        Route::put('{capacitacion}', [CapacitacionController::class, 'update'])->name('capacitaciones.update');
        Route::delete('{capacitacion}', [CapacitacionController::class, 'destroy'])->name('capacitaciones.destroy');
    });

    // Documentos
    Route::group(['prefix' => 'documentos'], function () {
        Route::get('/', [DocumentoController::class, 'index'])->name('documentos.index');
        Route::post('subir', [DocumentoController::class, 'subir'])->name('documentos.subir');
        Route::get('{documento}', [DocumentoController::class, 'show'])->name('documentos.show');
        Route::get('{documento}/descargar', [DocumentoController::class, 'descargar'])->name('documentos.descargar');
    });

    // Reportes
    Route::group(['prefix' => 'reportes'], function () {
        Route::get('/', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('empleados', [ReporteController::class, 'reporteEmpleados'])->name('reportes.empleados');
        Route::get('nomina', [ReporteController::class, 'reporteNomina'])->name('reportes.nomina');
        Route::get('asistencia', [ReporteController::class, 'reporteAsistencia'])->name('reportes.asistencia');
        Route::get('vacaciones', [ReporteController::class, 'reporteAsistencia'])->name('reportes.vacaciones');
        Route::get('evaluaciones', [ReporteController::class, 'reporteAsistencia'])->name('reportes.evaluaciones');
        Route::get('contratos', [ReporteController::class, 'reporteAsistencia'])->name('reportes.contratos');
    });

    // Configuración
    Route::group(['prefix' => 'configuracion'], function () {
        Route::get('/', [ConfiguracionController::class, 'index'])->name('configuracion.index');
        Route::put('/parametros', [ConfiguracionController::class, 'actualizarParametros'])->name('parametros.actualizar');
        Route::post('/parametro', [ConfiguracionController::class, 'actualizarParametro'])->name('configuracion.actualizarParametro');
    });
});

require __DIR__.'/auth.php';
