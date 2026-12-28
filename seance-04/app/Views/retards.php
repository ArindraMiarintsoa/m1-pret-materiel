<main class="container my-4">
    <h2 class="mb-3">Prêts en retard</h2>

    <?php if (empty($prets)): ?>
        <p class="text-center">Aucun prêt en retard</p>
    <?php else: ?>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Équipement</th>
                    <th>Emprunteur</th>
                    <th>Date de sortie</th>
                    <th>Retour prévu</th>
                    <th>Jours de retard</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prets as $pret): ?>
                    <tr>
                        <td><?= e($pret['reference']) ?> — <?= e($pret['designation']) ?></td>
                        <td><?= e($pret['emprunteur']) ?></td>
                        <td><?= e($pret['date_sortie']) ?></td>
                        <td><?= e($pret['date_retour_prevue']) ?></td>
                        <td><span class="badge bg-danger"><?= (int) $pret['jours_retard'] ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>
