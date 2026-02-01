@extends('layouts.app')

@section('title', 'Registrar Asistencia')

@section('content')
<div class="page-header">
    <div>
        <h1>Registrar Asistencia</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('asistencia.index') }}">Asistencia</a></li>
                <li class="breadcrumb-item active">Registrar</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('asistencia.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Volver
    </a>
</div>

<form action="{{ route('asistencia.store') }}" method="POST">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-clock me-2 text-primary"></i>Datos de Asistencia
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Empleado <span class="text-danger">*</span></label>
                            <select name="empleado_id" class="form-select @error('empleado_id') is-invalid @enderror" required>
                                <option value="">Seleccione empleado...</option>
                                @foreach($empleados ?? [] as $empleado)
                                    <option value="{{ $empleado->id }}" {{ old('empleado_id', request('empleado_id')) == $empleado->id ? 'selected' : '' }}>
                                        {{ $empleado->nombre_completo }} - {{ $empleado->cedula }}
                                    </option>
                                @endforeach
                            </select>
                            @error('empleado_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Fecha <span class="text-danger">*</span></label>
                            <input type="date" name="fecha" class="form-control @error('fecha') is-invalid @enderror" 
                                   value="{{ old('fecha', date('Y-m-d')) }}" required>
                            @error('fecha')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Hora de Entrada</label>
                            <input type="time" name="hora_entrada" class="form-control @error('hora_entrada') is-invalid @enderror" 
                                   value="{{ old('hora_entrada', '08:00') }}">
                            @error('hora_entrada')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Hora de Salida</label>
                            <input type="time" name="hora_salida" class="form-control @error('hora_salida') is-invalid @enderror" 
                                   value="{{ old('hora_salida', '17:00') }}">
                            @error('hora_salida')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Estado <span class="text-danger">*</span></label>
                            <select name="estado" class="form-select @error('estado') is-invalid @enderror" required>
                                <option value="presente" {{ old('estado') == 'presente' ? 'selected' : '' }}>Presente</option>
                                <option value="tardanza" {{ old('estado') == 'tardanza' ? 'selected' : '' }}>Tardanza</option>
                                <option value="ausente" {{ old('estado') == 'ausente' ? 'selected' : '' }}>Ausente</option>
                                <option value="permiso" {{ old('estado') == 'permiso' ? 'selected' : '' }}>Con Permiso</option>
                            </select>
                            @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Observaciones</label>
                            <textarea name="observaciones" class="form-control" rows="2" 
                                      placeholder="Notas adicionales...">{{ old('observaciones') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2 text-primary"></i>Información
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-0">
                        <ul class="mb-0 small">
                            <li>La hora de entrada estándar es 8:00 AM.</li>
                            <li>Entradas después de 8:15 AM se marcan como tardanza.</li>
                            <li>Las horas trabajadas se calculan automáticamente.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card mt-4">
        <div class="card-body d-flex justify-content-between">
            <a href="{{ route('asistencia.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-lg me-2"></i>Cancelar
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-2"></i>Registrar Asistencia
            </button>
        </div>
    </div>
</form>
@endsection
