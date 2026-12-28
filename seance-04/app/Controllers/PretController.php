<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->vue('prets/formulaire', [
            'erreurs' => [],
            'valeurs' => []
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
            $this->vue('prets/formulaire', [
                'erreurs' => $erreurs,
                'valeurs' => $valeurs
            ]);
            return;
        }

        Pret::enregistrer($valeurs);

        $this->rediriger('/prets');
    }

    public function retour(int $id): void
    {
        Pret::rendre($id);

        $this->rediriger('/equipements');
    }
}