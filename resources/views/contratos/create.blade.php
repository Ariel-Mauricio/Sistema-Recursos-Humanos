@extends('layouts.app')

@section('title', 'Nuevo Contrato')

@section('content')
<div class="page-header">
    <div>
        <h1>Nuevo Contrato</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('contratos.index') }}">Contratos</a></li>
                <li class="breadcrumb-item active">Nuevo</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('contratos.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Volver
    </a>
</div>

<form action="{{ route('contratos.store') }}" method="POST">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                        Información del Contrato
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
                        <div class="col-md-6">
                            <label class="form-label">Tipo de Contrato <span class="text-danger">*</span></label>
                            <select name="tipo_contrato_id" class="form-select @error('tipo_contrato_id') is-invalid @enderror" required>
                                <option value="">Seleccione tipo...</option>
                                @foreach($tiposContrato ?? [] as $tipo)
                                    <option value="{{ $tipo->id }}" {{ old('tipo_contrato_id') == $tipo->id ? 'selected' : '' }}>
                                        {{ $tipo->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tipo_contrato_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Salario <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="salario" step="0.01" class="form-control @error('salario') is-invalid @enderror" 
                                       value="{{ old('salario') }}" required>
                            </div>
                            @error('salario')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha de Inicio <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_inicio" class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                   value="{{ old('fecha_inicio', date('Y-m-d')) }}" required>
                            @error('fecha_inicio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha de Vencimiento <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_vencimiento" class="form-control @error('fecha_vencimiento') is-invalid @enderror" 
                                   value="{{ old('fecha_vencimiento') }}" required>
                            @error('fecha_vencimiento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Observaciones</label>
                            <textarea name="observaciones" class="form-control @error('observaciones') is-invalid @enderror" 
                                      rows="3" placeholder="Notas adicionales sobre el contrato...">{{ old('observaciones') }}</textarea>
                            @error('observaciones')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2 text-primary"></i>Información
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-0">
                        <ul class="mb-0 small">
                            <li>El contrato quedará asociado al empleado seleccionado.</li>
                            <li>El salario definido aquí se usará para la nómina.</li>
                            <li>Recibirás alertas cuando el contrato esté por vencer.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card mt-4">
        <div class="card-body d-flex justify-content-between">
            <a href="{{ route('contratos.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-lg me-2"></i>Cancelar
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-2"></i>Guardar Contrato
            </button>
        </div>
    </div>
</form>
@endsection
