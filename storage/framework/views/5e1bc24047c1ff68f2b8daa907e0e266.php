<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name')); ?> - Sistema de Gestión de RRHH</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="font-inter text-gray-900 antialiased bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 min-h-screen">
        <!-- Animated background elements -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
            <div class="absolute top-1/2 left-1/2 w-80 h-80 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>
        </div>

        <div class="relative min-h-screen flex flex-col justify-center items-center px-4 sm:px-6 lg:px-8 py-12 sm:py-0">
            <!-- Logo Section -->
            <div class="mb-8 text-center">
                <div class="inline-block p-3 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-xl mb-4">
                    <i class="fas fa-users text-white text-3xl"></i>
                </div>
                <h1 class="text-4xl font-bold text-white mb-2">
                    <?php echo e(config('app.name')); ?>

                </h1>
                <p class="text-gray-400 text-lg">Sistema Integral de Gestión de RRHH</p>
            </div>

            <!-- Auth Card -->
            <div class="w-full max-w-md">
                <div class="backdrop-blur-xl bg-white/10 border border-white/20 rounded-2xl shadow-2xl p-8 sm:p-10">
                    <!-- Glass effect header -->
                    <div class="mb-8">
                        <div class="h-1 bg-gradient-to-r from-blue-400 via-blue-500 to-blue-600 rounded-full"></div>
                    </div>

                    <?php echo e($slot); ?>


                    <!-- Footer -->
                    <div class="mt-8 pt-8 border-t border-white/10">
                        <p class="text-center text-gray-400 text-sm">
                            © <?php echo e(date('Y')); ?> Sistema RRHH. Todos los derechos reservados.
                        </p>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="mt-8 text-center">
                    <p class="text-gray-400 text-sm">
                        <i class="fas fa-shield-alt text-green-400 mr-2"></i>
                        Conexión segura y encriptada
                    </p>
                </div>
            </div>
        </div>

        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
            
            * {
                font-family: 'Inter', sans-serif;
            }

            @keyframes blob {
                0%, 100% {
                    transform: translate(0, 0) scale(1);
                }
                33% {
                    transform: translate(30px, -50px) scale(1.1);
                }
                66% {
                    transform: translate(-20px, 20px) scale(0.9);
                }
            }

            .animate-blob {
                animation: blob 7s infinite;
            }

            .animation-delay-2000 {
                animation-delay: 2s;
            }

            .animation-delay-4000 {
                animation-delay: 4s;
            }
        </style>
    </body>
</html>
<?php /**PATH C:\xampp\htdocs\sistema recursos humanos\resources\views/layouts/guest.blade.php ENDPATH**/ ?>