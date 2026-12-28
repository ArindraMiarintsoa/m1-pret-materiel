<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $recherche = $this->request->get('recherche');

        $equipements = Equipement::tous($recherche);

        $this->vue('equipements/liste', [
            'equipements' => $equipements,
            'recherche' => $recherche
        ]);
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            $this->erreur(404);
            return;
        }

        $prets = Pret::deEquipement($id);

        $this->vue('equipements/detail', [
            'equipement' => $equipement,
            'prets' => $prets
        ]);
    }
}