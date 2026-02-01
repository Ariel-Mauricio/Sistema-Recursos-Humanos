@extends('layouts.app')

@section('title', 'Cargos')

@section('content')
<div class="page-header">
    <div>
        <h1>Cargos</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Cargos</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('cargos.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Nuevo Cargo
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-briefcase me-2 text-primary"></i>Listado de Cargos
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Rango Salarial</th>
                    <th>Nivel</th>
                    <th>Empleados</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cargos as $cargo)
                <tr>
                    <td class="text-muted">{{ $cargo->id }}</td>
                    <td>
                        <div class="fw-semibold">{{ $cargo->nombre }}</div>
                        <small class="text-muted">{{ Str::limit($cargo->descripcion, 40) }}</small>
                    </td>
                    <td>
                        ${{ number_format($cargo->salario_minimo ?? 0, 0) }} - ${{ number_format($cargo->salario_maximo ?? 0, 0) }}
                    </td>
                    <td><span class="badge bg-secondary">Nivel {{ $cargo->nivel_jerarquico ?? 1 }}</span></td>
                    <td><span class="badge bg-primary">{{ $cargo->empleados_count }}</span></td>
                    <td>
                        <span class="badge bg-{{ $cargo->estado == 'activo' ? 'success' : 'danger' }}">
                            {{ ucfirst($cargo->estado) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="{{ route('cargos.edit', $cargo) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('cargos.destroy', $cargo) }}" method="POST" class="d-inline">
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
                            <i class="bi bi-briefcase"></i>
                            <h3>No hay cargos</h3>
                            <a href="{{ route('cargos.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Crear Cargo
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($cargos->hasPages())
    <div class="card-footer">
        {{ $cargos->links() }}
    </div>
    @endif
</div>
@endsection
