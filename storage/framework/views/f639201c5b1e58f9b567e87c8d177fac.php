

<?php $__env->startSection('title', 'Reporte de Asistencia'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Reporte de Asistencia</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?php echo e(route('reportes.index')); ?>">Reportes</a></li>
                <li class="breadcrumb-item active">Asistencia</li>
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

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?php echo e(route('reportes.asistencia')); ?>" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Fecha Desde</label>
                <input type="date" name="desde" class="form-control" value="<?php echo e(request('desde', now()->startOfMonth()->format('Y-m-d'))); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha Hasta</label>
                <input type="date" name="hasta" class="form-control" value="<?php echo e(request('hasta', now()->format('Y-m-d'))); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="kpi-card primary">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($registros->count() ?? 0); ?></div>
                    <div class="kpi-label">Total Registros</div>
                </div>
                <div class="kpi-icon primary">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($registros->whereNotNull('hora_entrada')->count() ?? 0); ?></div>
                    <div class="kpi-label">Con Entrada</div>
                </div>
                <div class="kpi-icon success">
                    <i class="bi bi-box-arrow-in-right"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($registros->whereNotNull('hora_salida')->count() ?? 0); ?></div>
                    <div class="kpi-label">Con Salida</div>
                </div>
                <div class="kpi-icon info">
                    <i class="bi bi-box-arrow-right"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($registros->unique('empleado_id')->count() ?? 0); ?></div>
                    <div class="kpi-label">Empleados</div>
                </div>
                <div class="kpi-icon warning">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-clock-history me-2 text-primary"></i>Registros de Asistencia
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Empleado</th>
                    <th>Fecha</th>
                    <th>Hora Entrada</th>
                    <th>Hora Salida</th>
                    <th>Horas Trabajadas</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $registros ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $registro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="text-muted"><?php echo e($loop->iteration); ?></td>
                    <td>
                        <div class="fw-semibold"><?php echo e($registro->empleado->nombre_completo ?? 'N/A'); ?></div>
                    </td>
                    <td><?php echo e($registro->fecha ? $registro->fecha->format('d/m/Y') : 'N/A'); ?></td>
                    <td>
                        <?php if($registro->hora_entrada): ?>
                            <span class="badge bg-success"><?php echo e($registro->hora_entrada->format('H:i')); ?></span>
                        <?php else: ?>
                            <span class="badge bg-secondary">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($registro->hora_salida): ?>
                            <span class="badge bg-info"><?php echo e($registro->hora_salida->format('H:i')); ?></span>
                        <?php else: ?>
                            <span class="badge bg-secondary">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($registro->hora_entrada && $registro->hora_salida): ?>
                            <?php echo e($registro->hora_entrada->diffInHours($registro->hora_salida)); ?>h <?php echo e($registro->hora_entrada->diff($registro->hora_salida)->format('%I')); ?>m
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="text-center py-4">No hay registros para el período seleccionado</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if(isset($registros) && method_exists($registros, 'hasPages') && $registros->hasPages()): ?>
    <div class="card-footer">
        <?php echo e($registros->withQueryString()->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema recursos humanos\resources\views/reportes/asistencia.blade.php ENDPATH**/ ?>