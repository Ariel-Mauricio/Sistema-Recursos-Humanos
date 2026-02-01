

<?php $__env->startSection('title', 'Cargos'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Cargos</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Cargos</li>
            </ol>
        </nav>
    </div>
    <a href="<?php echo e(route('cargos.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Nuevo Cargo
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-briefcase me-2 text-primary"></i>Listado de Cargos
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Rango Salarial</th>
                    <th>Nivel</th>
                    <th>Empleados</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $cargos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cargo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="text-muted"><?php echo e($cargo->id); ?></td>
                    <td>
                        <div class="fw-semibold"><?php echo e($cargo->nombre); ?></div>
                        <small class="text-muted"><?php echo e(Str::limit($cargo->descripcion, 40)); ?></small>
                    </td>
                    <td>
                        $<?php echo e(number_format($cargo->salario_minimo ?? 0, 0)); ?> - $<?php echo e(number_format($cargo->salario_maximo ?? 0, 0)); ?>

                    </td>
                    <td><span class="badge bg-secondary">Nivel <?php echo e($cargo->nivel_jerarquico ?? 1); ?></span></td>
                    <td><span class="badge bg-primary"><?php echo e($cargo->empleados_count); ?></span></td>
                    <td>
                        <span class="badge bg-<?php echo e($cargo->estado == 'activo' ? 'success' : 'danger'); ?>">
                            <?php echo e(ucfirst($cargo->estado)); ?>

                        </span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="<?php echo e(route('cargos.edit', $cargo)); ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="<?php echo e(route('cargos.destroy', $cargo)); ?>" method="POST" class="d-inline">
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
                            <i class="bi bi-briefcase"></i>
                            <h3>No hay cargos</h3>
                            <a href="<?php echo e(route('cargos.create')); ?>" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Crear Cargo
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($cargos->hasPages()): ?>
    <div class="card-footer">
        <?php echo e($cargos->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema recursos humanos\resources\views/cargos/index.blade.php ENDPATH**/ ?>