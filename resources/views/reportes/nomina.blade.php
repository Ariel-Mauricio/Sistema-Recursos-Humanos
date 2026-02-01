@extends('layouts.app')

@section('title', 'Reporte de Nómina')

@section('content')
<div class="page-header">
    <div>
        <h1>Reporte de Nómina</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('reportes.index') }}">Reportes</a></li>
                <li class="breadcrumb-item active">Nómina</li>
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
        <form action="{{ route('reportes.nomina') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Mes</label>
                <select name="mes" class="form-select">
                    @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ $mes == $i ? 'selected' : '' }}>
                        {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                    </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Año</label>
                <select name="anio" class="form-select">
                    @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                    <option value="{{ $y }}" {{ $anio == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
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
    <div class="col-md-4">
        <div class="kpi-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">${{ number_format($totalDevengado ?? 0, 2) }}</div>
                    <div class="kpi-label">Total Devengado</div>
                </div>
                <div class="kpi-icon success">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card danger">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">${{ number_format($totalDescuentos ?? 0, 2) }}</div>
                    <div class="kpi-label">Total Descuentos</div>
                </div>
                <div class="kpi-icon danger">
                    <i class="bi bi-dash-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card primary">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">${{ number_format($totalNeto ?? 0, 2) }}</div>
                    <div class="kpi-label">Total Neto a Pagar</div>
                </div>
                <div class="kpi-icon primary">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-receipt me-2 text-primary"></i>Detalle de Nómina - {{ DateTime::createFromFormat('!m', $mes)->format('F') }} {{ $anio }}
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Empleado</th>
                    <th>Sueldo Base</th>
                    <th>Bonos</th>
                    <th>Horas Extra</th>
                    <th>Descuentos</th>
                    <th>Neto</th>
                </tr>
            </thead>
            <tbody>
                @forelse($nominas ?? [] as $index => $nomina)
                <tr>
                    <td class="text-muted">{{ $index + 1 }}</td>
                    <td>
                        <div class="fw-semibold">{{ $nomina->empleado->nombre_completo ?? 'N/A' }}</div>
                    </td>
                    <td>${{ number_format($nomina->sueldo_base ?? 0, 2) }}</td>
                    <td>${{ number_format($nomina->bonos ?? 0, 2) }}</td>
                    <td>${{ number_format($nomina->horas_extra_valor ?? 0, 2) }}</td>
                    <td class="text-danger">${{ number_format($nomina->total_descuentos ?? 0, 2) }}</td>
                    <td class="fw-bold text-success">${{ number_format($nomina->sueldo_neto ?? 0, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">No hay nóminas para el período seleccionado</td>
                </tr>
                @endforelse
            </tbody>
            @if(count($nominas ?? []) > 0)
            <tfoot class="table-light">
                <tr class="fw-bold">
                    <td colspan="2">TOTALES</td>
                    <td>${{ number_format($nominas->sum('sueldo_base'), 2) }}</td>
                    <td>${{ number_format($nominas->sum('bonos'), 2) }}</td>
                    <td>${{ number_format($nominas->sum('horas_extra_valor'), 2) }}</td>
                    <td class="text-danger">${{ number_format($totalDescuentos, 2) }}</td>
                    <td class="text-success">${{ number_format($totalNeto, 2) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
