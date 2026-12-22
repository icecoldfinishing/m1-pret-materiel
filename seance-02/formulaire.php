<?php
require __DIR__ . '/inc/db.php';
session_start();

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
$equipement_id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$get_equipement = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$get_equipement->execute([$equipement_id]);
$equipement = $get_equipement->fetch();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emprunteur = $_POST['emprunteur'];
    $email = $_POST['email'];
    $equipement_id = $_POST['equipement'];
    $date_sortie = $_POST['date_sortie'];
    $date_retour_prevue = $_POST['date_retour_prevue'];
    $remarques = $_POST['remarques'];
    if ( !empty($emprunteur) && !empty($email) && !empty($equipement_id) && !empty($date_sortie) && !empty($date_retour_prevue) && !empty($remarques) ) {
        $stmt = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
        $stmt->execute([$equipement_id]);
        $etat = $stmt->fetchColumn();
        if ($etat === 'Disponible') {
            $create_pret = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
            $create_pret->execute([$equipement_id, $emprunteur, $email, $date_sortie, $date_retour_prevue, $remarques]);
            $update_equipement = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
            $update_equipement->execute(['Prêté', $equipement_id]);
            $_SESSION['success_message'] = 'Le prêt a été enregistré avec succès.';
            header('Location: detail.php?id=' . $equipement_id);
            exit();
        } else {
            echo "<div class='alert alert-danger'>L'équipement sélectionné n'est pas disponible. </div> ";
        }
    } else {
        echo "<div class='alert alert-danger'>Veuillez remplir tous les champs correctement.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouveau prêt | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="liste.php">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Basculer la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="liste.php">Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="formulaire.php" aria-current="page">Nouveau prêt</a>
                    </li>
                </ul>
                <button class="btn btn-outline-secondary btn-sm ms-lg-3" id="themeToggle" type="button"
                    aria-pressed="false">Activer le thème sombre</button>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        <h1 class="h2 mb-4">Nouveau prêt</h1>
        <?php if (!empty($erreurs)) :?>
        <?php foreach ($erreurs as $erreur): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
        <?php endforeach; ?>
        <?php endif; ?>
        <form action="#" method="post">
            <div class="mb-3">
                <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
                <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?php if(!empty($emprunteur)) { echo htmlspecialchars($emprunteur); } else { echo ''; } ?>" >
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">E-mail</label>
                <input class="form-control" type="email" id="email" name="email" value="<?php if(!empty($email)) { echo htmlspecialchars($email); } else { echo ''; } ?>" >
            </div>

            <div class="mb-3">
                <label class="form-label" for="equipement">Équipement</label>
                <select class="form-select" id="equipement" name="equipement">
                    <?php foreach ($equipements as $eq): ?>
                        <option value="<?= htmlspecialchars($eq['id']) ?>" <?= $eq['id'] == $equipement_id ? 'selected' : '' ?>><?= htmlspecialchars($eq['designation']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <label class="form-label" for="date_sortie">Date de sortie</label>
                    <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?php if(!empty($date_sortie)) { echo htmlspecialchars($date_sortie); } else { echo ''; } ?>" >
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="date_retour_prevue">Retour prévu</label>
                    <input class="form-control" type="date" id="date_retour_prevue" name="date_retour_prevue" value="<?php if(!empty($date_retour_prevue)) { echo htmlspecialchars($date_retour_prevue); } else { echo ''; } ?>" >
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="remarques">Remarques</label>
                <textarea class="form-control" id="remarques" name="remarques" rows="3"><?php if(!empty($remarques)) { echo htmlspecialchars($remarques); } else { echo ''; } ?></textarea>
            </div>

            <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
        </form>
    </main>

    <footer class="border-top mt-5 py-3 text-center">
        <p class="container mb-0 small text-body-secondary">© 2026 ITUniversity</p>
    </footer>
    <script src="theme.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
