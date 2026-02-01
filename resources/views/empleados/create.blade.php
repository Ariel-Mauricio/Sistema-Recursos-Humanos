@extends('layouts.app')

@section('title', 'Nuevo Empleado')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <h1>Nuevo Empleado</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('empleados.index') }}">Empleados</a></li>
                <li class="breadcrumb-item active">Nuevo</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('empleados.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Volver
    </a>
</div>

<form action="{{ route('empleados.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="row g-4">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Personal Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-person-vcard me-2 text-primary"></i>
                        Información Personal
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
                                   value="{{ old('nombre') }}" placeholder="Ingrese el nombre" required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Apellido <span class="text-danger">*</span></label>
                            <input type="text" name="apellido" class="form-control @error('apellido') is-invalid @enderror" 
                                   value="{{ old('apellido') }}" placeholder="Ingrese el apellido" required>
                            @error('apellido')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cédula <span class="text-danger">*</span></label>
                            <input type="text" name="cedula" class="form-control @error('cedula') is-invalid @enderror" 
                                   value="{{ old('cedula') }}" placeholder="Ej: V-12345678" required>
                            @error('cedula')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha de Nacimiento <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_nacimiento" class="form-control @error('fecha_nacimiento') is-invalid @enderror" 
                                   value="{{ old('fecha_nacimiento') }}" required>
                            @error('fecha_nacimiento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Género <span class="text-danger">*</span></label>
                            <select name="genero" class="form-select @error('genero') is-invalid @enderror" required>
                                <option value="">Seleccione...</option>
                                <option value="M" {{ old('genero') == 'M' ? 'selected' : '' }}>Masculino</option>
                                <option value="F" {{ old('genero') == 'F' ? 'selected' : '' }}>Femenino</option>
                                <option value="Otro" {{ old('genero') == 'Otro' ? 'selected' : '' }}>Otro</option>
                            </select>
                            @error('genero')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Estado Civil</label>
                            <select name="estado_civil" class="form-select @error('estado_civil') is-invalid @enderror">
                                <option value="">Seleccione...</option>
                                <option value="soltero" {{ old('estado_civil') == 'soltero' ? 'selected' : '' }}>Soltero(a)</option>
                                <option value="casado" {{ old('estado_civil') == 'casado' ? 'selected' : '' }}>Casado(a)</option>
                                <option value="divorciado" {{ old('estado_civil') == 'divorciado' ? 'selected' : '' }}>Divorciado(a)</option>
                                <option value="viudo" {{ old('estado_civil') == 'viudo' ? 'selected' : '' }}>Viudo(a)</option>
                                <option value="union_libre" {{ old('estado_civil') == 'union_libre' ? 'selected' : '' }}>Unión Libre</option>
                            </select>
                            @error('estado_civil')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-telephone me-2 text-primary"></i>
                        Información de Contacto
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}" placeholder="correo@ejemplo.com" required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-phone"></i></span>
                                <input type="text" name="telefono" class="form-control @error('telefono') is-invalid @enderror" 
                                       value="{{ old('telefono') }}" placeholder="0414-1234567" required>
                            </div>
                            @error('telefono')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono de Emergencia</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone-plus"></i></span>
                                <input type="text" name="telefono_emergencia" class="form-control @error('telefono_emergencia') is-invalid @enderror" 
                                       value="{{ old('telefono_emergencia') }}" placeholder="0424-1234567">
                            </div>
                            @error('telefono_emergencia')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Dirección</label>
                            <textarea name="direccion" class="form-control @error('direccion') is-invalid @enderror" 
                                      rows="2" placeholder="Dirección completa">{{ old('direccion') }}</textarea>
                            @error('direccion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Employment Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-briefcase me-2 text-primary"></i>
                        Información Laboral
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Departamento <span class="text-danger">*</span></label>
                            <select name="departamento_id" class="form-select @error('departamento_id') is-invalid @enderror" required>
                                <option value="">Seleccione departamento...</option>
                                @foreach($departamentos ?? [] as $departamento)
                                    <option value="{{ $departamento->id }}" {{ old('departamento_id') == $departamento->id ? 'selected' : '' }}>
                                        {{ $departamento->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('departamento_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cargo <span class="text-danger">*</span></label>
                            <select name="cargo_id" class="form-select @error('cargo_id') is-invalid @enderror" required>
                                <option value="">Seleccione cargo...</option>
                                @foreach($cargos ?? [] as $cargo)
                                    <option value="{{ $cargo->id }}" {{ old('cargo_id') == $cargo->id ? 'selected' : '' }}>
                                        {{ $cargo->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('cargo_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha de Ingreso <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_inicio" class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                   value="{{ old('fecha_inicio', date('Y-m-d')) }}" required>
                            @error('fecha_inicio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Salario <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="salario_actual" step="0.01" min="0"
                                       class="form-control @error('salario_actual') is-invalid @enderror" 
                                       value="{{ old('salario_actual') }}" placeholder="0.00" required>
                            </div>
                            @error('salario_actual')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Supervisor</label>
                            <select name="supervisor_id" class="form-select @error('supervisor_id') is-invalid @enderror">
                                <option value="">Sin supervisor</option>
                                @foreach($empleados ?? [] as $empleado)
                                    <option value="{{ $empleado->id }}" {{ old('supervisor_id') == $empleado->id ? 'selected' : '' }}>
                                        {{ $empleado->nombre_completo }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supervisor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Financial Information -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-bank me-2 text-primary"></i>
                        Información Bancaria
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Banco</label>
                            <select name="banco" class="form-select @error('banco') is-invalid @enderror">
                                <option value="">Seleccione banco...</option>
                                <option value="Banesco" {{ old('banco') == 'Banesco' ? 'selected' : '' }}>Banesco</option>
                                <option value="Provincial" {{ old('banco') == 'Provincial' ? 'selected' : '' }}>Provincial</option>
                                <option value="Mercantil" {{ old('banco') == 'Mercantil' ? 'selected' : '' }}>Mercantil</option>
                                <option value="Venezuela" {{ old('banco') == 'Venezuela' ? 'selected' : '' }}>Venezuela</option>
                                <option value="BOD" {{ old('banco') == 'BOD' ? 'selected' : '' }}>BOD</option>
                                <option value="BNC" {{ old('banco') == 'BNC' ? 'selected' : '' }}>BNC</option>
                                <option value="Otro" {{ old('banco') == 'Otro' ? 'selected' : '' }}>Otro</option>
                            </select>
                            @error('banco')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Número de Cuenta</label>
                            <input type="text" name="cuenta_bancaria" class="form-control @error('cuenta_bancaria') is-invalid @enderror" 
                                   value="{{ old('cuenta_bancaria') }}" placeholder="0000-0000-00-0000000000">
                            @error('cuenta_bancaria')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <!-- Photo Upload -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-camera me-2 text-primary"></i>
                        Foto del Empleado
                    </h5>
                </div>
                <div class="card-body text-center">
                    <div class="avatar avatar-xl mx-auto mb-3" id="previewAvatar" style="width: 120px; height: 120px; font-size: 3rem;">
                        <i class="bi bi-person" id="defaultIcon"></i>
                        <img id="previewImage" src="" alt="" style="display: none; width: 100%; height: 100%; object-fit: cover; border-radius: inherit;">
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-upload me-2"></i>Subir Foto
                        </label>
                        <input type="file" name="foto" id="foto" accept="image/*" class="d-none">
                    </div>
                    <small class="text-muted">JPG, PNG o GIF. Máximo 2MB.</small>
                </div>
            </div>

            <!-- Status -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-toggle-on me-2 text-primary"></i>
                        Estado
                    </h5>
                </div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="estado" value="activo" id="estadoSwitch" 
                               {{ old('estado', 'activo') == 'activo' ? 'checked' : '' }} style="width: 3rem; height: 1.5rem;">
                        <label class="form-check-label ms-2" for="estadoSwitch">
                            <span class="fw-semibold" id="estadoLabel">Activo</span>
                            <br><small class="text-muted">El empleado podrá ser incluido en nómina y asistencia</small>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Quick Info -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2 text-primary"></i>
                        Información Importante
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-0">
                        <h6 class="alert-heading">
                            <i class="bi bi-lightbulb me-2"></i>Consejos
                        </h6>
                        <ul class="mb-0 small">
                            <li>Los campos marcados con <span class="text-danger">*</span> son obligatorios.</li>
                            <li>El email debe ser único en el sistema.</li>
                            <li>La cédula debe tener el formato correcto.</li>
                            <li>El salario se utiliza para calcular la nómina.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="card mt-4">
        <div class="card-body d-flex justify-content-between">
            <a href="{{ route('empleados.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-lg me-2"></i>Cancelar
            </a>
            <div class="d-flex gap-2">
                <button type="reset" class="btn btn-outline-warning">
                    <i class="bi bi-arrow-clockwise me-2"></i>Limpiar
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-2"></i>Guardar Empleado
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Photo preview
    const fotoInput = document.getElementById('foto');
    const previewImage = document.getElementById('previewImage');
    const defaultIcon = document.getElementById('defaultIcon');
    
    fotoInput.addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewImage.style.display = 'block';
                defaultIcon.style.display = 'none';
            }
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    // Estado switch label
    const estadoSwitch = document.getElementById('estadoSwitch');
    const estadoLabel = document.getElementById('estadoLabel');
    
    estadoSwitch.addEventListener('change', function() {
        estadoLabel.textContent = this.checked ? 'Activo' : 'Inactivo';
    });
});
</script>
@endpush
