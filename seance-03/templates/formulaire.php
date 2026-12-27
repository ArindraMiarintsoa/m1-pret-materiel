<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$equipements = $pdo->query(
    "SELECT * FROM equipements WHERE etat = 'Disponible'"
    )->fetchAll();
    
    $id_selectionne = (int) ($_GET['equipement'] ?? 0);
    
    $erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['equipement'] ?? 0);
    $id_selectionne = $id;
    $emprunteur = $_POST['emprunteur'] ?? '';
    $email = $_POST['email'] ?? '';
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour_prevue = $_POST['date_retour'] ?? '';
    $remarques = $_POST['remarques'] ?? '';
    if (trim($emprunteur) === '') {
        $erreurs[] = "Le nom est obligatoire.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }
    if (empty($date_sortie) || empty($date_retour_prevue)) {
        $erreurs[] = "Les deux dates sont obligatoires.";
    } elseif ($date_retour_prevue < $date_sortie) {
        $erreurs[] = "La date de retour est antérieure à la date de sortie.";
    }   
    $sql_equipement = $pdo->prepare("SELECT * from equipements WHERE id = :id");
    $sql_equipement->execute(['id' => $id]);
    $equipement = $sql_equipement->fetch();
    if(empty($equipement) || $equipement['etat'] != 'Disponible'){
        $erreurs[] = 'equiment inexistant ou indisponible';
    }
    if(empty($erreurs)){
        try {
            $pdo->beginTransaction();
            $sql = $pdo->prepare(
            "INSERT INTO prets
            (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
            VALUES (?, ?, ?, ?, ?, ?)"
            );
            $sql->execute([$id,$emprunteur, $email,$date_sortie,$date_retour_prevue,$remarques]);
        
            $sql2 = $pdo->prepare(
            "UPDATE equipements SET etat = 'Prêté' WHERE id = :id"
            );
            $sql2->execute(['id' => $id]);
            $pdo->commit();
            header('Location: detail.php?id=' . $id);
            exit;
        } catch (\Throwable $th) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = "Erreur lors de l'enregistrement du prêt.";
        }
    }
}   


$titre = "Nouveau prêt";
$page_active = "formulaire";
include __DIR__ . '/inc/header.php';
?>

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
                <form action="formulaire.php" method="post">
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
                        <select name="equipement" class="form-select" required>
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

<?php include __DIR__ . '/inc/footer.php'; ?>
