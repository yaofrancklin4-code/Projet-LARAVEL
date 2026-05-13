

<?php $__env->startSection('title', 'Accueil'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h2>🎓 Bienvenue sur ESATIC TWIN</h2>
    
    <p style="text-align: center; color: #6b7280; margin: 20px 0;">
        Application de gestion des étudiants de l'ESATIC
    </p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px;">
        <a href="<?php echo e(route('etudiants.index')); ?>" class="btn btn-primary" style="padding: 20px; text-align: center; text-decoration: none;">
            📋 Voir les Étudiants
        </a>
        
        <a href="<?php echo e(route('etudiants.create')); ?>" class="btn btn-success" style="padding: 20px; text-align: center; text-decoration: none;">
            ➕ Ajouter un Étudiant
        </a>
        
        <a href="<?php echo e(route('filieres.create')); ?>" class="btn btn-info" style="padding: 20px; text-align: center; text-decoration: none;">
            🎓 Gérer les Filières
        </a>
    </div>

    <div class="alert alert-info" style="margin-top: 30px;">
        <strong>ℹ️ Information</strong><br>
        Cette application utilise Laravel 11 avec MySQL et Eloquent ORM.
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Telechargements\www\esatic-etudiant-app-laravel\esatic-etudiant-app\resources\views/welcome.blade.php ENDPATH**/ ?>