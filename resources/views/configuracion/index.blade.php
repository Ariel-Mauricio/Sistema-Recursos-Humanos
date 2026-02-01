@extends('layouts.app')

@section('title', 'Configuración - Sistema RRHH')
@section('page-title', 'Configuración del Sistema')

@section('content')
<p class="text-muted mb-4">Administra los parámetros y configuraciones del sistema</p>

<!-- Tabs -->
<ul class="nav nav-tabs mb-4" id="configTabs">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#general">
            <i class="bi bi-gear me-2"></i>General
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#nomina">
            <i class="bi bi-cash-stack me-2"></i>Nómina
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#asistencia">
            <i class="bi bi-clock me-2"></i>Asistencia
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#sistema">
            <i class="bi bi-sliders me-2"></i>Sistema
        </button>
    </li>
</ul>

<div class="tab-content">
    <!-- Tab General -->
    <div class="tab-pane fade show active" id="general">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-building me-2"></i>Información de la Empresa
            </div>
            <div class="card-body">
                <form action="{{ route('parametros.actualizar') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">País de Operación</label>
                            <input type="text" class="form-control" value="{{ $parametros->firstWhere('clave', 'PAIS_OPERACION')?->valor ?? 'Colombia' }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Moneda del Sistema</label>
                            <input type="text" class="form-control" value="{{ $parametros->firstWhere('clave', 'MONEDA_SISTEMA')?->valor ?? 'COP' }}" readonly>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Nombre de la Empresa</label>
                            <input type="text" name="empresa_nombre" class="form-control" 
                                   value="{{ $parametros->firstWhere('clave', 'EMPRESA_NOMBRE')?->valor ?? '' }}"
                                   placeholder="Ingresa el nombre">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIT</label>
                            <input type="text" name="empresa_nit" class="form-control" 
                                   value="{{ $parametros->firstWhere('clave', 'EMPRESA_NIT')?->valor ?? '' }}"
                                   placeholder="Número de identificación">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="empresa_email" class="form-control" 
                                   value="{{ $parametros->firstWhere('clave', 'EMPRESA_EMAIL')?->valor ?? '' }}"
                                   placeholder="empresa@ejemplo.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="empresa_telefono" class="form-control" 
                                   value="{{ $parametros->firstWhere('clave', 'EMPRESA_TELEFONO')?->valor ?? '' }}"
                                   placeholder="+57 1 234 5678">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tab Nómina -->
    <div class="tab-pane fade" id="nomina">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-cash-stack me-2"></i>Parámetros de Nómina
            </div>
            <div class="card-body">
                <form action="{{ route('parametros.actualizar') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Salario Mínimo</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="salario_minimo" class="form-control" 
                                       value="{{ $parametros->firstWhere('clave', 'SALARIO_MINIMO')?->valor ?? '1300000' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Auxilio de Transporte</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="auxilio_transporte" class="form-control" 
                                       value="{{ $parametros->firstWhere('clave', 'AUXILIO_TRANSPORTE')?->valor ?? '140606' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">% Aporte Salud Empleado</label>
                            <div class="input-group">
                                <input type="number" step="0.01" name="aporte_salud" class="form-control" 
                                       value="{{ $parametros->firstWhere('clave', 'APORTE_SALUD_EMPLEADO')?->valor ?? '4' }}">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">% Aporte Pensión Empleado</label>
                            <div class="input-group">
                                <input type="number" step="0.01" name="aporte_pension" class="form-control" 
                                       value="{{ $parametros->firstWhere('clave', 'APORTE_PENSION_EMPLEADO')?->valor ?? '4' }}">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tab Asistencia -->
    <div class="tab-pane fade" id="asistencia">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock me-2"></i>Parámetros de Asistencia
            </div>
            <div class="card-body">
                <form action="{{ route('parametros.actualizar') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Hora de Entrada Estándar</label>
                            <input type="time" name="hora_entrada" class="form-control" 
                                   value="{{ $parametros->firstWhere('clave', 'HORA_ENTRADA')?->valor ?? '08:00' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hora de Salida Estándar</label>
                            <input type="time" name="hora_salida" class="form-control" 
                                   value="{{ $parametros->firstWhere('clave', 'HORA_SALIDA')?->valor ?? '17:00' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Minutos de Tolerancia</label>
                            <input type="number" name="tolerancia" class="form-control" 
                                   value="{{ $parametros->firstWhere('clave', 'TOLERANCIA_ENTRADA')?->valor ?? '15' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Horas de Almuerzo</label>
                            <input type="number" step="0.5" name="horas_almuerzo" class="form-control" 
                                   value="{{ $parametros->firstWhere('clave', 'HORAS_ALMUERZO')?->valor ?? '1' }}">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tab Sistema -->
    <div class="tab-pane fade" id="sistema">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-sliders me-2"></i>Configuración del Sistema
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-database me-2"></i>Base de Datos</h6>
                                <p class="text-muted small mb-0">Estado: <span class="badge bg-success">Conectada</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-hdd me-2"></i>Almacenamiento</h6>
                                <p class="text-muted small mb-0">Documentos guardados en disco local</p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <h6><i class="bi bi-shield-check me-2"></i>Seguridad</h6>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="auditoria" checked>
                    <label class="form-check-label" for="auditoria">Registrar auditoría de acciones</label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="2fa">
                    <label class="form-check-label" for="2fa">Autenticación de dos factores</label>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
