<?php

namespace App\Models;

use App\Core\Database;
use PDO;
use RuntimeException;

class Pret
{
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets
             WHERE equipement_id = :id
             ORDER BY date_sortie DESC'
        );

        $stmt->execute([':id' => $id]);

        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = 'Le nom de l’emprunteur est obligatoire';
        }

        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'L’adresse e-mail est invalide';
        }

        $id = filter_var(
            $valeurs['equipement_id'],
            FILTER_VALIDATE_INT
        );

        if (!$id || $id <= 0) {
            $erreurs[] = 'Veuillez sélectionner un équipement valide';
        } else {
            $equipement = Equipement::trouver($id);

            if (!$equipement) {
                $erreurs[] = 'Cet équipement n’existe pas';
            } elseif ($equipement['etat'] !== 'Disponible') {
                $erreurs[] = 'Cet équipement n’est pas disponible';
            }
        }

        $dateSortie = $valeurs['date_sortie'];
        $dateRetour = $valeurs['date_retour'];

        $sortie = \DateTime::createFromFormat('!Y-m-d', $dateSortie);
        $retour = \DateTime::createFromFormat('!Y-m-d', $dateRetour);

        if (!$sortie || $sortie->format('Y-m-d') !== $dateSortie) {
            $erreurs[] = 'La date de sortie est invalide';
        }

        if (!$retour || $retour->format('Y-m-d') !== $dateRetour) {
            $erreurs[] = 'La date de retour est invalide';
        }

        if (
            $sortie && $retour
            && $sortie->format('Y-m-d') === $dateSortie
            && $retour->format('Y-m-d') === $dateRetour
        ) {
            if ($retour < $sortie) {
                $erreurs[] = 'La date de retour doit être postérieure ou égale à la date de sortie.';
            } elseif ($sortie->diff($retour)->days > 14) {
                $erreurs[] = 'Un prêt ne peut pas dépasser 14 jours.';
            }
        }


        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();

        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                "UPDATE equipements
                 SET etat = 'Prêté'
                 WHERE id = :id AND etat = 'Disponible'"
            );

            $stmt->execute([
                ':id' => $valeurs['equipement_id']
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException(
                    'Cet équipement n’est plus disponible.'
                );
            }

            $stmt = $pdo->prepare(
                'INSERT INTO prets (
                    equipement_id,
                    emprunteur,
                    email,
                    date_sortie,
                    date_retour_prevue,
                    remarques
                ) VALUES (
                    :equipement_id,
                    :emprunteur,
                    :email,
                    :date_sortie,
                    :date_retour_prevue,
                    :remarques
                )'
            );

            $stmt->execute([
                ':equipement_id' => $valeurs['equipement_id'],
                ':emprunteur' => $valeurs['emprunteur'],
                ':email' => $valeurs['email'],
                ':date_sortie' => $valeurs['date_sortie'],
                ':date_retour_prevue' => $valeurs['date_retour'],
                ':remarques' => $valeurs['remarques']
            ]);

            $pdo->commit();

        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function rendre(int $id): int
    {
        $pdo = Database::connexion();

        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'SELECT equipement_id
                 FROM prets
                 WHERE id = :id
                 AND date_retour_effective IS NULL'
            );

            $stmt->execute([':id' => $id]);

            $pret = $stmt->fetch();

            if (!$pret) {
                throw new RuntimeException(
                    'Prêt introuvable ou déjà retourné.'
                );
            }

            $stmt = $pdo->prepare(
                'UPDATE prets
                 SET date_retour_effective = :date
                 WHERE id = :id'
            );

            $stmt->execute([
                ':date' => date('Y-m-d'),
                ':id' => $id
            ]);

            $stmt = $pdo->prepare(
                "UPDATE equipements
                 SET etat = 'Disponible'
                 WHERE id = :equipement_id"
            );

            $stmt->execute([
                ':equipement_id' => $pret['equipement_id']
            ]);

            $pdo->commit();
            return (int) $pret['equipement_id'];
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

public static function enRetard(): array
{
    $stmt = Database::connexion()->prepare(
        "SELECT prets.*, equipements.reference, equipements.designation,
                CAST(julianday('now') - julianday(prets.date_retour_prevue) AS INTEGER) AS jours_retard
         FROM prets
         JOIN equipements ON equipements.id = prets.equipement_id
         WHERE prets.date_retour_effective IS NULL
           AND prets.date_retour_prevue < date('now')
         ORDER BY prets.date_retour_prevue ASC"
    );

    $stmt->execute();

    return $stmt->fetchAll();
}

}
