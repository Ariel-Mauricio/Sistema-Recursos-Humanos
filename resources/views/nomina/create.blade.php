@extends('layouts.app')

@section('title', 'Generar Nómina')

@section('content')
<div class="page-header">
    <div>
        <h1>Generar Nómina</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('nomina.index') }}">Nómina</a></li>
                <li class="breadcrumb-item active">Generar</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('nomina.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Volver
    </a>
</div>

<form action="{{ route('nomina.store') }}" method="POST">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-cash-stack me-2 text-primary"></i>Período de Nómina
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Mes <span class="text-danger">*</span></label>
                            <select name="mes" class="form-select @error('mes') is-invalid @enderror" required>
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ old('mes', date('m')) == $m ? 'selected' : '' }}>
                                        {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                                    </option>
                                @endfor
                            </select>
                            @error('mes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Año <span class="text-danger">*</span></label>
                            <select name="anio" class="form-select @error('anio') is-invalid @enderror" required>
                                @for($y = date('Y'); $y >= date('Y') - 2; $y--)
                                    <option value="{{ $y }}" {{ old('anio', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                            @error('anio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-people me-2 text-primary"></i>Empleados a Incluir
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll" checked>
                            <label class="form-check-label fw-semibold" for="selectAll">
                                Seleccionar todos los empleados activos
                            </label>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th style="width: 40px;"></th>
                                    <th>Empleado</th>
                                    <th>Cargo</th>
                                    <th class="text-end">Salario Base</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($empleados ?? [] as $empleado)
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input empleado-check" type="checkbox" 
                                                   name="empleados[]" value="{{ $empleado->id }}" checked>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar avatar-sm">
                                                {{ strtoupper(substr($empleado->nombre, 0, 1)) }}{{ strtoupper(substr($empleado->apellido, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-medium">{{ $empleado->nombre_completo }}</div>
                                                <small class="text-muted">{{ $empleado->cedula }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $empleado->cargo->nombre ?? 'N/A' }}</td>
                                    <td class="text-end fw-semibold text-success">
                                        ${{ number_format($empleado->salario_actual ?? 0, 2) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-calculator me-2 text-primary"></i>Resumen
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Empleados seleccionados:</span>
                        <strong id="empleadosCount">{{ count($empleados ?? []) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total salarios:</span>
                        <strong class="text-success" id="totalSalarios">
                            ${{ number_format(collect($empleados ?? [])->sum('salario_actual'), 2) }}
                        </strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fw-semibold">Período:</span>
                        <span id="periodoLabel">{{ date('F Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2 text-primary"></i>Información
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning mb-0">
                        <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Importante</h6>
                        <ul class="mb-0 small">
                            <li>Se generará una nómina individual para cada empleado seleccionado.</li>
                            <li>Los descuentos se calculan automáticamente según la configuración.</li>
                            <li>Revisa los datos antes de aprobar los pagos.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body d-flex justify-content-between">
            <a href="{{ route('nomina.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-lg me-2"></i>Cancelar
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-2"></i>Generar Nóminas
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('selectAll');
    const checks = document.querySelectorAll('.empleado-check');
    
    selectAll.addEventListener('change', function() {
        checks.forEach(check => check.checked = this.checked);
        updateCount();
    });
    
    checks.forEach(check => {
        check.addEventListener('change', updateCount);
    });
    
    function updateCount() {
        const selected = document.querySelectorAll('.empleado-check:checked').length;
        document.getElementById('empleadosCount').textContent = selected;
    }
});
</script>
@endpush
