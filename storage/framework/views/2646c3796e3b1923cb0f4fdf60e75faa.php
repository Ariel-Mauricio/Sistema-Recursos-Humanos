

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    :root {
        --card-radius: 20px;
        --card-padding: 24px;
        --transition-smooth: all 0.3s ease;
    }

    /* Tema Oscuro (por defecto) */
    [data-theme="dark"] .stat-card,
    [data-theme="dark"] .chart-card,
    [data-theme="dark"] .info-card {
        background: linear-gradient(145deg, #2d2d2d, #252525);
        border: 2px solid rgba(255, 255, 255, 0.1) !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
    }
    
    [data-theme="dark"] .stat-card:hover,
    [data-theme="dark"] .chart-card:hover,
    [data-theme="dark"] .info-card:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.35);
    }
    
    [data-theme="dark"] .dash-title,
    [data-theme="dark"] .stat-card h3,
    [data-theme="dark"] .card-header-custom h5,
    [data-theme="dark"] .activity-text {
        color: #ffffff;
    }
    
    [data-theme="dark"] .dash-subtitle,
    [data-theme="dark"] .stat-card p,
    [data-theme="dark"] .stat-card small,
    [data-theme="dark"] .activity-time {
        color: #b3b3b3;
    }
    
    [data-theme="dark"] .card-header-custom {
        border-bottom: 1px solid rgba(255, 255, 255, 0.15);
    }
    
    [data-theme="dark"] .activity-item,
    [data-theme="dark"] .quick-link {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid transparent;
    }
    
    [data-theme="dark"] .activity-item:hover,
    [data-theme="dark"] .quick-link:hover {
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255, 255, 255, 0.1);
    }
    
    [data-theme="dark"] .quick-link span {
        color: #ffffff;
    }
    
    [data-theme="dark"] .table-dark-custom thead th {
        background: rgba(255, 255, 255, 0.08) !important;
        color: #b3b3b3 !important;
    }
    
    [data-theme="dark"] .table-dark-custom tbody td {
        color: #ffffff !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    }
    
    [data-theme="dark"] .table-dark-custom tbody tr:hover {
        background: rgba(255, 255, 255, 0.05) !important;
    }

    /* Tema Claro */
    [data-theme="light"] .stat-card,
    [data-theme="light"] .chart-card,
    [data-theme="light"] .info-card {
        background: #ffffff;
        border: 2px solid rgba(0, 0, 0, 0.1) !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    
    [data-theme="light"] .stat-card:hover,
    [data-theme="light"] .chart-card:hover,
    [data-theme="light"] .info-card:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    }
    
    [data-theme="light"] .dash-title,
    [data-theme="light"] .stat-card h3,
    [data-theme="light"] .card-header-custom h5,
    [data-theme="light"] .activity-text {
        color: #212529;
    }
    
    [data-theme="light"] .dash-subtitle,
    [data-theme="light"] .stat-card p,
    [data-theme="light"] .stat-card small,
    [data-theme="light"] .activity-time {
        color: #6c757d;
    }
    
    [data-theme="light"] .card-header-custom {
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    }
    
    [data-theme="light"] .activity-item,
    [data-theme="light"] .quick-link {
        background: rgba(0, 0, 0, 0.03);
        border: 1px solid transparent;
    }
    
    [data-theme="light"] .activity-item:hover,
    [data-theme="light"] .quick-link:hover {
        background: rgba(0, 0, 0, 0.06);
        border-color: rgba(0, 0, 0, 0.1);
    }
    
    [data-theme="light"] .quick-link span {
        color: #212529;
    }
    
    [data-theme="light"] .table-dark-custom {
        --bs-table-bg: transparent !important;
    }
    
    [data-theme="light"] .table-dark-custom thead th {
        background: rgba(0, 0, 0, 0.05) !important;
        color: #6c757d !important;
    }
    
    [data-theme="light"] .table-dark-custom tbody td {
        color: #212529 !important;
        background: transparent !important;
        border-bottom: 1px solid rgba(0, 0, 0, 0.08) !important;
    }
    
    [data-theme="light"] .table-dark-custom tbody tr {
        background: transparent !important;
    }
    
    [data-theme="light"] .table-dark-custom tbody tr:hover {
        background: rgba(0, 0, 0, 0.03) !important;
    }

    .dashboard-container {
        padding: 2rem;
    }

    .stat-card, .chart-card, .info-card {
        border-radius: var(--card-radius);
        padding: var(--card-padding);
        transition: var(--transition-smooth);
        height: 100%;
    }

    .stat-card:hover, .chart-card:hover, .info-card:hover {
        transform: translateY(-4px);
    }

    .stat-card .icon-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .stat-card h3 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }

    .stat-card p {
        margin-bottom: 0;
        font-size: 0.9rem;
    }

    .stat-card small {
        font-size: 0.8rem;
    }

    .card-header-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
    }

    .card-header-custom h5 {
        font-weight: 600;
        margin-bottom: 0;
    }

    .card-header-custom .badge {
        border-radius: 12px;
        padding: 0.4rem 0.8rem;
        font-weight: 500;
    }

    .activity-item {
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 0.75rem;
        transition: var(--transition-smooth);
    }

    .activity-item:last-child {
        margin-bottom: 0;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .activity-item .activity-text {
        font-weight: 500;
    }

    .activity-item .activity-time {
        font-size: 0.85rem;
    }

    .alert-item {
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 0.75rem;
        transition: var(--transition-smooth);
    }

    .alert-item:last-child {
        margin-bottom: 0;
    }

    .alert-item.alert-warning {
        background: rgba(255, 193, 7, 0.15);
        border: 1px solid rgba(255, 193, 7, 0.3);
    }

    .alert-item.alert-danger {
        background: rgba(220, 53, 69, 0.15);
        border: 1px solid rgba(220, 53, 69, 0.3);
    }

    .alert-item.alert-info {
        background: rgba(13, 202, 240, 0.15);
        border: 1px solid rgba(13, 202, 240, 0.3);
    }

    .table-dark-custom {
        background: transparent !important;
        --bs-table-bg: transparent !important;
    }

    .table-dark-custom thead th {
        border: none !important;
        padding: 1rem;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }

    .table-dark-custom tbody {
        background: transparent !important;
    }

    .table-dark-custom tbody td {
        padding: 1rem;
        vertical-align: middle;
        background: transparent !important;
    }

    .table-dark-custom tbody tr {
        background: transparent !important;
    }

    .quick-link {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1.5rem 1rem;
        border-radius: 16px;
        transition: var(--transition-smooth);
        text-decoration: none;
    }

    .quick-link:hover {
        transform: translateY(-3px);
    }

    .quick-link i {
        font-size: 2rem;
        margin-bottom: 0.75rem;
    }

    .quick-link span {
        font-size: 0.85rem;
        font-weight: 500;
    }

    .section-spacing {
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
    }
    }

    .dash-subtitle {
        color: var(--dash-text-secondary);
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 1rem;
        }
        .stat-card, .chart-card, .info-card {
            padding: 1.25rem;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="dashboard-container">
    <div class="d-flex justify-content-between align-items-center section-spacing">
        <div>
            <h1 class="h3 mb-1 fw-bold dash-title">Dashboard</h1>
            <p class="mb-0 dash-subtitle">Bienvenido al panel de control</p>
        </div>
        <div class="text-end">
            <small class="dash-subtitle"><?php echo e(now()->format('l, d M Y')); ?></small>
        </div>
    </div>

    <div class="row g-4 section-spacing">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h3><?php echo e($empleadosActivos ?? 0); ?></h3>
                        <p>Empleados Activos</p>
                        <small class="dash-subtitle">de <?php echo e($totalEmpleados ?? 0); ?> total</small>
                    </div>
                    <div class="icon-wrapper bg-primary bg-opacity-25 text-primary">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h3><?php echo e($contratosVigentes ?? 0); ?></h3>
                        <p>Contratos Vigentes</p>
                        <small class="dash-subtitle">de <?php echo e($totalContratos ?? 0); ?> total</small>
                    </div>
                    <div class="icon-wrapper bg-success bg-opacity-25 text-success">
                        <i class="bi bi-file-earmark-text-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h3>$<?php echo e(number_format($totalNomina ?? 0, 0, ',', '.')); ?></h3>
                        <p>Nómina Mensual</p>
                        <small class="dash-subtitle"><?php echo e($nominasGeneradas ?? 0); ?> nóminas generadas</small>
                    </div>
                    <div class="icon-wrapper bg-warning bg-opacity-25 text-warning">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h3><?php echo e($asistenciaHoy ?? 0); ?></h3>
                        <p>Asistencias Hoy</p>
                        <small class="dash-subtitle">empleados presentes</small>
                    </div>
                    <div class="icon-wrapper bg-info bg-opacity-25 text-info">
                        <i class="bi bi-clock-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 section-spacing">
        <div class="col-xl-8">
            <div class="chart-card">
                <div class="card-header-custom">
                    <h5><i class="bi bi-graph-up me-2"></i>Tendencia de Empleados</h5>
                    <span class="badge bg-primary">Últimos 6 meses</span>
                </div>
                <div id="empleadosChart" style="height: 300px;"></div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="chart-card">
                <div class="card-header-custom">
                    <h5><i class="bi bi-pie-chart me-2"></i>Por Departamento</h5>
                    <span class="badge bg-info">Distribución</span>
                </div>
                <div id="departamentosChart" style="height: 300px;"></div>
            </div>
        </div>
    </div>

    <div class="row g-4 section-spacing">
        <div class="col-xl-6">
            <div class="chart-card">
                <div class="card-header-custom">
                    <h5><i class="bi bi-calendar-check me-2"></i>Asistencia Semanal</h5>
                    <span class="badge bg-success">Esta semana</span>
                </div>
                <div id="asistenciaChart" style="height: 280px;"></div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="chart-card">
                <div class="card-header-custom">
                    <h5><i class="bi bi-wallet2 me-2"></i>Nómina por Mes</h5>
                    <span class="badge bg-warning text-dark">Últimos 6 meses</span>
                </div>
                <div id="nominaChart" style="height: 280px;"></div>
            </div>
        </div>
    </div>

    <div class="row g-4 section-spacing">
        <div class="col-xl-4">
            <div class="info-card">
                <div class="card-header-custom">
                    <h5><i class="bi bi-exclamation-triangle me-2"></i>Alertas</h5>
                    <span class="badge bg-danger"><?php echo e(count($alertas ?? [])); ?></span>
                </div>
                <div class="alerts-container">
                    <?php $__empty_1 = true; $__currentLoopData = $alertas ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alerta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="alert-item alert-<?php echo e($alerta['tipo'] ?? 'warning'); ?>">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-<?php echo e($alerta['icono'] ?? 'exclamation-circle'); ?> me-3"></i>
                                <div>
                                    <div class="fw-medium text-white"><?php echo e($alerta['titulo'] ?? ''); ?></div>
                                    <small class="dash-subtitle"><?php echo e($alerta['descripcion'] ?? ''); ?></small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-4" class="dash-subtitle">
                            <i class="bi bi-check-circle display-6 mb-2 d-block text-success"></i>
                            <p class="mb-0">No hay alertas pendientes</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="info-card">
                <div class="card-header-custom">
                    <h5><i class="bi bi-activity me-2"></i>Actividad Reciente</h5>
                    <a href="#" class="text-decoration-none text-primary small">Ver todo</a>
                </div>
                <div class="activity-container">
                    <?php $__empty_1 = true; $__currentLoopData = $actividadReciente ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $actividad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="activity-item">
                            <div class="d-flex align-items-center">
                                <div class="activity-icon bg-<?php echo e($actividad['color'] ?? 'primary'); ?> bg-opacity-25 text-<?php echo e($actividad['color'] ?? 'primary'); ?> me-3">
                                    <i class="bi bi-<?php echo e($actividad['icono'] ?? 'circle'); ?>"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="activity-text"><?php echo e($actividad['titulo'] ?? ''); ?></div>
                                    <div class="activity-time"><?php echo e($actividad['tiempo'] ?? ''); ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-4" class="dash-subtitle">
                            <i class="bi bi-inbox display-6 mb-2 d-block"></i>
                            <p class="mb-0">Sin actividad reciente</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="info-card">
                <div class="card-header-custom">
                    <h5><i class="bi bi-lightning me-2"></i>Accesos Rápidos</h5>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <a href="<?php echo e(route('empleados.create')); ?>" class="quick-link text-primary">
                            <i class="bi bi-person-plus"></i>
                            <span>Nuevo Empleado</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?php echo e(route('contratos.create')); ?>" class="quick-link text-success">
                            <i class="bi bi-file-plus"></i>
                            <span>Nuevo Contrato</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?php echo e(route('asistencia.index')); ?>" class="quick-link text-info">
                            <i class="bi bi-clock-history"></i>
                            <span>Asistencias</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?php echo e(route('nomina.index')); ?>" class="quick-link text-warning">
                            <i class="bi bi-currency-dollar"></i>
                            <span>Nóminas</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 section-spacing">
        <div class="col-xl-6">
            <div class="info-card">
                <div class="card-header-custom">
                    <h5><i class="bi bi-calendar-event me-2"></i>Aniversarios Laborales</h5>
                    <span class="badge bg-primary"><?php echo e(count($aniversariosLaborales ?? [])); ?></span>
                </div>
                <div class="aniversarios-container">
                    <?php $__empty_1 = true; $__currentLoopData = $aniversariosLaborales ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aniversario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="activity-item">
                            <div class="d-flex align-items-center">
                                <div class="activity-icon bg-primary bg-opacity-25 text-primary me-3">
                                    <i class="bi bi-award"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="activity-text"><?php echo e($aniversario->primer_nombre); ?> <?php echo e($aniversario->apellido_paterno); ?></div>
                                    <div class="activity-time"><?php echo e($aniversario->fecha_ingreso ? \Carbon\Carbon::parse($aniversario->fecha_ingreso)->format('d M') : ''); ?></div>
                                </div>
                                <div>
                                    <?php
                                        $anios = $aniversario->fecha_ingreso ? \Carbon\Carbon::parse($aniversario->fecha_ingreso)->diffInYears(now()) : 0;
                                    ?>
                                    <span class="badge bg-primary bg-opacity-25 text-primary"><?php echo e($anios); ?> años</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-4" class="dash-subtitle">
                            <i class="bi bi-calendar-x display-6 mb-2 d-block"></i>
                            <p class="mb-0">No hay aniversarios este mes</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="info-card">
                <div class="card-header-custom">
                    <h5><i class="bi bi-balloon me-2"></i>Cumpleaños de la Semana</h5>
                    <span class="badge bg-danger"><?php echo e(count($cumpleaniosSemana ?? [])); ?></span>
                </div>
                <div class="birthday-container">
                    <?php $__empty_1 = true; $__currentLoopData = $cumpleaniosSemana ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cumple): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="activity-item">
                            <div class="d-flex align-items-center">
                                <div class="activity-icon bg-danger bg-opacity-25 text-danger me-3">
                                    <i class="bi bi-gift"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="activity-text"><?php echo e($cumple->primer_nombre); ?> <?php echo e($cumple->apellido_paterno); ?></div>
                                    <div class="activity-time"><?php echo e($cumple->fecha_nacimiento ? \Carbon\Carbon::parse($cumple->fecha_nacimiento)->format('d M') : ''); ?></div>
                                </div>
                                <div>
                                    <?php
                                        $hoy = $cumple->fecha_nacimiento && \Carbon\Carbon::parse($cumple->fecha_nacimiento)->format('m-d') == now()->format('m-d');
                                    ?>
                                    <span class="badge bg-<?php echo e($hoy ? 'danger' : 'danger bg-opacity-25'); ?> text-<?php echo e($hoy ? 'white' : 'danger'); ?>"><?php echo e($hoy ? '¡Hoy!' : 'Próximo'); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-4" class="dash-subtitle">
                            <i class="bi bi-emoji-smile display-6 mb-2 d-block"></i>
                            <p class="mb-0">No hay cumpleaños esta semana</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="info-card">
                <div class="card-header-custom">
                    <h5><i class="bi bi-file-earmark-x me-2"></i>Contratos por Vencer</h5>
                    <span class="badge bg-warning text-dark"><?php echo e(count($contratosPorVencer ?? [])); ?> próximos</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-dark-custom mb-0">
                        <thead>
                            <tr>
                                <th>Empleado</th>
                                <th>Tipo Contrato</th>
                                <th>Fecha Inicio</th>
                                <th>Fecha Fin</th>
                                <th>Días Restantes</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $contratosPorVencer ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contrato): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="activity-icon bg-primary bg-opacity-25 text-primary me-2" style="width: 35px; height: 35px;">
                                                <i class="bi bi-person" style="font-size: 0.9rem;"></i>
                                            </div>
                                            <?php echo e($contrato->empleado->primer_nombre ?? ''); ?> <?php echo e($contrato->empleado->apellido_paterno ?? ''); ?>

                                        </div>
                                    </td>
                                    <td><?php echo e($contrato->tipoContrato->nombre ?? 'N/A'); ?></td>
                                    <td><?php echo e($contrato->fecha_inicio ? \Carbon\Carbon::parse($contrato->fecha_inicio)->format('d/m/Y') : ''); ?></td>
                                    <td><?php echo e($contrato->fecha_vencimiento ? \Carbon\Carbon::parse($contrato->fecha_vencimiento)->format('d/m/Y') : ''); ?></td>
                                    <td>
                                        <?php $dias = $contrato->fecha_vencimiento ? now()->diffInDays(\Carbon\Carbon::parse($contrato->fecha_vencimiento), false) : 0; ?>
                                        <span class="badge bg-<?php echo e($dias <= 7 ? 'danger' : ($dias <= 30 ? 'warning' : 'success')); ?>">
                                            <?php echo e(max(0, $dias)); ?> días
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?php echo e(route('contratos.show', $contrato->id)); ?>" class="btn btn-sm btn-outline-primary rounded-pill">
                                            <i class="bi bi-eye"></i> Ver
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4" class="dash-subtitle">
                                        <i class="bi bi-check-circle display-6 mb-2 d-block text-success"></i>
                                        No hay contratos próximos a vencer
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Detectar tema actual
    const isDarkTheme = () => document.documentElement.getAttribute('data-bs-theme') === 'dark';
    
    const getChartColors = () => {
        const dark = isDarkTheme();
        return {
            textColor: dark ? '#b3b3b3' : '#6c757d',
            gridColor: dark ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.1)',
            tooltipTheme: dark ? 'dark' : 'light',
            markerStroke: dark ? '#1a1a1a' : '#ffffff'
        };
    };
    
    const colors = getChartColors();
    
    const chartTheme = {
        mode: isDarkTheme() ? 'dark' : 'light',
        palette: 'palette1'
    };

    // Datos reales desde el servidor
    const empleadosData = <?php echo json_encode($empleadosPorMes ?? []); ?>;
    const empleadosLabels = <?php echo json_encode($mesesLabels ?? []); ?>;
    const deptData = <?php echo json_encode($chartDepartamentos['data'] ?? []); ?>;
    const deptLabels = <?php echo json_encode($chartDepartamentos['labels'] ?? []); ?>;
    const asistData = <?php echo json_encode($asistenciaSemanal ?? []); ?>;
    const nominaData = <?php echo json_encode($nominaPorMes ?? []); ?>;
    const nominaLabels = <?php echo json_encode($mesesNominaLabels ?? []); ?>;

    // Gráfica de Tendencia de Empleados
    new ApexCharts(document.querySelector("#empleadosChart"), {
        series: [{
            name: 'Empleados',
            data: empleadosData
        }],
        chart: {
            type: 'area',
            height: 300,
            background: 'transparent',
            toolbar: { show: false },
            fontFamily: 'inherit'
        },
        theme: chartTheme,
        stroke: { curve: 'smooth', width: 3 },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.5,
                opacityTo: 0.1,
                stops: [0, 90, 100]
            }
        },
        colors: ['#0d6efd'],
        xaxis: {
            categories: empleadosLabels,
            labels: { style: { colors: colors.textColor } },
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: {
            labels: { style: { colors: colors.textColor } }
        },
        grid: {
            borderColor: colors.gridColor,
            strokeDashArray: 4
        },
        tooltip: { theme: colors.tooltipTheme }
    }).render();

    // Gráfica de Departamentos
    new ApexCharts(document.querySelector("#departamentosChart"), {
        series: deptData,
        chart: {
            type: 'donut',
            height: 300,
            background: 'transparent',
            fontFamily: 'inherit'
        },
        theme: chartTheme,
        labels: deptLabels,
        colors: ['#0d6efd', '#198754', '#0dcaf0', '#ffc107', '#dc3545', '#6f42c1', '#6c757d'],
        plotOptions: {
            pie: {
                donut: {
                    size: '70%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total',
                            color: colors.textColor,
                            formatter: function(w) {
                                return w.globals.seriesTotals.reduce(function(a, b) { return a + b; }, 0);
                            }
                        }
                    }
                }
            }
        },
        legend: {
            position: 'bottom',
            labels: { colors: colors.textColor }
        },
        stroke: { show: false },
        tooltip: { theme: colors.tooltipTheme }
    }).render();

    // Gráfica de Asistencia Semanal
    new ApexCharts(document.querySelector("#asistenciaChart"), {
        series: [{
            name: 'Asistencia',
            data: asistData
        }],
        chart: {
            type: 'bar',
            height: 280,
            background: 'transparent',
            toolbar: { show: false },
            fontFamily: 'inherit'
        },
        theme: chartTheme,
        colors: ['#198754'],
        plotOptions: {
            bar: { borderRadius: 8, columnWidth: '50%' }
        },
        xaxis: {
            categories: ['Lun', 'Mar', 'Mié', 'Jue', 'Vie'],
            labels: { style: { colors: colors.textColor } },
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: {
            labels: {
                style: { colors: colors.textColor },
                formatter: function(val) { return val; }
            }
        },
        grid: {
            borderColor: colors.gridColor,
            strokeDashArray: 4
        },
        tooltip: {
            theme: colors.tooltipTheme,
            y: { formatter: function(val) { return val + ' empleados'; } }
        }
    }).render();

    // Gráfica de Nómina
    new ApexCharts(document.querySelector("#nominaChart"), {
        series: [{
            name: 'Nómina',
            data: nominaData
        }],
        chart: {
            type: 'line',
            height: 280,
            background: 'transparent',
            toolbar: { show: false },
            fontFamily: 'inherit'
        },
        theme: chartTheme,
        stroke: { curve: 'smooth', width: 3 },
        colors: ['#ffc107'],
        markers: {
            size: 5,
            colors: ['#ffc107'],
            strokeColors: colors.markerStroke,
            strokeWidth: 2
        },
        xaxis: {
            categories: nominaLabels,
            labels: { style: { colors: colors.textColor } },
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: {
            labels: {
                style: { colors: colors.textColor },
                formatter: function(val) { return '$' + val.toLocaleString(); }
            }
        },
        grid: {
            borderColor: colors.gridColor,
            strokeDashArray: 4
        },
        tooltip: {
            theme: colors.tooltipTheme,
            y: { formatter: function(val) { return '$' + val.toLocaleString(); } }
        }
    }).render();
});
</script>
<?php $__env->stopPush(); ?>



<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema recursos humanos\resources\views/dashboard/index.blade.php ENDPATH**/ ?>