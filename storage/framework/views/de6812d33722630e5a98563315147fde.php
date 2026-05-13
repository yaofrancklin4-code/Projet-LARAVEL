<?php $__env->startSection('title', 'Ajouter une Filiere'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h2>Ajouter une Filiere</h2>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo e($error); ?><br>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('filieres.store')); ?>">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label for="nom_filiere">
                Nom de la filiere <span class="required">*</span>
            </label>
            <input type="text" id="nom_filiere" name="nom_filiere"
                   placeholder="Ex : TWIN, GLSI, RETEL"
                   value="<?php echo e(old('nom_filiere')); ?>"
                   maxlength="100" required>
        </div>

        <div class="form-group">
            <label for="description_filiere">
                Description <span class="required">*</span>
            </label>
            <textarea id="description_filiere" name="description_filiere"
                      placeholder="Decrivez brievement cette filiere"
                      maxlength="255"
                      required><?php echo e(old('description_filiere')); ?></textarea>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary">
                Enregistrer la filiere
            </button>
            <button type="reset" class="btn btn-secondary">Reinitialiser</button>
            <a href="<?php echo e(route('etudiants.index')); ?>" class="btn btn-secondary">Retour</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Telechargements\www\esatic-etudiant-app-laravel\esatic-etudiant-app\resources\views/filieres/create.blade.php ENDPATH**/ ?>