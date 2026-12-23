<?php
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/router.php';
require_once __DIR__ . '/../src/actions.php';

session_start();

$routes = require RACINE . '/src/routes.php';
repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);
