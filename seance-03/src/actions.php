<?php
function action_accueil(): void
{
    $pdo = connecter();
    $comptages = $pdo->query(
        'SELECT etat, COUNT(*) AS total FROM equipements GROUP BY etat'
    )->fetchAll();
    $etats = ['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0];

    foreach ($comptages as $comptage) {
        if (array_key_exists($comptage['etat'], $etats)) {
            $etats[$comptage['etat']] = (int) $comptage['total'];
        }
    }

    vue('accueil', ['etats' => $etats], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();
    $colonnes = [
        'reference' => 'reference',
        'designation' => 'designation',
        'etat' => 'etat',
    ];
    $triDemande = $_GET['tri'] ?? '';
    $tri = is_string($triDemande) && isset($colonnes[$triDemande]) ? $triDemande : 'reference';
    $sensDemande = $_GET['sens'] ?? '';
    $sens = is_string($sensDemande) && strtoupper((string) $sensDemande) === 'DESC' ? 'DESC' : 'ASC';
    $recherche = $_GET['q'] ?? '';
    $recherche = is_string($recherche) ? trim($recherche) : '';
    $where = '';
    $parametres = [];

    if ($recherche !== '') {
        $where = ' WHERE reference LIKE :reference OR designation LIKE :designation OR etat LIKE :etat';
        $motif = '%' . $recherche . '%';
        $parametres = [
            ':reference' => $motif,
            ':designation' => $motif,
            ':etat' => $motif,
        ];
    }

    $compte = $pdo->prepare('SELECT COUNT(*) FROM equipements' . $where);
    foreach ($parametres as $nom => $valeur) {
        $compte->bindValue($nom, $valeur, PDO::PARAM_STR);
    }
    $compte->execute();
    $total = (int) $compte->fetchColumn();

    $parPage = 10;
    $pages = max(1, (int) ceil($total / $parPage));
    $pageDemandee = $_GET['page'] ?? 1;
    $page = max(1, is_scalar($pageDemandee) ? (int) $pageDemandee : 1);
    $page = min($page, $pages);

    $requete = $pdo->prepare(
        'SELECT * FROM equipements' . $where .
        ' ORDER BY ' . $colonnes[$tri] . ' ' . $sens .
        ' LIMIT :limite OFFSET :decalage'
    );
    foreach ($parametres as $nom => $valeur) {
        $requete->bindValue($nom, $valeur, PDO::PARAM_STR);
    }
    $requete->bindValue(':limite', $parPage, PDO::PARAM_INT);
    $requete->bindValue(':decalage', ($page - 1) * $parPage, PDO::PARAM_INT);
    $requete->execute();

    vue('liste', [
        'equipements' => $requete->fetchAll(),
        'recherche' => $recherche,
        'tri' => $tri,
        'sens' => $sens,
        'page' => $page,
        'pages' => $pages,
        'total' => $total,
        'parPage' => $parPage,
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $equipement = $requete->fetch();

    if ($equipement === false) {
        erreur(404, 'Équipement introuvable.');
    }

    $historique = $pdo->prepare(
        'SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC'
    );
    $historique->execute([$id]);

    vue('detail', [
        'equipement' => $equipement,
        'prets' => $historique->fetchAll(),
    ], $equipement['designation']);
}

function action_formulaire(): void
{
    $pdo = connecter();
    $equipements = $pdo->query(
        "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
    )->fetchAll();
    $selection = $_GET['equipement'] ?? '';
    $selection = is_scalar($selection) ? (string) $selection : '';

    vue('formulaire', [
        'equipements' => $equipements,
        'valeurs' => [
            'emprunteur' => '',
            'email' => '',
            'equipement' => $selection,
            'date_sortie' => '',
            'date_retour_prevue' => '',
            'remarques' => '',
        ],
        'erreurs' => [],
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $valeurs = [
        'emprunteur' => trim(is_string($_POST['emprunteur'] ?? null) ? $_POST['emprunteur'] : ''),
        'email' => trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : ''),
        'equipement' => is_scalar($_POST['equipement'] ?? null) ? (string) $_POST['equipement'] : '',
        'date_sortie' => is_string($_POST['date_sortie'] ?? null) ? $_POST['date_sortie'] : '',
        'date_retour_prevue' => is_string($_POST['date_retour_prevue'] ?? null) ? $_POST['date_retour_prevue'] : '',
        'remarques' => trim(is_string($_POST['remarques'] ?? null) ? $_POST['remarques'] : ''),
    ];
    $erreurs = [];

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = 'Le nom de l’emprunteur est obligatoire.';
    }
    if (filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false) {
        $erreurs[] = 'L’adresse e-mail est invalide.';
    }
    if (!preg_match('/^\d+$/', $valeurs['equipement'])) {
        $erreurs[] = 'Veuillez choisir un équipement disponible.';
    }
    foreach (['date_sortie' => 'date de sortie', 'date_retour_prevue' => 'date de retour'] as $champ => $libelle) {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs[$champ]);
        if ($valeurs[$champ] === '' || $date === false || $date->format('Y-m-d') !== $valeurs[$champ]) {
            $erreurs[] = 'La ' . $libelle . ' est invalide.';
        }
    }
    if (
        $valeurs['date_sortie'] !== '' &&
        $valeurs['date_retour_prevue'] !== '' &&
        $valeurs['date_retour_prevue'] < $valeurs['date_sortie']
    ) {
        $erreurs[] = 'La date de retour doit être égale ou postérieure à la date de sortie.';
    }

    $pdo = connecter();
    $equipements = $pdo->query(
        "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
    )->fetchAll();

    if ($erreurs === []) {
        $pdo->beginTransaction();
        try {
            $miseAJour = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'"
            );
            $miseAJour->execute([(int) $valeurs['equipement']]);

            if ($miseAJour->rowCount() !== 1) {
                $pdo->rollBack();
                $erreurs[] = 'L’équipement choisi n’est plus disponible.';
            } else {
                $ajout = $pdo->prepare(
                    'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                    VALUES (?, ?, ?, ?, ?, ?)'
                );
                $ajout->execute([
                    (int) $valeurs['equipement'],
                    $valeurs['emprunteur'],
                    $valeurs['email'],
                    $valeurs['date_sortie'],
                    $valeurs['date_retour_prevue'],
                    $valeurs['remarques'] === '' ? null : $valeurs['remarques'],
                ]);
                $pdo->commit();
                $_SESSION['success_message'] = 'Le prêt a été enregistré.';
                rediriger('/equipements/' . (int) $valeurs['equipement']);
            }
        } finally {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
        }
    }

    vue('formulaire', [
        'equipements' => $equipements,
        'valeurs' => $valeurs,
        'erreurs' => $erreurs,
    ], 'Nouveau prêt');
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $requete = $pdo->prepare(
        'SELECT id, equipement_id, date_retour_effective FROM prets WHERE id = ?'
    );
    $requete->execute([$id]);
    $pret = $requete->fetch();

    if ($pret === false) {
        erreur(404, 'Prêt introuvable.');
    }
    if ($pret['date_retour_effective'] !== null) {
        erreur(409, 'Ce prêt a déjà été retourné.');
    }

    $pdo->beginTransaction();
    try {
        $dateRetour = date('Y-m-d');
        $miseAJourPret = $pdo->prepare(
            'UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL'
        );
        $miseAJourPret->execute([$dateRetour, $id]);

        if ($miseAJourPret->rowCount() !== 1) {
            $pdo->rollBack();
            erreur(409, 'Ce prêt a déjà été retourné.');
        }

        $miseAJourEquipement = $pdo->prepare(
            "UPDATE equipements SET etat = 'Disponible' WHERE id = ?"
        );
        $miseAJourEquipement->execute([(int) $pret['equipement_id']]);
        $pdo->commit();
    } finally {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }

    $_SESSION['success_message'] = 'Le retour du prêt a été enregistré.';
    rediriger('/equipements/' . (int) $pret['equipement_id']);
}

function action_redirection_liste(): void
{
    header('Location: /equipements', true, 301);
    exit;
}
function action_redirection_detail(): void
{
    header('Location: /formulaires', true, 301);
    exit;
}
