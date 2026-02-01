@extends('layouts.app')

@section('title', 'Editar Departamento')

@section('content')
<div class="page-header">
    <div>
        <h1>Editar Departamento</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('departamentos.index') }}">Departamentos</a></li>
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
                    <i class="bi bi-building me-2 text-primary"></i>Datos del Departamento
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('departamentos.update', $departamento) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
                                   value="{{ old('nombre', $departamento->nombre) }}" required>
                            @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gerente</label>
                            <select name="gerente_id" class="form-select">
                                <option value="">Sin asignar</option>
                                @foreach($empleados as $empleado)
                                <option value="{{ $empleado->id }}" {{ old('gerente_id', $departamento->gerente_id) == $empleado->id ? 'selected' : '' }}>
                                    {{ $empleado->nombre_completo }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Presupuesto Anual</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="presupuesto_anual" class="form-control" 
                                       value="{{ old('presupuesto_anual', $departamento->presupuesto_anual) }}" step="0.01" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Estado</label>
                            <select name="estado" class="form-select">
                                <option value="activo" {{ old('estado', $departamento->estado) == 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ old('estado', $departamento->estado) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $departamento->descripcion) }}</textarea>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Actualizar
                        </button>
                        <a href="{{ route('departamentos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
