<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="space-y-6">
        <!-- Welcome Message -->
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-white mb-2">Bienvenido</h2>
            <p class="text-gray-300 text-sm">Ingresa con tus credenciales para acceder al sistema</p>
        </div>

        <!-- Session Status -->
        <?php if($errors->any()): ?>
            <div class="p-4 bg-red-500/20 border border-red-400/50 rounded-lg backdrop-blur-sm">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-circle text-red-300 mt-0.5 mr-3 flex-shrink-0"></i>
                    <div>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p class="text-red-200 text-sm"><?php echo e($error); ?></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-5">
            <?php echo csrf_field(); ?>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-200 mb-2">
                    <i class="fas fa-envelope mr-2 text-blue-400"></i>Correo Electrónico
                </label>
                <input 
                    id="email" 
                    type="email" 
                    name="email" 
                    value="<?php echo e(old('email')); ?>"
                    required 
                    autofocus 
                    autocomplete="username"
                    class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-500/50 transition"
                    placeholder="tu@email.com"
                />
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-300 text-xs mt-2 flex items-center">
                        <i class="fas fa-times-circle mr-1"></i><?php echo e($message); ?>

                    </p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-200 mb-2">
                    <i class="fas fa-lock mr-2 text-blue-400"></i>Contraseña
                </label>
                <input 
                    id="password" 
                    type="password" 
                    name="password" 
                    required 
                    autocomplete="current-password"
                    class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-500/50 transition"
                    placeholder="••••••••"
                />
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-300 text-xs mt-2 flex items-center">
                        <i class="fas fa-times-circle mr-1"></i><?php echo e($message); ?>

                    </p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Remember Me -->
            <div class="flex items-center pt-2">
                <input 
                    id="remember_me" 
                    type="checkbox" 
                    name="remember"
                    class="w-4 h-4 rounded bg-white/10 border-white/20 text-blue-500 focus:ring-blue-400"
                />
                <label for="remember_me" class="ml-3 text-sm text-gray-300">
                    Recuérdame en este dispositivo
                </label>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                class="w-full mt-6 py-3 px-4 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold rounded-lg transition duration-200 transform hover:scale-105 shadow-lg flex items-center justify-center space-x-2"
            >
                <i class="fas fa-sign-in-alt"></i>
                <span>Iniciar Sesión</span>
            </button>

            <!-- Footer Links -->
            <div class="flex items-center justify-between pt-4 border-t border-white/10">
                <?php if(Route::has('password.request')): ?>
                    <a 
                        href="<?php echo e(route('password.request')); ?>" 
                        class="text-sm text-blue-300 hover:text-blue-200 transition"
                    >
                        <i class="fas fa-redo mr-1"></i>¿Olvidaste tu contraseña?
                    </a>
                <?php endif; ?>
                <?php if(Route::has('register')): ?>
                    <a 
                        href="<?php echo e(route('register')); ?>" 
                        class="text-sm text-blue-300 hover:text-blue-200 transition"
                    >
                        Crear Cuenta<i class="fas fa-arrow-right ml-1"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <!-- Demo Credentials Notice -->
        <div class="p-4 bg-blue-500/20 border border-blue-400/50 rounded-lg backdrop-blur-sm mt-8">
            <p class="text-blue-200 text-xs flex items-start">
                <i class="fas fa-info-circle mr-2 mt-0.5 flex-shrink-0"></i>
                <span>
                    <strong>Demo:</strong> admin@sistema.test / password
                </span>
            </p>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\sistema recursos humanos\resources\views/auth/login.blade.php ENDPATH**/ ?>