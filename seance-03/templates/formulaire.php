<main class="container my-4">
            <h2 class="mb-3">Nouveau prêt</h2>
                <?php if (!empty($erreurs)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($erreurs as $erreur): ?>
                                <li><?= e($erreur) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form action="<?= e(url('/prets/nouveau')) ?>" method="post">
                    <div class="mb-3">
                        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                        <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($emprunteur ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= e($email ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="equipement" class="form-label">Équipement</label>
                        <select id="equipement" name="equipement" class="form-select" required>
                            <option value="" <?= $id_selectionne === 0 ? 'selected' : '' ?>>Choisir un équipement</option>
                            <?php if ($id_selectionne !== 0 && !in_array($id_selectionne, array_map('intval', array_column($equipements, 'id')), true)): ?>
                                <option value="<?= (int) $id_selectionne ?>" selected>Équipement sélectionné indisponible</option>
                            <?php endif; ?>
                            <?php foreach ($equipements as $eq): ?>
                                <option value="<?= (int) $eq['id'] ?>"
                                    <?= $eq['id'] == $id_selectionne ? 'selected' : '' ?>>
                                    <?= e($eq['designation']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date_sortie" class="form-label" >Date de sortie</label>
                            <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($date_sortie ?? '') ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="date_retour" class="form-label">Retour prévu</label>
                            <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($date_retour_prevue ?? '') ?>"  required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="remarques" class="form-label">Remarques</label>
                        <textarea id="remarques" name="remarques" class="form-control" rows="3"><?= e($remarques ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
                </form>
            </main>