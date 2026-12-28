<?php
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/router.php';
require_once __DIR__ . '/../src/actions.php';
//Ajouter dans index.php une journalisation de chaque requête (date, méthode, chemin, code de réponse) dans data/acces.log
session_start();

$routes = require RACINE . '/src/routes.php';
repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);

$code = http_response_code() ?? 200;

// Journaliser la requête
$logMessage = date('Y-m-d H:i:s') . ' - ' . $_SERVER['REQUEST_METHOD'] . ' - ' . chemin_courant() . ' - ' . $code . "\n";
file_put_contents('../data/acces.log', $logMessage, FILE_APPEND);