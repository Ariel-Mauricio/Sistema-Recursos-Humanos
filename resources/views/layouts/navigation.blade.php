<!-- Principal -->
<div class="nav-section">
    <div class="nav-section-title">Principal</div>
    <div class="nav-item">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door"></i>
            <span>Dashboard</span>
        </a>
    </div>
</div>

<!-- Gestión de Personal -->
<div class="nav-section">
    <div class="nav-section-title">Gestión de Personal</div>
    
    @can('empleados.ver')
    <div class="nav-item">
        <a href="{{ route('empleados.index') }}" class="nav-link {{ request()->routeIs('empleados.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Empleados</span>
        </a>
    </div>
    @endcan

    @can('contratos.ver')
    <div class="nav-item">
        <a href="{{ route('contratos.index') }}" class="nav-link {{ request()->routeIs('contratos.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i>
            <span>Contratos</span>
        </a>
    </div>
    @endcan

    @can('documentos.ver')
    <div class="nav-item">
        <a href="{{ route('documentos.index') }}" class="nav-link {{ request()->routeIs('documentos.*') ? 'active' : '' }}">
            <i class="bi bi-folder"></i>
            <span>Documentos</span>
        </a>
    </div>
    @endcan
</div>

<!-- Operaciones -->
<div class="nav-section">
    <div class="nav-section-title">Operaciones</div>
    
    @can('nomina.ver')
    <div class="nav-item">
        <a href="{{ route('nomina.index') }}" class="nav-link {{ request()->routeIs('nomina.*') ? 'active' : '' }}">
            <i class="bi bi-cash-stack"></i>
            <span>Nómina</span>
        </a>
    </div>
    @endcan

    @can('asistencia.ver')
    <div class="nav-item">
        <a href="{{ route('asistencia.index') }}" class="nav-link {{ request()->routeIs('asistencia.*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i>
            <span>Asistencia</span>
        </a>
    </div>
    @endcan

    @can('vacaciones.ver')
    <div class="nav-item">
        <a href="{{ route('vacaciones.index') }}" class="nav-link {{ request()->routeIs('vacaciones.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i>
            <span>Vacaciones</span>
        </a>
    </div>
    @endcan
</div>

<!-- Desarrollo -->
<div class="nav-section">
    <div class="nav-section-title">Desarrollo</div>
    
    @can('evaluaciones.ver')
    <div class="nav-item">
        <a href="{{ route('evaluaciones.index') }}" class="nav-link {{ request()->routeIs('evaluaciones.*') ? 'active' : '' }}">
            <i class="bi bi-graph-up"></i>
            <span>Evaluaciones</span>
        </a>
    </div>
    @endcan

    @can('capacitaciones.ver')
    <div class="nav-item">
        <a href="{{ route('capacitaciones.index') }}" class="nav-link {{ request()->routeIs('capacitaciones.*') ? 'active' : '' }}">
            <i class="bi bi-mortarboard"></i>
            <span>Capacitaciones</span>
        </a>
    </div>
    @endcan
</div>

<!-- Administración -->
<div class="nav-section">
    <div class="nav-section-title">Administración</div>
    
    @can('reportes.ver')
    <div class="nav-item">
        <a href="{{ route('reportes.index') }}" class="nav-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart"></i>
            <span>Reportes</span>
        </a>
    </div>
    @endcan

    @can('configuracion.ver')
    <div class="nav-item">
        <a href="{{ route('configuracion.index') }}" class="nav-link {{ request()->routeIs('configuracion.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            <span>Configuración</span>
        </a>
    </div>
    @endcan
</div>
