

<?php $__env->startSection('title', 'Gestión de Capacitaciones'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Gestión de Capacitaciones</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Capacitaciones</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary">
            <i class="bi bi-calendar-week me-2"></i>Calendario
        </button>
        <a href="<?php echo e(route('capacitaciones.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Nueva Capacitación
        </a>
    </div>
</div>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="kpi-card primary">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($totalCapacitaciones ?? 0); ?></div>
                    <div class="kpi-label">Total Capacitaciones</div>
                </div>
                <div class="kpi-icon primary">
                    <i class="bi bi-mortarboard"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($completadas ?? 0); ?></div>
                    <div class="kpi-label">Completadas</div>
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
                    <div class="kpi-value"><?php echo e($enCurso ?? 0); ?></div>
                    <div class="kpi-label">En Curso</div>
                </div>
                <div class="kpi-icon warning">
                    <i class="bi bi-play-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo e($participantes ?? 0); ?></div>
                    <div class="kpi-label">Participantes Totales</div>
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
        <form action="<?php echo e(route('capacitaciones.index')); ?>" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Buscar</label>
                <input type="text" name="q" class="form-control" placeholder="Nombre de capacitación..." value="<?php echo e(request('q')); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Tipo</label>
                <select class="form-select" name="tipo">
                    <option value="">Todos</option>
                    <option value="presencial" <?php echo e(request('tipo') == 'presencial' ? 'selected' : ''); ?>>Presencial</option>
                    <option value="virtual" <?php echo e(request('tipo') == 'virtual' ? 'selected' : ''); ?>>Virtual</option>
                    <option value="mixta" <?php echo e(request('tipo') == 'mixta' ? 'selected' : ''); ?>>Mixta</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Estado</label>
                <select class="form-select" name="estado">
                    <option value="">Todos</option>
                    <option value="programada" <?php echo e(request('estado') == 'programada' ? 'selected' : ''); ?>>Programada</option>
                    <option value="en_curso" <?php echo e(request('estado') == 'en_curso' ? 'selected' : ''); ?>>En Curso</option>
                    <option value="completada" <?php echo e(request('estado') == 'completada' ? 'selected' : ''); ?>>Completada</option>
                    <option value="cancelada" <?php echo e(request('estado') == 'cancelada' ? 'selected' : ''); ?>>Cancelada</option>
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
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="bi bi-journal-bookmark me-2 text-primary"></i>Listado de Capacitaciones
        </h5>
        <span class="badge bg-primary"><?php echo e($capacitaciones->total() ?? 0); ?> registros</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Capacitación</th>
                    <th>Tipo</th>
                    <th>Fechas</th>
                    <th>Duración</th>
                    <th>Participantes</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $capacitaciones ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $capacitacion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="text-muted"><?php echo e($capacitaciones->firstItem() + $index); ?></td>
                    <td>
                        <div>
                            <div class="fw-semibold"><?php echo e($capacitacion->nombre ?? 'N/A'); ?></div>
                            <small class="text-muted"><?php echo e(Str::limit($capacitacion->descripcion ?? '', 40)); ?></small>
                        </div>
                    </td>
                    <td>
                        <?php
                            $tipoIcon = match($capacitacion->tipo ?? 'presencial') {
                                'presencial' => 'geo-alt',
                                'virtual' => 'laptop',
                                'mixta' => 'arrows-angle-expand',
                                default => 'book'
                            };
                        ?>
                        <span class="badge bg-light text-dark">
                            <i class="bi bi-<?php echo e($tipoIcon); ?> me-1"></i>
                            <?php echo e(ucfirst($capacitacion->tipo ?? 'N/A')); ?>

                        </span>
                    </td>
                    <td>
                        <div>
                            <small class="text-success">
                                <i class="bi bi-calendar-event me-1"></i>
                                <?php echo e($capacitacion->fecha_inicio ? $capacitacion->fecha_inicio->format('d/m/Y') : 'N/A'); ?>

                            </small>
                        </div>
                        <div>
                            <small class="text-danger">
                                <i class="bi bi-calendar-event me-1"></i>
                                <?php echo e($capacitacion->fecha_fin ? $capacitacion->fecha_fin->format('d/m/Y') : 'N/A'); ?>

                            </small>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark"><?php echo e($capacitacion->duracion_horas ?? 0); ?> horas</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-group">
                                <?php for($i = 0; $i < min(3, $capacitacion->participantes_count ?? 0); $i++): ?>
                                <div class="avatar avatar-sm" style="margin-left: <?php echo e($i > 0 ? '-8px' : '0'); ?>;">
                                    <i class="bi bi-person"></i>
                                </div>
                                <?php endfor; ?>
                            </div>
                            <span class="badge bg-primary"><?php echo e($capacitacion->participantes_count ?? 0); ?></span>
                        </div>
                    </td>
                    <td>
                        <?php
                            $estadoClass = match($capacitacion->estado ?? 'programada') {
                                'completada' => 'success',
                                'en_curso' => 'warning',
                                'programada' => 'info',
                                'cancelada' => 'danger',
                                default => 'secondary'
                            };
                        ?>
                        <span class="badge bg-<?php echo e($estadoClass); ?>"><?php echo e(ucfirst(str_replace('_', ' ', $capacitacion->estado ?? 'programada'))); ?></span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="<?php echo e(route('capacitaciones.show', $capacitacion)); ?>" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?php echo e(route('capacitaciones.edit', $capacitacion)); ?>" class="btn btn-sm btn-outline-secondary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                    onclick="confirmDelete(<?php echo e($capacitacion->id); ?>)" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                        <form id="delete-form-<?php echo e($capacitacion->id); ?>" action="<?php echo e(route('capacitaciones.destroy', $capacitacion)); ?>" method="POST" class="d-none">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-mortarboard"></i>
                            <h3>No hay capacitaciones registradas</h3>
                            <p>Las capacitaciones aparecerán aquí.</p>
                            <a href="<?php echo e(route('capacitaciones.create')); ?>" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Nueva Capacitación
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if(isset($capacitaciones) && $capacitaciones->hasPages()): ?>
    <div class="card-footer">
        <?php echo e($capacitaciones->withQueryString()->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function confirmDelete(id) {
    if (confirm('¿Está seguro de eliminar esta capacitación? Esta acción no se puede deshacer.')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema recursos humanos\resources\views/capacitaciones/index.blade.php ENDPATH**/ ?>