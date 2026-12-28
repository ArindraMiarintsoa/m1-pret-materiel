<?php
define('DB_FILE', sys_get_temp_dir() . '/pret_test_' . uniqid() . '.sqlite');

require __DIR__ . '/../config/config.php';
require RACINE . '/app/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$pdo = Database::connexion();
$pdo->exec(file_get_contents(RACINE . '/schema.sql'));

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;
    echo ($condition ? 'OK' : 'ÉCHEC') . " - $message" . PHP_EOL;
    if (!$condition) {
        $echecs++;
    }
}

verifier(count(Equipement::tous()) === 4, 'tous() renvoie les 4 equipements de depart');
verifier(count(Equipement::tous('cam')) === 1, 'tous() filtre par designation');

$vp = Equipement::trouver(1);
verifier(is_array($vp) && $vp['reference'] === 'VP-001', 'trouver() renvoie le bon equipement existant');
verifier(Equipement::trouver(999) === false, 'trouver() renvoie false pour un id inexistant');

$disponibles = Equipement::disponibles();
$toutesDisponibles = true;
foreach ($disponibles as $eq) {
    if ($eq['etat'] !== 'Disponible') {
        $toutesDisponibles = false;
    }
}
verifier(count($disponibles) === 2 && $toutesDisponibles, 'disponibles() ne renvoie que les equipements a l\'etat Disponible');

$valeursValides = [
    'emprunteur' => 'Rakoto',
    'email' => 'rakoto@example.com',
    'equipement_id' => 1,
    'date_sortie' => '2026-01-01',
    'date_retour' => '2026-01-05',
    'remarques' => ''
];
verifier(count(Pret::valider($valeursValides)) === 0, 'valider() accepte un cas valide');

$valeursEmailInvalide = $valeursValides;
$valeursEmailInvalide['email'] = 'pas-un-email';
verifier(count(Pret::valider($valeursEmailInvalide)) === 1, 'valider() refuse un e-mail invalide');

$valeursEquipementPrete = $valeursValides;
$valeursEquipementPrete['equipement_id'] = 2;
verifier(count(Pret::valider($valeursEquipementPrete)) === 1, 'valider() refuse un equipement deja prete');

$valeursEnregistrement = [
    'emprunteur' => 'Rasoa',
    'email' => 'rasoa@example.com',
    'equipement_id' => 3,
    'date_sortie' => '2026-01-01',
    'date_retour' => '2026-01-05',
    'remarques' => ''
];
Pret::enregistrer($valeursEnregistrement);
$idPret = (int) $pdo->lastInsertId();
verifier(Equipement::estDisponible(3) === false, 'enregistrer() passe l\'equipement a Prete');

$idEquipementRendu = Pret::rendre($idPret);
verifier($idEquipementRendu === 3, 'rendre() renvoie l\'id du bon equipement');
verifier(Equipement::estDisponible(3) === true, 'rendre() repasse l\'equipement a Disponible');

unset($pdo);
Database::fermer();
unlink(DB_FILE);
exit($echecs > 0 ? 1 : 0);
