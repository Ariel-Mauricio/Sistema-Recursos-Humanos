@extends('layouts.app')

@section('title', 'Gestión de Vacaciones')

@section('content')
<div class="page-header">
    <div>
        <h1>Gestión de Vacaciones</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Vacaciones</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary">
            <i class="bi bi-download me-2"></i>Exportar
        </button>
        <a href="{{ route('vacaciones.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Nueva Solicitud
        </a>
    </div>
</div>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="kpi-card warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $pendientes ?? 0 }}</div>
                    <div class="kpi-label">Pendientes de Aprobación</div>
                </div>
                <div class="kpi-icon warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $aprobadas ?? 0 }}</div>
                    <div class="kpi-label">Aprobadas</div>
                </div>
                <div class="kpi-icon success">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $enCurso ?? 0 }}</div>
                    <div class="kpi-label">En Vacaciones Hoy</div>
                </div>
                <div class="kpi-icon info">
                    <i class="bi bi-sun-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card danger">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $rechazadas ?? 0 }}</div>
                    <div class="kpi-label">Rechazadas</div>
                </div>
                <div class="kpi-icon danger">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('vacaciones.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Empleado</label>
                <select class="form-select" name="empleado_id">
                    <option value="">Todos</option>
                    @foreach($empleados ?? [] as $emp)
                        <option value="{{ $emp->id }}" {{ request('empleado_id') == $emp->id ? 'selected' : '' }}>
                            {{ $emp->nombre_completo }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select class="form-select" name="estado">
                    <option value="">Todos</option>
                    <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="aprobada" {{ request('estado') == 'aprobada' ? 'selected' : '' }}>Aprobada</option>
                    <option value="rechazada" {{ request('estado') == 'rechazada' ? 'selected' : '' }}>Rechazada</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Desde</label>
                <input type="date" name="desde" class="form-control" value="{{ request('desde') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Hasta</label>
                <input type="date" name="hasta" class="form-control" value="{{ request('hasta') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="bi bi-calendar-heart me-2 text-primary"></i>Solicitudes de Vacaciones
        </h5>
        <span class="badge bg-primary">{{ $vacaciones->total() ?? 0 }} registros</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Empleado</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Días</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vacaciones ?? [] as $index => $vacacion)
                <tr>
                    <td class="text-muted">{{ $vacaciones->firstItem() + $index }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar avatar-sm">
                                {{ strtoupper(substr($vacacion->empleado->nombre ?? 'E', 0, 1)) }}{{ strtoupper(substr($vacacion->empleado->apellido ?? 'M', 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $vacacion->empleado->nombre_completo ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <i class="bi bi-calendar-event text-success me-1"></i>
                        {{ $vacacion->fecha_inicio ? $vacacion->fecha_inicio->format('d/m/Y') : 'N/A' }}
                    </td>
                    <td>
                        <i class="bi bi-calendar-event text-danger me-1"></i>
                        {{ $vacacion->fecha_fin ? $vacacion->fecha_fin->format('d/m/Y') : 'N/A' }}
                    </td>
                    <td>
                        <span class="badge bg-light text-dark">{{ $vacacion->dias ?? 0 }} días</span>
                    </td>
                    <td>{{ Str::limit($vacacion->motivo ?? 'N/A', 30) }}</td>
                    <td>
                        @php
                            $estadoClass = match($vacacion->estado ?? 'pendiente') {
                                'aprobada' => 'success',
                                'pendiente' => 'warning',
                                'rechazada' => 'danger',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $estadoClass }}">{{ ucfirst($vacacion->estado ?? 'pendiente') }}</span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group">
                            @if(($vacacion->estado ?? 'pendiente') == 'pendiente')
                            <form action="{{ route('vacaciones.aprobar', $vacacion) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success" title="Aprobar">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                            <form action="{{ route('vacaciones.rechazar', $vacacion) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Rechazar">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                            @endif
                            <a href="{{ route('vacaciones.show', $vacacion) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-calendar-heart"></i>
                            <h3>No hay solicitudes de vacaciones</h3>
                            <p>Las solicitudes aparecerán aquí.</p>
                            <a href="{{ route('vacaciones.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Nueva Solicitud
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(isset($vacaciones) && $vacaciones->hasPages())
    <div class="card-footer">
        {{ $vacaciones->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
