<?php $__env->startSection('title', 'Liste des Etudiants'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h2>Liste des Etudiants</h2>

    <div style="margin-bottom:18px; display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
        <a href="<?php echo e(route('etudiants.create')); ?>" class="btn btn-success">+ Ajouter un etudiant</a>
        <span style="color:#6b7280; font-size:0.88rem;">
            <?php echo e(count($etudiants)); ?> etudiant(s) enregistre(s)
        </span>
    </div>

    <?php if(count($etudiants) == 0): ?>
        <div class="alert alert-warning">
            Aucun etudiant enregistre pour le moment.
            <a href="<?php echo e(route('etudiants.create')); ?>" style="font-weight:600;">Ajouter le premier</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Nom & Prenoms</th>
                        <th>Sexe</th>
                        <th>Email</th>
                        <th>Filiere</th>
                        <th>Inscrit le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $etudiants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $etudiant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($i + 1); ?></td>
                        <td>
                            <?php if($etudiant->photo): ?>
                                <img src="<?php echo e(asset('storage/uploads/' . $etudiant->photo)); ?>" 
                                     alt="Photo de <?php echo e($etudiant->prenoms); ?>" 
                                     style="width:50px; height:50px; border-radius:50%; object-fit:cover; border:2px solid #e5e7eb;">
                            <?php else: ?>
                                <div style="width:50px; height:50px; border-radius:50%; background:#e5e7eb; display:flex; align-items:center; justify-content:center; font-weight:bold; color:#6b7280;">
                                    <?php echo e(strtoupper(substr($etudiant->prenoms, 0, 1))); ?><?php echo e(strtoupper(substr($etudiant->nom, 0, 1))); ?>

                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?php echo e(strtoupper($etudiant->nom)); ?></strong>
                            <?php echo e($etudiant->prenoms); ?>

                        </td>
                        <td>
                            <?php if($etudiant->sexe): ?>
                                <span class="badge badge-<?php echo e(strtolower($etudiant->sexe)); ?>">
                                    <?php echo e($etudiant->sexe === 'M' ? 'Masculin' : 'Feminin'); ?>

                                </span>
                            <?php else: ?>
                                <span style="color:#9ca3af">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($etudiant->email); ?></td>
                        <td><?php echo e($etudiant->filiere->nom_filiere ?? '-'); ?></td>
                        <td class="timestamp">
                            <?php echo e($etudiant->created_at->format('d/m/Y')); ?><br>
                            <small><?php echo e($etudiant->created_at->format('H:i')); ?></small>
                        </td>
                        <td>
                            <div class="btn-group" style="margin-top:0; gap:5px;">
                                <a href="<?php echo e(route('etudiants.show', $etudiant->id)); ?>" class="btn btn-info btn-sm">Voir</a>
                                <a href="<?php echo e(route('etudiants.edit', $etudiant->id)); ?>" class="btn btn-warning btn-sm">Editer</a>
                                <a href="<?php echo e(route('etudiants.confirm-delete', $etudiant->id)); ?>" class="btn btn-danger btn-sm">Suppr.</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Telechargements\www\esatic-etudiant-app-laravel\esatic-etudiant-app\resources\views/etudiants/index.blade.php ENDPATH**/ ?>