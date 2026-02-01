@extends('layouts.app')

@section('title', 'Departamentos')

@section('content')
<div class="page-header">
    <div>
        <h1>Departamentos</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Departamentos</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('departamentos.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Nuevo Departamento
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-building me-2 text-primary"></i>Listado de Departamentos
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Gerente</th>
                    <th>Empleados</th>
                    <th>Presupuesto</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departamentos as $departamento)
                <tr>
                    <td class="text-muted">{{ $departamento->id }}</td>
                    <td>
                        <div class="fw-semibold">{{ $departamento->nombre }}</div>
                        <small class="text-muted">{{ Str::limit($departamento->descripcion, 40) }}</small>
                    </td>
                    <td>{{ $departamento->gerente->nombre_completo ?? 'Sin asignar' }}</td>
                    <td><span class="badge bg-primary">{{ $departamento->empleados_count }}</span></td>
                    <td>${{ number_format($departamento->presupuesto_anual ?? 0, 2) }}</td>
                    <td>
                        <span class="badge bg-{{ $departamento->estado == 'activo' ? 'success' : 'danger' }}">
                            {{ ucfirst($departamento->estado) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="{{ route('departamentos.edit', $departamento) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('departamentos.destroy', $departamento) }}" method="POST" class="d-inline">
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
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="bi bi-building"></i>
                            <h3>No hay departamentos</h3>
                            <a href="{{ route('departamentos.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Crear Departamento
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($departamentos->hasPages())
    <div class="card-footer">
        {{ $departamentos->links() }}
    </div>
    @endif
</div>
@endsection
