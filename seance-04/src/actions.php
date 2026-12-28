<?php

function action_accueil(): void
{
    $pdo = connecter();
    $statistiques = $pdo->query(
        "SELECT etat, COUNT(*) AS nombre
         FROM equipements
         GROUP BY etat"
    )->fetchAll();

    vue('accueil', ['statistiques' => $statistiques], 'Tableau de bord');
}

function action_liste(): void
{
    $pdo = connecter();
    $q = $_GET['q'] ?? '';

    if (!is_string($q)) {
        $q = '';
    }

    if ($q !== '') {
        $sql = $pdo->prepare("SELECT * FROM equipements WHERE designation = :q");
        $sql->execute(['q' => $q]);
        $equipements = $sql->fetchAll();
    } else {
        $equipements = $pdo->query(
            "SELECT * FROM equipements ORDER BY reference"
        )->fetchAll();
    }

    vue('liste', [
        'equipements' => $equipements,
        'q' => $q
    ], 'Équipements');
}

function action_detail(int $id): void
{
    if ($id < 1) {
        erreur(404, 'Identifiant invalide.');
    }

    $pdo = connecter();
    $sql = $pdo->prepare("SELECT * FROM equipements WHERE id = :id");
    $sql->execute(['id' => $id]);
    $equipement = $sql->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
    }

    $sql_prets = $pdo->prepare(
        "SELECT * FROM prets
         WHERE equipement_id = :id
         ORDER BY date_sortie DESC, id DESC"
    );
    $sql_prets->execute(['id' => $id]);
    $prets = $sql_prets->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'prets' => $prets
    ], 'Détail de l\'équipement');
}

function action_formulaire(): void
{
    $pdo = connecter();
    $equipements = $pdo->query(
        "SELECT * FROM equipements WHERE etat = 'Disponible'"
    )->fetchAll();

    vue('formulaire', [
        'equipements' => $equipements,
        'id_selectionne' => (int) ($_GET['equipement'] ?? 0),
        'erreurs' => [],
        'emprunteur' => '',
        'email' => '',
        'date_sortie' => '',
        'date_retour_prevue' => '',
        'remarques' => ''
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();
    $id = (int) ($_POST['equipement'] ?? 0);
    $id_selectionne = $id;
    $emprunteur = $_POST['emprunteur'] ?? '';
    $email = $_POST['email'] ?? '';
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour_prevue = $_POST['date_retour'] ?? '';
    $remarques = $_POST['remarques'] ?? '';
    $erreurs = [];

    if (trim($emprunteur) === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }
    if (empty($date_sortie) || empty($date_retour_prevue)) {
        $erreurs[] = 'Les deux dates sont obligatoires.';
    } elseif ($date_retour_prevue < $date_sortie) {
        $erreurs[] = 'La date de retour est antérieure à la date de sortie.';
    }

    $sql_equipement = $pdo->prepare("SELECT * FROM equipements WHERE id = :id");
    $sql_equipement->execute(['id' => $id]);
    $equipement = $sql_equipement->fetch();

    if (!$equipement || $equipement['etat'] !== 'Disponible') {
        $erreurs[] = 'Équipement inexistant ou indisponible.';
    }

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();

            $sql2 = $pdo->prepare(
                "UPDATE equipements
                 SET etat = 'Prêté'
                 WHERE id = :id AND etat = 'Disponible'"
            );
            $sql2->execute(['id' => $id]);

            if ($sql2->rowCount() !== 1) {
                $pdo->rollBack();
                $erreurs[] = 'Équipement indisponible.';
            } else {
                $sql = $pdo->prepare(
                    "INSERT INTO prets
                     (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );
                $sql->execute([$id, $emprunteur, $email, $date_sortie, $date_retour_prevue, $remarques]);
                $pdo->commit();
                $_SESSION['message'] = 'Prêt enregistré avec succès.';
                rediriger('/equipements/' . $id);
            }
        } catch (Throwable $th) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = "Erreur lors de l'enregistrement du prêt.";
        }
    }

    $equipements = $pdo->query(
        "SELECT * FROM equipements WHERE etat = 'Disponible'"
    )->fetchAll();

    vue('formulaire', [
        'equipements' => $equipements,
        'id_selectionne' => $id_selectionne,
        'erreurs' => $erreurs,
        'emprunteur' => $emprunteur,
        'email' => $email,
        'date_sortie' => $date_sortie,
        'date_retour_prevue' => $date_retour_prevue,
        'remarques' => $remarques
    ], 'Nouveau prêt');
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $sql = $pdo->prepare("SELECT * FROM prets WHERE id = :id");
    $sql->execute(['id' => $id]);
    $pret = $sql->fetch();

    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
    }
    if ($pret['date_retour_effective'] !== null) {
        erreur(409, 'Ce prêt a déjà été rendu.');
    }

    try {
        $pdo->beginTransaction();

        $sql = $pdo->prepare(
            "UPDATE prets
             SET date_retour_effective = :date
             WHERE id = :id AND date_retour_effective IS NULL"
        );
        $sql->execute(['date' => date('Y-m-d'), 'id' => $id]);

        if ($sql->rowCount() !== 1) {
            $pdo->rollBack();
            erreur(409, 'Ce prêt a déjà été rendu.');
        }

        $sql = $pdo->prepare(
            "UPDATE equipements
             SET etat = 'Disponible'
             WHERE id = :id AND etat = 'Prêté'
               AND NOT EXISTS (
                   SELECT 1 FROM prets
                   WHERE equipement_id = :id AND date_retour_effective IS NULL
               )"
        );
        $sql->execute(['id' => $pret['equipement_id']]);
        $pdo->commit();
    } catch (Throwable $th) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        erreur(500, 'Erreur lors du retour du prêt.');
    }
    $_SESSION['message'] = 'Prêt rendu avec succès.';
    rediriger('/equipements/' . $pret['equipement_id']);
}