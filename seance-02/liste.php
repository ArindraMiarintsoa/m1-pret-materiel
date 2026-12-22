<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
// $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();



$q = $_GET['q'] ?? '';

if ($q !== '') {
    $sql = $pdo->prepare("SELECT * FROM equipements WHERE designation = :q");
    $sql->execute(['q' => $q]);
    $equipements = $sql->fetchAll();
} else {
    $equipements = $pdo->query(
        "SELECT * FROM equipements ORDER BY reference"
    )->fetchAll();
}

$titre = "Équipements";
$page_active = "liste";
include __DIR__ . '/inc/header.php';
?>

    <main class="container my-4">
        <form method="get" action="liste.php" class="mb-3">
            <div class="input-group">
                <input type="text" class="form-control"
                    name="q" placeholder="Rechercher un équipement"
                    value="<?= e($q ?? '') ?>">

                <button type="submit" class="btn btn-primary">
                    Rechercher
                </button>
            </div>
        </form>
        <h2 class="mb-3">Équipements</h2>
        <?php if (empty($equipements)): ?>

            <p class="text-center">Aucun équipement</p>

        <?php else: ?>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                    <th>Référence</th>
                    <th>Désignation</th>
                    <th>État</th>
                    <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($equipements as $eq): ?>
                        <tr>
                        <td><?= e($eq['reference']) ?></td>
                        <td><?= e($eq['designation']) ?></td>
                        <td>
                            <?php if ($eq['etat'] === 'Disponible') { ?>
                                <span class="badge bg-success"><?= e($eq['etat']) ?></span>
                            <?php } elseif ($eq['etat'] === 'Prêté') { ?>
                                <span class="badge bg-warning text-dark"><?= e($eq['etat']) ?></span>
                            <?php } else { ?>
                                <span class="badge bg-danger"><?= e($eq['etat']) ?></span>
                            <?php } ?>
                        </td>
                        <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
<?php include __DIR__ . '/inc/footer.php'; ?>