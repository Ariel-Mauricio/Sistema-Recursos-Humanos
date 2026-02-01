@extends('layouts.app')

@section('title', 'Reporte de Empleados')

@section('content')
<div class="page-header">
    <div>
        <h1>Reporte de Empleados</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('reportes.index') }}">Reportes</a></li>
                <li class="breadcrumb-item active">Empleados</li>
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

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="kpi-card primary">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $empleados->count() }}</div>
                    <div class="kpi-label">Total Empleados</div>
                </div>
                <div class="kpi-icon primary">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $empleados->where('estado', 'activo')->count() }}</div>
                    <div class="kpi-label">Activos</div>
                </div>
                <div class="kpi-icon success">
                    <i class="bi bi-person-check-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $empleados->unique('departamento_id')->count() }}</div>
                    <div class="kpi-label">Departamentos</div>
                </div>
                <div class="kpi-icon info">
                    <i class="bi bi-building"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $empleados->unique('cargo_id')->count() }}</div>
                    <div class="kpi-label">Cargos</div>
                </div>
                <div class="kpi-icon warning">
                    <i class="bi bi-briefcase"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-people me-2 text-primary"></i>Listado Completo de Empleados
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Empleado</th>
                    <th>Documento</th>
                    <th>Departamento</th>
                    <th>Cargo</th>
                    <th>Fecha Ingreso</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($empleados as $index => $empleado)
                <tr>
                    <td class="text-muted">{{ $index + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar avatar-sm">
                                {{ strtoupper(substr($empleado->nombre, 0, 1)) }}{{ strtoupper(substr($empleado->apellido, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $empleado->nombre_completo }}</div>
                                <small class="text-muted">{{ $empleado->email }}</small>
                            </div>
                        </div>
                    </td>
                    <td>{{ $empleado->numero_documento ?? 'N/A' }}</td>
                    <td>{{ $empleado->departamentoArea->nombre ?? 'N/A' }}</td>
                    <td>{{ $empleado->cargo->nombre ?? 'N/A' }}</td>
                    <td>{{ $empleado->fecha_ingreso ? $empleado->fecha_ingreso->format('d/m/Y') : 'N/A' }}</td>
                    <td>
                        <span class="badge bg-{{ $empleado->estado == 'activo' ? 'success' : 'danger' }}">
                            {{ ucfirst($empleado->estado) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">No hay empleados registrados</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
