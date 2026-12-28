<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/db.php';

if (!is_dir(dirname(DB_FILE)) && !mkdir(dirname(DB_FILE), 0777, true) && !is_dir(dirname(DB_FILE))) {
    throw new RuntimeException('Impossible de créer le dossier de la base de données.');
}

$schema = file_get_contents(RACINE . '/data/schema.sql');
if ($schema === false) {
    throw new RuntimeException('Impossible de lire schema.sql.');
}

$pdo = connecter();
$pdo->exec($schema);

$nombre = $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn();
echo 'Base créée : ' . $nombre . " équipements\n";
