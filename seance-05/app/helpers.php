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

function afficher(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
{
    ob_start();
    Flight::render($gabarit, $donnees);
    $contenu = ob_get_clean();

    $cheminActuel = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
    $cheminActuel = $cheminActuel === '/' ? '/' : rtrim($cheminActuel, '/');

    Flight::render('layout', [
        'contenu' => $contenu,
        'titre' => $titre,
        'cheminActuel' => $cheminActuel,
    ]);
}