@extends('layouts.app')

@section('title', 'Control de Asistencia')

@section('content')
<div class="page-header">
    <div>
        <h1>Control de Asistencia</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Asistencia</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-download me-2"></i>Exportar
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('export.asistencia.excel') }}"><i class="bi bi-file-earmark-excel me-2 text-success"></i>Excel</a></li>
                <li><a class="dropdown-item" href="{{ route('export.asistencia.pdf') }}"><i class="bi bi-file-earmark-pdf me-2 text-danger"></i>PDF</a></li>
            </ul>
        </div>
        <a href="{{ route('asistencia.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Registrar Asistencia
        </a>
    </div>
</div>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="kpi-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $presentes ?? 0 }}</div>
                    <div class="kpi-label">Presentes Hoy</div>
                </div>
                <div class="kpi-icon success">
                    <i class="bi bi-person-check-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card danger">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $ausentes ?? 0 }}</div>
                    <div class="kpi-label">Ausentes Hoy</div>
                </div>
                <div class="kpi-icon danger">
                    <i class="bi bi-person-x-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $tardanzas ?? 0 }}</div>
                    <div class="kpi-label">Tardanzas</div>
                </div>
                <div class="kpi-icon warning">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ number_format($porcentajeAsistencia ?? 0, 1) }}%</div>
                    <div class="kpi-label">Asistencia General</div>
                </div>
                <div class="kpi-icon info">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('asistencia.index') }}" method="GET" class="row g-3 align-items-end">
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
            <div class="col-md-2">
                <label class="form-label">Fecha Desde</label>
                <input type="date" name="fecha_desde" class="form-control" value="{{ request('fecha_desde', date('Y-m-01')) }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Fecha Hasta</label>
                <input type="date" name="fecha_hasta" class="form-control" value="{{ request('fecha_hasta', date('Y-m-d')) }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Estado</label>
                <select class="form-select" name="estado">
                    <option value="">Todos</option>
                    <option value="presente" {{ request('estado') == 'presente' ? 'selected' : '' }}>Presente</option>
                    <option value="ausente" {{ request('estado') == 'ausente' ? 'selected' : '' }}>Ausente</option>
                    <option value="tardanza" {{ request('estado') == 'tardanza' ? 'selected' : '' }}>Tardanza</option>
                </select>
            </div>
            <div class="col-md-3">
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
            <i class="bi bi-clock-history me-2 text-primary"></i>Registros de Asistencia
        </h5>
        <span class="badge bg-primary">{{ $asistencias->total() ?? 0 }} registros</span>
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
                    <th>Horas</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($asistencias ?? [] as $index => $asistencia)
                <tr>
                    <td class="text-muted">{{ $asistencias->firstItem() + $index }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar avatar-sm">
                                {{ strtoupper(substr($asistencia->empleado->nombre ?? 'E', 0, 1)) }}{{ strtoupper(substr($asistencia->empleado->apellido ?? 'M', 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $asistencia->empleado->nombre_completo ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <i class="bi bi-calendar3 text-muted me-1"></i>
                        {{ $asistencia->fecha ? $asistencia->fecha->format('d/m/Y') : 'N/A' }}
                    </td>
                    <td>
                        @if($asistencia->hora_entrada)
                            <span class="text-success fw-medium">{{ $asistencia->hora_entrada->format('H:i') }}</span>
                        @else
                            <span class="text-muted">--:--</span>
                        @endif
                    </td>
                    <td>
                        @if($asistencia->hora_salida)
                            <span class="text-danger fw-medium">{{ $asistencia->hora_salida->format('H:i') }}</span>
                        @else
                            <span class="text-muted">--:--</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-light text-dark">{{ $asistencia->horas_trabajadas ?? 0 }} hrs</span>
                    </td>
                    <td>
                        @php
                            $estadoClass = match($asistencia->estado ?? 'presente') {
                                'presente' => 'success',
                                'tardanza' => 'warning',
                                'ausente' => 'danger',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $estadoClass }}">{{ ucfirst($asistencia->estado ?? 'presente') }}</span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="{{ route('asistencia.edit', $asistencia) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('asistencia.destroy', $asistencia) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este registro?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-clock"></i>
                            <h3>No hay registros de asistencia</h3>
                            <p>Comienza registrando la asistencia del día.</p>
                            <a href="{{ route('asistencia.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Registrar Asistencia
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(isset($asistencias) && $asistencias->hasPages())
    <div class="card-footer">
        {{ $asistencias->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
