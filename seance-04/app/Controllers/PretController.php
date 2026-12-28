<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Pret;
use App\Models\Equipement;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $valeurs = [
            'equipement_id' => $this->request->get('equipement_id')
        ];

        $equipements = Equipement::disponibles();

        $this->vue('formulaire', [
            'erreurs' => [],
            'valeurs' => $valeurs,
            'equipements' => $equipements
        ]);
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => $this->request->post('emprunteur'),
            'email' => $this->request->post('email'),
            'equipement_id' => $this->request->post('equipement_id'),
            'date_sortie' => $this->request->post('date_sortie'),
            'date_retour' => $this->request->post('date_retour'),
            'remarques' => $this->request->post('remarques')
        ];

        $erreurs = Pret::valider($valeurs);

        if (!empty($erreurs)) {
            $this->vue('formulaire', [
                'erreurs' => $erreurs,
                'valeurs' => $valeurs,
                'equipements' => Equipement::disponibles()
            ]);
            return;
        }

        Pret::enregistrer($valeurs);

        $this->rediriger('/equipements/' . $valeurs['equipement_id']);
    }
    public function retards(): void
    {
        $this->vue('retards', [
            'prets' => Pret::enRetard()
        ]);
    }

    public function retour(int $id): void
    {
        $idEquipement = Pret::rendre($id);

        $this->rediriger('/equipements/' . $idEquipement);
    }
}