<?php
if (!defined('RACINE')) {
    define('RACINE', dirname(__DIR__));
}
if (!defined('DB_FILE')) {
    $fichierBase = getenv('DB_FILE');
    define(
        'DB_FILE',
        $fichierBase !== false && $fichierBase !== ''
            ? $fichierBase
            : RACINE . '/data/pret.sqlite'
    );
}
if (!defined('NOM_APPLICATION')) {
    define('NOM_APPLICATION', 'Prêt de matériel');
}
