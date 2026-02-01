@extends('layouts.app')

@section('title', 'Nueva Solicitud de Vacaciones')

@section('content')
<div class="page-header">
    <div>
        <h1>Nueva Solicitud de Vacaciones</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('vacaciones.index') }}">Vacaciones</a></li>
                <li class="breadcrumb-item active">Nueva Solicitud</li>
            </ol>
        </nav>
    </div>
</div>

<form action="{{ route('vacaciones.store') }}" method="POST">
    @csrf
    
    <div class="row">
        <div class="col-lg-8">
            <!-- Datos de la Solicitud -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-calendar-heart me-2 text-primary"></i>Datos de la Solicitud
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Empleado <span class="text-danger">*</span></label>
                            <select name="empleado_id" class="form-select @error('empleado_id') is-invalid @enderror" required>
                                <option value="">Seleccionar empleado</option>
                                @foreach($empleados ?? [] as $empleado)
                                <option value="{{ $empleado->id }}" {{ old('empleado_id') == $empleado->id ? 'selected' : '' }}>
                                    {{ $empleado->nombre_completo }} - {{ $empleado->cargo->nombre ?? 'Sin cargo' }}
                                </option>
                                @endforeach
                            </select>
                            @error('empleado_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fecha Inicio <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_inicio" id="fecha_inicio"
                                   class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                   value="{{ old('fecha_inicio') }}" required>
                            @error('fecha_inicio')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fecha Fin <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_fin" id="fecha_fin"
                                   class="form-control @error('fecha_fin') is-invalid @enderror" 
                                   value="{{ old('fecha_fin') }}" required>
                            @error('fecha_fin')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Motivo</label>
                            <textarea name="motivo" class="form-control @error('motivo') is-invalid @enderror" 
                                      rows="3" placeholder="Ingrese el motivo de la solicitud...">{{ old('motivo') }}</textarea>
                            @error('motivo')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Observaciones</label>
                            <textarea name="observaciones" class="form-control @error('observaciones') is-invalid @enderror" 
                                      rows="2" placeholder="Observaciones adicionales...">{{ old('observaciones') }}</textarea>
                            @error('observaciones')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Resumen -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2 text-info"></i>Resumen
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <span class="text-muted">Días Solicitados</span>
                        <span class="fs-4 fw-bold text-primary" id="diasCalculados">0</span>
                    </div>
                    
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-lightbulb me-2"></i>
                        <small>Los días de vacaciones se calcularán automáticamente al seleccionar las fechas.</small>
                    </div>
                </div>
            </div>

            <!-- Información -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-question-circle me-2 text-warning"></i>Importante
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex align-items-start mb-2">
                            <i class="bi bi-check-circle text-success me-2 mt-1"></i>
                            <small>Las solicitudes requieren aprobación del supervisor</small>
                        </li>
                        <li class="d-flex align-items-start mb-2">
                            <i class="bi bi-check-circle text-success me-2 mt-1"></i>
                            <small>Solicitar con al menos 15 días de anticipación</small>
                        </li>
                        <li class="d-flex align-items-start">
                            <i class="bi bi-check-circle text-success me-2 mt-1"></i>
                            <small>Verificar días disponibles antes de solicitar</small>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Acciones -->
            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-send me-2"></i>Enviar Solicitud
                    </button>
                    <a href="{{ route('vacaciones.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-x-lg me-2"></i>Cancelar
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fechaInicio = document.getElementById('fecha_inicio');
    const fechaFin = document.getElementById('fecha_fin');
    const diasCalculados = document.getElementById('diasCalculados');
    
    function calcularDias() {
        if (fechaInicio.value && fechaFin.value) {
            const inicio = new Date(fechaInicio.value);
            const fin = new Date(fechaFin.value);
            const diffTime = Math.abs(fin - inicio);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            
            if (fin >= inicio) {
                diasCalculados.textContent = diffDays;
            } else {
                diasCalculados.textContent = '0';
            }
        } else {
            diasCalculados.textContent = '0';
        }
    }
    
    fechaInicio.addEventListener('change', function() {
        if (!fechaFin.value && this.value) {
            fechaFin.min = this.value;
        }
        calcularDias();
    });
    
    fechaFin.addEventListener('change', calcularDias);
});
</script>
@endpush
