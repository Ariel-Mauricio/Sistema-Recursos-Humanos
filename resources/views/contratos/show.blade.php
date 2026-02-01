@extends('layouts.app')

@section('title', 'Detalle de Contrato - Sistema RRHH')

@section('content')
<div class="page-header">
    <h1 class="page-title mb-0"><i class="fas fa-file-contract"></i> Contrato de {{ $contrato->empleado->nombre_completo }}</h1>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-file-alt"></i> Información del Contrato
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Tipo de Contrato</label>
                        <p><strong>{{ $contrato->tipoContrato->nombre }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Estado</label>
                        <p>
                            @if($contrato->vigente)
                                <span class="badge bg-success">Vigente</span>
                            @else
                                <span class="badge bg-danger">Vencido</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Fecha Inicio</label>
                        <p><strong>{{ $contrato->fecha_inicio->format('d/m/Y') }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Fecha Vencimiento</label>
                        <p><strong>{{ $contrato->fecha_vencimiento->format('d/m/Y') }}</strong></p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label class="text-muted small">Duración (Días)</label>
                        <p><strong>{{ $contrato->fecha_vencimiento->diffInDays($contrato->fecha_inicio) }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Documento Firmado</label>
                        <p>
                            @if($contrato->documento_firmado)
                                <span class="badge bg-success">Sí</span>
                            @else
                                <span class="badge bg-warning">No</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-user"></i> Información del Empleado
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Nombre</label>
                        <p><strong>{{ $contrato->empleado->nombre_completo }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Cédula</label>
                        <p><strong>{{ $contrato->empleado->cedula }}</strong></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Cargo</label>
                        <p><strong>{{ $contrato->empleado->cargo->nombre }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Departamento</label>
                        <p><strong>{{ $contrato->empleado->departamentoArea->nombre ?? 'N/A' }}</strong></p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label class="text-muted small">Salario Base</label>
                        <p><strong>${{ number_format($contrato->empleado->salario_base, 2) }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Email</label>
                        <p><strong>{{ $contrato->empleado->email }}</strong></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('contratos.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
            <a href="#" class="btn btn-danger">
                <i class="fas fa-file-pdf"></i> Descargar PDF
            </a>
        </div>
    </div>
</div>
@endsection
