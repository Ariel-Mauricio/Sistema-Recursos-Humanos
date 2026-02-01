

<?php $__env->startSection('title', 'Tipos de Contrato'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Tipos de Contrato</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Tipos de Contrato</li>
            </ol>
        </nav>
    </div>
    <a href="<?php echo e(route('tipos-contrato.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Nuevo Tipo
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-tags me-2 text-primary"></i>Listado de Tipos de Contrato
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Duración</th>
                    <th>Características</th>
                    <th>Contratos</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $tiposContrato; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tipo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="text-muted"><?php echo e($tipo->id); ?></td>
                    <td>
                        <div class="fw-semibold"><?php echo e($tipo->nombre); ?></div>
                        <small class="text-muted"><?php echo e(Str::limit($tipo->descripcion, 40)); ?></small>
                    </td>
                    <td>
                        <?php if($tipo->es_indefinido): ?>
                            <span class="badge bg-success">Indefinido</span>
                        <?php else: ?>
                            <span class="badge bg-info"><?php echo e($tipo->duracion_dias ?? 0); ?> días</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($tipo->requiere_renovacion): ?>
                            <span class="badge bg-warning text-dark">Requiere renovación</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge bg-primary"><?php echo e($tipo->contratos_count); ?></span></td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="<?php echo e(route('tipos-contrato.edit', $tipo)); ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="<?php echo e(route('tipos-contrato.destroy', $tipo)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="bi bi-tags"></i>
                            <h3>No hay tipos de contrato</h3>
                            <a href="<?php echo e(route('tipos-contrato.create')); ?>" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Crear Tipo
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($tiposContrato->hasPages()): ?>
    <div class="card-footer">
        <?php echo e($tiposContrato->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema recursos humanos\resources\views/tipos-contrato/index.blade.php ENDPATH**/ ?>