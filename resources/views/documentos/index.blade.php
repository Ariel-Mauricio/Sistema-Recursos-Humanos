@extends('layouts.app')

@section('title', 'Documentos - Sistema RRHH')
@section('page-title', 'Gestión de Documentos')

@section('content')
<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <p class="text-muted mb-0">Administración de documentos del personal</p>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
        <i class="bi bi-upload me-2"></i>Subir Documento
    </button>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-funnel me-2"></i>Filtros
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('documentos.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Tipo</label>
                    <select name="tipo" class="form-select">
                        <option value="">Todos</option>
                        <option value="certificado" {{ request('tipo') == 'certificado' ? 'selected' : '' }}>Certificado</option>
                        <option value="contrato" {{ request('tipo') == 'contrato' ? 'selected' : '' }}>Contrato</option>
                        <option value="evaluacion" {{ request('tipo') == 'evaluacion' ? 'selected' : '' }}>Evaluación</option>
                        <option value="otro" {{ request('tipo') == 'otro' ? 'selected' : '' }}>Otro</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Empleado</label>
                    <input type="text" name="empleado" class="form-control" placeholder="Nombre o cédula" value="{{ request('empleado') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>Filtrar
                    </button>
                    <a href="{{ route('documentos.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabla -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-folder me-2"></i>Documentos
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Descripción</th>
                        <th>Empleado</th>
                        <th>Tipo</th>
                        <th>Fecha Subida</th>
                        <th>Vigencia</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documentos ?? [] as $doc)
                    <tr>
                        <td>
                            <i class="bi bi-file-earmark me-2 text-muted"></i>
                            <span class="fw-semibold">{{ $doc->titulo ?? $doc->descripcion ?? 'Sin título' }}</span>
                        </td>
                        <td>{{ $doc->empleado->nombre ?? 'N/A' }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst($doc->tipo ?? 'otro') }}</span></td>
                        <td>{{ $doc->created_at ? $doc->created_at->format('d/m/Y') : 'N/A' }}</td>
                        <td>
                            @if($doc->fecha_vencimiento)
                                {{ $doc->fecha_vencimiento->format('d/m/Y') }}
                            @else
                                <span class="text-muted">Sin vencimiento</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @php
                                $vencido = $doc->fecha_vencimiento && $doc->fecha_vencimiento->isPast();
                            @endphp
                            @if($vencido)
                                <span class="badge bg-danger">Vencido</span>
                            @else
                                <span class="badge bg-success">Vigente</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('documentos.show', $doc) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="#" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-download"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-inbox display-4 text-muted d-block mb-3"></i>
                            <p class="text-muted mb-0">No hay documentos registrados</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Upload -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('documentos.subir') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-upload me-2"></i>Subir Documento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Empleado</label>
                        <select name="empleado_id" class="form-select" required>
                            <option value="">Seleccionar empleado</option>
                            @foreach($empleados ?? [] as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipo de Documento</label>
                        <select name="tipo" class="form-select" required>
                            <option value="certificado">Certificado</option>
                            <option value="contrato">Contrato</option>
                            <option value="evaluacion">Evaluación</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <input type="text" name="descripcion" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Archivo</label>
                        <input type="file" name="archivo" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha de Vencimiento (opcional)</label>
                        <input type="date" name="fecha_vencimiento" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-1"></i>Subir
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
