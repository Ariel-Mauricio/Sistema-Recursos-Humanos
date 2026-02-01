@extends('layouts.app')

@section('title', 'Nuevo Departamento')

@section('content')
<div class="page-header">
    <div>
        <h1>Nuevo Departamento</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('departamentos.index') }}">Departamentos</a></li>
                <li class="breadcrumb-item active">Nuevo</li>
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
                <form action="{{ route('departamentos.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
                                   value="{{ old('nombre') }}" required>
                            @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gerente</label>
                            <select name="gerente_id" class="form-select">
                                <option value="">Sin asignar</option>
                                @foreach($empleados as $empleado)
                                <option value="{{ $empleado->id }}" {{ old('gerente_id') == $empleado->id ? 'selected' : '' }}>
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
                                       value="{{ old('presupuesto_anual') }}" step="0.01" min="0">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion') }}</textarea>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Guardar
                        </button>
                        <a href="{{ route('departamentos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
