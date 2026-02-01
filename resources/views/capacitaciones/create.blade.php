@extends('layouts.app')

@section('title', 'Nueva Capacitación')

@section('content')
<div class="page-header">
    <div>
        <h1>Nueva Capacitación</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('capacitaciones.index') }}">Capacitaciones</a></li>
                <li class="breadcrumb-item active">Nueva Capacitación</li>
            </ol>
        </nav>
    </div>
</div>

<form action="{{ route('capacitaciones.store') }}" method="POST">
    @csrf
    
    <div class="row">
        <div class="col-lg-8">
            <!-- Información General -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-mortarboard me-2 text-primary"></i>Información de la Capacitación
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Nombre de la Capacitación <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
                                   value="{{ old('nombre') }}" required placeholder="Ej: Curso de Liderazgo Efectivo">
                            @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" 
                                      rows="3" placeholder="Describa los objetivos y contenido de la capacitación...">{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tipo <span class="text-danger">*</span></label>
                            <select name="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                                <option value="">Seleccionar</option>
                                <option value="presencial" {{ old('tipo') == 'presencial' ? 'selected' : '' }}>Presencial</option>
                                <option value="virtual" {{ old('tipo') == 'virtual' ? 'selected' : '' }}>Virtual</option>
                                <option value="mixta" {{ old('tipo') == 'mixta' ? 'selected' : '' }}>Mixta</option>
                            </select>
                            @error('tipo')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Categoría</label>
                            <select name="categoria" class="form-select @error('categoria') is-invalid @enderror">
                                <option value="">Seleccionar</option>
                                <option value="habilidades_blandas" {{ old('categoria') == 'habilidades_blandas' ? 'selected' : '' }}>Habilidades Blandas</option>
                                <option value="tecnico" {{ old('categoria') == 'tecnico' ? 'selected' : '' }}>Técnico</option>
                                <option value="seguridad" {{ old('categoria') == 'seguridad' ? 'selected' : '' }}>Seguridad</option>
                                <option value="liderazgo" {{ old('categoria') == 'liderazgo' ? 'selected' : '' }}>Liderazgo</option>
                                <option value="cumplimiento" {{ old('categoria') == 'cumplimiento' ? 'selected' : '' }}>Cumplimiento</option>
                                <option value="otro" {{ old('categoria') == 'otro' ? 'selected' : '' }}>Otro</option>
                            </select>
                            @error('categoria')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Duración (horas) <span class="text-danger">*</span></label>
                            <input type="number" name="duracion_horas" class="form-control @error('duracion_horas') is-invalid @enderror" 
                                   value="{{ old('duracion_horas') }}" min="1" required placeholder="Ej: 8">
                            @error('duracion_horas')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fechas y Horarios -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-calendar-range me-2 text-info"></i>Fechas y Horarios
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Fecha de Inicio <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_inicio" class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                   value="{{ old('fecha_inicio') }}" required>
                            @error('fecha_inicio')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fecha de Fin <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_fin" class="form-control @error('fecha_fin') is-invalid @enderror" 
                                   value="{{ old('fecha_fin') }}" required>
                            @error('fecha_fin')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Hora de Inicio</label>
                            <input type="time" name="hora_inicio" class="form-control @error('hora_inicio') is-invalid @enderror" 
                                   value="{{ old('hora_inicio') }}">
                            @error('hora_inicio')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Hora de Fin</label>
                            <input type="time" name="hora_fin" class="form-control @error('hora_fin') is-invalid @enderror" 
                                   value="{{ old('hora_fin') }}">
                            @error('hora_fin')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Instructor y Lugar -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-person-workspace me-2 text-warning"></i>Instructor y Lugar
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Instructor/Facilitador</label>
                            <input type="text" name="instructor" class="form-control @error('instructor') is-invalid @enderror" 
                                   value="{{ old('instructor') }}" placeholder="Nombre del instructor">
                            @error('instructor')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Proveedor/Empresa</label>
                            <input type="text" name="proveedor" class="form-control @error('proveedor') is-invalid @enderror" 
                                   value="{{ old('proveedor') }}" placeholder="Empresa que imparte la capacitación">
                            @error('proveedor')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Lugar/Ubicación</label>
                            <input type="text" name="lugar" class="form-control @error('lugar') is-invalid @enderror" 
                                   value="{{ old('lugar') }}" placeholder="Sala de capacitación, URL de la plataforma, etc.">
                            @error('lugar')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Cupo Máximo</label>
                            <input type="number" name="cupo_maximo" class="form-control @error('cupo_maximo') is-invalid @enderror" 
                                   value="{{ old('cupo_maximo') }}" min="1" placeholder="Número máximo de participantes">
                            @error('cupo_maximo')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Costo (USD)</label>
                            <input type="number" name="costo" class="form-control @error('costo') is-invalid @enderror" 
                                   value="{{ old('costo') }}" min="0" step="0.01" placeholder="Costo por participante">
                            @error('costo')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Participantes -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-people me-2 text-success"></i>Participantes
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" id="buscarEmpleado" placeholder="Buscar empleados...">
                        </div>
                    </div>
                    
                    <div class="table-responsive" style="max-height: 300px;">
                        <table class="table table-hover mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th style="width: 40px;">
                                        <input type="checkbox" class="form-check-input" id="selectAll">
                                    </th>
                                    <th>Empleado</th>
                                    <th>Departamento</th>
                                    <th>Cargo</th>
                                </tr>
                            </thead>
                            <tbody id="listaEmpleados">
                                @foreach($empleados ?? [] as $empleado)
                                <tr class="empleado-row">
                                    <td>
                                        <input type="checkbox" name="participantes[]" value="{{ $empleado->id }}" 
                                               class="form-check-input empleado-check"
                                               {{ in_array($empleado->id, old('participantes', [])) ? 'checked' : '' }}>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar avatar-sm">
                                                {{ strtoupper(substr($empleado->nombre, 0, 1)) }}{{ strtoupper(substr($empleado->apellido, 0, 1)) }}
                                            </div>
                                            <span>{{ $empleado->nombre_completo }}</span>
                                        </div>
                                    </td>
                                    <td><small class="text-muted">{{ $empleado->departamentoArea->nombre ?? 'N/A' }}</small></td>
                                    <td><small class="text-muted">{{ $empleado->cargo->nombre ?? 'N/A' }}</small></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3 pt-3 border-top">
                        <span class="text-muted">Seleccionados: </span>
                        <span class="badge bg-primary" id="contadorSeleccionados">0</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Estado -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-gear me-2 text-secondary"></i>Estado
                    </h5>
                </div>
                <div class="card-body">
                    <select name="estado" class="form-select @error('estado') is-invalid @enderror">
                        <option value="programada" {{ old('estado') == 'programada' ? 'selected' : '' }}>Programada</option>
                        <option value="en_curso" {{ old('estado') == 'en_curso' ? 'selected' : '' }}>En Curso</option>
                        <option value="completada" {{ old('estado') == 'completada' ? 'selected' : '' }}>Completada</option>
                        <option value="cancelada" {{ old('estado') == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                    </select>
                    @error('estado')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Requisitos -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-list-check me-2 text-info"></i>Requisitos
                    </h5>
                </div>
                <div class="card-body">
                    <textarea name="requisitos" class="form-control @error('requisitos') is-invalid @enderror" 
                              rows="4" placeholder="Requisitos previos para los participantes...">{{ old('requisitos') }}</textarea>
                    @error('requisitos')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Materiales -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-file-earmark-text me-2 text-warning"></i>Materiales
                    </h5>
                </div>
                <div class="card-body">
                    <textarea name="materiales" class="form-control @error('materiales') is-invalid @enderror" 
                              rows="4" placeholder="Materiales o recursos necesarios...">{{ old('materiales') }}</textarea>
                    @error('materiales')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Acciones -->
            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-check-circle me-2"></i>Crear Capacitación
                    </button>
                    <a href="{{ route('capacitaciones.index') }}" class="btn btn-outline-secondary w-100">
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
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.empleado-check');
    const contador = document.getElementById('contadorSeleccionados');
    const buscar = document.getElementById('buscarEmpleado');
    const filas = document.querySelectorAll('.empleado-row');
    
    function actualizarContador() {
        const seleccionados = document.querySelectorAll('.empleado-check:checked').length;
        contador.textContent = seleccionados;
    }
    
    selectAll.addEventListener('change', function() {
        checkboxes.forEach(cb => {
            if (cb.closest('tr').style.display !== 'none') {
                cb.checked = this.checked;
            }
        });
        actualizarContador();
    });
    
    checkboxes.forEach(cb => {
        cb.addEventListener('change', actualizarContador);
    });
    
    buscar.addEventListener('input', function() {
        const termino = this.value.toLowerCase();
        filas.forEach(fila => {
            const texto = fila.textContent.toLowerCase();
            fila.style.display = texto.includes(termino) ? '' : 'none';
        });
    });
    
    actualizarContador();
});
</script>
@endpush
