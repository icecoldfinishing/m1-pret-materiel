<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

function route_a_parametres_nommes(string $methode, string $motif, mixed $action): void
{
    $motifFlight = preg_replace_callback(
        '/\{([A-Za-z][A-Za-z0-9_]*)\}/',
        static fn (array $correspondance): string => '@' . $correspondance[1] . ':[0-9]+',
        $motif
    );
    if (!is_string($motifFlight) || str_contains($motifFlight, '{') || str_contains($motifFlight, '}')) {
        throw new InvalidArgumentException('Motif de route nommé invalide.');
    }

    Flight::route($methode . ' ' . $motifFlight, $action);
}

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
route_a_parametres_nommes('GET', '/equipements/{id}', [EquipementController::class, 'detail']);
Flight::route('GET /api/equipements', [EquipementController::class, 'apiListe']);
route_a_parametres_nommes('GET', '/api/equipements/{id}', [EquipementController::class, 'apiDetail']);
Flight::group('/prets', static function (): void {
    Flight::route('GET /retards', [PretController::class, 'retards']);
    Flight::route('GET /nouveau', [PretController::class, 'formulaire']);
    Flight::route('POST /nouveau', [PretController::class, 'enregistrer']);
    route_a_parametres_nommes('POST', '/{id}/retour', [PretController::class, 'retour']);
});

Flight::route('GET /liste.php', static function (): void {
    Flight::redirect('/equipements', 301);
});

Flight::route('GET /detail.php', static function (): void {
    $identifiant = lire_requete(Flight::request()->query, 'id');
    if (!preg_match('/^[1-9][0-9]*$/D', $identifiant)) {
        erreur(404, 'Équipement introuvable.');
    }

    Flight::redirect('/equipements/' . (int) $identifiant, 301);
});

Flight::map('notFound', static function (): void {
    erreur(404, 'Page introuvable.');
});
