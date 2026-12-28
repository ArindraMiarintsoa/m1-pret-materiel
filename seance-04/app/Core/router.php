<?php

namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function repartir(Request $request): void
    {
        $chemin = $request->chemin();
        $methode = $request->methode();
        $cheminCorrespondant = false;

        foreach ($this->routes as [$methodeRoute, $motif, $action]) {
            $motifRegex = preg_replace(
                '#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#',
                '(?P<$1>[^/]+)',
                $motif
            );

            if (!preg_match('#^' . $motifRegex . '$#', $chemin, $correspondances)) {
                continue;
            }

            $cheminCorrespondant = true;

            if ($methode !== $methodeRoute) {
                continue;
            }

            [$classe, $fonction] = $action;

            $controleur = new $classe($request);

            $parametres = [];

            foreach ($correspondances as $cle => $valeur) {
                if (is_string($cle)) {
                    $parametres[] = $valeur;
                }
            }

            call_user_func_array([$controleur, $fonction], $parametres);

            return;
        }

        $controleur = new Controller($request);

        if ($cheminCorrespondant) {
            $controleur->erreur(
                405,
                'Méthode non autorisée pour cette adresse.'
            );
        } else {
            $controleur->erreur(
                404,
                'Page introuvable.'
            );
        }
            }
}
