<?php

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'bg-success',
        'Prêté' => 'bg-warning text-dark',
        'En panne' => 'bg-danger',
        default => 'bg-secondary'
    };
}

function erreur(int $code, string $message): void
{
    http_response_code($code);

    vue('erreur', [
        'code' => $code,
        'message' => $message
    ], 'Erreur ' . $code);

    exit;
}
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
function url(string $chemin = '/'): string
{
    return '/' . ltrim($chemin, '/');
}

function vue(string $gabarit, array $donnees, string $titre): void
{
    extract($donnees, EXTR_SKIP);

    ob_start();

    require RACINE . '/templates/' . $gabarit . '.php';

    $contenu = ob_get_clean();

    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin), true, 303);
    exit;
}