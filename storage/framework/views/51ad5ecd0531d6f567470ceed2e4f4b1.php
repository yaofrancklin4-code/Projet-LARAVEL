<?php $__env->startSection('title', $etudiant->prenoms . ' ' . $etudiant->nom); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h2>Profil de l'Etudiant</h2>

    <div class="details-card">
        <?php if($etudiant->photo): ?>
            <div style="text-align: center; margin-bottom: 20px;">
                <img src="<?php echo e(asset('storage/uploads/' . $etudiant->photo)); ?>" 
                     alt="Photo de <?php echo e($etudiant->prenoms); ?> <?php echo e($etudiant->nom); ?>" 
                     style="width:150px; height:150px; border-radius:50%; object-fit:cover; border:4px solid #3b82f6; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            </div>
        <?php endif; ?>

        <div class="details-info">
            <h3 style="text-align: center;">
                <?php echo e(strtoupper($etudiant->nom)); ?> <?php echo e($etudiant->prenoms); ?>

            </h3>

            <div class="info-grid" style="margin-top: 20px;">
                <div class="info-item" style="margin-bottom: 12px;">
                    <label style="font-weight: 600; color: #555;">Email</label>
                    <span style="display: block; margin-top: 4px;"><?php echo e($etudiant->email); ?></span>
                </div>
                <div class="info-item" style="margin-bottom: 12px;">
                    <label style="font-weight: 600; color: #555;">Contact</label>
                    <span style="display: block; margin-top: 4px;"><?php echo e($etudiant->contact ?? '-'); ?></span>
                </div>
                <div class="info-item" style="margin-bottom: 12px;">
                    <label style="font-weight: 600; color: #555;">Quartier</label>
                    <span style="display: block; margin-top: 4px;"><?php echo e($etudiant->quartier ?? '-'); ?></span>
                </div>
                <div class="info-item" style="margin-bottom: 12px;">
                    <label style="font-weight: 600; color: #555;">Sexe</label>
                    <span style="display: block; margin-top: 4px;">
                        <?php if($etudiant->sexe === 'M'): ?>
                            <span class="badge badge-m">Masculin</span>
                        <?php elseif($etudiant->sexe === 'F'): ?>
                            <span class="badge badge-f">Feminin</span>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </span>
                </div>
                <div class="info-item" style="margin-bottom: 12px;">
                    <label style="font-weight: 600; color: #555;">Filiere</label>
                    <span style="display: block; margin-top: 4px;"><?php echo e($etudiant->filiere->nom_filiere ?? '-'); ?></span>
                </div>
                <div class="info-item" style="margin-bottom: 12px;">
                    <label style="font-weight: 600; color: #555;">Inscrit le</label>
                    <span style="display: block; margin-top: 4px;"><?php echo e($etudiant->created_at->format('d/m/Y H:i')); ?></span>
                </div>
            </div>

            <?php if($etudiant->presentation): ?>
                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #e5e9f0;">
                    <label style="font-weight: 600; color: #555;">Presentation</label>
                    <p style="margin-top: 8px; line-height: 1.6;"><?php echo e($etudiant->presentation); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="btn-group">
        <a href="<?php echo e(route('etudiants.edit', $etudiant)); ?>" class="btn btn-warning">Editer</a>
        <a href="<?php echo e(route('etudiants.confirm-delete', $etudiant)); ?>" class="btn btn-danger">Supprimer</a>
        <a href="<?php echo e(route('etudiants.index')); ?>" class="btn btn-secondary">Retour</a>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Telechargements\www\esatic-etudiant-app-laravel\esatic-etudiant-app\resources\views/etudiants/show.blade.php ENDPATH**/ ?>