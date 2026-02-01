@extends('layouts.app')

@section('title', 'Editar Empleado - Sistema RRHH')

@section('content')
<div class="page-header">
    <h1 class="page-title"><i class="fas fa-edit"></i> Editar Empleado: {{ $empleado->nombre_completo }}</h1>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-file-alt"></i> Información del Empleado
            </div>
            <div class="card-body">
                <form action="{{ route('empleados.update', $empleado) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Personal Information -->
                    <h5 class="mb-3 mt-4">
                        <i class="fas fa-id-card"></i> Datos Personales
                    </h5>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="cedula" class="form-label">Cédula de Ciudadanía *</label>
                            <input type="text" class="form-control @error('cedula') is-invalid @enderror" 
                                id="cedula" name="cedula" value="{{ old('cedula', $empleado->cedula) }}" required>
                            @error('cedula')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="nombre" class="form-label">Nombre *</label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                id="nombre" name="nombre" value="{{ old('nombre', $empleado->nombre) }}" required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="apellido" class="form-label">Apellido *</label>
                            <input type="text" class="form-control @error('apellido') is-invalid @enderror" 
                                id="apellido" name="apellido" value="{{ old('apellido', $empleado->apellido) }}" required>
                            @error('apellido')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                id="email" name="email" value="{{ old('email', $empleado->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control @error('telefono') is-invalid @enderror" 
                                id="telefono" name="telefono" value="{{ old('telefono', $empleado->telefono) }}">
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento *</label>
                            <input type="date" class="form-control @error('fecha_nacimiento') is-invalid @enderror" 
                                id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $empleado->fecha_nacimiento) }}" required>
                            @error('fecha_nacimiento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="genero" class="form-label">Género *</label>
                            <select class="form-select @error('genero') is-invalid @enderror" 
                                id="genero" name="genero" required>
                                <option value="">Seleccionar...</option>
                                <option value="M" {{ old('genero', $empleado->genero) == 'M' ? 'selected' : '' }}>Masculino</option>
                                <option value="F" {{ old('genero', $empleado->genero) == 'F' ? 'selected' : '' }}>Femenino</option>
                                <option value="O" {{ old('genero', $empleado->genero) == 'O' ? 'selected' : '' }}>Otro</option>
                            </select>
                            @error('genero')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="estado_civil" class="form-label">Estado Civil</label>
                            <select class="form-select @error('estado_civil') is-invalid @enderror" 
                                id="estado_civil" name="estado_civil">
                                <option value="">Seleccionar...</option>
                                <option value="soltero" {{ old('estado_civil', $empleado->estado_civil) == 'soltero' ? 'selected' : '' }}>Soltero</option>
                                <option value="casado" {{ old('estado_civil', $empleado->estado_civil) == 'casado' ? 'selected' : '' }}>Casado</option>
                                <option value="divorciado" {{ old('estado_civil', $empleado->estado_civil) == 'divorciado' ? 'selected' : '' }}>Divorciado</option>
                                <option value="viudo" {{ old('estado_civil', $empleado->estado_civil) == 'viudo' ? 'selected' : '' }}>Viudo</option>
                            </select>
                            @error('estado_civil')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="direccion" class="form-label">Dirección</label>
                            <textarea class="form-control @error('direccion') is-invalid @enderror" 
                                id="direccion" name="direccion" rows="2">{{ old('direccion', $empleado->direccion) }}</textarea>
                            @error('direccion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Employment Information -->
                    <h5 class="mb-3 mt-4">
                        <i class="fas fa-briefcase"></i> Datos Laborales
                    </h5>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="departamento_id" class="form-label">Departamento *</label>
                            <select class="form-select @error('departamento_id') is-invalid @enderror" 
                                id="departamento_id" name="departamento_id" required>
                                <option value="">Seleccionar...</option>
                                @foreach($departamentos as $dept)
                                <option value="{{ $dept->id }}" {{ old('departamento_id', $empleado->departamento_id) == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->nombre }}
                                </option>
                                @endforeach
                            </select>
                            @error('departamento_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="cargo_id" class="form-label">Cargo *</label>
                            <select class="form-select @error('cargo_id') is-invalid @enderror" 
                                id="cargo_id" name="cargo_id" required>
                                <option value="">Seleccionar...</option>
                                @foreach($cargos as $cargo)
                                <option value="{{ $cargo->id }}" {{ old('cargo_id', $empleado->cargo_id) == $cargo->id ? 'selected' : '' }}>
                                    {{ $cargo->nombre }}
                                </option>
                                @endforeach
                            </select>
                            @error('cargo_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="fecha_inicio" class="form-label">Fecha de Ingreso *</label>
                            <input type="date" class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio', $empleado->fecha_inicio) }}" required>
                            @error('fecha_inicio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="salario_base" class="form-label">Salario Base *</label>
                            <input type="number" class="form-control @error('salario_base') is-invalid @enderror" 
                                id="salario_base" name="salario_base" value="{{ old('salario_base', $empleado->salario_base) }}" 
                                step="0.01" required>
                            @error('salario_base')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="supervisor_id" class="form-label">Supervisor</label>
                            <select class="form-select @error('supervisor_id') is-invalid @enderror" 
                                id="supervisor_id" name="supervisor_id">
                                <option value="">Seleccionar...</option>
                                @foreach($supervisores as $sup)
                                <option value="{{ $sup->id }}" {{ old('supervisor_id', $empleado->supervisor_id) == $sup->id ? 'selected' : '' }}>
                                    {{ $sup->nombre_completo }}
                                </option>
                                @endforeach
                            </select>
                            @error('supervisor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="estado" class="form-label">Estado</label>
                            <select class="form-select @error('estado') is-invalid @enderror" 
                                id="estado" name="estado" required>
                                <option value="activo" {{ old('estado', $empleado->estado) == 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ old('estado', $empleado->estado) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                            @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar Empleado
                            </button>
                            <a href="{{ route('empleados.show', $empleado) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
