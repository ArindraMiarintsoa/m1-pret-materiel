<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM equipements WHERE id = :id'
        );

        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM equipements
            WHERE designation LIKE :recherche ORDER BY reference'
        );

        $stmt->execute([
            ':recherche' => '%' . $recherche . '%'
        ]);

        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM equipements WHERE etat = :etat'
        );

        $stmt->execute([':etat' => 'Disponible']);

        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare(
            'SELECT etat FROM equipements WHERE id = :id'
        );

        $stmt->execute([':id' => $id]);

        return $stmt->fetchColumn() === 'Disponible';
    }

    public static function decompte(): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT etat, COUNT(*) AS nombre
             FROM equipements
             GROUP BY etat'
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
