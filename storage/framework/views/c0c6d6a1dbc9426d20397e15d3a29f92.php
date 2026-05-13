<?php $__env->startSection('title', 'Ajouter un Etudiant'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h2>Ajouter un Etudiant</h2>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <strong>Erreurs :</strong>
            <ul style="margin: 8px 0 0 20px;">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('etudiants.store')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        
        <div class="form-group">
            <label>Photo</label>
            <input type="file" name="photo" accept="image/*" onchange="previewPhoto(this)">
            <small style="color:#6b7280;">Formats acceptés : JPG, PNG, GIF, WEBP (max 2 Mo)</small>
            <div id="preview-wrap" style="display:none; margin-top:10px;">
                <img id="preview-img" src="" alt="Apercu" style="width:100px; height:100px; border-radius:8px; object-fit:cover;">
            </div>
        </div>

        
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
                <label>Nom <span class="required">*</span></label>
                <input type="text" name="nom" value="<?php echo e(old('nom')); ?>"
                       placeholder="Ex : KONE" maxlength="45" required>
            </div>
            <div class="form-group">
                <label>Prenoms <span class="required">*</span></label>
                <input type="text" name="prenoms" value="<?php echo e(old('prenoms')); ?>"
                       placeholder="Ex : Amadou Jean-Paul" maxlength="45" required>
            </div>
        </div>

        
        <div style="display:grid; grid-template-columns:2fr 1fr; gap:16px;">
            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>"
                       placeholder="exemple@gmail.com" maxlength="191" required>
            </div>
            <div class="form-group">
                <label>Sexe</label>
                <select name="sexe">
                    <option value="">-- Choisir --</option>
                    <option value="M" <?php echo e(old('sexe') === 'M' ? 'selected' : ''); ?>>Masculin</option>
                    <option value="F" <?php echo e(old('sexe') === 'F' ? 'selected' : ''); ?>>Feminin</option>
                </select>
            </div>
        </div>

        
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
                <label>Contact (telephone)</label>
                <input type="tel" name="contact" value="<?php echo e(old('contact')); ?>"
                       placeholder="Ex : 0701020304" maxlength="20">
            </div>
            <div class="form-group">
                <label>Quartier</label>
                <input type="text" name="quartier" value="<?php echo e(old('quartier')); ?>"
                       placeholder="Ex : Cocody, Abobo" maxlength="45">
            </div>
        </div>

        
        <div class="form-group">
            <label>Filiere</label>
            <select name="filiere_id">
                <option value="">-- Aucune filiere --</option>
                <?php $__currentLoopData = $filieres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filiere): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($filiere->id); ?>"
                        <?php echo e(old('filiere_id') == $filiere->id ? 'selected' : ''); ?>>
                        <?php echo e($filiere->nom_filiere); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        
        <div class="form-group">
            <label>Presentation</label>
            <textarea name="presentation"
                placeholder="Quelques mots sur l'etudiant"><?php echo e(old('presentation')); ?></textarea>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-success">
                Enregistrer l'etudiant
            </button>
            <button type="reset" class="btn btn-secondary">
                Reinitialiser
            </button>
            <a href="<?php echo e(route('etudiants.index')); ?>" class="btn btn-secondary">Retour</a>
        </div>

    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('preview-wrap').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Telechargements\www\esatic-etudiant-app-laravel\esatic-etudiant-app\resources\views/etudiants/create.blade.php ENDPATH**/ ?>