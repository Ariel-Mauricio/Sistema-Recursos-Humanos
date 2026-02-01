@extends('layouts.app')

@section('title', 'Reportes - Sistema RRHH')
@section('page-title', 'Reportes del Sistema')

@section('content')
<p class="text-muted mb-4">Genera y descarga reportes del sistema</p>

<!-- Grid de Reportes -->
<div class="row g-4">
    <!-- Reporte Empleados -->
    <div class="col-lg-4 col-md-6">
        <div class="card h-100">
            <div class="card-body text-center py-5">
                <div class="rounded-circle mx-auto mb-4 d-flex align-items-center justify-content-center" 
                     style="width: 80px; height: 80px; background: linear-gradient(135deg, #3b82f6, #2563eb);">
                    <i class="bi bi-people-fill text-white" style="font-size: 2rem;"></i>
                </div>
                <h5 class="card-title">Reporte de Empleados</h5>
                <p class="text-muted">Listado completo de empleados con filtros avanzados</p>
                <a href="{{ route('reportes.empleados') }}" class="btn btn-primary">
                    <i class="bi bi-file-earmark-bar-graph me-1"></i>Generar
                </a>
            </div>
        </div>
    </div>

    <!-- Reporte Nómina -->
    <div class="col-lg-4 col-md-6">
        <div class="card h-100">
            <div class="card-body text-center py-5">
                <div class="rounded-circle mx-auto mb-4 d-flex align-items-center justify-content-center" 
                     style="width: 80px; height: 80px; background: linear-gradient(135deg, #10b981, #059669);">
                    <i class="bi bi-cash-stack text-white" style="font-size: 2rem;"></i>
                </div>
                <h5 class="card-title">Reporte de Nómina</h5>
                <p class="text-muted">Análisis mensual de nóminas y costos de personal</p>
                <a href="{{ route('reportes.nomina') }}" class="btn btn-success">
                    <i class="bi bi-download me-1"></i>Descargar
                </a>
            </div>
        </div>
    </div>

    <!-- Reporte Asistencia -->
    <div class="col-lg-4 col-md-6">
        <div class="card h-100">
            <div class="card-body text-center py-5">
                <div class="rounded-circle mx-auto mb-4 d-flex align-items-center justify-content-center" 
                     style="width: 80px; height: 80px; background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <i class="bi bi-clock-fill text-white" style="font-size: 2rem;"></i>
                </div>
                <h5 class="card-title">Reporte de Asistencia</h5>
                <p class="text-muted">Análisis de asistencia y puntualidad</p>
                <a href="{{ route('reportes.asistencia') }}" class="btn btn-warning">
                    <i class="bi bi-calendar-check me-1"></i>Generar
                </a>
            </div>
        </div>
    </div>

    <!-- Reporte Vacaciones -->
    <div class="col-lg-4 col-md-6">
        <div class="card h-100">
            <div class="card-body text-center py-5">
                <div class="rounded-circle mx-auto mb-4 d-flex align-items-center justify-content-center" 
                     style="width: 80px; height: 80px; background: linear-gradient(135deg, #ef4444, #dc2626);">
                    <i class="bi bi-calendar-heart text-white" style="font-size: 2rem;"></i>
                </div>
                <h5 class="card-title">Reporte de Vacaciones</h5>
                <p class="text-muted">Seguimiento de solicitudes y disponibilidad</p>
                <a href="{{ route('reportes.vacaciones') }}" class="btn btn-danger">
                    <i class="bi bi-file-pdf me-1"></i>Exportar PDF
                </a>
            </div>
        </div>
    </div>

    <!-- Reporte Evaluaciones -->
    <div class="col-lg-4 col-md-6">
        <div class="card h-100">
            <div class="card-body text-center py-5">
                <div class="rounded-circle mx-auto mb-4 d-flex align-items-center justify-content-center" 
                     style="width: 80px; height: 80px; background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                    <i class="bi bi-graph-up text-white" style="font-size: 2rem;"></i>
                </div>
                <h5 class="card-title">Reporte de Evaluaciones</h5>
                <p class="text-muted">Resultados de evaluaciones de desempeño</p>
                <a href="{{ route('reportes.evaluaciones') }}" class="btn btn-secondary">
                    <i class="bi bi-pie-chart me-1"></i>Ver Análisis
                </a>
            </div>
        </div>
    </div>

    <!-- Reporte Contratos -->
    <div class="col-lg-4 col-md-6">
        <div class="card h-100">
            <div class="card-body text-center py-5">
                <div class="rounded-circle mx-auto mb-4 d-flex align-items-center justify-content-center" 
                     style="width: 80px; height: 80px; background: linear-gradient(135deg, #14b8a6, #0d9488);">
                    <i class="bi bi-file-earmark-text text-white" style="font-size: 2rem;"></i>
                </div>
                <h5 class="card-title">Reporte de Contratos</h5>
                <p class="text-muted">Vencimientos y renovaciones pendientes</p>
                <a href="{{ route('reportes.contratos') }}" class="btn btn-info">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i>Exportar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
