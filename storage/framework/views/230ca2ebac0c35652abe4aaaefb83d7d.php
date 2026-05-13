<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'ESATIC TWIN'); ?> - ESATIC TWIN</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>

    <nav>
        <a href="<?php echo e(route('etudiants.index')); ?>" class="logo">ESATIC TWIN</a>
        <ul>
            <li>
                <a href="<?php echo e(route('etudiants.index')); ?>"
                   class="<?php echo e(request()->routeIs('etudiants.*') && !request()->routeIs('etudiants.create') ? 'active' : ''); ?>">
                    Etudiants
                </a>
            </li>
            <li>
                <a href="<?php echo e(route('etudiants.create')); ?>"
                   class="<?php echo e(request()->routeIs('etudiants.create') ? 'active' : ''); ?>">
                    + Etudiant
                </a>
            </li>
            <li>
                <a href="<?php echo e(route('filieres.create')); ?>"
                   class="<?php echo e(request()->routeIs('filieres.*') ? 'active' : ''); ?>">
                    + Filiere
                </a>
            </li>
        </ul>
    </nav>

    <div class="container">
        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo session('success'); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger">
                <?php echo session('error'); ?>

            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <?php echo $__env->yieldContent('scripts'); ?>

</body>
</html>
<?php /**PATH D:\Telechargements\www\esatic-etudiant-app-laravel\esatic-etudiant-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>