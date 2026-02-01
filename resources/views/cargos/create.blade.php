@extends('layouts.app')

@section('title', 'Nuevo Cargo')

@section('content')
<div class="page-header">
    <div>
        <h1>Nuevo Cargo</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('cargos.index') }}">Cargos</a></li>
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
                    <i class="bi bi-briefcase me-2 text-primary"></i>Datos del Cargo
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('cargos.store') }}" method="POST">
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
                            <label class="form-label">Nivel Jerárquico</label>
                            <select name="nivel_jerarquico" class="form-select">
                                @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}" {{ old('nivel_jerarquico') == $i ? 'selected' : '' }}>Nivel {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Salario Mínimo</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="salario_minimo" class="form-control" 
                                       value="{{ old('salario_minimo') }}" step="0.01" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Salario Máximo</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="salario_maximo" class="form-control" 
                                       value="{{ old('salario_maximo') }}" step="0.01" min="0">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion') }}</textarea>
                        </div>
                        <div class="col-md-12">
                            <div class="form-check">
                                <input type="checkbox" name="requiere_titulo" class="form-check-input" id="requiere_titulo"
                                       {{ old('requiere_titulo') ? 'checked' : '' }}>
                                <label class="form-check-label" for="requiere_titulo">Requiere título universitario</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Guardar
                        </button>
                        <a href="{{ route('cargos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
