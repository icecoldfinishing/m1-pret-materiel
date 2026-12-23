<?php
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/router.php';
require_once __DIR__ . '/../src/routes.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/actions.php';

$routes = include __DIR__ . '/../src/routes.php';
repartir($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), $routes);

