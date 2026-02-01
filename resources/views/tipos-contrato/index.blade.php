@extends('layouts.app')

@section('title', 'Tipos de Contrato')

@section('content')
<div class="page-header">
    <div>
        <h1>Tipos de Contrato</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Tipos de Contrato</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('tipos-contrato.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Nuevo Tipo
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-tags me-2 text-primary"></i>Listado de Tipos de Contrato
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Duración</th>
                    <th>Características</th>
                    <th>Contratos</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tiposContrato as $tipo)
                <tr>
                    <td class="text-muted">{{ $tipo->id }}</td>
                    <td>
                        <div class="fw-semibold">{{ $tipo->nombre }}</div>
                        <small class="text-muted">{{ Str::limit($tipo->descripcion, 40) }}</small>
                    </td>
                    <td>
                        @if($tipo->es_indefinido)
                            <span class="badge bg-success">Indefinido</span>
                        @else
                            <span class="badge bg-info">{{ $tipo->duracion_dias ?? 0 }} días</span>
                        @endif
                    </td>
                    <td>
                        @if($tipo->requiere_renovacion)
                            <span class="badge bg-warning text-dark">Requiere renovación</span>
                        @endif
                    </td>
                    <td><span class="badge bg-primary">{{ $tipo->contratos_count }}</span></td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="{{ route('tipos-contrato.edit', $tipo) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('tipos-contrato.destroy', $tipo) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="bi bi-tags"></i>
                            <h3>No hay tipos de contrato</h3>
                            <a href="{{ route('tipos-contrato.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Crear Tipo
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tiposContrato->hasPages())
    <div class="card-footer">
        {{ $tiposContrato->links() }}
    </div>
    @endif
</div>
@endsection
