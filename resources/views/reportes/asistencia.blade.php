@extends('layouts.app')

@section('title', 'Reporte de Asistencia')

@section('content')
<div class="page-header">
    <div>
        <h1>Reporte de Asistencia</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('reportes.index') }}">Reportes</a></li>
                <li class="breadcrumb-item active">Asistencia</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary" onclick="window.print()">
            <i class="bi bi-printer me-2"></i>Imprimir
        </button>
        <button class="btn btn-primary">
            <i class="bi bi-download me-2"></i>Exportar Excel
        </button>
    </div>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('reportes.asistencia') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Fecha Desde</label>
                <input type="date" name="desde" class="form-control" value="{{ request('desde', now()->startOfMonth()->format('Y-m-d')) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha Hasta</label>
                <input type="date" name="hasta" class="form-control" value="{{ request('hasta', now()->format('Y-m-d')) }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="kpi-card primary">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $registros->count() ?? 0 }}</div>
                    <div class="kpi-label">Total Registros</div>
                </div>
                <div class="kpi-icon primary">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $registros->whereNotNull('hora_entrada')->count() ?? 0 }}</div>
                    <div class="kpi-label">Con Entrada</div>
                </div>
                <div class="kpi-icon success">
                    <i class="bi bi-box-arrow-in-right"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $registros->whereNotNull('hora_salida')->count() ?? 0 }}</div>
                    <div class="kpi-label">Con Salida</div>
                </div>
                <div class="kpi-icon info">
                    <i class="bi bi-box-arrow-right"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $registros->unique('empleado_id')->count() ?? 0 }}</div>
                    <div class="kpi-label">Empleados</div>
                </div>
                <div class="kpi-icon warning">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-clock-history me-2 text-primary"></i>Registros de Asistencia
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Empleado</th>
                    <th>Fecha</th>
                    <th>Hora Entrada</th>
                    <th>Hora Salida</th>
                    <th>Horas Trabajadas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registros ?? [] as $index => $registro)
                <tr>
                    <td class="text-muted">{{ $loop->iteration }}</td>
                    <td>
                        <div class="fw-semibold">{{ $registro->empleado->nombre_completo ?? 'N/A' }}</div>
                    </td>
                    <td>{{ $registro->fecha ? $registro->fecha->format('d/m/Y') : 'N/A' }}</td>
                    <td>
                        @if($registro->hora_entrada)
                            <span class="badge bg-success">{{ $registro->hora_entrada->format('H:i') }}</span>
                        @else
                            <span class="badge bg-secondary">-</span>
                        @endif
                    </td>
                    <td>
                        @if($registro->hora_salida)
                            <span class="badge bg-info">{{ $registro->hora_salida->format('H:i') }}</span>
                        @else
                            <span class="badge bg-secondary">-</span>
                        @endif
                    </td>
                    <td>
                        @if($registro->hora_entrada && $registro->hora_salida)
                            {{ $registro->hora_entrada->diffInHours($registro->hora_salida) }}h {{ $registro->hora_entrada->diff($registro->hora_salida)->format('%I') }}m
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">No hay registros para el período seleccionado</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(isset($registros) && method_exists($registros, 'hasPages') && $registros->hasPages())
    <div class="card-footer">
        {{ $registros->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
