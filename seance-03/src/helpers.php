<?php
require_once __DIR__ . '/config.php';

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

function vue(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
{
    $fichier = RACINE . '/templates/' . $gabarit . '.php';

    if (!is_file($fichier)) {
        throw new RuntimeException('Gabarit introuvable : ' . $gabarit);
    }

    extract($donnees, EXTR_SKIP);
    $cheminActuel = chemin_courant();

    ob_start();
    require $fichier;
    $contenu = ob_get_clean();

    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin, array $parametres = []): never
{
    header('Location: ' . url($chemin, $parametres), true, 303);
    exit;
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    exit;
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
