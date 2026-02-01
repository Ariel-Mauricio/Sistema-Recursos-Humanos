@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('empleados.index') }}" class="text-decoration-none">Empleados</a></li>
                <li class="breadcrumb-item active">{{ $empleado->nombre_completo }}</li>
            </ol>
        </nav>
        <h4 class="mb-0 fw-bold">Perfil del Empleado</h4>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('empleados.edit', $empleado) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> Editar
        </a>
        <a href="{{ route('empleados.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Volver
        </a>
    </div>
</div>

<!-- Profile Header -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-auto">
                <div class="avatar-xl rounded-circle d-flex align-items-center justify-content-center" 
                     style="width: 100px; height: 100px; background: linear-gradient(135deg, #1e3a5f 0%, #0ea5e9 100%);">
                    <span class="text-white fw-bold" style="font-size: 2.5rem;">
                        {{ strtoupper(substr($empleado->nombre, 0, 1)) }}{{ strtoupper(substr($empleado->apellido, 0, 1)) }}
                    </span>
                </div>
            </div>
            <div class="col">
                <h3 class="mb-1 fw-bold">{{ $empleado->nombre_completo }}</h3>
                <p class="text-muted mb-2">
                    <i class="bi bi-briefcase me-1"></i> {{ $empleado->cargo->nombre ?? 'Sin cargo' }}
                    <span class="mx-2">•</span>
                    <i class="bi bi-building me-1"></i> {{ $empleado->departamentoArea->nombre ?? 'Sin departamento' }}
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    @if($empleado->estado == 'activo')
                        <span class="badge bg-success px-3 py-2"><i class="bi bi-check-circle me-1"></i> Activo</span>
                    @else
                        <span class="badge bg-danger px-3 py-2"><i class="bi bi-x-circle me-1"></i> Inactivo</span>
                    @endif
                    <span class="badge bg-info px-3 py-2">
                        <i class="bi bi-calendar-check me-1"></i> 
                        Ingreso: {{ $empleado->fecha_ingreso ? $empleado->fecha_ingreso->format('d/m/Y') : 'N/A' }}
                    </span>
                    <span class="badge bg-secondary px-3 py-2">
                        <i class="bi bi-hash me-1"></i> 
                        Cédula: {{ $empleado->cedula }}
                    </span>
                </div>
            </div>
            <div class="col-auto text-end">
                <div class="text-muted small">Salario Actual</div>
                <h4 class="fw-bold text-success mb-0">${{ number_format($empleado->salario_actual ?? 0, 2) }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" 
                     style="width: 50px; height: 50px; background-color: #e0f2fe;">
                    <i class="bi bi-calendar2-heart text-primary" style="font-size: 1.5rem;"></i>
                </div>
                <h3 class="fw-bold mb-1">{{ $empleado->diasVacacionesDisponibles ?? 0 }}</h3>
                <p class="text-muted small mb-0">Días Vacaciones Disponibles</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" 
                     style="width: 50px; height: 50px; background-color: #dcfce7;">
                    <i class="bi bi-file-earmark-text text-success" style="font-size: 1.5rem;"></i>
                </div>
                <h3 class="fw-bold mb-1">{{ $empleado->contratos->count() }}</h3>
                <p class="text-muted small mb-0">Contratos Totales</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" 
                     style="width: 50px; height: 50px; background-color: #fef3c7;">
                    <i class="bi bi-cash-coin text-warning" style="font-size: 1.5rem;"></i>
                </div>
                <h3 class="fw-bold mb-1">{{ $empleado->nominas()->count() }}</h3>
                <p class="text-muted small mb-0">Nóminas Procesadas</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" 
                     style="width: 50px; height: 50px; background-color: #f3e8ff;">
                    <i class="bi bi-star text-purple" style="font-size: 1.5rem; color: #9333ea;"></i>
                </div>
                <h3 class="fw-bold mb-1">{{ $empleado->evaluaciones()->count() }}</h3>
                <p class="text-muted small mb-0">Evaluaciones Realizadas</p>
            </div>
        </div>
    </div>
</div>

<!-- Information Cards -->
<div class="row g-4 mb-4">
    <!-- Personal Information -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-4 pb-2">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-person-vcard me-2 text-primary"></i>Información Personal
                </h5>
            </div>
            <div class="card-body pt-2">
                <div class="row g-3">
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Nombre</label>
                        <p class="mb-0 fw-medium">{{ $empleado->nombre }}</p>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Apellido</label>
                        <p class="mb-0 fw-medium">{{ $empleado->apellido }}</p>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Cédula</label>
                        <p class="mb-0 fw-medium">{{ $empleado->cedula }}</p>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Género</label>
                        <p class="mb-0 fw-medium">
                            @if($empleado->genero == 'M')
                                <i class="bi bi-gender-male text-primary me-1"></i> Masculino
                            @elseif($empleado->genero == 'F')
                                <i class="bi bi-gender-female text-danger me-1"></i> Femenino
                            @else
                                Otro
                            @endif
                        </p>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Fecha de Nacimiento</label>
                        <p class="mb-0 fw-medium">{{ $empleado->fecha_nacimiento ? $empleado->fecha_nacimiento->format('d/m/Y') : 'N/A' }}</p>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Estado Civil</label>
                        <p class="mb-0 fw-medium">{{ ucfirst($empleado->estado_civil ?? 'N/A') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Information -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-4 pb-2">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-telephone me-2 text-primary"></i>Información de Contacto
                </h5>
            </div>
            <div class="card-body pt-2">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="text-muted small text-uppercase">Email</label>
                        <p class="mb-0 fw-medium">
                            <a href="mailto:{{ $empleado->email }}" class="text-decoration-none">
                                <i class="bi bi-envelope me-1"></i> {{ $empleado->email }}
                            </a>
                        </p>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Teléfono</label>
                        <p class="mb-0 fw-medium">
                            <i class="bi bi-phone me-1 text-muted"></i> {{ $empleado->telefono ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Teléfono Emergencia</label>
                        <p class="mb-0 fw-medium">
                            <i class="bi bi-telephone-plus me-1 text-danger"></i> {{ $empleado->telefono_emergencia ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small text-uppercase">Dirección</label>
                        <p class="mb-0 fw-medium">
                            <i class="bi bi-geo-alt me-1 text-muted"></i> {{ $empleado->direccion ?? 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Employment Information -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-4 pb-2">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-briefcase me-2 text-primary"></i>Información Laboral
                </h5>
            </div>
            <div class="card-body pt-2">
                <div class="row g-3">
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Cargo</label>
                        <p class="mb-0 fw-medium">{{ $empleado->cargo->nombre ?? 'N/A' }}</p>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Departamento</label>
                        <p class="mb-0 fw-medium">{{ $empleado->departamentoArea->nombre ?? 'N/A' }}</p>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Fecha de Ingreso</label>
                        <p class="mb-0 fw-medium">{{ $empleado->fecha_ingreso ? $empleado->fecha_ingreso->format('d/m/Y') : 'N/A' }}</p>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Antigüedad</label>
                        <p class="mb-0 fw-medium">
                            @if($empleado->fecha_ingreso)
                                {{ $empleado->fecha_ingreso->diffForHumans(null, true) }}
                            @else
                                N/A
                            @endif
                        </p>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Estado</label>
                        <p class="mb-0">
                            @if($empleado->estado == 'activo')
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Supervisor</label>
                        <p class="mb-0 fw-medium">
                            @if($empleado->supervisor)
                                {{ $empleado->supervisor->nombre_completo }}
                            @else
                                <span class="text-muted">Sin supervisor</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Information -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-4 pb-2">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-bank me-2 text-primary"></i>Información Financiera
                </h5>
            </div>
            <div class="card-body pt-2">
                <div class="row g-3">
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Salario Actual</label>
                        <p class="mb-0 fw-bold text-success fs-5">${{ number_format($empleado->salario_actual ?? 0, 2) }}</p>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Tipo de Contrato</label>
                        <p class="mb-0 fw-medium">
                            @if($empleado->contratos->last())
                                {{ $empleado->contratos->last()->tipoContrato->nombre ?? 'N/A' }}
                            @else
                                <span class="text-muted">Sin contrato</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Banco</label>
                        <p class="mb-0 fw-medium">{{ $empleado->banco ?? 'N/A' }}</p>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase">Cuenta Bancaria</label>
                        <p class="mb-0 fw-medium">{{ $empleado->cuenta_bancaria ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabs Section -->
<div class="card mb-4">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="contratos-tab" data-bs-toggle="tab" href="#contratos" role="tab">
                    <i class="bi bi-file-earmark-text me-1"></i> Contratos
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="nomina-tab" data-bs-toggle="tab" href="#nomina" role="tab">
                    <i class="bi bi-cash-stack me-1"></i> Nóminas
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="vacaciones-tab" data-bs-toggle="tab" href="#vacaciones" role="tab">
                    <i class="bi bi-calendar-heart me-1"></i> Vacaciones
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="evaluaciones-tab" data-bs-toggle="tab" href="#evaluaciones" role="tab">
                    <i class="bi bi-star me-1"></i> Evaluaciones
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="asistencia-tab" data-bs-toggle="tab" href="#asistencia" role="tab">
                    <i class="bi bi-clock-history me-1"></i> Asistencia
                </a>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        <!-- Contracts Tab -->
        <div class="tab-pane fade show active" id="contratos" role="tabpanel">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tipo</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Vencimiento</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($empleado->contratos as $contrato)
                        <tr>
                            <td>
                                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                                {{ $contrato->tipoContrato->nombre ?? 'N/A' }}
                            </td>
                            <td>{{ $contrato->fecha_inicio ? $contrato->fecha_inicio->format('d/m/Y') : 'N/A' }}</td>
                            <td>{{ $contrato->fecha_vencimiento ? $contrato->fecha_vencimiento->format('d/m/Y') : 'N/A' }}</td>
                            <td>
                                @if($contrato->vigente ?? false)
                                    <span class="badge bg-success">Vigente</span>
                                @else
                                    <span class="badge bg-secondary">Vencido</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('contratos.show', $contrato) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No hay contratos registrados
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payroll Tab -->
        <div class="tab-pane fade" id="nomina" role="tabpanel">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Período</th>
                            <th>Devengado</th>
                            <th>Descuentos</th>
                            <th>Neto</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($empleado->nominas()->latest()->take(10)->get() as $nomina)
                        <tr>
                            <td>
                                <i class="bi bi-calendar3 text-info me-2"></i>
                                {{ $nomina->mes }}/{{ $nomina->anio }}
                            </td>
                            <td>${{ number_format($nomina->total_devengado ?? 0, 2) }}</td>
                            <td class="text-danger">${{ number_format($nomina->total_descuentos ?? 0, 2) }}</td>
                            <td><strong class="text-success">${{ number_format($nomina->sueldo_neto ?? 0, 2) }}</strong></td>
                            <td>
                                @php
                                    $estadoClass = match($nomina->estado ?? 'pendiente') {
                                        'pagada' => 'success',
                                        'aprobada' => 'info',
                                        default => 'warning'
                                    };
                                @endphp
                                <span class="badge bg-{{ $estadoClass }}">{{ ucfirst($nomina->estado ?? 'pendiente') }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No hay nóminas registradas
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Vacations Tab -->
        <div class="tab-pane fade" id="vacaciones" role="tabpanel">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Días</th>
                            <th>Estado</th>
                            <th>Motivo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($empleado->solicitudesVacaciones()->latest()->take(10)->get() as $vacacion)
                        <tr>
                            <td>
                                <i class="bi bi-calendar-event text-success me-2"></i>
                                {{ $vacacion->fecha_inicio ? $vacacion->fecha_inicio->format('d/m/Y') : 'N/A' }}
                            </td>
                            <td>{{ $vacacion->fecha_fin ? $vacacion->fecha_fin->format('d/m/Y') : 'N/A' }}</td>
                            <td><span class="badge bg-light text-dark">{{ $vacacion->dias ?? 0 }} días</span></td>
                            <td>
                                @php
                                    $vacacionClass = match($vacacion->estado ?? 'pendiente') {
                                        'aprobada' => 'success',
                                        'pendiente' => 'warning',
                                        default => 'danger'
                                    };
                                @endphp
                                <span class="badge bg-{{ $vacacionClass }}">{{ ucfirst($vacacion->estado ?? 'pendiente') }}</span>
                            </td>
                            <td>{{ Str::limit($vacacion->motivo ?? 'N/A', 30) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No hay solicitudes de vacaciones
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Evaluations Tab -->
        <div class="tab-pane fade" id="evaluaciones" role="tabpanel">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Período</th>
                            <th>Evaluador</th>
                            <th>Calificación</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($empleado->evaluaciones()->latest()->take(10)->get() as $evaluacion)
                        <tr>
                            <td>
                                <i class="bi bi-clipboard-check text-purple me-2" style="color: #9333ea;"></i>
                                {{ $evaluacion->periodo ?? 'N/A' }}
                            </td>
                            <td>{{ $evaluacion->evaluador->name ?? 'N/A' }}</td>
                            <td>
                                @php
                                    $calificacion = $evaluacion->calificacion_general ?? 0;
                                @endphp
                                <div class="d-flex align-items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $calificacion ? '-fill text-warning' : ' text-muted' }}"></i>
                                    @endfor
                                    <span class="ms-2 small">({{ $calificacion }}/5)</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ ucfirst($evaluacion->estado ?? 'pendiente') }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('evaluaciones.show', $evaluacion) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No hay evaluaciones registradas
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Attendance Tab -->
        <div class="tab-pane fade" id="asistencia" role="tabpanel">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Fecha</th>
                            <th>Entrada</th>
                            <th>Salida</th>
                            <th>Horas Trabajadas</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($empleado->asistencias()->latest()->take(10)->get() as $asistencia)
                        <tr>
                            <td>
                                <i class="bi bi-calendar-date text-primary me-2"></i>
                                {{ $asistencia->fecha ? $asistencia->fecha->format('d/m/Y') : 'N/A' }}
                            </td>
                            <td>
                                @if($asistencia->hora_entrada)
                                    <span class="text-success">{{ $asistencia->hora_entrada->format('H:i') }}</span>
                                @else
                                    <span class="text-muted">--:--</span>
                                @endif
                            </td>
                            <td>
                                @if($asistencia->hora_salida)
                                    <span class="text-danger">{{ $asistencia->hora_salida->format('H:i') }}</span>
                                @else
                                    <span class="text-muted">--:--</span>
                                @endif
                            </td>
                            <td>{{ $asistencia->horas_trabajadas ?? 0 }} hrs</td>
                            <td>
                                @php
                                    $asistenciaClass = match($asistencia->estado ?? 'presente') {
                                        'presente' => 'success',
                                        'tardanza' => 'warning',
                                        'ausente' => 'danger',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $asistenciaClass }}">{{ ucfirst($asistencia->estado ?? 'presente') }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No hay registros de asistencia
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h6 class="fw-bold mb-3"><i class="bi bi-lightning me-2"></i>Acciones Rápidas</h6>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('contratos.create', ['empleado_id' => $empleado->id]) }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-file-earmark-plus me-1"></i> Nuevo Contrato
            </a>
            <a href="{{ route('vacaciones.create', ['empleado_id' => $empleado->id]) }}" class="btn btn-outline-success btn-sm">
                <i class="bi bi-calendar-plus me-1"></i> Solicitar Vacaciones
            </a>
            <a href="{{ route('evaluaciones.create', ['empleado_id' => $empleado->id]) }}" class="btn btn-outline-info btn-sm">
                <i class="bi bi-star me-1"></i> Nueva Evaluación
            </a>
            <a href="{{ route('asistencia.create', ['empleado_id' => $empleado->id]) }}" class="btn btn-outline-warning btn-sm">
                <i class="bi bi-clock me-1"></i> Registrar Asistencia
            </a>
            <form action="{{ route('empleados.destroy', $empleado) }}" method="POST" class="d-inline" 
                  onsubmit="return confirm('¿Está seguro de eliminar este empleado?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Eliminar Empleado
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
