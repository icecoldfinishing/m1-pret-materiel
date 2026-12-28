<?php
$fichierTemporaire = sys_get_temp_dir() . DIRECTORY_SEPARATOR
    . 'pret-materiel-' . bin2hex(random_bytes(8)) . '.sqlite';
define('DB_FILE', $fichierTemporaire);

require_once __DIR__ . '/../config/config.php';
require_once RACINE . '/app/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;
    if ($condition) {
        echo "OK - {$message}\n";
        return;
    }

    ++$echecs;
    fwrite(STDERR, "ÉCHEC - {$message}\n");
}

try {
    $schema = file_get_contents(RACINE . '/schema.sql');
    if ($schema === false) {
        throw new RuntimeException('Impossible de lire schema.sql.');
    }

    $pdo = new PDO('sqlite:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec($schema);
    unset($pdo);

    $tout = Equipement::tous();
    verifier(count($tout) === 4, 'tous() retourne les équipements de la base');

    $recherche = Equipement::tous('Caméra');
    verifier(count($recherche) === 1 && $recherche[0]['reference'] === 'CA-007', 'tous() filtre la recherche');

    verifier(is_array(Equipement::trouver(1)), 'trouver() trouve un équipement existant');
    verifier(Equipement::trouver(999) === false, 'trouver() renvoie false pour un identifiant absent');
    verifier(count(Equipement::disponibles()) === 2, 'disponibles() retourne les deux équipements disponibles');

    $valeurs = [
        'emprunteur' => 'Test',
        'email' => 'test@example.com',
        'equipement' => '1',
        'date_sortie' => '2026-12-28',
        'date_retour_prevue' => '2027-01-05',
        'remarques' => '',
    ];
    verifier(Pret::valider($valeurs) === [], 'valider() accepte un prêt valide');

    $limite14Jours = $valeurs;
    $limite14Jours['date_retour_prevue'] = '2027-01-11';
    verifier(Pret::valider($limite14Jours) === [], 'valider() accepte un prêt de 14 jours');

    $depassement14Jours = $valeurs;
    $depassement14Jours['date_retour_prevue'] = '2027-01-12';
    verifier(Pret::valider($depassement14Jours) !== [], 'valider() refuse un prêt de plus de 14 jours');

    $emailInvalide = $valeurs;
    $emailInvalide['email'] = 'adresse-invalide';
    verifier(Pret::valider($emailInvalide) !== [], 'valider() refuse un e-mail invalide');

    $equipementPrete = $valeurs;
    $equipementPrete['equipement'] = '2';
    verifier(Pret::valider($equipementPrete) !== [], 'valider() refuse un équipement déjà prêté');

    verifier(Pret::enregistrer($valeurs), 'enregistrer() ajoute un prêt');
    verifier(!Equipement::estDisponible(1), 'enregistrer() marque l’équipement comme prêté');

    $pretAjoute = Database::connexion()->query(
        "SELECT id FROM prets WHERE emprunteur = 'Test' ORDER BY id DESC LIMIT 1"
    )->fetchColumn();
    verifier(Pret::rendre((int) $pretAjoute), 'rendre() enregistre le retour du prêt');
    verifier(Equipement::estDisponible(1), 'rendre() remet l’équipement à disponible');
} catch (Throwable $erreur) {
    ++$echecs;
    fwrite(STDERR, 'ÉCHEC - ' . $erreur->getMessage() . "\n");
} finally {
    if (class_exists(Database::class, false)) {
        $connexion = new ReflectionProperty(Database::class, 'pdo');
        $connexion->setValue(null, null);
    }
    if (is_file(DB_FILE) && !unlink(DB_FILE)) {
        ++$echecs;
        fwrite(STDERR, "ÉCHEC - impossible de supprimer la base temporaire\n");
    }
}

exit($echecs === 0 ? 0 : 1);
