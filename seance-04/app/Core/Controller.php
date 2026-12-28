<?php

namespace App\Core;

class Controller
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    protected function vue(string $nom, array $donnees = [], string $titre = ''): void
    {
        extract($donnees, EXTR_SKIP);

        ob_start();

        require RACINE . '/app/Views/' . $nom . '.php';

        $contenu = ob_get_clean();

        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    public function erreur(int $code, string $message = ''): void
    {
        http_response_code($code);

        if ($message === '') {
            $message = match ($code) {
                404 => 'Page introuvable.',
                405 => 'Méthode non autorisée pour cette adresse.',
                default => 'Une erreur est survenue.'
            };
        }

        $this->vue('erreur', [
            'code' => $code,
            'message' => $message
        ]);
    }
}
