

<?php $__env->startSection('title', 'Gestión de Nómina'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Gestión de Nómina</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Nómina</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-download me-2"></i>Exportar
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="<?php echo e(route('export.nominas.excel')); ?>"><i class="bi bi-file-earmark-excel me-2 text-success"></i>Excel</a></li>
                <li><a class="dropdown-item" href="<?php echo e(route('export.nominas.pdf')); ?>"><i class="bi bi-file-earmark-pdf me-2 text-danger"></i>PDF</a></li>
            </ul>
        </div>
        <a href="<?php echo e(route('nomina.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Generar Nómina
        </a>
    </div>
</div>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">$<?php echo e(number_format($totalNomina ?? 0, 0)); ?></div>
                    <div class="kpi-label">Total Nómina del Mes</div>
                </div>
                <div class="kpi-icon primary">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($nominasPagadas ?? 0); ?></div>
                    <div class="kpi-label">Nóminas Pagadas</div>
                </div>
                <div class="kpi-icon success">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($nominasPendientes ?? 0); ?></div>
                    <div class="kpi-label">Pendientes de Pago</div>
                </div>
                <div class="kpi-icon warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($empleadosEnNomina ?? 0); ?></div>
                    <div class="kpi-label">Empleados en Nómina</div>
                </div>
                <div class="kpi-icon info">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?php echo e(route('nomina.index')); ?>" method="GET" class="row g-3 align-items-end">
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
            <div class="col-md-2">
                <label class="form-label">Mes</label>
                <select class="form-select" name="mes">
                    <option value="">Todos</option>
                    <?php for($m = 1; $m <= 12; $m++): ?>
                        <option value="<?php echo e($m); ?>" <?php echo e(request('mes') == $m ? 'selected' : ''); ?>>
                            <?php echo e(DateTime::createFromFormat('!m', $m)->format('F')); ?>

                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Año</label>
                <select class="form-select" name="anio">
                    <?php for($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                        <option value="<?php echo e($y); ?>" <?php echo e(request('anio', date('Y')) == $y ? 'selected' : ''); ?>><?php echo e($y); ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Estado</label>
                <select class="form-select" name="estado">
                    <option value="">Todos</option>
                    <option value="pendiente" <?php echo e(request('estado') == 'pendiente' ? 'selected' : ''); ?>>Pendiente</option>
                    <option value="aprobada" <?php echo e(request('estado') == 'aprobada' ? 'selected' : ''); ?>>Aprobada</option>
                    <option value="pagada" <?php echo e(request('estado') == 'pagada' ? 'selected' : ''); ?>>Pagada</option>
                </select>
            </div>
            <div class="col-md-3">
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
            <i class="bi bi-receipt me-2 text-primary"></i>Registros de Nómina
        </h5>
        <span class="badge bg-primary"><?php echo e($nominas->total() ?? 0); ?> registros</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Empleado</th>
                    <th>Período</th>
                    <th class="text-end">Devengado</th>
                    <th class="text-end">Descuentos</th>
                    <th class="text-end">Neto a Pagar</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $nominas ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $nomina): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="text-muted"><?php echo e($nominas->firstItem() + $index); ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar avatar-sm">
                                <?php echo e(strtoupper(substr($nomina->empleado->nombre ?? 'E', 0, 1))); ?><?php echo e(strtoupper(substr($nomina->empleado->apellido ?? 'M', 0, 1))); ?>

                            </div>
                            <div>
                                <div class="fw-semibold"><?php echo e($nomina->empleado->nombre_completo ?? 'N/A'); ?></div>
                                <small class="text-muted"><?php echo e($nomina->empleado->cargo->nombre ?? ''); ?></small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark">
                            <i class="bi bi-calendar3 me-1"></i><?php echo e($nomina->mes); ?>/<?php echo e($nomina->anio); ?>

                        </span>
                    </td>
                    <td class="text-end text-success fw-semibold">$<?php echo e(number_format($nomina->total_devengado ?? 0, 2)); ?></td>
                    <td class="text-end text-danger">$<?php echo e(number_format($nomina->total_descuentos ?? 0, 2)); ?></td>
                    <td class="text-end">
                        <strong class="text-primary">$<?php echo e(number_format($nomina->sueldo_neto ?? 0, 2)); ?></strong>
                    </td>
                    <td>
                        <?php
                            $estadoClass = match($nomina->estado ?? 'pendiente') {
                                'pagada' => 'success',
                                'aprobada' => 'info',
                                default => 'warning'
                            };
                        ?>
                        <span class="badge bg-<?php echo e($estadoClass); ?>"><?php echo e(ucfirst($nomina->estado ?? 'pendiente')); ?></span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="<?php echo e(route('nomina.show', $nomina)); ?>" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if(($nomina->estado ?? 'pendiente') != 'pagada'): ?>
                            <a href="<?php echo e(route('nomina.edit', $nomina)); ?>" class="btn btn-sm btn-outline-secondary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php endif; ?>
                            <button class="btn btn-sm btn-outline-success" title="Descargar PDF">
                                <i class="bi bi-file-pdf"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-cash-stack"></i>
                            <h3>No hay nóminas registradas</h3>
                            <p>Genera la primera nómina del mes.</p>
                            <a href="<?php echo e(route('nomina.create')); ?>" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Generar Nómina
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if(isset($nominas) && $nominas->hasPages()): ?>
    <div class="card-footer">
        <?php echo e($nominas->withQueryString()->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema recursos humanos\resources\views/nomina/index.blade.php ENDPATH**/ ?>