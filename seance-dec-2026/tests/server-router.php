<?php

$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$fichier = __DIR__ . '/../public' . $chemin;

if ($chemin !== '/' && is_file($fichier)) {
    return false;
}

require __DIR__ . '/../public/index.php';
