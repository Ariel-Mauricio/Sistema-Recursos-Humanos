

<?php $__env->startSection('title', 'Reporte de Empleados'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Reporte de Empleados</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?php echo e(route('reportes.index')); ?>">Reportes</a></li>
                <li class="breadcrumb-item active">Empleados</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary" onclick="window.print()">
            <i class="bi bi-printer me-2"></i>Imprimir
        </button>
        <button class="btn btn-primary">
            <i class="bi bi-download me-2"></i>Exportar Excel
        </button>
    </div>
</div>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="kpi-card primary">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($empleados->count()); ?></div>
                    <div class="kpi-label">Total Empleados</div>
                </div>
                <div class="kpi-icon primary">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($empleados->where('estado', 'activo')->count()); ?></div>
                    <div class="kpi-label">Activos</div>
                </div>
                <div class="kpi-icon success">
                    <i class="bi bi-person-check-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($empleados->unique('departamento_id')->count()); ?></div>
                    <div class="kpi-label">Departamentos</div>
                </div>
                <div class="kpi-icon info">
                    <i class="bi bi-building"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($empleados->unique('cargo_id')->count()); ?></div>
                    <div class="kpi-label">Cargos</div>
                </div>
                <div class="kpi-icon warning">
                    <i class="bi bi-briefcase"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-people me-2 text-primary"></i>Listado Completo de Empleados
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Empleado</th>
                    <th>Documento</th>
                    <th>Departamento</th>
                    <th>Cargo</th>
                    <th>Fecha Ingreso</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $empleados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $empleado): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="text-muted"><?php echo e($index + 1); ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar avatar-sm">
                                <?php echo e(strtoupper(substr($empleado->nombre, 0, 1))); ?><?php echo e(strtoupper(substr($empleado->apellido, 0, 1))); ?>

                            </div>
                            <div>
                                <div class="fw-semibold"><?php echo e($empleado->nombre_completo); ?></div>
                                <small class="text-muted"><?php echo e($empleado->email); ?></small>
                            </div>
                        </div>
                    </td>
                    <td><?php echo e($empleado->numero_documento ?? 'N/A'); ?></td>
                    <td><?php echo e($empleado->departamentoArea->nombre ?? 'N/A'); ?></td>
                    <td><?php echo e($empleado->cargo->nombre ?? 'N/A'); ?></td>
                    <td><?php echo e($empleado->fecha_ingreso ? $empleado->fecha_ingreso->format('d/m/Y') : 'N/A'); ?></td>
                    <td>
                        <span class="badge bg-<?php echo e($empleado->estado == 'activo' ? 'success' : 'danger'); ?>">
                            <?php echo e(ucfirst($empleado->estado)); ?>

                        </span>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-center py-4">No hay empleados registrados</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema recursos humanos\resources\views/reportes/empleados.blade.php ENDPATH**/ ?>