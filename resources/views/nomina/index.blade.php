@extends('layouts.app')

@section('title', 'Gestión de Nómina')

@section('content')
<div class="page-header">
    <div>
        <h1>Gestión de Nómina</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Nómina</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-download me-2"></i>Exportar
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('export.nominas.excel') }}"><i class="bi bi-file-earmark-excel me-2 text-success"></i>Excel</a></li>
                <li><a class="dropdown-item" href="{{ route('export.nominas.pdf') }}"><i class="bi bi-file-earmark-pdf me-2 text-danger"></i>PDF</a></li>
            </ul>
        </div>
        <a href="{{ route('nomina.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Generar Nómina
        </a>
    </div>
</div>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">${{ number_format($totalNomina ?? 0, 0) }}</div>
                    <div class="kpi-label">Total Nómina del Mes</div>
                </div>
                <div class="kpi-icon primary">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">{{ $nominasPagadas ?? 0 }}</div>
                    <div class="kpi-label">Nóminas Pagadas</div>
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
                    <div class="kpi-value">{{ $nominasPendientes ?? 0 }}</div>
                    <div class="kpi-label">Pendientes de Pago</div>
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
                    <div class="kpi-value">{{ $empleadosEnNomina ?? 0 }}</div>
                    <div class="kpi-label">Empleados en Nómina</div>
                </div>
                <div class="kpi-icon info">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('nomina.index') }}" method="GET" class="row g-3 align-items-end">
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
                <label class="form-label">Mes</label>
                <select class="form-select" name="mes">
                    <option value="">Todos</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ request('mes') == $m ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Año</label>
                <select class="form-select" name="anio">
                    @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}" {{ request('anio', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Estado</label>
                <select class="form-select" name="estado">
                    <option value="">Todos</option>
                    <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="aprobada" {{ request('estado') == 'aprobada' ? 'selected' : '' }}>Aprobada</option>
                    <option value="pagada" {{ request('estado') == 'pagada' ? 'selected' : '' }}>Pagada</option>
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
            <i class="bi bi-receipt me-2 text-primary"></i>Registros de Nómina
        </h5>
        <span class="badge bg-primary">{{ $nominas->total() ?? 0 }} registros</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Empleado</th>
                    <th>Período</th>
                    <th class="text-end">Devengado</th>
                    <th class="text-end">Descuentos</th>
                    <th class="text-end">Neto a Pagar</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($nominas ?? [] as $index => $nomina)
                <tr>
                    <td class="text-muted">{{ $nominas->firstItem() + $index }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar avatar-sm">
                                {{ strtoupper(substr($nomina->empleado->nombre ?? 'E', 0, 1)) }}{{ strtoupper(substr($nomina->empleado->apellido ?? 'M', 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $nomina->empleado->nombre_completo ?? 'N/A' }}</div>
                                <small class="text-muted">{{ $nomina->empleado->cargo->nombre ?? '' }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark">
                            <i class="bi bi-calendar3 me-1"></i>{{ $nomina->mes }}/{{ $nomina->anio }}
                        </span>
                    </td>
                    <td class="text-end text-success fw-semibold">${{ number_format($nomina->total_devengado ?? 0, 2) }}</td>
                    <td class="text-end text-danger">${{ number_format($nomina->total_descuentos ?? 0, 2) }}</td>
                    <td class="text-end">
                        <strong class="text-primary">${{ number_format($nomina->sueldo_neto ?? 0, 2) }}</strong>
                    </td>
                    <td>
                        @php
                            $estadoClass = match($nomina->estado ?? 'pendiente') {
                                'pagada' => 'success',
                                'aprobada' => 'info',
                                default => 'warning'
                            };
                        @endphp
                        <span class="badge bg-{{ $estadoClass }}">{{ ucfirst($nomina->estado ?? 'pendiente') }}</span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="{{ route('nomina.show', $nomina) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(($nomina->estado ?? 'pendiente') != 'pagada')
                            <a href="{{ route('nomina.edit', $nomina) }}" class="btn btn-sm btn-outline-secondary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endif
                            <button class="btn btn-sm btn-outline-success" title="Descargar PDF">
                                <i class="bi bi-file-pdf"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-cash-stack"></i>
                            <h3>No hay nóminas registradas</h3>
                            <p>Genera la primera nómina del mes.</p>
                            <a href="{{ route('nomina.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Generar Nómina
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(isset($nominas) && $nominas->hasPages())
    <div class="card-footer">
        {{ $nominas->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
