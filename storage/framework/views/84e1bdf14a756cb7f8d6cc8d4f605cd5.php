

<?php $__env->startSection('title', 'Departamentos'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Departamentos</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Departamentos</li>
            </ol>
        </nav>
    </div>
    <a href="<?php echo e(route('departamentos.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Nuevo Departamento
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-building me-2 text-primary"></i>Listado de Departamentos
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Gerente</th>
                    <th>Empleados</th>
                    <th>Presupuesto</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $departamentos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $departamento): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="text-muted"><?php echo e($departamento->id); ?></td>
                    <td>
                        <div class="fw-semibold"><?php echo e($departamento->nombre); ?></div>
                        <small class="text-muted"><?php echo e(Str::limit($departamento->descripcion, 40)); ?></small>
                    </td>
                    <td><?php echo e($departamento->gerente->nombre_completo ?? 'Sin asignar'); ?></td>
                    <td><span class="badge bg-primary"><?php echo e($departamento->empleados_count); ?></span></td>
                    <td>$<?php echo e(number_format($departamento->presupuesto_anual ?? 0, 2)); ?></td>
                    <td>
                        <span class="badge bg-<?php echo e($departamento->estado == 'activo' ? 'success' : 'danger'); ?>">
                            <?php echo e(ucfirst($departamento->estado)); ?>

                        </span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="<?php echo e(route('departamentos.edit', $departamento)); ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="<?php echo e(route('departamentos.destroy', $departamento)); ?>" method="POST" class="d-inline">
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
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="bi bi-building"></i>
                            <h3>No hay departamentos</h3>
                            <a href="<?php echo e(route('departamentos.create')); ?>" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Crear Departamento
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($departamentos->hasPages()): ?>
    <div class="card-footer">
        <?php echo e($departamentos->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema recursos humanos\resources\views/departamentos/index.blade.php ENDPATH**/ ?>