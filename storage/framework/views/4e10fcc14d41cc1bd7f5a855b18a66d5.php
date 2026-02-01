

<?php $__env->startSection('title', 'Log de Actividades'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Log de Actividades</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Actividades</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?php echo e(route('actividades.index')); ?>" method="GET" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label">Acción</label>
                <select class="form-select" name="accion">
                    <option value="">Todas</option>
                    <option value="create" <?php echo e(request('accion') == 'create' ? 'selected' : ''); ?>>Crear</option>
                    <option value="update" <?php echo e(request('accion') == 'update' ? 'selected' : ''); ?>>Actualizar</option>
                    <option value="delete" <?php echo e(request('accion') == 'delete' ? 'selected' : ''); ?>>Eliminar</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Usuario</label>
                <select class="form-select" name="usuario_id">
                    <option value="">Todos</option>
                    <?php $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usuario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($usuario->id); ?>" <?php echo e(request('usuario_id') == $usuario->id ? 'selected' : ''); ?>>
                            <?php echo e($usuario->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Desde</label>
                <input type="date" class="form-control" name="fecha_desde" value="<?php echo e(request('fecha_desde')); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Hasta</label>
                <input type="date" class="form-control" name="fecha_hasta" value="<?php echo e(request('fecha_hasta')); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Filtrar
                </button>
            </div>
            <div class="col-md-2">
                <a href="<?php echo e(route('actividades.index')); ?>" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-x-circle me-2"></i>Limpiar
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Lista de Actividades -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="bi bi-activity me-2 text-primary"></i>Historial de Actividades
        </h5>
        <span class="badge bg-primary"><?php echo e($actividades->total()); ?> registros</span>
    </div>
    <div class="card-body p-0">
        <?php $__empty_1 = true; $__currentLoopData = $actividades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $actividad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="activity-item p-3 border-bottom d-flex align-items-start gap-3">
                <div class="activity-icon">
                    <?php if($actividad->accion == 'create'): ?>
                        <div class="icon-circle bg-success-soft text-success">
                            <i class="bi bi-plus-lg"></i>
                        </div>
                    <?php elseif($actividad->accion == 'update'): ?>
                        <div class="icon-circle bg-warning-soft text-warning">
                            <i class="bi bi-pencil"></i>
                        </div>
                    <?php elseif($actividad->accion == 'delete'): ?>
                        <div class="icon-circle bg-danger-soft text-danger">
                            <i class="bi bi-trash"></i>
                        </div>
                    <?php else: ?>
                        <div class="icon-circle bg-info-soft text-info">
                            <i class="bi bi-info-lg"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="activity-content flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1">
                                <strong><?php echo e($actividad->usuario->name ?? 'Sistema'); ?></strong>
                                <span class="text-muted"><?php echo e($actividad->descripcion ?? 'Realizó una acción'); ?></span>
                            </p>
                            <small class="text-muted">
                                <i class="bi bi-table me-1"></i><?php echo e(ucfirst(str_replace('_', ' ', $actividad->tabla_afectada ?? 'N/A'))); ?>

                                <?php if($actividad->ip): ?>
                                    <span class="mx-2">|</span>
                                    <i class="bi bi-geo-alt me-1"></i><?php echo e($actividad->ip); ?>

                                <?php endif; ?>
                            </small>
                        </div>
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i>
                            <?php echo e($actividad->created_at ? $actividad->created_at->diffForHumans() : 'N/A'); ?>

                        </small>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">
                <i class="bi bi-activity"></i>
                <h3>No hay actividades registradas</h3>
                <p>Las actividades del sistema aparecerán aquí.</p>
            </div>
        <?php endif; ?>
    </div>
    <?php if($actividades->hasPages()): ?>
        <div class="card-footer">
            <?php echo e($actividades->withQueryString()->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .activity-item {
        transition: all 0.2s ease;
    }
    .activity-item:hover {
        background: var(--bg-card-hover);
    }
    .icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    .bg-success-soft { background: rgba(16, 185, 129, 0.1); }
    .bg-warning-soft { background: rgba(245, 158, 11, 0.1); }
    .bg-danger-soft { background: rgba(239, 68, 68, 0.1); }
    .bg-info-soft { background: rgba(59, 130, 246, 0.1); }
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema recursos humanos\resources\views/actividades/index.blade.php ENDPATH**/ ?>