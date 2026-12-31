<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

use App\Controllers\EquipementController;
use App\Core\AccessLogger;
use App\Repositories\SqliteEquipementRepository;

session_start();
Flight::set('flight.views.path', RACINE . '/app/Views');
Flight::registerContainerHandler(static function (string $classe, array $parametres): ?object {
    if ($classe === EquipementController::class) {
        return new EquipementController(new SqliteEquipementRepository());
    }

    return null;
});

Flight::after('start', static function (&$sortie): void {
    AccessLogger::access();
});

Flight::map('error', static function (Throwable $erreur): void {
    AccessLogger::exception($erreur);
    Flight::response()->status(500);
    http_response_code(500);
    afficher('erreur', [
        'code' => 500,
        'message' => 'Une erreur interne est survenue. Veuillez réessayer plus tard.',
    ], 'Erreur 500');
});

require RACINE . '/config/routes.php';

Flight::start();
