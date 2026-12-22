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

<?php include 'inc/header.php'; ?>

<body>
    <?php include 'inc/navbar.php'; ?>
    <main class="container my-4">
        <h1 class="h2 mb-4">Détails de l'équipement</h1>
        <?php if (empty($equipement)): ?>
            <p class="lead">Erreur 404 : équipement non trouvé.</p>
        <?php else: ?>
            <div class="card">
                <div class="card-body">
                    <h2 class="h4 card-title"><?= htmlspecialchars($equipement['designation']); ?></h2>
                    <p class="card-text"><strong>Référence :</strong> <?= htmlspecialchars($equipement['reference']); ?></p>
                    <p class="card-text"><strong>État :</strong> 
                        <?php if($equipement['etat'] === 'Disponible'): ?>
                            <span class="badge text-bg-success"><?= htmlspecialchars($equipement['etat']); ?></span>
                        <?php elseif($equipement['etat'] === 'En panne'): ?>
                            <span class="badge text-bg-danger"><?= htmlspecialchars($equipement['etat']); ?></span>
                        <?php else: ?>
                            <span class="badge text-bg-secondary"><?= htmlspecialchars($equipement['etat']); ?></span>
                        <?php endif; ?>
                    </p>
                    <?php if($equipement['etat'] === 'Disponible'): ?>
                        <a href="formulaire.php?id=<?= htmlspecialchars($equipement['id']); ?>" class="btn btn-primary me-2">Emprunter</a>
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
                        <li class="list-group-item"><?= htmlspecialchars($historique['emprunteur']) ?> · <?= htmlspecialchars($historique['date_sortie']) ?> → <?= htmlspecialchars($historique['date_retour_prevue']) ?>, date de retour effective : "<?= htmlspecialchars($historique['date_retour_effective']) ?>
                            <p class="card-text"><strong>Remarques : </strong><?= nl2br(($historique['remarques'] ?? 'Aucune remarque')) ?></p>
                            <a href="retour.php?equipement_id=<?= urlencode((string)$equipement['id']) ?>&historique_id=<?= urldecode((string)$historique['id']) ?>" class="btn btn-primary">
                                Enregistrer un retour
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>

    <?php include 'inc/footer.php'; ?>
    <script src="js/theme.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>