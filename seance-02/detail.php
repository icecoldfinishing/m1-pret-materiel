<?php
session_start();
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$equipement_id = isset($_GET['id']) ? (int) $_GET['id'] : null;
if ($equipement_id) {
    $equipement_stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $equipement_stmt->execute([$equipement_id]);
    $equipement = $equipement_stmt->fetch();

    $historiques_stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $historiques_stmt->execute([$equipement_id]);
    $historiques_stmt->setFetchMode(PDO::FETCH_ASSOC);
    $historiques = $historiques_stmt->fetchAll();
} else {
    $equipement = null;
}
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détails | Prêt de matériel</title>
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
                        <a class="nav-link active" href="liste.php" aria-current="location">Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                    </li>
                </ul>
                <button class="btn btn-outline-secondary btn-sm ms-lg-3" id="themeToggle" type="button"
                    aria-pressed="false">Activer le thème sombre</button>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        <h1 class="h2 mb-4">Détails de l'équipement</h1>
        <?php if (empty($equipement)): ?>
            <p class="lead">Erreur 404 : équipement non trouvé.</p>
        <?php else: ?>
            <div class="card">
                <div class="card-body">
                    <h2 class="h4 card-title"><?= $equipement['designation']; ?></h2>
                    <p class="card-text"><strong>Référence :</strong> <?= $equipement['reference']; ?></p>
                    <p class="card-text"><strong>État :</strong> 
                        <?php if($equipement['etat'] === 'Disponible'): ?>
                            <span class="badge text-bg-success"><?= $equipement['etat']; ?></span>
                        <?php elseif($equipement['etat'] === 'En panne'): ?>
                            <span class="badge text-bg-danger"><?= $equipement['etat']; ?></span>
                        <?php else: ?>
                            <span class="badge text-bg-secondary"><?= $equipement['etat']; ?></span>
                        <?php endif; ?>
                    </p>
                    <?php if($equipement['etat'] === 'Disponible'): ?>
                        <a href="formulaire.php?id=<?= $equipement['id']; ?>" class="btn btn-primary me-2">Emprunter</a>
                    <?php endif; ?>
                    <a href="liste.php" class="btn btn-primary">Retour à la liste</a>
                </div>
            </div>
            <section class="mt-4" aria-labelledby="historique-title">
                <h2 class="h3" id="historique-title">Historique des prêts</h2>
                <?php if(empty($historiques)): ?>
                    <p class="lead">Aucun prêt enregistré pour cet équipement.</p>
                <?php else: ?>
                <ul class="list-group">
                    <?php foreach ($historiques as $historique): ?>
                        <li class="list-group-item"><?= htmlspecialchars($historique['emprunteur']) ?> · <?= htmlspecialchars($historique['date_sortie']) ?> → <?= htmlspecialchars($historique['date_retour_prevue']) ?>
                            <p class="card-text"><strong>Remarques : </strong><?= nl2br(htmlspecialchars($historique['remarques'] ?? 'Aucune remarque')) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>

    <footer class="border-top mt-5 py-3 text-center">
        <p class="container mb-0 small text-body-secondary">© 2026 ITUniversity</p>
    </footer>
    <script src="theme.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>