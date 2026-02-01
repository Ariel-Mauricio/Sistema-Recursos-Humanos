@extends('layouts.app')

@section('title', 'Contratos')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <h1>Gestión de Contratos</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Contratos</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-download me-2"></i>Exportar
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('export.contratos.excel') }}"><i class="bi bi-file-earmark-excel me-2 text-success"></i>Excel</a></li>
                <li><a class="dropdown-item" href="{{ route('export.contratos.pdf') }}"><i class="bi bi-file-earmark-pdf me-2 text-danger"></i>PDF</a></li>
            </ul>
        </div>
        <a href="{{ route('contratos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Nuevo Contrato
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $contratos->total() ?? 0 }}</div>
                    <div class="kpi-label">Total Contratos</div>
                </div>
                <div class="kpi-icon primary">
                    <i class="bi bi-file-earmark-text-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $contratos->where('vigente', true)->count() ?? 0 }}</div>
                    <div class="kpi-label">Vigentes</div>
                </div>
                <div class="kpi-icon success">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $proximosVencer ?? 0 }}</div>
                    <div class="kpi-label">Por Vencer (30 días)</div>
                </div>
                <div class="kpi-icon warning">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card danger">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $vencidos ?? 0 }}</div>
                    <div class="kpi-label">Vencidos</div>
                </div>
                <div class="kpi-icon danger">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('contratos.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Buscar</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" value="{{ request('search') }}" 
                           placeholder="Empleado o número de contrato...">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tipo de Contrato</label>
                <select class="form-select" name="tipo">
                    <option value="">Todos</option>
                    @foreach($tiposContrato ?? [] as $tipo)
                        <option value="{{ $tipo->id }}" {{ request('tipo') == $tipo->id ? 'selected' : '' }}>
                            {{ $tipo->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select class="form-select" name="estado">
                    <option value="">Todos</option>
                    <option value="vigente" {{ request('estado') == 'vigente' ? 'selected' : '' }}>Vigente</option>
                    <option value="vencido" {{ request('estado') == 'vencido' ? 'selected' : '' }}>Vencido</option>
                    <option value="proximo" {{ request('estado') == 'proximo' ? 'selected' : '' }}>Por Vencer</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Buscar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="bi bi-file-earmark-text me-2 text-primary"></i>Lista de Contratos
        </h5>
        <span class="badge bg-primary">{{ $contratos->total() ?? 0 }} registros</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Empleado</th>
                    <th>Tipo de Contrato</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Vencimiento</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contratos ?? [] as $index => $contrato)
                <tr>
                    <td class="text-muted">{{ $contratos->firstItem() + $index }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar avatar-sm">
                                {{ strtoupper(substr($contrato->empleado->nombre ?? 'E', 0, 1)) }}{{ strtoupper(substr($contrato->empleado->apellido ?? 'M', 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $contrato->empleado->nombre_completo ?? 'N/A' }}</div>
                                <small class="text-muted">{{ $contrato->empleado->cedula ?? '' }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark">
                            {{ $contrato->tipoContrato->nombre ?? 'N/A' }}
                        </span>
                    </td>
                    <td>{{ $contrato->fecha_inicio ? $contrato->fecha_inicio->format('d/m/Y') : 'N/A' }}</td>
                    <td>{{ $contrato->fecha_vencimiento ? $contrato->fecha_vencimiento->format('d/m/Y') : 'N/A' }}</td>
                    <td>
                        @php
                            $hoy = now();
                            $vencimiento = $contrato->fecha_vencimiento;
                            $diasRestantes = $vencimiento ? $hoy->diffInDays($vencimiento, false) : 0;
                        @endphp
                        @if($diasRestantes < 0)
                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Vencido</span>
                        @elseif($diasRestantes <= 30)
                            <span class="badge bg-warning"><i class="bi bi-exclamation-triangle me-1"></i>{{ $diasRestantes }} días</span>
                        @else
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Vigente</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="{{ route('contratos.show', $contrato) }}" class="btn btn-sm btn-outline-primary" title="Ver">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('contratos.edit', $contrato) }}" class="btn btn-sm btn-outline-secondary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                    data-bs-toggle="modal" data-bs-target="#deleteModal{{ $contrato->id }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                        
                        <!-- Delete Modal -->
                        <div class="modal fade" id="deleteModal{{ $contrato->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Confirmar Eliminación</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center py-4">
                                        <i class="bi bi-exclamation-triangle text-warning" style="font-size: 4rem;"></i>
                                        <h5 class="mt-3">¿Eliminar este contrato?</h5>
                                        <p class="text-muted">Esta acción no se puede deshacer.</p>
                                    </div>
                                    <div class="modal-footer justify-content-center">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                                        <form action="{{ route('contratos.destroy', $contrato) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">
                                                <i class="bi bi-trash me-2"></i>Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="bi bi-file-earmark-text"></i>
                            <h3>No hay contratos registrados</h3>
                            <p>Comienza creando el primer contrato.</p>
                            <a href="{{ route('contratos.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Nuevo Contrato
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(isset($contratos) && $contratos->hasPages())
    <div class="card-footer">
        {{ $contratos->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
