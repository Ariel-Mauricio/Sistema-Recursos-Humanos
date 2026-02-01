@extends('layouts.app')

@section('title', 'Detalle Documento - Sistema RRHH')
@section('page-title', 'Detalle de Documento')

@section('content')
<div class="mb-4">
    <a href="{{ route('documentos.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-earmark me-2"></i>Información del Documento</span>
                @if($documento->necesita_renovacion ?? false)
                    <span class="badge bg-danger">Vencido</span>
                @else
                    <span class="badge bg-success">Vigente</span>
                @endif
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="text-muted small">Descripción</label>
                        <p class="fw-bold fs-5">{{ $documento->descripcion }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Tipo</label>
                        <p><span class="badge bg-secondary fs-6">{{ ucfirst($documento->tipo) }}</span></p>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Empleado</label>
                        <p class="fw-bold">{{ $documento->empleado->nombre ?? 'N/A' }}</p>
                        <small class="text-muted">{{ $documento->empleado->cedula ?? '' }}</small>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Departamento</label>
                        <p class="fw-bold">{{ $documento->empleado->departamentoArea->nombre ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Fecha de Subida</label>
                        <p class="fw-bold">{{ $documento->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Fecha de Vencimiento</label>
                        <p class="fw-bold">
                            @if($documento->fecha_vencimiento)
                                {{ $documento->fecha_vencimiento->format('d/m/Y') }}
                            @else
                                <span class="text-muted">Sin vencimiento</span>
                            @endif
                        </p>
                    </div>
                </div>

                <hr>

                <div class="d-flex gap-2">
                    <a href="{{ route('documentos.descargar', $documento) }}" class="btn btn-success">
                        <i class="bi bi-download me-1"></i>Descargar Archivo
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
