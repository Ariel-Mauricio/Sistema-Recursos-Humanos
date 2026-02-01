@extends('layouts.app')

@section('title', 'Editar Tipo de Contrato')

@section('content')
<div class="page-header">
    <div>
        <h1>Editar Tipo de Contrato</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('tipos-contrato.index') }}">Tipos de Contrato</a></li>
                <li class="breadcrumb-item active">Editar</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-tags me-2 text-primary"></i>Datos del Tipo de Contrato
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('tipos-contrato.update', $tipoContrato) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
                                   value="{{ old('nombre', $tipoContrato->nombre) }}" required>
                            @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Duración (días)</label>
                            <input type="number" name="duracion_dias" class="form-control" 
                                   value="{{ old('duracion_dias', $tipoContrato->duracion_dias) }}" min="1">
                            <small class="text-muted">Dejar vacío si es indefinido</small>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $tipoContrato->descripcion) }}</textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Beneficios Descritos</label>
                            <textarea name="beneficios_descritos" class="form-control" rows="3">{{ old('beneficios_descritos', $tipoContrato->beneficios_descritos) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" name="es_indefinido" class="form-check-input" id="es_indefinido"
                                       {{ old('es_indefinido', $tipoContrato->es_indefinido) ? 'checked' : '' }}>
                                <label class="form-check-label" for="es_indefinido">Es contrato indefinido</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" name="requiere_renovacion" class="form-check-input" id="requiere_renovacion"
                                       {{ old('requiere_renovacion', $tipoContrato->requiere_renovacion) ? 'checked' : '' }}>
                                <label class="form-check-label" for="requiere_renovacion">Requiere renovación</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Actualizar
                        </button>
                        <a href="{{ route('tipos-contrato.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
