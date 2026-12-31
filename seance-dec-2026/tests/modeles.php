<?php
$fichierTemporaire = sys_get_temp_dir() . DIRECTORY_SEPARATOR
    . 'pret-materiel-' . bin2hex(random_bytes(8)) . '.sqlite';
define('DB_FILE', $fichierTemporaire);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;
use App\Core\Validateur;
use App\Repositories\InMemoryEquipementRepository;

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
    verifier(
        Equipement::compte('PC', 'Prêté') === 1
            && Equipement::compte('Caméra', 'Disponible') === 0,
        'compte() combine une recherche et un filtre d’état'
    );
    verifier(
        count(Equipement::tous('', 'reference', 'ASC', 1, 10, 'Disponible')) === 2,
        'tous() applique le filtre d’état'
    );

    verifier(is_array(Equipement::trouver(1)), 'trouver() trouve un équipement existant');
    verifier(Equipement::trouver(999) === false, 'trouver() renvoie false pour un identifiant absent');
    verifier(count(Equipement::disponibles()) === 2, 'disponibles() retourne les deux équipements disponibles');

    $validateur = new Validateur();
    $validateur->obligatoire('  ', 'Le nom');
    $validateur->email('pas-une-adresse');
    verifier(count($validateur->erreurs()) === 2, 'Validateur recueille les erreurs obligatoires et e-mail');
    verifier($validateur->date('2026-02-30', 'date de test') === false, 'Validateur refuse une date impossible');

    $equipementsMemoire = [];
    for ($i = 1; $i <= 12; ++$i) {
        $equipementsMemoire[] = [
            'id' => $i,
            'reference' => sprintf('EQ-%03d', $i),
            'designation' => $i === 12 ? 'Caméra de test' : 'Équipement ' . $i,
            'etat' => $i % 2 === 0 ? 'Disponible' : 'Prêté',
        ];
    }
    $depotMemoire = new InMemoryEquipementRepository($equipementsMemoire);
    verifier($depotMemoire->compte() === 12, 'dépôt mémoire compte tous ses équipements');
    verifier(count($depotMemoire->tous('', 'reference', 'ASC', 2, 10)) === 2, 'dépôt mémoire pagine les résultats');
    verifier($depotMemoire->compte('Caméra', 'Disponible') === 1, 'dépôt mémoire combine recherche et filtre d’état');
    verifier($depotMemoire->trouver(12)['reference'] === 'EQ-012', 'dépôt mémoire retrouve un équipement');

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

    $pdo = Database::connexion();
    $dateSortieTest = (new DateTimeImmutable('today'))->modify('-10 days')->format('Y-m-d');
    $dateHier       = (new DateTimeImmutable('today'))->modify('-1 day')->format('Y-m-d');
    $dateDemain     = (new DateTimeImmutable('today'))->modify('+1 day')->format('Y-m-d');

    $ajoutPretTest = $pdo->prepare(
        'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective)
            VALUES (?, ?, ?, ?, ?, ?)'
    );
    $ajoutPretTest->execute([1, 'EnRetardTest', 'retard@example.com', $dateSortieTest, $dateHier, null]);
    $ajoutPretTest->execute([3, 'AHeureTest', 'a-heure@example.com', $dateSortieTest, $dateDemain, null]);
    $ajoutPretTest->execute([3, 'DejaRenduTest', 'rendu@example.com', $dateSortieTest, $dateHier, date('Y-m-d')]);
    $pretsEnRetard = Pret::enRetard();
    $emprunteursEnRetard = array_column($pretsEnRetard, 'emprunteur');
    verifier(in_array('EnRetardTest', $emprunteursEnRetard, true), 'enRetard() retourne un prêt non rendu en retard');
    verifier(
        !in_array('AHeureTest', $emprunteursEnRetard, true)
            && !in_array('DejaRenduTest', $emprunteursEnRetard, true),
        'enRetard() exclut un prêt à rendre et un prêt déjà rendu'
    );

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
    if (isset($ajoutPretTest)) {
        $ajoutPretTest = null;
    }
    if (isset($pdo)) {
        $pdo = null;
    }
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
