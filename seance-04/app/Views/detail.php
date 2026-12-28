<main class="container my-4">
        <a class="btn btn-outline-secondary mb-3" href="<?= e(url('/equipements')) ?>">
            ← Retour à la liste
        </a>
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-body-secondary mb-1">
                            Détail de l'équipement
                        </p>
                        <h2 class="mb-0">
                            <?= e($equipement['designation']) ?>
                        </h2>
                    </div>
                    <span class="badge <?= e(classe_etat($equipement['etat'])) ?>"><?= e($equipement['etat']) ?></span>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="text-body-secondary mb-1">Référence</p>
                        <strong><?= e($equipement['reference']) ?></strong>
                    </div>

                    <div class="col-md-6 mb-3">
                        <p class="text-body-secondary mb-1">Désignation</p>
                        <strong><?= e($equipement['designation']) ?></strong>
                    </div>
                </div>
                <?php if ($equipement['etat'] === 'Disponible'): ?>
                    <div class="text-end">
                        <a class="btn btn-primary"
                        href="<?= e(url('/prets/nouveau?equipement_id=' . $equipement['id'])) ?>">
                            Emprunter
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="mt-3">
            <h3 class="mt-4">Historique des prêts</h3>
            <div class="table-responsive">           
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Emprunteur</th>
                            <th>Date de sortie</th>
                            <th>Retour prévu</th>
                            <th>Retour effectif</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prets as $pret): ?>
                            <tr>
                                <td><?= e($pret['emprunteur']) ?></td>
                                <td><?= e($pret['date_sortie']) ?></td>
                                <td><?= e($pret['date_retour_prevue']) ?></td>
                                <td><?= e($pret['date_retour_effective'] ?? 'Non rendu') ?></td>
                                <td>
                                    <?php if ($pret['date_retour_effective'] === null): ?>
                                        <form method="post" action="<?= e(url('/prets/' . $pret['id'] . '/retour')) ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-success">Rendre</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($prets)): ?>
                            <tr>
                                <td colspan="5">Aucun prêt enregistré.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>