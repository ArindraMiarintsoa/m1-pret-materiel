<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$statistiques = $pdo->query(
    "SELECT etat, COUNT(*) AS nombre
     FROM equipements
     GROUP BY etat"
)->fetchAll();

$titre = "Tableau de bord";
$page_active = "";

include __DIR__ . '/inc/header.php';
?>

<main class="container my-4">
    <h2 class="mb-4">Tableau de bord</h2>

    <div class="row">
        <?php foreach ($statistiques as $stat): ?>
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm text-center">
                    <div class="card-body">

                        <h5 class="text-body-secondary">
                            <?= e($stat['etat']) ?>
                        </h5>

                        <h2><?= (int) $stat['nombre'] ?></h2>

                        <p class="mb-0">Équipements</p>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>