

<?php $__env->startSection('title', 'Gestión de Vacaciones'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Gestión de Vacaciones</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Vacaciones</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary">
            <i class="bi bi-download me-2"></i>Exportar
        </button>
        <a href="<?php echo e(route('vacaciones.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Nueva Solicitud
        </a>
    </div>
</div>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="kpi-card warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($pendientes ?? 0); ?></div>
                    <div class="kpi-label">Pendientes de Aprobación</div>
                </div>
                <div class="kpi-icon warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($aprobadas ?? 0); ?></div>
                    <div class="kpi-label">Aprobadas</div>
                </div>
                <div class="kpi-icon success">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($enCurso ?? 0); ?></div>
                    <div class="kpi-label">En Vacaciones Hoy</div>
                </div>
                <div class="kpi-icon info">
                    <i class="bi bi-sun-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card danger">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($rechazadas ?? 0); ?></div>
                    <div class="kpi-label">Rechazadas</div>
                </div>
                <div class="kpi-icon danger">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?php echo e(route('vacaciones.index')); ?>" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Empleado</label>
                <select class="form-select" name="empleado_id">
                    <option value="">Todos</option>
                    <?php $__currentLoopData = $empleados ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($emp->id); ?>" <?php echo e(request('empleado_id') == $emp->id ? 'selected' : ''); ?>>
                            <?php echo e($emp->nombre_completo); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select class="form-select" name="estado">
                    <option value="">Todos</option>
                    <option value="pendiente" <?php echo e(request('estado') == 'pendiente' ? 'selected' : ''); ?>>Pendiente</option>
                    <option value="aprobada" <?php echo e(request('estado') == 'aprobada' ? 'selected' : ''); ?>>Aprobada</option>
                    <option value="rechazada" <?php echo e(request('estado') == 'rechazada' ? 'selected' : ''); ?>>Rechazada</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Desde</label>
                <input type="date" name="desde" class="form-control" value="<?php echo e(request('desde')); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Hasta</label>
                <input type="date" name="hasta" class="form-control" value="<?php echo e(request('hasta')); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="bi bi-calendar-heart me-2 text-primary"></i>Solicitudes de Vacaciones
        </h5>
        <span class="badge bg-primary"><?php echo e($vacaciones->total() ?? 0); ?> registros</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Empleado</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Días</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $vacaciones ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $vacacion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="text-muted"><?php echo e($vacaciones->firstItem() + $index); ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar avatar-sm">
                                <?php echo e(strtoupper(substr($vacacion->empleado->nombre ?? 'E', 0, 1))); ?><?php echo e(strtoupper(substr($vacacion->empleado->apellido ?? 'M', 0, 1))); ?>

                            </div>
                            <div>
                                <div class="fw-semibold"><?php echo e($vacacion->empleado->nombre_completo ?? 'N/A'); ?></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <i class="bi bi-calendar-event text-success me-1"></i>
                        <?php echo e($vacacion->fecha_inicio ? $vacacion->fecha_inicio->format('d/m/Y') : 'N/A'); ?>

                    </td>
                    <td>
                        <i class="bi bi-calendar-event text-danger me-1"></i>
                        <?php echo e($vacacion->fecha_fin ? $vacacion->fecha_fin->format('d/m/Y') : 'N/A'); ?>

                    </td>
                    <td>
                        <span class="badge bg-light text-dark"><?php echo e($vacacion->dias ?? 0); ?> días</span>
                    </td>
                    <td><?php echo e(Str::limit($vacacion->motivo ?? 'N/A', 30)); ?></td>
                    <td>
                        <?php
                            $estadoClass = match($vacacion->estado ?? 'pendiente') {
                                'aprobada' => 'success',
                                'pendiente' => 'warning',
                                'rechazada' => 'danger',
                                default => 'secondary'
                            };
                        ?>
                        <span class="badge bg-<?php echo e($estadoClass); ?>"><?php echo e(ucfirst($vacacion->estado ?? 'pendiente')); ?></span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group">
                            <?php if(($vacacion->estado ?? 'pendiente') == 'pendiente'): ?>
                            <form action="<?php echo e(route('vacaciones.aprobar', $vacacion)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-sm btn-outline-success" title="Aprobar">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                            <form action="<?php echo e(route('vacaciones.rechazar', $vacacion)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Rechazar">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                            <a href="<?php echo e(route('vacaciones.show', $vacacion)); ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-calendar-heart"></i>
                            <h3>No hay solicitudes de vacaciones</h3>
                            <p>Las solicitudes aparecerán aquí.</p>
                            <a href="<?php echo e(route('vacaciones.create')); ?>" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Nueva Solicitud
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if(isset($vacaciones) && $vacaciones->hasPages()): ?>
    <div class="card-footer">
        <?php echo e($vacaciones->withQueryString()->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema recursos humanos\resources\views/vacaciones/index.blade.php ENDPATH**/ ?>