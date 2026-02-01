@extends('layouts.app')

@section('title', 'Log de Actividades')

@section('content')
<div class="page-header">
    <div>
        <h1>Log de Actividades</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Actividades</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('actividades.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label">Acción</label>
                <select class="form-select" name="accion">
                    <option value="">Todas</option>
                    <option value="create" {{ request('accion') == 'create' ? 'selected' : '' }}>Crear</option>
                    <option value="update" {{ request('accion') == 'update' ? 'selected' : '' }}>Actualizar</option>
                    <option value="delete" {{ request('accion') == 'delete' ? 'selected' : '' }}>Eliminar</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Usuario</label>
                <select class="form-select" name="usuario_id">
                    <option value="">Todos</option>
                    @foreach($usuarios as $usuario)
                        <option value="{{ $usuario->id }}" {{ request('usuario_id') == $usuario->id ? 'selected' : '' }}>
                            {{ $usuario->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Desde</label>
                <input type="date" class="form-control" name="fecha_desde" value="{{ request('fecha_desde') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Hasta</label>
                <input type="date" class="form-control" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Filtrar
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('actividades.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-x-circle me-2"></i>Limpiar
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Lista de Actividades -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="bi bi-activity me-2 text-primary"></i>Historial de Actividades
        </h5>
        <span class="badge bg-primary">{{ $actividades->total() }} registros</span>
    </div>
    <div class="card-body p-0">
        @forelse($actividades as $actividad)
            <div class="activity-item p-3 border-bottom d-flex align-items-start gap-3">
                <div class="activity-icon">
                    @if($actividad->accion == 'create')
                        <div class="icon-circle bg-success-soft text-success">
                            <i class="bi bi-plus-lg"></i>
                        </div>
                    @elseif($actividad->accion == 'update')
                        <div class="icon-circle bg-warning-soft text-warning">
                            <i class="bi bi-pencil"></i>
                        </div>
                    @elseif($actividad->accion == 'delete')
                        <div class="icon-circle bg-danger-soft text-danger">
                            <i class="bi bi-trash"></i>
                        </div>
                    @else
                        <div class="icon-circle bg-info-soft text-info">
                            <i class="bi bi-info-lg"></i>
                        </div>
                    @endif
                </div>
                <div class="activity-content flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1">
                                <strong>{{ $actividad->usuario->name ?? 'Sistema' }}</strong>
                                <span class="text-muted">{{ $actividad->descripcion ?? 'Realizó una acción' }}</span>
                            </p>
                            <small class="text-muted">
                                <i class="bi bi-table me-1"></i>{{ ucfirst(str_replace('_', ' ', $actividad->tabla_afectada ?? 'N/A')) }}
                                @if($actividad->ip)
                                    <span class="mx-2">|</span>
                                    <i class="bi bi-geo-alt me-1"></i>{{ $actividad->ip }}
                                @endif
                            </small>
                        </div>
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i>
                            {{ $actividad->created_at ? $actividad->created_at->diffForHumans() : 'N/A' }}
                        </small>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="bi bi-activity"></i>
                <h3>No hay actividades registradas</h3>
                <p>Las actividades del sistema aparecerán aquí.</p>
            </div>
        @endforelse
    </div>
    @if($actividades->hasPages())
        <div class="card-footer">
            {{ $actividades->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .activity-item {
        transition: all 0.2s ease;
    }
    .activity-item:hover {
        background: var(--bg-card-hover);
    }
    .icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    .bg-success-soft { background: rgba(16, 185, 129, 0.1); }
    .bg-warning-soft { background: rgba(245, 158, 11, 0.1); }
    .bg-danger-soft { background: rgba(239, 68, 68, 0.1); }
    .bg-info-soft { background: rgba(59, 130, 246, 0.1); }
</style>
@endpush
