<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(404);
    exit("Identifiant invalide.");
}

$sql = $pdo->prepare(
    "SELECT * FROM equipements WHERE id = :id"
);

$sql->execute(['id' => $id]);
$equipement = $sql->fetch();

if (!$equipement) {
    http_response_code(404);
    exit("Équipement introuvable.");
}

$sql_prets = $pdo->prepare(
    "SELECT * FROM prets 
     WHERE equipement_id = :id 
     ORDER BY date_sortie DESC, id DESC"
);

$sql_prets->execute(['id' => $id]);
$prets = $sql_prets->fetchAll();
include __DIR__ . '/inc/header.php';
?>

    <main class="container my-4">
        <a class="btn btn-outline-secondary mb-3" href="liste.php">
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
                    <?php if ($equipement['etat'] === 'Disponible'): ?>
                        <span class="badge bg-success">Disponible</span>
                    <?php elseif ($equipement['etat'] === 'Prêté'): ?>
                        <span class="badge bg-warning text-dark">Prêté</span>
                    <?php else: ?>
                        <span class="badge bg-danger">En panne</span>
                    <?php endif; ?>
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
                        href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">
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
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prets as $pret): ?>
                            <tr>
                                <td><?= e($pret['emprunteur']) ?></td>
                                <td><?= e($pret['date_sortie']) ?></td>
                                <td><?= e($pret['date_retour_prevue']) ?></td>
                                <td><?= e($pret['date_retour_effective'] ?? 'Non rendu') ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($prets)): ?>
                            <tr>
                                <td colspan="4">Aucun prêt enregistré.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
<?php include __DIR__ . '/inc/footer.php'; ?>