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

function url(string $chemin = '/'): string
{
    return '/' . ltrim($chemin, '/');
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}