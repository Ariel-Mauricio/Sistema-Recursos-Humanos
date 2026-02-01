@extends('layouts.app')

@section('title', 'Empleados')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <h1><i class="bi bi-people-fill me-3" style="color: var(--accent);"></i>Gestión de Empleados</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Empleados</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle d-none d-md-inline-flex" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-download me-2"></i><span>Exportar</span>
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('export.empleados.excel') }}"><i class="bi bi-file-earmark-excel me-2 text-success"></i>Excel</a></li>
                <li><a class="dropdown-item" href="{{ route('export.empleados.pdf') }}"><i class="bi bi-file-earmark-pdf me-2 text-danger"></i>PDF</a></li>
            </ul>
        </div>
        <a href="{{ route('empleados.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i><span>Nuevo Empleado</span>
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $empleados->total() }}</div>
                    <div class="kpi-label">Total Empleados</div>
                </div>
                <div class="kpi-icon primary">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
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
    <div class="col-6 col-lg-3">
        <div class="kpi-card warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $empleados->where('estado', 'inactivo')->count() }}</div>
                    <div class="kpi-label">Inactivos</div>
                </div>
                <div class="kpi-icon warning">
                    <i class="bi bi-person-dash-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="kpi-card info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $departamentos->count() ?? 0 }}</div>
                    <div class="kpi-label">Departamentos</div>
                </div>
                <div class="kpi-icon info">
                    <i class="bi bi-building"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search and Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('empleados.index') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label">Buscar empleado</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Nombre, cédula o email...">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">Departamento</label>
                    <select class="form-select" name="departamento_id">
                        <option value="">Todos</option>
                        @foreach($departamentos as $dep)
                            <option value="{{ $dep->id }}" {{ request('departamento_id') == $dep->id ? 'selected' : '' }}>
                                {{ $dep->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">Estado</label>
                    <select class="form-select" name="estado">
                        <option value="">Todos</option>
                        <option value="activo" {{ request('estado') == 'activo' ? 'selected' : '' }}>Activo</option>
                        <option value="inactivo" {{ request('estado') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-2"></i>Buscar
                        </button>
                        <a href="{{ route('empleados.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Employees Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Empleado</th>
                    <th class="d-none d-md-table-cell">Cédula</th>
                    <th class="d-none d-lg-table-cell">Departamento</th>
                    <th class="d-none d-lg-table-cell">Cargo</th>
                    <th class="d-none d-xl-table-cell">Ingreso</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($empleados as $empleado)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar">
                                @if($empleado->foto)
                                    <img src="{{ asset('storage/' . $empleado->foto) }}" alt="{{ $empleado->nombre }}" class="w-100 h-100 object-fit-cover rounded">
                                @else
                                    {{ strtoupper(substr($empleado->nombre, 0, 1) . substr($empleado->apellido, 0, 1)) }}
                                @endif
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $empleado->nombre }} {{ $empleado->apellido }}</div>
                                <small class="text-muted">{{ $empleado->email }}</small>
                            </div>
                        </div>
                    </td>
                    <td class="d-none d-md-table-cell">
                        <span class="font-monospace" style="color: var(--accent);">{{ $empleado->cedula }}</span>
                    </td>
                    <td class="d-none d-lg-table-cell">
                        @if($empleado->departamentoArea)
                            <span class="badge bg-secondary">
                                <i class="bi bi-building me-1"></i>{{ $empleado->departamentoArea->nombre }}
                            </span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="d-none d-lg-table-cell">
                        @if($empleado->cargo)
                            {{ $empleado->cargo->nombre }}
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="d-none d-xl-table-cell">
                        @if($empleado->fecha_ingreso)
                            <span class="text-muted">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $empleado->fecha_ingreso->format('d/m/Y') }}
                            </span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @if($empleado->estado == 'activo')
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i>Activo
                            </span>
                        @else
                            <span class="badge bg-danger">
                                <i class="bi bi-x-circle me-1"></i>Inactivo
                            </span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('empleados.show', $empleado) }}" 
                               class="btn btn-sm btn-outline-primary btn-icon"
                               data-bs-toggle="tooltip" 
                               title="Ver detalles">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('empleados.edit', $empleado) }}" 
                               class="btn btn-sm btn-outline-secondary btn-icon"
                               data-bs-toggle="tooltip" 
                               title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" 
                                    class="btn btn-sm btn-outline-danger btn-icon"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteModal{{ $empleado->id }}"
                                    title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="bi bi-people"></i>
                            <h3>No hay empleados registrados</h3>
                            <p>Comienza agregando el primer empleado al sistema.</p>
                            <a href="{{ route('empleados.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Agregar Empleado
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($empleados->hasPages())
    <div class="card-footer">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <div class="text-muted small">
                Mostrando {{ $empleados->firstItem() }} - {{ $empleados->lastItem() }} de {{ $empleados->total() }} registros
            </div>
            {{ $empleados->withQueryString()->links() }}
        </div>
    </div>
    @endif
</div>

<!-- Delete Modals - Outside the table for proper rendering -->
@foreach($empleados as $empleado)
<div class="modal fade" id="deleteModal{{ $empleado->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle text-danger me-2"></i>
                    Confirmar Eliminación
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-4">
                    <div class="avatar avatar-xl mx-auto" style="background: rgba(239, 68, 68, 0.15); color: var(--danger);">
                        <i class="bi bi-person-x" style="font-size: 32px;"></i>
                    </div>
                </div>
                <h5 class="mb-2">¿Eliminar a {{ $empleado->nombre }} {{ $empleado->apellido }}?</h5>
                <p class="text-muted mb-0">Esta acción no se puede deshacer.<br>Se eliminarán todos los datos relacionados con este empleado.</p>
            </div>
            <div class="modal-footer justify-content-center gap-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-2"></i>Cancelar
                </button>
                <form action="{{ route('empleados.destroy', $empleado) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-2"></i>Sí, Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection

@push('scripts')
<script>
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>
@endpush
