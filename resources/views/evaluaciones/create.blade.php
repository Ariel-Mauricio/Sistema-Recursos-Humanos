@extends('layouts.app')

@section('title', 'Nueva Evaluación de Desempeño')

@section('content')
<div class="page-header">
    <div>
        <h1>Nueva Evaluación de Desempeño</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('evaluaciones.index') }}">Evaluaciones</a></li>
                <li class="breadcrumb-item active">Nueva Evaluación</li>
            </ol>
        </nav>
    </div>
</div>

<form action="{{ route('evaluaciones.store') }}" method="POST">
    @csrf
    
    <div class="row">
        <div class="col-lg-8">
            <!-- Información General -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-person-badge me-2 text-primary"></i>Información General
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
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
                            <label class="form-label">Período <span class="text-danger">*</span></label>
                            <select name="periodo" class="form-select @error('periodo') is-invalid @enderror" required>
                                <option value="">Seleccionar período</option>
                                <option value="2024-Q1" {{ old('periodo') == '2024-Q1' ? 'selected' : '' }}>2024 - Q1 (Ene-Mar)</option>
                                <option value="2024-Q2" {{ old('periodo') == '2024-Q2' ? 'selected' : '' }}>2024 - Q2 (Abr-Jun)</option>
                                <option value="2024-Q3" {{ old('periodo') == '2024-Q3' ? 'selected' : '' }}>2024 - Q3 (Jul-Sep)</option>
                                <option value="2024-Q4" {{ old('periodo') == '2024-Q4' ? 'selected' : '' }}>2024 - Q4 (Oct-Dic)</option>
                                <option value="2025-Q1" {{ old('periodo') == '2025-Q1' ? 'selected' : '' }}>2025 - Q1 (Ene-Mar)</option>
                                <option value="2025-Q2" {{ old('periodo') == '2025-Q2' ? 'selected' : '' }}>2025 - Q2 (Abr-Jun)</option>
                            </select>
                            @error('periodo')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fecha de Evaluación <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_evaluacion" 
                                   class="form-control @error('fecha_evaluacion') is-invalid @enderror" 
                                   value="{{ old('fecha_evaluacion', date('Y-m-d')) }}" required>
                            @error('fecha_evaluacion')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Evaluador <span class="text-danger">*</span></label>
                            <input type="text" name="evaluador" 
                                   class="form-control @error('evaluador') is-invalid @enderror" 
                                   value="{{ old('evaluador') }}" required
                                   placeholder="Nombre del evaluador">
                            @error('evaluador')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Criterios de Evaluación -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-star me-2 text-warning"></i>Criterios de Evaluación
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">Califique cada criterio del 1 al 10, donde 1 es el mínimo y 10 el máximo.</p>
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label d-flex justify-content-between">
                                <span>Calidad del Trabajo</span>
                                <span class="badge bg-primary" id="badge_calidad">5</span>
                            </label>
                            <input type="range" name="calidad_trabajo" class="form-range criterio-range" 
                                   min="1" max="10" value="{{ old('calidad_trabajo', 5) }}" 
                                   data-badge="badge_calidad">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label d-flex justify-content-between">
                                <span>Productividad</span>
                                <span class="badge bg-primary" id="badge_productividad">5</span>
                            </label>
                            <input type="range" name="productividad" class="form-range criterio-range" 
                                   min="1" max="10" value="{{ old('productividad', 5) }}" 
                                   data-badge="badge_productividad">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label d-flex justify-content-between">
                                <span>Conocimientos Técnicos</span>
                                <span class="badge bg-primary" id="badge_conocimientos">5</span>
                            </label>
                            <input type="range" name="conocimientos_tecnicos" class="form-range criterio-range" 
                                   min="1" max="10" value="{{ old('conocimientos_tecnicos', 5) }}" 
                                   data-badge="badge_conocimientos">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label d-flex justify-content-between">
                                <span>Trabajo en Equipo</span>
                                <span class="badge bg-primary" id="badge_equipo">5</span>
                            </label>
                            <input type="range" name="trabajo_equipo" class="form-range criterio-range" 
                                   min="1" max="10" value="{{ old('trabajo_equipo', 5) }}" 
                                   data-badge="badge_equipo">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label d-flex justify-content-between">
                                <span>Comunicación</span>
                                <span class="badge bg-primary" id="badge_comunicacion">5</span>
                            </label>
                            <input type="range" name="comunicacion" class="form-range criterio-range" 
                                   min="1" max="10" value="{{ old('comunicacion', 5) }}" 
                                   data-badge="badge_comunicacion">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label d-flex justify-content-between">
                                <span>Puntualidad y Asistencia</span>
                                <span class="badge bg-primary" id="badge_puntualidad">5</span>
                            </label>
                            <input type="range" name="puntualidad" class="form-range criterio-range" 
                                   min="1" max="10" value="{{ old('puntualidad', 5) }}" 
                                   data-badge="badge_puntualidad">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label d-flex justify-content-between">
                                <span>Iniciativa</span>
                                <span class="badge bg-primary" id="badge_iniciativa">5</span>
                            </label>
                            <input type="range" name="iniciativa" class="form-range criterio-range" 
                                   min="1" max="10" value="{{ old('iniciativa', 5) }}" 
                                   data-badge="badge_iniciativa">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label d-flex justify-content-between">
                                <span>Liderazgo</span>
                                <span class="badge bg-primary" id="badge_liderazgo">5</span>
                            </label>
                            <input type="range" name="liderazgo" class="form-range criterio-range" 
                                   min="1" max="10" value="{{ old('liderazgo', 5) }}" 
                                   data-badge="badge_liderazgo">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comentarios -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-chat-left-text me-2 text-info"></i>Comentarios y Observaciones
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Fortalezas</label>
                            <textarea name="fortalezas" class="form-control @error('fortalezas') is-invalid @enderror" 
                                      rows="3" placeholder="Describa las fortalezas del empleado...">{{ old('fortalezas') }}</textarea>
                            @error('fortalezas')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Áreas de Mejora</label>
                            <textarea name="areas_mejora" class="form-control @error('areas_mejora') is-invalid @enderror" 
                                      rows="3" placeholder="Describa las áreas que necesitan mejora...">{{ old('areas_mejora') }}</textarea>
                            @error('areas_mejora')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Objetivos para el Próximo Período</label>
                            <textarea name="objetivos" class="form-control @error('objetivos') is-invalid @enderror" 
                                      rows="3" placeholder="Defina los objetivos para el siguiente período...">{{ old('objetivos') }}</textarea>
                            @error('objetivos')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Comentarios Adicionales</label>
                            <textarea name="comentarios" class="form-control @error('comentarios') is-invalid @enderror" 
                                      rows="3" placeholder="Comentarios adicionales...">{{ old('comentarios') }}</textarea>
                            @error('comentarios')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Resumen de Puntuación -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-speedometer2 me-2 text-success"></i>Resumen de Puntuación
                    </h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="display-2 fw-bold" id="puntuacionTotal">50.0</div>
                        <div class="text-muted">Puntuación Final</div>
                    </div>
                    
                    <div class="mb-3">
                        <span class="badge fs-5" id="calificacionBadge">Regular</span>
                    </div>
                    
                    <div class="progress mb-3" style="height: 20px;">
                        <div class="progress-bar" id="progressBar" role="progressbar" style="width: 50%"></div>
                    </div>
                    
                    <input type="hidden" name="puntuacion" id="puntuacionInput" value="50">
                </div>
            </div>

            <!-- Escala de Calificación -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-list-ol me-2 text-info"></i>Escala de Calificación
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                        <span class="badge bg-success">Excelente</span>
                        <span class="text-muted">90 - 100</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                        <span class="badge bg-info">Bueno</span>
                        <span class="text-muted">75 - 89</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                        <span class="badge bg-warning">Regular</span>
                        <span class="text-muted">60 - 74</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-danger">Deficiente</span>
                        <span class="text-muted">0 - 59</span>
                    </div>
                </div>
            </div>

            <!-- Acciones -->
            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-check-circle me-2"></i>Guardar Evaluación
                    </button>
                    <a href="{{ route('evaluaciones.index') }}" class="btn btn-outline-secondary w-100">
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
    const ranges = document.querySelectorAll('.criterio-range');
    const puntuacionTotal = document.getElementById('puntuacionTotal');
    const puntuacionInput = document.getElementById('puntuacionInput');
    const calificacionBadge = document.getElementById('calificacionBadge');
    const progressBar = document.getElementById('progressBar');
    
    function calcularPuntuacion() {
        let suma = 0;
        let count = 0;
        
        ranges.forEach(range => {
            const badge = document.getElementById(range.dataset.badge);
            if (badge) {
                badge.textContent = range.value;
            }
            suma += parseInt(range.value);
            count++;
        });
        
        const promedio = (suma / count) * 10;
        puntuacionTotal.textContent = promedio.toFixed(1);
        puntuacionInput.value = promedio.toFixed(1);
        progressBar.style.width = promedio + '%';
        
        // Determinar calificación y color
        let calificacion, colorClass;
        if (promedio >= 90) {
            calificacion = 'Excelente';
            colorClass = 'bg-success';
        } else if (promedio >= 75) {
            calificacion = 'Bueno';
            colorClass = 'bg-info';
        } else if (promedio >= 60) {
            calificacion = 'Regular';
            colorClass = 'bg-warning';
        } else {
            calificacion = 'Deficiente';
            colorClass = 'bg-danger';
        }
        
        calificacionBadge.textContent = calificacion;
        calificacionBadge.className = 'badge fs-5 ' + colorClass;
        progressBar.className = 'progress-bar ' + colorClass;
    }
    
    ranges.forEach(range => {
        range.addEventListener('input', calcularPuntuacion);
    });
    
    // Calcular inicialmente
    calcularPuntuacion();
});
</script>
@endpush
