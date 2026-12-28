<main class="container my-4">
    <form method="get" action="<?= e(url('/equipements')) ?>" class="mb-3">
        <div class="input-group">
            <input type="text" class="form-control"
                name="recherche"
                placeholder="Rechercher un équipement"
                value="<?= e($recherche ?? '') ?>">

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
                            <span class="badge <?= e(classe_etat($eq['etat'])) ?>">
                                <?= e($eq['etat']) ?>
                            </span>
                        </td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary"
                               href="<?= e(url('/equipements/' . $eq['id'])) ?>">
                                Voir
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>
</main>