<?php
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'success',
        'Prêté' => 'warning',
        'En panne' => 'danger',
        default => 'secondary',
    };
}

function url(string $chemin = '/', array $parametres = []): string
{
    $adresse = '/' . ltrim($chemin, '/');
    if ($chemin === '') {
        $adresse = '/';
    }
    return $parametres === [] ? $adresse : $adresse . '?' . http_build_query($parametres);
}