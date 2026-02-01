@extends('layouts.app')

@section('title', 'Evaluaciones de Desempeño')

@section('content')
<div class="page-header">
    <div>
        <h1>Evaluaciones de Desempeño</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Evaluaciones</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary">
            <i class="bi bi-file-earmark-pdf me-2"></i>Reporte
        </button>
        <a href="{{ route('evaluaciones.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Nueva Evaluación
        </a>
    </div>
</div>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="kpi-card primary">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $totalEvaluaciones ?? 0 }}</div>
                    <div class="kpi-label">Total Evaluaciones</div>
                </div>
                <div class="kpi-icon primary">
                    <i class="bi bi-clipboard-check"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $promedioGeneral ?? '0.0' }}</div>
                    <div class="kpi-label">Promedio General</div>
                </div>
                <div class="kpi-icon success">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $pendientes ?? 0 }}</div>
                    <div class="kpi-label">Pendientes</div>
                </div>
                <div class="kpi-icon warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $esteMes ?? 0 }}</div>
                    <div class="kpi-label">Este Mes</div>
                </div>
                <div class="kpi-icon info">
                    <i class="bi bi-calendar-month"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('evaluaciones.index') }}" method="GET" class="row g-3 align-items-end">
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
                <label class="form-label">Período</label>
                <select class="form-select" name="periodo">
                    <option value="">Todos</option>
                    @foreach($periodos ?? [] as $periodo)
                        <option value="{{ $periodo }}" {{ request('periodo') == $periodo ? 'selected' : '' }}>
                            {{ $periodo }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Calificación</label>
                <select class="form-select" name="calificacion">
                    <option value="">Todas</option>
                    <option value="excelente" {{ request('calificacion') == 'excelente' ? 'selected' : '' }}>Excelente (90-100)</option>
                    <option value="bueno" {{ request('calificacion') == 'bueno' ? 'selected' : '' }}>Bueno (75-89)</option>
                    <option value="regular" {{ request('calificacion') == 'regular' ? 'selected' : '' }}>Regular (60-74)</option>
                    <option value="deficiente" {{ request('calificacion') == 'deficiente' ? 'selected' : '' }}>Deficiente (&lt;60)</option>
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
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="bi bi-clipboard-data me-2 text-primary"></i>Historial de Evaluaciones
        </h5>
        <span class="badge bg-primary">{{ $evaluaciones->total() ?? 0 }} registros</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Empleado</th>
                    <th>Período</th>
                    <th>Fecha Evaluación</th>
                    <th>Evaluador</th>
                    <th>Puntuación</th>
                    <th>Calificación</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($evaluaciones ?? [] as $index => $evaluacion)
                <tr>
                    <td class="text-muted">{{ $evaluaciones->firstItem() + $index }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar avatar-sm">
                                {{ strtoupper(substr($evaluacion->empleado->nombre ?? 'E', 0, 1)) }}{{ strtoupper(substr($evaluacion->empleado->apellido ?? 'M', 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $evaluacion->empleado->nombre_completo ?? 'N/A' }}</div>
                                <small class="text-muted">{{ $evaluacion->empleado->cargo->nombre ?? 'Sin cargo' }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark">{{ $evaluacion->periodo ?? 'N/A' }}</span>
                    </td>
                    <td>
                        <i class="bi bi-calendar-event text-primary me-1"></i>
                        {{ $evaluacion->fecha_evaluacion ? $evaluacion->fecha_evaluacion->format('d/m/Y') : 'N/A' }}
                    </td>
                    <td>{{ $evaluacion->evaluador ?? 'N/A' }}</td>
                    <td>
                        @php
                            $puntuacion = $evaluacion->puntuacion ?? 0;
                            $color = 'danger';
                            if ($puntuacion >= 90) $color = 'success';
                            elseif ($puntuacion >= 75) $color = 'info';
                            elseif ($puntuacion >= 60) $color = 'warning';
                        @endphp
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="width: 80px; height: 8px;">
                                <div class="progress-bar bg-{{ $color }}" style="width: {{ $puntuacion }}%"></div>
                            </div>
                            <span class="fw-semibold text-{{ $color }}">{{ number_format($puntuacion, 1) }}</span>
                        </div>
                    </td>
                    <td>
                        @php
                            $calificacion = 'Deficiente';
                            $badgeClass = 'danger';
                            if ($puntuacion >= 90) { $calificacion = 'Excelente'; $badgeClass = 'success'; }
                            elseif ($puntuacion >= 75) { $calificacion = 'Bueno'; $badgeClass = 'info'; }
                            elseif ($puntuacion >= 60) { $calificacion = 'Regular'; $badgeClass = 'warning'; }
                        @endphp
                        <span class="badge bg-{{ $badgeClass }}">{{ $calificacion }}</span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="{{ route('evaluaciones.show', $evaluacion) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('evaluaciones.edit', $evaluacion) }}" class="btn btn-sm btn-outline-secondary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                    onclick="confirmDelete({{ $evaluacion->id }})" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                        <form id="delete-form-{{ $evaluacion->id }}" action="{{ route('evaluaciones.destroy', $evaluacion) }}" method="POST" class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-clipboard-data"></i>
                            <h3>No hay evaluaciones registradas</h3>
                            <p>Las evaluaciones de desempeño aparecerán aquí.</p>
                            <a href="{{ route('evaluaciones.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Nueva Evaluación
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(isset($evaluaciones) && $evaluaciones->hasPages())
    <div class="card-footer">
        {{ $evaluaciones->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(id) {
    if (confirm('¿Está seguro de eliminar esta evaluación? Esta acción no se puede deshacer.')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endpush
